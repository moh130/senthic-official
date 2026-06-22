<?php
require_once '../db_connect.php';
require_once '../includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='card'><div class='card-body'><p class='text-danger'>Error: Invalid Order ID provided.</p></div></div>";
    require_once '../includes/footer.php';
    exit;
}

$order_internal_id = intval($_GET['id']);

// Fetch the main order details along with customer information
$stmt = $conn->prepare("
    SELECT o.*, u.fullname AS customer_name, u.email AS customer_email, u.phone AS customer_phone
    FROM orders o
    JOIN users u ON o.customer_id = u.id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_internal_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    echo "<div class='card'><div class='card-body'><p class='text-danger'>Error: Order not found.</p></div></div>";
    require_once '../includes/footer.php';
    exit;
}

// Fetch order items
$items_stmt = $conn->prepare("
    SELECT oi.quantity, oi.price, p.name AS product_name, p.image AS product_image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$items_stmt->bind_param("i", $order_internal_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$order_items = [];
while ($item = $items_result->fetch_assoc()) {
    $order_items[] = $item;
}
$items_stmt->close();

?>

<div class="card">
    <div class="card-header">
        <h2>Detail Pesanan: <?php echo htmlspecialchars($order['order_id']); ?></h2>
        <p class="text-muted">Tanggal: <?php echo date('d F Y, H:i', strtotime($order['order_date'])); ?></p>
    </div>
    <div class="card-body">
        <div class="order-view-container">

            <div class="order-details-main">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Item yang Dipesan</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table items-table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Kuantitas</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="item-details">
                                                <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($item['product_image']); ?>"
                                                    alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                                    class="product-image-sm">
                                                <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                        <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                        <td>Rp
                                            <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Pengiriman & Pembayaran</h4>
                    </div>
                    <div class="card-body info-group">
                        <p><strong>Alamat
                                Pengiriman:</strong><br><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                        </p>
                        <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($order['payment_method']); ?>
                        </p>
                        <p><strong>Nomor Resi:</strong>
                            <?php echo htmlspecialchars($order['tracking_number'] ?? 'Belum tersedia'); ?></p>
                        <?php if($order['payment_proof']): ?>
                        <p><strong>Bukti Pembayaran:</strong> <a
                                href="/senthic-official/assets/images/proofs/<?php echo htmlspecialchars($order['payment_proof']); ?>"
                                target="_blank" class="btn btn-sm btn-info">Lihat Bukti</a></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="order-details-side">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Detail Pelanggan</h4>
                    </div>
                    <div class="card-body info-group">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                        <p><strong>Telepon:</strong> <?php echo htmlspecialchars($order['customer_phone'] ?? 'N/A'); ?>
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Ringkasan & Aksi</h4>
                    </div>
                    <div class="card-body">
                        <div class="info-group">
                            <p><strong>Total Pesanan:</strong> <span class="order-total">Rp
                                    <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span></p>
                            <p><strong>Status Saat Ini:</strong> <span
                                    class="badge badge-<?php echo strtolower(htmlspecialchars($order['status'])); ?>"><?php echo htmlspecialchars($order['status']); ?></span>
                            </p>
                        </div>
                        <hr>
                        <form action="update_status.php" method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $order_internal_id; ?>">
                            <div class="form-group">
                                <label for="status">Perbarui Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="Pending"
                                        <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Processing"
                                        <?php echo $order['status'] == 'Processing' ? 'selected' : ''; ?>>Processing
                                    </option>
                                    <option value="Shipped"
                                        <?php echo $order['status'] == 'Shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="Completed"
                                        <?php echo $order['status'] == 'Completed' ? 'selected' : ''; ?>>Completed
                                    </option>
                                    <option value="Cancelled"
                                        <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled
                                    </option>
                                    <option value="Refunded"
                                        <?php echo $order['status'] == 'Refunded' ? 'selected' : ''; ?>>Refunded
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="tracking_number">Nomor Resi</label>
                                <input type="text" name="tracking_number" id="tracking_number" class="form-control"
                                    value="<?php echo htmlspecialchars($order['tracking_number'] ?? ''); ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<?php
include '../includes/header.php';
include '../db_connect.php';

// 1. Validasi & Keamanan
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$return_id = (int)$_GET['id'];

// 2. Handle Form Update Status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_status = $_POST['status'];
    $resolution = $_POST['resolution'];

    $stmt_update = $conn->prepare("UPDATE returns SET status = ?, resolution = ? WHERE id = ?");
    $stmt_update->bind_param("ssi", $new_status, $resolution, $return_id);
    if ($stmt_update->execute()) {
        $feedback = '<div class="alert alert-success">Status pengembalian berhasil diperbarui.</div>';
    } else {
        $feedback = '<div class="alert alert-danger">Gagal memperbarui status.</div>';
    }
    $stmt_update->close();
}


// 3. Ambil Data Pengembalian Utama
$query_return = "
    SELECT 
        r.id as return_id,
        r.reason,
        r.status,
        r.resolution,
        r.request_date,
        o.id as order_db_id,
        o.order_id as order_code,
        o.order_date,
        u.fullname as customer_name,
        u.email as customer_email,
        u.phone as customer_phone
    FROM returns r
    JOIN orders o ON r.order_id = o.id
    JOIN users u ON o.customer_id = u.id
    WHERE r.id = ?
";
$stmt_return = $conn->prepare($query_return);
if ($stmt_return === false) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
}
$stmt_return->bind_param("i", $return_id);
$stmt_return->execute();
$result_return = $stmt_return->get_result();
$return = $result_return->fetch_assoc();
$stmt_return->close();

if (!$return) {
    echo "<p>Permintaan pengembalian tidak ditemukan.</p>";
    include '../includes/footer.php';
    exit();
}

// 4. Ambil Item yang Dikembalikan
$query_items = "
    SELECT 
        ri.quantity,
        p.name as product_name,
        p.image as product_image,
        p.price as product_price
    FROM return_items ri
    JOIN products p ON ri.product_id = p.id
    WHERE ri.return_id = ?
";
$stmt_items = $conn->prepare($query_items);
$stmt_items->bind_param("i", $return_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$returned_items = [];
while ($row = $result_items->fetch_assoc()) {
    $returned_items[] = $row;
}
$stmt_items->close();
?>



<div class="main-content">
    <?php if (isset($feedback)) echo $feedback; ?>
    <div class="card">
        <div class="card-header">
            <h4>Detail Pengembalian #RET-<?php echo str_pad($return['return_id'], 3, '0', STR_PAD_LEFT); ?></h4>
        </div>
        <div class="card-body">
            <div class="return-view-grid">
                <!-- Kolom Kiri: Detail Item dan Alasan -->
                <div class="left-column">
                    <h5>Produk yang Dikembalikan</h5>
                    <?php if (empty($returned_items)): ?>
                    <div class="alert alert-warning">Tidak ada item yang ditemukan untuk pengembalian ini.</div>
                    <?php else: ?>
                    <?php foreach ($returned_items as $item): ?>
                    <div class="product-info-card card p-3 mb-3">
                        <img src="../../assets/images/uploads/<?php echo htmlspecialchars($item['product_image']); ?>"
                            alt="Gambar Produk">
                        <div>
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong><br>
                            Jumlah: <?php echo htmlspecialchars($item['quantity']); ?><br>
                            Harga Satuan: Rp <?php echo number_format($item['product_price'], 0, ',', '.'); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <h5 class="mt-4">Alasan dari Pelanggan</h5>
                    <div class="card p-3">
                        <p><?php echo nl2br(htmlspecialchars($return['reason'])); ?></p>
                    </div>
                </div>

                <!-- Kolom Kanan: Info Pelanggan, Pesanan, dan Aksi -->
                <div class="right-column">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5>Informasi Pelanggan</h5>
                        </div>
                        <div class="card-body">
                            <strong><?php echo htmlspecialchars($return['customer_name']); ?></strong><br>
                            <?php echo htmlspecialchars($return['customer_email']); ?><br>
                            <?php echo htmlspecialchars($return['customer_phone']); ?>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">
                            <h5>Informasi Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <strong>ID Pesanan:</strong> <a
                                href="../orders/view.php?id=<?php echo $return['order_db_id']; ?>"><?php echo htmlspecialchars($return['order_code']); ?></a><br>
                            <strong>Tgl. Pesanan:</strong>
                            <?php echo date('d M Y', strtotime($return['order_date'])); ?><br>
                            <strong>Tgl. Permintaan:</strong>
                            <?php echo date('d M Y', strtotime($return['request_date'])); ?>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Update Status</h5>
                        </div>
                        <div class="card-body">
                            <form action="view.php?id=<?php echo $return_id; ?>" method="POST">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="Pending"
                                            <?php echo ($return['status'] == 'Pending') ? 'selected' : ''; ?>>Pending
                                        </option>
                                        <option value="Approved"
                                            <?php echo ($return['status'] == 'Approved') ? 'selected' : ''; ?>>Approved
                                        </option>
                                        <option value="Rejected"
                                            <?php echo ($return['status'] == 'Rejected') ? 'selected' : ''; ?>>Rejected
                                        </option>
                                        <option value="Completed"
                                            <?php echo ($return['status'] == 'Completed') ? 'selected' : ''; ?>>
                                            Completed</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="resolution">Catatan Resolusi (Opsional)</label>
                                    <textarea name="resolution" id="resolution" class="form-control"
                                        rows="3"><?php echo htmlspecialchars($return['resolution']); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
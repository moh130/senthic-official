<?php
include '../includes/header.php';
include '../db_connect.php';

$customer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($customer_id <= 0) {
    echo "<div class='alert alert-danger'>ID pelanggan tidak valid.</div>";
    include '../includes/footer.php';
    exit;
}

// Fetch customer details
$stmt = $conn->prepare("SELECT fullname, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-danger'>Pelanggan tidak ditemukan.</div>";
    include '../includes/footer.php';
    exit;
}
$customer = $result->fetch_assoc();
$stmt->close();

// Fetch customer's order history
$order_history_stmt = $conn->prepare("SELECT id, total_amount, status, order_date FROM orders WHERE customer_id = ? ORDER BY order_date DESC");
$order_history_stmt->bind_param("i", $customer_id);
$order_history_stmt->execute();
$order_result = $order_history_stmt->get_result();

?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-user"></i> Detail Pelanggan</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($customer['fullname']); ?></h5>
                            <p class="card-text">
                                <strong>ID Pelanggan:</strong> <?php echo $customer_id; ?><br>
                                <strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?><br>
                                <strong>Tanggal Bergabung:</strong> <?php echo date('d M Y', strtotime($customer['created_at'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
            <h5><i class="fas fa-history"></i> Riwayat Pesanan</h5>
            <?php if ($order_result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = $order_result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>Rp <?php echo number_format($order['total_amount'], 2, ',', '.'); ?></td>
                            <td><span class="badge badge-info"><?php echo htmlspecialchars($order['status']); ?></span></td>
                            <td><?php echo date('d M Y, H:i', strtotime($order['order_date'])); ?></td>
                            <td>
                                <a href="../orders/view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info" title="Lihat Detail"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Pelanggan ini belum memiliki riwayat pesanan.
            </div>
            <?php endif; ?>
            <a href="index.php" class="btn btn-secondary mt-3"><i class="fas fa-arrow-left"></i> Kembali ke Daftar Pelanggan</a>
        </div>
    </div>
</div>

<?php
$order_history_stmt->close();
$conn->close();
include '../includes/footer.php';
?>
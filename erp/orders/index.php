<?php
require_once '../db_connect.php';
include '../includes/header.php';

// Fetch all orders with customer names
$result = $conn->query("
    SELECT o.*, c.fullname as customer_name 
    FROM orders o
    LEFT JOIN users c ON o.customer_id = c.id
    ORDER BY o.order_date DESC
");

?>

<div class="card">
    <div class="card-header">
        <h2>Manajemen Pesanan</h2>
        <p>Daftar semua pesanan yang masuk dari pelanggan.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['order_id']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?></td>
                        <td>Rp <?php echo number_format($row['total_amount'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower(htmlspecialchars($row['status'])); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y, H:i', strtotime($row['order_date'])); ?></td>
                        <td>
                            <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pesanan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
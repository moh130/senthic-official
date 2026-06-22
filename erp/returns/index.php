<?php
include '../includes/header.php';
?>



<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-undo"></i> Manajemen Pengembalian & Penukaran</h4>
            <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Permintaan</a>
        </div>
        <div class="card-body">
            <?php
include '../db_connect.php';

// Handle status messages
$status = isset($_GET['status']) ? $_GET['status'] : '';
$message = '';
if ($status === 'success') {
    $message = '<div class="alert alert-success">Permintaan pengembalian berhasil dibuat.</div>';
} elseif ($status === 'error') {
    $message = '<div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi.</div>';
}
echo $message;

// Fetch returns data from the database
$sql = "SELECT r.id, o.order_id, u.fullname, r.request_date as created_at, r.status FROM returns r JOIN orders o ON r.order_id = o.id JOIN users u ON o.customer_id = u.id ORDER BY r.request_date DESC";
$result = $conn->query($sql);
?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Pengembalian</th>
                            <th>ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>RET-<?php echo str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($row['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                            <td>
                                <?php 
                                        $status_text = htmlspecialchars($row['status']);
                                        $status_class = '';
                                        switch ($status_text) {
                                            case 'Pending':
                                                $status_class = 'badge-warning';
                                                break;
                                            case 'Approved':
                                                $status_class = 'badge-success';
                                                break;
                                            case 'Rejected':
                                                $status_class = 'badge-danger';
                                                break;
                                            case 'Completed':
                                                $status_class = 'badge-info';
                                                break;
                                        }
                                        ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                            </td>
                            <td>
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info"
                                    title="Lihat Detail"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada permintaan pengembalian.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php
$conn->close();
?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
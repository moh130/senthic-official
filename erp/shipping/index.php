<?php
include '../db_connect.php';
include '../includes/header.php';

$sql = "SELECT * FROM shipping_methods";
$result = $conn->query($sql);
?>



<div class="main-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4><i class="fas fa-truck"></i> Manajemen Pengiriman</h4>
            <a href="create.php" class="btn btn-add-new"><i class="fas fa-plus"></i> Tambah Metode</a>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success"> <?php echo htmlspecialchars($_GET['msg']); ?></div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
            <div class="alert alert-danger"> <?php echo htmlspecialchars($_GET['msg']); ?></div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="shipping-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Metode</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row["id"]; ?></td>
                            <td><?php echo htmlspecialchars($row["method_name"]); ?></td>
                            <td>Rp <?php echo number_format($row["cost"], 0, ',', '.'); ?></td>
                            <td>
                                <span
                                    class="badge-status badge-<?php echo ($row["status"] == 'Active') ? 'active' : 'inactive'; ?>">
                                    <?php echo $row["status"]; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-action" title="Edit"><i
                                        class="fas fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-action"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus metode ini?')"
                                    title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data metode pengiriman.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
$conn->close();
include '../includes/footer.php'; 
?>
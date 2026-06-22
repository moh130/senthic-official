<?php
include '../includes/header.php';
include '../db_connect.php';

$sql = "SELECT id, method_name, method_type, status FROM payment_methods ORDER BY id DESC";
$result = $conn->query($sql);
?>



<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-credit-card"></i> Manajemen Pembayaran</h4>
            <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Metode</a>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['status'])):
                $status = $_GET['status'];
                $message = htmlspecialchars($_GET['message']);
                $alert_type = ($status == 'success') ? 'alert-success' : 'alert-danger';
            ?>
            <div class="alert <?php echo $alert_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Metode</th>
                            <th>Tipe</th>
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
                            <td><?php echo htmlspecialchars($row["method_type"]); ?></td>
                            <td>
                                <?php if ($row["status"] == 1):
                                    echo '<span class="badge badge-success">Aktif</span>';
                                else:
                                    echo '<span class="badge badge-danger">Tidak Aktif</span>';
                                endif; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"
                                    title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus metode ini?')"
                                    title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada metode pembayaran.</td>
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
<?php
include '../includes/header.php';
include '../db_connect.php';

// Fetch all users
$sql = "SELECT id, fullname, email, role, created_at, profile_picture FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-users-cog"></i> Manajemen Pengguna</h4>
            <div class="card-header-action">
                <a href="create.php" class="btn btn-primary">Tambah Pengguna <i class="fas fa-plus"></i></a>
            </div>
        </div>
        <div class="card-body">
            <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['success_message'] . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                unset($_SESSION['success_message']);
            }
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error_message'] . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                unset($_SESSION['error_message']);
            }
            ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Tanggal Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td>
                                <?php if (!empty($row['profile_picture'])): ?>
                                <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($row['profile_picture']); ?>"
                                    alt="Foto Profil" width="50" height="50"
                                    style="object-fit: cover; border-radius: 50%;">
                                <?php else: ?>
                                <img src="/senthic-official/assets/images/uploads/default.png" alt="Foto Profil"
                                    width="50" height="50" style="object-fit: cover; border-radius: 50%;">
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['role']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"
                                    title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                    title="Hapus"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');"><i
                                        class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pengguna.</td>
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
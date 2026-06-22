<?php
include '../includes/header.php';
include '../db_connect.php';

// Fetch all expenses
$sql = "SELECT id, expense_date, description, amount, category FROM expenses ORDER BY expense_date DESC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-receipt"></i> Biaya Operasional</h4>
            <div class="card-header-action">
                <a href="create.php" class="btn btn-primary">Tambah Biaya</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date("d M Y", strtotime($row["expense_date"])); ?></td>
                            <td><?php echo htmlspecialchars($row["description"]); ?></td>
                            <td><?php echo htmlspecialchars($row["category"]); ?></td>
                            <td>Rp <?php echo number_format($row["amount"], 2, ',', '.'); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info"><i
                                        class="fas fa-edit"></i></a>
                                <a href="store.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Anda yakin ingin menghapus biaya ini?');"><i
                                        class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data biaya.</td>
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
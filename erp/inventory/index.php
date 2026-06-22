<?php
include '../includes/header.php';
include '../db_connect.php';

// Fetch inventory data from the products table
$sql = "SELECT id, name, stock, price FROM products ORDER BY name ASC";
$result = $conn->query($sql);
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Manajemen Inventaris</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo $row['stock']; ?></td>
                            <td>Rp <?php echo number_format($row['price'], 2, ',', '.'); ?></td>
                            <td>
                                <a href="../products/edit.php?id=<?php echo $row['id']; ?>"
                                    class="btn btn-sm btn-primary">Edit Stok</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada produk di inventaris.</td>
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
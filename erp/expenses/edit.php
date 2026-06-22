<?php
include '../includes/header.php';
include '../db_connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM expenses WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$expense = $result->fetch_assoc();

if (!$expense) {
    echo "Biaya tidak ditemukan.";
    exit;
}
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-edit"></i> Edit Biaya</h4>
        </div>
        <div class="card-body">
            <form action="store.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
                <div class="form-group">
                    <label for="expense_date">Tanggal</label>
                    <input type="date" class="form-control" id="expense_date" name="expense_date"
                        value="<?php echo htmlspecialchars($expense['expense_date']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <input type="text" class="form-control" id="description" name="description"
                        value="<?php echo htmlspecialchars($expense['description']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="amount">Jumlah (Rp)</label>
                    <input type="number" class="form-control" id="amount" name="amount" step="0.01"
                        value="<?php echo htmlspecialchars($expense['amount']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <input type="text" class="form-control" id="category" name="category"
                        value="<?php echo htmlspecialchars($expense['category']); ?>">
                </div>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
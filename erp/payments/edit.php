<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../includes/header.php';
include '../db_connect.php';

$method_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($method_id <= 0) {
    header("Location: index.php?status=error&message=ID tidak valid.");
    exit;
}

// Logika untuk memperbarui data saat formulir disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method_name = trim($_POST['method_name']);
    $method_type = trim($_POST['method_type']);
    $status = trim($_POST['status']);

    if (empty($method_name) || empty($method_type) || !in_array($status, ['1', '0'])) {
        header("Location: edit.php?id=$method_id&status=error&message=Semua field harus diisi dengan benar.");
        exit;
    }

    $stmt = $conn->prepare("UPDATE payment_methods SET method_name = ?, method_type = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssii", $method_name, $method_type, $status, $method_id);

    if ($stmt->execute()) {
        header("Location: index.php?status=success&message=Metode pembayaran berhasil diperbarui.");
    } else {
        header("Location: edit.php?id=$method_id&status=error&message=" . urlencode("Gagal memperbarui data: " . $stmt->error));
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Mengambil data yang ada dari database
$stmt = $conn->prepare("SELECT method_name, method_type, status FROM payment_methods WHERE id = ?");
$stmt->bind_param("i", $method_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $method_name = $row['method_name'];
    $method_type = $row['method_type'];
    $status = $row['status'];
} else {
    header("Location: index.php?status=error&message=Metode pembayaran tidak ditemukan.");
    exit;
}
$stmt->close();

?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Edit Metode Pembayaran</h4>
        </div>
        <div class="card-body">
            <?php if (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['message']); ?></div>
            <?php endif; ?>
            <form action="edit.php?id=<?php echo $method_id; ?>" method="POST">
                <div class="form-group">
                    <label for="method_name">Nama Metode</label>
                    <input type="text" class="form-control" id="method_name" name="method_name"
                        value="<?php echo htmlspecialchars($method_name); ?>" required>
                </div>
                <div class="form-group">
                    <label for="method_type">Tipe Metode</label>
                    <select class="form-control" id="method_type" name="method_type" required>
                        <option value="E-Wallet" <?php echo ($method_type === 'E-Wallet') ? 'selected' : ''; ?>>E-Wallet
                        </option>
                        <option value="Bank Transfer"
                            <?php echo ($method_type === 'Bank Transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="Cash on Delivery"
                            <?php echo ($method_type === 'Cash on Delivery') ? 'selected' : ''; ?>>Cash on Delivery
                        </option>
                        <option value="Lainnya" <?php echo ($method_type === 'Lainnya') ? 'selected' : ''; ?>>Lainnya
                        </option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="1" <?php echo ($status == 1) ? 'selected' : ''; ?>>Aktif</option>
                        <option value="0" <?php echo ($status == 0) ? 'selected' : ''; ?>>Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
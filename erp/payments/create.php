<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../includes/header.php';
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method_name = trim($_POST['method_name']);
    $method_type = trim($_POST['method_type']);
    $status = trim($_POST['status']);

    if (empty($method_name) || empty($method_type) || !in_array($status, ['1', '0'])) {
        $error = "Semua field harus diisi dengan benar.";
    } else {
        $stmt = $conn->prepare("INSERT INTO payment_methods (method_name, method_type, status) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $method_name, $method_type, $status);

        if ($stmt->execute()) {
            header("Location: index.php?status=success&message=Metode pembayaran berhasil ditambahkan.");
            exit;
        } else {
            $error = "Gagal menambahkan metode pembayaran: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
}
?>



<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Tambah Metode Pembayaran Baru</h4>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="method_name">Nama Metode</label>
                    <input type="text" class="form-control" id="method_name" name="method_name"
                        placeholder="Contoh: DANA, SeaBank, COD" required>
                </div>
                <div class="form-group">
                    <label for="method_type">Tipe Metode</label>
                    <select class="form-control" id="method_type" name="method_type" required>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
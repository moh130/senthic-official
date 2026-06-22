<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../includes/header.php';
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = trim($_POST['order_id']);
    $reason = trim($_POST['reason']);
    $resolution = trim($_POST['resolution']);
    $customer_id = 1; // Contoh ID pelanggan, bisa diganti dengan data sesi pengguna
    $status = 'Pending'; // Status awal

    if (empty($order_id) || empty($reason) || empty($resolution)) {
        $error = "Semua field harus diisi.";
    } else {
        $stmt = $conn->prepare("INSERT INTO returns (order_id, customer_id, reason, resolution, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $order_id, $customer_id, $reason, $resolution, $status);

        if ($stmt->execute()) {
            header("Location: index.php?status=success&message=Permintaan pengembalian berhasil dibuat.");
            exit;
        } else {
            $error = "Gagal membuat permintaan: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
}
?>



<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Buat Permintaan Pengembalian Baru</h4>
        </div>
        <div class="card-body">
            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="order_id">ID Pesanan</label>
                    <input type="number" name="order_id" id="order_id" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="reason">Alasan Pengembalian</label>
                    <textarea name="reason" id="reason" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label for="resolution">Solusi yang Diinginkan</label>
                    <select name="resolution" id="resolution" class="form-control">
                        <option value="Tukar dengan produk baru">Tukar dengan produk baru</option>
                        <option value="Pengembalian dana">Pengembalian dana (Refund)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Permintaan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
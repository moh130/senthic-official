<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method_name = $_POST['method_name'];
    $cost = $_POST['cost'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO shipping_methods (method_name, cost, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $method_name, $cost, $status);

    if ($stmt->execute()) {
        header("Location: index.php?status=success&msg=Metode pengiriman berhasil ditambahkan.");
    } else {
        header("Location: index.php?status=error&msg=Gagal menambahkan metode pengiriman.");
    }
    $stmt->close();
    $conn->close();
    exit;
}

include '../includes/header.php';
?>



<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Tambah Metode Pengiriman Baru</h4>
        </div>
        <div class="card-body">
            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="method_name">Nama Metode</label>
                    <input type="text" class="form-control" id="method_name" name="method_name" required>
                </div>
                <div class="form-group">
                    <label for="cost">Biaya</label>
                    <input type="number" class="form-control" id="cost" name="cost" step="1" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="Active">Aktif</option>
                        <option value="Inactive">Tidak Aktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-save">Simpan</button>
                <a href="index.php" class="btn btn-cancel">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
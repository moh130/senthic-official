<?php
session_start(); // Memulai sesi untuk menangani pesan feedback
include 'erp/db_connect.php'; // Menghubungkan ke database

$page_title = 'Register - Senthic-Official';
$message = ''; // Variabel untuk menyimpan pesan feedback

// Memeriksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form dan membersihkannya
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validasi sederhana
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = '<div class="message error">Semua kolom wajib diisi.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="message error">Format email tidak valid.</div>';
    } elseif ($password !== $confirm_password) {
        $message = '<div class="message error">Konfirmasi password tidak cocok.</div>';
    } else {
        // Cek apakah email sudah terdaftar
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = '<div class="message error">Email ini sudah terdaftar. Silakan gunakan email lain.</div>';
        } else {
            // Hash password untuk keamanan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Siapkan statement untuk memasukkan data
            $stmt_insert = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $fullname, $email, $hashed_password);

            if ($stmt_insert->execute()) {
                $message = '<div class="message success">Registrasi berhasil! Silakan <a href="login.php">login</a>.</div>';
            } else {
                $message = '<div class="message error">Terjadi kesalahan. Silakan coba lagi.</div>';
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
    $conn->close();
}

include 'header.php';
?>

<div class="container">
    <section class="auth-section">
        <div class="auth-container">
            <h2>Buat Akun Baru</h2>
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>

            <?php echo $message; // Menampilkan pesan feedback ?>

            <form action="register.php" method="post" class="auth-form">
                <div class="form-group">
                    <label for="fullname">Nama Lengkap</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>
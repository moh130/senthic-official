<?php
session_start(); // Memulai atau melanjutkan sesi yang sudah ada
include 'erp/db_connect.php'; // Menghubungkan ke database

$page_title = 'Login - Senthic-Official';
$message = ''; // Variabel untuk pesan feedback

// Jika pengguna sudah login, arahkan ke halaman akun
if (isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}

// Memeriksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = '<div class="message error">Email dan password wajib diisi.</div>';
    } else {
        // Cari pengguna berdasarkan email
        $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Password benar, buat sesi untuk pengguna
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_fullname'] = $user['fullname'];
                
                // Arahkan ke halaman akun
                header("Location: account.php");
                exit();
            } else {
                // Password salah
                $message = '<div class="message error">Email atau password salah.</div>';
            }
        } else {
            // Pengguna tidak ditemukan
            $message = '<div class="message error">Email atau password salah.</div>';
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
            <h2>Login ke Akun Anda</h2>
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>

            <?php echo $message; // Menampilkan pesan feedback ?>

            <form action="login.php" method="post" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>
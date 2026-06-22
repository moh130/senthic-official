<?php
// hubungkan ke database
include 'db_connect.php';

// Data admin baru
$fullname = 'Admin';
$email = 'admin@senthic.com';
$password = 'admin123'; // Anda bisa mengubah password ini
$role = 'admin';

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah admin dengan email tersebut sudah ada
$stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ? AND role = 'admin'");
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo "Pengguna admin dengan email ini sudah ada.<br>";
    echo "Anda bisa coba login dengan:<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password: " . htmlspecialchars($password) . " (atau yang Anda atur sebelumnya)<br><br>";
    echo "<b>PENTING:</b> Segera hapus file ini (add_admin.php) demi keamanan.";
} else {
    // Siapkan dan bind statement untuk memasukkan data
    $stmt_insert = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt_insert->bind_param("ssss", $fullname, $email, $hashed_password, $role);

    // Eksekusi statement
    if ($stmt_insert->execute()) {
        echo "Pengguna admin berhasil dibuat. Anda sekarang bisa login dengan:<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Password: " . htmlspecialchars($password) . "<br><br>";
        echo "<b>PENTING:</b> Segera hapus file ini (add_admin.php) demi keamanan.";
    } else {
        echo "Gagal membuat pengguna admin: " . $stmt_insert->error;
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();
?>
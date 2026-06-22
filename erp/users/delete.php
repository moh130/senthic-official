<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../db_connect.php';

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id > 0) {
    // Prevent deleting the main admin or oneself
    if ($user_id == 1) { // Assuming user with ID 1 is the main admin
        $_SESSION['error_message'] = 'Tidak dapat menghapus administrator utama.';
        header('Location: index.php');
        exit;
    }

    if ($user_id == $_SESSION['id']) {
        $_SESSION['error_message'] = 'Anda tidak dapat menghapus akun Anda sendiri.';
        header('Location: index.php');
        exit;
    }

    // Get profile picture filename before deleting user
    $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($profile_picture);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // Delete profile picture file if it exists
        if (!empty($profile_picture)) {
            $upload_dir = '../../assets/images/uploads/';
            $file_path = $upload_dir . $profile_picture;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        $_SESSION['success_message'] = 'Pengguna berhasil dihapus.';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus pengguna: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['error_message'] = 'ID pengguna tidak valid.';
}

$conn->close();
header('Location: index.php');
exit;
?>
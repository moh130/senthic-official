<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: /senthic-official/erp/login.php');
    exit;
}

include '../db_connect.php';

$method_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($method_id > 0) {
    $stmt = $conn->prepare("DELETE FROM payment_methods WHERE id = ?");
    $stmt->bind_param("i", $method_id);
    if ($stmt->execute()) {
        header("Location: index.php?status=success&message=Metode pembayaran berhasil dihapus.");
    } else {
        header("Location: index.php?status=error&message=" . urlencode("Gagal menghapus data: " . $stmt->error));
    }
    $stmt->close();
} else {
    header("Location: index.php?status=error&message=ID tidak valid.");
}

$conn->close();
exit;
?>
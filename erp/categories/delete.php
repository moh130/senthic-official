<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../db_connect.php';

if (isset($_GET['id'])) {
    $category_id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Category deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['error_message'] = "Invalid request.";
}

$conn->close();
header("Location: index.php");
exit();
?>
<?php
require_once '../db_connect.php';
session_start();

$banner_id = $_GET['id'] ?? null;

if (!$banner_id) {
    $_SESSION['error_message'] = "Invalid request. No banner ID provided.";
    header("Location: index.php");
    exit();
}

// First, get the image path to delete the file
$stmt = $conn->prepare("SELECT image_path FROM banners WHERE id = ?");
$stmt->bind_param("i", $banner_id);
$stmt->execute();
$result = $stmt->get_result();
$banner = $result->fetch_assoc();
$stmt->close();

if ($banner) {
    // Prepare to delete from DB
    $stmt = $conn->prepare("DELETE FROM banners WHERE id = ?");
    $stmt->bind_param("i", $banner_id);

    if ($stmt->execute()) {
        // If DB deletion is successful, delete the image file
        $image_path = "../../assets/images/uploads/" . $banner['image_path'];
        if (file_exists($image_path) && !is_dir($image_path)) {
            unlink($image_path);
        }
        $_SESSION['success_message'] = "Banner deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete banner from database.";
    }
    $stmt->close();
} else {
    $_SESSION['error_message'] = "Banner not found.";
}

$conn->close();

header("Location: index.php");
exit();
?>
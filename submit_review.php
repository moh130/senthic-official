<?php
session_start();
include 'erp/db_connect.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validasi input
    if (empty($_POST['product_id']) || empty($_POST['rating']) || empty($_POST['comment'])) {
        $_SESSION['review_message'] = 'Semua field harus diisi.';
        $_SESSION['review_message_type'] = 'danger';
        header('Location: product-detail.php?id=' . $_POST['product_id']);
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    // Periksa sekali lagi apakah pengguna pernah membeli produk ini
    $purchase_check_stmt = $conn->prepare("SELECT o.id FROM orders o JOIN order_items oi ON o.id = oi.order_id WHERE o.customer_id = ? AND oi.product_id = ?");
    $purchase_check_stmt->bind_param("ii", $user_id, $product_id);
    $purchase_check_stmt->execute();
    $purchase_result = $purchase_check_stmt->get_result();

    if ($purchase_result->num_rows == 0) {
        $_SESSION['review_message'] = 'Anda tidak dapat memberikan ulasan untuk produk yang belum Anda beli.';
        $_SESSION['review_message_type'] = 'danger';
        header('Location: product-detail.php?id=' . $product_id);
        exit();
    }

    // Ambil nama dan foto pelanggan dari tabel users
    $user_stmt = $conn->prepare("SELECT fullname, profile_picture FROM users WHERE id = ?");
    $user_stmt->bind_param("i", $user_id);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    $customer_name = $user_data['fullname'];
    $customer_photo = $user_data['profile_picture'];

    // Masukkan testimoni ke database dengan status 'pending'
    $insert_stmt = $conn->prepare("INSERT INTO testimonials (product_id, customer_name, customer_photo, rating, comment, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
    $insert_stmt->bind_param("issis", $product_id, $customer_name, $customer_photo, $rating, $comment);

    if ($insert_stmt->execute()) {
        $_SESSION['review_message'] = 'Terima kasih! Ulasan Anda telah dikirim dan akan ditampilkan setelah disetujui admin.';
        $_SESSION['review_message_type'] = 'success';
    } else {
        $_SESSION['review_message'] = 'Terjadi kesalahan saat mengirim ulasan. Silakan coba lagi.';
        $_SESSION['review_message_type'] = 'danger';
    }

    // Redirect kembali ke halaman produk
    header('Location: product-detail.php?id=' . $product_id);
    exit();

} else {
    // Jika bukan POST request, redirect ke halaman utama
    header('Location: index.php');
    exit();
}
?>
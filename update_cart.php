<?php
session_start();

header('Content-Type: application/json');

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = [
    'success' => false,
    'message' => 'Aksi tidak valid.',
    'cart_count' => count($_SESSION['cart'])
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'add' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];

        // Jika produk sudah ada di keranjang, tambah jumlahnya. Jika tidak, set jumlahnya jadi 1.
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]++;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }

        $response['success'] = true;
        $response['message'] = 'Produk berhasil ditambahkan ke keranjang!';
        $response['cart_count'] = count($_SESSION['cart']);
    }
}

echo json_encode($response);
?>
<?php
session_start();
include 'erp/db_connect.php';

// Fungsi untuk mengalihkan dengan pesan error
function redirect_with_error($message) {
    $_SESSION['checkout_error'] = $message;
    header('Location: checkout.php');
    exit();
}

// 1. Validasi Awal
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

if (!isset($_SESSION['user_id'])) {
    redirect_with_error('Anda harus login untuk membuat pesanan.');
}

if (empty($_SESSION['cart'])) {
    redirect_with_error('Keranjang Anda kosong.');
}

// 2. Ambil dan Bersihkan Data dari Form
$customer_id = $_SESSION['user_id'];
$address = isset($_POST['address']) ? mysqli_real_escape_string($conn, $_POST['address']) : '';
$city = isset($_POST['city']) ? mysqli_real_escape_string($conn, $_POST['city']) : '';
$zipcode = isset($_POST['zipcode']) ? mysqli_real_escape_string($conn, $_POST['zipcode']) : '';
$shipping_address = $address . ', ' . $city . ' ' . $zipcode;
$payment_method = isset($_POST['payment_method']) ? mysqli_real_escape_string($conn, $_POST['payment_method']) : '';

if (empty($address) || empty($city) || empty($zipcode) || empty($payment_method)) {
    redirect_with_error('Alamat pengiriman dan metode pembayaran harus diisi lengkap.');
}

// 3. Proses Upload Bukti Pembayaran (jika bukan COD)
$payment_proof_path = NULL;
if (strtoupper($payment_method) !== 'COD' && isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = 'assets/images/proofs/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $file_ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
    $file_name = 'proof_' . uniqid() . '.' . $file_ext;
    $target_file = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $target_file)) {
        $payment_proof_path = mysqli_real_escape_string($conn, $target_file);
    } else {
        redirect_with_error('Gagal mengunggah bukti pembayaran.');
    }
} elseif (strtoupper($payment_method) !== 'COD' && (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK)) {
    redirect_with_error('Bukti pembayaran wajib diunggah untuk metode pembayaran ini.');
}


// 4. Hitung Total Belanja
$total_amount = 0;

// Validasi format keranjang sebelum menghitung.
// Ini untuk menangani data sesi lama yang mungkin formatnya salah.
foreach ($_SESSION['cart'] as $item) {
    if (!is_array($item) || !isset($item['price']) || !isset($item['quantity'])) {
        // Format keranjang tidak valid. Kosongkan keranjang untuk mencegah error.
        unset($_SESSION['cart']); 
        redirect_with_error('Terjadi masalah dengan data keranjang Anda. Keranjang telah dikosongkan. Silakan tambahkan kembali produk dan coba lagi.');
    }
}

// Jika validasi lolos, baru hitung total.
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// 5. Transaksi Database
// 5. Transaksi Database
mysqli_begin_transaction($conn);

try {
    // Langkah 1: Validasi stok sebelum memproses lebih lanjut
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $int_product_id = (int)$product_id;
        $quantity_to_buy = $item['quantity'];

        // Ambil stok saat ini dengan lock untuk mencegah race condition
        $stmt_stock_check = $conn->prepare("SELECT name, stock FROM products WHERE id = ? FOR UPDATE");
        $stmt_stock_check->bind_param("i", $int_product_id);
        $stmt_stock_check->execute();
        $result = $stmt_stock_check->get_result();
        $product = $result->fetch_assoc();
        $stmt_stock_check->close();

        if (!$product) {
            throw new Exception("Produk dengan ID $int_product_id tidak ditemukan.");
        }

        if ($product['stock'] < $quantity_to_buy) {
            throw new Exception("Stok untuk produk '{$product['name']}' tidak mencukupi. Sisa stok: {$product['stock']}.");
        }
    }

    // Buat Order ID Unik
    $order_id = 'SNT' . time();

    // Insert ke tabel 'orders'
    $stmt_orders = $conn->prepare(
        "INSERT INTO orders (order_id, customer_id, total_amount, shipping_address, payment_method, payment_proof, status) 
         VALUES (?, ?, ?, ?, ?, ?, 'Pending')"
    );
    $stmt_orders->bind_param("ssdsss", $order_id, $customer_id, $total_amount, $shipping_address, $payment_method, $payment_proof_path);
    
    if (!$stmt_orders->execute()) {
        throw new Exception("Gagal menyimpan pesanan utama: " . $stmt_orders->error);
    }
    $real_order_id = $conn->insert_id;
    $stmt_orders->close();

    // Siapkan statement untuk insert item dan update stok
    $stmt_items = $conn->prepare(
        "INSERT INTO order_items (order_id, product_id, quantity, price) 
         VALUES (?, ?, ?, ?)"
    );
    $stmt_stock_update = $conn->prepare(
        "UPDATE products SET stock = stock - ? WHERE id = ?"
    );

    foreach ($_SESSION['cart'] as $product_id => $item) {
        $int_product_id = (int)$product_id;
        $quantity = $item['quantity'];

        // Insert item pesanan
        $stmt_items->bind_param("iiid", $real_order_id, $int_product_id, $quantity, $item['price']);
        if (!$stmt_items->execute()) {
            throw new Exception("Gagal menyimpan item pesanan untuk produk ID $int_product_id: " . $stmt_items->error);
        }

        // Update stok produk
        $stmt_stock_update->bind_param("ii", $quantity, $int_product_id);
        if (!$stmt_stock_update->execute()) {
            throw new Exception("Gagal memperbarui stok untuk produk ID $int_product_id: " . $stmt_stock_update->error);
        }
    }
    $stmt_items->close();
    $stmt_stock_update->close();

    // Jika semua berhasil, commit transaksi
    mysqli_commit($conn);

    // 6. Simpan ringkasan untuk halaman konfirmasi
    $_SESSION['last_order_summary'] = [
        'order_id' => $order_id,
        'total_amount' => $total_amount,
        'customer_name' => $_SESSION['user_name'] ?? 'Pelanggan'
    ];

    // 7. Kosongkan keranjang dan alihkan
    unset($_SESSION['cart']);
    header('Location: order_confirmation.php');
    exit();

} catch (Exception $e) {
    // Jika ada error, rollback transaksi
    mysqli_rollback($conn);
    // Alihkan dengan pesan error yang jelas
    redirect_with_error('Gagal memproses pesanan: ' . $e->getMessage());
}

?>
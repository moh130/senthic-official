<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'erp/db_connect.php';

// 1. Validasi & Keamanan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['user_id'], $_POST['order_id'], $_POST['items'], $_POST['reason'])) {
    $_SESSION['error_message'] = "Permintaan tidak lengkap.";
    header("Location: account.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_POST['order_id'];
$items_to_return = $_POST['items'];
$reason = trim(filter_var($_POST['reason'], FILTER_SANITIZE_STRING));

if (empty($reason) || empty($items_to_return)) {
    $_SESSION['error_message'] = "Silakan pilih produk dan berikan alasan pengembalian.";
    // Redirect back to the form
    header("Location: request-return.php?order_id=" . urlencode($order_id));
    exit();
}

// 2. Verifikasi Kepemilikan Pesanan
$stmt_verify = $conn->prepare("SELECT id FROM orders WHERE id = ? AND customer_id = ?");
$stmt_verify->bind_param("ii", $order_id, $user_id);
$stmt_verify->execute();
$result_verify = $stmt_verify->get_result();
if ($result_verify->num_rows === 0) {
    $_SESSION['error_message'] = "Pesanan tidak ditemukan.";
    header("Location: account.php");
    exit();
}
$stmt_verify->close();

// 3. Proses Pengembalian dengan Struktur Baru
$conn->begin_transaction();

try {
    // Langkah 1: Masukkan ke tabel 'returns'
    $stmt_return = $conn->prepare(
        "INSERT INTO returns (order_id, reason, status, request_date) 
         VALUES (?, ?, 'Pending', NOW())"
    );
    $stmt_return->bind_param("is", $order_id, $reason);
    $stmt_return->execute();
    
    // Dapatkan ID dari return yang baru saja dibuat
    $return_id = $conn->insert_id;
    $stmt_return->close();

    // Langkah 2: Masukkan setiap item ke tabel 'return_items'
    $stmt_items = $conn->prepare(
        "INSERT INTO return_items (return_id, product_id, quantity) 
         VALUES (?, ?, ?)"
    );

    foreach ($items_to_return as $order_item_id => $details) {
        if (!isset($details['product_id']) || !isset($details['quantity'])) {
            continue; // Lewati jika data tidak lengkap
        }

        $product_id = (int)$details['product_id'];
        $quantity = (int)$details['quantity'];

        if ($quantity <= 0) {
            continue; // Lewati jika kuantitas tidak valid
        }
        
        // TODO: Tambahan validasi untuk memastikan kuantitas yang dikembalikan tidak melebihi yang dipesan.

        $stmt_items->bind_param("iii", $return_id, $product_id, $quantity);
        $stmt_items->execute();
    }

    $stmt_items->close();
    $conn->commit();

    $_SESSION['success_message'] = "Permintaan pengembalian Anda telah berhasil dikirim dan sedang ditinjau.";
    header("Location: account.php#return-history"); // Arahkan langsung ke tab riwayat
    exit();

} catch (Exception $e) {
    $conn->rollback();
    error_log("Return submission failed: " . $e->getMessage()); // Log error untuk debugging
    $_SESSION['error_message'] = "Terjadi kesalahan saat mengirim permintaan: " . $e->getMessage();
    header("Location: request-return.php?order_id=" . urlencode($order_id));
    exit();
}

?>
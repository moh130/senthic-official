<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'erp/db_connect.php';
$page_title = 'Ajukan Pengembalian - Senthic-Official';

// 1. Validasi & Keamanan
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    header("Location: account.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id_str = $_GET['order_id'];

// 2. Ambil Data Pesanan
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND customer_id = ? AND status = 'Completed'");
$stmt_order->bind_param("si", $order_id_str, $user_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();
$order = $result_order->fetch_assoc();
$stmt_order->close();

if (!$order) {
    // Redirect if order not found, not completed, or doesn't belong to the user
    $_SESSION['error_message'] = "Pengajuan pengembalian tidak valid atau pesanan belum selesai.";
    header("Location: account.php");
    exit();
}

// 3. Ambil Item-item Pesanan
$stmt_items = $conn->prepare(
    "SELECT oi.id as order_item_id, oi.product_id, oi.quantity, p.name as product_name, p.image as product_image 
     FROM order_items oi 
     JOIN products p ON oi.product_id = p.id 
     WHERE oi.order_id = ?"
);
$stmt_items->bind_param("i", $order['id']);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$order_items = [];
while ($item = $result_items->fetch_assoc()) {
    $order_items[] = $item;
}
$stmt_items->close();

include 'header.php';
?>

<link rel="stylesheet" href="assets/css/cart_styles.css">
<style>
.return-request-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 2rem;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.return-request-header h1 {
    font-size: 1.8rem;
}

.return-item {
    display: flex;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.return-item-image img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 5px;
    margin-right: 1rem;
}

.return-item-info {
    flex-grow: 1;
}

.quantity-input {
    width: 70px;
    padding: 0.5rem;
    text-align: center;
}

.form-group {
    margin-top: 1.5rem;
}

textarea {
    width: 100%;
    padding: 0.8rem;
    border-radius: 5px;
    border: 1px solid #ddd;
}

.btn-submit-return {
    display: block;
    width: 100%;
    padding: 1rem;
    margin-top: 1.5rem;
    background-color: #c8a97e;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1.1rem;
    cursor: pointer;
}

.btn-submit-return:hover {
    background-color: #b8996e;
}
</style>

<main class="return-request-container">
    <div class="return-request-header">
        <h1>Ajukan Pengembalian</h1>
        <p>Untuk Pesanan: <strong><?php echo htmlspecialchars($order_id_str); ?></strong></p>
    </div>

    <form action="submit-return-request.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

        <h4>Pilih Produk dan Jumlah yang Akan Dikembalikan:</h4>

        <?php foreach ($order_items as $item): ?>
        <div class="return-item">
            <input type="checkbox" name="items[<?php echo $item['order_item_id']; ?>][product_id]"
                value="<?php echo $item['product_id']; ?>" style="margin-right: 1rem;">
            <div class="return-item-image">
                <img src="assets/images/uploads/<?php echo htmlspecialchars($item['product_image']); ?>"
                    alt="<?php echo htmlspecialchars($item['product_name']); ?>">
            </div>
            <div class="return-item-info">
                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                <p>Jumlah Dipesan: <?php echo $item['quantity']; ?></p>
            </div>
            <div class="return-item-quantity">
                <label for="quantity_<?php echo $item['order_item_id']; ?>">Jumlah Kembali:</label>
                <input type="number" id="quantity_<?php echo $item['order_item_id']; ?>"
                    name="items[<?php echo $item['order_item_id']; ?>][quantity]" class="quantity-input" value="1"
                    min="1" max="<?php echo $item['quantity']; ?>">
            </div>
        </div>
        <?php endforeach; ?>

        <div class="form-group">
            <label for="reason">
                <h4>Alasan Pengembalian:</h4>
            </label>
            <textarea id="reason" name="reason" rows="5"
                placeholder="Contoh: Produk yang diterima rusak, ukuran tidak sesuai, dll." required></textarea>
        </div>

        <button type="submit" class="btn-submit-return">Kirim Permintaan</button>
    </form>

</main>

<?php include 'footer.php'; ?>
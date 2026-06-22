<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'erp/db_connect.php';
$page_title = 'Detail Pesanan - Senthic-Official';

// 1. Validasi & Keamanan
// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Pastikan ada order_id yang dikirim melalui URL
if (!isset($_GET['order_id'])) {
    header("Location: account.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

// 2. Ambil Data Pesanan Utama
// Ambil data pesanan dari tabel 'orders' dan pastikan pesanan ini milik user yang sedang login
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND customer_id = ?");
$stmt_order->bind_param("si", $order_id, $user_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();
$order = $result_order->fetch_assoc();
$stmt_order->close();

// Jika pesanan tidak ditemukan atau bukan milik user, kembalikan ke halaman akun
if (!$order) {
    header("Location: account.php");
    exit();
}

// 3. Ambil Item-item Pesanan
// Ambil semua item yang terkait dengan order_id ini
$stmt_items = $conn->prepare(
    "SELECT oi.*, p.name as product_name, p.image as product_image 
     FROM order_items oi 
     JOIN products p ON oi.product_id = p.id 
     WHERE oi.order_id = ?"
);
// Menggunakan ID numerik dari tabel order untuk join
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
.order-details-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 2rem;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.order-details-header {
    border-bottom: 1px solid #eee;
    padding-bottom: 1rem;
    margin-bottom: 2rem;
}

.order-details-header h1 {
    font-size: 1.8rem;
    margin: 0;
}

.order-details-header p {
    color: #666;
    margin: 0.2rem 0;
}

.order-summary,
.shipping-details {
    margin-bottom: 2rem;
}

.order-summary h2,
.shipping-details h2 {
    font-size: 1.3rem;
    border-bottom: 2px solid #f0e68c;
    padding-bottom: 0.5rem;
    margin-bottom: 1rem;
}

.product-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f5f5f5;
}

.product-item:last-child {
    border-bottom: none;
}

.product-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 5px;
    margin-right: 1rem;
}

.product-info {
    flex-grow: 1;
}

.product-info h4 {
    margin: 0;
    font-size: 1rem;
}

.product-info p {
    margin: 0.2rem 0;
    color: #777;
    font-size: 0.9rem;
}

.product-price {
    font-weight: bold;
    font-size: 1rem;
    text-align: right;
}

.order-total {
    text-align: right;
    margin-top: 1rem;
    font-size: 1.2rem;
    font-weight: bold;
}

.shipping-details p {
    margin: 0.5rem 0;
    line-height: 1.6;
}

.back-link {
    display: inline-block;
    margin-top: 2rem;
    text-decoration: none;
    color: #333;
    font-weight: bold;
}

.back-link:hover {
    color: #c8a97e;
}
</style>

<main class="order-details-container">
    <div class="order-details-header">
        <h1>Detail Pesanan</h1>
        <p><strong>Nomor Pesanan:</strong> <?php echo htmlspecialchars($order['order_id']); ?></p>
        <p><strong>Tanggal Pesanan:</strong> <?php echo date('d F Y', strtotime($order['order_date'])); ?></p>
        <p><strong>Status:</strong> <span
                class="status-<?php echo strtolower(htmlspecialchars($order['status'])); ?>"><?php echo htmlspecialchars($order['status']); ?></span>
        </p>
    </div>

    <div class="order-summary">
        <h2>Ringkasan Pesanan</h2>
        <?php foreach ($order_items as $item): ?>
        <div class="product-item">
            <div class="product-image">
                <img src="assets/images/uploads/<?php echo htmlspecialchars($item['product_image']); ?>"
                    alt="<?php echo htmlspecialchars($item['product_name']); ?>">
            </div>
            <div class="product-info">
                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                <p>Jumlah: <?php echo htmlspecialchars($item['quantity']); ?></p>
            </div>
            <div class="product-price">
                Rp <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="order-total">
            Total: Rp <?php echo number_format($order['total_amount'], 2, ',', '.'); ?>
        </div>
    </div>

    <div class="shipping-details">
        <h2>Alamat Pengiriman</h2>
        <p><?php echo htmlspecialchars($order['shipping_address']); ?></p>
    </div>

    <a href="account.php" class="back-link">&larr; Kembali ke Akun Saya</a>

    <?php if ($order['status'] == 'Completed'): ?>
    <a href="request-return.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>" class="btn-request-return"
        style="display: block; text-align: center; margin-top: 1rem; padding: 0.8rem; background-color: #c8a97e; color: white; text-decoration: none; border-radius: 5px;">Ajukan
        Pengembalian</a>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
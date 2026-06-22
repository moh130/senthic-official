<?php
session_start();

// Jika tidak ada ringkasan pesanan di session, alihkan ke halaman utama
if (!isset($_SESSION['last_order_summary'])) {
    header("Location: index.php");
    exit();
}

// Ambil detail pesanan dari session
$summary = $_SESSION['last_order_summary'];

// Hapus data dari session agar tidak muncul lagi jika halaman di-refresh
unset($_SESSION['last_order_summary']);

$page_title = 'Pesanan Diterima - Senthic-Official';
include 'header.php';
?>

<main class="container order-confirmation-page">
    <div class="confirmation-box">
        <div class="confirmation-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path
                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
            </svg>
        </div>
        <h1 class="confirmation-title">Terima Kasih, <?php echo htmlspecialchars($summary['customer_name']); ?>!</h1>
        <p class="confirmation-text">Pesanan Anda telah berhasil kami terima.</p>

        <div class="order-summary-highlight">
            <p><strong>Nomor Pesanan:</strong> <?php echo htmlspecialchars($summary['order_id']); ?></p>
            <p><strong>Total Pembayaran:</strong> <span
                    class="total-amount">Rp <?php echo number_format($summary['total_amount'], 2, ',', '.'); ?></span></p>
        </div>

        <p class="next-steps">Kami telah mengirimkan email konfirmasi ke alamat Anda. Silakan periksa kotak masuk Anda
            untuk detail lebih lanjut mengenai pembayaran dan pengiriman.</p>

        <a href="products.php" class="btn-gold-outline">Lanjut Belanja</a>
    </div>
</main>

<?php include 'footer.php'; ?>
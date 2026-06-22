<?php
$page_title = 'Promo & Diskon - Senthic-Official';
include 'header.php';
?>

<div class="container promo-page-v2">
    <section class="promo-header-v2">
        <h1 class="section-title-v2">Penawaran Eksklusif Senthic</h1>
        <p class="page-intro-v2">
            Temukan koleksi parfum mewah kami dengan penawaran spesial yang tak tertandingi. Jangan lewatkan kesempatan
            untuk memiliki aroma favorit Anda dengan harga terbaik.
        </p>
    </section>

    <section class="promo-grid-v2">
        <!-- Promo Card 1 -->
        <div class="promo-card-v2">
            <div class="promo-image-wrapper">
                <img src="assets/images/parfum1.jpeg" alt="Diskon 20% Semua Parfum">
                <span class="promo-badge">Hemat 20%</span>
            </div>
            <div class="promo-content-v2">
                <h3 class="promo-title-v2">Diskon 20% untuk Semua Parfum!</h3>
                <p class="promo-description-v2">Nikmati potongan harga 20% untuk setiap pembelian parfum apa pun.
                    Berlaku hingga akhir bulan ini.</p>
                <div class="promo-action-v2">
                    <span class="promo-code-v2">Kode: SENTHIC20</span>
                    <button class="btn-copy-promo" data-promo-code="SENTHIC20">Salin Kode</button>
                </div>
                <a href="products.php" class="btn-gold-outline">Belanja Sekarang</a>
            </div>
        </div>

        <!-- Promo Card 2 -->
        <div class="promo-card-v2">
            <div class="promo-image-wrapper">
                <img src="assets/images/parfum2.jpeg" alt="Beli 2 Gratis 1">
                <span class="promo-badge">Beli 2 Gratis 1</span>
            </div>
            <div class="promo-content-v2">
                <h3 class="promo-title-v2">Beli 2 Parfum, Gratis 1 Mini Size!</h3>
                <p class="promo-description-v2">Setiap pembelian 2 parfum ukuran standar, dapatkan 1 parfum mini size
                    secara gratis. Pilihan terbatas.</p>
                <div class="promo-action-v2">
                    <span class="promo-code-v2">Tidak perlu kode</span>
                    <span class="promo-info-text">Otomatis di keranjang</span>
                </div>
                <a href="products.php" class="btn-gold-outline">Lihat Produk</a>
            </div>
        </div>

        <!-- Promo Card 3 -->
        <div class="promo-card-v2">
            <div class="promo-image-wrapper">
                <img src="assets/images/parfum3.jpeg" alt="Gratis Ongkir">
                <span class="promo-badge">Gratis Ongkir</span>
            </div>
            <div class="promo-content-v2">
                <h3 class="promo-title-v2">Gratis Ongkir Seluruh Indonesia!</h3>
                <p class="promo-description-v2">Belanja minimal Rp 300.000 dan dapatkan gratis ongkos kirim ke seluruh
                    wilayah Indonesia.</p>
                <div class="promo-action-v2">
                    <span class="promo-code-v2">Kode: FREEONGKIR</span>
                    <button class="btn-copy-promo" data-promo-code="FREEONGKIR">Salin Kode</button>
                </div>
                <a href="products.php" class="btn-gold-outline">Mulai Belanja</a>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const copyButtons = document.querySelectorAll('.btn-copy-promo');
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const promoCode = this.getAttribute('data-promo-code');
            navigator.clipboard.writeText(promoCode).then(() => {
                const originalText = this.textContent;
                this.textContent = 'Disalin!';
                setTimeout(() => {
                    this.textContent = originalText;
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin kode: ', err);
            });
        });
    });
});
</script>

<?php include 'footer.php'; ?>
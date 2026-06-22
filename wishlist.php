<?php
$page_title = 'Wishlist - Senthic-Official';
include 'header.php';
?>

<div class="container">
    <section class="page-section">
        <h2>Wishlist Saya</h2>

        <!-- Tampilan jika wishlist tidak kosong -->
        <div class="wishlist-container">
            <table class="wishlist-table">
                <thead>
                    <tr>
                        <th colspan="2">Produk</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Item 1 -->
                    <tr>
                        <td class="wishlist-image">
                            <img src="assets/images/parfum1.jpeg" alt="Parfum Elegan">
                        </td>
                        <td class="wishlist-details">
                            <h4>Parfum Elegan</h4>
                            <p>Stok: Tersedia</p>
                        </td>
                        <td class="wishlist-price">Rp 250.000</td>
                        <td class="wishlist-actions">
                            <button class="btn btn-primary">Tambah ke Keranjang</button>
                            <button class="btn-remove">Hapus</button>
                        </td>
                    </tr>
                    <!-- Item 2 -->
                    <tr>
                        <td class="wishlist-image">
                            <img src="assets/images/parfum3.jpeg" alt="Parfum Unisex">
                        </td>
                        <td class="wishlist-details">
                            <h4>Parfum Unisex</h4>
                            <p>Stok: Tersedia</p>
                        </td>
                        <td class="wishlist-price">Rp 220.000</td>
                        <td class="wishlist-actions">
                            <button class="btn btn-primary">Tambah ke Keranjang</button>
                            <button class="btn-remove">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Tampilan jika wishlist kosong -->
        <!-- 
        <div class="empty-wishlist">
            <p>Wishlist Anda masih kosong.</p>
            <a href="products.php" class="btn btn-primary">Mulai Belanja</a>
        </div> 
        -->

    </section>
</div>

<?php include 'footer.php'; ?>
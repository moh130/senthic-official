<?php
  $page_title = 'Produk - Senthic-Official';
  include 'header.php';
  require_once 'erp/db_connect.php'; // Menghubungkan ke database

// Mengambil produk dari database
$result = $conn->query("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC");

// Periksa apakah query berhasil
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<div class="container">
    <section class="catalog">
        <h2 class="section-title">Semua Produk</h2>
        <div class="product-grid">
            <?php
            if ($result && $result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    $product_id = $product['id'];
                    $product_name = htmlspecialchars($product['name']);
                    $product_description = htmlspecialchars($product['description']);
                    $product_price = $product['price'];
                    $product_image = htmlspecialchars($product['image']);
                    $discount_percentage = $product['discount_percentage'] ?? 0;

                    // Tentukan path gambar. Gunakan gambar default jika tidak ada.
                    $image_path = 'assets/images/uploads/' . $product_image;
                    if (empty($product_image) || !file_exists($image_path)) {
                        $image_path = 'assets/images/parfum1.jpeg'; // Path ke gambar default
                    }

                    // Hitung harga diskon
                    $has_discount = $discount_percentage > 0;
                    $discounted_price = $product_price * (1 - $discount_percentage / 100);
                    ?>

            <!-- Kartu Produk - Strukturnya sekarang identik dengan halaman utama -->
            <div class="product-card-gold">
                <div class="product-image-wrapper">
                    <a href="product-detail.php?id=<?php echo $product_id; ?>">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo $product_name; ?>">
                    </a>
                    <?php if ($has_discount): ?>
                    <span class="discount-label"><?php echo round($discount_percentage); ?>% OFF</span>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3 class="product-title">
                        <a href="product-detail.php?id=<?php echo $product_id; ?>"
                            style="text-decoration: none; color: inherit;"><?php echo $product_name; ?></a>
                    </h3>
                    <p class="product-description"><?php echo $product_description; ?></p>
                    <div class="price-container">
                        <?php if ($has_discount): ?>
                        <p class="new-price">Rp <?php echo number_format($discounted_price, 0, ',', '.'); ?></p>
                        <p class="old-price">Rp <?php echo number_format($product_price, 0, ',', '.'); ?></p>
                        <?php else: ?>
                        <p class="new-price">Rp <?php echo number_format($product_price, 0, ',', '.'); ?></p>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="add-to-cart-btn-gold ajax-add-to-cart"
                        data-product-id="<?php echo $product_id; ?>">Add to Cart</button>
                </div>
            </div>

            <?php
                }
            } else {
                echo "<p>Saat ini belum ada produk yang tersedia.</p>";
            }
            $conn->close();
            ?>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.ajax-add-to-cart');
    const cartItemCountElement = document.getElementById('cart-item-count');

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const originalText = this.textContent;

            // Disable button and show feedback
            this.disabled = true;
            this.textContent = 'Adding...';

            const formData = new FormData();
            formData.append('action', 'add');
            formData.append('product_id', productId);

            fetch('update_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart count in header
                        if (cartItemCountElement) {
                            cartItemCountElement.textContent = data.cart_count;
                        }

                        // Visual feedback on button
                        this.textContent = 'Added!';
                        setTimeout(() => {
                            this.disabled = false;
                            this.textContent = originalText;
                        }, 1500); // Reset after 1.5 seconds

                    } else {
                        // Handle error
                        console.error('Error:', data.message);
                        alert('Failed to add product to cart.');
                        this.disabled = false;
                        this.textContent = originalText;
                    }
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    alert('An error occurred. Please try again.');
                    this.disabled = false;
                    this.textContent = originalText;
                });
        });
    });
});
</script>

<?php include 'footer.php'; ?>
<?php
$page_title = 'Senthic-Official - Your Signature Scent';
include 'header.php';
require_once 'erp/db_connect.php'; // Menghubungkan ke database
?>

<!-- 1. Hero Section Dinamis -->
<?php
// Mengambil banner yang aktif dari database
$banner_result = $conn->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY id DESC");
$banners = [];
if ($banner_result && $banner_result->num_rows > 0) {
    while ($row = $banner_result->fetch_assoc()) {
        $banners[] = $row;
    }
}
?>

<section class="hero-section">
    <?php if (!empty($banners)): ?>
    <div id="hero-carousel" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <?php foreach ($banners as $index => $banner): ?>
            <li data-target="#hero-carousel" data-slide-to="<?php echo $index; ?>"
                class="<?php echo $index == 0 ? 'active' : ''; ?>"></li>
            <?php endforeach; ?>
        </ol>
        <div class="carousel-inner">
            <?php foreach ($banners as $index => $banner): ?>
            <div class="carousel-item <?php echo $index == 0 ? 'active' : ''; ?>"
                style="background-image: url('/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($banner['image_path']); ?>');">
                <div class="hero-content">
                    <h1><?php echo htmlspecialchars($banner['title']); ?></h1>
                    <p><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                    <?php if (!empty($banner['button_text']) && !empty($banner['button_link'])): ?>
                    <a href="<?php echo htmlspecialchars($banner['button_link']); ?>"
                        class="btn-gold"><?php echo htmlspecialchars($banner['button_text']); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <a class="carousel-control-prev" href="#hero-carousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#hero-carousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    <?php else: ?>
    <!-- Fallback/Default Banner jika tidak ada banner aktif di DB -->
    <div class="hero-content">
        <h1>Senthic</h1>
        <p>Discover the essence of elegance and sophistication.</p>
        <a href="products.php" class="btn-gold">Shop Now</a>
    </div>
    <?php endif; ?>
</section>

<!-- 2. Catalog Produk - Desain Hitam & Emas -->
<section class="catalog">
    <div class="container">
        <h2 class="section-title">Our Exclusive Collection</h2>
        <div class="product-grid">
            <?php
            // Mengambil 3 produk terbaru dari database, termasuk stok
            $result = $conn->query("SELECT *, stock FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT 3");

            if ($result && $result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    $product_id = $product['id'];
                    $product_name = htmlspecialchars($product['name']);
                    $product_description = htmlspecialchars($product['description']);
                    $product_price = $product['price'];
                    $product_image = htmlspecialchars($product['image']);
                    $discount_percentage = $product['discount_percentage'] ?? 0;
                    $product_stock = $product['stock'];

                    // Tentukan path gambar
                    $image_path = 'assets/images/uploads/' . $product_image;
                    if (empty($product_image) || !file_exists($image_path)) {
                        $image_path = 'assets/images/parfum1.jpeg';
                    }

                    // Hitung harga diskon
                    $has_discount = $discount_percentage > 0;
                    $discounted_price = $product_price * (1 - $discount_percentage / 100);
            ?>
            <div class="product-card-gold">
                <div class="product-image-wrapper">
                    <a href="product-detail.php?id=<?php echo $product_id; ?>">
                        <img src="<?php echo $image_path; ?>" alt="<?php echo $product_name; ?>">
                    </a>
                    <?php if ($has_discount): ?>
                    <span class="discount-label"><?php echo round($discount_percentage); ?>% OFF</span>
                    <?php endif; ?>
                    <?php if ($product_stock <= 0): ?>
                    <span class="stock-label out-of-stock">Habis</span>
                    <?php elseif ($product_stock < 10): ?>
                    <span class="stock-label limited-stock">Stok Terbatas</span>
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
                        data-product-id="<?php echo $product_id; ?>"
                        <?php echo ($product_stock <= 0) ? 'disabled' : ''; ?>>
                        <?php echo ($product_stock <= 0) ? 'Habis' : 'Add to Cart'; ?>
                    </button>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p>Saat ini belum ada produk yang tersedia.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Best Sellers Section (DINONAKTIFKAN SEMENTARA UNTUK DEBUGGING) -->
<?php /*
<section class="catalog">
    <div class="container">
        <h2 class="section-title">Best Sellers</h2>
        <div class="product-grid">
            <?php
            // Mengambil produk terlaris
            $best_sellers_query = "
                SELECT p.*, SUM(oi.quantity) as total_sold, p.stock
                FROM products p
                JOIN order_items oi ON p.id = oi.product_id
                GROUP BY p.id
                ORDER BY total_sold DESC
                LIMIT 3
            ";
            $best_sellers_result = $conn->query($best_sellers_query);

            if ($best_sellers_result && $best_sellers_result->num_rows > 0) {
                while ($product = $best_sellers_result->fetch_assoc()) {
                    $product_id = $product['id'];
                    $product_name = htmlspecialchars($product['name']);
                    $product_description = htmlspecialchars($product['description']);
                    $product_price = $product['price'];
                    $product_image = htmlspecialchars($product['image']);
                    $discount_percentage = $product['discount_percentage'] ?? 0;
                    $product_stock = $product['stock'];

                    $image_path = 'assets/images/uploads/' . $product_image;
                    if (empty($product_image) || !file_exists($image_path)) {
                        $image_path = 'assets/images/parfum1.jpeg'; // Default image
                    }

                    $has_discount = $discount_percentage > 0;
                    $discounted_price = $product_price * (1 - $discount_percentage / 100);
            ?>
<div class="product-card-gold">
    <div class="product-image-wrapper">
        <a href="product-detail.php?id=<?php echo $product_id; ?>">
            <img src="<?php echo $image_path; ?>" alt="<?php echo $product_name; ?>">
        </a>
        <?php if ($has_discount): ?>
        <span class="discount-label"><?php echo round($discount_percentage); ?>% OFF</span>
        <?php endif; ?>
        <?php if ($product_stock <= 0): ?>
        <span class="stock-label out-of-stock">Habis</span>
        <?php elseif ($product_stock < 10): ?>
        <span class="stock-label limited-stock">Stok Terbatas</span>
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
        <button type="button" class="add-to-cart-btn-gold ajax-add-to-cart" data-product-id="<?php echo $product_id; ?>"
            <?php echo ($product_stock <= 0) ? 'disabled' : ''; ?>>
            <?php echo ($product_stock <= 0) ? 'Habis' : 'Add to Cart'; ?>
        </button>
    </div>
</div>
<?php
                }
            } else {
                echo "<p>Data penjualan belum tersedia untuk menampilkan produk terlaris.</p>";
            }
            ?>
</div>
</div>
</section>
*/ ?>

<!-- 3. Banner Promosi Emas Bercahaya -->
<section class="promo-banner-gold">
    <div class="container">
        <div class="promo-content">
            <div class="sparkle-line"></div>
            <h2>Diskon Spesial Akhir Pekan!</h2>
            <p>Nikmati penawaran eksklusif dengan kilau kemewahan. Waktu terbatas!</p>
            <div id="countdown-timer" class="countdown">
                <div class="time-box"><span id="days">00</span><small>Hari</small></div>
                <div class="time-box"><span id="hours">00</span><small>Jam</small></div>
                <div class="time-box"><span id="minutes">00</span><small>Menit</small></div>
                <div class="time-box"><span id="seconds">00</span><small>Detik</small></div>
            </div>
            <div class="sparkle-line"></div>
        </div>
    </div>
</section>

<script>
// Set tanggal akhir countdown (misal: 3 hari dari sekarang)
const countdownDate = new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).getTime();

const countdownFunction = setInterval(() => {
    const now = new Date().getTime();
    const distance = countdownDate - now;

    // Perhitungan waktu
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Tampilkan hasil di elemen
    document.getElementById("days").innerText = days.toString().padStart(2, '0');
    document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
    document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
    document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');

    // Jika countdown selesai
    if (distance < 0) {
        clearInterval(countdownFunction);
        document.getElementById("countdown-timer").innerHTML = "PROMO BERAKHIR";
    }
}, 1000);
</script>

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

<!-- 4. Testimonials Section -->
<style>
.testimonials-section {
    padding: 80px 0;
    background-color: var(--color-black, #000000); /* Black background to match theme */
}

.testimonials-section .section-title {
    color: var(--color-white, #ffffff); /* White title */
    margin-bottom: 50px;
}

.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.testimonial-card {
    background-color: #1a1a1a; /* Dark card background */
    border: 1px solid var(--color-gold-dark, #CDA434); /* Gold border */
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    padding: 30px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.testimonial-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.15); /* Goldish shadow on hover */
}

.testimonial-image {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 4px solid var(--color-gold, #FFD700); /* Gold border for image */
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
}

.testimonial-name {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--color-white, #ffffff); /* White text */
    margin-bottom: 5px;
}

.testimonial-product {
    font-size: 0.9rem;
    color: var(--color-grey-light, #cccccc); /* Light grey text */
    margin-bottom: 15px;
}

.rating-stars {
    color: var(--color-gold, #FFD700); /* Gold color for stars */
    margin-bottom: 15px;
}

.rating-stars .star {
    font-size: 1.3rem;
}

.testimonial-comment {
    font-size: 1rem;
    color: var(--color-grey-light, #cccccc); /* Light grey text */
    line-height: 1.6;
    font-style: italic;
}

.testimonial-comment::before {
    content: '“';
    font-size: 2rem;
    color: var(--color-grey-dark, #888888); /* Darker grey for quotes */
    margin-right: 5px;
    vertical-align: -10px;
}

.testimonial-comment::after {
    content: '”';
    font-size: 2rem;
    color: var(--color-grey-dark, #888888); /* Darker grey for quotes */
    margin-left: 5px;
    vertical-align: -10px;
}
</style>

<?php
// Fetch approved testimonials along with product names
$testimonial_query = "
    SELECT t.customer_name, t.customer_photo, t.rating, t.comment, p.name as product_name
    FROM testimonials t
    JOIN products p ON t.product_id = p.id
    WHERE t.status = 'approved'
    ORDER BY t.created_at DESC
    LIMIT 3
";
$testimonials_result = $conn->query($testimonial_query);
?>

<?php if ($testimonials_result && $testimonials_result->num_rows > 0): ?>
<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="testimonial-grid">
            <?php while ($testimonial = $testimonials_result->fetch_assoc()): ?>
            <div class="testimonial-card">
                <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($testimonial['customer_photo']); ?>"
                    alt="Photo of <?php echo htmlspecialchars($testimonial['customer_name']); ?>" class="testimonial-image">
                <h3 class="testimonial-name"><?php echo htmlspecialchars($testimonial['customer_name']); ?></h3>
                <p class="testimonial-product">Reviewed:
                    <strong><?php echo htmlspecialchars($testimonial['product_name']); ?></strong>
                </p>
                <div class="rating-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                    <span class="star"><?php echo ($i < $testimonial['rating']) ? '★' : '☆'; ?></span>
                    <?php endfor; ?>
                </div>
                <p class="testimonial-comment"><?php echo htmlspecialchars($testimonial['comment']); ?></p>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>
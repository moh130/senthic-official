<?php
session_start();
require_once 'erp/db_connect.php';

$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    echo "Product not found.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit;
}

include 'header.php';
?>

<!-- Style untuk notifikasi kustom -->
<style>
.alert-senthic-success {
    background-color: var(--color-gold);
    color: var(--color-black);
    border-color: var(--color-gold-dark);
    font-family: var(--font-body);
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem;
}

.alert-senthic-danger {
    background-color: #8B0000;
    /* Dark Red */
    color: var(--color-white);
    border-color: #660000;
    font-family: var(--font-body);
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem;
}
</style>

<style>
*,
*::before,
*::after {
    box-sizing: border-box;
}

.main-content {
    padding: 2rem 1rem;
}

.product-detail-container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 0 auto;
    gap: 2rem;
    align-items: flex-start;
}

.product-detail-image {
    flex: 1 1 500px;
    /* Let it grow and shrink, with a base of 500px */
    max-width: 500px;
}

.product-detail-image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.product-detail-info {
    flex: 1 1 calc(100% - 500px - 2rem);
    /* Take remaining space */
    padding-left: 2rem;
}

.product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    /* Allow wrapping for smaller screens */
}

.product-detail-info h1 {
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 0;
    margin-right: 1rem;
    /* Add some space between title and branding */
}

.senthic-branding {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-shrink: 0;
}

.senthic-branding img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}

.senthic-branding p {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    color: #666;
}

.price-container .old-price {
    text-decoration: line-through;
    color: #95a5a6;
    font-size: 1.2rem;
    margin-left: 10px;
}

.discount-label-detail {
    position: absolute;
    top: 15px;
    left: 15px;
    background-color: #e74c3c;
    color: white;
    padding: 5px 10px;
    font-size: 1rem;
    font-weight: bold;
    border-radius: 5px;
    z-index: 10;
}

.product-detail-image {
    position: relative;
    /* Diperlukan untuk positioning absolut dari label diskon */
    flex: 1 1 500px;
    max-width: 500px;
}

.product-detail-info .price {
    font-size: 2rem;
    color: #c0392b;
    margin-bottom: 1.5rem;
    font-weight: 500;
}

.product-detail-info .description {
    font-size: 1rem;
    line-height: 1.7;
    color: #555;
    margin-bottom: 2rem;
}

.product-detail-info form .quantity-selector {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.product-detail-info form .quantity-selector label {
    font-size: 1rem;
    margin-right: 1rem;
}

.product-detail-info form .quantity-selector input {
    width: 70px;
    padding: 0.5rem;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.product-detail-info form .btn-primary {
    padding: 12px 30px;
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    background-color: #333;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.product-detail-info form .btn-primary:hover {
    background-color: #555;
}

@media (max-width: 992px) {

    /* Adjust breakpoint for better responsiveness */
    .product-detail-info {
        flex-basis: 100%;
        /* Take full width on smaller screens */
        padding-left: 0;
    }

    .product-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .product-detail-info h1 {
        font-size: 2rem;
    }

    .price-container .new-price,
    .price-container .old-price {
        font-size: 1.5rem;
        /* Sesuaikan ukuran font untuk layar kecil */
    }
}

.reviews-section {
    max-width: 1200px;
    margin: 3rem auto 0 auto;
    padding: 2rem;
    background-color: var(--color-black, #000);
    border-radius: 10px;
}

.reviews-section h2 {
    color: var(--color-white, #fff);
    text-align: center;
    margin-bottom: 2rem;
}

.reviews-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

.review-card {
    background-color: #1a1a1a;
    border: 1px solid var(--color-gold, #FFD700);
    border-radius: 0.5rem;
    padding: 1.5rem;
    color: var(--color-light-gray, #ccc);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.review-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
}

.review-header {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.review-author-img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    margin-right: 1rem;
    object-fit: cover;
    border: 2px solid var(--color-gold, #FFD700);
}

.review-author-info {
    display: flex;
    flex-direction: column;
}

.review-author-name {
    font-weight: bold;
    margin-bottom: 0.25rem;
    color: var(--color-white, #fff);
}

.star-rating-display .star {
    color: #444; /* Warna bintang kosong */
    font-size: 1rem;
}

.star-rating-display .star.filled {
    color: var(--color-gold, #ffc107);
}

.review-text {
    font-size: 0.95rem;
    line-height: 1.6;
    font-style: italic;
}

.write-review-section {
    margin-top: 3rem;
    padding: 2rem;
    background-color: #1a1a1a;
    border: 1px solid var(--color-gold, #FFD700);
    border-radius: 0.5rem;
}

.write-review-section h3 {
    color: var(--color-white, #fff);
    text-align: center;
    margin-bottom: 1.5rem;
}

.testimonial-form .form-group {
    margin-bottom: 1.5rem;
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label {
    font-size: 2rem;
    color: #e0e0e0;
    cursor: pointer;
    transition: color 0.2s;
}

.star-rating input[type="radio"]:checked~label,
.star-rating label:hover,
.star-rating label:hover~label {
    color: #ffc107;
}

.alert {
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.alert-info {
    color: #0c5460;
    background-color: #d1ecf1;
    border-color: #bee5eb;
}

.alert-warning {
    color: #856404;
    background-color: #fff3cd;
    border-color: #ffeeba;
}
}
</style>

<?php
// Ambil detail produk
$product_name = htmlspecialchars($product['name']);
$product_description = nl2br(htmlspecialchars($product['description']));
$product_image = htmlspecialchars($product['image']);
$product_price = $product['price'];
$product_stock = $product['stock'];
$discount_percentage = $product['discount_percentage'] ?? 0;

// Hitung harga diskon
$has_discount = $discount_percentage > 0;
$discounted_price = $product_price * (1 - $discount_percentage / 100);

// Tentukan path gambar
$image_path = '/senthic-official/assets/images/uploads/' . $product_image;
if (empty($product_image) || !file_exists($_SERVER['DOCUMENT_ROOT'] . $image_path)) {
    $image_path = '/senthic-official/assets/images/parfum1.jpeg';
}
?>

<main class="main-content">
    <div class="product-detail-container">
        <div class="product-detail-image">
            <?php if ($has_discount): ?>
            <span class="discount-label-detail"><?php echo round($discount_percentage); ?>% OFF</span>
            <?php endif; ?>
            <img src="<?php echo $image_path; ?>" alt="<?php echo $product_name; ?>">
        </div>
        <div class="product-detail-info">
            <div class="product-header">
                <h1><?php echo $product_name; ?></h1>
                <div class="senthic-branding">
                    <img src="/senthic-official/assets/images/logo.jpeg" alt="Senthic Logo">
                    <p>Senthic</p>
                </div>
            </div>

            <div class="price-container">
                <?php if ($has_discount): ?>
                <span class="new-price">Rp <?php echo number_format($discounted_price, 2, ',', '.'); ?></span>
                <span class="old-price">Rp <?php echo number_format($product_price, 2, ',', '.'); ?></span>
                <?php else: ?>
                <span class="new-price">Rp <?php echo number_format($product_price, 2, ',', '.'); ?></span>
                <?php endif; ?>
            </div>

            <p class="description"><?php echo $product_description; ?></p>

            <form action="cart.php" method="post">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1"
                        max="<?php echo $product_stock; ?>">
                </div>
                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- Bagian Testimoni/Ulasan -->
    <div class="reviews-section">
        <h2>Ulasan Pelanggan</h2>

        <?php
        // Ambil testimoni yang sudah disetujui untuk produk ini
        $reviews_stmt = $conn->prepare("SELECT * FROM testimonials WHERE product_id = ? AND status = 'approved' ORDER BY created_at DESC");
        $reviews_stmt->bind_param("i", $product_id);
        $reviews_stmt->execute();
        $reviews_result = $reviews_stmt->get_result();
        ?>

        <?php if ($reviews_result->num_rows > 0): ?>
        <div class="reviews-grid">
            <?php while ($review = $reviews_result->fetch_assoc()): ?>
            <div class="review-card">
                <div class="review-header">
                    <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($review['customer_photo']); ?>"
                        alt="<?php echo htmlspecialchars($review['customer_name']); ?>" class="review-author-img">
                    <div class="review-author-info">
                        <span
                            class="review-author-name"><?php echo htmlspecialchars($review['customer_name']); ?></span>
                        <div class="star-rating-display">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                            <span class="star <?php echo $i < $review['rating'] ? 'filled' : ''; ?>">&#9733;</span>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                <p class="review-text"><?php echo htmlspecialchars($review['comment']); ?></p>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <p>Belum ada ulasan untuk produk ini. Jadilah yang pertama!</p>
        <?php endif; ?>

        <hr class="my-5">

        <!-- Formulir untuk Menulis Ulasan -->
        <div class="write-review-section">
            <h3>Tulis Ulasan Anda</h3>
            <?php
            $can_review = false;
            if (isset($_SESSION['user_id'])) {
                $user_id = $_SESSION['user_id'];
                // Periksa apakah pengguna pernah membeli produk ini
                $purchase_check_stmt = $conn->prepare("SELECT o.id FROM orders o JOIN order_items oi ON o.id = oi.order_id WHERE o.customer_id = ? AND oi.product_id = ?");
                $purchase_check_stmt->bind_param("ii", $user_id, $product_id);
                $purchase_check_stmt->execute();
                $purchase_result = $purchase_check_stmt->get_result();
                if ($purchase_result->num_rows > 0) {
                    $can_review = true;
                }
            }
            ?>

            <?php if (isset($_SESSION['review_message'])): ?>
            <div class="alert alert-senthic-<?php echo $_SESSION['review_message_type']; ?>">
                <?php echo $_SESSION['review_message']; ?>
            </div>
            <?php unset($_SESSION['review_message'], $_SESSION['review_message_type']); ?>
            <?php endif; ?>

            <?php if ($can_review): ?>
            <form action="submit_review.php" method="POST" class="testimonial-form">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <div class="form-group">
                    <label>Rating Anda</label>
                    <div class="star-rating">
                        <input type="radio" id="5-stars" name="rating" value="5" required /><label for="5-stars"
                            class="star">&#9733;</label>
                        <input type="radio" id="4-stars" name="rating" value="4" /><label for="4-stars"
                            class="star">&#9733;</label>
                        <input type="radio" id="3-stars" name="rating" value="3" /><label for="3-stars"
                            class="star">&#9733;</label>
                        <input type="radio" id="2-stars" name="rating" value="2" /><label for="2-stars"
                            class="star">&#9733;</label>
                        <input type="radio" id="1-star" name="rating" value="1" /><label for="1-star"
                            class="star">&#9733;</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="comment">Ulasan Anda</label>
                    <textarea name="comment" id="comment" rows="5" class="form-control" required
                        placeholder="Bagikan pengalaman Anda tentang produk ini..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
            </form>
            <?php elseif (isset($_SESSION['user_id'])): ?>
            <div class="alert alert-info">Anda harus membeli produk ini terlebih dahulu untuk memberikan ulasan.</div>
            <?php else: ?>
            <div class="alert alert-warning">Silakan <a
                    href="login.php?redirect=product-detail.php?id=<?php echo $product_id; ?>">login</a> untuk menulis
                ulasan.</div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
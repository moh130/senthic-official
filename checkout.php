<?php
session_start();
require_once 'erp/db_connect.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: products.php');
    exit;
}

$page_title = 'Checkout - Senthic-Official';
include 'header.php';
?>
<link rel="stylesheet" href="assets/css/cart_styles.css">
<?php
// Display checkout errors if any
if (isset($_SESSION['checkout_error'])) {
    echo '<div class="container"><div class="alert alert-danger">' . htmlspecialchars($_SESSION['checkout_error']) . '</div></div>';
    unset($_SESSION['checkout_error']); // Clear the error message after displaying
}


$cart_items = [];
$subtotal_price = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $stmt = $conn->prepare("SELECT id, name, price, image, discount_percentage FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($product = $result->fetch_assoc()) {
        $product_id = $product['id'];
        if (!isset($_SESSION['cart'][$product_id])) continue;

        $item_in_cart = $_SESSION['cart'][$product_id];
        $quantity = 0;
        $final_price = 0;

        // Periksa format data di sesi dan lakukan konversi jika perlu
        if (is_array($item_in_cart) && isset($item_in_cart['quantity'])) {
            // Format baru (array), gunakan langsung
            $quantity = $item_in_cart['quantity'];
            $final_price = $item_in_cart['price'];
        } else {
            // Format lama (integer), konversi ke format baru
            $quantity = (int)$item_in_cart;
            $price = $product['price'];
            $discount_percentage = $product['discount_percentage'] ?? 0;
            $final_price = $discount_percentage > 0 ? $price * (1 - $discount_percentage / 100) : $price;

            // Update sesi ke format baru secara otomatis
            $_SESSION['cart'][$product_id] = [
                'quantity' => $quantity,
                'price' => $final_price
            ];
        }

        if ($quantity > 0) {
            $subtotal = $final_price * $quantity;
            $subtotal_price += $subtotal;

            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'], // Harga asli dari DB
                'discounted_price' => $final_price, // Harga setelah diskon
                'has_discount' => ($product['price'] > $final_price),
                'image' => $product['image'],
                'quantity' => $quantity,
            ];
        }
    }
}

// Simple shipping cost logic
$shipping_cost = 15000;
$total_price = $subtotal_price + $shipping_cost;

?>

<main class="container checkout-page-v2">
    <div class="checkout-grid-v2">
        <!-- Kolom Kiri: Form & Pembayaran -->
        <div class="checkout-main-v2">
            <form id="checkout-form-v2" action="place_order.php" method="POST" enctype="multipart/form-data">

                <section class="checkout-section-v2">
                    <h2 class="section-title-v2">Detail Pengiriman</h2>
                    <div class="shipping-form-v2">
                        <div class="form-group-v2">
                            <label for="fullname">Nama Lengkap</label>
                            <input type="text" id="fullname" name="fullname" required>
                        </div>
                        <div class="form-group-v2">
                            <label for="address">Alamat</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-group-v2 form-row-v2">
                            <div class="form-group-v2">
                                <label for="city">Kota</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            <div class="form-group-v2">
                                <label for="zipcode">Kode Pos</label>
                                <input type="text" id="zipcode" name="zipcode" required>
                            </div>
                        </div>
                        <div class="form-group-v2">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>
                </section>

                <section class="checkout-section-v2">
                    <h2 class="section-title-v2">Metode Pembayaran</h2>
                    <div class="payment-options-v2">
                        <!-- COD -->
                        <div class="payment-card">
                            <input type="radio" id="cod" name="payment_method" value="cod" checked
                                data-payment-type="cod">
                            <label for="cod" class="payment-card-label">
                                <span class="radio-bullet"></span>
                                <div class="payment-info">
                                    <span class="payment-name">Cash on Delivery (COD)</span>
                                    <p class="payment-desc">Bayar saat produk diterima.</p>
                                </div>
                            </label>
                        </div>
                        <!-- DANA -->
                        <div class="payment-card">
                            <input type="radio" id="dana" name="payment_method" value="dana"
                                data-payment-type="transfer">
                            <label for="dana" class="payment-card-label">
                                <span class="radio-bullet"></span>
                                <div class="payment-info">
                                    <span class="payment-name">E-Wallet (DANA)</span>
                                    <div class="payment-detail">
                                        <p>089649740601</p>
                                        <button type="button" class="btn-copy" data-copy="089649740601">Salin
                                            Nomor</button>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <!-- SeaBank -->
                        <div class="payment-card">
                            <input type="radio" id="seabank" name="payment_method" value="seabank"
                                data-payment-type="transfer">
                            <label for="seabank" class="payment-card-label">
                                <span class="radio-bullet"></span>
                                <div class="payment-info">
                                    <span class="payment-name">Transfer Bank (Seabank)</span>
                                    <div class="payment-detail">
                                        <p>901518588815</p>
                                        <button type="button" class="btn-copy" data-copy="901518588815">Salin
                                            Nomor</button>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </section>

                <section id="upload-proof-section" class="checkout-section-v2" style="display: none;">
                    <h2 class="section-title-v2">Upload Bukti Pembayaran</h2>
                    <div class="upload-box">
                        <p>Silakan upload bukti transfer Anda untuk mempercepat proses verifikasi.</p>
                        <input type="file" name="payment_proof" id="payment_proof" class="file-input">
                        <label for="payment_proof" class="file-input-label">
                            <span class="icon-upload">↑</span> Pilih File
                        </label>
                        <span id="file-name-display" class="file-name-display"></span>
                    </div>
                </section>

            </form>
        </div>

        <!-- Kolom Kanan: Ringkasan Pesanan -->
        <aside class="order-summary-card">
            <h2 class="summary-title-v2">Ringkasan Pesanan</h2>

            <div class="summary-product-list-v2">
                <?php foreach ($cart_items as $item): ?>
                <div class="summary-product-item-v2">
                    <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($item['image']); ?>"
                        alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="product-details">
                        <p class="product-name"><?php echo htmlspecialchars($item['name']); ?></p>
                        <p class="product-quantity">Jumlah: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="product-price">
                        <?php if ($item['has_discount']): ?>
                        <span class="new-price">Rp
                            <?php echo number_format($item['discounted_price'] * $item['quantity'], 2, ',', '.'); ?></span>
                        <span class="old-price">Rp
                            <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?></span>
                        <?php else: ?>
                        <span>Rp <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-calculation">
                <div class="summary-line-v2">
                    <span>Subtotal</span>
                    <span>Rp <?php echo number_format($subtotal_price, 2, ',', '.'); ?></span>
                </div>
                <div class="summary-line-v2">
                    <span>Ongkos Kirim</span>
                    <span>Rp <?php echo number_format($shipping_cost, 2, ',', '.'); ?></span>
                </div>
                <div class="summary-total-v2">
                    <span>Total</span>
                    <span>Rp <?php echo number_format($total_price, 2, ',', '.'); ?></span>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="submit" form="checkout-form-v2" class="btn-pay-now">Bayar Sekarang</button>
                <a href="cart.php" class="btn-back-to-cart">Kembali ke Keranjang</a>
            </div>
        </aside>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
    const uploadSection = document.getElementById('upload-proof-section');
    const copyButtons = document.querySelectorAll('.btn-copy');
    const fileInput = document.getElementById('payment_proof');
    const fileNameDisplay = document.getElementById('file-name-display');

    // Tampilkan/sembunyikan bagian upload bukti
    paymentOptions.forEach(option => {
        option.addEventListener('change', function() {
            if (this.dataset.paymentType === 'transfer') {
                uploadSection.style.display = 'block';
            } else {
                uploadSection.style.display = 'none';
            }
        });
    });

    // Fungsi untuk menyalin nomor
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const textToCopy = this.dataset.copy;
            navigator.clipboard.writeText(textToCopy).then(() => {
                this.textContent = 'Tersalin!';
                setTimeout(() => {
                    this.textContent = 'Salin Nomor';
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
            });
        });
    });

    // Tampilkan nama file yang dipilih
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                fileNameDisplay.textContent = this.files[0].name;
            } else {
                fileNameDisplay.textContent = '';
            }
        });
    }

    // Memberikan feedback saat tombol bayar diklik
    const checkoutForm = document.getElementById('checkout-form-v2');
    const payNowButton = document.querySelector('.btn-pay-now');

    if (checkoutForm && payNowButton) {
        payNowButton.addEventListener('click', function(event) {
            event.preventDefault();
            if (checkoutForm.checkValidity()) {
                payNowButton.textContent = 'Memproses Pesanan...';
                payNowButton.disabled = true;
                checkoutForm.submit();
            } else {
                checkoutForm.reportValidity();
            }
        });
    }

    // --- Fitur Otomatisasi Kode Pos (FIXED) ---
    const cityInput = document.getElementById('city');
    const zipcodeInput = document.getElementById('zipcode');

    const postalCodeMap = {
        'jakarta': '10110',
        'bandung': '40111',
        'surabaya': '60111',
        'semarang': '50111',
        'medan': '20111',
        'yogyakarta': '55111',
        'denpasar': '80111',
        'makassar': '90111',
        'palembang': '30111'
    };

    if (cityInput && zipcodeInput) {
        cityInput.addEventListener('input', function() {
            const cityName = this.value.toLowerCase().trim();
            // PERBAIKAN: Menggunakan variabel yang benar
            if (postalCodeMap[cityName]) {
                zipcodeInput.value = postalCodeMap[cityName];
            }
        });
    }
});
</script>

<?php include 'footer.php'; ?>
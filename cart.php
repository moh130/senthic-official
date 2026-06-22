<?php
session_start();
require_once 'erp/db_connect.php';

// Logika baru untuk menangani penambahan via GET dari halaman produk/utama
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $quantity = 1; // Default kuantitas saat menambahkan dari halaman produk

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Ambil harga produk dari database
    $stmt = $conn->prepare("SELECT price, discount_percentage FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($product = $result->fetch_assoc()) {
        $price = $product['price'];
        $discount_percentage = $product['discount_percentage'] ?? 0;
        $final_price = $discount_percentage > 0 ? $price * (1 - $discount_percentage / 100) : $price;

        if (isset($_SESSION['cart'][$product_id])) {
            // Jika item sudah ada, periksa formatnya sebelum menambahkan kuantitas
            if (is_array($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                // Konversi dari format lama (hanya kuantitas) ke format baru
                $old_quantity = (int)$_SESSION['cart'][$product_id];
                $_SESSION['cart'][$product_id] = [
                    'quantity' => $old_quantity + $quantity,
                    'price' => $final_price
                ];
            }
        } else {
            $_SESSION['cart'][$product_id] = [
                'quantity' => $quantity,
                'price' => $final_price
            ];
        }
    }
    $stmt->close();

    // Arahkan kembali ke halaman keranjang untuk menghapus parameter GET dari URL
    header('Location: cart.php');
    exit;
}


// Handle Add to Cart dari form (jika ada, misal dari halaman detail produk)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Ambil harga produk dari database
    $stmt = $conn->prepare("SELECT price, discount_percentage FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($product = $result->fetch_assoc()) {
        $price = $product['price'];
        $discount_percentage = $product['discount_percentage'] ?? 0;
        $final_price = $discount_percentage > 0 ? $price * (1 - $discount_percentage / 100) : $price;

        if (isset($_SESSION['cart'][$product_id])) {
            // Jika item sudah ada, periksa formatnya sebelum menambahkan kuantitas
            if (is_array($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                // Konversi dari format lama (hanya kuantitas) ke format baru
                $old_quantity = (int)$_SESSION['cart'][$product_id];
                $_SESSION['cart'][$product_id] = [
                    'quantity' => $old_quantity + $quantity,
                    'price' => $final_price
                ];
            }
        } else {
            $_SESSION['cart'][$product_id] = [
                'quantity' => $quantity,
                'price' => $final_price
            ];
        }
    }
    $stmt->close();

    // Redirect back to the product page or to the cart page
    header('Location: cart.php');
    exit;
}

// Handle Update Quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        if ($quantity > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header('Location: cart.php');
    exit;
}

// Handle Remove Item
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header('Location: cart.php');
    exit;
}

$page_title = 'Shopping Cart - Senthic-Official';
include 'header.php';
?>
<link rel="stylesheet" href="assets/css/cart_styles.css">
<?php

$cart_items = [];
$total_price = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($product = $result->fetch_assoc()) {
        $product_id = $product['id'];
        if (!isset($_SESSION['cart'][$product_id])) continue;

        $item_in_cart = $_SESSION['cart'][$product_id];
        $quantity = 0;
        $final_price = 0;

        // Periksa format data di sesi
        if (is_array($item_in_cart) && isset($item_in_cart['quantity'])) {
            // Format baru (array)
            $quantity = $item_in_cart['quantity'];
            $final_price = $item_in_cart['price'];
        } else {
            // Format lama (integer), konversi ke format baru
            $quantity = (int)$item_in_cart;
            $price = $product['price'];
            $discount_percentage = $product['discount_percentage'] ?? 0;
            $final_price = $discount_percentage > 0 ? $price * (1 - $discount_percentage / 100) : $price;

            // Update sesi ke format baru
            $_SESSION['cart'][$product_id] = [
                'quantity' => $quantity,
                'price' => $final_price
            ];
        }

        if ($quantity > 0) {
            $subtotal = $final_price * $quantity;
            $total_price += $subtotal;

            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'], // Harga asli dari DB
                'discounted_price' => $final_price, // Harga setelah diskon
                'has_discount' => ($product['price'] > $final_price),
                'image' => $product['image'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    }
}
?>

<main class="main-content">
    <div class="container">
        <section class="shopping-cart-page">
            <h1 class="page-title-gold">Your Shopping Cart</h1>

            <?php if (empty($cart_items)): ?>
            <p>Your cart is empty.</p>
            <?php else: ?>
            <form action="cart.php" method="post">
                <div class="cart-layout">
                    <div class="cart-items-list">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item-card">
                            <div class="cart-item-image">
                                <img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                    alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                            <div class="cart-item-details">
                                <h3 class="product-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <div class="price-container-cart">
                                    <?php if ($item['has_discount']): ?>
                                    <span class="new-price">Rp
                                        <?php echo number_format($item['discounted_price'], 2, ',', '.'); ?></span>
                                    <span class="old-price">Rp
                                        <?php echo number_format($item['price'], 2, ',', '.'); ?></span>
                                    <?php else: ?>
                                    <span class="new-price">Rp
                                        <?php echo number_format($item['price'], 2, ',', '.'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="quantity-control">
                                    <input type="number" name="quantities[<?php echo $item['id']; ?>]"
                                        class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1">
                                </div>
                            </div>
                            <div class="cart-item-subtotal">
                                <p>Rp <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></p>
                                <a href="cart.php?remove=<?php echo $item['id']; ?>" class="remove-item-btn"
                                    aria-label="Remove Item">&times;</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <aside class="cart-summary-box">
                        <h2 class="summary-title">Order Summary</h2>
                        <div class="summary-line">
                            <span>Subtotal</span>
                            <span class="summary-value">Rp
                                <?php echo number_format($total_price, 2, ',', '.'); ?></span>
                        </div>
                        <div class="summary-line">
                            <span>Shipping</span>
                            <span class="summary-value">Free</span>
                        </div>
                        <div class="summary-total">
                            <span>Total</span>
                            <span class="total-value">Rp <?php echo number_format($total_price, 2, ',', '.'); ?></span>
                        </div>
                        <button type="submit" name="update_cart" class="btn-update-cart">Update Cart</button>
                        <a href="checkout.php" class="btn-checkout-gold">Proceed to Checkout</a>
                    </aside>
                </div>
            </form>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>
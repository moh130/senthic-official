<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../db_connect.php';

$product_id = $_GET['id'] ?? null;
if (!$product_id) {
    header("Location: index.php");
    exit();
}

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit();
}

// Fetch categories for the dropdown
$category_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");

?>

<?php include '../includes/header.php'; ?>

<main class="main-content">
    <div class="card">
        <div class="card-header">
            <h2>Edit Product</h2>
            <p>Update the details for "<?php echo htmlspecialchars($product['name']); ?>"</p>
        </div>
        <div class="card-body">
            <form action="store.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($product['image']); ?>">

                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"
                        rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Harga</label>
                    <input type="number" id="price" name="price" step="0.01"
                        value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="cost">Cost (Harga Pokok)</label>
                    <input type="number" id="cost" name="cost" step="0.01" placeholder="e.g., 15.50"
                        value="<?php echo htmlspecialchars($product['cost'] ?? '0.00'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="discount_percentage">Discount (%)</label>
                    <input type="number" id="discount_percentage" name="discount_percentage" step="0.01"
                        placeholder="e.g., 15.00"
                        value="<?php echo htmlspecialchars($product['discount_percentage'] ?? '0.00'); ?>">
                </div>

                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock"
                        value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select a category</option>
                        <?php
                        if ($category_result->num_rows > 0) {
                            while ($category = $category_result->fetch_assoc()) {
                                $selected = ($category['id'] == $product['category_id']) ? 'selected' : '';
                                echo '<option value="' . $category['id'] . '" ' . $selected . '>' . htmlspecialchars($category['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Current Image</label>
                    <div>
                        <?php if (!empty($product['image']) && file_exists('../../assets/images/uploads/' . $product['image'])): ?>
                        <img src="../../assets/images/uploads/<?php echo htmlspecialchars($product['image']); ?>"
                            alt="Current Image"
                            style="max-width: 150px; height: auto; border-radius: 5px; margin-bottom: 10px;">
                        <?php else: ?>
                        <p>No image available.</p>
                        <?php endif; ?>
                    </div>
                    <label for="new_image">Change Product Image (optional)</label>
                    <input type="file" id="new_image" name="new_image" accept="image/*">
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

            <hr style="margin: 20px 0;">

            <form action="store.php" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" name="delete_product" class="btn btn-danger">Delete Product</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
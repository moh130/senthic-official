<?php
require_once '../db_connect.php';
include '../includes/header.php';

// Fetch categories for the dropdown
$category_result = $conn->query("SELECT * FROM categories ORDER BY name ASC");

?>

<div class="card">
    <div class="card-header">
        <h2>Add New Product</h2>
        <p>Fill in the details below to add a new product.</p>
    </div>
    <div class="card-body">
        <form action="store.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" placeholder="Enter product name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"
                    placeholder="Enter a brief description"></textarea>
            </div>
            <div class="form-group">
                <label for="price">Harga</label>
                <input type="number" id="price" name="price" step="0.01" placeholder="e.g., 29.99" required>
            </div>
            <div class="form-group">
                <label for="cost">Cost (Harga Pokok)</label>
                <input type="number" id="cost" name="cost" step="0.01" placeholder="e.g., 15.50" required>
            </div>
            <div class="form-group">
                <label for="discount_percentage">Discount (%)</label>
                <input type="number" id="discount_percentage" name="discount_percentage" step="0.01"
                    placeholder="e.g., 15.00" value="0.00">
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" placeholder="Enter quantity" required>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php
                    if ($category_result->num_rows > 0) {
                        while ($category = $category_result->fetch_assoc()) {
                            echo '<option value="' . $category['id'] . '">' . htmlspecialchars($category['name']) . '</option>';
                        }
                    } else {
                        echo '<option value="">No categories found. Please add one first.</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="image">Product Image</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
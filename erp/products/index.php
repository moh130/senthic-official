<?php
require_once '../db_connect.php';

// Fetch all products with their category names
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active' ORDER BY p.created_at DESC";
$result = $conn->query($sql);

include '../includes/header.php';

// Display success or error messages
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
    unset($_SESSION['error_message']);
}

?>



<div class="content-header">
    <h1>Manage Products</h1>
    <a href="/senthic-official/erp/products/create.php" class="btn btn-success">Add New Product</a>
</div>
<div class="content-body">
    <?php if ($result && $result->num_rows > 0): ?>
    <div class="row">
        <?php while($row = $result->fetch_assoc()): 
            $image_file = '../../assets/images/uploads/' . htmlspecialchars($row['image']);
            if (!empty($row['image']) && file_exists($image_file)) {
                $image_url = $image_file;
            } else {
                $image_url = '../../assets/images/parfum1.jpeg';
            }
        ?>
        <div class="product-card">
            <div class="product-card-img-wrapper">
                <img src="<?php echo $image_url; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>"
                    class="product-card-img">
            </div>
            <div class="product-card-body">
                <h5 class="product-card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                <p class="product-card-category"><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></p>
                <p class="product-card-price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                <p
                    class="product-card-stock <?php echo ($row['stock'] < 10 && $row['stock'] > 0) ? 'low-stock' : ''; ?>">
                    <?php
                                 if ($row['stock'] > 0) {
                                     echo "Stock: " . htmlspecialchars($row['stock']);
                                 } else {
                                     echo '<span class="low-stock">Out of Stock</span>';
                                 }
                             ?>
                </p>
                <div class="product-card-actions">
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    <form action="store.php" method="POST" style="display:inline-block;"
                        onsubmit="return confirm('Are you sure you want to delete this product?');">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="delete_product" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="card" style="background-color: #2c2c2c; border: 1px solid #FFD700; color: #f0f0f0;">
        <div class="card-body text-center">
            <p>No products found.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
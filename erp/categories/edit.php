<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once '../db_connect.php';

$category_id = $_GET['id'];
$category_name = '';

// Fetch category details
if ($category_id) {
    $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $stmt->bind_result($category_name);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = $_POST['name'];

    if (!empty($new_name) && $category_id) {
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $new_name, $category_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Category updated successfully!";
            header("Location: index.php");
        } else {
            $_SESSION['error_message'] = "Error: " . $stmt->error;
            header("Location: edit.php?id=" . $category_id);
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Category name cannot be empty.";
        header("Location: edit.php?id=" . $category_id);
    }
    $conn->close();
    exit();
}

include '../includes/header.php';

?>

<main class="main-content">
    <div class="card">
        <div class="card-header">
            <h2>Edit Category</h2>
            <p>Update the category details below.</p>
        </div>
        <div class="card-body">
            <form action="edit.php?id=<?php echo $category_id; ?>" method="POST">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category_name); ?>"
                        required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
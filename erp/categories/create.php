<?php
require_once '../db_connect.php';
include '../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Category added successfully!";
            header("Location: index.php");
        } else {
            $_SESSION['error_message'] = "Error: " . $stmt->error;
            header("Location: create.php");
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Category name cannot be empty.";
        header("Location: create.php");
    }
    $conn->close();
    exit();
} ?>


<main class="main-content">
    <div class="card">
        <div class="card-header">
            <h2>Add New Category</h2>
            <p>Fill in the details below to add a new category.</p>
        </div>
        <div class="card-body">
            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="name">Category Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter category name" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Category</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
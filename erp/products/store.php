<?php
session_start();
require_once '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['admin_id'])) {
        die("Access denied.");
    }

    // Handle Update Product
    if (isset($_POST['update_product'])) {
        $product_id = $_POST['product_id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $cost = $_POST['cost'];
        $discount_percentage = isset($_POST['discount_percentage']) ? $_POST['discount_percentage'] : 0.00;
        $stock = $_POST['stock'];
        $category_id = $_POST['category_id'];
        $current_image = $_POST['current_image'];
        $image_path = $current_image;

        // Handle new image upload
        if (isset($_FILES['new_image']) && $_FILES['new_image']['error'] == 0) {
            $upload_dir = '../../assets/images/uploads/';
            $file_extension = pathinfo($_FILES["new_image"]["name"], PATHINFO_EXTENSION);
            $unique_filename = uniqid('product_', true) . '.' . $file_extension;
            $target_file = $upload_dir . $unique_filename;

            $check = getimagesize($_FILES["new_image"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["new_image"]["tmp_name"], $target_file)) {
                    // Delete old image if a new one is uploaded
                    if ($current_image && file_exists($upload_dir . $current_image)) {
                        unlink($upload_dir . $current_image);
                    }
                    $image_path = $unique_filename;
                }
            }
        }

        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, cost = ?, discount_percentage = ?, stock = ?, category_id = ?, image = ? WHERE id = ?");
        $stmt->bind_param("ssdddiisi", $name, $description, $price, $cost, $discount_percentage, $stock, $category_id, $image_path, $product_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Product updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating product: " . $stmt->error;
        }
        header("Location: index.php");
        $stmt->close();

    // Handle Delete Product
    } elseif (isset($_POST['delete_product'])) {
        $product_id = $_POST['product_id'];

        // Soft delete the product by setting its status to 'inactive'
        $soft_delete_stmt = $conn->prepare("UPDATE products SET status = 'inactive' WHERE id = ?");
        $soft_delete_stmt->bind_param("i", $product_id);

        if ($soft_delete_stmt->execute()) {
            $_SESSION['success_message'] = "Product hidden successfully!";
        } else {
            $_SESSION['error_message'] = "Error hiding product: " . $soft_delete_stmt->error;
        }
        header("Location: index.php");
        $soft_delete_stmt->close();

    // Handle Create Product (existing logic)
    } else {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $cost = $_POST['cost'];
        $discount_percentage = isset($_POST['discount_percentage']) ? $_POST['discount_percentage'] : 0.00;
        $stock = $_POST['stock'];
        $category_id = $_POST['category_id'];
        $image_path = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../../assets/images/uploads/';
            $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $unique_filename = uniqid('product_', true) . '.' . $file_extension;
            $target_file = $upload_dir . $unique_filename;

            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_path = $unique_filename;
                } else {
                    $_SESSION['error_message'] = "Sorry, there was an error uploading your file.";
                    header("Location: create.php");
                    exit();
                }
            } else {
                $_SESSION['error_message'] = "File is not an image.";
                header("Location: create.php");
                exit();
            }
        }

        $stmt = $conn->prepare("INSERT INTO products (name, description, price, cost, discount_percentage, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdddiis", $name, $description, $price, $cost, $discount_percentage, $stock, $category_id, $image_path);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Product added successfully!";
            header("Location: index.php");
        } else {
            $_SESSION['error_message'] = "Error: " . $stmt->error;
            header("Location: create.php");
        }
        $stmt->close();
    }

    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>
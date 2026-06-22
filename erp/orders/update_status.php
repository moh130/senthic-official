<?php
session_start();
require_once '../db_connect.php';

// Check if the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $tracking_number = isset($_POST['tracking_number']) ? trim($_POST['tracking_number']) : null;

    // Validate status
    $allowed_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
    if (!in_array($status, $allowed_statuses)) {
        $_SESSION['error_message'] = "Invalid status selected.";
        header('Location: view.php?id=' . $order_id);
        exit;
    }

    // Update order status and tracking number
    $stmt = $conn->prepare("UPDATE orders SET status = ?, tracking_number = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $tracking_number, $order_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['success_message'] = "Order status updated successfully.";

        // If status is 'Completed', update stock
        if ($status == 'Completed') {
            // Fetch order items
            $items_stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
            $items_stmt->bind_param("i", $order_id);
            $items_stmt->execute();
            $items_result = $items_stmt->get_result();

            while ($item = $items_result->fetch_assoc()) {
                // Decrease stock for each product
                $update_stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $update_stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $update_stock_stmt->execute();
                $update_stock_stmt->close();
            }
            $items_stmt->close();
        }
    } else {
        $_SESSION['error_message'] = "Failed to update order status or no changes were made.";
    }

    $stmt->close();
    $conn->close();

    header('Location: view.php?id=' . $order_id);
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
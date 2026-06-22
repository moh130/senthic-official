<?php
require_once 'db_connect.php';

// Add a status column to the products table
$sql = "ALTER TABLE products ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'active' AFTER image";

if ($conn->query($sql) === TRUE) {
    echo "Table 'products' altered successfully. 'status' column added.";
} else {
    echo "Error altering table: " . $conn->error;
}

$conn->close();
?>
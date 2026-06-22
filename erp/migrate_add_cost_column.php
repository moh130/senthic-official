<?php
include 'db_connect.php';

echo "Running migration to add 'cost' column to products table...<br>";

$sql = "ALTER TABLE products ADD COLUMN cost DECIMAL(10, 2) NOT NULL DEFAULT 0.00 AFTER price";

if ($conn->query($sql) === TRUE) {
    echo "Migration successful: 'cost' column added to 'products' table.<br>";
} else {
    echo "Error during migration: " . $conn->error . "<br>";
}

$conn->close();
?>
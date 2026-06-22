<?php
include 'db_connect.php';

$sql = "ALTER TABLE orders ADD COLUMN tracking_number VARCHAR(255) NULL DEFAULT NULL AFTER status";

if ($conn->query($sql) === TRUE) {
    echo "Migration successful: 'tracking_number' column added to 'orders' table.";
} else {
    // Check if column already exists
    if ($conn->errno == 1060) { // Error number for duplicate column name
        echo "Migration skipped: 'tracking_number' column already exists in 'orders' table.";
    } else {
        echo "Error altering table: " . $conn->error;
    }
}

$conn->close();
?>
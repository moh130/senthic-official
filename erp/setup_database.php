<?php
include 'db_connect.php';

// SQL to create orders table
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(255) NOT NULL UNIQUE,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    payment_method VARCHAR(100),
    shipping_address TEXT,
    billing_address TEXT,
    shipping_method VARCHAR(100),
    tracking_number VARCHAR(255)
)";

if ($conn->query($sql_orders) === TRUE) {
    echo "Table 'orders' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'orders': " . $conn->error . "<br>";
}

// SQL to create shipping_methods table
$sql_shipping = "CREATE TABLE IF NOT EXISTS shipping_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(255) NOT NULL,
    cost DECIMAL(10, 2) NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'
)";

if ($conn->query($sql_shipping) === TRUE) {
    echo "Table 'shipping_methods' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'shipping_methods': " . $conn->error . "<br>";
}

// SQL to create payment_methods table
$sql_payments = "CREATE TABLE IF NOT EXISTS payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(255) NOT NULL,
    method_type VARCHAR(100) NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active'
)";

if ($conn->query($sql_payments) === TRUE) {
    echo "Table 'payment_methods' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'payment_methods': " . $conn->error . "<br>";
}

// SQL to create returns table
$sql_returns = "CREATE TABLE IF NOT EXISTS returns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    customer_id INT NOT NULL,
    product_id INT,
    quantity INT NOT NULL,
    reason TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolution VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
)";

if ($conn->query($sql_returns) === TRUE) {
    echo "Table 'returns' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'returns': " . $conn->error . "<br>";
}

// SQL to create order_items table
$sql_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
)";

if ($conn->query($sql_order_items) === TRUE) {
    echo "Table 'order_items' created successfully or already exists.<br>";
} else {
    echo "Error creating table 'order_items': " . $conn->error . "<br>";
}

$conn->close();
?>
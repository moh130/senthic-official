<?php
require_once 'db_connect.php';

$sql = "
CREATE TABLE IF NOT EXISTS `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT 'Shop Now',
  `button_link` varchar(255) DEFAULT 'products.php',
  `image_path` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->query($sql) === TRUE) {
    echo "Tabel 'banners' berhasil dibuat atau sudah ada.";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
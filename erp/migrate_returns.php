<?php
include 'db_connect.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Memulai Migrasi Database untuk Sistem Pengembalian</h1>";
echo "<p>Skrip ini akan merombak tabel `returns` untuk mendukung beberapa item per permintaan.</p><hr>";

try {
    // Mulai transaksi
    $conn->begin_transaction();

    // Hapus tabel yang ada untuk memastikan skrip bisa dijalankan ulang
    echo "Menghapus tabel `return_items` dan `returns` (jika ada)...<br>";
    $conn->query("SET FOREIGN_KEY_CHECKS=0;");
    $conn->query("DROP TABLE IF EXISTS `return_items`");
    $conn->query("DROP TABLE IF EXISTS `returns`");
    $conn->query("SET FOREIGN_KEY_CHECKS=1;");
    echo "Tabel lama berhasil dihapus.<br><br>";

    // Buat tabel `returns` yang baru
    echo "Membuat tabel `returns` baru...<br>";
    $sql_returns = "CREATE TABLE `returns` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `order_id` INT NOT NULL,
        `reason` TEXT NOT NULL,
        `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
        `request_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `resolution_notes` TEXT NULL,
        FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    if (!$conn->query($sql_returns)) {
        throw new Exception("Gagal membuat tabel `returns`: " . $conn->error);
    }
    echo "Tabel `returns` berhasil dibuat.<br><br>";

    // Buat tabel `return_items`
    echo "Membuat tabel `return_items`...<br>";
    $sql_return_items = "CREATE TABLE `return_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `return_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL,
        FOREIGN KEY (`return_id`) REFERENCES `returns`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    if (!$conn->query($sql_return_items)) {
        throw new Exception("Gagal membuat tabel `return_items`: " . $conn->error);
    }
    echo "Tabel `return_items` berhasil dibuat.<br><br>";

    // Commit transaksi
    $conn->commit();
    echo "<hr><h2>🎉 Migrasi Database Berhasil! 🎉</h2>";
    echo "<p>Struktur database untuk sistem pengembalian telah berhasil diperbarui. Anda bisa menutup halaman ini.</p>";

} catch (Exception $e) {
    // Rollback jika ada kesalahan
    $conn->rollback();
    echo "<hr><h2 style='color:red;'>❌ Terjadi Kesalahan ❌</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Migrasi dibatalkan. Perubahan telah dikembalikan.</p>";
}

$conn->close();
?>
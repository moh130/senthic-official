<?php
include 'db_connect.php';

echo "<pre>";

// Menambahkan kolom 'resolution' ke tabel 'returns'
$sql = "ALTER TABLE returns ADD COLUMN resolution TEXT NULL DEFAULT NULL AFTER status";

echo "Menjalankan query: ALTER TABLE returns ADD COLUMN resolution TEXT NULL DEFAULT NULL AFTER status;\n";

if ($conn->query($sql) === TRUE) {
    echo "Kolom 'resolution' berhasil ditambahkan ke tabel 'returns'.\n";
} else {
    echo "Error saat menambahkan kolom 'resolution': " . $conn->error . "\n";
}

$conn->close();

echo "</pre>";

echo "Proses migrasi selesai. Anda bisa menutup halaman ini.";

?>
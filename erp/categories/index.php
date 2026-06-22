<?php
require_once '../db_connect.php';
// Kita akan memuat ikon langsung di sini untuk sementara
include '../includes/header.php'; 
?>
<!-- Tambahkan Font Awesome di sini untuk sementara -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<?php


$result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<style>
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .category-card {
        background-color: #1a1a1a;
        border: 1px solid #d4af37;
        border-radius: 8px;
        padding: 20px;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
    }

    .category-card h3 {
        margin-top: 0;
        color: #d4af37;
        font-size: 1.5rem;
    }

    .category-card p {
        flex-grow: 1;
        color: #ccc;
        font-size: 1rem;
        line-height: 1.5;
    }

    .category-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .category-actions a {
        color: #d4af37;
        text-decoration: none;
        font-size: 1.2rem;
        transition: color 0.3s;
    }

    .category-actions a:hover {
        color: #fff;
    }
</style>

<main class="main-content">
    <div class="content-header">
        <h1>Manajemen Kategori</h1>
        <a href="create.php" class="btn btn-primary">
            <i class="fas fa-plus" style="margin-right: 5px;"></i> Tambah Kategori
        </a>
    </div>

    <div class="category-grid">
        <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($category = $result->fetch_assoc()): ?>
        <div class="category-card">
            <div>
                <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($category['description'] ?? ''); ?>
                </p>
            </div>
            <div class="category-actions">
                <a href="edit.php?id=<?php echo $category['id']; ?>" class="edit" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="delete.php?id=<?php echo $category['id']; ?>" class="delete" title="Hapus"
                    onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                    <i class="fas fa-trash-alt"></i>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <p class="text-center" style="color: #fff;">Belum ada kategori yang ditambahkan.</p>
        <?php endif; ?>
    </div>
</main>

<?php
$conn->close();
include '../includes/footer.php';
?>
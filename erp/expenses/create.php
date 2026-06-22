<?php
include '../includes/header.php';
?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-plus-circle"></i> Tambah Biaya Baru</h4>
        </div>
        <div class="card-body">
            <form action="store.php" method="POST">
                <div class="form-group">
                    <label for="expense_date">Tanggal</label>
                    <input type="date" class="form-control" id="expense_date" name="expense_date" required>
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <input type="text" class="form-control" id="description" name="description"
                        placeholder="Contoh: Biaya sewa kantor" required>
                </div>
                <div class="form-group">
                    <label for="amount">Jumlah (Rp)</label>
                    <input type="number" class="form-control" id="amount" name="amount" step="0.01"
                        placeholder="Contoh: 500000" required>
                </div>
                <div class="form-group">
                    <label for="category">Kategori</label>
                    <input type="text" class="form-control" id="category" name="category"
                        placeholder="Contoh: Operasional">
                </div>
                <button type="submit" name="create" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
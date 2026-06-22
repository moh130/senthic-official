<?php
include '../includes/header.php';
require_once '../db_connect.php';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $review_id = $_GET['id'];

    if ($action == 'approve') {
        $new_status = 'approved';
        $stmt = $conn->prepare("UPDATE testimonials SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $review_id);
        $stmt->execute();
    } elseif ($action == 'delete') {
        $stmt = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt->bind_param("i", $review_id);
        $stmt->execute();
    }
    // Redirect to the same page to see the changes
    header("Location: index.php");
    exit();
}


// Fetch all reviews
$result = $conn->query("SELECT t.*, p.name as product_name FROM testimonials t JOIN products p ON t.product_id = p.id ORDER BY t.created_at DESC");
?>

<div class="main-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Manajemen Ulasan</h3>
                    </div>
                    <div class="card-body">
                        <table id="reviewsTable" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Produk</th>
                                    <th>Pelanggan</th>
                                    <th>Rating</th>
                                    <th>Ulasan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                    <td><?php echo $row['rating']; ?></td>
                                    <td><?php echo htmlspecialchars($row['comment']); ?></td>
                                    <td><?php echo $row['created_at']; ?></td>
                                    <td>
                                        <span
                                            class="badge badge-<?php echo $row['status'] == 'pending' ? 'warning' : 'success'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['status'] == 'pending'): ?>
                                        <a href="index.php?action=approve&id=<?php echo $row['id']; ?>"
                                            class="btn btn-success btn-sm">Setujui</a>
                                        <?php endif; ?>
                                        <a href="index.php?action=delete&id=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Anda yakin ingin menghapus ulasan ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#reviewsTable').DataTable();
});
</script>
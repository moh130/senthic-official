<?php
$page_title = "Manage Banners";
include '../includes/header.php';
require_once '../db_connect.php';

// Fetch all banners
$result = $conn->query("SELECT * FROM banners ORDER BY created_at DESC");
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="/senthic-official/erp/">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Banners</li>
        </ol>

        <!-- Banners Table -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="fa fa-table"></i> All Banners
                <a href="create.php" class="btn btn-primary btn-sm float-right">Add New Banner</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($banner = $result->fetch_assoc()): ?>
                            <tr>
                                <td><img src="/senthic-official/assets/images/uploads/<?php echo htmlspecialchars($banner['image_path']); ?>"
                                        alt="" width="150"></td>
                                <td><?php echo htmlspecialchars($banner['title']); ?></td>
                                <td><?php echo $banner['is_active'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-secondary">Inactive</span>'; ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $banner['id']; ?>"
                                        class="btn btn-info btn-sm">Edit</a>
                                    <a href="delete.php?id=<?php echo $banner['id']; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this banner?');">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="4">No banners found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
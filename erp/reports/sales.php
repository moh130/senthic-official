<?php
include '../includes/header.php';
include '../db_connect.php';

// Default date range: this month
$start_date = date('Y-m-01');
$end_date = date('Y-m-t');

if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start_date = $_GET['start_date'];
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end_date = $_GET['end_date'];
}

// Fetch sales data
$sql = "SELECT o.id, o.total_amount, o.status, o.order_date, u.fullname as customer_name FROM orders o JOIN users u ON o.customer_id = u.id WHERE o.order_date BETWEEN ? AND ? ORDER BY o.order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

// Calculate totals
$total_sales = 0;
$total_orders = 0;
if ($result->num_rows > 0) {
    $total_orders = $result->num_rows;
    while ($row = $result->fetch_assoc()) {
        $total_sales += $row['total_amount'];
    }
    // Reset result pointer
    $result->data_seek(0);
}

?>

<div class="main-content">
    <div class="card">
        <div class="card-header">
            <h4>Laporan Penjualan</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="sales.php" class="form-inline mb-4">
                <div class="form-group mr-2">
                    <label for="start_date" class="mr-2">Dari Tanggal:</label>
                    <input type="date" id="start_date" name="start_date" class="form-control"
                        value="<?php echo $start_date; ?>">
                </div>
                <div class="form-group mr-2">
                    <label for="end_date" class="mr-2">Sampai Tanggal:</label>
                    <input type="date" id="end_date" name="end_date" class="form-control"
                        value="<?php echo $end_date; ?>">
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Total Penjualan</h5>
                            <h3>Rp <?php echo number_format($total_sales, 2, ',', '.'); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5>Jumlah Pesanan</h5>
                            <h3><?php echo $total_orders; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <h5>Detail Pesanan</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <!-- Consider joining with users table to get name -->
                            <td>Rp <?php echo number_format($row['total_amount'], 2, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo date('d M Y', strtotime($row['order_date'])); ?></td>
                            <td>
                                <a href="../orders/view.php?id=<?php echo $row['id']; ?>"
                                    class="btn btn-sm btn-info">Lihat</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data penjualan untuk rentang tanggal ini.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../includes/footer.php';
?>
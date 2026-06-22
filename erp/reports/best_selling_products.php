<?php
include '../includes/header.php';
include '../db_connect.php';

// Fetch best-selling products data
$sql = "
    SELECT
        p.name AS product_name,
        SUM(oi.quantity) AS total_sold
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.status = 'completed'
    GROUP BY p.name
    ORDER BY total_sold DESC
    LIMIT 20;
";

$result = $conn->query($sql);

?>

<div class="main-content">

    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-trophy"></i> Laporan Produk Terlaris</h4>
        </div>
        <div class="card-body">
            <p>Menampilkan produk yang paling banyak terjual berdasarkan pesanan yang telah selesai.</p>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">Peringkat</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                        <?php 
                            $rank = 1;
                            // Fetch all results to find the max value for the progress bar
                            $rows = $result->fetch_all(MYSQLI_ASSOC);
                            $max_sold = 0;
                            if (!empty($rows)) {
                                $max_sold = max(array_column($rows, 'total_sold'));
                            }
                            $result->data_seek(0); // Reset pointer
                        ?>
                        <?php foreach($rows as $row): ?>
                        <tr>
                            <td class="text-center">
                                <?php 
                                if ($rank == 1) {
                                    echo '<i class="fas fa-medal rank-icon rank-1"></i>';
                                } elseif ($rank == 2) {
                                    echo '<i class="fas fa-medal rank-icon rank-2"></i>';
                                } elseif ($rank == 3) {
                                    echo '<i class="fas fa-medal rank-icon rank-3"></i>';
                                }
                                echo $rank;
                                ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['product_name']); ?>
                                <?php 
                                    $percentage = ($max_sold > 0) ? ($row['total_sold'] / $max_sold) * 100 : 0;
                                ?>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar"
                                        style="width: <?php echo $percentage; ?>%;"
                                        aria-valuenow="<?php echo $row['total_sold']; ?>" aria-valuemin="0"
                                        aria-valuemax="<?php echo $max_sold; ?>"></div>
                                </div>
                            </td>
                            <td class="text-center" style="font-weight: bold; font-size: 1.1em;">
                                <?php echo $row['total_sold']; ?></td>
                        </tr>
                        <?php $rank++; ?>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data penjualan produk.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>
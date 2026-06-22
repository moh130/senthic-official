<?php
require_once 'db_connect.php';

// --- DATA FETCHING ---

// 1. Total Revenue
$revenue_sql = "SELECT SUM(total_amount) AS total_revenue FROM orders WHERE status = 'completed'";
$revenue_result = $conn->query($revenue_sql);
$total_revenue = $revenue_result->fetch_assoc()['total_revenue'] ?? 0;

// 2. Total Orders
$orders_sql = "SELECT COUNT(id) AS total_orders FROM orders";
$orders_result = $conn->query($orders_sql);
$total_orders = $orders_result->fetch_assoc()['total_orders'] ?? 0;

// 3. Total Customers
$customers_sql = "SELECT COUNT(id) AS total_customers FROM users WHERE role = 'customer'";
$customers_result = $conn->query($customers_sql);
$total_customers = $customers_result->fetch_assoc()['total_customers'] ?? 0;

// 4. Pending Returns
$returns_sql = "SELECT COUNT(id) AS pending_returns FROM returns WHERE status = 'pending'";
$returns_result = $conn->query($returns_sql);
$pending_returns = $returns_result->fetch_assoc()['pending_returns'] ?? 0;


// 5. Recent Orders
$recent_orders_sql = "SELECT o.id, u.fullname AS customer_name, o.total_amount, o.status, o.order_date FROM orders o JOIN users u ON o.customer_id = u.id ORDER BY o.order_date DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_sql);


// --- DATA FETCHING FOR CHART ---
$sales_data_sql = "
    SELECT 
        d.date AS sale_date,
        COALESCE(SUM(o.total_amount), 0) AS total_sales
    FROM (
        SELECT CURDATE() - INTERVAL (a.a + (10 * b.a) + (100 * c.a)) DAY AS date
        FROM (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS a
        CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS b
        CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS c
    ) AS d
    LEFT JOIN orders o ON DATE(o.order_date) = d.date AND o.status = 'completed'
    WHERE d.date BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
    GROUP BY d.date
    ORDER BY d.date ASC;
";

$sales_result = $conn->query($sales_data_sql);

$chart_labels = [];
$chart_data = [];

if ($sales_result) {
    while ($row = $sales_result->fetch_assoc()) {
        $chart_labels[] = date("d M", strtotime($row['sale_date']));
        $chart_data[] = $row['total_sales'];
    }
}


include 'includes/header.php';

?>

<div class="content-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
</div>

<div class="content-body">
    <!-- Summary Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon"><i class="ion ion-bag"></i></div>
                <a href="reports/sales.php" class="small-box-footer">More info <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?php echo $total_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon"><i class="ion ion-stats-bars"></i></div>
                <a href="orders/index.php" class="small-box-footer">More info <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?php echo $total_customers; ?></h3>
                    <p>Total Customers</p>
                </div>
                <div class="icon"><i class="ion ion-person-add"></i></div>
                <a href="customers/index.php" class="small-box-footer">More info <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3><?php echo $pending_returns; ?></h3>
                    <p>Pending Returns</p>
                </div>
                <div class="icon"><i class="ion ion-pie-graph"></i></div>
                <a href="returns/index.php" class="small-box-footer">More info <i
                        class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Grafik Penjualan (7 Hari Terakhir)</h3>
        </div>
        <div class="card-body">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Orders</h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recent_orders_result && $recent_orders_result->num_rows > 0): ?>
                    <?php while($row = $recent_orders_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td>Rp <?php echo number_format($row['total_amount'], 2, ',', '.'); ?></td>
                        <td><span
                                class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars(ucfirst($row['status'])); ?></span>
                        </td>
                        <td><?php echo date("d M Y", strtotime($row['order_date'])); ?></td>
                        <td>
                            <a href="orders/view.php?id=<?php echo $row['id']; ?>"
                                class="btn btn-primary btn-sm">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No recent orders found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Total Penjualan',
                data: <?php echo json_encode($chart_data); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                tension: 0.1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        },
                        color: '#e0e0e0' // Warna font untuk sumbu Y
                    },
                    grid: {
                        color: '#2e2e2e' // Warna garis grid sumbu Y
                    }
                },
                x: {
                    ticks: {
                        color: '#e0e0e0' // Warna font untuk sumbu X
                    },
                    grid: {
                        color: '#2e2e2e' // Warna garis grid sumbu X
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#e0e0e0' // Warna font untuk legenda
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context
                                    .parsed.y);
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});
</script>
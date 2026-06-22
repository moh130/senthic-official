<?php
require_once '../db_connect.php';

// Fetch analytics data
$total_revenue_sql = "SELECT SUM(total_amount) AS total_revenue FROM orders WHERE status = 'completed'";
$total_revenue_result = $conn->query($total_revenue_sql);
$total_revenue = $total_revenue_result->fetch_assoc()['total_revenue'] ?? 0;

$total_orders_sql = "SELECT COUNT(*) AS total_orders FROM orders";
$total_orders_result = $conn->query($total_orders_sql);
$total_orders = $total_orders_result->fetch_assoc()['total_orders'] ?? 0;

$new_customers_sql = "SELECT COUNT(*) AS new_customers FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
$new_customers_result = $conn->query($new_customers_sql);
$new_customers = $new_customers_result->fetch_assoc()['new_customers'] ?? 0;

$products_sold_sql = "SELECT SUM(quantity) AS products_sold FROM order_items JOIN orders ON order_items.order_id = orders.id WHERE orders.status = 'completed'";
$products_sold_result = $conn->query($products_sold_sql);
$products_sold = $products_sold_result->fetch_assoc()['products_sold'] ?? 0;

// Fetch data for sales chart (last 30 days)
$sales_by_day_sql = "SELECT DATE(order_date) as day, SUM(total_amount) as daily_revenue FROM orders WHERE order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) AND status = 'completed' GROUP BY day ORDER BY day ASC";
$sales_by_day_result = $conn->query($sales_by_day_sql);
$chart_labels = [];
$chart_data = [];
if ($sales_by_day_result) {
    while ($row = $sales_by_day_result->fetch_assoc()) {
        $chart_labels[] = date("M d", strtotime($row['day']));
        $chart_data[] = $row['daily_revenue'];
    }
}

// Fetch top selling products
$top_products_sql = "SELECT p.name, SUM(oi.quantity) AS total_quantity_sold FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY p.name ORDER BY total_quantity_sold DESC LIMIT 5";
$top_products_result = $conn->query($top_products_sql);

// Fetch recent orders
$recent_orders_sql = "SELECT o.id, u.fullname AS customer_name, o.total_amount, o.status, o.order_date FROM orders o JOIN users u ON o.customer_id = u.id ORDER BY o.order_date DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_sql);

include '../includes/header.php';
?>

<main class="main-content">
    <div class="content-header">
        <h1>Analytics Dashboard</h1>
    </div>

    <div class="content-body">
        <!-- Summary Cards -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>Rp <?php echo number_format($total_revenue, 2, ',', '.'); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?php echo $new_customers; ?></h3>
                        <p>New Customers (Last 30 Days)</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?php echo $products_sold; ?></h3>
                        <p>Products Sold</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Sales Trend (Last 30 Days)</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products and Recent Orders -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top 5 Selling Products</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Quantity Sold</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($top_products_result && $top_products_result->num_rows > 0): ?>
                                <?php while($row = $top_products_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['total_quantity_sold']; ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="2" class="text-center">No data available.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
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
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_orders_result && $recent_orders_result->num_rows > 0): ?>
                                <?php while($row = $recent_orders_result->fetch_assoc()): ?>
                                <tr>
                                    <td><a
                                            href="../orders/view.php?id=<?php echo $row['id']; ?>"><?php echo $row['id']; ?></a>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                    <td>Rp <?php echo number_format($row['total_amount'], 2, ',', '.'); ?></td>
                                    <td><span
                                            class="badge bg-info"><?php echo htmlspecialchars(ucfirst($row['status'])); ?></span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No recent orders.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const salesChartCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesChartCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($chart_labels); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode($chart_data); ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.2)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 1,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
    </script>

    <?php
$conn->close();
include '../includes/footer.php';
?>
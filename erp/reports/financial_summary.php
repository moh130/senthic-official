<?php
include '../includes/header.php';
include '../db_connect.php';

// Set default date range (all time)
$start_date = '1970-01-01';
$end_date = date('Y-m-d');

// Check for custom date range
if (isset($_GET['start_date']) && !empty($_GET['start_date'])) {
    $start_date = $_GET['start_date'];
}
if (isset($_GET['end_date']) && !empty($_GET['end_date'])) {
    $end_date = $_GET['end_date'];
}

// 1. Calculate Total Revenue
$revenue_sql = "SELECT SUM(total_amount) AS total_revenue FROM orders WHERE status = 'completed' AND order_date BETWEEN ? AND ?";
$stmt = $conn->prepare($revenue_sql);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$revenue_result = $stmt->get_result()->fetch_assoc();
$total_revenue = $revenue_result['total_revenue'] ?? 0;

// 2. Calculate Cost of Goods Sold (COGS)
$cogs_sql = "
    SELECT SUM(oi.quantity * p.cost) AS total_cogs
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status = 'completed' AND o.order_date BETWEEN ? AND ?
";
$stmt = $conn->prepare($cogs_sql);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$cogs_result = $stmt->get_result()->fetch_assoc();
$total_cogs = $cogs_result['total_cogs'] ?? 0;

// 3. Calculate Total Operational Expenses
$expenses_sql = "SELECT SUM(amount) AS total_expenses FROM expenses WHERE expense_date BETWEEN ? AND ?";
$stmt = $conn->prepare($expenses_sql);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$expenses_result = $stmt->get_result()->fetch_assoc();
$total_expenses = $expenses_result['total_expenses'] ?? 0;

// 4. Calculate Gross Profit and Net Profit
$gross_profit = $total_revenue - $total_cogs;
$net_profit = $gross_profit - $total_expenses;

// Format numbers for display
$formatted_revenue = 'Rp ' . number_format($total_revenue, 2, ',', '.');
$formatted_cogs = 'Rp ' . number_format($total_cogs, 2, ',', '.');
$formatted_gross_profit = 'Rp ' . number_format($gross_profit, 2, ',', '.');
$formatted_expenses = 'Rp ' . number_format($total_expenses, 2, ',', '.');
$formatted_net_profit = 'Rp ' . number_format($net_profit, 2, ',', '.');

?>

<div class="main-content">


    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-file-invoice-dollar"></i> Ringkasan Keuangan</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" class="form-control"
                            value="<?php echo htmlspecialchars($start_date); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date">Tanggal Akhir</label>
                        <input type="date" id="end_date" name="end_date" class="form-control"
                            value="<?php echo htmlspecialchars($end_date); ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </div>
            </form>
            <hr>
            <div class="row justify-content-center mb-4">
                <div class="col-md-8 text-center">
                    <div class="summary-card net-profit-card" style="padding: 2rem;">
                        <h3><i class="fas fa-chart-bar"></i> Laba Bersih</h3>
                        <p class="amount net-profit <?php echo ($net_profit < 0) ? 'text-danger' : ''; ?>" style="font-size: 2.8rem; font-weight: 700;"><?php echo $formatted_net_profit; ?></p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="summary-card">
                        <h3><i class="fas fa-dollar-sign"></i> Total Pendapatan</h3>
                        <p class="amount revenue"><?php echo $formatted_revenue; ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-card">
                        <h3><i class="fas fa-shopping-cart"></i> Total HPP</h3>
                        <p class="amount cogs"><?php echo $formatted_cogs; ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-card">
                        <h3><i class="fas fa-cogs"></i> Total Biaya Operasional</h3>
                        <p class="amount expenses"><?php echo $formatted_expenses; ?></p>
                    </div>
                </div>
            </div>

            <div class="row mt-4 justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-chart-pie"></i> Komposisi Pendapatan (Laba Kotor vs HPP)</h4>
                        </div>
                        <div class="card-body" style="height: 300px;">
                            <canvas id="revenueCompositionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Data for the doughnut chart
        const totalRevenue = <?php echo $total_revenue; ?>;
        const totalCogs = <?php echo $total_cogs; ?>;
        const grossProfit = <?php echo $gross_profit; ?>;

        // Only render chart if there is revenue
        if (totalRevenue > 0) {
            const ctx = document.getElementById('revenueCompositionChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Total HPP (Modal)', 'Laba Kotor'],
                    datasets: [{
                        data: [totalCogs, grossProfit],
                        backgroundColor: [
                            '#ffc107', // Amber for COGS
                            '#28a745'  // Green for Gross Profit
                        ],
                        borderColor: '#1e1e1e',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#e0e0e0', // Legend text color
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        const value = context.parsed;
                                        const percentage = (value / totalRevenue * 100).toFixed(2);
                                        label += 'Rp ' + new Intl.NumberFormat('id-ID').format(value) + ` (${percentage}%)`;
                                    }
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<?php
$conn->close();
include '../includes/footer.php';
?>
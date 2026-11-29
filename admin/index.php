<?php
session_start();
require_once "auth.php";
require_once "../config/database.php";

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE statut != 'Cancelled'")->fetchColumn();

$trendLabels = [];
$trendValuesByDate = [];
$today = new DateTimeImmutable('today');
for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
  $date = $today->modify("-$daysAgo days");
  $dateKey = $date->format('Y-m-d');
  $trendLabels[] = $date->format('D');
  $trendValuesByDate[$dateKey] = 0;
}

$trendStmt = $pdo->query("
  SELECT DATE(created_at) AS order_date, COUNT(*) AS order_count
  FROM orders
  WHERE created_at >= CURDATE() - INTERVAL 6 DAY
  GROUP BY DATE(created_at)
  ORDER BY order_date ASC
");
foreach ($trendStmt->fetchAll() as $row) {
  $trendValuesByDate[$row['order_date']] = (int) $row['order_count'];
}
$trendValues = array_values($trendValuesByDate);

$statusRows = $pdo->query("
  SELECT statut, COUNT(*) AS order_count
  FROM orders
  GROUP BY statut
")->fetchAll();
$statusLabels = array_column($statusRows, 'statut');
$statusValues = array_map('intval', array_column($statusRows, 'order_count'));

$topProducts = $pdo->query("
  SELECT product_name, SUM(quantity) AS units_sold
  FROM order_items
  GROUP BY product_id, product_name
  ORDER BY units_sold DESC, product_name ASC
  LIMIT 5
")->fetchAll();
$topProductLabels = array_column($topProducts, 'product_name');
$topProductValues = array_map('intval', array_column($topProducts, 'units_sold'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ZACK - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/admin.css?v=<?= filemtime(__DIR__ . '/assets/css/admin.css') ?>">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>
<body>
<?php require_once "components/navbar.php"; ?>
<?php require_once "components/sidebar.php"; ?>

<main class="admin-page">
  <header class="admin-page-header">
    <div>
      <h1>Dashboard</h1>
      <p>Store overview and recent activity.</p>
    </div>
  </header>

  <section class="admin-stat-grid">
    <article class="admin-card admin-stat-card">
      <div class="admin-stat-head"><span class="admin-stat-label">Products</span><span class="admin-stat-icon"><i class="bi bi-box-seam"></i></span></div>
      <p class="admin-stat-value"><?= number_format((int) $totalProducts) ?></p>
    </article>
    <article class="admin-card admin-stat-card">
      <div class="admin-stat-head"><span class="admin-stat-label">Clients</span><span class="admin-stat-icon"><i class="bi bi-people"></i></span></div>
      <p class="admin-stat-value"><?= number_format((int) $totalUsers) ?></p>
    </article>
    <article class="admin-card admin-stat-card">
      <div class="admin-stat-head"><span class="admin-stat-label">Orders</span><span class="admin-stat-icon"><i class="bi bi-bag-check"></i></span></div>
      <p class="admin-stat-value"><?= number_format((int) $totalOrders) ?></p>
    </article>
    <article class="admin-card admin-stat-card">
      <div class="admin-stat-head"><span class="admin-stat-label">Revenue</span><span class="admin-stat-icon"><i class="bi bi-cash-stack"></i></span></div>
      <p class="admin-stat-value"><?= number_format((float) $totalRevenue, 2) ?> DH</p>
    </article>
  </section>

  <section class="admin-dashboard-charts" aria-label="Store analytics">
    <article class="admin-card admin-chart-card admin-chart-orders">
      <header class="admin-chart-header">
        <div>
          <span class="admin-chart-kicker">Last 7 days</span>
          <h2>Orders over time</h2>
        </div>
        <span class="admin-chart-icon"><i class="bi bi-activity"></i></span>
      </header>
      <div class="admin-chart-canvas"><canvas id="ordersTrendChart" aria-label="Orders over the last seven days" role="img"></canvas></div>
    </article>

    <article class="admin-card admin-chart-card admin-chart-status">
      <header class="admin-chart-header">
        <div>
          <span class="admin-chart-kicker">Order pipeline</span>
          <h2>Order status</h2>
        </div>
        <span class="admin-chart-icon"><i class="bi bi-pie-chart"></i></span>
      </header>
      <div class="admin-chart-canvas admin-chart-doughnut"><canvas id="orderStatusChart" aria-label="Orders by status" role="img"></canvas></div>
    </article>

    <article class="admin-card admin-chart-card admin-chart-products">
      <header class="admin-chart-header">
        <div>
          <span class="admin-chart-kicker">By units sold</span>
          <h2>Best-selling products</h2>
        </div>
        <span class="admin-chart-icon"><i class="bi bi-bar-chart"></i></span>
      </header>
      <div class="admin-chart-canvas admin-chart-product-bars"><canvas id="topProductsChart" aria-label="Top-selling products" role="img"></canvas></div>
    </article>
  </section>
</main>

<script>
const menuToggle = document.querySelector('.admin-menu-toggle');
const sidebar = document.querySelector('.admin-sidebar');
menuToggle?.addEventListener('click', () => {
  const open = sidebar.classList.toggle('open');
  menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
});

const chartFont = { family: "'Lucida Sans', sans-serif" };
const chartGridColor = '#ecece9';
const chartColors = ['#fca311', '#111111', '#3e8061', '#607a9b', '#c87957'];

new Chart(document.getElementById('ordersTrendChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode($trendLabels) ?>,
    datasets: [{
      label: 'Orders',
      data: <?= json_encode($trendValues) ?>,
      borderColor: '#111111',
      backgroundColor: 'rgba(252, 163, 17, 0.18)',
      fill: true,
      tension: 0.38,
      borderWidth: 2.5,
      pointRadius: 3,
      pointHoverRadius: 5,
      pointBackgroundColor: '#fca311',
      pointBorderColor: '#fff',
      pointBorderWidth: 2
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: { backgroundColor: '#111', padding: 11, titleFont: chartFont, bodyFont: chartFont }
    },
    scales: {
      x: { grid: { display: false }, border: { display: false }, ticks: { color: '#777', font: { ...chartFont, size: 11 } } },
      y: { beginAtZero: true, ticks: { precision: 0, color: '#777', stepSize: 1, font: { ...chartFont, size: 10 } }, grid: { color: chartGridColor }, border: { display: false } }
    }
  }
});

new Chart(document.getElementById('orderStatusChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($statusLabels) ?>,
    datasets: [{ data: <?= json_encode($statusValues) ?>, backgroundColor: chartColors, borderColor: '#fff', borderWidth: 4, hoverOffset: 5 }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '72%',
    plugins: {
      legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, padding: 14, color: '#555', font: { ...chartFont, size: 10 } } },
      tooltip: { backgroundColor: '#111', padding: 11, titleFont: chartFont, bodyFont: chartFont }
    }
  }
});

new Chart(document.getElementById('topProductsChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($topProductLabels) ?>,
    datasets: [{ label: 'Units sold', data: <?= json_encode($topProductValues) ?>, backgroundColor: chartColors, borderRadius: 5, maxBarThickness: 38 }]
  },
  options: {
    indexAxis: 'y',
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: { backgroundColor: '#111', padding: 11, titleFont: chartFont, bodyFont: chartFont }
    },
    scales: {
      x: { beginAtZero: true, ticks: { precision: 0, color: '#777', font: { ...chartFont, size: 10 } }, grid: { color: chartGridColor }, border: { display: false } },
      y: { grid: { display: false }, border: { display: false }, ticks: { color: '#444', font: { ...chartFont, size: 11 } } }
    }
  }
});
</script>
</body>
</html>

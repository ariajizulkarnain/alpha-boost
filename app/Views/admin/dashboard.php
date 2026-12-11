<?php
function formatRupiah($angka)
{
    return 'Rp ' . number_format((float)($angka ?? 0), 0, ',', '.');
}

$summary = $summary ?? [];
$recentTransactions = $recentTransactions ?? [];
$transactionChart = $transactionChart ?? [];
$revenueChart = $revenueChart ?? [];

$totalUsers = $summary['total_users'] ?? 0;
$totalProducts = $summary['total_products'] ?? 0;
$totalTransactions = $summary['total_transactions'] ?? 0;
$pendingPayment = $summary['pending_payment'] ?? 0;
$pendingVerification = $summary['pending_verification'] ?? 0;
$successfulTransactions = $summary['successful_transactions'] ?? 0;
$failedTransactions = $summary['failed_transactions'] ?? 0;
$totalRevenue = $summary['total_revenue'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? 'Dashboard Alpha Boost') ?></title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #F1F4F9;
    color: #34445D;
}

/* SIDEBAR */
.sidebar {
    width: 255px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #263B59;
    padding: 27px 17px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
    overflow-y: auto;
}

.brand {
    padding: 0 13px 30px;
    border-bottom: 1px solid rgba(255,255,255,.12);
    margin-bottom: 25px;
}

.brand h2 {
    color: #FFFFFF;
    font-size: 23px;
    letter-spacing: .5px;
}

.brand p {
    color: #B9C9DC;
    font-size: 12px;
    margin-top: 7px;
}

.menu-title {
    color: #AABBD0;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 0 13px;
    margin-bottom: 12px;
}

.menu-list {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.menu-list a {
    display: flex;
    align-items: center;
    gap: 13px;
    color: #D5DFEB;
    text-decoration: none;
    padding: 13px 14px;
    border-radius: 9px;
    font-size: 13px;
    transition: .2s;
}

.menu-list a:hover,
.menu-list a.active {
    background: #3D5C82;
    color: #FFFFFF;
}

.menu-icon {
    width: 22px;
    text-align: center;
    font-size: 17px;
}

.sidebar-bottom {
    margin-top: auto;
    padding-top: 25px;
}

.admin-info {
    padding: 15px 12px;
    background: rgba(255,255,255,.09);
    border-radius: 10px;
    margin-bottom: 12px;
}

.admin-info strong {
    display: block;
    color: #FFFFFF;
    font-size: 13px;
}

.admin-info span {
    display: block;
    color: #B9C9DC;
    font-size: 11px;
    margin-top: 5px;
}

.logout {
    display: block;
    text-align: center;
    padding: 12px;
    border-radius: 9px;
    text-decoration: none;
    background: #E8EDF4;
    color: #344E70;
    font-size: 13px;
    font-weight: bold;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 255px;
    padding: 32px;
    min-height: 100vh;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.topbar h1 {
    font-size: 25px;
    color: #263B59;
    margin-bottom: 7px;
}

.topbar p {
    font-size: 13px;
    color: #8997A9;
}

.date-label {
    background: #FFFFFF;
    border: 1px solid #E3E9F0;
    padding: 11px 15px;
    border-radius: 9px;
    color: #61748E;
    font-size: 12px;
}

/* SECTION */
.section-title {
    font-size: 17px;
    margin: 27px 0 16px;
    color: #34445D;
}

/* STATISTICS */
.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.card {
    padding: 20px;
    border-radius: 13px;
    border: 1px solid rgba(50,70,100,.06);
    background: #FFFFFF;
    box-shadow: 0 4px 15px rgba(38,59,89,.035);
    transition: .2s;
}

.card:hover {
    transform: translateY(-3px);
}

.card-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    margin-bottom: 16px;
    font-size: 19px;
}

.blue .card-icon {
    background: #E5EEF9;
    color: #5485BD;
}

.purple .card-icon {
    background: #EEE9F8;
    color: #8771B5;
}

.green .card-icon {
    background: #E6F2EB;
    color: #67977B;
}

.orange .card-icon {
    background: #F8EFE2;
    color: #B68B53;
}

.red .card-icon {
    background: #F7E9E9;
    color: #B87575;
}

.card p {
    color: #8997A9;
    font-size: 12px;
    margin-bottom: 9px;
}

.card h2 {
    font-size: 23px;
    color: #34445D;
    overflow-wrap: anywhere;
}

/* CHARTS */
.charts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.chart-box {
    background: #FFFFFF;
    border: 1px solid #E4EAF1;
    border-radius: 13px;
    padding: 22px;
    min-width: 0;
}

.chart-box h3 {
    font-size: 15px;
    color: #34445D;
    margin-bottom: 20px;
}

.chart-container {
    height: 260px;
    position: relative;
}

/* TABLE */
.section {
    background: #FFFFFF;
    border: 1px solid #E4EAF1;
    border-radius: 13px;
    padding: 22px;
    margin-top: 22px;
}

.section h3 {
    font-size: 15px;
    margin-bottom: 18px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #F1F4F8;
    color: #65768D;
    text-align: left;
    padding: 13px;
    font-size: 12px;
}

td {
    padding: 14px 13px;
    border-bottom: 1px solid #EDF0F4;
    font-size: 12px;
    color: #617187;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    background: #EAF0F7;
    color: #5485BD;
}

.status.success,
.status.berhasil,
.status.completed {
    background: #E6F2EB;
    color: #56866C;
}

.status.failed,
.status.gagal,
.status.cancelled {
    background: #F7E9E9;
    color: #B87575;
}

.status.pending,
.status.menunggu {
    background: #F8EFE2;
    color: #B68B53;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #8997A9;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 750px) {
    .sidebar {
        width: 75px;
        padding: 22px 9px;
    }

    .brand {
        padding: 0 0 25px;
        text-align: center;
    }

    .brand h2 {
        font-size: 13px;
    }

    .brand p,
    .menu-title,
    .menu-text,
    .admin-info {
        display: none;
    }

    .menu-list a {
        justify-content: center;
        padding: 13px 5px;
    }

    .menu-icon {
        font-size: 19px;
    }

    .logout {
        font-size: 0;
        padding: 12px 5px;
    }

    .logout:after {
        content: "↪";
        font-size: 19px;
    }

    .main-content {
        margin-left: 75px;
        padding: 22px 15px;
    }

    .charts {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 480px) {
    .cards {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .card {
        padding: 14px;
    }

    .card h2 {
        font-size: 19px;
    }

    .topbar h1 {
        font-size: 20px;
    }

    .date-label {
        display: none;
    }

    .chart-box,
    .section {
        padding: 15px;
    }
}

    .notification-badge {
    margin-left: auto;
    min-width: 21px;
    height: 21px;
    padding: 0 6px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    background: #E5484D;
    color: #FFFFFF;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <h2>ALPHA BOOST</h2>
        <p>Admin Management Panel</p>
    </div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu-list">
        <a href="/alpha_boost/admin/dashboard" class="active">
            <span class="menu-icon">⌂</span>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="/alpha_boost/admin/products">
            <span class="menu-icon">▣</span>
            <span class="menu-text">Produk</span>
        </a>

        <a href="/alpha_boost/admin/transactions">
            <span class="menu-icon">▤</span>
            <span class="menu-text">Transaksi</span>
        </a>

        <a href="/alpha_boost/admin/payment-methods">
            <span class="menu-icon">▧</span>
            <span class="menu-text">Metode Pembayaran</span>
        </a>

        <a href="/alpha_boost/admin/payments">
            <span class="menu-icon">✓</span>
            <span class="menu-text">Verifikasi Pembayaran</span>
        </a>

        <a href="/alpha_boost/admin/transaction-logs">
            <span class="menu-icon">◷</span>
            <span class="menu-text">Log Transaksi</span>
        </a>

        <a href="/alpha_boost/admin/reports">
            <span class="menu-icon">▥</span>
            <span class="menu-text">Laporan</span>
        </a>

        <?php
        require_once __DIR__ . '/../../Models/Notification.php';

        $notificationModel = new Notification();

        $unreadNotificationCount = $notificationModel
            ->countUnreadAdminNotifications($_SESSION['admin_id'] ?? 0);
        ?>

        <a href="/alpha_boost/admin/notifications">
            <span class="menu-icon">♧</span>
            <span class="menu-text">Notifikasi</span>

            <?php if ($unreadNotificationCount > 0): ?>
                <span class="notification-badge">
                    <?= $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount ?>
                </span>
            <?php endif; ?>
        </a>

        <a href="/alpha_boost/admin/profile">
            <span class="menu-icon">♙</span>
            <span class="menu-text">Profil Admin</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="admin-info">
            <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
            <span>Administrator</span>
        </div>

        <a href="/alpha_boost/admin/logout" class="logout">
            Keluar dari Admin
        </a>
    </div>

</aside>

<main class="main-content">

    <header class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang kembali, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>!</p>
        </div>

        <div class="date-label">
            Alpha Boost Admin
        </div>
    </header>

    <h2 class="section-title">Ringkasan Sistem</h2>

    <div class="cards">

        <div class="card blue">
            <div class="card-icon">♙</div>
            <p>Total Pengguna</p>
            <h2><?= number_format($totalUsers) ?></h2>
        </div>

        <div class="card purple">
            <div class="card-icon">▣</div>
            <p>Total Produk</p>
            <h2><?= number_format($totalProducts) ?></h2>
        </div>

        <div class="card orange">
            <div class="card-icon">▤</div>
            <p>Total Transaksi</p>
            <h2><?= number_format($totalTransactions) ?></h2>
        </div>

        <div class="card green">
            <div class="card-icon">Rp</div>
            <p>Total Pendapatan</p>
            <h2 style="font-size:20px"><?= formatRupiah($totalRevenue) ?></h2>
        </div>

        <div class="card orange">
            <div class="card-icon">◷</div>
            <p>Menunggu Pembayaran</p>
            <h2><?= number_format($pendingPayment) ?></h2>
        </div>

        <div class="card purple">
            <div class="card-icon">✓</div>
            <p>Menunggu Verifikasi</p>
            <h2><?= number_format($pendingVerification) ?></h2>
        </div>

        <div class="card green">
            <div class="card-icon">✓</div>
            <p>Transaksi Berhasil</p>
            <h2><?= number_format($successfulTransactions) ?></h2>
        </div>

        <div class="card red">
            <div class="card-icon">×</div>
            <p>Transaksi Gagal</p>
            <h2><?= number_format($failedTransactions) ?></h2>
        </div>

    </div>

    <h2 class="section-title">Statistik dan Analisis</h2>

    <div class="charts">
        <div class="chart-box">
            <h3>Grafik Transaksi</h3>
            <div class="chart-container">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>

        <div class="chart-box">
            <h3>Grafik Pendapatan</h3>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Transaksi Terbaru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Nama Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($recentTransactions)): ?>
                    <?php foreach ($recentTransactions as $index => $transaction): ?>
                        <?php
                        $status = strtolower((string)($transaction['status'] ?? 'pending'));
                        $statusClass = preg_replace('/[^a-z0-9_-]/', '', $status);
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($transaction['invoice_code'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($transaction['customer_name'] ?? '-') ?></td>
                            <td><?= formatRupiah($transaction['total_amount'] ?? 0) ?></td>
                            <td>
                                <span class="status <?= htmlspecialchars($statusClass) ?>">
                                    <?= htmlspecialchars(ucfirst($status)) ?>
                                </span>
                            </td>
                            <td>
                                <?= !empty($transaction['created_at'])
                                    ? htmlspecialchars(date('d/m/Y H:i', strtotime($transaction['created_at'])))
                                    : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="empty">Belum ada transaksi terbaru.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>


<script>
const transactionData = <?= json_encode(
    $transactionChart,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const revenueData = <?= json_encode(
    $revenueChart,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

// Mengambil label tanggal dari database
function getLabels(data) {
    if (!Array.isArray(data)) return [];
    return data.map(item => item.label);
}

// Mengambil jumlah transaksi atau pendapatan
function getValues(data) {
    if (!Array.isArray(data)) return [];
    return data.map(item => Number(item.total) || 0);
}

// Membuat grafik
function createChart(id, data, label, color, type) {
    const canvas = document.getElementById(id);

    if (!canvas) {
        console.error('Canvas tidak ditemukan:', id);
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    new Chart(canvas, {
        type: type,
        data: {
            labels: getLabels(data),
            datasets: [{
                label: label,
                data: getValues(data),
                backgroundColor: type === 'line'
                    ? 'rgba(105, 151, 123, 0.13)'
                    : 'rgba(84, 133, 189, 0.65)',
                borderColor: color,
                borderWidth: 2,
                borderRadius: type === 'bar' ? 6 : 0,
                fill: type === 'line',
                tension: 0.35,
                pointBackgroundColor: color,
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: type === 'line' ? 4 : 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#718198',
                        usePointStyle: true
                    }
                },
                tooltip: {
                    enabled: true,
                    callbacks: {
                        label: function(context) {
                            if (type === 'line') {
                                return 'Pendapatan: Rp ' +
                                    Number(context.raw).toLocaleString('id-ID');
                            }

                            return 'Transaksi: ' + context.raw;
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#8997A9' },
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#8997A9',
                        precision: 0
                    },
                    grid: { color: '#EDF0F4' }
                }
            }
        }
    });
}

// Jalankan setelah halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    createChart(
        'transactionChart',
        transactionData,
        'Jumlah Transaksi',
        '#5485BD',
        'bar'
    );

    createChart(
        'revenueChart',
        revenueData,
        'Pendapatan (Rp)',
        '#69977B',
        'line'
    );
});
</script>

</body>
</html>

<?php
$totalTransactions = (int) ($summary['total_transactions'] ?? 0);
$totalRevenue = (float) ($summary['total_revenue'] ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Laporan Penjualan') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #F1F4F9;
            color: #263B59;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #263B59;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            padding: 5px 12px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .brand h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #B8C7DC;
            font-size: 12px;
        }

        .menu-title {
            margin: 25px 12px 12px;
            color: #AABBD2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            padding: 12px 14px;
            border-radius: 9px;
            color: #DCE5F1;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu-list a:hover {
            background: rgba(255,255,255,0.09);
        }

        .menu-list a.active {
            background: #5485BD;
            color: white;
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-info {
            padding: 14px;
            background: rgba(255,255,255,0.08);
            border-radius: 9px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .admin-info strong {
            font-size: 14px;
        }

        .admin-info span {
            color: #B8C7DC;
            font-size: 12px;
        }

        .logout {
            display: block;
            margin-top: 12px;
            padding: 12px;
            text-align: center;
            color: #F2CACA;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 9px;
            font-size: 13px;
        }

        .logout:hover {
            background: rgba(255,255,255,0.08);
        }

        .main-content {
            margin-left: 255px;
            padding: 32px;
            min-height: 100vh;
        }

        .container {
            max-width: 1250px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            margin: 0 0 9px;
            font-size: 28px;
            color: #263B59;
        }

        .subtitle {
            margin: 0;
            color: #7A8799;
            font-size: 14px;
        }

        .filter {
            background: white;
            padding: 22px;
            border-radius: 15px;
            margin-bottom: 24px;
            display: flex;
            align-items: end;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            color: #52647D;
            font-size: 13px;
            font-weight: 600;
        }

        input[type="date"] {
            padding: 12px;
            border: 1px solid #DCE3ED;
            border-radius: 9px;
            background: #FAFBFD;
            color: #263B59;
            font-family: Arial, sans-serif;
            outline: none;
        }

        input[type="date"]:focus {
            border-color: #5485BD;
        }

        .filter button {
            padding: 13px 20px;
            background: #5485BD;
            border: none;
            border-radius: 9px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .filter button:hover {
            background: #426F9F;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
            border: 1px solid #E9EEF5;
        }

        .card p {
            color: #7A8799;
            margin: 0 0 15px;
            font-size: 14px;
        }

        .card h2 {
            margin: 0;
            font-size: 27px;
            color: #5485BD;
            overflow-wrap: anywhere;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
            border: 1px solid #E9EEF5;
        }

        .table-card h2 {
            margin: 0 0 22px;
            font-size: 19px;
            color: #263B59;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 14px;
            text-align: left;
            border-bottom: 1px solid #EDF1F6;
            font-size: 13px;
        }

        th {
            background: #F5F7FB;
            color: #65758C;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            color: #52647D;
        }

        tbody tr:hover {
            background: #FAFBFD;
        }

        .status {
            color: #438768;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #8A96A7;
            padding: 30px;
        }

        @media (max-width: 1000px) {
            .main-content {
                padding: 25px;
            }

            .summary {
                gap: 15px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                padding: 5px 0 20px;
                text-align: center;
            }

            .brand h2 {
                font-size: 11px;
                letter-spacing: 0;
            }

            .brand p,
            .menu-title,
            .menu-text,
            .admin-info,
            .logout {
                display: none;
            }

            .menu-list a {
                justify-content: center;
                padding: 13px 8px;
            }

            .menu-icon {
                font-size: 19px;
            }

            .main-content {
                margin-left: 75px;
                padding: 20px 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .filter {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-group,
            input[type="date"],
            .filter button {
                width: 100%;
            }

            .card,
            .table-card {
                padding: 18px;
            }
        }
                .export-btn {
            display: inline-block;
            padding: 13px 20px;
            background: #e53935;
            border-radius: 9px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            transition: 0.2s;
        }

        .export-btn:hover {
            background: #c62828;
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/sidebar.php'; ?>

<main class="main-content">
    <div class="container">

        <div class="header">
            <h1>Laporan Penjualan</h1>
            <p class="subtitle">
                Ringkasan pendapatan dan transaksi Alpha Boost.
            </p>
        </div>

        <!-- FILTER TANGGAL -->
        <form method="GET" action="/alpha_boost/admin/reports" class="filter">

            <div class="filter-group">
                <label for="start_date">Tanggal Mulai</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="<?= htmlspecialchars($startDate) ?>"
                    required
                >
            </div>

            <div class="filter-group">
                <label for="end_date">Tanggal Akhir</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="<?= htmlspecialchars($endDate) ?>"
                    required
                >
            </div>

            <button type="submit">Tampilkan Laporan</button>

            <a
                href="/alpha_boost/admin/reports/export-pdf?start_date=<?= urlencode($startDate) ?>&end_date=<?= urlencode($endDate) ?>"
                class="export-btn"
            >
                Export PDF
            </a>
        </form>

        <!-- RINGKASAN -->
        <div class="summary">

            <div class="card">
                <p>Total Transaksi Berhasil</p>
                <h2>
                    <?= number_format($totalTransactions, 0, ',', '.') ?>
                </h2>
            </div>

            <div class="card">
                <p>Total Pendapatan</p>
                <h2>
                    Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                </h2>
            </div>

        </div>

        <!-- TABEL TRANSAKSI -->
        <div class="table-card">

            <h2>Daftar Transaksi Berhasil</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Nama Pelanggan</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($transactions)): ?>

                        <?php foreach ($transactions as $index => $transaction): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($transaction['invoice_code']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($transaction['customer_name']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $transaction['total_amount'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td class="status">
                                    <?= htmlspecialchars($transaction['status']) ?>
                                </td>

                                <td>
                                    <?= date(
                                        'd-m-Y H:i',
                                        strtotime($transaction['created_at'])
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada transaksi berhasil pada periode ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

        <!-- REKAP PENDAPATAN HARIAN -->
        <div class="table-card">

            <h2>Rekap Pendapatan Harian</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($dailyRevenue)): ?>

                        <?php foreach ($dailyRevenue as $index => $daily): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= date(
                                        'd-m-Y',
                                        strtotime($daily['tanggal'])
                                    ) ?>
                                </td>

                                <td>
                                    <?= number_format(
                                        (int) $daily['total_transactions'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $daily['total_revenue'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada rekap pendapatan harian.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>
</main>

</body>
</html>

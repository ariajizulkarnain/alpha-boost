
<?php
$totalTransactions = (int) ($summary['total_transactions'] ?? 0);
$totalRevenue = (float) ($summary['total_revenue'] ?? 0);

function pdfEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function pdfRupiah($amount)
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function pdfDate($date)
{
    return date('d-m-Y', strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Alpha Boost</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263445;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1687ff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #0878e8;
            font-size: 24px;
            margin: 0 0 5px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 4px 0;
            color: #64748b;
        }

        .period {
            text-align: center;
            margin-bottom: 20px;
            font-size: 11px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            width: 50%;
            padding: 14px;
            border: 1px solid #dbeafe;
            background-color: #eff6ff;
        }

        .summary-label {
            color: #64748b;
            font-size: 9px;
        }

        .summary-value {
            color: #0878e8;
            font-size: 17px;
            font-weight: bold;
            margin-top: 6px;
        }

        h3 {
            color: #0878e8;
            margin-top: 22px;
            margin-bottom: 10px;
            font-size: 12px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th {
            background-color: #0878e8;
            color: white;
            padding: 9px 6px;
            border: 1px solid #0878e8;
            text-align: left;
        }

        table.data td {
            padding: 8px 6px;
            border: 1px solid #dbe2ea;
        }

        table.data tr:nth-child(even) {
            background-color: #f1f7ff;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .status {
            color: #087b45;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 15px;
            color: #64748b;
        }

        .footer {
            margin-top: 25px;
            border-top: 1px solid #dbe2ea;
            padding-top: 10px;
            text-align: center;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <!-- HEADER LAPORAN -->
    <div class="header">
        <h1>ALPHA BOOST</h1>
        <p>Laporan Penjualan dan Transaksi</p>
        <p>Sistem Penjualan Diamond Game</p>
    </div>

    <!-- PERIODE LAPORAN -->
    <div class="period">
        <strong>Periode Laporan:</strong>
        <?= pdfDate($startDate); ?>
        sampai
        <?= pdfDate($endDate); ?>
    </div>

    <!-- RINGKASAN -->
    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">
                    TOTAL TRANSAKSI BERHASIL
                </div>

                <div class="summary-value">
                    <?= number_format($totalTransactions, 0, ',', '.'); ?>
                </div>
            </td>

            <td>
                <div class="summary-label">
                    TOTAL PENDAPATAN
                </div>

                <div class="summary-value">
                    <?= pdfRupiah($totalRevenue); ?>
                </div>
            </td>
        </tr>
    </table>

    <!-- DAFTAR TRANSAKSI -->
    <h3>DAFTAR TRANSAKSI BERHASIL</h3>

    <table class="data">
        <thead>
            <tr>
                <th width="5%" class="center">No</th>
                <th width="20%">Invoice</th>
                <th width="25%">Nama Pelanggan</th>
                <th width="18%">Total Pembayaran</th>
                <th width="12%">Status</th>
                <th width="20%">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($transactions)): ?>

                <?php foreach ($transactions as $index => $transaction): ?>
                    <tr>
                        <td class="center">
                            <?= $index + 1; ?>
                        </td>

                        <td>
                            <?= pdfEscape($transaction['invoice_code']); ?>
                        </td>

                        <td>
                            <?= pdfEscape($transaction['customer_name']); ?>
                        </td>

                        <td class="right">
                            <?= pdfRupiah($transaction['total_amount']); ?>
                        </td>

                        <td class="status">
                            <?= pdfEscape($transaction['status']); ?>
                        </td>

                        <td>
                            <?= pdfEscape(date(
                                'd-m-Y H:i',
                                strtotime($transaction['created_at'])
                            )); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6" class="empty">
                        Tidak ada transaksi berhasil pada periode ini.
                    </td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

    <!-- REKAP PENDAPATAN HARIAN -->
    <h3>REKAP PENDAPATAN HARIAN</h3>

    <table class="data">
        <thead>
            <tr>
                <th width="10%" class="center">No</th>
                <th width="35%">Tanggal</th>
                <th width="25%" class="center">Jumlah Transaksi</th>
                <th width="30%">Total Pendapatan</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($dailyRevenue)): ?>

                <?php foreach ($dailyRevenue as $index => $daily): ?>
                    <tr>
                        <td class="center">
                            <?= $index + 1; ?>
                        </td>

                        <td>
                            <?= pdfDate($daily['tanggal']); ?>
                        </td>

                        <td class="center">
                            <?= number_format(
                                (int) $daily['total_transactions'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </td>

                        <td class="right">
                            <?= pdfRupiah($daily['total_revenue']); ?>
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

    <!-- FOOTER -->
    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem Alpha Boost.
        <br>
        Dicetak pada <?= date('d-m-Y H:i:s'); ?>
    </div>

</body>
</html>

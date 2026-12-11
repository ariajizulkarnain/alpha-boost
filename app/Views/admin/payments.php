
<?php
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Daftar Pembayaran') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F1F4F9;
            font-family: Arial, sans-serif;
            color: #263B59;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #263B59;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            padding: 5px 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .brand p {
            margin: 7px 0 0;
            font-size: 12px;
            color: #B9C7D9;
        }

        .menu-title {
            margin: 25px 10px 12px;
            font-size: 11px;
            color: #AABBD0;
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
            padding: 12px;
            border-radius: 8px;
            color: #DCE5F0;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-list a:hover,
        .menu-list a.active {
            background: #5485BD;
            color: white;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 18px;
        }

        .admin-info strong,
        .admin-info span {
            display: block;
        }

        .admin-info strong {
            font-size: 14px;
        }

        .admin-info span {
            font-size: 12px;
            color: #B9C7D9;
            margin-top: 5px;
        }

        .logout {
            display: block;
            margin-top: 15px;
            padding: 10px;
            border-radius: 7px;
            text-align: center;
            text-decoration: none;
            color: #FFE1E1;
            background: rgba(255,255,255,.1);
            font-size: 13px;
        }

        .logout:hover {
            background: rgba(255,255,255,.18);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 255px;
            padding: 32px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 27px;
            color: #263B59;
        }

        .description {
            color: #7A8798;
            margin: 9px 0 0;
            font-size: 14px;
        }

        .table-card {
            background: white;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(38,59,89,.04);
        }

        .table-heading {
            margin-bottom: 20px;
        }

        .table-heading h3 {
            margin: 0;
            font-size: 17px;
        }

        .table-heading p {
            margin: 7px 0 0;
            color: #8994A3;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .payment-table th,
        .payment-table td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #EDF0F5;
            font-size: 13px;
        }

        .payment-table th {
            background: #F5F7FA;
            color: #65748A;
            font-size: 12px;
            font-weight: 600;
        }

        .payment-table td {
            color: #46566D;
        }

        .payment-table tbody tr:hover {
            background: #FAFBFD;
        }

        .invoice {
            color: #365F91;
            font-weight: 600;
        }

        .total {
            color: #263B59;
            font-weight: 600;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #F8EFE2;
            color: #A87535;
            font-size: 11px;
            font-weight: 600;
        }

        .detail-button {
            display: inline-block;
            padding: 8px 14px;
            background: #E8F0FA;
            color: #426D9F;
            text-decoration: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .detail-button:hover {
            background: #5485BD;
            color: white;
        }

        .empty-message {
            padding: 35px;
            text-align: center;
            color: #8994A3;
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
                padding: 13px 5px;
            }

            .menu-icon {
                font-size: 19px;
            }

            .main-content {
                margin-left: 75px;
                padding: 20px 14px;
            }

            .page-header h1 {
                font-size: 22px;
            }

            .table-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/sidebar.php'; ?>

<main class="main-content">

    <div class="page-header">
        <h1>Verifikasi Pembayaran</h1>
        <p class="description">
            Kelola dan periksa pembayaran pelanggan Alpha Boost.
        </p>
    </div>

    <section class="table-card">

        <div class="table-heading">
            <h3>Daftar Pembayaran</h3>
            <p>Informasi pembayaran yang masuk dari pelanggan.</p>
        </div>

        <?php if (!empty($payments)): ?>

            <div class="table-wrapper">

                <table class="payment-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Invoice</th>
                            <th>Nama Pelanggan</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($payments as $index => $payment): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td class="invoice">
                                    <?= e($payment['invoice_code']) ?>
                                </td>

                                <td>
                                    <?= e($payment['customer_name']) ?>
                                </td>

                                <td>
                                    <?= e($payment['method_name']) ?>
                                </td>

                                <td class="total">
                                    Rp <?= number_format(
                                        (float) $payment['amount'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= e($payment['payment_status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        class="detail-button"
                                        href="/alpha_boost/admin/payment-detail?id=<?= e($payment['payment_id']) ?>"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-message">
                Belum ada pembayaran pelanggan.
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>

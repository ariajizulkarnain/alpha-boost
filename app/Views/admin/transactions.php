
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
    <title><?= e($title ?? 'Manajemen Transaksi') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F1F4F9;
            margin: 0;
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
            color: #263B59;
        }

        .table-heading p {
            margin: 7px 0 0;
            color: #8994A3;
            font-size: 13px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #EDF0F5;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            background: #F5F7FA;
            color: #65748A;
            font-size: 12px;
            font-weight: 600;
        }

        td {
            color: #46566D;
        }

        tbody tr:hover {
            background: #FAFBFD;
        }

        .invoice {
            font-weight: 600;
            color: #365F91;
        }

        .total {
            font-weight: 600;
            color: #263B59;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #EEE9F8;
            color: #75629C;
            font-size: 11px;
            font-weight: 600;
        }

        .detail {
            display: inline-block;
            padding: 8px 13px;
            background: #E8F0FA;
            color: #426D9F;
            text-decoration: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .detail:hover {
            background: #5485BD;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 35px;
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
        <h1>Manajemen Transaksi</h1>
        <p class="description">
            Kelola dan pantau seluruh transaksi pelanggan Alpha Boost.
        </p>
    </div>

    <section class="table-card">

        <div class="table-heading">
            <h3>Daftar Transaksi</h3>
            <p>Informasi seluruh transaksi pelanggan.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>User ID Game</th>
                        <th>Zone ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($transactions)): ?>

                        <?php foreach ($transactions as $index => $transaction): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td class="invoice">
                                    <?= e($transaction['invoice_code']) ?>
                                </td>

                                <td>
                                    <?= e($transaction['customer_name']) ?>
                                </td>

                                <td>
                                    <?= e($transaction['game_user_id']) ?>
                                </td>

                                <td>
                                    <?= e($transaction['game_zone_id']) ?>
                                </td>

                                <td class="total">
                                    Rp <?= number_format((float) $transaction['total_amount'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= e($transaction['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($transaction['created_at']) ?>
                                </td>

                                <td>
                                    <a class="detail"
                                       href="/alpha_boost/admin/transactions/detail?id=<?= (int) $transaction['id'] ?>">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>

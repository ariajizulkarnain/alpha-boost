
<?php
$success = $_SESSION['success'] ?? '';
$error = $_SESSION['error'] ?? '';

unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Manajemen Metode Pembayaran') ?></title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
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

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: #5485BD;
            color: white;
        }

        .btn-primary:hover {
            background: #426D9F;
        }

        .btn-warning {
            background: #F8EFE2;
            color: #A87535;
        }

        .btn-warning:hover {
            background: #F1E2CC;
        }

        .btn-success {
            background: #E6F2EB;
            color: #477C5B;
        }

        .btn-danger {
            background: #F7E9E9;
            color: #B45F5F;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #E6F2EB;
            color: #477C5B;
        }

        .alert-error {
            background: #F7E9E9;
            color: #B45F5F;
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

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px 13px;
            border-bottom: 1px solid #EDF0F5;
            text-align: left;
            font-size: 13px;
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

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-active {
            background: #E6F2EB;
            color: #477C5B;
        }

        .status-inactive {
            background: #F7E9E9;
            color: #B45F5F;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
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
        <div>
            <h1>Metode Pembayaran</h1>
            <p class="description">
                Kelola metode pembayaran untuk transaksi pelanggan Alpha Boost.
            </p>
        </div>

        <a href="/alpha_boost/admin/payment-methods/create"
           class="btn btn-primary">
            + Tambah Metode
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <section class="table-card">

        <div class="table-heading">
            <h3>Daftar Metode Pembayaran</h3>
            <p>Informasi rekening dan status metode pembayaran.</p>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Metode</th>
                        <th>Jenis</th>
                        <th>Nama Pemilik</th>
                        <th>Nomor Akun</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($methods)): ?>

                        <?php foreach ($methods as $index => $method): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($method['method_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($method['method_type']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($method['account_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($method['account_number']) ?>
                                </td>

                                <td>
                                    <?php if ($method['is_active']): ?>
                                        <span class="status status-active">
                                            Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="status status-inactive">
                                            Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a class="btn btn-warning"
                                           href="/alpha_boost/admin/payment-methods/edit?id=<?= (int) $method['id'] ?>">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="/alpha_boost/admin/payment-methods/toggle">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int) $method['id'] ?>">

                                            <input type="hidden"
                                                   name="status"
                                                   value="<?= $method['is_active'] ? 'false' : 'true' ?>">

                                            <button type="submit"
                                                    class="btn <?= $method['is_active'] ? 'btn-danger' : 'btn-success' ?>"
                                                    onclick="return confirm('Yakin ingin mengubah status metode pembayaran ini?')">

                                                <?= $method['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>

                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada metode pembayaran.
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

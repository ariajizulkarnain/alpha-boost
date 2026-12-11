
<?php
function productRupiah($price)
{
    return 'Rp ' . number_format((float)$price, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Manajemen Produk') ?></title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 27px;
        }

        .header h1 {
            color: #263B59;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8997A9;
            font-size: 13px;
        }

        .button {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .primary {
            background: #5485BD;
            color: white;
        }

        .primary:hover {
            background: #426F9F;
        }

        .secondary {
            background: #E8EDF4;
            color: #45617F;
        }

        .danger {
            background: #F7E9E9;
            color: #B87575;
        }

        .success {
            background: #E6F2EB;
            color: #56866C;
        }

        .table-box {
            background: white;
            padding: 23px;
            border-radius: 13px;
            border: 1px solid #E4EAF1;
            box-shadow: 0 4px 15px rgba(38,59,89,.035);
            overflow-x: auto;
        }

        .table-heading {
            margin-bottom: 20px;
        }

        .table-heading h3 {
            font-size: 16px;
            color: #34445D;
            margin-bottom: 6px;
        }

        .table-heading p {
            font-size: 12px;
            color: #8997A9;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #EDF0F4;
            font-size: 13px;
        }

        th {
            background: #F1F4F8;
            color: #65768D;
            font-size: 12px;
        }

        td {
            color: #617187;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .active-status {
            background: #E6F2EB;
            color: #56866C;
        }

        .inactive {
            background: #F7E9E9;
            color: #B87575;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            display: inline;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #8997A9;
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
        }

        @media(max-width: 480px) {
            .header h1 {
                font-size: 20px;
            }

            .table-box {
                padding: 15px;
            }

            .button {
                padding: 10px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/sidebar.php'; ?>

<main class="main-content">

    <div class="header">
        <div>
            <h1>Manajemen Produk</h1>
            <p class="subtitle">
                Kelola produk diamond Alpha Boost
            </p>
        </div>

        <div>
            <a href="/alpha_boost/admin/products/create" class="button primary">
                + Tambah Produk
            </a>
        </div>
    </div>

    <div class="table-box">

        <div class="table-heading">
            <h3>Daftar Produk</h3>
            <p>Informasi dan pengelolaan produk Alpha Boost</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Jumlah Diamond</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $index => $product): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($product['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($product['category_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= number_format((int)$product['diamond_amount']) ?>
                            </td>

                            <td>
                                <?= productRupiah($product['price']) ?>
                            </td>

                            <td>
                                <?php if ($product['is_active']): ?>
                                    <span class="status active-status">Aktif</span>
                                <?php else: ?>
                                    <span class="status inactive">Nonaktif</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="/alpha_boost/admin/products/edit?id=<?= (int)$product['id'] ?>"
                                        class="button secondary">
                                        Edit
                                    </a>

                                    <form
                                        action="/alpha_boost/admin/products/toggle"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengubah status produk ini?')">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$product['id'] ?>">

                                        <input
                                            type="hidden"
                                            name="status"
                                            value="<?= $product['is_active'] ? '0' : '1' ?>">

                                        <?php if ($product['is_active']): ?>
                                            <button type="submit" class="button danger">
                                                Nonaktifkan
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="button success">
                                                Aktifkan
                                            </button>
                                        <?php endif; ?>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada produk.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

</body>
</html>

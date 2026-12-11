
<?php
function e($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Detail Riwayat Status') ?></title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #263247;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        h2 {
            margin-top: 0;
        }

        .item {
            padding: 16px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .item:last-child {
            border-bottom: none;
        }

        .label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 7px;
        }

        .value {
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #334155;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .empty {
            padding: 20px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h2>Detail Riwayat Status Transaksi</h2>

        <?php if (!empty($logs)): ?>

            <?php foreach ($logs as $log): ?>

                <div class="item">
                    <div class="label">Status Sebelumnya</div>
                    <div class="value">
                        <?= e($log['old_status'] ?: 'Status awal') ?>
                    </div>
                </div>

                <div class="item">
                    <div class="label">Status Baru</div>
                    <div class="value">
                        <?= e($log['new_status']) ?>
                    </div>
                </div>

                <div class="item">
                    <div class="label">Catatan</div>
                    <div class="value">
                        <?= e($log['notes'] ?: '-') ?>
                    </div>
                </div>

                <div class="item">
                    <div class="label">Admin ID</div>
                    <div class="value">
                        <?= e($log['admin_id'] ?: '-') ?>
                    </div>
                </div>

                <div class="item">
                    <div class="label">Waktu Perubahan</div>
                    <div class="value">
                        <?= e($log['created_at']) ?>
                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                Belum ada riwayat untuk transaksi ini.
            </div>

        <?php endif; ?>

        <a href="/alpha_boost/admin/transaction-logs" class="btn">
            Kembali
        </a>

    </div>
</div>

</body>
</html>

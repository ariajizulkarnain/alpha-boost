
<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

$status = $transaction['status'] ?? '-';
$paymentStatus = $transaction['payment_status'] ?? '';

$canPayAgain = (
    $status === 'Menunggu Pembayaran' &&
    $paymentStatus === 'Ditolak'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Detail Transaksi') ?></title>

    <style>
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f6fc;
            color: #26324b;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        h2 {
            margin-top: 0;
            color: #3546a5;
        }

        .item {
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            color: #777;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .value {
            font-weight: bold;
        }

        .total {
            color: #3546a5;
            font-size: 22px;
        }

        .back, .pay-again {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 18px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .back {
            background: #64748b;
        }

        .pay-again {
            background: #16a34a;
            margin-right: 8px;
        }

        .rejected {
            margin-top: 20px;
            padding: 15px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            line-height: 1.6;
        }

        .rejected p {
            margin-bottom: 0;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            .back, .pay-again {
                display: block;
                text-align: center;
                margin-right: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detail Transaksi</h2>

    <div class="item">
        <div class="label">Kode Invoice</div>
        <div class="value"><?= e($transaction['invoice_code'] ?? '-') ?></div>
    </div>

    <div class="item">
        <div class="label">Produk</div>
        <div class="value"><?= e($transaction['product_name'] ?? '-') ?></div>
    </div>

    <div class="item">
        <div class="label">Jumlah Diamond</div>
        <div class="value">
            <?= number_format((int) ($transaction['diamond_amount'] ?? 0), 0, ',', '.') ?>
            Diamonds
        </div>
    </div>

    <div class="item">
        <div class="label">User ID Game</div>
        <div class="value"><?= e($transaction['game_user_id'] ?? '-') ?></div>
    </div>

    <div class="item">
        <div class="label">Zone ID</div>
        <div class="value"><?= e($transaction['game_zone_id'] ?? '-') ?></div>
    </div>

    <div class="item">
        <div class="label">Jumlah Pembayaran</div>
        <div class="value total">
            <?= formatRupiah($transaction['total_amount'] ?? 0) ?>
        </div>
    </div>

    <div class="item">
        <div class="label">Metode Pembayaran</div>
        <div class="value"><?= e($transaction['method_name'] ?? '-') ?></div>
    </div>

    <div class="item">
        <div class="label">Status Pembayaran</div>
        <div class="value">
            <?= e($paymentStatus ?: 'Belum melakukan pembayaran') ?>
        </div>
    </div>

    <div class="item">
        <div class="label">Status Transaksi</div>
        <div class="value"><?= e($status) ?></div>
    </div>

    <?php if ($canPayAgain): ?>

        <div class="rejected">
            <strong>Pembayaran Ditolak</strong>

            <p>
                Bukti pembayaran sebelumnya ditolak oleh admin.
            </p>

            <p>
                <strong>Alasan penolakan:</strong><br>
                <?= e($transaction['rejection_reason'] ?? 'Tidak ada alasan yang diberikan admin.') ?>
            </p>

            <p>
                Silakan periksa kembali pembayaran dan unggah bukti yang benar.
            </p>
        </div>

        <a
            href="/alpha_boost/payment?id=<?= (int) $transaction['id'] ?>"
            class="pay-again"
        >
            Upload Ulang Bukti Pembayaran
        </a>

    <?php endif; ?>

    <a href="/alpha_boost/transactions" class="back">
        Kembali ke Riwayat
    </a>

</div>

</body>
</html>

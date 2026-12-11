
<?php

function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$transaction = $transaction ?? [];
$status = $transaction['status'] ?? '';
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);

$statusClass = match ($status) {
    'Berhasil' => 'success',
    'Diproses' => 'processing',
    'Menunggu Pembayaran' => 'pending',
    'Menunggu Verifikasi' => 'verification',
    'Gagal' => 'failed',
    default => 'neutral'
};

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($title ?? 'Detail Transaksi - Alpha Boost') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: Arial, sans-serif;
            background: #f1f4f9;
            color: #263b59;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            color: #7b8798;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(38, 59, 89, 0.06);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f5;
        }

        .invoice-header small {
            display: block;
            color: #8994a5;
            margin-bottom: 7px;
        }

        .invoice-header h2 {
            margin: 0;
            font-size: 19px;
            overflow-wrap: anywhere;
        }

        .badge {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #15803d;
        }

        .processing {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .pending {
            background: #fef3c7;
            color: #a16207;
        }

        .verification {
            background: #ede9fe;
            color: #6d28d9;
        }

        .failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .neutral {
            background: #edf0f5;
            color: #475569;
        }

        .section-title {
            font-size: 15px;
            margin: 25px 0 10px;
            color: #263b59;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f2f6;
            font-size: 14px;
        }

        .detail-row strong {
            color: #7b8798;
            font-weight: 500;
        }

        .detail-row span {
            text-align: right;
            overflow-wrap: anywhere;
            color: #263b59;
            font-weight: 600;
        }

        .total {
            color: #2563eb !important;
            font-size: 19px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-area {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf0f5;
        }

        .action-info {
            color: #7b8798;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 17px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 12px 19px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .btn-back {
            background: #263b59;
            color: white;
        }

        .btn-complete {
            background: #16a34a;
            color: white;
        }

        .completed-info {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-top: 22px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 12px;
            }

            .card {
                padding: 19px;
            }

            .header h1 {
                font-size: 22px;
            }

            .detail-row {
                gap: 12px;
                font-size: 13px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Detail Transaksi</h1>
        <p>Informasi lengkap transaksi pelanggan Alpha Boost.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">

        <div class="invoice-header">
            <div>
                <small>Kode Invoice</small>
                <h2><?= e($transaction['invoice_code'] ?? '-') ?></h2>
            </div>

            <span class="badge <?= e($statusClass) ?>">
                <?= e($status ?: 'Tidak diketahui') ?>
            </span>
        </div>

        <h3 class="section-title">Informasi Pelanggan</h3>

        <div class="detail-row">
            <strong>Nama Pelanggan</strong>
            <span><?= e($transaction['customer_name'] ?? '-') ?></span>
        </div>

        <div class="detail-row">
            <strong>Email Pelanggan</strong>
            <span><?= e($transaction['customer_email'] ?? '-') ?></span>
        </div>

        <h3 class="section-title">Informasi Pesanan</h3>

        <div class="detail-row">
            <strong>User ID Game</strong>
            <span><?= e($transaction['game_user_id'] ?? '-') ?></span>
        </div>

        <div class="detail-row">
            <strong>Zone ID</strong>
            <span><?= e($transaction['game_zone_id'] ?? '-') ?></span>
        </div>

        <div class="detail-row">
            <strong>Tanggal Transaksi</strong>
            <span><?= e($transaction['created_at'] ?? '-') ?></span>
        </div>

        <h3 class="section-title">Informasi Pembayaran</h3>

        <div class="detail-row">
            <strong>Total Pembayaran</strong>
            <span class="total">
                Rp <?= number_format(
                    (float) ($transaction['total_amount'] ?? 0),
                    0,
                    ',',
                    '.'
                ) ?>
            </span>
        </div>

        <?php if ($status === 'Diproses'): ?>

            <div class="action-area">

                <p class="action-info">
                    Pastikan Diamond sudah berhasil dikirim ke akun pelanggan
                    sebelum menyelesaikan transaksi.
                </p>

                <form
                    action="/alpha_boost/admin/transactions/complete"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin Diamond sudah berhasil dikirim dan ingin menyelesaikan transaksi ini?');"
                >
                    <input
                        type="hidden"
                        name="transaction_id"
                        value="<?= e($transaction['id'] ?? '') ?>"
                    >

                    <div class="actions">
                        <button type="submit" class="btn btn-complete">
                            ✓ Selesaikan Pesanan
                        </button>

                        <a
                            href="/alpha_boost/admin/transactions"
                            class="btn btn-back"
                        >
                            Kembali ke Daftar
                        </a>
                    </div>
                </form>

            </div>

        <?php elseif ($status === 'Berhasil'): ?>

            <div class="completed-info">
                ✓ Pesanan ini sudah berhasil diselesaikan.
            </div>

            <div class="actions" style="margin-top: 20px;">
                <a
                    href="/alpha_boost/admin/transactions"
                    class="btn btn-back"
                >
                    Kembali ke Daftar Transaksi
                </a>
            </div>

        <?php else: ?>

            <div class="action-area">
                <p class="action-info">
                    Transaksi belum dapat diselesaikan karena statusnya
                    bukan Diproses.
                </p>

                <a
                    href="/alpha_boost/admin/transactions"
                    class="btn btn-back"
                >
                    Kembali ke Daftar Transaksi
                </a>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

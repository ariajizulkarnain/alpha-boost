
<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($title) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #F3F6FA;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #263B59;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
        }

        /* TOMBOL KEMBALI */
        .back-button {
            display: inline-block;
            padding: 11px 18px;
            margin-bottom: 25px;
            background: #5286C8;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-button:hover {
            background: #3E70B0;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            color: #263B59;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .transaction-card {
            background: #FFFFFF;
            padding: 24px;
            margin-bottom: 20px;
            border: 1px solid #E3E9F0;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .transaction-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            border-bottom: 1px solid #E5EAF1;
        }

        .invoice {
            font-weight: bold;
            color: #263B59;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #E2E8F0;
            color: #334155;
        }

        .status.menunggu {
            background: #FEF3C7;
            color: #92400E;
        }

        .status.verifikasi {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .status.berhasil {
            background: #DCFCE7;
            color: #166534;
        }

        .status.gagal {
            background: #FEE2E2;
            color: #991B1B;
        }

        .transaction-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding-top: 20px;
        }

        .info-label {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-value {
            font-weight: 600;
            color: #263B59;
        }

        .total {
            color: #5286C8;
            font-size: 19px;
            font-weight: bold;
        }

        .payment-section {
            margin-top: 20px;
            padding: 16px;
            background: #F3F7FC;
            border-radius: 9px;
        }

        .payment-section .info-label {
            margin-bottom: 9px;
        }

        .rejection-box {
            margin-top: 15px;
            padding: 14px;
            background: #FEF2F2;
            border-left: 4px solid #DC2626;
            border-radius: 7px;
        }

        .rejection-box strong {
            display: block;
            color: #991B1B;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .rejection-box p {
            margin: 0;
            color: #7F1D1D;
            font-size: 13px;
            line-height: 1.6;
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .detail-button,
        .retry-button {
            display: inline-block;
            padding: 11px 18px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .detail-button {
            background: #5286C8;
        }

        .detail-button:hover {
            background: #3E70B0;
        }

        .retry-button {
            background: #E58B25;
        }

        .retry-button:hover {
            background: #C87517;
        }

        .empty {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: #64748B;
            border: 1px solid #E3E9F0;
        }

        .empty h3 {
            color: #263B59;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                margin: 15px auto;
            }

            .transaction-info {
                grid-template-columns: 1fr;
            }

            .transaction-card {
                padding: 18px;
            }

            .button-group {
                flex-direction: column;
            }

            .button-group a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- TOMBOL KEMBALI DI BAGIAN ATAS -->
    <a href="/alpha_boost/" class="back-button">
        ← Kembali ke Beranda
    </a>

    <div class="header">
        <h1>Riwayat Transaksi</h1>
        <p>Daftar seluruh transaksi pembelian Diamond Mobile Legends kamu.</p>
    </div>

    <?php if (!empty($transactions)): ?>

        <?php foreach ($transactions as $transaction): ?>

            <?php
                // Normalisasi status transaksi dan pembayaran
                $transactionStatus = trim(
                    (string) ($transaction['status'] ?? '')
                );

                $paymentStatus = trim(
                    (string) ($transaction['payment_status'] ?? 'Belum Dibayar')
                );

                $normalizedTransactionStatus = strtolower($transactionStatus);
                $normalizedPaymentStatus = strtolower($paymentStatus);

                // Warna status transaksi
                $statusClass = 'menunggu';

                if ($normalizedTransactionStatus === 'menunggu verifikasi') {
                    $statusClass = 'verifikasi';
                } elseif (
                    in_array(
                        $normalizedTransactionStatus,
                        ['berhasil', 'selesai'],
                        true
                    )
                ) {
                    $statusClass = 'berhasil';
                } elseif (
                    in_array(
                        $normalizedTransactionStatus,
                        ['gagal', 'dibatalkan'],
                        true
                    )
                ) {
                    $statusClass = 'gagal';
                } elseif ($normalizedTransactionStatus === 'diproses') {
                    $statusClass = 'verifikasi';
                }

                // Warna status pembayaran
                $paymentClass = 'menunggu';

                if ($normalizedPaymentStatus === 'diverifikasi') {
                    $paymentClass = 'berhasil';
                } elseif ($normalizedPaymentStatus === 'ditolak') {
                    $paymentClass = 'gagal';
                } elseif ($normalizedPaymentStatus === 'menunggu verifikasi') {
                    $paymentClass = 'verifikasi';
                }

                // Kondisi upload ulang pembayaran
                $canUploadAgain = (
                    $normalizedPaymentStatus === 'ditolak' &&
                    $normalizedTransactionStatus === 'menunggu pembayaran'
                );
            ?>

            <div class="transaction-card">

                <div class="transaction-top">

                    <div>
                        <div class="info-label">Nomor Invoice</div>
                        <div class="invoice">
                            <?= e($transaction['invoice_code']) ?>
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status Transaksi</div>
                        <span class="status <?= e($statusClass) ?>">
                            <?= e($transactionStatus) ?>
                        </span>
                    </div>

                </div>

                <div class="transaction-info">

                    <div>
                        <div class="info-label">Produk</div>
                        <div class="info-value">
                            <?= e($transaction['product_name'] ?? '-') ?>
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Jumlah Diamond</div>
                        <div class="info-value">
                            <?= number_format(
                                (int) ($transaction['diamond_amount'] ?? 0),
                                0,
                                ',',
                                '.'
                            ) ?> Diamonds
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Transaksi</div>
                        <div class="info-value">
                            <?= e(date(
                                'd-m-Y H:i',
                                strtotime($transaction['created_at'])
                            )) ?>
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Total Pembayaran</div>
                        <div class="info-value total">
                            Rp <?= number_format(
                                (float) $transaction['total_amount'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </div>
                    </div>

                </div>

                <div class="payment-section">

                    <div class="info-label">Status Pembayaran</div>

                    <span class="status <?= e($paymentClass) ?>">
                        <?= e($paymentStatus) ?>
                    </span>

                </div>

                <?php if ($normalizedPaymentStatus === 'ditolak'): ?>

                    <div class="rejection-box">
                        <strong>Alasan Penolakan Pembayaran</strong>

                        <p>
                            <?= e(
                                !empty($transaction['rejection_reason'])
                                ? $transaction['rejection_reason']
                                : 'Tidak ada keterangan dari admin.'
                            ) ?>
                        </p>
                    </div>

                <?php endif; ?>

                <div class="button-group">

                    <a
                        href="/alpha_boost/transaction-detail?id=<?= (int) $transaction['id'] ?>"
                        class="detail-button"
                    >
                        Lihat Detail
                    </a>

                    <?php if ($canUploadAgain): ?>

                        <a
                            href="/alpha_boost/payment?id=<?= (int) $transaction['id'] ?>"
                            class="retry-button"
                        >
                            Upload Ulang Pembayaran
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            <h3>Belum Ada Transaksi</h3>
            <p>Kamu belum memiliki riwayat pembelian Diamond.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>

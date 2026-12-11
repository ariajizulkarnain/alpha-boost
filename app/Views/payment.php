
<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$transactionStatus = $transaction['status'] ?? '';
$paymentStatus = $transaction['payment_status'] ?? '';

$canPay = $transactionStatus === 'Menunggu Pembayaran';

// Lokasi gambar QR pembayaran
function getQrImageUrl($image)
{
    if (empty($image)) {
        return null;
    }

    $image = basename($image);

    return '/alpha_boost/public/uploads/payment_methods/' . rawurlencode($image);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($title) ?></title>

    <link rel="stylesheet" href="/alpha_boost/public/css/style.css">

    <style>
        .payment-section {
            max-width: 850px;
            margin: 50px auto;
            padding: 20px;
        }

        .payment-card {
            background: #fff;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        }

        .payment-card h2 {
            color: #263b80;
            margin-bottom: 18px;
        }

        .payment-info {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .payment-info strong {
            text-align: right;
        }

        .payment-total {
            color: #5636c9;
            font-size: 22px;
            font-weight: bold;
        }

        .notice {
            padding: 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            line-height: 1.6;
        }

        .notice.rejected {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .notice.waiting {
            background: #dbeafe;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .notice strong {
            display: block;
            margin-bottom: 6px;
        }

        .method-item {
            display: block;
            padding: 18px;
            margin-bottom: 14px;
            border: 1px solid #ddd;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .method-item:hover {
            border-color: #5636c9;
            background: #faf9ff;
        }

        .method-item:has(input:checked) {
            border: 2px solid #5636c9;
            background: #f7f5ff;
        }

        .method-item input {
            margin-right: 10px;
        }

        .method-name {
            color: #263b80;
            font-size: 17px;
        }

        .method-detail {
            margin: 10px 0 0 25px;
            line-height: 1.7;
            color: #475569;
        }

        .qr-container {
            margin: 15px 0 0 25px;
        }

        .qr-image {
            display: block;
            width: 180px;
            height: 180px;
            max-width: 100%;
            object-fit: contain;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fff;
        }

        .upload-input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .payment-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #5636c9;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .payment-submit:hover {
            background: #4025a5;
        }

        .payment-submit:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .back-button {
            display: inline-block;
            padding: 12px 18px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            .payment-section {
                margin: 20px auto;
                padding: 12px;
            }

            .payment-card {
                padding: 18px;
            }

            .payment-info {
                flex-direction: column;
                gap: 5px;
            }

            .payment-info strong {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<section class="payment-section">

    <?php if ($paymentStatus === 'Ditolak' && $canPay): ?>

        <div class="notice rejected">
            <strong>Bukti Pembayaran Ditolak</strong>

            Pembayaran kamu ditolak oleh admin.

            <br>

            Alasan penolakan:
            <?= !empty($transaction['rejection_reason'])
                ? e($transaction['rejection_reason'])
                : 'Tidak ada alasan yang diberikan admin.' ?>

            <br><br>

            Silakan periksa kembali pembayaran kamu dan unggah bukti yang benar.
        </div>

    <?php elseif ($transactionStatus === 'Menunggu Verifikasi'): ?>

        <div class="notice waiting">
            <strong>Pembayaran Sedang Diverifikasi</strong>
            Bukti pembayaran kamu sudah dikirim dan sedang diperiksa oleh admin.
        </div>

    <?php elseif (!$canPay): ?>

        <div class="notice waiting">
            <strong>Status Transaksi: <?= e($transactionStatus) ?></strong>
            Transaksi ini belum dapat menerima pembayaran baru.
        </div>

    <?php endif; ?>


    <!-- Detail Pesanan -->
    <div class="payment-card">

        <h2>Detail Pesanan</h2>

        <div class="payment-info">
            <span>Kode Invoice</span>
            <strong><?= e($transaction['invoice_code']) ?></strong>
        </div>

        <div class="payment-info">
            <span>Produk</span>
            <strong><?= e($transaction['product_name']) ?></strong>
        </div>

        <div class="payment-info">
            <span>Jumlah Diamond</span>
            <strong>
                <?= number_format((int) $transaction['diamond_amount'], 0, ',', '.') ?>
                Diamonds
            </strong>
        </div>

        <div class="payment-info">
            <span>User ID</span>
            <strong><?= e($transaction['game_user_id']) ?></strong>
        </div>

        <div class="payment-info">
            <span>Zone ID</span>
            <strong><?= e($transaction['game_zone_id']) ?></strong>
        </div>

        <div class="payment-info">
            <span>Total Pembayaran</span>
            <strong class="payment-total">
                Rp <?= number_format((float) $transaction['total_amount'], 0, ',', '.') ?>
            </strong>
        </div>

    </div>


    <?php if ($canPay): ?>

        <!-- Form Pembayaran -->
        <div class="payment-card">

            <h2>
                <?= $paymentStatus === 'Ditolak'
                    ? 'Unggah Ulang Bukti Pembayaran'
                    : 'Pilih Metode Pembayaran' ?>
            </h2>

            <form action="/alpha_boost/payment"
                  method="POST"
                  enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="transaction_id"
                    value="<?= e($transaction['id']) ?>"
                >

                <?php if (!empty($methods)): ?>

                    <?php foreach ($methods as $method): ?>

                        <label class="method-item">

                            <input
                                type="radio"
                                name="payment_method_id"
                                value="<?= e($method['id']) ?>"
                                required
                            >

                            <strong class="method-name">
                                <?= e($method['method_name']) ?>
                            </strong>

                            <div class="method-detail">

                                <p>
                                    Jenis:
                                    <?= e($method['method_type']) ?>
                                </p>

                                <?php if (!empty($method['account_name'])): ?>
                                    <p>
                                        Atas Nama:
                                        <?= e($method['account_name']) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($method['account_number'])): ?>
                                    <p>
                                        Nomor Rekening:
                                        <?= e($method['account_number']) ?>
                                    </p>
                                <?php endif; ?>

                            </div>

                            <?php if (!empty($method['qr_image'])): ?>

                                <div class="qr-container">

                                    <p><strong>Scan QR untuk membayar:</strong></p>

                                    <img
                                        src="<?= e(getQrImageUrl($method['qr_image'])) ?>"
                                        alt="QR Pembayaran <?= e($method['method_name']) ?>"
                                        class="qr-image"
                                        onerror="this.style.display='none';"
                                    >

                                </div>

                            <?php endif; ?>

                        </label>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Belum ada metode pembayaran tersedia.</p>

                <?php endif; ?>


                <h2>Upload Bukti Pembayaran</h2>

                <p>
                    Unggah bukti transfer dalam format JPG, PNG, atau WEBP.
                    Maksimal ukuran 2 MB.
                </p>

                <input
                    type="file"
                    name="proof_image"
                    class="upload-input"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <br><br>

                <?php if (!empty($methods)): ?>

                    <button type="submit" class="payment-submit">
                        <?= $paymentStatus === 'Ditolak'
                            ? 'Kirim Ulang Bukti Pembayaran'
                            : 'Konfirmasi Pembayaran' ?>
                    </button>

                <?php endif; ?>

            </form>

        </div>

    <?php endif; ?>


    <a href="/alpha_boost/transactions" class="back-button">
        Kembali ke Riwayat Transaksi
    </a>

</section>

</body>
</html>

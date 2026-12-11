
<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$isPending = $payment['payment_status'] === 'Menunggu';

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
            background: #f4f6fc;
            font-family: Arial, sans-serif;
            color: #26324b;
        }

        .detail-container {
            max-width: 750px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h1 {
            color: #263b80;
            margin-top: 0;
        }

        .detail-row {
            padding: 13px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }

        .detail-row strong {
            text-align: right;
        }

        .proof-image {
            margin-top: 20px;
        }

        .proof-image img {
            display: block;
            max-width: 100%;
            max-height: 450px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .action-form {
            margin-top: 25px;
        }

        .action-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            resize: vertical;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .action-buttons button {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .approve-button {
            background: #16a34a;
        }

        .reject-button {
            background: #dc2626;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 18px;
            background: #5636c9;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .notice {
            margin-top: 20px;
            padding: 14px;
            background: #f1f5f9;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .detail-container {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="detail-container">

    <h1>Detail Pembayaran</h1>

    <div class="detail-row">
        <span>Invoice</span>
        <strong><?= e($payment['invoice_code']) ?></strong>
    </div>

    <div class="detail-row">
        <span>Nama Pelanggan</span>
        <strong><?= e($payment['customer_name']) ?></strong>
    </div>

    <div class="detail-row">
        <span>Email</span>
        <strong><?= e($payment['customer_email']) ?></strong>
    </div>

    <div class="detail-row">
        <span>Metode Pembayaran</span>
        <strong><?= e($payment['method_name']) ?></strong>
    </div>

    <div class="detail-row">
        <span>Total Pembayaran</span>
        <strong>
            Rp <?= number_format($payment['amount'], 0, ',', '.') ?>
        </strong>
    </div>

    <div class="detail-row">
        <span>Status Pembayaran</span>
        <strong><?= e($payment['payment_status']) ?></strong>
    </div>

    <!-- BUKTI PEMBAYARAN -->
    <div class="proof-image">

        <h3>Bukti Transfer Pelanggan</h3>

        <?php if (!empty($payment['proof_image'])): ?>

            <img
                src="/alpha_boost/storage/payment_proofs/<?= rawurlencode(basename($payment['proof_image'])) ?>"
                alt="Bukti pembayaran pelanggan"
            >

        <?php else: ?>

            <p>Bukti pembayaran belum tersedia.</p>

        <?php endif; ?>

    </div>

    <!-- FORM VERIFIKASI -->
    <?php if ($isPending): ?>

        <div class="action-form">

            <h3>Verifikasi Pembayaran</h3>

            <form
                action="/alpha_boost/admin/payment-review"
                method="POST"
            >

                <input
                    type="hidden"
                    name="payment_id"
                    value="<?= e($payment['id']) ?>"
                >

                <label for="rejection_reason">
                    Alasan penolakan (isi jika pembayaran ditolak)
                </label>

                <textarea
                    id="rejection_reason"
                    name="rejection_reason"
                    rows="3"
                    placeholder="Contoh: Bukti transfer tidak sesuai."
                ></textarea>

                <div class="action-buttons">

                    <button
                        type="submit"
                        name="decision"
                        value="approve"
                        class="approve-button"
                        onclick="return confirm('Yakin ingin menerima pembayaran ini?')"
                    >
                        Terima Pembayaran
                    </button>

                    <button
                        type="submit"
                        name="decision"
                        value="reject"
                        class="reject-button"
                        onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                    >
                        Tolak Pembayaran
                    </button>

                </div>

            </form>

        </div>

    <?php else: ?>

        <div class="notice">
            Pembayaran ini sudah diproses dan tidak dapat diverifikasi kembali.
        </div>

    <?php endif; ?>

    <a
        href="/alpha_boost/admin/payments"
        class="back-button"
    >
        Kembali ke Daftar Pembayaran
    </a>

</div>

</body>
</html>

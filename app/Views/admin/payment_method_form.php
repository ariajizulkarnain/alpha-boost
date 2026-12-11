
<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$isEdit = !empty($method);

$methodName = $method['method_name'] ?? '';
$methodType = $method['method_type'] ?? '';
$accountName = $method['account_name'] ?? '';
$accountNumber = $method['account_number'] ?? '';
$qrImage = $method['qr_image'] ?? '';

$isActive = isset($method['is_active'])
    ? filter_var($method['is_active'], FILTER_VALIDATE_BOOLEAN)
    : true;

$action = $isEdit
    ? '/alpha_boost/admin/payment-methods/update'
    : '/alpha_boost/admin/payment-methods/store';

$qrImageUrl = '';

if (!empty($qrImage)) {
    $qrImageUrl = '/alpha_boost/public/uploads/payment_methods/'
        . rawurlencode(basename($qrImage));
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
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1e293b;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .checkbox input {
            width: auto;
        }

        .checkbox label {
            margin: 0;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .help {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
            line-height: 1.5;
        }

        .qr-preview {
            margin-top: 15px;
        }

        .qr-preview img {
            display: block;
            width: 180px;
            height: 180px;
            object-fit: contain;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px;
            background: white;
        }

        .qr-preview p {
            font-size: 13px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2><?= e($title) ?></h2>

    <?php if (!empty($_SESSION['error'])): ?>

        <div class="error">
            <?= e($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <form method="POST"
          action="<?= e($action) ?>"
          enctype="multipart/form-data">

        <?php if ($isEdit): ?>

            <input
                type="hidden"
                name="id"
                value="<?= e($method['id']) ?>"
            >

        <?php endif; ?>


        <div class="form-group">

            <label>Nama Metode Pembayaran</label>

            <input
                type="text"
                name="method_name"
                value="<?= e($methodName) ?>"
                placeholder="Contoh: BCA, Mandiri, QRIS"
                required
            >

        </div>


        <div class="form-group">

            <label>Jenis Pembayaran</label>

            <select name="method_type" required>

                <option value="">-- Pilih Jenis --</option>

                <?php
                $types = ['Bank', 'QRIS'];

                foreach ($types as $type):
                ?>

                    <option
                        value="<?= e($type) ?>"
                        <?= $methodType === $type ? 'selected' : '' ?>
                    >
                        <?= e($type) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div class="form-group">

            <label>Nama Pemilik Akun</label>

            <input
                type="text"
                name="account_name"
                value="<?= e($accountName) ?>"
                placeholder="Nama pemilik rekening atau akun"
                required
            >

        </div>


        <div class="form-group">

            <label>Nomor Rekening / Akun</label>

            <input
                type="text"
                name="account_number"
                value="<?= e($accountNumber) ?>"
                placeholder="Masukkan nomor rekening atau akun"
                required
            >

        </div>


        <div class="form-group">

            <label>Upload Gambar QR (Opsional)</label>

            <input
                type="file"
                name="qr_file"
                id="qr_file"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <div class="help">
                Pilih gambar QR dari komputer.
                Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                Kosongkan jika metode tidak menggunakan QR.
            </div>

            <div class="qr-preview" id="qrPreview">

                <?php if (!empty($qrImageUrl)): ?>

                    <p>Gambar QR saat ini:</p>

                    <img
                        src="<?= e($qrImageUrl) ?>"
                        alt="Gambar QR saat ini"
                        onerror="this.style.display='none';"
                    >

                <?php endif; ?>

            </div>

        </div>


        <div class="form-group checkbox">

            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                <?= $isActive ? 'checked' : '' ?>
            >

            <label for="is_active">
                Aktifkan metode pembayaran
            </label>

        </div>


        <div class="buttons">

            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Metode' ?>
            </button>

            <a
                href="/alpha_boost/admin/payment-methods"
                class="btn btn-secondary"
            >
                Kembali
            </a>

        </div>

    </form>

</div>


<script>
const qrInput = document.getElementById('qr_file');
const qrPreview = document.getElementById('qrPreview');

qrInput.addEventListener('change', function () {

    const file = this.files[0];

    if (!file) {
        return;
    }

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!allowedTypes.includes(file.type)) {
        alert('File harus berupa JPG, PNG, atau WEBP.');
        this.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar maksimal 2 MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {

        qrPreview.innerHTML = `
            <p>Pratinjau gambar QR baru:</p>
            <img src="${event.target.result}" alt="Pratinjau QR">
        `;

    };

    reader.readAsDataURL(file);

});
</script>

</body>
</html>

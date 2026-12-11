
<?php
$isEdit = !empty($product);
$action = $isEdit
    ? '/alpha_boost/admin/products/update'
    : '/alpha_boost/admin/products/store';

$imagePath = $product['image'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button, .back {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #2563eb;
            color: white;
        }

        .back {
            background: #6b7280;
            color: white;
            margin-left: 7px;
        }

        .preview {
            margin-top: 12px;
        }

        .preview img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 5px;
        }

        .help {
            color: #6b7280;
            font-size: 13px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>
        <?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?>
    </h2>

    <form action="<?= $action ?>" method="POST"
          enctype="multipart/form-data">

        <?php if ($isEdit): ?>
            <input type="hidden" name="id"
                   value="<?= htmlspecialchars((string) $product['id']) ?>">
        <?php endif; ?>

        <div class="form-group">
            <label>Kategori Produk</label>

            <select name="category_id" required>
                <option value="">Pilih Kategori</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= $category['id'] ?>"
                        <?= $isEdit && $product['category_id'] == $category['id']
                            ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>

            <input type="text" name="name"
                   value="<?= htmlspecialchars($product['name'] ?? '') ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Jumlah Diamond</label>

            <input type="number" name="diamond_amount"
                   min="1"
                   value="<?= htmlspecialchars((string) ($product['diamond_amount'] ?? '')) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Harga Produk</label>

            <input type="number" name="price"
                   min="0" step="0.01"
                   value="<?= htmlspecialchars((string) ($product['price'] ?? '')) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>

            <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Produk</label>

            <input type="file"
                   name="image_file"
                   id="image_file"
                   accept=".jpg,.jpeg,.png,.webp">

            <p class="help">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

            <?php if ($isEdit && !empty($imagePath)): ?>
                <div class="preview">
                    <p>Gambar saat ini:</p>
                    <img
                        id="imagePreview"
                        src="/alpha_boost/public/<?= htmlspecialchars($imagePath) ?>"
                        alt="Gambar produk"
                    >
                </div>
            <?php else: ?>
                <div class="preview">
                    <img id="imagePreview"
                         src=""
                         alt="Preview gambar"
                         style="display:none;">
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Status Produk</label>

            <select name="is_active" required>
                <option value="1"
                    <?= !$isEdit || !empty($product['is_active'])
                        ? 'selected' : '' ?>>
                    Aktif
                </option>

                <option value="0"
                    <?= $isEdit && empty($product['is_active'])
                        ? 'selected' : '' ?>>
                    Nonaktif
                </option>
            </select>
        </div>

        <button type="submit">
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?>
        </button>

        <a href="/alpha_boost/admin/products" class="back">
            Kembali
        </a>

    </form>

</div>

<script>
const imageInput = document.getElementById('image_file');
const imagePreview = document.getElementById('imagePreview');

imageInput.addEventListener('change', function () {
    const file = this.files[0];

    if (file) {
        imagePreview.src = URL.createObjectURL(file);
        imagePreview.style.display = 'block';
    }
});
</script>

</body>
</html>

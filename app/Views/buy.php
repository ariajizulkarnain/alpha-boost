
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pembelian - Alpha Boost</title>
    <link rel="stylesheet" href="/alpha_boost/public/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #F3F6FA;
            color: #263B59;
        }

        .register-section {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
            background: #EAF0F7;
        }

        .register-container {
            width: 100%;
            max-width: 480px;
            padding: 38px;
            background: #FFFFFF;
            border: 1px solid #E3E9F0;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(38, 59, 89, 0.06);
        }

        .logo {
            display: block;
            text-align: center;
            color: #263B59;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
            margin-bottom: 28px;
        }

        .logo span {
            color: #5286C8;
        }

        .register-container h2 {
            text-align: center;
            font-size: 25px;
            color: #263B59;
            margin: 0 0 10px;
        }

        .description {
            text-align: center;
            color: #78869A;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        /* INFORMASI PRODUK */
        .product-info {
            padding: 22px;
            margin-bottom: 28px;
            background: #F5F8FC;
            border: 1px solid #E1E9F3;
            border-radius: 12px;
        }

        .product-label {
            color: #8290A3;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 10px;
        }

        .product-name {
            color: #263B59;
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .diamond-amount {
            display: inline-block;
            color: #5286C8;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .price-container {
            padding-top: 15px;
            border-top: 1px solid #E0E7F0;
        }

        .price-label {
            display: block;
            color: #8290A3;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .product-price {
            color: #5286C8;
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        /* FORM */
        form {
            display: flex;
            flex-direction: column;
        }

        .form-heading {
            color: #263B59;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        label {
            color: #405572;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #DCE4EE;
            border-radius: 8px;
            background: #F8FAFC;
            color: #263B59;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input::placeholder {
            color: #A0ACBC;
        }

        input:focus {
            border-color: #5286C8;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(82, 134, 200, .10);
        }

        .input-help {
            color: #8794A6;
            font-size: 12px;
            margin-top: -13px;
            margin-bottom: 20px;
        }

        .btn-primary {
            width: 100%;
            padding: 15px;
            margin-top: 5px;
            border: none;
            border-radius: 9px;
            background: #5286C8;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #3E70B0;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            margin-bottom: 0;
            font-size: 13px;
        }

        .login-link a {
            color: #78869A;
            text-decoration: none;
            transition: .2s;
        }

        .login-link a:hover {
            color: #5286C8;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 28px 22px;
            }

            .product-info {
                padding: 18px;
            }

            .product-price {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<section class="register-section">
    <div class="register-container">

        <a href="/alpha_boost/" class="logo">
            ALPHA<span>BOOST</span>
        </a>

        <h2>Form Pembelian</h2>

        <p class="description">
            Masukkan data akun Mobile Legends kamu
            untuk melanjutkan pembelian.
        </p>

        <!-- INFORMASI PRODUK -->
        <div class="product-info">

            <div class="product-label">
                Detail Produk
            </div>

            <h3 class="product-name">
                <?= htmlspecialchars($product['name']) ?>
            </h3>

            <div class="diamond-amount">
                💎 <?= htmlspecialchars($product['diamond_amount']) ?> Diamonds
            </div>

            <div class="price-container">
                <span class="price-label">Total Harga</span>

                <h3 class="product-price">
                    Rp <?= number_format((float) $product['price'], 0, ',', '.') ?>
                </h3>
            </div>

        </div>

        <!-- FORM PEMBELIAN -->
        <form action="/alpha_boost/buy" method="POST">

            <input type="hidden" name="product_id"
                   value="<?= htmlspecialchars($product['id']) ?>">

            <div class="form-heading">
                Data Akun Mobile Legends
            </div>

            <label for="game_user_id">
                User ID
            </label>

            <input
                type="text"
                id="game_user_id"
                name="game_user_id"
                placeholder="Contoh: 123456789"
                required
            >

            <p class="input-help">
                Masukkan User ID akun Mobile Legends kamu.
            </p>

            <label for="game_zone_id">
                Zone ID
            </label>

            <input
                type="text"
                id="game_zone_id"
                name="game_zone_id"
                placeholder="Contoh: 1234"
                required
            >

            <p class="input-help">
                Pastikan User ID dan Zone ID sudah benar.
            </p>

            <button type="submit" class="btn-primary">
                Lanjutkan Pembelian →
            </button>

        </form>

        <p class="login-link">
            <a href="/alpha_boost/">← Kembali ke Beranda</a>
        </p>

    </div>
</section>

</body>
</html>

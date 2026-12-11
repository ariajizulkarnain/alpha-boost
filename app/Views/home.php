
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
    <title><?= e($title) ?> | Alpha Boost</title>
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

        a {
            text-decoration: none;
        }

        /* NAVBAR */
        .navbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E5EAF1;
            padding: 18px 6%;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            color: #263B59;
            font-size: 24px;
            font-weight: 800;
        }

        .logo span {
            color: #5286C8;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        nav a {
            color: #52647C;
            font-size: 14px;
            white-space: nowrap;
        }

        nav a:hover {
            color: #5286C8;
        }

        nav .history-link {
            color: #5286C8;
            font-weight: 700;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-name {
            color: #52647C;
            font-size: 13px;
        }

        .btn-login,
        .btn-register {
            padding: 10px 19px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-login {
            color: #5286C8;
            border: 1px solid #5286C8;
        }

        .btn-register {
            background: #5286C8;
            color: #FFFFFF;
        }

        /* HERO */
        .hero {
            padding: 75px 6%;
            background: #EAF0F7;
        }

        .hero-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 50px;
        }

        .tagline {
            color: #5286C8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .hero h1 {
            color: #263B59;
            font-size: clamp(36px, 5vw, 58px);
            line-height: 1.2;
            margin: 20px 0;
        }

        .hero h1 span {
            color: #5286C8;
        }

        .hero-content > p {
            color: #66758A;
            font-size: 15px;
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 28px;
        }

        .btn-primary {
            display: inline-block;
            padding: 13px 24px;
            background: #5286C8;
            color: white;
            border-radius: 7px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-primary:hover,
        .btn-register:hover,
        .product-button:hover {
            background: #3E70B0;
        }

        .hero-info {
            display: flex;
            gap: 22px;
            margin-top: 25px;
            color: #66758A;
            font-size: 13px;
            flex-wrap: wrap;
        }

        /* HERO ILLUSTRATION */
        .hero-art {
            min-height: 320px;
            border-radius: 18px;
            background: #DCE7F3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .neon-circle {
            width: 210px;
            height: 210px;
            border: 2px solid #B4C9E2;
            border-radius: 50%;
            position: absolute;
        }

        .diamond {
            font-size: 100px;
            z-index: 1;
        }

        .art-text {
            color: #263B59;
            font-size: 22px;
            font-weight: 800;
            margin-top: 15px;
            z-index: 1;
        }

        .art-subtitle {
            color: #6684A8;
            font-size: 11px;
            letter-spacing: 3px;
            margin-top: 7px;
            z-index: 1;
        }

        /* SECTION */
        .games-section,
        .features {
            padding: 75px 6%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading > span {
            color: #5286C8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            color: #263B59;
            font-size: 32px;
            margin: 12px 0;
        }

        .section-heading h2 span {
            color: #5286C8;
        }

        .section-heading p {
            color: #78869A;
            font-size: 14px;
        }

        /* PRODUCT */
        .game-grid {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .game-card {
            background: #FFFFFF;
            border: 1px solid #E3E9F0;
            border-radius: 13px;
            padding: 22px;
            text-align: center;
            transition: .2s;
        }

        .game-card:hover {
            transform: translateY(-4px);
            border-color: #B8CBE2;
        }

        .game-icon {
            width: 100%;
            height: 140px;
            border-radius: 10px;
            background: #EDF2F8;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 18px;
            font-size: 50px;
        }

        .game-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .game-label {
            color: #6688B2;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .game-card h3 {
            color: #263B59;
            font-size: 21px;
            margin: 10px 0;
        }

        .game-card > p {
            color: #78869A;
            font-size: 13px;
        }

        .product-price {
            color: #5286C8;
            font-size: 20px;
            font-weight: 700;
            margin: 18px 0;
        }

        .product-button {
            display: block;
            padding: 12px;
            background: #5286C8;
            color: #FFFFFF;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        /* FEATURES */
        .features {
            background: #EAF0F7;
        }

        .feature-grid {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: #FFFFFF;
            border: 1px solid #E3E9F0;
            border-radius: 13px;
            padding: 28px 22px;
            text-align: center;
        }

        .feature-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .feature-card h3 {
            color: #263B59;
            font-size: 17px;
        }

        .feature-card p {
            color: #78869A;
            font-size: 13px;
            line-height: 1.7;
        }

        /* CTA */
        .cta {
            text-align: center;
            padding: 65px 6%;
            background: #DCE7F3;
        }

        .cta h2 {
            color: #263B59;
            font-size: 28px;
        }

        .cta p {
            color: #66758A;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* FOOTER */
        footer {
            padding: 30px 6%;
            background: #FFFFFF;
            text-align: center;
            border-top: 1px solid #E5EAF1;
        }

        footer p {
            color: #78869A;
            font-size: 12px;
            margin-bottom: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .nav-container {
                flex-wrap: wrap;
            }

            nav {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .hero-container {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            body {
                overflow-x: hidden;
            }

            .navbar {
                padding: 15px 5%;
            }

            nav {
                gap: 14px;
            }

            nav a {
                font-size: 12px;
            }

            .nav-buttons {
                gap: 7px;
            }

            .btn-login,
            .btn-register {
                padding: 9px 12px;
            }

            .user-name {
                font-size: 11px;
            }

            .hero {
                padding: 55px 6%;
            }

            .hero-art {
                min-height: 270px;
            }

            .section-heading h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="nav-container">

        <a href="/alpha_boost/" class="logo">
            ALPHA<span>BOOST</span>
        </a>

        <nav>
            <a href="/alpha_boost/">Beranda</a>
            <a href="/alpha_boost/#games">Mobile Legends</a>
            <a href="/alpha_boost/#keunggulan">Keunggulan</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/alpha_boost/transactions" class="history-link">
                    Riwayat Transaksi
                </a>
            <?php endif; ?>
        </nav>

        <div class="nav-buttons">

            <?php if (isset($_SESSION['user_id'])): ?>

                <span class="user-name">
                    Halo, <?= e($_SESSION['user_name'] ?? 'User') ?>!
                </span>

                <a href="/alpha_boost/logout" class="btn-register">
                    Logout
                </a>

            <?php else: ?>

                <a href="/alpha_boost/login" class="btn-login">
                    Login
                </a>

                <a href="/alpha_boost/register" class="btn-register">
                    Daftar
                </a>

            <?php endif; ?>

        </div>
    </div>
</header>

<main>

    <section class="hero">
        <div class="hero-container">

            <div class="hero-content">

                <span class="tagline">WELCOME TO ALPHA BOOST</span>

                <h1>
                    BOOST YOUR GAME,<br>
                    <span>OWN THE BATTLE.</span>
                </h1>

                <p>
                    Top up Diamond Mobile Legends dengan mudah,
                    cepat, aman, dan harga bersahabat.
                </p>

                <a href="#games" class="btn-primary">
                    Mulai Top Up →
                </a>

                <div class="hero-info">
                    <span>⚡ Proses Praktis</span>
                    <span>🔒 Transaksi Aman</span>
                </div>

            </div>

            <div class="hero-art">
                <div class="neon-circle"></div>
                <div class="diamond">💎</div>
                <div class="art-text">MOBILE LEGENDS</div>
                <div class="art-subtitle">FAST • EASY • SECURE</div>
            </div>

        </div>
    </section>

    <section class="games-section" id="games">

        <div class="section-heading">
            <span>OUR PRODUCT</span>
            <h2>Top Up <span>Mobile Legends</span></h2>
            <p>Pilih paket Diamond sesuai kebutuhanmu.</p>
        </div>

        <div class="game-grid">

            <?php if (!empty($products)): ?>

                <?php foreach ($products as $product): ?>

                    <div class="game-card">

                        <div class="game-icon">

                            <?php if (!empty($product['image'])): ?>

                                <?php
                                    $imagePath = $product['image'];

                                    if (
                                        strpos($imagePath, 'uploads/') === 0 ||
                                        strpos($imagePath, 'images/') === 0
                                    ) {
                                        $imageUrl = '/alpha_boost/public/' . $imagePath;
                                    } else {
                                        $imageUrl = '/alpha_boost/public/images/' . $imagePath;
                                    }
                                ?>

                                <img
                                    src="<?= e($imageUrl) ?>"
                                    alt="<?= e($product['name']) ?>"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                >

                                <span style="display:none;">💎</span>

                            <?php else: ?>

                                💎

                            <?php endif; ?>

                        </div>

                        <span class="game-label">MOBILE LEGENDS</span>

                        <h3>
                            <?= e($product['diamond_amount']) ?>
                            Diamonds
                        </h3>

                        <p><?= e($product['name']) ?></p>

                        <div class="product-price">
                            Rp <?= number_format(
                                (float) $product['price'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </div>

                        <a
                            href="/alpha_boost/buy?id=<?= (int) $product['id'] ?>"
                            class="product-button"
                        >
                            Beli Sekarang
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada produk Diamond yang tersedia.</p>

            <?php endif; ?>

        </div>
    </section>

    <section class="features" id="keunggulan">

        <div class="section-heading">
            <span>WHY ALPHA BOOST?</span>
            <h2>Kenapa Memilih <span>Kami?</span></h2>
            <p>Kenyamanan transaksi menjadi prioritas kami.</p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Proses Praktis</h3>
                <p>Pemesanan dibuat sederhana dan mudah digunakan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Transaksi Aman</h3>
                <p>Informasi transaksi dikelola dengan baik.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💎</div>
                <h3>Pilihan Diamond</h3>
                <p>Tersedia berbagai pilihan paket Diamond.</p>
            </div>

        </div>
    </section>

    <section class="cta">
        <h2>SIAP UNTUK BOOST GAME-MU?</h2>

        <p>
            Jadilah bagian dari Alpha Boost dan tingkatkan pengalaman bermainmu.
        </p>

        <?php if (!isset($_SESSION['user_id'])): ?>

            <a href="/alpha_boost/register" class="btn-primary">
                Daftar Sekarang →
            </a>

        <?php else: ?>

            <a href="/alpha_boost/transactions" class="btn-primary">
                Lihat Riwayat Transaksi →
            </a>

        <?php endif; ?>

    </section>

</main>

<footer>

    <a href="/alpha_boost/" class="logo">
        ALPHA<span>BOOST</span>
    </a>

    <p>© 2026 Alpha Boost. All Rights Reserved.</p>

</footer>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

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

        .login-section {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: #EAF0F7;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            padding: 40px;
            background: #FFFFFF;
            border: 1px solid #E3E9F0;
            border-radius: 15px;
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
            margin-bottom: 32px;
        }

        .logo span {
            color: #5286C8;
        }

        h2 {
            text-align: center;
            color: #263B59;
            font-size: 25px;
            margin: 0 0 10px;
        }

        .login-description {
            text-align: center;
            color: #78869A;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            color: #405572;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            margin-bottom: 20px;
            border: 1px solid #DCE4EE;
            border-radius: 8px;
            background: #F8FAFC;
            color: #263B59;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #5286C8;
            background: #FFFFFF;
        }

        button {
            width: 100%;
            border: none;
            padding: 14px;
            margin-top: 5px;
            border-radius: 8px;
            background: #5286C8;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #3E70B0;
        }

        .login-link {
            text-align: center;
            color: #78869A;
            font-size: 13px;
            margin-top: 25px;
            margin-bottom: 0;
        }

        .login-link a {
            color: #5286C8;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            color: #78869A;
            font-size: 13px;
            text-decoration: none;
            margin-top: 22px;
        }

        .back-home:hover {
            color: #5286C8;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

<section class="login-section">
    <div class="login-container">

        <a href="/alpha_boost/" class="logo">
            ALPHA<span>BOOST</span>
        </a>

        <h2>Selamat Datang!</h2>

        <p class="login-description">
            Masuk ke akunmu untuk melanjutkan
            menggunakan Alpha Boost.
        </p>

        <form action="/alpha_boost/login" method="POST">

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">Login</button>

        </form>

        <p class="login-link">
            Belum punya akun?
            <a href="/alpha_boost/register">Daftar di sini</a>
        </p>

        <a href="/alpha_boost/" class="back-home">
            ← Kembali ke Beranda
        </a>

    </div>
</section>

</body>
</html>

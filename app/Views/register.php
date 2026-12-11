
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Alpha Boost</title>
    <link rel="stylesheet" href="/alpha_boost/public/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #F3F6FA;
            color: #263B59;
        }

        .register-section {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 470px;
            background: #FFFFFF;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(38, 59, 89, 0.09);
        }

        .logo {
            display: block;
            text-align: center;
            text-decoration: none;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #263B59;
            margin-bottom: 28px;
        }

        .logo span {
            color: #5485BD;
        }

        h2 {
            text-align: center;
            font-size: 25px;
            margin: 0 0 10px;
            color: #263B59;
        }

        .register-container > p {
            text-align: center;
            color: #7B8798;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #344761;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #DCE3EC;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            margin-bottom: 19px;
            transition: 0.2s;
            background: #FFFFFF;
        }

        input:focus {
            border-color: #5485BD;
            box-shadow: 0 0 0 3px rgba(84, 133, 189, 0.12);
        }

        input::placeholder {
            color: #A5AFBC;
        }

        .btn-primary {
            width: 100%;
            padding: 14px;
            margin-top: 5px;
            border: none;
            border-radius: 9px;
            background: #5485BD;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #3F70A8;
            transform: translateY(-1px);
        }

        .register-container .login-link {
            margin: 24px 0 0;
            font-size: 14px;
            color: #7B8798;
        }

        .login-link a {
            color: #5485BD;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 28px 22px;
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

        <h2>Buat Akun Baru</h2>
        <p>Daftar sekarang untuk mulai top up Diamond Mobile Legends.</p>

        <form action="/alpha_boost/register" method="POST">

            <label>Nama Lengkap</label>
            <input type="text" name="name"
                   placeholder="Masukkan nama lengkap" required>

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email" required>

            <label>Nomor HP</label>
            <input type="text" name="phone"
                   placeholder="Masukkan nomor HP" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password" required>

            <button type="submit" class="btn-primary">
                Daftar Sekarang
            </button>

        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="/alpha_boost/login">Login di sini</a>
        </p>

    </div>
</section>

</body>
</html>

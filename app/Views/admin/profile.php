
<?php
$admin = $admin ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Profil Admin') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #F1F4F9;
            color: #263B59;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #263B59;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            padding: 5px 12px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        .brand h2 {
            margin: 0;
            color: white;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #B8C7DC;
            font-size: 12px;
        }

        .menu-title {
            margin: 25px 12px 12px;
            color: #AABBD2;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-list a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 9px;
            color: #DCE5F1;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu-list a:hover {
            background: rgba(255,255,255,0.09);
        }

        .menu-list a.active {
            background: #5485BD;
            color: white;
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-info {
            padding: 14px;
            background: rgba(255,255,255,0.08);
            border-radius: 9px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .admin-info strong {
            font-size: 14px;
        }

        .admin-info span {
            color: #B8C7DC;
            font-size: 12px;
        }

        .logout {
            display: block;
            margin-top: 12px;
            padding: 12px;
            text-align: center;
            color: #F2CACA;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 9px;
            font-size: 13px;
        }

        .logout:hover {
            background: rgba(255,255,255,0.08);
        }

        .main-content {
            margin-left: 255px;
            padding: 32px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            margin: 0 0 9px;
            font-size: 28px;
            color: #263B59;
        }

        .subtitle {
            color: #7A8799;
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 27px;
            margin-bottom: 24px;
            border-radius: 15px;
            border: 1px solid #E9EEF5;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
        }

        .card-header {
            margin-bottom: 23px;
            padding-bottom: 17px;
            border-bottom: 1px solid #EDF1F6;
        }

        .card h2 {
            margin: 0 0 7px;
            color: #263B59;
            font-size: 19px;
        }

        .card-header p {
            margin: 0;
            color: #8A96A7;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #52647D;
            font-size: 13px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #DCE3ED;
            border-radius: 9px;
            background: #FAFBFD;
            color: #263B59;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #5485BD;
            background: white;
        }

        input::placeholder {
            color: #AAB4C2;
        }

        button {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #5485BD;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        button:hover {
            background: #426F9F;
        }

        .password-button {
            background: #263B59;
        }

        .password-button:hover {
            background: #1C2E48;
        }

        .helper-text {
            margin-top: 8px;
            color: #8A96A7;
            font-size: 12px;
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                padding: 5px 0 20px;
                text-align: center;
            }

            .brand h2 {
                font-size: 11px;
                letter-spacing: 0;
            }

            .brand p,
            .menu-title,
            .menu-text,
            .admin-info,
            .logout {
                display: none;
            }

            .menu-list a {
                justify-content: center;
                padding: 13px 8px;
            }

            .menu-icon {
                font-size: 19px;
            }

            .main-content {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 19px;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/sidebar.php'; ?>

<main class="main-content">
    <div class="container">

        <div class="header">
            <h1>Profil Admin</h1>
            <p class="subtitle">
                Kelola informasi pribadi dan keamanan akun Admin Alpha Boost.
            </p>
        </div>

        <!-- INFORMASI PROFIL -->
        <div class="card">

            <div class="card-header">
                <h2>Informasi Profil</h2>
                <p>Perbarui nama dan alamat email akun admin.</p>
            </div>

            <form action="/alpha_boost/admin/profile/update" method="POST">

                <div class="form-group">
                    <label for="name">Nama Admin</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($admin['name'] ?? '') ?>"
                        placeholder="Masukkan nama admin"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Admin</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($admin['email'] ?? '') ?>"
                        placeholder="Masukkan email admin"
                        required
                    >
                </div>

                <button type="submit">
                    Simpan Perubahan
                </button>

            </form>

        </div>

        <!-- KEAMANAN AKUN -->
        <div class="card">

            <div class="card-header">
                <h2>Keamanan Akun</h2>
                <p>Ganti password untuk menjaga keamanan akun admin.</p>
            </div>

            <form action="/alpha_boost/admin/profile/password" method="POST">

                <div class="form-group">
                    <label for="old_password">Password Lama</label>
                    <input
                        type="password"
                        id="old_password"
                        name="old_password"
                        placeholder="Masukkan password lama"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="new_password">Password Baru</label>
                    <input
                        type="password"
                        id="new_password"
                        name="new_password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                    <p class="helper-text">
                        Gunakan minimal 8 karakter untuk password baru.
                    </p>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Ulangi password baru"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="password-button">
                    Ganti Password
                </button>

            </form>

        </div>

    </div>
</main>

</body>
</html>

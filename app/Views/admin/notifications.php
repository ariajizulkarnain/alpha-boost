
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

    <title><?= e($title ?? 'Notifikasi Admin') ?></title>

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
            max-width: 1000px;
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
            margin: 0;
            color: #7A8799;
            font-size: 14px;
        }

        .notification {
            background: white;
            padding: 23px;
            margin-bottom: 16px;
            border-radius: 14px;
            border: 1px solid #E9EEF5;
            border-left: 5px solid #AAB6C7;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
            transition: 0.2s;
        }

        .notification.unread {
            border-left-color: #5485BD;
            background: #F8FAFE;
        }

        .notification h3 {
            margin: 0 0 12px;
            color: #263B59;
            font-size: 17px;
        }

        .message {
            line-height: 1.7;
            color: #64748B;
            font-size: 14px;
        }

        .date {
            color: #96A1B1;
            font-size: 12px;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .read-button {
            padding: 10px 16px;
            background: #5485BD;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .read-button:hover {
            background: #426F9F;
        }

        .read-label {
            display: inline-block;
            padding: 7px 12px;
            background: #E6F2EB;
            color: #438768;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .unread-label {
            display: inline-block;
            padding: 6px 11px;
            background: #EEE9F8;
            color: #7964A6;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 14px;
            border: 1px solid #E9EEF5;
            color: #8A96A7;
            box-shadow: 0 4px 15px rgba(38,59,89,0.04);
        }

        .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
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

            .notification {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/sidebar.php'; ?>

<main class="main-content">
    <div class="container">

        <div class="header">
            <h1>Notifikasi Admin</h1>
            <p class="subtitle">
                Informasi dan pemberitahuan aktivitas sistem Alpha Boost.
            </p>
        </div>

        <?php if (!empty($notifications)): ?>

            <?php foreach ($notifications as $notification): ?>

                <div class="notification <?= !$notification['is_read'] ? 'unread' : '' ?>">

                    <?php if (!$notification['is_read']): ?>
                        <span class="unread-label">Belum Dibaca</span>
                    <?php endif; ?>

                    <h3><?= e($notification['title']) ?></h3>

                    <div class="message">
                        <?= nl2br(e($notification['message'])) ?>
                    </div>

                    <div class="date">
                        <?= e($notification['created_at']) ?>
                    </div>

                    <?php if (!$notification['is_read']): ?>

                        <form action="/alpha_boost/admin/notification-read" method="POST">

                            <input
                                type="hidden"
                                name="notification_id"
                                value="<?= (int) $notification['id'] ?>"
                            >

                            <button type="submit" class="read-button">
                                Tandai Sudah Dibaca
                            </button>

                        </form>

                    <?php else: ?>

                        <span class="read-label">Sudah Dibaca</span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty">
                <div class="empty-icon">♧</div>
                <strong>Belum Ada Notifikasi</strong>
                <p>Saat ini belum ada pemberitahuan untuk admin.</p>
            </div>

        <?php endif; ?>

    </div>
</main>

</body>
</html>

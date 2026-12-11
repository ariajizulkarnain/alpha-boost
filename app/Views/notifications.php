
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

    <title><?= e($title) ?></title>

    <style>
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f6fc;
            color: #26324b;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h2 {
            color: #3546a5;
            margin-bottom: 25px;
        }

        .notification {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,.05);
            border-left: 5px solid #3546a5;
        }

        .notification.unread {
            border-left-color: #16a34a;
            background: #f0fdf4;
        }

        .notification h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .message {
            line-height: 1.6;
            color: #555;
        }

        .date {
            color: #888;
            font-size: 12px;
            margin-top: 12px;
        }

        .read-button {
            padding: 9px 14px;
            background: #3546a5;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .empty {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Notifikasi Saya</h2>

    <?php if (!empty($notifications)): ?>

        <?php foreach ($notifications as $notification): ?>

            <div class="notification <?= !$notification['is_read'] ? 'unread' : '' ?>">

                <h3><?= e($notification['title']) ?></h3>

                <div class="message">
                    <?= nl2br(e($notification['message'])) ?>
                </div>

                <div class="date">
                    <?= e($notification['created_at']) ?>
                </div>

                <?php if (!$notification['is_read']): ?>

                    <form action="/alpha_boost/notification-read" method="POST">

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

                    <p><strong>Sudah dibaca</strong></p>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            Belum ada notifikasi.
        </div>

    <?php endif; ?>

    <a href="/alpha_boost/" class="back">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>

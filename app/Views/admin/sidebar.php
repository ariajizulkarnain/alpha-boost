
<?php
require_once __DIR__ . '/../../Models/Notification.php';

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$notificationModel = new Notification();

$unreadNotificationCount = 0;

if (isset($_SESSION['admin_id'])) {
    $unreadNotificationCount =
        $notificationModel->countUnreadAdminNotifications($_SESSION['admin_id']);
}
?>

<aside class="sidebar">
    <div class="brand">
        <h2>ALPHA BOOST</h2>
        <p>Admin Management Panel</p>
    </div>

    <div class="menu-title">Menu Utama</div>

    <nav class="menu-list">
        <?php
        $menus = [
            ['/alpha_boost/admin/dashboard', '⌂', 'Dashboard'],
            ['/alpha_boost/admin/products', '▣', 'Produk'],
            ['/alpha_boost/admin/transactions', '▤', 'Transaksi'],
            ['/alpha_boost/admin/payment-methods', '▧', 'Metode Pembayaran'],
            ['/alpha_boost/admin/payments', '✓', 'Verifikasi Pembayaran'],
            ['/alpha_boost/admin/transaction-logs', '◷', 'Log Transaksi'],
            ['/alpha_boost/admin/reports', '▥', 'Laporan'],
            ['/alpha_boost/admin/notifications', '♧', 'Notifikasi'],
            ['/alpha_boost/admin/profile', '♙', 'Profil Admin']
        ];

        foreach ($menus as $menu):
            $active = ($currentPath === $menu[0]) ? 'active' : '';
        ?>

            <a href="<?= $menu[0] ?>" class="<?= $active ?>">
                <span class="menu-icon"><?= $menu[1] ?></span>
                <span class="menu-text"><?= $menu[2] ?></span>

                <?php if ($menu[2] === 'Notifikasi' && $unreadNotificationCount > 0): ?>
                    <span class="notification-badge">
                        <?= $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount ?>
                    </span>
                <?php endif; ?>
            </a>

        <?php endforeach; ?>
    </nav>

    <div class="sidebar-bottom">
        <div class="admin-info">
            <strong>
                <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
            </strong>
            <span>Administrator</span>
        </div>

        <a href="/alpha_boost/admin/logout" class="logout">
            Keluar dari Admin
        </a>
    </div>
</aside>

<style>
.menu-list a {
    display: flex;
    align-items: center;
    gap: 12px;
}

.notification-badge {
    margin-left: auto;
    min-width: 21px;
    height: 21px;
    padding: 0 6px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    background: #E5484D;
    color: white;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}
</style>

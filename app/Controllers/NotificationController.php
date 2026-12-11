
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Notification.php';

if (!class_exists('NotificationController', false)) {

    class NotificationController extends BaseController
    {
        // Menampilkan notifikasi pelanggan
        public function index()
        {
            if (!isset($_SESSION['user_id'])) {
                $this->redirect('/alpha_boost/login');
            }

            $notificationModel = new Notification();

            $notifications = $notificationModel->getUserNotifications(
                $_SESSION['user_id']
            );

            $this->view('notifications', [
                'title' => 'Notifikasi - Alpha Boost',
                'notifications' => $notifications
            ]);
        }

        // Menandai notifikasi pelanggan sebagai sudah dibaca
        public function markAsRead()
        {
            if (!isset($_SESSION['user_id'])) {
                $this->redirect('/alpha_boost/login');
            }

            $notificationId = $_POST['notification_id'] ?? '';

            if (
                !ctype_digit((string) $notificationId) ||
                (int) $notificationId <= 0
            ) {
                die('ID notifikasi tidak valid.');
            }

            $notificationModel = new Notification();

            $notificationModel->markUserAsRead(
                $notificationId,
                $_SESSION['user_id']
            );

            $this->redirect('/alpha_boost/notifications');
        }

        // Menampilkan notifikasi admin
        public function adminIndex()
        {
            if (!isset($_SESSION['admin_id'])) {
                $this->redirect('/alpha_boost/admin/login');
            }

            $notificationModel = new Notification();

            $notifications = $notificationModel->getAdminNotifications(
                $_SESSION['admin_id']
            );

            $this->view('admin/notifications', [
                'title' => 'Notifikasi Admin - Alpha Boost',
                'notifications' => $notifications
            ]);
        }

        // Menandai notifikasi admin sebagai sudah dibaca
        public function adminMarkAsRead()
        {
            if (!isset($_SESSION['admin_id'])) {
                $this->redirect('/alpha_boost/admin/login');
            }

            $notificationId = $_POST['notification_id'] ?? '';

            if (
                !ctype_digit((string) $notificationId) ||
                (int) $notificationId <= 0
            ) {
                die('ID notifikasi tidak valid.');
            }

            $notificationModel = new Notification();

            $notificationModel->markAdminAsRead(
                $notificationId,
                $_SESSION['admin_id']
            );

            $this->redirect('/alpha_boost/admin/notifications');
        }
    }
}

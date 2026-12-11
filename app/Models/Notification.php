
<?php
require_once __DIR__ . '/../../core/Database.php';

class Notification
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Membuat notifikasi untuk pelanggan
    public function createForUser($userId, $title, $message)
    {
        $query = "INSERT INTO notifications
                  (user_id, admin_id, title, message, is_read)
                  VALUES
                  (:user_id, NULL, :title, :message, FALSE)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':message' => $message
        ]);
    }

    // Membuat notifikasi untuk admin
    public function createForAdmin($adminId, $title, $message)
    {
        $query = "INSERT INTO notifications
                  (user_id, admin_id, title, message, is_read)
                  VALUES
                  (NULL, :admin_id, :title, :message, FALSE)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':admin_id' => $adminId,
            ':title' => $title,
            ':message' => $message
        ]);
    }

    // Mengambil notifikasi pelanggan
    public function getUserNotifications($userId)
    {
        $query = "SELECT *
                  FROM notifications
                  WHERE user_id = :user_id
                  ORDER BY created_at DESC, id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil notifikasi admin
    public function getAdminNotifications($adminId)
    {
        $query = "SELECT *
                  FROM notifications
                  WHERE admin_id = :admin_id
                  ORDER BY created_at DESC, id DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':admin_id' => $adminId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menghitung notifikasi admin yang belum dibaca
    public function countUnreadAdminNotifications($adminId)
    {
        $query = "SELECT COUNT(*)
                  FROM notifications
                  WHERE admin_id = :admin_id
                  AND is_read = FALSE";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':admin_id' => $adminId
        ]);

        return (int) $stmt->fetchColumn();
    }

    // Menghitung notifikasi pelanggan yang belum dibaca
    public function countUnreadUserNotifications($userId)
    {
        $query = "SELECT COUNT(*)
                  FROM notifications
                  WHERE user_id = :user_id
                  AND is_read = FALSE";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        return (int) $stmt->fetchColumn();
    }

    // Menandai notifikasi pelanggan sebagai dibaca
    public function markUserAsRead($notificationId, $userId)
    {
        $query = "UPDATE notifications
                  SET is_read = TRUE
                  WHERE id = :id
                  AND user_id = :user_id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':id' => $notificationId,
            ':user_id' => $userId
        ]);
    }

    // Menandai notifikasi admin sebagai dibaca
    public function markAdminAsRead($notificationId, $adminId)
    {
        $query = "UPDATE notifications
                  SET is_read = TRUE
                  WHERE id = :id
                  AND admin_id = :admin_id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':id' => $notificationId,
            ':admin_id' => $adminId
        ]);
    }
}

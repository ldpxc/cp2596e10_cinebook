<?php

require_once __DIR__ . '/../core/Model.php';

class Notification extends Model {
    public function getByUser(int $userId, int $limit = 20): array {
        return $this->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function getUnreadCount(int $userId): int {
        $res = $this->fetchOne("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = ? AND is_read = 0", [$userId]);
        return (int)($res['unread_count'] ?? 0);
    }

    public function markAsRead(int $id, int $userId): bool {
        $this->query("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?", [$id, $userId]);
        return true;
    }

    public function markAllAsRead(int $userId): bool {
        $this->query("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
        return true;
    }

    public function delete(int $id, int $userId): bool {
        $this->query("DELETE FROM notifications WHERE id = ? AND user_id = ?", [$id, $userId]);
        return true;
    }

    public function deleteAll(int $userId): bool {
        $this->query("DELETE FROM notifications WHERE user_id = ?", [$userId]);
        return true;
    }

    public function create(int $userId, string $title, string $message, string $type = 'booking_success'): int {
        $this->query(
            "INSERT INTO notifications (user_id, title, message, type, is_read) VALUES (?, ?, ?, ?, 0)",
            [$userId, $title, $message, $type]
        );
        return (int)$this->lastInsertId();
    }

    public function notifyAllUsers(string $title, string $message, string $type = 'promotion'): int {
        $stmt = $this->query(
            "INSERT INTO notifications (user_id, title, message, type, is_read, created_at)
             SELECT id, ?, ?, ?, 0, NOW() FROM users",
            [$title, $message, $type]
        );
        return $stmt ? $stmt->rowCount() : 0;
    }
}

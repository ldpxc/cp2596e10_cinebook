<?php

require_once __DIR__ . '/../core/Model.php';

class User extends Model {
    public function findByEmail(string $email): ?array {
        return $this->fetchOne("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?", [$email]);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT u.*, r.name as role_name, c.name as city_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            LEFT JOIN cities c ON u.preferred_city_id = c.id
            WHERE u.id = ?", [$id]);
    }

    public function register(string $fullName, string $email, string $phone, string $password, ?int $cityId = null): int {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        if ($cityId !== null && $cityId <= 0) {
            $cityId = null;
        }

        $this->query(
            "INSERT INTO users (role_id, full_name, email, phone, password_hash, preferred_city_id, reward_points, membership_tier)
             VALUES (2, ?, ?, ?, ?, ?, 50, 'standard')",
            [$fullName, $email, $phone, $hash, $cityId]
        );
        $userId = (int)$this->lastInsertId();

        try {

            $this->query(
                "INSERT INTO point_transactions (user_id, points_change, type, description)
                 VALUES (?, 50, 'bonus', 'Tặng 50 điểm thưởng chào mừng thành viên mới')",
                [$userId]
            );
        } catch (Exception $e) {}

        try {

            $this->query(
                "INSERT INTO notifications (user_id, title, message, type)
                 VALUES (?, 'Chào mừng đến với CineBook!', 'Chúc mừng bạn đã đăng ký thành công tài khoản và được tặng 50 điểm thưởng thành viên!', 'promotion')",
                [$userId]
            );
        } catch (Exception $e) {}

        return $userId;
    }

    public function updateProfile(int $id, string $fullName, string $phone, int $age, string $language, ?int $cityId): bool {
        $this->query(
            "UPDATE users SET full_name = ?, phone = ?, age = ?, preferred_language = ?, preferred_city_id = ? WHERE id = ?",
            [$fullName, $phone, $age, $language, $cityId, $id]
        );
        return true;
    }

    public function changePassword(int $id, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $this->query("UPDATE users SET password_hash = ? WHERE id = ?", [$hash, $id]);
        return true;
    }

    public function savePasswordResetToken(int $userId, string $token, string $expiresAt): void {

        $this->query("DELETE FROM password_resets WHERE user_id = ?", [$userId]);
        $this->query(
            "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)",
            [$userId, $token, $expiresAt]
        );
    }

    public function verifyPasswordResetToken(int $userId, string $token): bool {
        $row = $this->fetchOne(
            "SELECT id FROM password_resets
             WHERE user_id = ? AND token = ? AND expires_at > NOW()",
            [$userId, $token]
        );
        return !empty($row);
    }

    public function clearPasswordResetToken(int $userId): void {
        $this->query("DELETE FROM password_resets WHERE user_id = ?", [$userId]);
    }

    public function updateRewardPoints(int $userId, int $pointsChange, string $type, string $desc, ?int $bookingId = null): void {
        $user = $this->findById($userId);
        if (!$user) return;

        $newPoints = max(0, (int)$user['reward_points'] + $pointsChange);

        $tier = 'standard';
        if ($newPoints >= 500) {
            $tier = 'diamond';
        } elseif ($newPoints >= 200) {
            $tier = 'vip';
        }

        $this->query("UPDATE users SET reward_points = ?, membership_tier = ? WHERE id = ?", [$newPoints, $tier, $userId]);

        if (isset($_SESSION['user']) && (int)$_SESSION['user']['id'] === $userId) {
            $_SESSION['user']['reward_points'] = $newPoints;
            $_SESSION['user']['membership_tier'] = $tier;
        }

        $this->query(
            "INSERT INTO point_transactions (user_id, booking_id, points_change, type, description)
             VALUES (?, ?, ?, ?, ?)",
            [$userId, $bookingId, $pointsChange, $type, $desc]
        );
    }

    public function getPointTransactions(int $userId): array {
        return $this->fetchAll("SELECT * FROM point_transactions WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    public function getAllUsers(): array {
        return $this->fetchAll("SELECT u.*, r.name as role_name, c.name as city_name FROM users u JOIN roles r ON u.role_id = r.id LEFT JOIN cities c ON u.preferred_city_id = c.id ORDER BY u.id DESC");
    }

    public function getAdmins(): array {
        return $this->fetchAll(
            "SELECT u.*, c.name as city_name,
                    (
                        (SELECT COUNT(*) FROM bookings WHERE user_id = u.id) +
                        (SELECT COUNT(*) FROM reviews WHERE user_id = u.id) +
                        (SELECT COUNT(*) FROM point_transactions WHERE user_id = u.id)
                    ) as task_count
             FROM users u
             LEFT JOIN cities c ON u.preferred_city_id = c.id
             WHERE u.role_id = 1
             ORDER BY u.created_at DESC"
        );
    }

    public function countAdminTasks(int $adminId): int {
        $bookings = (int)($this->fetchOne("SELECT COUNT(*) as cnt FROM bookings WHERE user_id = ?", [$adminId])['cnt'] ?? 0);
        $reviews = (int)($this->fetchOne("SELECT COUNT(*) as cnt FROM reviews WHERE user_id = ?", [$adminId])['cnt'] ?? 0);
        $points = (int)($this->fetchOne("SELECT COUNT(*) as cnt FROM point_transactions WHERE user_id = ?", [$adminId])['cnt'] ?? 0);
        return $bookings + $reviews + $points;
    }

    public function createAdmin(string $fullName, string $email, string $phone, string $password): array {

        $existing = $this->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            return ['success' => false, 'message' => "Email '{$email}' đã được sử dụng bởi tài khoản khác!"];
        }
        try {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $this->query(
                "INSERT INTO users (role_id, full_name, email, phone, password_hash, reward_points, membership_tier, status)
                 VALUES (1, ?, ?, ?, ?, 0, 'standard', 'active')",
                [$fullName, $email, $phone, $hash]
            );
            return ['success' => true, 'message' => "Đã tạo tài khoản admin '{$fullName}' thành công!"];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi tạo admin: ' . $e->getMessage()];
        }
    }

    public function deleteAdmin(int $adminId, int $currentUserId): array {
        if ($adminId === $currentUserId) {
            return ['success' => false, 'message' => 'Bạn không thể thao tác trên tài khoản admin đang đăng nhập!'];
        }
        $user = $this->fetchOne("SELECT role_id, full_name, status FROM users WHERE id = ?", [$adminId]);
        if (!$user || (int)$user['role_id'] !== 1) {
            return ['success' => false, 'message' => 'Tài khoản không tồn tại hoặc không phải Admin!'];
        }

        $taskCount = $this->countAdminTasks($adminId);
        if ($taskCount > 0) {

            $this->query("UPDATE users SET status = 'disabled' WHERE id = ? AND role_id = 1", [$adminId]);
            return [
                'success' => false,
                'action' => 'disabled',
                'message' => "Admin '{$user['full_name']}' đã có {$taskCount} tác vụ/hoạt động trong hệ thống nên không thể xóa vĩnh viễn. Hệ thống đã chuyển tài khoản sang trạng thái Vô hiệu hóa (Disable)!"
            ];
        }

        $this->query("DELETE FROM users WHERE id = ? AND role_id = 1", [$adminId]);
        return [
            'success' => true,
            'action' => 'deleted',
            'message' => "Admin '{$user['full_name']}' không có tác vụ nào, đã xóa tài khoản thành công."
        ];
    }

    public function toggleAdminStatus(int $adminId, int $currentUserId): array {
        if ($adminId === $currentUserId) {
            return ['success' => false, 'message' => 'Bạn không thể tự vô hiệu hóa tài khoản của chính mình!'];
        }
        $user = $this->fetchOne("SELECT role_id, full_name, status FROM users WHERE id = ?", [$adminId]);
        if (!$user || (int)$user['role_id'] !== 1) {
            return ['success' => false, 'message' => 'Tài khoản không tồn tại hoặc không phải Admin!'];
        }
        $currentStatus = $user['status'] ?? 'active';
        $newStatus = ($currentStatus === 'active') ? 'disabled' : 'active';
        $this->query("UPDATE users SET status = ? WHERE id = ? AND role_id = 1", [$newStatus, $adminId]);
        $statusText = ($newStatus === 'disabled') ? 'vô hiệu hóa' : 'kích hoạt lại';
        return [
            'success' => true,
            'message' => "Đã {$statusText} tài khoản admin '{$user['full_name']}' thành công."
        ];
    }

    public function getCustomersWithStats(?string $keyword = null, ?string $tier = null): array {
        $sql = "SELECT u.id, u.full_name, u.email, u.phone, u.membership_tier, u.reward_points, u.created_at,
                       c.name as city_name,
                       COUNT(DISTINCT CASE WHEN b.status = 'confirmed' THEN b.id END) as total_bookings,
                       COALESCE(SUM(CASE WHEN b.status = 'confirmed' THEN b.total_amount ELSE 0 END), 0) as total_spent,
                       COALESCE(SUM(CASE WHEN b.status = 'confirmed' THEN t.cnt ELSE 0 END), 0) as total_tickets
                FROM users u
                LEFT JOIN cities c ON u.preferred_city_id = c.id
                LEFT JOIN bookings b ON u.id = b.user_id
                LEFT JOIN (SELECT booking_id, COUNT(*) as cnt FROM tickets
                           WHERE status != 'cancelled' GROUP BY booking_id) t ON b.id = t.booking_id
                WHERE u.role_id = 2";
        $params = [];

        if (!empty($keyword)) {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        if (!empty($tier)) {
            $sql .= " AND u.membership_tier = ?";
            $params[] = $tier;
        }

        $sql .= " GROUP BY u.id ORDER BY total_spent DESC, u.created_at DESC";
        return $this->fetchAll($sql, $params);
    }

    public function getCustomerMonthlyStats(int $userId): array {
        $sql = "SELECT DATE_FORMAT(b.created_at, '%Y-%m') as `month_year`,
                       COUNT(b.id) as booking_count,
                       COALESCE(SUM(t.cnt), 0) as ticket_count,
                       SUM(b.total_amount) as monthly_spent
                FROM bookings b
                LEFT JOIN (SELECT booking_id, COUNT(*) as cnt FROM tickets
                           WHERE status != 'cancelled' GROUP BY booking_id) t ON b.id = t.booking_id
                WHERE b.user_id = ? AND b.status = 'confirmed'
                GROUP BY `month_year`
                ORDER BY `month_year` DESC";
        return $this->fetchAll($sql, [$userId]);
    }

    public function getCustomerBookings(int $userId): array {
        $sql = "SELECT b.*, m.id as movie_id, m.title as movie_title, m.poster_url,
                       st.show_date, st.start_time,
                       t.name as theater_name, r.name as room_name,
                       (SELECT COUNT(*) FROM tickets tk WHERE tk.booking_id = b.id) as ticket_count,
                       (SELECT GROUP_CONCAT(s.seat_code ORDER BY s.seat_row, s.seat_number SEPARATOR ', ')
                        FROM tickets tk JOIN seats s ON tk.seat_id = s.id WHERE tk.booking_id = b.id) as seats,
                       (SELECT GROUP_CONCAT(CONCAT(f.name, ' x', bf.quantity) SEPARATOR ', ')
                        FROM booking_food bf JOIN food_beverages f ON bf.food_id = f.id WHERE bf.booking_id = b.id) as foods
                FROM bookings b
                JOIN showtimes st ON b.showtime_id = st.id
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                WHERE b.user_id = ?
                ORDER BY b.created_at DESC";
        return $this->fetchAll($sql, [$userId]);
    }
}

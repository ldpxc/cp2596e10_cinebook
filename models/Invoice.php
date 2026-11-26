<?php

require_once __DIR__ . '/../core/Model.php';

class Invoice extends Model {

    public function getAll(array $filters = []): array {
        [$where, $params] = $this->buildWhere($filters);
        $sql = "SELECT b.id, b.booking_code, b.status, b.total_amount, b.ticket_subtotal, b.food_subtotal,
                       b.discount_amount, b.points_discount, b.created_at,
                       u.full_name AS user_name, u.email AS user_email,
                       m.id AS movie_id, m.title AS movie_title,
                       t.name AS theater_name, r.name AS room_name,
                       st.show_date, st.start_time,
                       p.payment_method, p.status AS payment_status,
                       (SELECT COUNT(*) FROM tickets tk WHERE tk.booking_id = b.id) AS ticket_count
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN showtimes st ON b.showtime_id = st.id
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                LEFT JOIN payments p ON p.booking_id = b.id
                $where
                ORDER BY b.created_at DESC
                LIMIT 500";
        $rows = $this->fetchAll($sql, $params);
        if (class_exists('Language')) {
            foreach ($rows as &$row) {
                $row['movie_title'] = Language::translateMovieTitle((int)$row['movie_id'], $row['movie_title']);
            }
        }
        return $rows;
    }

    public function getSummary(array $filters = []): array {
        [$where, $params] = $this->buildWhere($filters);
        $sql = "SELECT COUNT(*) AS total_invoices,
                       SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed_count,
                       SUM(CASE WHEN b.status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
                       SUM(CASE WHEN b.status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_count,
                       COALESCE(SUM(CASE WHEN b.status = 'confirmed' THEN b.total_amount ELSE 0 END), 0) AS revenue
                FROM bookings b
                JOIN users u ON b.user_id = u.id
                JOIN showtimes st ON b.showtime_id = st.id
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                $where";
        return $this->fetchOne($sql, $params) ?? [];
    }

    private function buildWhere(array $f): array {
        $where = "WHERE 1=1";
        $params = [];
        if (!empty($f['keyword'])) {
            $where .= " AND (b.booking_code LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)";
            $kw = '%' . trim($f['keyword']) . '%';
            array_push($params, $kw, $kw, $kw);
        }
        if (!empty($f['status'])) {
            $where .= " AND b.status = ?";
            $params[] = $f['status'];
        }
        if (!empty($f['theater_id'])) {
            $where .= " AND t.id = ?";
            $params[] = (int)$f['theater_id'];
        }
        if (!empty($f['movie_id'])) {
            $where .= " AND m.id = ?";
            $params[] = (int)$f['movie_id'];
        }
        if (!empty($f['date_from'])) {
            $where .= " AND DATE(b.created_at) >= ?";
            $params[] = $f['date_from'];
        }
        if (!empty($f['date_to'])) {
            $where .= " AND DATE(b.created_at) <= ?";
            $params[] = $f['date_to'];
        }
        return [$where, $params];
    }

    public function confirm(int $bookingId): array {
        $booking = $this->fetchOne("SELECT id, status FROM bookings WHERE id = ?", [$bookingId]);
        if (!$booking) {
            return ['success' => false, 'message' => __('inv_msg_not_found')];
        }
        if ($booking['status'] === 'confirmed') {
            return ['success' => false, 'message' => __('inv_msg_already_confirmed')];
        }
        if ($booking['status'] !== 'pending') {
            return ['success' => false, 'message' => __('inv_msg_cannot_confirm')];
        }
        $this->db->beginTransaction();
        try {
            $this->query("UPDATE bookings SET status = 'confirmed' WHERE id = ?", [$bookingId]);
            $this->query("UPDATE payments SET status = 'success' WHERE booking_id = ? AND status = 'pending'", [$bookingId]);
            $this->db->commit();
            return ['success' => true, 'message' => __('inv_msg_confirmed')];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function getTheaterOptions(): array {
        return $this->fetchAll("SELECT id, name FROM theaters ORDER BY name ASC");
    }

    public function getMovieOptions(): array {
        $rows = $this->fetchAll("SELECT id, title FROM movies ORDER BY title ASC");
        if (class_exists('Language')) {
            foreach ($rows as &$row) {
                $row['title'] = Language::translateMovieTitle((int)$row['id'], $row['title']);
            }
        }
        return $rows;
    }
}

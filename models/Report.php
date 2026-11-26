<?php

require_once __DIR__ . '/../core/Model.php';

class Report extends Model {
    public function getDashboardSummary(): array {
        $revenue = $this->fetchOne("SELECT SUM(total_amount) as total_revenue, COUNT(*) as total_bookings FROM bookings WHERE status = 'confirmed'");
        $users = $this->fetchOne("SELECT COUNT(*) as total_users FROM users WHERE role_id = 2");
        $movies = $this->fetchOne("SELECT COUNT(*) as total_movies FROM movies WHERE status = 'now_showing'");
        $tickets = $this->fetchOne("SELECT COUNT(*) as total_tickets FROM tickets WHERE status = 'valid'");

        return [
            'total_revenue' => (float)($revenue['total_revenue'] ?? 0),
            'total_bookings' => (int)($revenue['total_bookings'] ?? 0),
            'total_users' => (int)($users['total_users'] ?? 0),
            'total_movies' => (int)($movies['total_movies'] ?? 0),
            'total_tickets' => (int)($tickets['total_tickets'] ?? 0)
        ];
    }

    public function getRevenueByPeriod(string $period = 'daily'): array {
        $dateFormat = match($period) {
            'monthly' => '%Y-%m',
            'weekly' => '%Y-W%v',
            default => '%Y-%m-%d'
        };

        return $this->fetchAll(
            "SELECT DATE_FORMAT(created_at, '$dateFormat') as time_group,
                    SUM(total_amount) as revenue,
                    COUNT(*) as booking_count,
                    SUM(ticket_subtotal) as ticket_revenue,
                    SUM(food_subtotal) as food_revenue
             FROM bookings
             WHERE status = 'confirmed'
             GROUP BY time_group
             ORDER BY time_group DESC
             LIMIT 15"
        );
    }

    public function getRevenueByTheater(): array {
        return $this->fetchAll(
            "SELECT t.id, t.name as theater_name, c.name as city_name,
                    COUNT(DISTINCT b.id) as booking_count,
                    COALESCE((
                        SELECT COUNT(tk.id)
                        FROM tickets tk
                        JOIN bookings b2 ON tk.booking_id = b2.id
                        JOIN showtimes st2 ON b2.showtime_id = st2.id
                        JOIN rooms r2 ON st2.room_id = r2.id
                        WHERE r2.theater_id = t.id AND b2.status = 'confirmed' AND tk.status = 'valid'
                    ), 0) as ticket_count,
                    COALESCE(SUM(b.total_amount), 0) as total_revenue
             FROM theaters t
             JOIN cities c ON t.city_id = c.id
             LEFT JOIN rooms r ON t.id = r.theater_id
             LEFT JOIN showtimes st ON r.id = st.room_id
             LEFT JOIN bookings b ON st.id = b.showtime_id AND b.status = 'confirmed'
             GROUP BY t.id, t.name, c.name
             ORDER BY total_revenue DESC"
        );
    }

    public function getTopMovies(): array {
        return $this->fetchAll(
            "SELECT m.id, m.title, m.poster_url, m.average_rating,
                    COUNT(DISTINCT b.id) as booking_count,
                    COALESCE((
                        SELECT COUNT(tk.id)
                        FROM tickets tk
                        JOIN bookings b2 ON tk.booking_id = b2.id
                        JOIN showtimes st2 ON b2.showtime_id = st2.id
                        WHERE st2.movie_id = m.id AND b2.status = 'confirmed' AND tk.status = 'valid'
                    ), 0) as tickets_sold,
                    COALESCE(SUM(b.total_amount), 0) as total_revenue
             FROM movies m
             LEFT JOIN showtimes st ON m.id = st.movie_id
             LEFT JOIN bookings b ON st.id = b.showtime_id AND b.status = 'confirmed'
             GROUP BY m.id, m.title, m.poster_url, m.average_rating
             ORDER BY tickets_sold DESC, total_revenue DESC
             LIMIT 10"
        );
    }

    public function getRecentBookings(int $limit = 10): array {
        return $this->fetchAll(
            "SELECT b.*, u.full_name as user_name, m.title as movie_title, t.name as theater_name,
                    st.show_date, st.start_time
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN showtimes st ON b.showtime_id = st.id
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             ORDER BY b.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getAllBookingsForExport(): array {
        return $this->fetchAll(
            "SELECT b.booking_code, b.created_at, u.full_name as customer_name, u.phone as customer_phone, u.email as customer_email,
                    m.title as movie_title, t.name as theater_name, r.name as room_name,
                    st.show_date, st.start_time,
                    b.ticket_subtotal, b.food_subtotal, b.discount_amount, b.points_discount, b.total_amount,
                    COALESCE(p.payment_method, 'Chuyển khoản / Quét QR') as payment_method,
                    b.status as booking_status,
                    (SELECT COUNT(*) FROM tickets tk WHERE tk.booking_id = b.id) as ticket_count
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN showtimes st ON b.showtime_id = st.id
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             LEFT JOIN payments p ON b.id = p.booking_id
             ORDER BY b.created_at DESC"
        );
    }
}

<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/User.php';

class Booking extends Model {
    public function createBooking(
        int $userId,
        int $showtimeId,
        array $seatIdsWithPrices,
        array $foodItems,
        ?int $promoId = null,
        float $discountAmount = 0.0,
        int $pointsUsed = 0,
        float $pointsDiscount = 0.0,
        string $paymentMethod = 'dummy_card'
    ): array {
        $this->db->beginTransaction();
        try {

            $seatIds = array_keys($seatIdsWithPrices);
            $inClause = implode(',', array_fill(0, count($seatIds), '?'));
            $checkParams = array_merge([$showtimeId], $seatIds);

            $existing = $this->fetchAll(
                "SELECT seat_id FROM tickets WHERE showtime_id = ? AND seat_id IN ($inClause) AND status = 'valid' FOR UPDATE",
                $checkParams
            );

            if (!empty($existing)) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Một hoặc nhiều ghế bạn vừa chọn đã có người đặt trước! Vui lòng chọn ghế khác.'];
            }

            $ticketSubtotal = array_sum($seatIdsWithPrices);
            $foodSubtotal = 0.0;
            foreach ($foodItems as $item) {
                $foodSubtotal += $item['qty'] * $item['price'];
            }

            $totalAmount = max(0, ($ticketSubtotal + $foodSubtotal) - $discountAmount - $pointsDiscount);

            $userModel = new User();
            $user = $userModel->findById($userId);
            $bonusPercent = 0;
            if ($user['membership_tier'] === 'diamond') {
                $bonusPercent = 10;
            } elseif ($user['membership_tier'] === 'vip') {
                $bonusPercent = 5;
            }

            $basePointsEarned = (int)floor($totalAmount / 10000);
            $pointsEarned = (int)round($basePointsEarned * (1 + $bonusPercent / 100));

            $bookingCode = 'CB' . date('ymd') . strtoupper(substr(md5(uniqid()), 0, 6));

            $this->query(
                "INSERT INTO bookings (booking_code, user_id, showtime_id, promotion_id, ticket_subtotal, food_subtotal,
                                      discount_amount, points_used, points_discount, total_amount, points_earned, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')",
                [
                    $bookingCode, $userId, $showtimeId, $promoId, $ticketSubtotal, $foodSubtotal,
                    $discountAmount, $pointsUsed, $pointsDiscount, $totalAmount, $pointsEarned
                ]
            );
            $bookingId = (int)$this->lastInsertId();

            foreach ($seatIdsWithPrices as $seatId => $price) {
                $ticketCode = 'TCK-' . $bookingId . '-' . $seatId . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
                $this->query(
                    "INSERT INTO tickets (booking_id, showtime_id, seat_id, price, ticket_code, status)
                     VALUES (?, ?, ?, ?, ?, 'valid')",
                    [$bookingId, $showtimeId, $seatId, $price, $ticketCode]
                );
            }

            foreach ($foodItems as $foodId => $item) {
                if ($item['qty'] > 0) {
                    $itemTotal = $item['qty'] * $item['price'];
                    $this->query(
                        "INSERT INTO booking_food (booking_id, food_id, quantity, unit_price, total_price)
                         VALUES (?, ?, ?, ?, ?)",
                        [$bookingId, $foodId, $item['qty'], $item['price'], $itemTotal]
                    );
                }
            }

            $transactionCode = 'TXN-' . date('YmdHis') . '-' . rand(1000, 9999);
            $this->query(
                "INSERT INTO payments (booking_id, payment_method, transaction_code, amount, status)
                 VALUES (?, ?, ?, ?, 'success')",
                [$bookingId, $paymentMethod, $transactionCode, $totalAmount]
            );

            if ($pointsUsed > 0) {
                $userModel->updateRewardPoints(
                    $userId,
                    -$pointsUsed,
                    'redeemed',
                    "Dùng $pointsUsed điểm giảm giá cho đơn $bookingCode",
                    $bookingId
                );
            }

            if ($pointsEarned > 0) {
                $userModel->updateRewardPoints(
                    $userId,
                    $pointsEarned,
                    'earned',
                    "Tích điểm từ đơn đặt vé $bookingCode (+$pointsEarned điểm)",
                    $bookingId
                );
            }

            $sessionId = session_id();
            if ($sessionId) {
                $this->query("DELETE FROM seat_holds WHERE showtime_id = ? AND session_id = ?", [$showtimeId, $sessionId]);
            }

            $this->query(
                "INSERT INTO notifications (user_id, title, message, type)
                 VALUES (?, 'Đặt vé xem phim thành công!', ?, 'booking_success')",
                [
                    $userId,
                    "Bạn đã thanh toán thành công " . Helper::formatMoney($totalAmount) . " cho mã đơn hàng $bookingCode. Xem vé điện tử trong hồ sơ của bạn!"
                ]
            );

            $this->db->commit();
            return ['success' => true, 'booking_id' => $bookingId, 'booking_code' => $bookingCode];

        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Lỗi xử lý đặt vé: ' . $e->getMessage()];
        }
    }

    public function cancelBooking(int $bookingId, int $userId, bool $isAdmin = false): array {
        $booking = $this->getById($bookingId);
        if (!$booking) {
            return ['success' => false, 'message' => 'Không tìm thấy đơn đặt vé này.'];
        }

        if (!$isAdmin && $booking['user_id'] != $userId) {
            return ['success' => false, 'message' => 'Bạn không có quyền hủy đơn vé của người khác.'];
        }

        if ($booking['status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Đơn vé này đã được hủy trước đó rồi.'];
        }

        $showDateTime = strtotime($booking['show_date'] . ' ' . $booking['start_time']);
        $now = time();
        $diffMinutes = ($showDateTime - $now) / 60;

        if (!$isAdmin && $diffMinutes < 60) {
            return [
                'success' => false,
                'message' => 'Theo quy định rạp, vé chỉ có thể hủy trước giờ chiếu tối thiểu 60 phút. Suất chiếu của bạn sắp diễn ra hoặc đã kết thúc.'
            ];
        }

        $this->db->beginTransaction();
        try {

            $this->query("UPDATE bookings SET status = 'cancelled' WHERE id = ?", [$bookingId]);

            $this->query("UPDATE tickets SET status = 'cancelled' WHERE booking_id = ?", [$bookingId]);

            $this->query("UPDATE payments SET status = 'refunded' WHERE booking_id = ?", [$bookingId]);

            $userModel = new User();

            if ($booking['points_used'] > 0) {
                $userModel->updateRewardPoints(
                    $booking['user_id'],
                    (int)$booking['points_used'],
                    'refund',
                    "Hoàn lại {$booking['points_used']} điểm do hủy đơn vé {$booking['booking_code']}",
                    $bookingId
                );
            }

            if ($booking['points_earned'] > 0) {
                $userModel->updateRewardPoints(
                    $booking['user_id'],
                    -(int)$booking['points_earned'],
                    'refund',
                    "Thu hồi {$booking['points_earned']} điểm do hủy đơn vé {$booking['booking_code']}",
                    $bookingId
                );
            }

            $refundMsg = "Đơn vé {$booking['booking_code']} (Phim {$booking['movie_title']}) đã được hủy thành công. Số tiền " . Helper::formatMoney($booking['total_amount']) . " sẽ được hoàn trả tự động theo chính sách thanh toán của rạp.";
            if ($booking['points_used'] > 0) {
                $refundMsg .= " Đã hoàn lại {$booking['points_used']} điểm tích lũy vào tài khoản.";
            }

            $this->query(
                "INSERT INTO notifications (user_id, title, message, type)
                 VALUES (?, 'Xác nhận hủy vé & hoàn tiền thành công', ?, 'reminder_2h')",
                [$booking['user_id'], $refundMsg]
            );

            $this->db->commit();
            return [
                'success' => true,
                'message' => "Hủy vé thành công! Đơn hàng {$booking['booking_code']} đã được hủy và hoàn tiền theo quy định."
            ];

        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Lỗi xử lý hủy vé: ' . $e->getMessage()];
        }
    }

    public function hasUserBookedMovie(int $userId, int $movieId): bool {
        $sql = "SELECT b.id
                FROM bookings b
                JOIN showtimes st ON b.showtime_id = st.id
                WHERE b.user_id = ? AND st.movie_id = ? AND b.status = 'confirmed'
                LIMIT 1";
        $res = $this->fetchOne($sql, [$userId, $movieId]);
        return !empty($res);
    }

    public function hasUserWatchedMovie(int $userId, int $movieId): bool {
        $now = date('Y-m-d H:i:s');
        $sql = "SELECT b.id
                FROM bookings b
                JOIN showtimes st ON b.showtime_id = st.id
                WHERE b.user_id = ?
                  AND st.movie_id = ?
                  AND b.status = 'confirmed'
                  AND (
                      CASE
                          WHEN st.end_time <= st.start_time
                          THEN DATE_ADD(CONCAT(st.show_date, ' ', st.end_time), INTERVAL 1 DAY)
                          ELSE CONCAT(st.show_date, ' ', st.end_time)
                      END
                  ) <= ?
                LIMIT 1";
        $res = $this->fetchOne($sql, [$userId, $movieId, $now]);
        return !empty($res);
    }

    public function getById(int $bookingId): ?array {
        $booking = $this->fetchOne(
            "SELECT b.*, u.full_name as user_name, u.email as user_email, u.phone as user_phone,
                    st.show_date, st.start_time, st.end_time,
                    m.id as movie_id, m.title as movie_title, m.poster_url, m.age_rating, m.duration_minutes,
                    r.name as room_name, r.screen_type,
                    t.name as theater_name, t.address as theater_address, c.name as city_name,
                    p.payment_method, p.transaction_code, p.payment_date
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN showtimes st ON b.showtime_id = st.id
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             JOIN cities c ON t.city_id = c.id
             LEFT JOIN payments p ON b.id = p.booking_id
             WHERE b.id = ?",
            [$bookingId]
        );
        if ($booking && class_exists('Language')) {
            $booking['movie_title'] = Language::translateMovieTitle((int)$booking['movie_id'], $booking['movie_title']);
            $booking['city_name'] = Language::translateCity($booking['city_name']);
        }
        return $booking;
    }

    public function getByBookingCode(string $code): ?array {
        $booking = $this->fetchOne(
            "SELECT b.*, u.full_name as user_name, u.email as user_email, u.phone as user_phone,
                    st.show_date, st.start_time, st.end_time,
                    m.id as movie_id, m.title as movie_title, m.poster_url, m.age_rating, m.duration_minutes,
                    r.name as room_name, r.screen_type,
                    t.name as theater_name, t.address as theater_address, c.name as city_name,
                    p.payment_method, p.transaction_code, p.payment_date
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN showtimes st ON b.showtime_id = st.id
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             JOIN cities c ON t.city_id = c.id
             LEFT JOIN payments p ON b.id = p.booking_id
             WHERE b.booking_code = ?",
            [$code]
        );
        if ($booking && class_exists('Language')) {
            $booking['movie_title'] = Language::translateMovieTitle((int)$booking['movie_id'], $booking['movie_title']);
            $booking['city_name'] = Language::translateCity($booking['city_name']);
        }
        return $booking;
    }

    public function getBookingTickets(int $bookingId): array {
        return $this->fetchAll(
            "SELECT t.*, s.seat_code, s.seat_row, s.seat_number, st.name as seat_type_name
             FROM tickets t
             JOIN seats s ON t.seat_id = s.id
             JOIN seat_types st ON s.seat_type_id = st.id
             WHERE t.booking_id = ?
             ORDER BY s.seat_row ASC, s.seat_number ASC",
            [$bookingId]
        );
    }

    public function getBookingFood(int $bookingId): array {
        return $this->fetchAll(
            "SELECT bf.*, f.name, f.category, f.image_url
             FROM booking_food bf
             JOIN food_beverages f ON bf.food_id = f.id
             WHERE bf.booking_id = ?",
            [$bookingId]
        );
    }

    public function getUserBookings(int $userId): array {
        $bookings = $this->fetchAll(
            "SELECT b.*, m.id as movie_id, m.title as movie_title, m.poster_url, st.show_date, st.start_time, st.end_time,
                    t.name as theater_name, r.name as room_name,
                    (SELECT COUNT(*) FROM tickets tk WHERE tk.booking_id = b.id) as ticket_count
             FROM bookings b
             JOIN showtimes st ON b.showtime_id = st.id
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             WHERE b.user_id = ?
             ORDER BY b.created_at DESC",
            [$userId]
        );
        if (class_exists('Language')) {
            foreach ($bookings as &$b) {
                $b['movie_title'] = Language::translateMovieTitle((int)$b['movie_id'], $b['movie_title']);
            }
        }
        return $bookings;
    }
}

<?php

require_once __DIR__ . '/../core/Model.php';

class Seat extends Model {
    public function cleanExpiredHolds(): void {
        try {
            $this->query("DELETE FROM seat_holds WHERE hold_expires_at < NOW()");
        } catch (Exception $e) {

        }
    }

    public function getSeatsForShowtime(int $showtimeId, int $roomId, ?string $sessionId = null): array {
        $this->cleanExpiredHolds();

        $sessionId = $sessionId ?: (session_id() ?: '');

        $sql = "SELECT s.*, st.name as seat_type_name, sp.price,
                       COALESCE(s.status, 'active') as seat_status,
                       CASE WHEN t.id IS NOT NULL THEN 1 ELSE 0 END as is_booked,
                       CASE WHEN sh.id IS NOT NULL AND sh.session_id != ? THEN 1 ELSE 0 END as is_held,
                       CASE WHEN sh.id IS NOT NULL AND sh.session_id = ? THEN 1 ELSE 0 END as is_my_hold,
                       sh.hold_expires_at
                FROM seats s
                JOIN seat_types st ON s.seat_type_id = st.id
                LEFT JOIN showtime_pricing sp ON sp.showtime_id = ? AND sp.seat_type_id = s.seat_type_id
                LEFT JOIN tickets t ON t.showtime_id = ? AND t.seat_id = s.id AND t.status = 'valid'
                LEFT JOIN seat_holds sh ON sh.showtime_id = ? AND sh.seat_id = s.id AND sh.hold_expires_at > NOW()
                WHERE s.room_id = ?
                ORDER BY s.seat_row ASC, s.seat_number ASC";

        return $this->fetchAll($sql, [$sessionId, $sessionId, $showtimeId, $showtimeId, $showtimeId, $roomId]);
    }

    public function holdSeats(int $showtimeId, array $seatIds, ?int $userId, string $sessionId, int $durationMinutes = 10): array {
        $this->cleanExpiredHolds();

        if (empty($seatIds)) {
            return ['success' => false, 'message' => 'Chưa chọn ghế nào.'];
        }

        $this->db->beginTransaction();
        try {
            $inClause = implode(',', array_fill(0, count($seatIds), '?'));

            $disabledCheck = $this->fetchAll(
                "SELECT seat_code, status FROM seats WHERE id IN ($inClause) AND status IN ('maintenance', 'broken')",
                $seatIds
            );
            if (!empty($disabledCheck)) {
                $disabledCodes = array_map(fn($s) => $s['seat_code'], $disabledCheck);
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Các ghế sau đang được bảo trì hoặc hỏng: ' . implode(', ', $disabledCodes) . '. Vui lòng chọn ghế khác.'];
            }

            $bookedParams = array_merge([$showtimeId], $seatIds);
            $bookedSeats = $this->fetchAll(
                "SELECT s.seat_code FROM tickets t JOIN seats s ON t.seat_id = s.id
                 WHERE t.showtime_id = ? AND t.seat_id IN ($inClause) AND t.status = 'valid' FOR UPDATE",
                $bookedParams
            );

            if (!empty($bookedSeats)) {
                $this->db->rollBack();
                $codes = implode(', ', array_column($bookedSeats, 'seat_code'));
                return ['success' => false, 'message' => "Ghế {$codes} vừa có người khác thanh toán thành công! Vui lòng chọn ghế khác."];
            }

            $holdParams = array_merge([$showtimeId, $sessionId], $seatIds);
            $heldSeats = $this->fetchAll(
                "SELECT s.seat_code FROM seat_holds sh JOIN seats s ON sh.seat_id = s.id
                 WHERE sh.showtime_id = ? AND sh.session_id != ? AND sh.seat_id IN ($inClause) AND sh.hold_expires_at > NOW() FOR UPDATE",
                $holdParams
            );

            if (!empty($heldSeats)) {
                $this->db->rollBack();
                $codes = implode(', ', array_column($heldSeats, 'seat_code'));
                return ['success' => false, 'message' => "Ghế {$codes} hiện đang được người khác giữ chỗ trong lúc thanh toán. Vui lòng chọn ghế khác hoặc chờ 5-10 phút."];
            }

            $this->query("DELETE FROM seat_holds WHERE showtime_id = ? AND session_id = ?", [$showtimeId, $sessionId]);

            $expiresAt = date('Y-m-d H:i:s', time() + ($durationMinutes * 60));
            $stmt = $this->db->prepare(
                "INSERT INTO seat_holds (showtime_id, seat_id, user_id, session_id, hold_expires_at)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), session_id = VALUES(session_id), hold_expires_at = VALUES(hold_expires_at)"
            );

            foreach ($seatIds as $sId) {
                $stmt->execute([$showtimeId, (int)$sId, $userId, $sessionId, $expiresAt]);
            }

            $this->db->commit();
            return [
                'success' => true,
                'expires_at' => $expiresAt,
                'remaining_seconds' => $durationMinutes * 60
            ];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Lỗi giữ chỗ tạm thời: ' . $e->getMessage()];
        }
    }

    public function attachUserToHolds(string $sessionId, int $userId): void {
        try {
            $this->query(
                "UPDATE seat_holds SET user_id = ? WHERE session_id = ? AND hold_expires_at > NOW()",
                [$userId, $sessionId]
            );
        } catch (Exception $e) {

        }
    }

    public function releaseHolds(?int $userId, string $sessionId, ?int $showtimeId = null): void {
        try {
            if ($showtimeId) {
                $this->query("DELETE FROM seat_holds WHERE showtime_id = ? AND session_id = ?", [$showtimeId, $sessionId]);
            } else {
                $this->query("DELETE FROM seat_holds WHERE session_id = ?", [$sessionId]);
            }
        } catch (Exception $e) {

        }
    }

    public function getById(int $seatId): ?array {
        return $this->fetchOne(
            "SELECT s.*, st.name as seat_type_name FROM seats s JOIN seat_types st ON s.seat_type_id = st.id WHERE s.id = ?",
            [$seatId]
        );
    }
}

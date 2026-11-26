<?php

require_once __DIR__ . '/../core/Model.php';

class Theater extends Model {
    public function getCities(): array {
        $cities = $this->fetchAll("SELECT * FROM cities ORDER BY name ASC");
        if (class_exists('Language')) {
            foreach ($cities as &$c) {
                $c['name'] = Language::translateCity($c['name']);
            }
        }
        return $cities;
    }

    public function createCity(string $name): int {
        $name = trim($name);
        $existing = $this->fetchOne("SELECT id FROM cities WHERE name = ?", [$name]);
        if ($existing) {
            return (int)$existing['id'];
        }
        $this->query("INSERT INTO cities (name) VALUES (?)", [$name]);
        return (int)$this->lastInsertId();
    }

    public function getAll(?string $keyword = null, ?int $cityId = null): array {
        $sql = "SELECT t.*, c.name as city_name,
                (SELECT COUNT(*) FROM rooms r WHERE r.theater_id = t.id) as room_count
                FROM theaters t
                JOIN cities c ON t.city_id = c.id
                WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (t.name LIKE ? OR t.address LIKE ? OR t.phone LIKE ?)";
            $kw = '%' . trim($keyword) . '%';
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        if (!empty($cityId)) {
            $sql .= " AND t.city_id = ?";
            $params[] = $cityId;
        }

        $sql .= " ORDER BY c.name ASC, t.name ASC";
        $theaters = $this->fetchAll($sql, $params);

        foreach ($theaters as &$t) {
            $t['rooms'] = $this->getRooms((int)$t['id']);
        }
        return $theaters;
    }

    public function deleteRoom(int $roomId): array {

        try {
            $ticketCount = $this->fetchOne(
                "SELECT COUNT(*) as cnt FROM tickets t
                 JOIN showtimes st ON t.showtime_id = st.id
                 WHERE st.room_id = ?",
                [$roomId]
            );
            if (!empty($ticketCount['cnt']) && (int)$ticketCount['cnt'] > 0) {
                return [
                    'success' => false,
                    'message' => "Không thể xóa phòng chiếu này vì đang có {$ticketCount['cnt']} vé xem phim liên quan!"
                ];
            }

            $this->query("DELETE sh FROM seat_holds sh JOIN seats s ON sh.seat_id = s.id WHERE s.room_id = ?", [$roomId]);

            $this->query("DELETE FROM showtimes WHERE room_id = ?", [$roomId]);

            $this->query("DELETE FROM seats WHERE room_id = ?", [$roomId]);

            $this->query("DELETE FROM rooms WHERE id = ?", [$roomId]);

            return ['success' => true, 'message' => 'Đã xóa phòng chiếu thành công.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi khi xóa phòng chiếu: ' . $e->getMessage()];
        }
    }

    public function getByCity(int $cityId): array {
        return $this->fetchAll("SELECT * FROM theaters WHERE city_id = ? AND is_active = 1 ORDER BY name ASC", [$cityId]);
    }

    public function getById(int $id): ?array {
        return $this->fetchOne("SELECT t.*, c.name as city_name FROM theaters t JOIN cities c ON t.city_id = c.id WHERE t.id = ?", [$id]);
    }

    public function getRooms(int $theaterId): array {
        return $this->fetchAll("SELECT * FROM rooms WHERE theater_id = ? ORDER BY id ASC", [$theaterId]);
    }

    public function getRoomById(int $roomId): ?array {
        return $this->fetchOne("SELECT r.*, t.name as theater_name, t.city_id FROM rooms r JOIN theaters t ON r.theater_id = t.id WHERE r.id = ?", [$roomId]);
    }

    public function createTheater(int $cityId, string $name, string $address, string $phone): int {
        $this->query("INSERT INTO theaters (city_id, name, address, phone) VALUES (?, ?, ?, ?)", [$cityId, $name, $address, $phone]);
        return (int)$this->lastInsertId();
    }

    public function updateTheater(int $id, int $cityId, string $name, string $address, string $phone): bool {
        $this->query("UPDATE theaters SET city_id = ?, name = ?, address = ?, phone = ? WHERE id = ?", [$cityId, $name, $address, $phone, $id]);
        return true;
    }

    public function deleteTheater(int $id): bool {
        $this->query("DELETE FROM theaters WHERE id = ?", [$id]);
        return true;
    }

    public function createRoom(int $theaterId, string $name, string $screenType): int {

        $this->query("INSERT INTO rooms (theater_id, name, screen_type, total_seats) VALUES (?, ?, ?, 0)", [$theaterId, $name, $screenType]);
        return (int)$this->lastInsertId();
    }

    public function getSeatsByRoom(int $roomId): array {
        return $this->fetchAll(
            "SELECT s.*, st.name as type_name, COALESCE(s.status, 'active') as seat_status
             FROM seats s
             JOIN seat_types st ON s.seat_type_id = st.id
             WHERE s.room_id = ?
             ORDER BY s.seat_row ASC, s.seat_number ASC",
            [$roomId]
        );
    }

    public function getSeatTypes(): array {
        return $this->fetchAll("SELECT * FROM seat_types ORDER BY id ASC");
    }

    public function addSeat(int $roomId, int $typeId, string $row, int $num, string $code, string $status = 'active'): int {

        $exists = $this->fetchOne(
            "SELECT id FROM seats WHERE room_id = ? AND seat_code = ?",
            [$roomId, $code]
        );
        if ($exists) {
            throw new Exception("Mã ghế '{$code}' đã tồn tại trong phòng này!");
        }
        $this->query(
            "INSERT INTO seats (room_id, seat_type_id, seat_row, seat_number, seat_code, status, is_active)
             VALUES (?, ?, ?, ?, ?, ?, 1)",
            [$roomId, $typeId, strtoupper($row), $num, strtoupper($code), $status]
        );
        $seatId = (int)$this->lastInsertId();
        $this->updateRoomSeatCount($roomId);
        return $seatId;
    }

    public function bulkAddSeats(int $roomId, int $typeId, string $row, int $startNum, int $count, string $status = 'active'): array {
        $added = 0;
        $skipped = [];
        $row = strtoupper($row);
        for ($i = 0; $i < $count; $i++) {
            $num = $startNum + $i;
            $code = $row . $num;
            $exists = $this->fetchOne("SELECT id FROM seats WHERE room_id = ? AND seat_code = ?", [$roomId, $code]);
            if ($exists) {
                $skipped[] = $code;
                continue;
            }
            $this->query(
                "INSERT INTO seats (room_id, seat_type_id, seat_row, seat_number, seat_code, status, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)",
                [$roomId, $typeId, $row, $num, $code, $status]
            );
            $added++;
        }
        $this->updateRoomSeatCount($roomId);
        return ['added' => $added, 'skipped' => $skipped];
    }

    public function updateSeatStatus(int $seatId, string $status): bool {
        $validStatuses = ['active', 'maintenance', 'broken'];
        if (!in_array($status, $validStatuses)) return false;
        $isActive = ($status === 'active') ? 1 : 0;
        $this->query(
            "UPDATE seats SET status = ?, is_active = ? WHERE id = ?",
            [$status, $isActive, $seatId]
        );
        return true;
    }

    public function updateSeatType(int $seatId, int $typeId): bool {
        $this->query("UPDATE seats SET seat_type_id = ? WHERE id = ?", [$typeId, $seatId]);
        return true;
    }

    public function deleteSeat(int $seatId): array {
        try {

            $ticketCount = $this->fetchOne(
                "SELECT COUNT(*) as cnt FROM tickets WHERE seat_id = ? AND status != 'cancelled'",
                [$seatId]
            );
            if (!empty($ticketCount['cnt']) && (int)$ticketCount['cnt'] > 0) {
                return ['success' => false, 'message' => "Không thể xóa ghế này vì đã có vé đặt chỗ liên quan!"];
            }

            $seat = $this->fetchOne("SELECT room_id FROM seats WHERE id = ?", [$seatId]);
            if (!$seat) return ['success' => false, 'message' => 'Ghế không tồn tại.'];

            $this->query("DELETE FROM seat_holds WHERE seat_id = ?", [$seatId]);

            $this->query("DELETE FROM seats WHERE id = ?", [$seatId]);
            $this->updateRoomSeatCount((int)$seat['room_id']);
            return ['success' => true, 'message' => 'Đã xóa ghế thành công.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    public function deleteAllSeatsInRow(int $roomId, string $row): array {
        try {
            $ticketCount = $this->fetchOne(
                "SELECT COUNT(*) as cnt FROM tickets tk
                 JOIN seats s ON tk.seat_id = s.id
                 WHERE s.room_id = ? AND s.seat_row = ? AND tk.status != 'cancelled'",
                [$roomId, strtoupper($row)]
            );
            if (!empty($ticketCount['cnt']) && (int)$ticketCount['cnt'] > 0) {
                return ['success' => false, 'message' => "Không thể xóa hàng {$row} vì đã có vé đặt chỗ!"];
            }
            $this->query("DELETE sh FROM seat_holds sh JOIN seats s ON sh.seat_id = s.id WHERE s.room_id = ? AND s.seat_row = ?", [$roomId, strtoupper($row)]);
            $this->query("DELETE FROM seats WHERE room_id = ? AND seat_row = ?", [$roomId, strtoupper($row)]);
            $this->updateRoomSeatCount($roomId);
            return ['success' => true, 'message' => "Đã xóa toàn bộ ghế hàng " . strtoupper($row) . "."];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
        }
    }

    private function updateRoomSeatCount(int $roomId): void {
        $this->query(
            "UPDATE rooms SET total_seats = (SELECT COUNT(*) FROM seats WHERE room_id = ? AND status = 'active') WHERE id = ?",
            [$roomId, $roomId]
        );
    }
}

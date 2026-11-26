<?php

require_once __DIR__ . '/../core/Model.php';

class Showtime extends Model {
    public function getByMovieAndDate(int $movieId, ?string $showDate = null, ?int $cityId = null): array {

        $parsed = $showDate ? DateTime::createFromFormat('Y-m-d', $showDate) : false;
        $showDate = $parsed && $parsed->format('Y-m-d') === $showDate ? $showDate : date('Y-m-d');
        $sql = "SELECT st.*, m.title as movie_title, m.poster_url, r.name as room_name, r.screen_type,
                       t.id as theater_id, t.name as theater_name, t.address as theater_address, c.name as city_name
                FROM showtimes st
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                JOIN cities c ON t.city_id = c.id
                WHERE st.movie_id = ? AND st.show_date = ? AND st.status = 'opened'";
        $params = [$movieId, $showDate];

        if ($cityId) {
            $sql .= " AND t.city_id = ?";
            $params[] = $cityId;
        }

        $sql .= " ORDER BY t.name ASC, st.start_time ASC";
        $results = $this->fetchAll($sql, $params);

        if (empty($results)) {
            $movie = $this->fetchOne("SELECT status, release_date, end_date FROM movies WHERE id = ?", [$movieId]);
            if ($movie && $movie['status'] === 'now_showing'
                && $showDate >= date('Y-m-d') && self::inMoviePeriod($movie, $showDate)) {
                $this->autoSeedShowtimesForDate($movieId, $showDate);
                $results = $this->fetchAll($sql, $params);
            }
        }

        if (class_exists('Language')) {
            foreach ($results as &$row) {
                $row['movie_title'] = Language::translateMovieTitle((int)$row['movie_id'], $row['movie_title']);
                $row['city_name'] = Language::translateCity($row['city_name']);
            }
        }

        return $results;
    }

    public function autoSeedShowtimesForDate(int $movieId, string $showDate): void {
        $timeSlots = [
            ['start' => '09:30:00', 'end' => '11:45:00'],
            ['start' => '13:00:00', 'end' => '15:15:00'],
            ['start' => '16:15:00', 'end' => '18:30:00'],
            ['start' => '19:15:00', 'end' => '21:30:00'],
            ['start' => '21:45:00', 'end' => '00:00:00']
        ];
        $rooms = $this->fetchAll("SELECT id FROM rooms ORDER BY id ASC");
        if (empty($rooms)) {
            return;
        }

        foreach ($timeSlots as $idx => $slot) {
            $roomId = $rooms[$idx % count($rooms)]['id'];

            if (self::hasStarted($showDate, $slot['start'])
                || $this->checkConflict((int)$roomId, $showDate, $slot['start'], $slot['end'])) {
                continue;
            }
            $basePrice = ($roomId == 1) ? 100000 : 85000;
            $this->createShowtime($movieId, (int)$roomId, $showDate, $slot['start'], $slot['end'], $basePrice);
        }
    }

    public function getById(int $id): ?array {
        $st = $this->fetchOne(
            "SELECT st.*, m.title as movie_title, m.poster_url, m.age_rating, m.duration_minutes,
                    r.name as room_name, r.screen_type, r.theater_id,
                    t.name as theater_name, t.address as theater_address, c.name as city_name
             FROM showtimes st
             JOIN movies m ON st.movie_id = m.id
             JOIN rooms r ON st.room_id = r.id
             JOIN theaters t ON r.theater_id = t.id
             JOIN cities c ON t.city_id = c.id
             WHERE st.id = ?",
            [$id]
        );
        if ($st && class_exists('Language')) {
            $st['movie_title'] = Language::translateMovieTitle((int)$st['movie_id'], $st['movie_title']);
            $st['city_name'] = Language::translateCity($st['city_name']);
        }
        return $st;
    }

    public function getAll(int $limit = 100, ?int $movieId = null, ?int $theaterId = null, ?string $showDate = null): array {
        $sql = "SELECT st.*, m.title as movie_title, r.name as room_name, t.name as theater_name
                FROM showtimes st
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                WHERE 1=1";
        $params = [];

        if (!empty($movieId)) {
            $sql .= " AND st.movie_id = ?";
            $params[] = $movieId;
        }

        if (!empty($theaterId)) {
            $sql .= " AND r.theater_id = ?";
            $params[] = $theaterId;
        }

        if (!empty($showDate)) {
            $sql .= " AND st.show_date = ?";
            $params[] = $showDate;
        }

        $sql .= " ORDER BY st.show_date DESC, st.start_time DESC LIMIT ?";
        $params[] = $limit;

        return $this->fetchAll($sql, $params);
    }

    public function getPricing(int $showtimeId): array {
        return $this->fetchAll(
            "SELECT sp.*, st.name as seat_type_name
             FROM showtime_pricing sp
             JOIN seat_types st ON sp.seat_type_id = st.id
             WHERE sp.showtime_id = ?",
            [$showtimeId]
        );
    }

    public function calculateDynamicPricing(string $showDate, string $startTime, float $baseGoldPrice = 85000): array {

        $dayOfWeek = date('N', strtotime($showDate));
        $isWeekend = ($dayOfWeek >= 5);

        $hour = (int)date('H', strtotime($startTime));
        $isPeakHour = ($hour >= 18 && $hour <= 22);

        $multiplier = 1.0;
        if ($isWeekend) {
            $multiplier += 0.15;
        }
        if ($isPeakHour) {
            $multiplier += 0.10;
        }

        $goldPrice = round(($baseGoldPrice * $multiplier) / 1000) * 1000;
        $platinumPrice = $goldPrice + 30000;
        $boxPrice = round(($goldPrice * 1.8 + 50000) / 1000) * 1000;

        return [
            'is_weekend' => $isWeekend,
            'is_peak_hour' => $isPeakHour,
            'pricing' => [
                1 => $goldPrice,
                2 => $platinumPrice,
                3 => $boxPrice
            ]
        ];
    }

    private const MAX_HOURS = 12;

    public static function period(string $showDate, string $startTime, string $endTime): array {
        $start = strtotime("$showDate $startTime");
        $end = strtotime("$showDate $endTime");
        if ($end <= $start) $end = strtotime('+1 day', $end);
        return [$start, $end];
    }

    public static function hasStarted(string $showDate, string $startTime): bool {
        return strtotime("$showDate $startTime") <= time();
    }

    private static function inMoviePeriod(array $movie, string $showDate): bool {
        return $showDate >= $movie['release_date'] && (empty($movie['end_date']) || $showDate <= $movie['end_date']);
    }

    public function validateSchedule(int $movieId, int $roomId, string $showDate, string $startTime, string $endTime, ?int $showtimeId = null): array {
        if ($showtimeId !== null) {
            $old = $this->fetchOne("SELECT show_date, start_time FROM showtimes WHERE id = ?", [$showtimeId]);
            if (!$old) throw new RuntimeException(__('admin_st_not_found'));
            if (self::hasStarted($old['show_date'], $old['start_time'])) {
                throw new RuntimeException(__('admin_st_already_started'));
            }
        }

        $date = DateTime::createFromFormat('Y-m-d', $showDate);
        $time = '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/';
        if (!$date || $date->format('Y-m-d') !== $showDate || !preg_match($time, $startTime) || !preg_match($time, $endTime)) {
            throw new RuntimeException(__('admin_st_invalid_datetime'));
        }
        $startTime = substr($startTime, 0, 5) . ':00';
        $endTime = substr($endTime, 0, 5) . ':00';

        if (self::hasStarted($showDate, $startTime)) {
            throw new RuntimeException(__('admin_st_start_past'));
        }
        [$start, $end] = self::period($showDate, $startTime, $endTime);
        if ($startTime === $endTime || $end - $start > self::MAX_HOURS * 3600) {
            throw new RuntimeException(__('admin_st_end_invalid', ['hours' => self::MAX_HOURS]));
        }

        $movie = $this->fetchOne("SELECT release_date, end_date FROM movies WHERE id = ?", [$movieId]);
        if (!$movie) throw new RuntimeException(__('admin_movie_not_found'));
        if (!self::inMoviePeriod($movie, $showDate)) {
            throw new RuntimeException(__('admin_st_outside_movie_period', [
                'from' => Helper::formatDate($movie['release_date']),
                'to' => empty($movie['end_date']) ? '...' : Helper::formatDate($movie['end_date']),
            ]));
        }

        $conflict = $this->checkConflict($roomId, $showDate, $startTime, $endTime, $showtimeId);
        if ($conflict) {
            throw new RuntimeException(__('admin_st_conflict', [
                'movie' => $conflict['movie_title'],
                'from' => Helper::formatTime($conflict['start_time']),
                'to' => Helper::formatTime($conflict['end_time']),
                'date' => Helper::formatDate($conflict['show_date']),
            ]));
        }

        return [$showDate, $startTime, $endTime];
    }

    public function checkConflict(int $roomId, string $showDate, string $startTime, string $endTime, ?int $excludeShowtimeId = null): ?array {
        [$start, $end] = self::period($showDate, $startTime, $endTime);
        $sql = "SELECT st.*, m.title as movie_title, r.name as room_name, t.name as theater_name
                FROM showtimes st
                JOIN movies m ON st.movie_id = m.id
                JOIN rooms r ON st.room_id = r.id
                JOIN theaters t ON r.theater_id = t.id
                WHERE st.room_id = ?
                  AND st.status != 'cancelled'
                  AND st.show_date BETWEEN ? AND ?
                  AND TIMESTAMP(st.show_date, st.start_time) < ?
                  AND TIMESTAMP(IF(st.end_time <= st.start_time, DATE_ADD(st.show_date, INTERVAL 1 DAY), st.show_date), st.end_time) > ?";

        $params = [
            $roomId,
            date('Y-m-d', strtotime("$showDate -1 day")),
            date('Y-m-d', strtotime("$showDate +1 day")),
            date('Y-m-d H:i:s', $end),
            date('Y-m-d H:i:s', $start),
        ];

        if ($excludeShowtimeId) {
            $sql .= " AND st.id != ?";
            $params[] = $excludeShowtimeId;
        }

        $sql .= " LIMIT 1";
        return $this->fetchOne($sql, $params);
    }

    public function createShowtime(int $movieId, int $roomId, string $showDate, string $startTime, string $endTime, float $baseGold = 85000): int {
        $calc = $this->calculateDynamicPricing($showDate, $startTime, $baseGold);
        $isWeekend = $calc['is_weekend'] ? 1 : 0;
        $isPeak = $calc['is_peak_hour'] ? 1 : 0;

        $this->query(
            "INSERT INTO showtimes (movie_id, room_id, show_date, start_time, end_time, is_weekend, is_peak_hour, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'opened')",
            [$movieId, $roomId, $showDate, $startTime, $endTime, $isWeekend, $isPeak]
        );
        $showtimeId = (int)$this->lastInsertId();

        foreach ($calc['pricing'] as $seatTypeId => $price) {
            $this->query(
                "INSERT INTO showtime_pricing (showtime_id, seat_type_id, price) VALUES (?, ?, ?)",
                [$showtimeId, $seatTypeId, $price]
            );
        }

        return $showtimeId;
    }

    public function updateShowtime(int $id, int $movieId, int $roomId, string $showDate, string $startTime, string $endTime, float $baseGold = 85000): bool {
        $calc = $this->calculateDynamicPricing($showDate, $startTime, $baseGold);
        $isWeekend = $calc['is_weekend'] ? 1 : 0;
        $isPeak = $calc['is_peak_hour'] ? 1 : 0;

        $this->query(
            "UPDATE showtimes SET movie_id = ?, room_id = ?, show_date = ?, start_time = ?, end_time = ?, is_weekend = ?, is_peak_hour = ? WHERE id = ?",
            [$movieId, $roomId, $showDate, $startTime, $endTime, $isWeekend, $isPeak, $id]
        );

        foreach ($calc['pricing'] as $seatTypeId => $price) {
            $this->query(
                "INSERT INTO showtime_pricing (showtime_id, seat_type_id, price) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE price = VALUES(price)",
                [$id, $seatTypeId, $price]
            );
        }
        return true;
    }

    public function deleteShowtime(int $id): bool {
        $this->query("DELETE FROM showtimes WHERE id = ?", [$id]);
        return true;
    }
}

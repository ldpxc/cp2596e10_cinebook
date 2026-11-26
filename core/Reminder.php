<?php

class Reminder {
    const TITLE = 'Nhắc lịch chiếu phim';
    const INTERVAL_SECONDS = 300;

    public static function run(): void {
        $last = (int)($_SESSION['reminder_last_run'] ?? 0);
        if (time() - $last < self::INTERVAL_SECONDS) {
            return;
        }
        $_SESSION['reminder_last_run'] = time();

        try {
            $db = Database::getInstance();
            $now = date('Y-m-d H:i:s');
            $in2h = date('Y-m-d H:i:s', time() + 2 * 3600);

            $stmt = $db->prepare(
                "SELECT b.id, b.booking_code, b.user_id, m.title AS movie_title, t.name AS theater_name,
                        r.name AS room_name, st.show_date, st.start_time
                 FROM bookings b
                 JOIN showtimes st ON b.showtime_id = st.id
                 JOIN movies m ON st.movie_id = m.id
                 JOIN rooms r ON st.room_id = r.id
                 JOIN theaters t ON r.theater_id = t.id
                 WHERE b.status = 'confirmed'
                   AND TIMESTAMP(st.show_date, st.start_time) > ?
                   AND TIMESTAMP(st.show_date, st.start_time) <= ?"
            );
            $stmt->execute([$now, $in2h]);
            $rows = $stmt->fetchAll();

            $check = $db->prepare(
                "SELECT id FROM notifications WHERE user_id = ? AND type = 'reminder_2h' AND title = ? AND message LIKE ? LIMIT 1"
            );
            $insert = $db->prepare(
                "INSERT INTO notifications (user_id, title, message, type, is_read) VALUES (?, ?, ?, 'reminder_2h', 0)"
            );

            foreach ($rows as $b) {

                $check->execute([$b['user_id'], self::TITLE, '%' . $b['booking_code'] . '%']);
                if ($check->fetch()) {
                    continue;
                }
                $message = sprintf(
                    'Phim "%s" tại %s - %s sẽ bắt đầu lúc %s ngày %s (mã đơn %s). Quý khách vui lòng đến rạp sớm 15 phút để nhận vé.',
                    $b['movie_title'], $b['theater_name'], $b['room_name'],
                    substr($b['start_time'], 0, 5), date('d/m/Y', strtotime($b['show_date'])), $b['booking_code']
                );
                $insert->execute([$b['user_id'], self::TITLE, $message]);
            }
        } catch (Throwable $e) {

            error_log('Reminder error: ' . $e->getMessage());
        }
    }
}

<?php

class Database {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../config/database.php';
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                self::$instance = new PDO($dsn, $config['username'], $config['password'], $options);
            } catch (PDOException $e) {

                try {
                    $dsnNoDb = "mysql:host={$config['host']};port={$config['port']};charset={$config['charset']}";
                    $tempPdo = new PDO($dsnNoDb, $config['username'], $config['password'], $options);
                    $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['dbname']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                    self::$instance = new PDO($dsn, $config['username'], $config['password'], $options);

                    $sqlFile = __DIR__ . '/../database.sql';
                    if (file_exists($sqlFile)) {
                        $sql = file_get_contents($sqlFile);
                        self::$instance->exec($sql);
                    }
                } catch (Exception $innerEx) {
                    die("<div style='font-family:sans-serif;padding:30px;background:#1a1a2e;color:#fff;border-radius:10px;margin:50px auto;max-width:600px;text-align:center;'>
                        <h2 style='color:#e94560;'>Lỗi kết nối Cơ sở dữ liệu</h2>
                        <p>Không thể kết nối đến MySQL trên XAMPP.</p>
                        <p style='color:#bbb;'>Vui lòng mở <b>XAMPP Control Panel</b> và nhấn <b>Start</b> ở mục <b>MySQL</b>.</p>
                        <code style='display:block;background:#0f3460;padding:10px;border-radius:5px;margin-top:15px;color:#eee;text-align:left;'>" . htmlspecialchars($innerEx->getMessage()) . "</code>
                    </div>");
                }
            }

            self::ensureSchema(self::$instance);
        }
        return self::$instance;
    }

    private static function ensureSchema(PDO $db): void {
        try {

            $db->exec("CREATE TABLE IF NOT EXISTS `roles` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(50) NOT NULL UNIQUE,
                `description` VARCHAR(255) NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $db->exec("CREATE TABLE IF NOT EXISTS `password_resets` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `user_id` BIGINT NOT NULL,
                `token` VARCHAR(128) NOT NULL UNIQUE,
                `expires_at` DATETIME NOT NULL,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                INDEX `idx_pr_token` (`token`),
                INDEX `idx_pr_user` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $db->exec("INSERT INTO `roles` (`id`, `name`, `description`) VALUES
                (1, 'admin', 'Quản trị viên rạp phim'),
                (2, 'customer', 'Khách hàng xem phim')
                ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);");

            $db->exec("CREATE TABLE IF NOT EXISTS `users` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `role_id` BIGINT NOT NULL,
                `full_name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(150) NOT NULL UNIQUE,
                `phone` VARCHAR(20) NOT NULL UNIQUE,
                `password_hash` VARCHAR(255) NOT NULL,
                `age` INT NULL,
                `preferred_language` VARCHAR(20) DEFAULT 'vi',
                `preferred_city_id` BIGINT NULL,
                `reward_points` INT NOT NULL DEFAULT 0,
                `membership_tier` ENUM('standard', 'vip', 'diamond') NOT NULL DEFAULT 'standard',
                `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active',
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $cols = $db->query("SHOW COLUMNS FROM `users`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('reward_points', $cols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `reward_points` INT NOT NULL DEFAULT 0;");
            }
            if (!in_array('membership_tier', $cols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `membership_tier` ENUM('standard', 'vip', 'diamond') NOT NULL DEFAULT 'standard';");
            }
            if (!in_array('status', $cols)) {
                $db->exec("ALTER TABLE `users` ADD COLUMN `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active';");
            }

            $validHash = password_hash('password123', PASSWORD_BCRYPT);
            $db->prepare("UPDATE `users` SET `password_hash` = ? WHERE `email` IN ('admin@cinebook.com', 'user@cinebook.com', 'customer@cinebook.com') AND `password_hash` NOT LIKE '$2y$%'")->execute([$validHash]);

            $userCount = $db->query("SELECT COUNT(*) FROM `users`")->fetchColumn();
            if ($userCount == 0) {
                $db->prepare("INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `phone`, `password_hash`, `age`, `reward_points`, `membership_tier`) VALUES
                    (1, 1, 'CineBook Admin', 'admin@cinebook.com', '0901234567', ?, 30, 500, 'diamond'),
                    (2, 2, 'Nguyễn Văn A', 'user@cinebook.com', '0987654321', ?, 24, 120, 'standard'),
                    (3, 2, 'Trần Thị B', 'customer@cinebook.com', '0911223344', ?, 22, 350, 'vip');")
                ->execute([$validHash, $validHash, $validHash]);
            }

            $db->exec("CREATE TABLE IF NOT EXISTS `point_transactions` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `user_id` BIGINT NOT NULL,
                `booking_id` BIGINT NULL,
                `points_change` INT NOT NULL,
                `type` ENUM('earned', 'redeemed', 'bonus', 'refund') NOT NULL,
                `description` VARCHAR(255) NOT NULL,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $db->exec("CREATE TABLE IF NOT EXISTS `food_beverages` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(150) NOT NULL,
                `category` ENUM('combo', 'popcorn', 'drink', 'snack') NOT NULL DEFAULT 'combo',
                `description` VARCHAR(255) NULL,
                `price` DECIMAL(10,2) NOT NULL,
                `image_url` VARCHAR(500) NULL,
                `is_active` BOOLEAN DEFAULT TRUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $db->exec("CREATE TABLE IF NOT EXISTS `booking_food` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `booking_id` BIGINT NOT NULL,
                `food_id` BIGINT NOT NULL,
                `quantity` INT NOT NULL DEFAULT 1,
                `unit_price` DECIMAL(10,2) NOT NULL,
                `total_price` DECIMAL(10,2) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $bCols = $db->query("SHOW COLUMNS FROM `bookings`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('ticket_subtotal', $bCols)) {
                $db->exec("ALTER TABLE `bookings` ADD COLUMN `ticket_subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00;");
            }
            if (!in_array('food_subtotal', $bCols)) {
                $db->exec("ALTER TABLE `bookings` ADD COLUMN `food_subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00;");
            }
            if (!in_array('points_used', $bCols)) {
                $db->exec("ALTER TABLE `bookings` ADD COLUMN `points_used` INT NOT NULL DEFAULT 0;");
            }
            if (!in_array('points_discount', $bCols)) {
                $db->exec("ALTER TABLE `bookings` ADD COLUMN `points_discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00;");
            }
            if (!in_array('points_earned', $bCols)) {
                $db->exec("ALTER TABLE `bookings` ADD COLUMN `points_earned` INT NOT NULL DEFAULT 0;");
            }

            $db->exec("CREATE TABLE IF NOT EXISTS `seat_holds` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `showtime_id` BIGINT NOT NULL,
                `seat_id` BIGINT NOT NULL,
                `user_id` BIGINT NULL,
                `session_id` VARCHAR(64) NOT NULL,
                `hold_expires_at` DATETIME NOT NULL,
                `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY `unique_showtime_seat_hold` (`showtime_id`, `seat_id`),
                INDEX `idx_hold_expires` (`hold_expires_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $sCols = $db->query("SHOW COLUMNS FROM `seats`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('status', $sCols)) {
                $db->exec("ALTER TABLE `seats` ADD COLUMN `status` ENUM('active', 'maintenance', 'broken') NOT NULL DEFAULT 'active';");
            }

            $createIndexSafe = function(string $table, string $indexName, string $columns) use ($db) {
                try {
                    $existing = $db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = '{$indexName}'")->fetch();
                    if (!$existing) {
                        $db->exec("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columns});");
                    }
                } catch (Exception $ex) {

                }
            };

            $createIndexSafe('showtimes', 'idx_showtimes_movie_date', '`movie_id`, `show_date`, `status`');
            $createIndexSafe('showtimes', 'idx_showtimes_room_date', '`room_id`, `show_date`');
            $createIndexSafe('bookings', 'idx_bookings_user_status', '`user_id`, `status`');
            $createIndexSafe('bookings', 'idx_bookings_showtime', '`showtime_id`');
            $createIndexSafe('bookings', 'idx_bookings_created_at', '`created_at`');
            $createIndexSafe('tickets', 'idx_tickets_booking', '`booking_id`');
            $createIndexSafe('tickets', 'idx_tickets_showtime_status', '`showtime_id`, `status`');

            $trailers = [
                1 => ['https://www.youtube.com/watch?v=h_1t3-6oWz4', '%Mai%'],
                2 => ['https://www.youtube.com/watch?v=Way9Dexny3w', '%Dune%'],
                3 => ['https://www.youtube.com/watch?v=_inKs4eeHiI', '%Panda%'],
                4 => ['https://www.youtube.com/watch?v=lV1OOlGwExM', '%Godzilla%'],
                5 => ['https://www.youtube.com/watch?v=0J51aUryra4', '%Lật Mặt 7%'],
                6 => ['https://www.youtube.com/watch?v=73_1biulkYk', '%Deadpool%'],
                7 => ['https://www.youtube.com/watch?v=7LH-TIcPqks', '%Exhuma%'],
                8 => ['https://www.youtube.com/watch?v=qQlr9-rF32A', '%Kẻ Trộm Mặt Trăng%'],
                9 => ['https://www.youtube.com/watch?v=C4pG3GbhQZw', '%Conan%'],
                10 => ['https://www.youtube.com/watch?v=_OKAwz2MsJs', '%Joker%'],
                11 => ['https://www.youtube.com/watch?v=hDZ7y8RP5HE', '%Moana%'],
                12 => ['https://www.youtube.com/watch?v=4rgYUipGJNo', '%Gladiator%']
            ];
            $stmtTrailer = $db->prepare("UPDATE `movies` SET `trailer_url` = ? WHERE `id` = ? OR `title` LIKE ?;");
            foreach ($trailers as $mId => [$tUrl, $mTitleLike]) {
                $stmtTrailer->execute([$tUrl, $mId, $mTitleLike]);
            }

        } catch (Exception $e) {

        }

        require_once __DIR__ . '/MovieSchema.php';
        MovieSchema::ensure($db);
    }
}

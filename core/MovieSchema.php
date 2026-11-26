<?php

class MovieSchema {
    public static function ensure(PDO $db): void {
        try {

            $db->exec("CREATE TABLE IF NOT EXISTS `languages` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL UNIQUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
            $db->exec("INSERT IGNORE INTO `languages` (`name`) VALUES ('Tiếng Việt'), ('Tiếng Anh'), ('Tiếng Nhật'), ('Tiếng Hàn')");
            $db->exec("INSERT IGNORE INTO `languages` (`name`) SELECT DISTINCT `language` FROM `movies` WHERE `language` <> ''");

            $db->exec("CREATE TABLE IF NOT EXISTS `people` (
                `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(150) NOT NULL UNIQUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
            $db->exec("CREATE TABLE IF NOT EXISTS `movie_people` (
                `movie_id` BIGINT NOT NULL,
                `person_id` BIGINT NOT NULL,
                `role` ENUM('actor', 'director') NOT NULL,
                PRIMARY KEY (`movie_id`, `person_id`, `role`),
                FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE,
                FOREIGN KEY (`person_id`) REFERENCES `people`(`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            if ((int)$db->query("SELECT COUNT(*) FROM `people`")->fetchColumn() === 0) {
                self::seedPeople($db);
            }

            $peCols = $db->query("SHOW COLUMNS FROM `people`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('is_actor', $peCols)) {
                $db->exec("ALTER TABLE `people` ADD COLUMN `is_actor` BOOLEAN NOT NULL DEFAULT 0, ADD COLUMN `is_director` BOOLEAN NOT NULL DEFAULT 0;");
                $db->exec("UPDATE `people` p SET
                    p.is_actor = EXISTS (SELECT 1 FROM `movie_people` mp WHERE mp.person_id = p.id AND mp.role = 'actor'),
                    p.is_director = EXISTS (SELECT 1 FROM `movie_people` mp WHERE mp.person_id = p.id AND mp.role = 'director')");

                $db->exec("UPDATE `people` SET `is_actor` = 1, `is_director` = 1 WHERE `is_actor` = 0 AND `is_director` = 0");
            }

            $mCols = $db->query("SHOW COLUMNS FROM `movies`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('end_date', $mCols)) {
                $db->exec("ALTER TABLE `movies` ADD COLUMN `end_date` DATE NULL AFTER `release_date`;");
            }

            $statusCol = $db->query("SHOW COLUMNS FROM `movies` LIKE 'status'")->fetch(PDO::FETCH_ASSOC);
            if ($statusCol && stripos((string)$statusCol['Type'], 'ended') === false) {
                $db->exec("ALTER TABLE `movies` MODIFY `status` ENUM('now_showing','coming_soon','ended') NOT NULL DEFAULT 'coming_soon';");
            }
            $pCols = $db->query("SHOW COLUMNS FROM `promotions`")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('banner_url', $pCols)) {
                $db->exec("ALTER TABLE `promotions` ADD COLUMN `banner_url` VARCHAR(500) NULL AFTER `description`;");
            }

            if (!in_array('notified_at', $pCols)) {
                $db->exec("ALTER TABLE `promotions` ADD COLUMN `notified_at` DATETIME NULL;");

                $db->exec("UPDATE `promotions` SET `notified_at` = NOW() WHERE `is_active` = 1;");
            }
        } catch (Throwable $e) {

        }
    }

    private static function seedPeople(PDO $db): void {
        $find = $db->prepare("SELECT id FROM `people` WHERE `name` = ?");
        $ins  = $db->prepare("INSERT INTO `people` (`name`) VALUES (?)");
        $link = $db->prepare("INSERT IGNORE INTO `movie_people` (`movie_id`, `person_id`, `role`) VALUES (?, ?, ?)");

        $personId = function (string $name) use ($find, $ins, $db): int {
            $find->execute([$name]);
            $id = $find->fetchColumn();
            if ($id) return (int)$id;
            $ins->execute([$name]);
            return (int)$db->lastInsertId();
        };

        $movies = $db->query("SELECT `id`, `director`, `cast` FROM `movies`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($movies as $m) {
            foreach (['director' => 'director', 'cast' => 'actor'] as $col => $role) {
                foreach (explode(',', (string)($m[$col] ?? '')) as $name) {
                    $name = trim($name);
                    if ($name !== '') {
                        $link->execute([$m['id'], $personId($name), $role]);
                    }
                }
            }
        }
    }
}

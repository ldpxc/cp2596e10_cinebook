CREATE DATABASE IF NOT EXISTS `cinebook_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cinebook_db`;

CREATE TABLE IF NOT EXISTS `roles` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'admin', 'Quản trị viên rạp phim'),
(2, 'customer', 'Khách hàng xem phim')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `cities` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cities` (`id`, `name`) VALUES
(1, 'Hà Nội'), (2, 'TP. Hồ Chí Minh'), (3, 'Đà Nẵng')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `users` (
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
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
    FOREIGN KEY (`preferred_city_id`) REFERENCES `cities`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `phone`, `password_hash`, `age`, `preferred_city_id`, `reward_points`, `membership_tier`) VALUES
(1, 1, 'CineBook Admin', 'admin@cinebook.com', '0901234567', '$2y$10$3iMMdOBCm9n2to4Y7BUsvejTtZfhjYGkmLuSin2pPea6bwbXRCYki', 30, 2, 500, 'diamond'),
(2, 2, 'Nguyễn Văn A', 'user@cinebook.com', '0987654321', '$2y$10$3iMMdOBCm9n2to4Y7BUsvejTtZfhjYGkmLuSin2pPea6bwbXRCYki', 24, 2, 120, 'standard'),
(3, 2, 'Trần Thị B', 'customer@cinebook.com', '0911223344', '$2y$10$3iMMdOBCm9n2to4Y7BUsvejTtZfhjYGkmLuSin2pPea6bwbXRCYki', 22, 1, 350, 'vip')
ON DUPLICATE KEY UPDATE `full_name`=VALUES(`full_name`), `password_hash`=VALUES(`password_hash`);

CREATE TABLE IF NOT EXISTS `movies` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `synopsis` TEXT NOT NULL,
    `poster_url` VARCHAR(500) NOT NULL,
    `trailer_url` VARCHAR(500) NULL,
    `director` VARCHAR(150) NULL,
    `cast` VARCHAR(255) NULL,
    `duration_minutes` INT NOT NULL,
    `language` VARCHAR(50) NOT NULL,
    `age_rating` VARCHAR(10) NOT NULL DEFAULT 'P',
    `release_date` DATE NOT NULL,
    `end_date` DATE NULL,
    `status` ENUM('now_showing', 'coming_soon', 'ended') NOT NULL DEFAULT 'coming_soon',
    `average_rating` DECIMAL(2,1) DEFAULT 0.0,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `movies` (`id`, `title`, `slug`, `synopsis`, `poster_url`, `trailer_url`, `director`, `cast`, `duration_minutes`, `language`, `age_rating`, `release_date`, `status`, `average_rating`) VALUES
(1, 'Mai', 'mai', 'Câu chuyện về cuộc đời và tình yêu đầy trắc trở của Mai - một người phụ nữ làm nghề massage trị liệu và Dương - chàng lãng tử nhà giàu.', 'assets/images/posters/mai.jpg', 'https://www.youtube.com/watch?v=h_1t3-6oWz4', 'Trấn Thành', 'Phương Anh Đào, Tuấn Trần, Trấn Thành, Hồng Đào', 131, 'Tiếng Việt', 'C18', '2026-02-10', 'now_showing', 4.8),
(2, 'Dune: Part Two', 'dune-part-two', 'Paul Atreides hợp tác với Chani và người Fremen để trả thù những kẻ âm mưu hủy diệt gia tộc mình, đối mặt với vận mệnh định đoạt cả vũ trụ.', 'assets/images/posters/dune2.jpg', 'https://www.youtube.com/watch?v=Way9Dexny3w', 'Denis Villeneuve', 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Austin Butler', 166, 'Tiếng Anh (Phụ đề Tiếng Việt)', 'C16', '2026-03-01', 'now_showing', 4.9),
(3, 'Kung Fu Panda 4', 'kung-fu-panda-4', 'Po phải tìm kiếm và huấn luyện một Thần Long Đại Hiệp mới trước khi nhận vai trò Lãnh đạo Tinh thần của Thung lũng Bình Yên.', 'assets/images/posters/kungfupanda4.jpg', 'https://www.youtube.com/watch?v=_inKs4eeHiI', 'Mike Mitchell', 'Jack Black, Awkwafina, Viola Davis, Dustin Hoffman', 94, 'Tiếng Anh (Lồng tiếng & Phụ đề)', 'P', '2026-03-15', 'now_showing', 4.7),
(4, 'Godzilla x Kong: Đế Chế Mới', 'godzilla-x-kong-de-che-moi', 'Godzilla và Kong buộc phải gạt bỏ mối thù truyền kiếp để hợp lực chống lại một mối đe dọa khổng lồ ẩn sâu bên trong Trái Đất Rỗng.', 'assets/images/posters/godzillaxkong.jpg', 'https://www.youtube.com/watch?v=lV1OOlGwExM', 'Adam Wingard', 'Rebecca Hall, Brian Tyree Henry, Dan Stevens, Kaylee Hottle', 115, 'Tiếng Anh (Phụ đề Tiếng Việt)', 'C13', '2026-03-29', 'now_showing', 4.7),
(5, 'Lật Mặt 7: Một Điều Ước', 'lat-mat-7-mot-dieu-uoc', 'Bộ phim cảm động xoay quanh người mẹ 73 tuổi một mình nuôi 5 người con khôn lớn. Khi bà gặp nạn, câu hỏi ai sẽ chăm sóc mẹ khiến mỗi gia đình con cái phải trăn trở.', 'assets/images/posters/latmat7.jpg', 'https://www.youtube.com/watch?v=0J51aUryra4', 'Lý Hải', 'Thanh Hiền, Trương Minh Cường, Đinh Y Nhung, Quách Ngọc Tuyên', 138, 'Tiếng Việt', 'K', '2026-04-26', 'now_showing', 4.9),
(6, 'Deadpool & Wolverine', 'deadpool-and-wolverine', 'Wade Wilson tái xuất trong bộ đồ đỏ quen thuộc cùng với người bạn đồng hành bất đắc dĩ Wolverine trong chuyến phiêu lưu ngập tràn tiếng cười và hành động đẫm máu.', 'assets/images/posters/deadpool.jpg', 'https://www.youtube.com/watch?v=73_1biulkYk', 'Shawn Levy', 'Ryan Reynolds, Hugh Jackman, Emma Corrin, Matthew Macfadyen', 128, 'Tiếng Anh (Phụ đề Tiếng Việt)', 'C18', '2026-07-26', 'now_showing', 4.9),
(7, 'Exhuma: Quật Mộ Trùng Ma', 'exhuma-quat-mo-trung-ma', 'Hai pháp sư, một thầy phong thủy và một chuyên viên mai táng cùng hợp tác để khai quật một ngôi mộ bí ẩn tại vùng quê hẻo lánh, giải phóng những thế lực đen tối cổ xưa.', 'assets/images/posters/exhuma.jpg', 'https://www.youtube.com/watch?v=7LH-TIcPqks', 'Jang Jae-hyun', 'Choi Min-sik, Kim Go-eun, Yoo Hae-jin, Lee Do-hyun', 134, 'Tiếng Hàn (Phụ đề Tiếng Việt)', 'C18', '2026-03-15', 'now_showing', 4.8),
(8, 'Kẻ Trộm Mặt Trăng 4 (Despicable Me 4)', 'despicable-me-4', 'Gru và Lucy cùng ba cô con gái chào đón thành viên mới Gru Jr., nhưng một kẻ thù nguy hiểm mới xuất hiện buộc cả gia đình Minions phải vào cuộc giải cứu.', 'assets/images/posters/despicableme4.jpg', 'https://www.youtube.com/watch?v=qQlr9-rF32A', 'Chris Renaud', 'Steve Carell, Kristen Wiig, Will Ferrell, Sofia Vergara', 95, 'Tiếng Anh (Lồng tiếng & Phụ đề)', 'P', '2026-07-05', 'now_showing', 4.6),
(9, 'Thám Tử Lừng Danh Conan: Ngôi Sao 5 Cánh 1 Triệu Đô', 'conan-movie-27', 'Conan và Heiji Hattori cùng đối đầu siêu đạo chích Kaito Kid trong vụ án bí ẩn xoay quanh thanh kiếm báu tại Hakodate mang giá trị 1 triệu USD.', 'assets/images/posters/conan27.jpg', 'https://www.youtube.com/watch?v=C4pG3GbhQZw', 'Chika Nagaoka', 'Minami Takayama, Kappei Yamaguchi, Wakana Yamazaki', 110, 'Tiếng Nhật (Phụ đề Tiếng Việt)', 'P', '2026-11-20', 'coming_soon', 4.8),
(10, 'Joker: Điên Có Đôi (Folie à Deux)', 'joker-folie-a-deux', 'Arthur Fleck bị giam giữ tại Viện tâm thần Arkham và gặp gỡ định mệnh của đời mình - Harley Quinn, mở ra một bản trường ca điên loạn giữa tình yêu và âm nhạc.', 'assets/images/posters/joker2.jpg', 'https://www.youtube.com/watch?v=_OKAwz2MsJs', 'Todd Phillips', 'Joaquin Phoenix, Lady Gaga, Brendan Gleeson, Catherine Keener', 138, 'Tiếng Anh (Phụ đề Tiếng Việt)', 'C18', '2026-11-25', 'coming_soon', 4.5),
(11, 'Moana 2: Hành Trình Mới', 'moana-2', 'Sau khi nhận được tiếng gọi bất ngờ từ tổ tiên, Moana cùng á thần Maui bước vào một chuyến hải trình nguy hiểm qua các vùng biển xa xôi chưa từng được khám phá.', 'assets/images/posters/moana2.jpg', 'https://www.youtube.com/watch?v=hDZ7y8RP5HE', 'David G. Derrick Jr.', 'Auliʻi Cravalho, Dwayne Johnson, Alan Tudyk', 100, 'Tiếng Anh (Lồng tiếng & Phụ đề)', 'P', '2026-12-01', 'coming_soon', 4.7),
(12, 'Gladiator II (Võ Sĩ Giác Đấu 2)', 'gladiator-2', 'Nhiều năm sau cái chết của người anh hùng Maximus, Lucius - cháu trai của Hoàng đế Commodus - buộc phải bước vào Đấu trường La Mã để tìm kiếm tự do cho dân tộc.', 'assets/images/posters/gladiator2.jpg', 'https://www.youtube.com/watch?v=4rgYUipGJNo', 'Ridley Scott', 'Paul Mescal, Pedro Pascal, Denzel Washington, Connie Nielsen', 148, 'Tiếng Anh (Phụ đề Tiếng Việt)', 'C16', '2026-12-15', 'coming_soon', 4.8)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`), `trailer_url`=VALUES(`trailer_url`);

CREATE TABLE IF NOT EXISTS `genres` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Hành động'), (2, 'Tâm lý'), (3, 'Hài hước'), (4, 'Khoa học viễn tưởng'), (5, 'Hoạt hình'), (6, 'Trinh thám'),
(7, 'Kinh dị'), (8, 'Phiêu lưu'), (9, 'Gia đình'), (10, 'Tình cảm')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `movie_genres` (
    `movie_id` BIGINT NOT NULL,
    `genre_id` BIGINT NOT NULL,
    PRIMARY KEY (`movie_id`, `genre_id`),
    FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`genre_id`) REFERENCES `genres`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `movie_genres` (`movie_id`, `genre_id`) VALUES
(1, 2), (1, 10),
(2, 1), (2, 4), (2, 8),
(3, 3), (3, 5), (3, 8),
(4, 1), (4, 4), (4, 8),
(5, 2), (5, 9), (5, 3),
(6, 1), (6, 3), (6, 4),
(7, 7), (7, 6), (7, 2),
(8, 5), (8, 3), (8, 9),
(9, 5), (9, 6), (9, 1),
(10, 2), (10, 10),
(11, 5), (11, 8), (11, 9),
(12, 1), (12, 8), (12, 2)
ON DUPLICATE KEY UPDATE `genre_id`=VALUES(`genre_id`);

CREATE TABLE IF NOT EXISTS `theaters` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `city_id` BIGINT NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `address` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (`city_id`) REFERENCES `cities`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `theaters` (`id`, `city_id`, `name`, `address`, `phone`) VALUES
(1, 2, 'CineBook Landmark 81', '720A Điện Biên Phủ, P.22, Bình Thạnh, TP.HCM', '19001001'),
(2, 1, 'CineBook Vincom Bà Triệu', '191 Bà Triệu, Hai Bà Trưng, Hà Nội', '19001002'),
(3, 3, 'CineBook Vincom Ngô Quyền', '910A Ngô Quyền, Sơn Trà, Đà Nẵng', '19001003')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `rooms` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `theater_id` BIGINT NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `screen_type` VARCHAR(30) DEFAULT '2D',
    `total_seats` INT NOT NULL DEFAULT 0,
    FOREIGN KEY (`theater_id`) REFERENCES `theaters`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `rooms` (`id`, `theater_id`, `name`, `screen_type`, `total_seats`) VALUES
(1, 1, 'Phòng 01 (IMAX Laser)', 'IMAX', 24),
(2, 1, 'Phòng 02 (Standard 2D)', '2D', 24),
(3, 2, 'Phòng 01 (Gold Class)', '2D', 24),
(4, 2, 'Phòng 02 (Dolby Atmos)', '2D', 24),
(5, 3, 'Phòng 01 (Cinema 2D)', '2D', 24)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `seat_types` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `description` VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `seat_types` (`id`, `name`, `description`) VALUES
(1, 'Gold', 'Ghế thường tiêu chuẩn hàng đầu và biên'),
(2, 'Platinum', 'Ghế VIP tầm nhìn trung tâm hoàn hảo'),
(3, 'Box', 'Ghế đôi Sweetbox riêng tư cho cặp đôi')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `seats` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `room_id` BIGINT NOT NULL,
    `seat_type_id` BIGINT NOT NULL,
    `seat_row` VARCHAR(5) NOT NULL,
    `seat_number` INT NOT NULL,
    `seat_code` VARCHAR(10) NOT NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`seat_type_id`) REFERENCES `seat_types`(`id`),
    UNIQUE KEY `unique_room_seat` (`room_id`, `seat_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `seats` (`room_id`, `seat_type_id`, `seat_row`, `seat_number`, `seat_code`) VALUES
(1, 1, 'A', 1, 'A1'), (1, 1, 'A', 2, 'A2'), (1, 1, 'A', 3, 'A3'), (1, 1, 'A', 4, 'A4'), (1, 1, 'A', 5, 'A5'), (1, 1, 'A', 6, 'A6'),
(1, 1, 'B', 1, 'B1'), (1, 1, 'B', 2, 'B2'), (1, 1, 'B', 3, 'B3'), (1, 1, 'B', 4, 'B4'), (1, 1, 'B', 5, 'B5'), (1, 1, 'B', 6, 'B6'),
(1, 2, 'C', 1, 'C1'), (1, 2, 'C', 2, 'C2'), (1, 2, 'C', 3, 'C3'), (1, 2, 'C', 4, 'C4'), (1, 2, 'C', 5, 'C5'), (1, 2, 'C', 6, 'C6'),
(1, 3, 'D', 1, 'BOX1'), (1, 3, 'D', 2, 'BOX2'), (1, 3, 'D', 3, 'BOX3'), (1, 3, 'D', 4, 'BOX4'), (1, 3, 'D', 5, 'BOX5'), (1, 3, 'D', 6, 'BOX6')
ON DUPLICATE KEY UPDATE `seat_code`=VALUES(`seat_code`);

INSERT INTO `seats` (`room_id`, `seat_type_id`, `seat_row`, `seat_number`, `seat_code`) VALUES
(2, 1, 'A', 1, 'A1'), (2, 1, 'A', 2, 'A2'), (2, 1, 'A', 3, 'A3'), (2, 1, 'A', 4, 'A4'), (2, 1, 'A', 5, 'A5'), (2, 1, 'A', 6, 'A6'),
(2, 1, 'B', 1, 'B1'), (2, 1, 'B', 2, 'B2'), (2, 1, 'B', 3, 'B3'), (2, 1, 'B', 4, 'B4'), (2, 1, 'B', 5, 'B5'), (2, 1, 'B', 6, 'B6'),
(2, 2, 'C', 1, 'C1'), (2, 2, 'C', 2, 'C2'), (2, 2, 'C', 3, 'C3'), (2, 2, 'C', 4, 'C4'), (2, 2, 'C', 5, 'C5'), (2, 2, 'C', 6, 'C6'),
(2, 3, 'D', 1, 'BOX1'), (2, 3, 'D', 2, 'BOX2'), (2, 3, 'D', 3, 'BOX3'), (2, 3, 'D', 4, 'BOX4'), (2, 3, 'D', 5, 'BOX5'), (2, 3, 'D', 6, 'BOX6')
ON DUPLICATE KEY UPDATE `seat_code`=VALUES(`seat_code`);

INSERT INTO `seats` (`room_id`, `seat_type_id`, `seat_row`, `seat_number`, `seat_code`) VALUES
(3, 1, 'A', 1, 'A1'), (3, 1, 'A', 2, 'A2'), (3, 1, 'A', 3, 'A3'), (3, 1, 'A', 4, 'A4'), (3, 1, 'A', 5, 'A5'), (3, 1, 'A', 6, 'A6'),
(3, 1, 'B', 1, 'B1'), (3, 1, 'B', 2, 'B2'), (3, 1, 'B', 3, 'B3'), (3, 1, 'B', 4, 'B4'), (3, 1, 'B', 5, 'B5'), (3, 1, 'B', 6, 'B6'),
(3, 2, 'C', 1, 'C1'), (3, 2, 'C', 2, 'C2'), (3, 2, 'C', 3, 'C3'), (3, 2, 'C', 4, 'C4'), (3, 2, 'C', 5, 'C5'), (3, 2, 'C', 6, 'C6'),
(3, 3, 'D', 1, 'BOX1'), (3, 3, 'D', 2, 'BOX2'), (3, 3, 'D', 3, 'BOX3'), (3, 3, 'D', 4, 'BOX4'), (3, 3, 'D', 5, 'BOX5'), (3, 3, 'D', 6, 'BOX6'),
(4, 1, 'A', 1, 'A1'), (4, 1, 'A', 2, 'A2'), (4, 1, 'A', 3, 'A3'), (4, 1, 'A', 4, 'A4'), (4, 1, 'A', 5, 'A5'), (4, 1, 'A', 6, 'A6'),
(4, 1, 'B', 1, 'B1'), (4, 1, 'B', 2, 'B2'), (4, 1, 'B', 3, 'B3'), (4, 1, 'B', 4, 'B4'), (4, 1, 'B', 5, 'B5'), (4, 1, 'B', 6, 'B6'),
(4, 2, 'C', 1, 'C1'), (4, 2, 'C', 2, 'C2'), (4, 2, 'C', 3, 'C3'), (4, 2, 'C', 4, 'C4'), (4, 2, 'C', 5, 'C5'), (4, 2, 'C', 4, 'C6'),
(4, 3, 'D', 1, 'BOX1'), (4, 3, 'D', 2, 'BOX2'), (4, 3, 'D', 3, 'BOX3'), (4, 3, 'D', 4, 'BOX4'), (4, 3, 'D', 5, 'BOX5'), (4, 3, 'D', 6, 'BOX6'),
(5, 1, 'A', 1, 'A1'), (5, 1, 'A', 2, 'A2'), (5, 1, 'A', 3, 'A3'), (5, 1, 'A', 4, 'A4'), (5, 1, 'A', 5, 'A5'), (5, 1, 'A', 6, 'A6'),
(5, 1, 'B', 1, 'B1'), (5, 1, 'B', 2, 'B2'), (5, 1, 'B', 3, 'B3'), (5, 1, 'B', 4, 'B4'), (5, 1, 'B', 5, 'B5'), (5, 1, 'B', 6, 'B6'),
(5, 2, 'C', 1, 'C1'), (5, 2, 'C', 2, 'C2'), (5, 2, 'C', 3, 'C3'), (5, 2, 'C', 4, 'C4'), (5, 2, 'C', 5, 'C5'), (5, 2, 'C', 6, 'C6'),
(5, 3, 'D', 1, 'BOX1'), (5, 3, 'D', 2, 'BOX2'), (5, 3, 'D', 3, 'BOX3'), (5, 3, 'D', 4, 'BOX4'), (5, 3, 'D', 5, 'BOX5'), (5, 3, 'D', 6, 'BOX6')
ON DUPLICATE KEY UPDATE `seat_code`=VALUES(`seat_code`);

CREATE TABLE IF NOT EXISTS `showtimes` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `movie_id` BIGINT NOT NULL,
    `room_id` BIGINT NOT NULL,
    `show_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `is_weekend` BOOLEAN DEFAULT FALSE,
    `is_peak_hour` BOOLEAN DEFAULT FALSE,
    `status` ENUM('scheduled', 'opened', 'completed', 'cancelled') DEFAULT 'opened',
    FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `showtimes` (`id`, `movie_id`, `room_id`, `show_date`, `start_time`, `end_time`, `is_weekend`, `is_peak_hour`) VALUES
(1, 1, 1, CURDATE(), '19:00:00', '21:15:00', FALSE, TRUE),
(2, 2, 1, CURDATE(), '21:30:00', '00:15:00', FALSE, TRUE),
(3, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:30:00', '16:45:00', FALSE, FALSE),
(4, 2, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '20:00:00', '22:45:00', FALSE, TRUE)
ON DUPLICATE KEY UPDATE `show_date`=VALUES(`show_date`);

CREATE TABLE IF NOT EXISTS `showtime_pricing` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `showtime_id` BIGINT NOT NULL,
    `seat_type_id` BIGINT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`showtime_id`) REFERENCES `showtimes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`seat_type_id`) REFERENCES `seat_types`(`id`),
    UNIQUE KEY `unique_showtime_seat_pricing` (`showtime_id`, `seat_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `showtime_pricing` (`showtime_id`, `seat_type_id`, `price`) VALUES
(1, 1, 95000.00),   -- Giá ghế Gold: 95.000 VNĐ
(1, 2, 125000.00),  -- Giá ghế Platinum: 125.000 VNĐ
(1, 3, 230000.00),  -- Giá ghế Box: 230.000 VNĐ
(2, 1, 105000.00),
(2, 2, 135000.00),
(2, 3, 250000.00),
(3, 1, 85000.00),
(3, 2, 110000.00),
(3, 3, 210000.00),
(4, 1, 95000.00),
(4, 2, 125000.00),
(4, 3, 230000.00)
ON DUPLICATE KEY UPDATE `price`=VALUES(`price`);

CREATE TABLE IF NOT EXISTS `promotions` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT NULL,
    `banner_url` VARCHAR(500) NULL,
    `discount_type` ENUM('percent', 'fixed_amount') NOT NULL,
    `discount_value` DECIMAL(10,2) NOT NULL,
    `min_order_amount` DECIMAL(10,2) DEFAULT 0.00,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NOT NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    `notified_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `promotions` (`id`, `code`, `title`, `description`, `discount_type`, `discount_value`, `min_order_amount`, `start_date`, `end_date`) VALUES
(1, 'CINEBOOK10', 'Giảm 10% cho khách hàng mới', 'Áp dụng cho mọi đơn đặt vé từ 100.000 VNĐ', 'percent', 10.00, 100000.00, '2026-01-01', '2026-12-31'),
(2, 'VIP20K', 'Giảm ngay 20.000 VNĐ', 'Áp dụng cho thành viên đặt vé vào dịp lễ hội', 'fixed_amount', 20000.00, 150000.00, '2026-01-01', '2026-12-31')
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);
UPDATE `promotions` SET `notified_at` = NOW() WHERE `notified_at` IS NULL AND `is_active` = 1;

CREATE TABLE IF NOT EXISTS `food_beverages` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `category` ENUM('combo', 'popcorn', 'drink', 'snack') NOT NULL DEFAULT 'combo',
    `description` VARCHAR(255) NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `image_url` VARCHAR(500) NULL,
    `is_active` BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `food_beverages` (`id`, `name`, `category`, `description`, `price`, `image_url`) VALUES
(1, 'Combo Solo Cine', 'combo', '1 Bắp ngọt lớn (60oz) + 1 Nước ngọt có ga (32oz)', 79000.00, 'https://images.unsplash.com/photo-1572177812156-58036aae439c?w=500'),
(2, 'Combo Couple Sweet', 'combo', '1 Bắp phô mai/caramel lớn (60oz) + 2 Nước ngọt có ga (32oz)', 109000.00, 'https://images.unsplash.com/photo-1585647347384-2593bc35786b?w=500'),
(3, 'Combo Family Party', 'combo', '2 Bắp lớn vị tùy chọn + 4 Nước ngọt + 1 Snack khoai tây', 189000.00, 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500'),
(4, 'Bắp Rang Phô Mai Đặc Biệt', 'popcorn', 'Bắp giòn rụm phủ lớp phô mai béo ngậy thơm lừng', 55000.00, 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?w=500'),
(5, 'Coca-Cola Zero Sugar (Lớn)', 'drink', 'Ly nước ngọt Coca-Cola mát lạnh không đường 32oz', 35000.00, 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=500')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

CREATE TABLE IF NOT EXISTS `bookings` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(32) NOT NULL UNIQUE,
    `user_id` BIGINT NOT NULL,
    `showtime_id` BIGINT NOT NULL,
    `promotion_id` BIGINT NULL,
    `ticket_subtotal` DECIMAL(12,2) NOT NULL,
    `food_subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
    `points_used` INT NOT NULL DEFAULT 0,
    `points_discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `points_earned` INT NOT NULL DEFAULT 0,
    `status` ENUM('pending', 'confirmed', 'cancelled', 'expired') DEFAULT 'confirmed',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
    FOREIGN KEY (`showtime_id`) REFERENCES `showtimes`(`id`),
    FOREIGN KEY (`promotion_id`) REFERENCES `promotions`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tickets` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` BIGINT NOT NULL,
    `showtime_id` BIGINT NOT NULL,
    `seat_id` BIGINT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `ticket_code` VARCHAR(64) NOT NULL UNIQUE,
    `status` ENUM('valid', 'used', 'cancelled') DEFAULT 'valid',
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`showtime_id`) REFERENCES `showtimes`(`id`),
    FOREIGN KEY (`seat_id`) REFERENCES `seats`(`id`),
    UNIQUE KEY `unique_showtime_seat_booking` (`showtime_id`, `seat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `booking_food` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` BIGINT NOT NULL,
    `food_id` BIGINT NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `total_price` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`food_id`) REFERENCES `food_beverages`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `payments` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `booking_id` BIGINT NOT NULL UNIQUE,
    `payment_method` VARCHAR(50) NOT NULL DEFAULT 'dummy_card',
    `transaction_code` VARCHAR(100) NOT NULL UNIQUE,
    `amount` DECIMAL(12,2) NOT NULL,
    `status` ENUM('pending', 'success', 'failed', 'refunded') DEFAULT 'success',
    `payment_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `seat_holds` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `showtime_id` BIGINT NOT NULL,
    `seat_id` BIGINT NOT NULL,
    `user_id` BIGINT NULL,
    `session_id` VARCHAR(64) NOT NULL,
    `hold_expires_at` DATETIME NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`showtime_id`) REFERENCES `showtimes`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`seat_id`) REFERENCES `seats`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_showtime_seat_hold` (`showtime_id`, `seat_id`),
    INDEX `idx_hold_expires` (`hold_expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE INDEX IF NOT EXISTS `idx_showtimes_movie_date` ON `showtimes` (`movie_id`, `show_date`, `status`);
CREATE INDEX IF NOT EXISTS `idx_showtimes_room_date` ON `showtimes` (`room_id`, `show_date`);
CREATE INDEX IF NOT EXISTS `idx_bookings_user_status` ON `bookings` (`user_id`, `status`);
CREATE INDEX IF NOT EXISTS `idx_bookings_showtime` ON `bookings` (`showtime_id`);
CREATE INDEX IF NOT EXISTS `idx_bookings_created_at` ON `bookings` (`created_at`);
CREATE INDEX IF NOT EXISTS `idx_tickets_booking` ON `tickets` (`booking_id`);
CREATE INDEX IF NOT EXISTS `idx_tickets_showtime_status` ON `tickets` (`showtime_id`, `status`);

CREATE TABLE IF NOT EXISTS `point_transactions` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT NOT NULL,
    `booking_id` BIGINT NULL,
    `points_change` INT NOT NULL,
    `type` ENUM('earned', 'redeemed', 'bonus', 'refund') NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `showtime_id`, `ticket_subtotal`, `food_subtotal`, `discount_amount`, `points_used`, `points_discount`, `total_amount`, `points_earned`, `status`) VALUES
(1, 'BK2026110601', 2, 1, 250000.00, 109000.00, 0.00, 0, 0.00, 359000.00, 35, 'confirmed')
ON DUPLICATE KEY UPDATE `booking_code`=VALUES(`booking_code`);

INSERT INTO `tickets` (`id`, `booking_id`, `showtime_id`, `seat_id`, `price`, `ticket_code`) VALUES
(1, 1, 1, 13, 125000.00, 'TCK-C1-20261106'), -- Ghế C1 (Platinum)
(2, 1, 1, 14, 125000.00, 'TCK-C2-20261106')  -- Ghế C2 (Platinum)
ON DUPLICATE KEY UPDATE `ticket_code`=VALUES(`ticket_code`);

INSERT INTO `booking_food` (`id`, `booking_id`, `food_id`, `quantity`, `unit_price`, `total_price`) VALUES
(1, 1, 2, 1, 109000.00, 109000.00) -- Combo Couple Sweet
ON DUPLICATE KEY UPDATE `quantity`=VALUES(`quantity`);

INSERT INTO `payments` (`id`, `booking_id`, `payment_method`, `transaction_code`, `amount`, `status`) VALUES
(1, 1, 'dummy_card', 'TXN-9988776655', 359000.00, 'success')
ON DUPLICATE KEY UPDATE `transaction_code`=VALUES(`transaction_code`);

INSERT INTO `point_transactions` (`id`, `user_id`, `booking_id`, `points_change`, `type`, `description`) VALUES
(1, 2, 1, 35, 'earned', 'Tích điểm từ đơn đặt vé BK2026110601 (+35 điểm)')
ON DUPLICATE KEY UPDATE `points_change`=VALUES(`points_change`);

CREATE TABLE IF NOT EXISTS `reviews` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `movie_id` BIGINT NOT NULL,
    `user_id` BIGINT NOT NULL,
    `rating` TINYINT NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `comment` TEXT NULL,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'approved',
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `reviews` (`movie_id`, `user_id`, `rating`, `comment`) VALUES
(1, 2, 5, 'Phim rất xúc động, diễn xuất của Phương Anh Đào và Tuấn Trần quá tuyệt vời! Rạp âm thanh cực hay.'),
(2, 2, 5, 'Kỹ xảo và âm thanh hoành tráng ngoài sức tưởng tượng, đáng đồng tiền xem bản IMAX!');

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `type` ENUM('booking_success', 'booking_failed', 'reminder_2h', 'promotion') NOT NULL,
    `is_read` BOOLEAN DEFAULT FALSE,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT NOT NULL,
    `token` VARCHAR(128) NOT NULL UNIQUE,
    `expires_at` DATETIME NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_pr_token` (`token`),
    INDEX `idx_pr_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `notifications` (`user_id`, `title`, `message`, `type`) VALUES
(2, 'Đặt vé thành công!', 'Bạn đã đặt thành công 2 vé phim Mai + 1 Combo Couple Sweet lúc 19:00 hôm nay. Mã đặt vé: BK2026110601.', 'booking_success'),
(2, 'Nhắc lịch xem phim (2 tiếng)', 'Suất chiếu phim Mai của bạn sẽ bắt đầu lúc 19:00 tại Phòng 01 (IMAX). Vui lòng đến sớm 15 phút.', 'reminder_2h');

CREATE TABLE IF NOT EXISTS `languages` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `languages` (`name`) VALUES ('Tiếng Việt'), ('Tiếng Anh'), ('Tiếng Nhật'), ('Tiếng Hàn');

CREATE TABLE IF NOT EXISTS `people` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `movie_people` (
    `movie_id` BIGINT NOT NULL,
    `person_id` BIGINT NOT NULL,
    `role` ENUM('actor', 'director') NOT NULL,
    PRIMARY KEY (`movie_id`, `person_id`, `role`),
    FOREIGN KEY (`movie_id`) REFERENCES `movies`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`person_id`) REFERENCES `people`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

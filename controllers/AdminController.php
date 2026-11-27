<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../models/MovieMeta.php';
require_once __DIR__ . '/../models/Theater.php';
require_once __DIR__ . '/../models/Showtime.php';
require_once __DIR__ . '/../models/Food.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Report.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Promotion.php';

class AdminController extends Controller {
    public function __construct() {
        $this->requireAdmin();
    }

    public function dashboard(): void {
        $reportModel = new Report();
        $summary = $reportModel->getDashboardSummary();
        $recentBookings = $reportModel->getRecentBookings(8);
        $topMovies = $reportModel->getTopMovies();
        $theaterRevenue = $reportModel->getRevenueByTheater();

        $this->view('admin/dashboard', [
            'pageTitle' => 'Bảng Quản Trị Hệ Thống - CineBook Admin',
            'summary' => $summary,
            'recentBookings' => $recentBookings,
            'topMovies' => $topMovies,
            'theaterRevenue' => $theaterRevenue
        ]);
    }

    public function movies(): void {
        $movieModel = new Movie();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? 'create';
            $uploaded = null;

            try {
                if ($action === 'create' || $action === 'update') {

                    $data = $_POST;
                    $uploaded = Upload::image('poster_file', 'posters', 'poster');
                    if ($uploaded !== null) {
                        $data['poster_url'] = $uploaded;
                    }

                    $clean = $movieModel->validateInput($data);
                    $genreIds = $_POST['genres'] ?? [];
                    $actorIds = $_POST['actors'] ?? [];
                    $directorIds = $_POST['directors'] ?? [];

                    if ($action === 'create') {
                        $movieModel->create($clean, $genreIds, $actorIds, $directorIds);
                        Helper::setFlash('success', __('admin_movie_created'));
                    } else {
                        $movieModel->update((int)($_POST['id'] ?? 0), $clean, $genreIds, $actorIds, $directorIds);
                        Helper::setFlash('success', __('admin_movie_updated'));
                    }
                } elseif ($action === 'delete') {
                    $movieModel->delete((int)($_POST['id'] ?? 0));
                    Helper::setFlash('success', __('admin_movie_deleted'));
                }
            } catch (RuntimeException $e) {
                if ($uploaded !== null) Upload::deleteLocal($uploaded, 'posters');
                Helper::setFlash('danger', $e->getMessage());
            } catch (PDOException $e) {
                if ($uploaded !== null) Upload::deleteLocal($uploaded, 'posters');
                error_log('[admin movies] ' . $e->getMessage());
                Helper::setFlash('danger', __('admin_db_error'));
            }
            $this->redirect('index.php?c=admin&a=movies');
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $genreId = !empty($_GET['genre_id']) ? (int)$_GET['genre_id'] : null;
        $status = trim($_GET['status'] ?? '');

        $movies = $movieModel->attachRelations($movieModel->getAll($keyword, $genreId, $status, false));
        $meta = new MovieMeta();

        $this->view('admin/movies', [
            'pageTitle' => 'Quản Lý Phim - CineBook Admin',
            'movies' => $movies,
            'genres' => $movieModel->getAllGenres(),
            'languages' => $movieModel->getLanguages(),
            'people' => $meta->getPeople(),
            'filterKeyword' => $keyword,
            'filterGenreId' => $genreId,
            'filterStatus' => $status
        ]);
    }

    public function movie_meta(): void {
        $meta = new MovieMeta();
        $tab = $_GET['tab'] ?? 'genres';
        $roles = ['actors' => 'actor', 'directors' => 'director'];
        if (!in_array($tab, ['genres', 'languages', 'actors', 'directors'], true)) {
            $tab = 'genres';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $tab = $_POST['entity'] ?? $tab;
            $action = $_POST['action'] ?? '';
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');

            $methods = [
                'genres'    => ['create' => 'createGenre',    'update' => 'updateGenre',    'delete' => 'deleteGenre'],
                'languages' => ['create' => 'createLanguage', 'update' => 'updateLanguage', 'delete' => 'deleteLanguage'],
                'actors'    => ['create' => 'createPerson',   'update' => 'updatePerson',   'delete' => 'deletePerson'],
                'directors' => ['create' => 'createPerson',   'update' => 'updatePerson',   'delete' => 'deletePerson'],
            ];

            if (isset($methods[$tab][$action])) {
                $fn = $methods[$tab][$action];
                $role = isset($roles[$tab]) ? [$roles[$tab]] : [];
                $result = $action === 'create' ? $meta->$fn($name, ...$role)
                        : ($action === 'update' ? $meta->$fn($id, $name) : $meta->$fn($id, ...$role));

                $messages = [
                    'ok'        => ['success', __($action === 'create' ? 'meta_created' : ($action === 'delete' ? 'meta_deleted' : 'meta_updated'))],
                    'empty'     => ['danger', __('meta_name_required')],
                    'duplicate' => ['danger', __('meta_duplicate')],
                    'in_use'    => ['danger', __('meta_in_use')],
                ];
                [$type, $msg] = $messages[$result] ?? $messages['ok'];
                Helper::setFlash($type, $msg);
            }
            $this->redirect('index.php?c=admin&a=movie_meta&tab=' . urlencode($tab));
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $this->view('admin/movie_meta', [
            'pageTitle' => __('meta_page_title') . ' - CineBook Admin',
            'tab' => $tab,
            'genres' => $meta->getGenres(),
            'languages' => $meta->getLanguages(),
            'people' => isset($roles[$tab]) ? $meta->getPeople($keyword, $roles[$tab]) : [],
            'keyword' => $keyword,
        ]);
    }

    public function theaters(): void {
        $theaterModel = new Theater();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'create_city') {
                $cityName = trim($_POST['city_name'] ?? '');
                if (!empty($cityName)) {
                    $theaterModel->createCity($cityName);
                    Helper::setFlash('success', __('admin_theater_city_created', ['name' => $cityName]));
                } else {
                    Helper::setFlash('danger', __('admin_theater_city_required'));
                }
            } elseif ($action === 'create_theater') {
                $cityName = trim($_POST['city_name'] ?? '');
                $cityId = !empty($_POST['city_id']) ? (int)$_POST['city_id'] : null;

                if (!empty($cityName)) {
                    $cityId = $theaterModel->createCity($cityName);
                }

                if (!$cityId) {
                    Helper::setFlash('danger', __('admin_theater_city_select'));
                    $this->redirect('index.php?c=admin&a=theaters');
                    return;
                }

                $theaterModel->createTheater($cityId, $_POST['name'], $_POST['address'], $_POST['phone']);
                Helper::setFlash('success', __('admin_theater_created'));
            } elseif ($action === 'update_theater') {
                $cityName = trim($_POST['city_name'] ?? '');
                $cityId = !empty($_POST['city_id']) ? (int)$_POST['city_id'] : null;

                if (!empty($cityName)) {
                    $cityId = $theaterModel->createCity($cityName);
                }

                $theaterModel->updateTheater((int)$_POST['id'], $cityId, $_POST['name'], $_POST['address'], $_POST['phone']);
                Helper::setFlash('success', __('admin_theater_updated'));
            } elseif ($action === 'create_room') {
                $theaterId = (int)$_POST['theater_id'];
                $theater = $theaterModel->getById($theaterId);
                $theaterName = $theater ? $theater['name'] : "#$theaterId";
                $theaterModel->createRoom($theaterId, $_POST['name'], $_POST['screen_type']);
                Helper::setFlash('success', __('admin_room_created', ['room' => $_POST['name'], 'theater' => $theaterName]));
            } elseif ($action === 'delete_room') {
                $roomId = (int)($_POST['room_id'] ?? $_POST['id'] ?? 0);
                if ($roomId > 0) {
                    $delRes = $theaterModel->deleteRoom($roomId);
                    if ($delRes['success']) {
                        Helper::setFlash('success', $delRes['message']);
                    } else {
                        Helper::setFlash('danger', $delRes['message']);
                    }
                } else {
                    Helper::setFlash('danger', __('admin_room_invalid_id'));
                }
            } elseif ($action === 'delete_theater') {
                $theaterModel->deleteTheater((int)$_POST['id']);
                Helper::setFlash('success', __('admin_theater_deleted'));
            }
            $this->redirect('index.php?c=admin&a=theaters');
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $cityId = !empty($_GET['city_id']) ? (int)$_GET['city_id'] : null;

        $theaters = $theaterModel->getAll($keyword, $cityId);
        $cities = $theaterModel->getCities();

        $this->view('admin/theaters', [
            'pageTitle' => 'Quản Lý Cụm Rạp & Phòng Chiếu - CineBook Admin',
            'theaters' => $theaters,
            'cities' => $cities,
            'filterKeyword' => $keyword,
            'filterCityId' => $cityId
        ]);
    }

    public function showtimes(): void {
        $showtimeModel = new Showtime();
        $movieModel = new Movie();
        $theaterModel = new Theater();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? 'create';
            if ($action === 'create') {
                $movieId = (int)$_POST['movie_id'];
                $roomId = (int)$_POST['room_id'];
                $rawShowDate = trim($_POST['show_date'] ?? '');
                if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawShowDate, $m)) {
                    $showDate = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
                } else {
                    $showDate = $rawShowDate;
                }
                $startTime = $_POST['start_time'];
                $endTime = $_POST['end_time'];
                $baseGold = (float)($_POST['base_price'] ?? 85000);

                try {
                    [$showDate, $startTime, $endTime] = $showtimeModel->validateSchedule($movieId, $roomId, $showDate, $startTime, $endTime);
                } catch (RuntimeException $e) {
                    Helper::setFlash('danger', $e->getMessage());
                    $this->redirect('index.php?c=admin&a=showtimes');
                    return;
                }

                $showtimeModel->createShowtime($movieId, $roomId, $showDate, $startTime, $endTime, $baseGold);
                Helper::setFlash('success', __('admin_showtime_created'));
            } elseif ($action === 'update') {
                $id = (int)$_POST['id'];
                $movieId = (int)$_POST['movie_id'];
                $roomId = (int)$_POST['room_id'];
                $rawShowDate = trim($_POST['show_date'] ?? '');
                if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $rawShowDate, $m)) {
                    $showDate = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
                } else {
                    $showDate = $rawShowDate;
                }
                $startTime = $_POST['start_time'];
                $endTime = $_POST['end_time'];
                $baseGold = (float)($_POST['base_price'] ?? 85000);

                try {
                    [$showDate, $startTime, $endTime] = $showtimeModel->validateSchedule($movieId, $roomId, $showDate, $startTime, $endTime, $id);
                } catch (RuntimeException $e) {
                    Helper::setFlash('danger', $e->getMessage());
                    $this->redirect('index.php?c=admin&a=showtimes');
                    return;
                }

                $showtimeModel->updateShowtime($id, $movieId, $roomId, $showDate, $startTime, $endTime, $baseGold);
                Helper::setFlash('success', __('admin_showtime_updated'));
            } elseif ($action === 'delete') {
                $showtimeModel->deleteShowtime((int)$_POST['id']);
                Helper::setFlash('success', __('admin_showtime_deleted'));
            }
            $this->redirect('index.php?c=admin&a=showtimes');
        }

        $filterMovieId = !empty($_GET['movie_id']) ? (int)$_GET['movie_id'] : null;
        $filterTheaterId = !empty($_GET['theater_id']) ? (int)$_GET['theater_id'] : null;
        $filterShowDate = trim($_GET['show_date'] ?? '');

        $showtimes = $showtimeModel->getAll(100, $filterMovieId, $filterTheaterId, $filterShowDate);
        $movies = $movieModel->getAll();
        $theaters = $theaterModel->getAll();

        $rooms = [];
        foreach ($theaters as $t) {
            $tRooms = $theaterModel->getRooms($t['id']);
            foreach ($tRooms as $r) {
                $r['theater_name'] = $t['name'];
                $rooms[] = $r;
            }
        }

        $this->view('admin/showtimes', [
            'pageTitle' => 'Quản Lý Suất Chiếu & Giá Động - CineBook Admin',
            'showtimes' => $showtimes,
            'movies' => $movies,
            'theaters' => $theaters,
            'rooms' => $rooms,
            'filterMovieId' => $filterMovieId,
            'filterTheaterId' => $filterTheaterId,
            'filterShowDate' => $filterShowDate
        ]);
    }

    public function pricing(): void {
        $showtimeModel = new Showtime();
        $simDate = $_GET['sim_date'] ?? date('Y-m-d');
        $simTime = $_GET['sim_time'] ?? '19:30';
        $baseGold = (float)($_GET['base_gold'] ?? 85000);

        $calc = $showtimeModel->calculateDynamicPricing($simDate, $simTime, $baseGold);

        $this->view('admin/pricing', [
            'pageTitle' => 'Cơ Chế Định Giá Vé Động - CineBook Admin',
            'simDate' => $simDate,
            'simTime' => $simTime,
            'baseGold' => $baseGold,
            'calc' => $calc
        ]);
    }

    public function food(): void {
        $foodModel = new Food();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? 'create';
            if ($action === 'create') {
                $foodModel->create($_POST['name'], $_POST['category'], $_POST['description'] ?? '', (float)$_POST['price'], $_POST['image_url'] ?? '');
                Helper::setFlash('success', __('admin_food_created'));
            } elseif ($action === 'update') {
                $foodModel->update((int)$_POST['id'], $_POST['name'], $_POST['category'], $_POST['description'] ?? '', (float)$_POST['price'], $_POST['image_url'] ?? '', isset($_POST['is_active']));
                Helper::setFlash('success', __('admin_food_updated'));
            } elseif ($action === 'delete') {
                $foodModel->delete((int)$_POST['id']);
                Helper::setFlash('success', __('admin_food_deleted'));
            }
            $this->redirect('index.php?c=admin&a=food');
        }

        $filterKeyword = trim($_GET['keyword'] ?? '');
        $filterCategory = trim($_GET['category'] ?? '');
        $filterIsActive = isset($_GET['is_active']) && $_GET['is_active'] !== '' ? (int)$_GET['is_active'] : null;

        $foods = $foodModel->getAll($filterKeyword, $filterCategory, $filterIsActive);

        $this->view('admin/food', [
            'pageTitle' => 'Quản Lý Combo Bắp Nước (F&B) - CineBook Admin',
            'foods' => $foods,
            'filterKeyword' => $filterKeyword,
            'filterCategory' => $filterCategory,
            'filterIsActive' => $filterIsActive
        ]);
    }

    public function reviews(): void {
        $reviewModel = new Review();

        if (isset($_GET['approve'])) {
            $reviewModel->updateStatus((int)$_GET['approve'], 'approved');
            Helper::setFlash('success', __('admin_review_approved'));
            $this->redirect('index.php?c=admin&a=reviews');
        }

        if (isset($_GET['reject'])) {
            $reviewModel->updateStatus((int)$_GET['reject'], 'rejected');
            Helper::setFlash('warning', __('admin_review_rejected'));
            $this->redirect('index.php?c=admin&a=reviews');
        }

        if (isset($_GET['delete'])) {
            $reviewModel->delete((int)$_GET['delete']);
            Helper::setFlash('danger', __('admin_review_deleted'));
            $this->redirect('index.php?c=admin&a=reviews');
        }

        $filterKeyword = trim($_GET['keyword'] ?? '');
        $filterStatus = trim($_GET['status'] ?? '');

        $reviews = $reviewModel->getAllForAdmin($filterKeyword, $filterStatus);

        $this->view('admin/reviews', [
            'pageTitle' => 'Kiểm Duyệt Đánh Giá Phim - CineBook Admin',
            'reviews' => $reviews,
            'filterKeyword' => $filterKeyword,
            'filterStatus' => $filterStatus
        ]);
    }

    public function reports(): void {
        $reportModel = new Report();
        $period = $_GET['period'] ?? 'daily';

        $periodRevenue = $reportModel->getRevenueByPeriod($period);
        $theaterRevenue = $reportModel->getRevenueByTheater();
        $topMovies = $reportModel->getTopMovies();

        $this->view('admin/reports', [
            'pageTitle' => 'Báo Cáo Doanh Thu & Thống Kê - CineBook Admin',
            'period' => $period,
            'periodRevenue' => $periodRevenue,
            'theaterRevenue' => $theaterRevenue,
            'topMovies' => $topMovies
        ]);
    }

    public function exportCsv(): void {
        $reportModel = new Report();
        $bookings = $reportModel->getAllBookingsForExport();

        $filename = 'CineBook_BaoCaoDoanhThu_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, [
            'Mã Đơn Hàng',
            'Ngày Giờ Đặt',
            'Tên Khách Hàng',
            'Số Điện Thoại',
            'Email',
            'Tên Phim',
            'Cụm Rạp',
            'Phòng Chiếu',
            'Ngày Chiếu',
            'Giờ Chiếu',
            'Số Lượng Vé',
            'Tiền Vé (VNĐ)',
            'Tiền Bắp Nước F&B (VNĐ)',
            'Giảm Giá Voucher (VNĐ)',
            'Giảm Giá Điểm (VNĐ)',
            'Tổng Thanh Toán (VNĐ)',
            'Phương Thức Thanh Toán',
            'Trạng Thái Đơn Hàng'
        ]);

        foreach ($bookings as $b) {
            $statusText = match($b['booking_status']) {
                'confirmed' => 'Đã xác nhận / Thành công',
                'cancelled' => 'Đã hủy',
                'expired' => 'Hết hạn',
                default => 'Đang chờ'
            };

            fputcsv($output, [
                $b['booking_code'],
                $b['created_at'],
                $b['customer_name'],
                $b['customer_phone'],
                $b['customer_email'],
                $b['movie_title'],
                $b['theater_name'],
                $b['room_name'],
                $b['show_date'],
                $b['start_time'],
                $b['ticket_count'],
                (float)$b['ticket_subtotal'],
                (float)$b['food_subtotal'],
                (float)$b['discount_amount'],
                (float)$b['points_discount'],
                (float)$b['total_amount'],
                $b['payment_method'],
                $statusText
            ]);
        }

        fclose($output);
        exit;
    }

    public function room_seats(): void {
        $theaterModel = new Theater();
        $roomId = (int)($_GET['id'] ?? 0);

        if ($roomId <= 0) {
            Helper::setFlash('danger', 'Mã phòng chiếu không hợp lệ!');
            $this->redirect('index.php?c=admin&a=theaters');
            return;
        }

        $room = $theaterModel->getRoomById($roomId);
        if (!$room) {
            Helper::setFlash('danger', 'Phòng chiếu không tồn tại!');
            $this->redirect('index.php?c=admin&a=theaters');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'add_seat') {
                $typeId = (int)($_POST['seat_type_id'] ?? 1);
                $row = strtoupper(trim($_POST['seat_row'] ?? ''));
                $num = (int)($_POST['seat_number'] ?? 1);
                $code = strtoupper(trim($_POST['seat_code'] ?? ($row . $num)));
                $status = $_POST['status'] ?? 'active';
                try {
                    $theaterModel->addSeat($roomId, $typeId, $row, $num, $code, $status);
                    Helper::setFlash('success', "Đã thêm ghế {$code} thành công!");
                } catch (Exception $e) {
                    Helper::setFlash('danger', $e->getMessage());
                }

            } elseif ($action === 'bulk_add') {
                $typeId = (int)($_POST['seat_type_id'] ?? 1);
                $row = strtoupper(trim($_POST['seat_row'] ?? ''));
                $startNum = (int)($_POST['start_number'] ?? 1);
                $count = min((int)($_POST['seat_count'] ?? 1), 50);
                $status = $_POST['status'] ?? 'active';
                if (!empty($row) && $count > 0) {
                    $result = $theaterModel->bulkAddSeats($roomId, $typeId, $row, $startNum, $count, $status);
                    $msg = "Đã thêm {$result['added']} ghế hàng {$row}.";
                    if (!empty($result['skipped'])) {
                        $msg .= ' Bỏ qua (trùng mã): ' . implode(', ', $result['skipped']) . '.';
                    }
                    Helper::setFlash($result['added'] > 0 ? 'success' : 'warning', $msg);
                } else {
                    Helper::setFlash('danger', 'Vui lòng nhập tên hàng và số lượng ghế hợp lệ!');
                }

            } elseif ($action === 'update_status') {
                $seatId = (int)($_POST['seat_id'] ?? 0);
                $status = $_POST['status'] ?? 'active';
                if ($seatId > 0) {
                    $ok = $theaterModel->updateSeatStatus($seatId, $status);
                    Helper::setFlash($ok ? 'success' : 'danger', $ok ? "Đã cập nhật trạng thái ghế!" : "Trạng thái không hợp lệ!");
                }

            } elseif ($action === 'update_type') {
                $seatId = (int)($_POST['seat_id'] ?? 0);
                $typeId = (int)($_POST['seat_type_id'] ?? 1);
                if ($seatId > 0) {
                    $theaterModel->updateSeatType($seatId, $typeId);
                    Helper::setFlash('success', 'Đã cập nhật loại ghế!');
                }

            } elseif ($action === 'delete_seat') {
                $seatId = (int)($_POST['seat_id'] ?? 0);
                if ($seatId > 0) {
                    $res = $theaterModel->deleteSeat($seatId);
                    Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
                }

            } elseif ($action === 'delete_row') {
                $row = strtoupper(trim($_POST['seat_row'] ?? ''));
                if (!empty($row)) {
                    $res = $theaterModel->deleteAllSeatsInRow($roomId, $row);
                    Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
                }
            }

            $this->redirect("index.php?c=admin&a=room_seats&id={$roomId}");
            return;
        }

        $seats = $theaterModel->getSeatsByRoom($roomId);
        $seatTypes = $theaterModel->getSeatTypes();

        $seatsByRow = [];
        foreach ($seats as $s) {
            $seatsByRow[$s['seat_row']][] = $s;
        }
        ksort($seatsByRow);

        $this->view('admin/room_seats', [
            'pageTitle' => "Quản Lý Ghế: {$room['name']} - CineBook Admin",
            'room' => $room,
            'seats' => $seats,
            'seatsByRow' => $seatsByRow,
            'seatTypes' => $seatTypes,
            'totalSeats' => count($seats),
            'activeSeats' => count(array_filter($seats, fn($s) => ($s['status'] ?? 'active') === 'active')),
            'maintenanceSeats' => count(array_filter($seats, fn($s) => ($s['status'] ?? '') === 'maintenance')),
            'brokenSeats' => count(array_filter($seats, fn($s) => ($s['status'] ?? '') === 'broken')),
        ]);
    }

    public function admins(): void {
        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';
            $currentUserId = (int)(Helper::currentUser()['id'] ?? 0);

            if ($action === 'create_admin') {
                $fullName = trim($_POST['full_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                $password = $_POST['password'] ?? '';

                if (empty($fullName) || empty($email) || empty($password)) {
                    Helper::setFlash('danger', 'Vui lòng điền đầy đủ Họ Tên, Email và Mật khẩu!');
                } elseif (strlen($password) < 6) {
                    Helper::setFlash('danger', 'Mật khẩu phải có ít nhất 6 ký tự!');
                } else {
                    $res = $userModel->createAdmin($fullName, $email, $phone, $password);
                    Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
                }

            } elseif ($action === 'delete_admin') {
                $adminId = (int)($_POST['admin_id'] ?? 0);
                $res = $userModel->deleteAdmin($adminId, $currentUserId);
                $flashType = $res['success'] ? 'success' : (($res['action'] ?? '') === 'disabled' ? 'warning' : 'danger');
                Helper::setFlash($flashType, $res['message']);
            } elseif ($action === 'toggle_admin') {
                $adminId = (int)($_POST['admin_id'] ?? 0);
                $res = $userModel->toggleAdminStatus($adminId, $currentUserId);
                Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
            }

            $this->redirect('index.php?c=admin&a=admins');
            return;
        }

        $admins = $userModel->getAdmins();
        $currentUserId = (int)(Helper::currentUser()['id'] ?? 0);

        $this->view('admin/admins', [
            'pageTitle' => 'Quản Lý Quản Trị Viên - CineBook Admin',
            'admins' => $admins,
            'currentUserId' => $currentUserId,
        ]);
    }

    public function customers(): void {
        $userModel = new User();

        $keyword = trim($_GET['keyword'] ?? '');
        $tier = trim($_GET['tier'] ?? '');

        $customers = $userModel->getCustomersWithStats($keyword, $tier);

        foreach ($customers as &$c) {
            $c['monthly_stats'] = $userModel->getCustomerMonthlyStats((int)$c['id']);
            $c['booking_history'] = $userModel->getCustomerBookings((int)$c['id']);
        }
        unset($c);

        $totalCustomers = count($customers);
        $totalCustomerRevenue = 0.0;
        foreach ($customers as $c) {
            $totalCustomerRevenue += (float)$c['total_spent'];
        }

        $this->view('admin/customers', [
            'pageTitle' => 'Quản Lý Khách Hàng & Doanh Thu - CineBook Admin',
            'customers' => $customers,
            'totalCustomers' => $totalCustomers,
            'totalCustomerRevenue' => $totalCustomerRevenue,
            'filterKeyword' => $keyword,
            'filterTier' => $tier
        ]);
    }

    public function promotions(): void {
        $promoModel = new Promotion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';
            $uploaded = null;

            try {
                if ($action === 'create') {

                    $data = $promoModel->validateInput($_POST);

                    $uploaded = Upload::image('banner_file', 'banners', 'promo');
                    $data['banner_url'] = $uploaded;

                    $id = $promoModel->create($data);
                    $sent = $promoModel->publishIfNeeded($id);
                    $msg = __('admin_promo_created');
                    if ($sent > 0) $msg .= ' ' . __('admin_promo_notified', ['count' => $sent]);
                    Helper::setFlash('success', $msg);

                } elseif ($action === 'update') {
                    $id = (int)($_POST['id'] ?? 0);
                    $existing = $promoModel->getById($id);
                    if (!$existing) {
                        throw new RuntimeException(__('admin_promo_not_found'));
                    }
                    $data = $promoModel->validateInput($_POST, $id);
                    $uploaded = Upload::image('banner_file', 'banners', 'promo');
                    if ($uploaded !== null) {
                        $data['banner_url'] = $uploaded;
                    } elseif (!empty($_POST['remove_banner'])) {
                        $data['banner_url'] = null;
                    } else {
                        $data['banner_url'] = $existing['banner_url'] ?? null;
                    }
                    $promoModel->update($id, $data);
                    if (($existing['banner_url'] ?? null) !== $data['banner_url']) {
                        Upload::deleteLocal($existing['banner_url'] ?? null, 'banners');
                    }
                    $sent = $promoModel->publishIfNeeded($id);
                    $msg = __('admin_promo_updated');
                    if ($sent > 0) $msg .= ' ' . __('admin_promo_notified', ['count' => $sent]);
                    Helper::setFlash('success', $msg);

                } elseif ($action === 'delete') {
                    $promoModel->delete((int)($_POST['id'] ?? 0));
                    Helper::setFlash('success', __('admin_promo_deleted'));

                } elseif ($action === 'toggle') {
                    $id = (int)($_POST['id'] ?? 0);
                    $isActive = !empty($_POST['is_active']) ? 1 : 0;
                    $promoModel->setActive($id, $isActive);
                    $msg = $isActive ? __('admin_promo_activated') : __('admin_promo_deactivated');
                    if ($isActive) {
                        $sent = $promoModel->publishIfNeeded($id);
                        if ($sent > 0) $msg .= ' ' . __('admin_promo_notified', ['count' => $sent]);
                    }
                    Helper::setFlash('success', $msg);
                }
            } catch (RuntimeException $e) {
                if ($uploaded !== null) Upload::deleteLocal($uploaded, 'banners');
                Helper::setFlash('danger', $e->getMessage());
            } catch (PDOException $e) {
                if ($uploaded !== null) Upload::deleteLocal($uploaded, 'banners');
                error_log('[admin promotions] ' . $e->getMessage());
                Helper::setFlash('danger', __('admin_db_error'));
            }

            $this->redirect('index.php?c=admin&a=promotions');
            return;
        }

        $promos = $promoModel->getAll();

        $this->view('admin/promotions', [
            'pageTitle' => __('admin_promo_page_title') . ' - CineBook Admin',
            'promos'    => $promos,
        ]);
    }
}

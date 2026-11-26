<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/Review.php';

class UserController extends Controller {
    public function bookings(): void {
        $this->requireLogin();
        $bookingModel = new Booking();
        $reviewModel = new Review();
        $userId = Helper::currentUser()['id'];

        $bookings = $bookingModel->getUserBookings($userId);
        $reviewedMovies = $reviewModel->getReviewedMovieIdsByUser($userId);

        $now = date('Y-m-d H:i:s');
        $nowTs = time();
        $upcoming = [];
        $past = [];

        foreach ($bookings as $b) {
            $showDateTime = $b['show_date'] . ' ' . $b['start_time'];
            $startTs = strtotime($showDateTime);
            $endTs = strtotime($b['show_date'] . ' ' . $b['end_time']);
            if ($endTs <= $startTs) {
                $endTs = strtotime('+1 day', $endTs);
            }

            $b['can_review'] = ($b['status'] === 'confirmed' && $endTs <= $nowTs);
            $b['has_reviewed'] = !empty($reviewedMovies[(int)$b['movie_id']]);

            if ($showDateTime >= $now) {
                $upcoming[] = $b;
            } else {
                $past[] = $b;
            }
        }

        $this->view('user/bookings', [
            'pageTitle' => 'Vé Của Tôi - CineBook',
            'upcomingBookings' => $upcoming,
            'pastBookings' => $past
        ]);
    }

    public function cancelBooking(): void {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            $userId = Helper::currentUser()['id'];
            $isAdmin = Helper::isAdmin();

            $bookingModel = new Booking();
            $result = $bookingModel->cancelBooking($bookingId, $userId, $isAdmin);

            if ($result['success']) {
                Helper::setFlash('success', $result['message']);
            } else {
                Helper::setFlash('danger', $result['message']);
            }

            $this->redirect('index.php?c=user&a=bookings');
        } else {
            $this->redirect('index.php?c=user&a=bookings');
        }
    }

    public function points(): void {
        $this->requireLogin();
        $userModel = new User();
        $userId = Helper::currentUser()['id'];

        $user = $userModel->findById($userId);
        $transactions = $userModel->getPointTransactions($userId);

        $appConfig = require __DIR__ . '/../config/app.php';

        $this->view('user/points', [
            'pageTitle' => 'Điểm Tích Lũy Thành Viên - CineBook',
            'user' => $user,
            'transactions' => $transactions,
            'membership' => $appConfig['membership']
        ]);
    }

    public function notifications(): void {
        $this->requireLogin();
        $notiModel = new Notification();
        $bookingModel = new Booking();
        $userId = Helper::currentUser()['id'];

        if (isset($_GET['mark_read'])) {
            $id = (int)$_GET['mark_read'];
            $notiModel->markAsRead($id, $userId);
            $this->redirect('index.php?c=user&a=notifications');
        }

        if (isset($_GET['mark_all_read'])) {
            $notiModel->markAllAsRead($userId);
            Helper::setFlash('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
            $this->redirect('index.php?c=user&a=notifications');
        }

        if (isset($_GET['delete'])) {
            $id = (int)$_GET['delete'];
            $notiModel->delete($id, $userId);
            Helper::setFlash('success', 'Đã xóa thông báo thành công.');
            $this->redirect('index.php?c=user&a=notifications');
        }

        if (isset($_GET['delete_all'])) {
            $notiModel->deleteAll($userId);
            Helper::setFlash('success', 'Đã xóa toàn bộ thông báo.');
            $this->redirect('index.php?c=user&a=notifications');
        }

        $notifications = $notiModel->getByUser($userId);

        foreach ($notifications as &$noti) {
            $booking = null;

            if (preg_match('/\b(BK[A-Za-z0-9]+|CB[A-Za-z0-9]+)\b/i', $noti['message'], $matches)) {
                $code = trim($matches[1]);
                $booking = $bookingModel->getByBookingCode($code);
            }

            if (!$booking && $noti['type'] === 'booking_success') {
                $userBookings = $bookingModel->getUserBookings($userId);
                if (!empty($userBookings)) {
                    $booking = $bookingModel->getById((int)$userBookings[0]['id']);
                }
            }

            if ($booking) {
                $booking['tickets'] = $bookingModel->getBookingTickets((int)$booking['id']);
                $booking['food'] = $bookingModel->getBookingFood((int)$booking['id']);
            }
            $noti['booking'] = $booking;
        }
        unset($noti);

        $this->view('user/notifications', [
            'pageTitle' => 'Thông Báo Của Tôi - CineBook',
            'notifications' => $notifications
        ]);
    }
}

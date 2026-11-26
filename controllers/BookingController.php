<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Showtime.php';
require_once __DIR__ . '/../models/Seat.php';
require_once __DIR__ . '/../models/Food.php';
require_once __DIR__ . '/../models/Promotion.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/User.php';

class BookingController extends Controller {

    public function seats(): void {
        $showtimeId = (int)($_GET['showtime_id'] ?? 0);
        if (!$showtimeId) {
            $this->redirect('index.php?c=movie&a=index');
        }

        $showtimeModel = new Showtime();
        $seatModel = new Seat();

        $showtime = $showtimeModel->getById($showtimeId);
        if (!$showtime) {
            Helper::setFlash('danger', 'Suất chiếu không tồn tại.');
            $this->redirect('index.php?c=movie&a=index');
            return;
        }

        if (Helper::isShowtimeExpired($showtime['show_date'], $showtime['start_time'])) {
            Helper::setFlash('danger', 'Suất chiếu lúc ' . Helper::formatTime($showtime['start_time']) . ' ngày ' . Helper::formatDate($showtime['show_date']) . ' đã bắt đầu hoặc qua giờ chiếu. Quý khách vui lòng chọn suất chiếu khác!');
            $this->redirect('index.php?c=movie&a=detail&id=' . ($showtime['movie_id'] ?? '') . '#showtimeSection');
            return;
        }

        $sessionId = Helper::getSessionId();
        $seats = $seatModel->getSeatsForShowtime($showtimeId, (int)$showtime['room_id'], $sessionId);
        $pricing = $showtimeModel->getPricing($showtimeId);

        $this->view('booking/seats', [
            'pageTitle' => 'Chọn Ghế - ' . $showtime['movie_title'],
            'showtime' => $showtime,
            'seats' => $seats,
            'pricing' => $pricing
        ]);
    }

    public function food(): void {
        $seatModel = new Seat();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $showtimeId = (int)($_POST['showtime_id'] ?? 0);
            $selectedSeats = $_POST['selected_seats'] ?? [];

            if (is_string($selectedSeats)) {
                $selectedSeats = json_decode($selectedSeats, true) ?: [];
            }

            if (empty($selectedSeats) || !$showtimeId) {
                Helper::setFlash('warning', 'Vui lòng chọn ít nhất 1 ghế để tiếp tục.');
                $this->redirect("index.php?c=booking&a=seats&showtime_id=$showtimeId");
                return;
            }

            $showtimeModel = new Showtime();
            $showtime = $showtimeModel->getById($showtimeId);
            if (!$showtime || Helper::isShowtimeExpired($showtime['show_date'], $showtime['start_time'])) {
                Helper::setFlash('danger', 'Suất chiếu này đã bắt đầu hoặc qua giờ chiếu. Vui lòng chọn suất chiếu khác!');
                $this->redirect('index.php?c=movie&a=detail&id=' . ($showtime['movie_id'] ?? ''));
                return;
            }

            $userId = Helper::currentUser()['id'] ?? null;
            $sessionId = Helper::getSessionId();
            $holdRes = $seatModel->holdSeats($showtimeId, array_keys($selectedSeats), $userId, $sessionId, 10);

            if (!$holdRes['success']) {
                Helper::setFlash('danger', $holdRes['message']);
                $this->redirect("index.php?c=booking&a=seats&showtime_id=$showtimeId");
                return;
            }

            $_SESSION['checkout_booking'] = [
                'showtime_id' => $showtimeId,
                'seats' => $selectedSeats,
                'hold_expires_at' => $holdRes['expires_at'],
                'remaining_seconds' => $holdRes['remaining_seconds']
            ];
        }

        if (empty($_SESSION['checkout_booking'])) {
            $this->redirect('index.php?c=movie&a=index');
        }

        $showtimeModel = new Showtime();
        $foodModel = new Food();

        $showtime = $showtimeModel->getById($_SESSION['checkout_booking']['showtime_id']);
        $foods = $foodModel->getActive();

        $this->view('booking/food', [
            'pageTitle' => 'Chọn Bắp & Nước - ' . $showtime['movie_title'],
            'showtime' => $showtime,
            'foods' => $foods,
            'selectedSeats' => $_SESSION['checkout_booking']['seats'],
            'holdExpiresAt' => $_SESSION['checkout_booking']['hold_expires_at'] ?? null
        ]);
    }

    public function checkout(): void {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $foodQuantities = $_POST['food_qty'] ?? [];
            $foodModel = new Food();
            $allFood = $foodModel->getActive();
            $foodMap = [];
            foreach ($allFood as $f) {
                $foodMap[$f['id']] = $f;
            }

            $selectedFood = [];
            foreach ($foodQuantities as $fId => $qty) {
                $qty = (int)$qty;
                if ($qty > 0 && isset($foodMap[$fId])) {
                    $selectedFood[$fId] = [
                        'name' => $foodMap[$fId]['name'],
                        'price' => (float)$foodMap[$fId]['price'],
                        'qty' => $qty
                    ];
                }
            }
            $_SESSION['checkout_booking']['food'] = $selectedFood;
        }

        if (empty($_SESSION['checkout_booking']) || empty($_SESSION['checkout_booking']['seats'])) {
            $this->redirect('index.php?c=movie&a=index');
            return;
        }

        if (!Helper::isLoggedIn()) {
            $_SESSION['redirect_after_login'] = 'index.php?c=booking&a=checkout';
            Helper::setFlash('info', 'Thông tin suất chiếu, ghế ngồi và bắp nước của bạn đã được lưu lại an toàn! Vui lòng đăng nhập hoặc tạo tài khoản để hoàn tất thanh toán.');
            $this->redirect('index.php?c=auth&a=login');
            return;
        }

        if (!empty($_SESSION['checkout_booking']['hold_expires_at'])) {
            if (strtotime($_SESSION['checkout_booking']['hold_expires_at']) < time()) {
                unset($_SESSION['checkout_booking']);
                Helper::setFlash('danger', 'Thời gian giữ ghế tạm thời (10 phút) đã hết hạn. Vui lòng chọn lại ghế!');
                $this->redirect('index.php?c=movie&a=index');
                return;
            }
        }

        $showtimeModel = new Showtime();
        $userModel = new User();

        $showtime = $showtimeModel->getById($_SESSION['checkout_booking']['showtime_id']);
        $user = $userModel->findById(Helper::currentUser()['id']);

        $seats = $_SESSION['checkout_booking']['seats'];
        $food = $_SESSION['checkout_booking']['food'] ?? [];

        $ticketTotal = 0.0;
        foreach ($seats as $s) {
            $ticketTotal += (float)$s['price'];
        }

        $foodTotal = 0.0;
        foreach ($food as $f) {
            $foodTotal += (float)$f['price'] * (int)$f['qty'];
        }

        $grandTotal = $ticketTotal + $foodTotal;

        $tempOrderCode = 'CB' . date('ymd') . strtoupper(substr(md5(uniqid()), 0, 5));
        $_SESSION['checkout_booking']['temp_order_code'] = $tempOrderCode;

        $promoModel = new Promotion();
        $activePromos = $promoModel->getActive();

        $this->view('booking/checkout', [
            'pageTitle' => 'Xác nhận Đặt Vé & Thanh Toán',
            'showtime' => $showtime,
            'seats' => $seats,
            'food' => $food,
            'ticketTotal' => $ticketTotal,
            'foodTotal' => $foodTotal,
            'grandTotal' => $grandTotal,
            'user' => $user,
            'tempOrderCode' => $tempOrderCode,
            'activePromos' => $activePromos,
            'holdExpiresAt' => $_SESSION['checkout_booking']['hold_expires_at'] ?? null
        ]);
    }

    public function process(): void {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['checkout_booking'])) {
            $this->redirect('index.php');
        }

        $this->validateCsrf();

        $showtimeId = (int)$_SESSION['checkout_booking']['showtime_id'];

        $showtimeModel = new Showtime();
        $showtime = $showtimeModel->getById($showtimeId);
        if (!$showtime || Helper::isShowtimeExpired($showtime['show_date'], $showtime['start_time'])) {
            unset($_SESSION['checkout_booking']);
            Helper::setFlash('danger', 'Rất tiếc! Suất chiếu này đã bắt đầu hoặc qua giờ chiếu. Giao dịch đã được hủy để bảo vệ quyền lợi của quý khách.');
            $this->redirect('index.php?c=movie&a=index');
            return;
        }

        $seats = $_SESSION['checkout_booking']['seats'];
        $food = $_SESSION['checkout_booking']['food'] ?? [];
        $paymentMethod = $_POST['payment_method'] ?? 'vietqr';

        $promoCode = trim($_POST['promo_code'] ?? '');
        $promoId = null;
        $discountAmount = 0.0;

        $ticketSubtotal = 0.0;
        $seatIdsWithPrices = [];
        foreach ($seats as $seatId => $s) {
            $seatIdsWithPrices[$seatId] = (float)$s['price'];
            $ticketSubtotal += (float)$s['price'];
        }

        $foodItems = [];
        $foodSubtotal = 0.0;
        foreach ($food as $fId => $f) {
            $foodItems[$fId] = ['qty' => (int)$f['qty'], 'price' => (float)$f['price']];
            $foodSubtotal += (int)$f['qty'] * (float)$f['price'];
        }

        $subtotal = $ticketSubtotal + $foodSubtotal;

        if (!empty($promoCode)) {
            $promoModel = new Promotion();
            $promoCheck = $promoModel->validateCode($promoCode, $subtotal);
            if ($promoCheck['valid']) {
                $promoId = (int)$promoCheck['promo']['id'];
                $discountAmount = (float)$promoCheck['discount'];
            }
        }

        $userModel = new User();
        $user = $userModel->findById(Helper::currentUser()['id']);
        $usePoints = !empty($_POST['use_points']) ? (int)$_POST['use_points'] : 0;
        $pointsUsed = 0;
        $pointsDiscount = 0.0;

        if ($usePoints > 0) {
            $availablePoints = (int)$user['reward_points'];
            $pointsToRedeem = min($usePoints, $availablePoints);
            $appConfig = require __DIR__ . '/../config/app.php';
            $pointValue = $appConfig['point_value'] ?? 1000;

            $maxDiscountAllowed = max(0, $subtotal - $discountAmount);
            $calculatedDiscount = $pointsToRedeem * $pointValue;

            if ($calculatedDiscount > $maxDiscountAllowed) {
                $pointsToRedeem = (int)ceil($maxDiscountAllowed / $pointValue);
                $calculatedDiscount = $pointsToRedeem * $pointValue;
            }

            $pointsUsed = $pointsToRedeem;
            $pointsDiscount = $calculatedDiscount;
        }

        $bookingModel = new Booking();
        $result = $bookingModel->createBooking(
            $user['id'],
            $showtimeId,
            $seatIdsWithPrices,
            $foodItems,
            $promoId,
            $discountAmount,
            $pointsUsed,
            $pointsDiscount,
            $paymentMethod
        );

        if ($result['success']) {
            unset($_SESSION['checkout_booking']);
            Helper::setFlash('success', 'Thanh toán thành công! Vé điện tử của bạn đã được xuất.');
            $this->redirect('index.php?c=booking&a=ticket&id=' . $result['booking_id']);
        } else {
            Helper::setFlash('danger', $result['message']);
            $this->redirect('index.php?c=booking&a=seats&showtime_id=' . $showtimeId);
        }
    }

    public function ticket(): void {
        $this->requireLogin();
        $bookingId = (int)($_GET['id'] ?? 0);
        if (!$bookingId) {
            $this->redirect('index.php');
        }

        $bookingModel = new Booking();
        $booking = $bookingModel->getById($bookingId);

        if (!$booking || ($booking['user_id'] != Helper::currentUser()['id'] && !Helper::isAdmin())) {
            Helper::setFlash('danger', 'Không tìm thấy vé hoặc bạn không có quyền xem vé này.');
            $this->redirect('index.php');
        }

        $tickets = $bookingModel->getBookingTickets($bookingId);
        $foods = $bookingModel->getBookingFood($bookingId);

        $this->view('booking/ticket', [
            'pageTitle' => 'Vé Điện Tử (E-Ticket) - ' . $booking['booking_code'],
            'booking' => $booking,
            'tickets' => $tickets,
            'foods' => $foods
        ]);
    }

    public function validatePromo(): void {
        $code = trim($_GET['code'] ?? '');
        $amount = (float)($_GET['amount'] ?? 0);
        $promoModel = new Promotion();
        $this->json($promoModel->validateCode($code, $amount));
    }

    public function apiSeats(): void {
        $showtimeId = (int)($_GET['showtime_id'] ?? 0);
        if (!$showtimeId) {
            $this->json(['success' => false, 'message' => 'Thiếu showtime_id'], 400);
        }

        $showtimeModel = new Showtime();
        $seatModel = new Seat();

        $showtime = $showtimeModel->getById($showtimeId);
        if (!$showtime) {
            $this->json(['success' => false, 'message' => 'Suất chiếu không tồn tại'], 404);
            return;
        }

        if (Helper::isShowtimeExpired($showtime['show_date'], $showtime['start_time'])) {
            $this->json(['success' => false, 'message' => 'Suất chiếu này đã bắt đầu hoặc qua giờ chiếu. Không thể đặt vé.'], 400);
            return;
        }

        $sessionId = Helper::getSessionId();
        $seats = $seatModel->getSeatsForShowtime($showtimeId, (int)$showtime['room_id'], $sessionId);

        $this->json([
            'success' => true,
            'showtime_id' => $showtimeId,
            'seats' => $seats
        ]);
    }
}

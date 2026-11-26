<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Invoice.php';
require_once __DIR__ . '/../models/Booking.php';

class InvoiceController extends Controller {
    public function __construct() {
        $this->requireAdmin();
    }

    public function index(): void {
        $invoiceModel = new Invoice();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';
            $bookingId = (int)($_POST['booking_id'] ?? 0);

            if ($action === 'confirm') {
                $res = $invoiceModel->confirm($bookingId);
            } elseif ($action === 'cancel') {

                $bookingModel = new Booking();
                $res = $bookingModel->cancelBooking($bookingId, (int)Helper::currentUser()['id'], true);
            } else {
                $res = ['success' => false, 'message' => __('inv_msg_invalid_action')];
            }
            Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);

            $back = $_POST['redirect'] ?? 'index.php?c=invoice&a=index';
            if (strpos($back, 'index.php?c=invoice') !== 0) {
                $back = 'index.php?c=invoice&a=index';
            }
            $this->redirect($back);
        }

        $filters = [
            'keyword'    => trim($_GET['keyword'] ?? ''),
            'status'     => in_array($_GET['status'] ?? '', ['pending', 'confirmed', 'cancelled', 'expired'], true) ? $_GET['status'] : '',
            'theater_id' => !empty($_GET['theater_id']) ? (int)$_GET['theater_id'] : '',
            'movie_id'   => !empty($_GET['movie_id']) ? (int)$_GET['movie_id'] : '',
            'date_from'  => $this->validDate($_GET['date_from'] ?? ''),
            'date_to'    => $this->validDate($_GET['date_to'] ?? ''),
        ];

        $this->view('admin/invoices', [
            'pageTitle' => __('inv_title') . ' - CineBook Admin',
            'invoices'  => $invoiceModel->getAll($filters),
            'summary'   => $invoiceModel->getSummary($filters),
            'theaters'  => $invoiceModel->getTheaterOptions(),
            'movies'    => $invoiceModel->getMovieOptions(),
            'filters'   => $filters,
        ]);
    }

    public function detail(): void {
        $bookingId = (int)($_GET['id'] ?? 0);
        $bookingModel = new Booking();
        $booking = $bookingId ? $bookingModel->getById($bookingId) : null;

        if (!$booking) {
            Helper::setFlash('danger', __('inv_msg_not_found'));
            $this->redirect('index.php?c=invoice&a=index');
            return;
        }

        $this->view('admin/invoice_detail', [
            'pageTitle' => __('inv_detail_title') . ' ' . $booking['booking_code'] . ' - CineBook Admin',
            'booking'   => $booking,
            'tickets'   => $bookingModel->getBookingTickets($bookingId),
            'foods'     => $bookingModel->getBookingFood($bookingId),
        ]);
    }

    private function validDate(string $d): string {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '';
    }
}

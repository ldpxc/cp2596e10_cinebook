<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-2" style="width: 55px; height: 55px;">
            <i class="fas fa-check fa-2x"></i>
        </div>
        <h3 class="text-white fw-bold"><?= __('ticket_success_title') ?></h3>
        <p class="text-muted"><?= __('ticket_success_desc') ?></p>
    </div>

    <div class="ticket-wrapper shadow-lg mb-4" id="printableTicket">
        <div class="ticket-notch-left"></div>
        <div class="ticket-notch-right"></div>

        <div class="ticket-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0 text-white"><i class="fas fa-film me-2"></i>CINEBOOK E-TICKET</h4>
                <span class="small opacity-75"><?= __('ticket_header_subtitle') ?></span>
            </div>
            <div class="text-end">
                <span class="small opacity-75 d-block"><?= __('booking_code_label') ?></span>
                <span class="fs-5 fw-bold text-warning font-monospace"><?= htmlspecialchars($booking['booking_code']) ?></span>
            </div>
        </div>

        <div class="ticket-body">
            <div class="row g-4 align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold text-dark mb-2"><?= htmlspecialchars($booking['movie_title']) ?></h3>
                    <div class="mb-3">
                        <span class="badge bg-danger"><?= htmlspecialchars($booking['age_rating']) ?></span>
                        <span class="badge bg-dark"><?= htmlspecialchars($booking['screen_type']) ?></span>
                        <span class="badge bg-secondary"><?= __('movie_duration_unit', ['minutes' => $booking['duration_minutes']]) ?></span>
                    </div>

                    <div class="row g-3 small text-secondary">
                        <div class="col-sm-6">
                            <strong class="d-block text-dark"><i class="fas fa-building text-danger me-1"></i><?= __('ticket_cinema_label') ?></strong>
                            <?= htmlspecialchars($booking['theater_name']) ?>
                            <div class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($booking['theater_address']) ?></div>
                        </div>
                        <div class="col-sm-6">
                            <strong class="d-block text-dark"><i class="fas fa-door-open text-danger me-1"></i><?= __('ticket_room_label') ?></strong>
                            <?= htmlspecialchars($booking['room_name']) ?>
                        </div>
                        <div class="col-sm-6">
                            <strong class="d-block text-dark"><i class="far fa-calendar-alt text-danger me-1"></i><?= __('ticket_date_label') ?></strong>
                            <span class="text-dark fw-bold"><?= Helper::formatDate($booking['show_date']) ?></span>
                        </div>
                        <div class="col-sm-6">
                            <strong class="d-block text-dark"><i class="far fa-clock text-danger me-1"></i><?= __('ticket_time_label') ?></strong>
                            <span class="text-danger fw-bold fs-6"><?= Helper::formatTime($booking['start_time']) ?> ~ <?= Helper::formatTime($booking['end_time']) ?></span>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="mb-3">
                        <strong class="d-block text-dark mb-1"><i class="fas fa-couch text-danger me-1"></i><?= __('ticket_seats_label', ['count' => count($tickets)]) ?></strong>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tickets as $t): ?>
                                <span class="badge bg-dark fs-6 px-3 py-2 font-monospace">
                                    <?= htmlspecialchars($t['seat_code']) ?>
                                    <span class="badge bg-danger ms-1" style="font-size: 10px;"><?= htmlspecialchars($t['seat_type_name']) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if (!empty($foods)): ?>
                        <div class="p-2 bg-light rounded border border-warning mb-2">
                            <strong class="d-block text-dark small mb-1"><i class="fas fa-utensils text-warning me-1"></i><?= __('ticket_food_label') ?></strong>
                            <ul class="list-unstyled mb-0 small text-dark">
                                <?php foreach ($foods as $f): ?>
                                    <li>• <?= htmlspecialchars($f['name']) ?> <strong>x<?= $f['quantity'] ?></strong></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                        <span class="text-muted small"><?= __('customer_label') ?> <strong><?= htmlspecialchars($booking['user_name']) ?></strong> (<?= htmlspecialchars($booking['user_phone']) ?>)</span>
                        <span class="fs-6 fw-bold text-dark"><?= __('ticket_total_label') ?> <span class="text-danger"><?= Helper::formatMoney($booking['total_amount']) ?></span></span>
                    </div>
                </div>

                <div class="col-md-4 text-center border-start">
                    <div class="p-3 d-inline-block bg-white rounded shadow-sm border mb-2">
                        <div id="ticketQrcode"></div>
                    </div>
                    <div class="small fw-bold text-dark font-monospace"><?= htmlspecialchars($booking['booking_code']) ?></div>
                    <span class="small text-muted d-block mt-1"><?= __('ticket_qr_scan_hint') ?></span>
                    <span class="badge bg-success mt-2"><?= __('ticket_paid_badge') ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center d-flex justify-content-center gap-3">
        <button class="btn btn-outline-light px-4 py-2" onclick="window.print()">
            <i class="fas fa-print me-2"></i><?= __('btn_print_ticket') ?>
        </button>
        <a href="index.php?c=user&a=bookings" class="btn btn-cinema px-4 py-2">
            <i class="fas fa-ticket-alt me-2"></i><?= __('btn_my_tickets') ?>
        </a>
        <a href="index.php" class="btn btn-outline-secondary px-4 py-2">
            <i class="fas fa-home me-2"></i><?= __('btn_back_home') ?>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrContainer = document.getElementById('ticketQrcode');
    if (qrContainer && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
            text: "CINEBOOK-VERIFIED:<?= $booking['booking_code'] ?>|SHOW:<?= $booking['showtime_id'] ?>",
            width: 140,
            height: 140,
            colorDark: "#111111",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

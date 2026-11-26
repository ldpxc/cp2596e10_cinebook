<?php
require_once __DIR__ . '/../layouts/header.php';

$ticketTotal = 0;
foreach ($selectedSeats as $s) {
    $ticketTotal += (float)$s['price'];
}
?>

<div class="container py-4">

    <div class="d-flex justify-content-center mb-4">
        <div class="d-flex align-items-center gap-2 small">
            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check me-1"></i>1. <?= __('booking_step_seat') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-utensils me-1"></i>2. <?= __('booking_step_combo') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-credit-card me-1"></i>3. <?= __('booking_step_payment') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-qrcode me-1"></i>4. <?= __('booking_step_ticket') ?></span>
        </div>
    </div>

    <form action="index.php?c=booking&a=checkout" method="POST" id="foodForm">
        <?= Helper::csrfField() ?>
        <input type="hidden" id="ticketTotalVal" value="<?= $ticketTotal ?>">

        <?php if (!empty($holdExpiresAt)): ?>
            <div class="alert alert-warning bg-dark border-warning text-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="fas fa-stopwatch fs-4 me-3 text-warning"></i>
                    <div>
                        <strong class="d-block text-white"><?= __('hold_warning_title') ?></strong>
                        <span class="small text-muted"><?= __('hold_warning_desc') ?></span>
                    </div>
                </div>
                <div class="fs-5 fw-bold font-monospace bg-black px-3 py-1 rounded border border-warning"
                     id="holdCountdown" data-expires="<?= htmlspecialchars($holdExpiresAt) ?>">
                    10:00
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card-cinema p-4 shadow">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                        <h4 class="text-white fw-bold mb-0">
                            <i class="fas fa-popcorn text-warning me-2"></i><?= __('food_combo_title') ?>
                        </h4>
                        <span class="badge bg-danger"><?= __('food_combo_badge') ?></span>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($foods as $food): ?>
                            <div class="col-12 food-item-row" data-price="<?= (float)$food['price'] ?>">
                                <div class="p-3 bg-dark rounded-3 border border-secondary d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= htmlspecialchars($food['image_url'] ?? 'https://images.unsplash.com/photo-1572177812156-58036aae439c?w=150') ?>"
                                             alt="<?= htmlspecialchars($food['name']) ?>"
                                             class="rounded-3 object-fit-cover shadow-sm" style="width: 80px; height: 80px;">
                                        <div>
                                            <h6 class="text-white fw-bold mb-1"><?= htmlspecialchars($food['name']) ?></h6>
                                            <p class="text-muted small mb-1"><?= htmlspecialchars($food['description'] ?? '') ?></p>
                                            <span class="text-warning fw-bold fs-6"><?= Helper::formatMoney($food['price']) ?></span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center food-counter">
                                        <button type="button" class="btn btn-outline-secondary btn-sm px-3 btn-minus"><i class="fas fa-minus"></i></button>
                                        <input type="number" name="food_qty[<?= $food['id'] ?>]" class="form-control form-control-sm text-center bg-dark text-white border-secondary mx-2 food-qty-input" value="0" min="0" max="10" readonly style="width: 50px;">
                                        <button type="button" class="btn btn-outline-danger btn-sm px-3 btn-plus"><i class="fas fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-cinema p-4 shadow h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                            <i class="fas fa-receipt text-danger me-2"></i><?= __('order_summary_title') ?>
                        </h5>

                        <h6 class="text-white fw-bold mb-1"><?= htmlspecialchars($showtime['movie_title']) ?></h6>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($showtime['theater_name']) ?> - <?= htmlspecialchars($showtime['room_name']) ?></p>
                        <p class="text-warning small mb-3"><i class="far fa-clock me-1"></i><?= Helper::formatTime($showtime['start_time']) ?> | <?= Helper::formatDate($showtime['show_date']) ?></p>

                        <div class="mb-3">
                            <label class="text-muted small fw-bold mb-1"><?= __('selected_seats_summary') ?></label>
                            <div>
                                <?php foreach ($selectedSeats as $s): ?>
                                    <span class="badge bg-danger me-1 mb-1"><?= htmlspecialchars($s['code']) ?> (<?= htmlspecialchars($s['type']) ?>)</span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <hr class="border-secondary my-3">

                        <div class="d-flex justify-content-between text-light small mb-2">
                            <span><?= __('ticket_price_summary', ['count' => count($selectedSeats)]) ?></span>
                            <strong><?= Helper::formatMoney($ticketTotal) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between text-light small mb-2">
                            <span><?= __('food_price_summary') ?></span>
                            <strong id="foodTotalPrice" class="text-warning">0 ₫</strong>
                        </div>
                    </div>

                    <div>
                        <hr class="border-secondary my-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-white fw-bold"><?= __('grand_total_estimated') ?></span>
                            <h4 class="text-danger fw-bold mb-0" id="grandTotalPrice"><?= Helper::formatMoney($ticketTotal) ?></h4>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="index.php?c=booking&a=seats&showtime_id=<?= $showtime['id'] ?>" class="btn btn-outline-secondary w-50 py-2">
                                <i class="fas fa-arrow-left me-1"></i><?= __('btn_reselect_seats') ?>
                            </a>
                            <button type="submit" class="btn btn-cinema w-50 py-2 fw-bold">
                                <?= Helper::isLoggedIn() ? __('btn_proceed_checkout') : __('btn_continue_checkout') ?> <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                        <?php if (!Helper::isLoggedIn()): ?>
                            <div class="text-center text-light small mt-2" style="font-size: 11px; color: #cbd5e1 !important;">
                                <i class="fas fa-info-circle text-warning me-1"></i><?= __('checkout_login_notice') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

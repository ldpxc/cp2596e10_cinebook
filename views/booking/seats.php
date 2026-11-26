<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-center mb-4">
        <div class="d-flex align-items-center gap-2 small">
            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-couch me-1"></i>1. <?= __('booking_step_seat') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-utensils me-1"></i>2. <?= __('booking_step_combo') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-credit-card me-1"></i>3. <?= __('booking_step_payment') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-qrcode me-1"></i>4. <?= __('booking_step_ticket') ?></span>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="seat-map-container shadow">
                <div class="screen-indicator"></div>
                <div class="screen-text"><i class="fas fa-tv me-1"></i><?= __('screen_text') ?></div>

                <?php

                $rows = [];
                foreach ($seats as $s) {
                    $rows[$s['seat_row']][] = $s;
                }
                ?>

                <div class="seat-grid" id="seatMap" data-showtime-id="<?= $showtime['id'] ?>">
                    <?php foreach ($rows as $rowLabel => $seatList): ?>
                        <div class="seat-row">
                            <span class="row-label"><?= $rowLabel ?></span>
                            <?php foreach ($seatList as $seat): ?>
                                <?php
                                $typeClass = match((int)$seat['seat_type_id']) {
                                    1 => 'seat-gold',
                                    2 => 'seat-platinum',
                                    3 => 'seat-box',
                                    default => 'seat-gold'
                                };
                                $isBooked = ($seat['is_booked'] == 1);
                                $isHeld = (!empty($seat['is_held']) && $seat['is_held'] == 1);
                                $isMyHold = (!empty($seat['is_my_hold']) && $seat['is_my_hold'] == 1);
                                $seatStatus = $seat['seat_status'] ?? 'active';
                                $isMaintenance = ($seatStatus === 'maintenance');
                                $isBroken = ($seatStatus === 'broken');

                                $statusClass = '';
                                $titleExtra = '';
                                if ($isMaintenance) {
                                    $statusClass = 'seat-maintenance';
                                    $titleExtra = ' - ' . __('seat_tooltip_maintenance');
                                } elseif ($isBroken) {
                                    $statusClass = 'seat-broken';
                                    $titleExtra = ' - ' . __('seat_tooltip_broken');
                                } elseif ($isBooked) {
                                    $statusClass = 'seat-booked';
                                    $titleExtra = ' - ' . __('seat_tooltip_booked');
                                } elseif ($isHeld) {
                                    $statusClass = 'seat-held';
                                    $titleExtra = ' - ' . __('seat_tooltip_held');
                                } elseif ($isMyHold) {
                                    $statusClass = 'seat-selected';
                                    $titleExtra = ' - ' . __('seat_tooltip_myheld');
                                }
                                ?>
                                <div class="seat-item <?= $typeClass ?> <?= $statusClass ?>"
                                     data-id="<?= $seat['id'] ?>"
                                     data-code="<?= htmlspecialchars($seat['seat_code']) ?>"
                                     data-type="<?= htmlspecialchars($seat['seat_type_name']) ?>"
                                     data-price="<?= (float)$seat['price'] ?>"
                                     data-status="<?= htmlspecialchars($seatStatus) ?>"
                                     title="<?= htmlspecialchars($seat['seat_code']) ?> - <?= htmlspecialchars($seat['seat_type_name']) ?> (<?= Helper::formatMoney($seat['price']) ?>)<?= $titleExtra ?>">
                                    <?= htmlspecialchars($seat['seat_code']) ?>
                                </div>
                            <?php endforeach; ?>
                            <span class="row-label"><?= $rowLabel ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="seat-legend">
                    <div class="legend-item">
                        <div class="legend-box seat-gold" style="background-color: #2c314f !important; border: 1px solid #4a5482 !important;"></div>
                        <span><?= __('seat_legend_gold') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-platinum" style="background-color: #4a3410 !important; border: 1px solid #ffb800 !important; box-shadow: 0 0 6px rgba(255, 184, 0, 0.4) !important;"></div>
                        <span><?= __('seat_legend_platinum') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-box" style="background-color: #481122 !important; border: 1px solid #e50914 !important;"></div>
                        <span><?= __('seat_legend_sweetbox') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-selected" style="background-color: #00c853 !important; border: 1px solid #00e676 !important; box-shadow: 0 0 6px rgba(0, 200, 83, 0.6) !important;"></div>
                        <span><?= __('seat_legend_selected') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-held" style="background-color: #b45309 !important; border: 1px solid #f59e0b !important;"></div>
                        <span><?= __('seat_legend_holding') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-booked" style="background-color: #222 !important; border: 1px solid #444 !important; color: #888; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold;">✕</div>
                        <span><?= __('seat_legend_sold') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-maintenance" style="background-color: #3d2a00 !important; border: 1px dashed #f59e0b !important;"></div>
                        <span><?= __('seat_legend_maintenance') ?></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box seat-broken" style="background-color: #1a0000 !important; border: 1px dashed #e53935 !important;"></div>
                        <span><?= __('seat_legend_broken') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-cinema p-4 shadow h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                        <i class="fas fa-ticket-alt text-danger me-2"></i><?= __('booking_info_title') ?>
                    </h5>

                    <div class="mb-3">
                        <h6 class="text-white fw-bold mb-1"><?= htmlspecialchars($showtime['movie_title']) ?></h6>
                        <span class="badge bg-danger me-1"><?= htmlspecialchars($showtime['age_rating']) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($showtime['screen_type']) ?></span>
                    </div>

                    <div class="text-light small mb-3">
                        <div class="mb-1"><i class="fas fa-building text-muted me-2"></i><strong><?= __('theater_label') ?></strong> <?= htmlspecialchars($showtime['theater_name']) ?></div>
                        <div class="mb-1"><i class="fas fa-door-open text-muted me-2"></i><strong><?= __('room_label') ?></strong> <?= htmlspecialchars($showtime['room_name']) ?></div>
                        <div class="mb-1"><i class="far fa-calendar-alt text-muted me-2"></i><strong><?= __('date_label') ?></strong> <?= Helper::formatDate($showtime['show_date']) ?></div>
                        <div class="mb-1"><i class="far fa-clock text-muted me-2"></i><strong><?= __('showtime_label') ?></strong> <?= Helper::formatTime($showtime['start_time']) ?> ~ <?= Helper::formatTime($showtime['end_time']) ?></div>
                    </div>

                    <hr class="border-secondary my-3">

                    <div class="mb-3">
                        <label class="text-muted small fw-bold mb-1"><?= __('pricing_table_title') ?></label>
                        <div class="small">
                            <?php foreach ($pricing as $p): ?>
                                <div class="d-flex justify-content-between text-light py-1 border-bottom border-dark">
                                    <span><?= __('seat_type_label', ['type' => htmlspecialchars($p['seat_type_name'])]) ?></span>
                                    <strong class="text-warning"><?= Helper::formatMoney($p['price']) ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small fw-bold mb-1"><?= __('selected_seats_label') ?></label>
                        <div id="selectedSeatsList" class="p-2 bg-dark rounded border border-secondary min-vh-25">
                            <span class="text-muted small"><?= __('no_seats_selected') ?></span>
                        </div>
                    </div>
                </div>

                <div>
                    <hr class="border-secondary my-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white fw-bold"><?= __('estimated_seat_total') ?></span>
                        <h4 class="text-danger fw-bold mb-0" id="seatTotalPrice">0 ₫</h4>
                    </div>

                    <form action="index.php?c=booking&a=food" method="POST" id="seatSelectForm">
                        <?= Helper::csrfField() ?>
                        <input type="hidden" name="showtime_id" value="<?= $showtime['id'] ?>">
                        <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="">
                        <button type="submit" id="proceedFoodBtn" class="btn btn-cinema w-100 py-3 fw-bold" disabled>
                            <span><?= __('btn_continue_food') ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

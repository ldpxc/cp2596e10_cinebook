<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-center mb-4">
        <div class="d-flex align-items-center gap-2 small">
            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check me-1"></i>1. <?= __('booking_step_seat') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check me-1"></i>2. <?= __('booking_step_combo') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-credit-card me-1"></i>3. <?= __('booking_step_payment') ?></span>
            <i class="fas fa-chevron-right text-muted"></i>
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fas fa-qrcode me-1"></i>4. <?= __('booking_step_ticket') ?></span>
        </div>
    </div>

    <form action="index.php?c=booking&a=process" method="POST" id="checkoutForm">
        <?= Helper::csrfField() ?>
        <input type="hidden" id="baseTotalInput" value="<?= $grandTotal ?>">
        <input type="hidden" name="promo_discount" id="promoDiscountInput" value="0">
        <input type="hidden" name="points_discount" id="pointsDiscountInput" value="0">
        <input type="hidden" name="use_points" id="pointsUsedInput" value="0">

        <?php if (!empty($holdExpiresAt)): ?>
            <div class="alert alert-warning bg-dark border-warning text-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm">
                <div class="d-flex align-items-center">
                    <i class="fas fa-stopwatch fs-4 me-3 text-warning"></i>
                    <div>
                        <strong class="d-block text-white"><?= __('hold_checkout_warning_title') ?></strong>
                        <span class="small text-muted"><?= __('hold_checkout_warning_desc') ?></span>
                    </div>
                </div>
                <div class="fs-5 fw-bold font-monospace bg-black px-3 py-1 rounded border border-warning"
                     id="holdCountdown" data-expires="<?= htmlspecialchars($holdExpiresAt) ?>">
                    10:00
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">

            <div class="col-lg-7">

                <div class="card-cinema p-4 mb-4 shadow">
                    <h5 class="text-white fw-bold mb-3"><i class="fas fa-tag text-danger me-2"></i><?= __('promo_code_title') ?></h5>
                    <div class="input-group mb-2">
                        <input type="text" name="promo_code" id="promoCodeInput" class="form-control bg-dark text-white border-secondary text-uppercase" placeholder="<?= htmlspecialchars(__('promo_input_placeholder')) ?>">
                        <button class="btn btn-outline-danger" type="button" id="applyPromoBtn"><?= __('btn_apply_promo') ?></button>
                    </div>
                    <div id="promoMsg" class="small mb-1"></div>
                    <div id="promoHint" class="small text-muted">
                        <?php if (!empty($activePromos)): ?>
                            <span><?= (__('promo_hint_prefix') !== 'promo_hint_prefix') ? __('promo_hint_prefix') : 'Gợi ý mã ưu đãi: ' ?><?php
                                $hints = [];
                                $currentLang = Language::getCurrentLang();
                                foreach ($activePromos as $p) {
                                    $code = htmlspecialchars($p['code']);
                                    $val = (float)$p['discount_value'];
                                    if ($p['discount_type'] === 'percent') {
                                        $discountText = match($currentLang) {
                                            'en' => "{$val}% off",
                                            'zh' => "{$val}% 优惠",
                                            'ja' => "{$val}% OFF",
                                            'hi' => "{$val}% छूट",
                                            default => "Giảm {$val}%"
                                        };
                                    } else {
                                        $formattedMoney = Helper::formatMoney($val);
                                        $discountText = match($currentLang) {
                                            'en' => "{$formattedMoney} off",
                                            'zh' => "立减 {$formattedMoney}",
                                            'ja' => "{$formattedMoney} 引",
                                            'hi' => "{$formattedMoney} छूट",
                                            default => "Giảm {$formattedMoney}"
                                        };
                                    }
                                    $hints[] = '<code class="user-select-all" role="button" style="cursor: pointer;" onclick="document.getElementById(\'promoCodeInput\').value=\'' . $code . '\'; document.getElementById(\'promoCodeInput\').focus();" title="' . htmlspecialchars(__('btn_apply_promo')) . '">' . $code . '</code> (' . $discountText . ')';
                                }
                                echo implode(', ', $hints);
                            ?></span>
                        <?php else: ?>
                            <span><?= __('promo_hint') ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-cinema p-4 mb-4 shadow border-warning">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-white fw-bold mb-0">
                            <i class="fas fa-coins text-warning me-2"></i><?= __('member_points_title') ?>
                        </h5>
                        <?= Helper::getMembershipBadge($user['membership_tier']) ?>
                    </div>

                    <p class="text-muted small mb-3">
                        <?= __('member_points_balance_desc', ['points' => number_format($user['reward_points'])]) ?>
                    </p>

                    <?php if ($user['reward_points'] > 0): ?>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="usePointsCheckbox"
                                   data-points="<?= $user['reward_points'] ?>"
                                   data-point-value="1000">
                            <label class="form-check-label text-light" for="usePointsCheckbox">
                                <?= __('member_use_points_label', [
                                    'points' => number_format($user['reward_points']),
                                    'amount' => Helper::formatMoney($user['reward_points'] * 1000)
                                ]) ?>
                            </label>
                        </div>
                    <?php else: ?>
                        <p class="text-muted small mb-0"><?= __('member_no_points') ?></p>
                    <?php endif; ?>
                </div>

                <div class="card-cinema p-4 shadow">
                    <h5 class="text-white fw-bold mb-3"><i class="fas fa-wallet text-danger me-2"></i><?= __('payment_method_title') ?></h5>

                    <div class="d-flex flex-column gap-3 mb-4">

                        <label class="p-3 bg-dark rounded border border-danger d-flex align-items-center gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="vietqr" class="form-check-input payment-method-radio" checked>
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="text-white"><i class="fas fa-qrcode text-warning me-2"></i><?= __('pay_method_vietqr') ?></strong>
                                    <span class="badge bg-danger"><?= __('badge_recommended') ?></span>
                                </div>
                                <span class="text-muted small"><?= __('pay_method_vietqr_desc') ?></span>
                            </div>
                        </label>

                        <label class="p-3 bg-dark rounded border border-secondary d-flex align-items-center gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="credit_card" class="form-check-input payment-method-radio">
                            <div class="w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="text-white"><i class="fas fa-credit-card text-primary me-2"></i><?= __('pay_method_card') ?></strong>
                                    <span class="badge bg-secondary"><?= __('badge_payment_gateway') ?></span>
                                </div>
                                <span class="text-muted small"><?= __('pay_method_card_desc') ?></span>
                            </div>
                        </label>

                        <label class="p-3 bg-dark rounded border border-secondary d-flex align-items-center gap-3 cursor-pointer">
                            <input type="radio" name="payment_method" value="momo" class="form-check-input payment-method-radio">
                            <div class="w-100">
                                <strong class="text-white"><i class="fas fa-mobile-alt text-success me-2"></i><?= __('pay_method_momo') ?></strong>
                                <span class="text-muted small d-block"><?= __('pay_method_momo_desc') ?></span>
                            </div>
                        </label>
                    </div>

                    <div id="vietqrBox" class="p-4 bg-black rounded-3 border border-warning shadow text-center">
                        <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger fw-bold fs-6">VietQR</span>
                                <span class="badge bg-primary fw-bold fs-6">Napas 24/7</span>
                            </div>
                            <span class="text-warning small"><i class="fas fa-bolt me-1"></i><?= __('qr_instant_process') ?></span>
                        </div>

                        <div class="row align-items-center g-3">
                            <div class="col-md-5 text-center">
                                <?php
                                $vietqrUrl = "https://img.vietqr.io/image/MB-0901234567-compact2.jpg?amount=" . (int)$grandTotal . "&addInfo=" . urlencode($tempOrderCode) . "&accountName=CINEBOOK%20CINEMA";
                                ?>
                                <img src="<?= $vietqrUrl ?>" alt="<?= htmlspecialchars(__('qr_scan_app_hint')) ?>" class="img-fluid rounded-3 border border-secondary bg-white p-2 shadow" style="max-height: 220px;" id="vietqrImage" data-bank="MB" data-account="0901234567" data-order-code="<?= htmlspecialchars($tempOrderCode) ?>" data-base-url="https://img.vietqr.io/image/MB-0901234567-compact2.jpg" data-add-info="<?= urlencode($tempOrderCode) ?>">
                                <p class="text-muted small mt-2 mb-0"><i class="fas fa-camera me-1"></i><?= __('qr_scan_app_hint') ?></p>
                            </div>
                            <div class="col-md-7 text-start">
                                <div class="bg-dark p-3 rounded border border-secondary small">
                                    <div class="mb-2 d-flex justify-content-between">
                                        <span class="text-muted"><?= __('qr_beneficiary_bank') ?></span>
                                        <strong class="text-white"><?= __('bank_name_mb') ?></strong>
                                    </div>
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><?= __('qr_account_number') ?></span>
                                        <div>
                                            <strong class="text-warning font-monospace fs-6">0901234567</strong>
                                            <button type="button" class="btn btn-sm btn-outline-warning py-0 px-2 ms-1 copy-btn" data-copy="0901234567" title="<?= htmlspecialchars(__('btn_copy')) ?>"><?= __('btn_copy') ?></button>
                                        </div>
                                    </div>
                                    <div class="mb-2 d-flex justify-content-between">
                                        <span class="text-muted"><?= __('qr_account_holder') ?></span>
                                        <strong class="text-white">CONG TY CP CINEBOOK</strong>
                                    </div>
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><?= __('qr_transfer_amount') ?></span>
                                        <div>
                                            <strong class="text-danger font-monospace fs-6" id="qrAmountDisplay"><?= Helper::formatMoney($grandTotal) ?></strong>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 ms-1 copy-btn" id="qrAmountCopyBtn" data-copy="<?= (int)$grandTotal ?>" title="<?= htmlspecialchars(__('btn_copy')) ?>"><?= __('btn_copy') ?></button>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted"><?= __('qr_transfer_content') ?></span>
                                        <div>
                                            <strong class="text-info font-monospace fs-6"><?= htmlspecialchars($tempOrderCode) ?></strong>
                                            <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 ms-1 copy-btn" data-copy="<?= htmlspecialchars($tempOrderCode) ?>" title="<?= htmlspecialchars(__('btn_copy')) ?>"><?= __('btn_copy') ?></button>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-warning small mt-2 mb-0"><i class="fas fa-info-circle me-1"></i><?= __('qr_auto_activate_notice') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-cinema p-4 shadow">
                    <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                        <i class="fas fa-file-invoice-dollar text-danger me-2"></i><?= __('payment_details_title') ?>
                    </h5>

                    <div class="mb-3">
                        <h6 class="text-white fw-bold mb-1"><?= htmlspecialchars($showtime['movie_title']) ?></h6>
                        <span class="badge bg-danger me-1"><?= htmlspecialchars($showtime['age_rating']) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($showtime['screen_type']) ?></span>
                        <div class="text-muted small mt-2">
                            <div><?= htmlspecialchars($showtime['theater_name']) ?> - <?= htmlspecialchars($showtime['room_name']) ?></div>
                            <div><?= Helper::formatTime($showtime['start_time']) ?> ~ <?= Helper::formatDate($showtime['show_date']) ?></div>
                        </div>
                    </div>

                    <hr class="border-secondary my-3">

                    <div class="mb-3">
                        <div class="d-flex justify-content-between text-muted small mb-1">
                            <span><?= __('selected_seats_count') ?></span>
                            <strong class="text-light"><?= count($seats) ?> <?= __('seat_unit') ?></strong>
                        </div>
                        <div class="mb-2">
                            <?php foreach ($seats as $s): ?>
                                <span class="badge bg-danger me-1"><?= htmlspecialchars($s['code']) ?> (<?= htmlspecialchars($s['type']) ?>)</span>
                            <?php endforeach; ?>
                        </div>
                        <div class="d-flex justify-content-between text-light small">
                            <span><?= __('ticket_subtotal') ?></span>
                            <strong><?= Helper::formatMoney($ticketTotal) ?></strong>
                        </div>
                    </div>

                    <?php if (!empty($food)): ?>
                        <div class="mb-3">
                            <div class="text-muted small mb-1"><?= __('food_combo_title') ?>:</div>
                            <?php foreach ($food as $f): ?>
                                <div class="d-flex justify-content-between text-light small py-1">
                                    <span><?= htmlspecialchars($f['name']) ?> (x<?= $f['qty'] ?>)</span>
                                    <span><?= Helper::formatMoney($f['price'] * $f['qty']) ?></span>
                                </div>
                            <?php endforeach; ?>
                            <div class="d-flex justify-content-between text-light small mt-1 border-top border-dark pt-1">
                                <span><?= __('food_subtotal') ?></span>
                                <strong><?= Helper::formatMoney($foodTotal) ?></strong>
                            </div>
                        </div>
                    <?php endif; ?>

                    <hr class="border-secondary my-3">

                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span><?= __('original_total') ?></span>
                        <span class="text-light"><?= Helper::formatMoney($grandTotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between text-danger small mb-1">
                        <span><?= __('voucher_discount') ?></span>
                        <strong id="promoDiscountDisplay">-0 ₫</strong>
                    </div>
                    <div class="d-flex justify-content-between text-warning small mb-3">
                        <span><?= __('points_discount') ?></span>
                        <strong id="pointsDiscountDisplay">-0 ₫</strong>
                    </div>

                    <div class="p-2 bg-dark rounded border border-warning small text-warning mb-3">
                        <i class="fas fa-gift me-1"></i><?= __('points_earned_preview', ['points' => (int)floor($grandTotal / 10000)]) ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 pt-2 border-top border-secondary">
                        <span class="text-white fs-6 fw-bold"><?= __('final_total') ?></span>
                        <h3 class="text-danger fw-bold mb-0" id="finalCheckoutTotal"><?= Helper::formatMoney($grandTotal) ?></h3>
                    </div>

                    <button type="submit" id="btnSubmitPayment" class="btn btn-cinema w-100 py-3 fw-bold fs-6">
                        <span id="btnSubmitPaymentText"><i class="fas fa-check-circle me-2"></i><?= __('btn_submit_order') ?></span>
                        <span id="btnSubmitPaymentSpinner" class="d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <?= __('processing_transaction') ?>
                        </span>
                    </button>
                    <p class="text-center text-muted small mt-2 mb-0"><?= __('security_guarantee') ?></p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

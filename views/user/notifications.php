<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
.noti-item-card {
    transition: all 0.2s ease-in-out;
    cursor: pointer;
}
.noti-item-card:hover {
    transform: translateY(-2px);
    border-color: #e50914 !important;
    background-color: rgba(229, 9, 20, 0.08) !important;
    box-shadow: 0 4px 15px rgba(229, 9, 20, 0.15);
}
</style>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="text-white fw-bold mb-1"><i class="fas fa-bell text-danger me-2"></i><?= __('notif_title') ?></h3>
            <p class="text-muted small mb-0"><?= __('notif_subtitle') ?></p>
        </div>
        <?php if (!empty($notifications)): ?>
            <div class="d-flex gap-2">
                <a href="index.php?c=user&a=notifications&mark_all_read=1" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-check-double me-1"></i><?= __('notif_mark_all_read') ?>
                </a>
                <a href="index.php?c=user&a=notifications&delete_all=1"
                   onclick="return confirm('<?= addslashes(__('notif_confirm_clear')) ?>');"
                   class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-trash-alt me-1"></i><?= __('notif_clear_all') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-cinema p-4 shadow">
        <?php if (empty($notifications)): ?>
            <div class="text-center py-5 text-muted">
                <i class="far fa-bell-slash fa-3x mb-3 text-secondary"></i>
                <h5 class="text-white"><?= __('notif_empty_title') ?></h5>
                <p class="small mb-0"><?= __('notif_empty_desc') ?></p>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($notifications as $noti): ?>
                    <div class="noti-item-card p-3 rounded-3 border <?= $noti['is_read'] ? 'bg-dark border-secondary opacity-75' : 'bg-dark bg-opacity-75 border-danger shadow-sm' ?> d-flex justify-content-between align-items-start gap-3"
                         data-bs-toggle="modal"
                         data-bs-target="#notiModal<?= $noti['id'] ?>">
                        <div class="d-flex align-items-start gap-3 flex-grow-1">
                            <div class="fs-4 mt-1">
                                <?php if ($noti['type'] === 'booking_success'): ?>
                                    <i class="fas fa-check-circle text-success"></i>
                                <?php elseif ($noti['type'] === 'reminder_2h'): ?>
                                    <i class="fas fa-clock text-warning"></i>
                                <?php elseif ($noti['type'] === 'promotion'): ?>
                                    <i class="fas fa-gift text-danger"></i>
                                <?php else: ?>
                                    <i class="fas fa-info-circle text-info"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    <h6 class="text-white fw-bold mb-0">
                                        <?= htmlspecialchars($noti['title']) ?>
                                    </h6>
                                    <?php if (!$noti['is_read']): ?>
                                        <span class="badge bg-danger" style="font-size: 9px;"><?= __('notif_badge_new') ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($noti['booking'])): ?>
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger" style="font-size: 10px;">
                                            <i class="fas fa-ticket-alt me-1"></i><?= __('ticket_booking_code') ?? 'Mã' ?>: <?= htmlspecialchars($noti['booking']['booking_code']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-light small mb-2 text-break"><?= nl2br(htmlspecialchars($noti['message'])) ?></p>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-muted" style="font-size: 11px;">
                                        <i class="far fa-clock me-1"></i><?= Helper::formatDateTime($noti['created_at']) ?>
                                    </span>
                                    <span class="text-danger small" style="font-size: 11px;">
                                        <i class="fas fa-mouse-pointer me-1"></i><?= __('notif_click_detail') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-1 ms-2" onclick="event.stopPropagation();">
                            <?php if (!$noti['is_read']): ?>
                                <a href="index.php?c=user&a=notifications&mark_read=<?= $noti['id'] ?>"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="<?= htmlspecialchars(__('notif_mark_read')) ?>">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php endif; ?>
                            <a href="index.php?c=user&a=notifications&delete=<?= $noti['id'] ?>"
                               onclick="return confirm('<?= addslashes(__('notif_confirm_delete_single')) ?>');"
                               class="btn btn-sm btn-outline-danger"
                               title="<?= htmlspecialchars(__('notif_delete_single')) ?>">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($notifications)): ?>
    <?php foreach ($notifications as $noti): ?>
        <div class="modal fade" id="notiModal<?= $noti['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-dark text-white border-secondary shadow-lg">
                    <div class="modal-header border-secondary">
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($noti['type'] === 'booking_success'): ?>
                                <i class="fas fa-check-circle text-success fs-5"></i>
                            <?php elseif ($noti['type'] === 'reminder_2h'): ?>
                                <i class="fas fa-clock text-warning fs-5"></i>
                            <?php else: ?>
                                <i class="fas fa-bell text-danger fs-5"></i>
                            <?php endif; ?>
                            <h5 class="modal-title fw-bold text-white mb-0"><?= htmlspecialchars($noti['title']) ?></h5>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">

                        <div class="p-3 rounded bg-secondary bg-opacity-25 border border-secondary mb-4">
                            <p class="mb-1 text-light"><?= nl2br(htmlspecialchars($noti['message'])) ?></p>
                            <span class="text-muted small" style="font-size: 11px;">
                                <i class="far fa-clock me-1"></i><?= __('notif_received_time') ?>: <?= Helper::formatDateTime($noti['created_at']) ?>
                            </span>
                        </div>

                        <?php if (!empty($noti['booking'])): ?>
                            <?php $b = $noti['booking']; ?>
                            <div class="card bg-black bg-opacity-50 border-danger rounded-3 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-2 mb-3">
                                    <div>
                                        <span class="text-muted small d-block"><?= __('notif_booking_code') ?></span>
                                        <strong class="text-danger fs-5 fw-bold"><?= htmlspecialchars($b['booking_code']) ?></strong>
                                    </div>
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i><?= __('notif_confirmed') ?>
                                    </span>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-3 col-sm-2 text-center">
                                        <img src="<?= htmlspecialchars($b['poster_url']) ?>"
                                             alt=""
                                             class="img-fluid rounded shadow"
                                             style="max-height: 120px; object-fit: cover;"
                                             onerror="this.src='assets/images/posters/mai.jpg'">
                                    </div>
                                    <div class="col-9 col-sm-10">
                                        <h5 class="text-white fw-bold mb-1"><?= htmlspecialchars(Language::translateMovieTitle((int)($b['movie_id'] ?? 0), $b['movie_title'] ?? '')) ?></h5>
                                        <div class="mb-2">
                                            <span class="badge bg-danger me-1"><?= htmlspecialchars($b['age_rating'] ?? 'P') ?></span>
                                            <span class="badge bg-secondary me-1"><?= __('movie_duration_unit', ['minutes' => $b['duration_minutes']]) ?></span>
                                            <span class="badge bg-primary"><?= htmlspecialchars($b['screen_type']) ?></span>
                                        </div>
                                        <p class="mb-1 text-light small">
                                            <i class="fas fa-map-marker-alt text-danger me-2"></i><strong><?= htmlspecialchars($b['theater_name']) ?></strong> - <?= htmlspecialchars($b['room_name']) ?>
                                        </p>
                                        <p class="mb-0 text-muted small">
                                            <i class="far fa-calendar-alt text-warning me-2"></i><?= __('ticket_time_label') ?> <strong><?= Helper::formatTime($b['start_time']) ?> - <?= Helper::formatTime($b['end_time']) ?></strong> | <?= __('ticket_date_label') ?> <?= Helper::formatDate($b['show_date']) ?>
                                        </p>
                                    </div>
                                </div>

                                <?php if (!empty($b['tickets'])): ?>
                                    <div class="bg-dark p-3 rounded mb-3 border border-secondary">
                                        <h6 class="text-warning small fw-bold mb-2"><i class="fas fa-couch me-2"></i><?= __('notif_booked_seats', ['count' => count($b['tickets'])]) ?></h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            <?php foreach ($b['tickets'] as $ticket): ?>
                                                <div class="badge bg-danger bg-opacity-75 border border-danger px-3 py-2 d-flex align-items-center gap-2">
                                                    <span class="fs-6 fw-bold"><?= htmlspecialchars($ticket['seat_code']) ?></span>
                                                    <span class="small text-light opacity-75">(<?= htmlspecialchars($ticket['seat_type_name']) ?> - <?= Helper::formatMoney($ticket['price']) ?>)</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($b['food'])): ?>
                                    <div class="bg-dark p-3 rounded mb-3 border border-secondary">
                                        <h6 class="text-warning small fw-bold mb-2"><i class="fas fa-utensils me-2"></i><?= __('notif_food_combo') ?></h6>
                                        <ul class="list-unstyled mb-0 small">
                                            <?php foreach ($b['food'] as $f): ?>
                                                <li class="d-flex justify-content-between py-1 border-bottom border-secondary border-opacity-50">
                                                    <span><?= htmlspecialchars($f['name']) ?> (x<?= $f['quantity'] ?>)</span>
                                                    <strong class="text-white"><?= Helper::formatMoney($f['total_price']) ?></strong>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <div class="bg-dark p-3 rounded border border-secondary">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span><?= __('ticket_subtotal') ?></span>
                                        <span><?= Helper::formatMoney($b['ticket_subtotal']) ?></span>
                                    </div>
                                    <?php if ((float)$b['food_subtotal'] > 0): ?>
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span><?= __('ticket_food_label') ?></span>
                                            <span><?= Helper::formatMoney($b['food_subtotal']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ((float)$b['discount_amount'] > 0): ?>
                                        <div class="d-flex justify-content-between small text-success mb-1">
                                            <span><?= __('order_summary_discount') ?></span>
                                            <span>-<?= Helper::formatMoney($b['discount_amount']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ((float)$b['points_discount'] > 0): ?>
                                        <div class="d-flex justify-content-between small text-info mb-1">
                                            <span><?= __('order_summary_points') ?></span>
                                            <span>-<?= Helper::formatMoney($b['points_discount']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between align-items-center border-top border-secondary pt-2 mt-2">
                                        <span class="text-white fw-bold"><?= __('ticket_total_label') ?></span>
                                        <span class="text-danger fs-5 fw-bold"><?= Helper::formatMoney($b['total_amount']) ?></span>
                                    </div>
                                </div>

                                <a href="index.php?c=booking&a=ticket&id=<?= $b['id'] ?>" class="btn btn-cinema w-100 fw-bold mt-3">
                                    <i class="fas fa-qrcode me-2"></i><?= __('notif_open_eticket') ?>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3 text-muted">
                                <p class="small mb-0"><?= __('notif_system_info') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="modal-footer border-secondary d-flex justify-content-between">
                        <a href="index.php?c=user&a=notifications&delete=<?= $noti['id'] ?>"
                           onclick="return confirm('<?= addslashes(__('notif_confirm_delete_single')) ?>');"
                           class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-trash-alt me-1"></i><?= __('notif_delete_btn') ?>
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_close') ?></button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-white fw-bold mb-1"><i class="fas fa-ticket-alt text-danger me-2"></i><?= __('bookings_title') ?></h3>
            <p class="text-muted small mb-0"><?= __('bookings_subtitle') ?></p>
        </div>
        <a href="index.php?c=movie&a=index" class="btn btn-cinema btn-sm">
            <i class="fas fa-plus me-1"></i><?= __('bookings_btn_book_more') ?>
        </a>
    </div>

    <ul class="nav nav-pills mb-4" id="bookingTabs">
        <li class="nav-item">
            <button class="nav-link active bg-danger me-2" data-bs-toggle="pill" data-bs-target="#upcomingTab">
                <i class="fas fa-clock me-1"></i><?= __('bookings_tab_upcoming', ['count' => count($upcomingBookings)]) ?>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link bg-dark text-white border border-secondary" data-bs-toggle="pill" data-bs-target="#pastTab">
                <i class="fas fa-history me-1"></i><?= __('bookings_tab_past', ['count' => count($pastBookings)]) ?>
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade show active" id="upcomingTab">
            <?php if (empty($upcomingBookings)): ?>
                <div class="card-cinema p-5 text-center text-muted">
                    <i class="fas fa-film fa-3x mb-3 text-secondary"></i>
                    <h5 class="text-white"><?= __('bookings_empty_upcoming_title') ?></h5>
                    <p class="small"><?= __('bookings_empty_upcoming_desc') ?></p>
                    <a href="index.php?c=movie&a=index" class="btn btn-cinema btn-sm mt-2"><?= __('bookings_btn_browse_movies') ?></a>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($upcomingBookings as $b): ?>
                        <div class="card-cinema p-3 p-md-4 shadow border-danger">
                            <div class="row align-items-center g-3">
                                <div class="col-md-2 col-4">
                                    <img src="<?= htmlspecialchars($b['poster_url']) ?>" alt="<?= htmlspecialchars($b['movie_title']) ?>" class="img-fluid rounded-3 shadow-sm">
                                </div>
                                <div class="col-md-7 col-8">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-success font-monospace"><?= __('booking_code_label') ?> <?= htmlspecialchars($b['booking_code']) ?></span>
                                        <span class="badge bg-warning text-dark"><?= __('bookings_status_upcoming') ?></span>
                                    </div>
                                    <h5 class="text-white fw-bold mb-2"><?= htmlspecialchars($b['movie_title']) ?></h5>
                                    <div class="text-light small">
                                        <div class="mb-1"><i class="fas fa-building text-danger me-2"></i><?= htmlspecialchars($b['theater_name']) ?> - <?= htmlspecialchars($b['room_name']) ?></div>
                                        <div class="mb-1"><i class="far fa-calendar-alt text-danger me-2"></i><?= Helper::formatDate($b['show_date']) ?> <?= __('bookings_at_time') ?> <strong class="text-warning"><?= Helper::formatTime($b['start_time']) ?></strong></div>
                                        <div><i class="fas fa-couch text-danger me-2"></i><?= __('bookings_quantity_label') ?> <strong><?= __('bookings_ticket_count', ['count' => $b['ticket_count']]) ?></strong> | <?= __('bookings_total_label') ?> <strong class="text-danger"><?= Helper::formatMoney($b['total_amount']) ?></strong></div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-md-end text-start">
                                    <a href="index.php?c=booking&a=ticket&id=<?= $b['id'] ?>" class="btn btn-cinema w-100 mb-2">
                                        <i class="fas fa-qrcode me-2"></i><?= __('bookings_btn_qr') ?>
                                    </a>
                                    <?php
                                    $showTimestamp = strtotime($b['show_date'] . ' ' . $b['start_time']);
                                    $diffMins = ($showTimestamp - time()) / 60;
                                    $canCancel = ($b['status'] === 'confirmed' && $diffMins >= 60);
                                    ?>
                                    <?php if ($canCancel): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#cancelModal<?= $b['id'] ?>">
                                            <i class="fas fa-times-circle me-1"></i><?= __('bookings_btn_cancel') ?>
                                        </button>
                                    <?php elseif ($b['status'] === 'cancelled'): ?>
                                        <span class="badge bg-secondary w-100 py-2"><i class="fas fa-ban me-1"></i><?= __('bookings_badge_cancelled') ?></span>
                                    <?php else: ?>
                                        <button class="btn btn-outline-secondary btn-sm w-100" disabled title="<?= htmlspecialchars(__('bookings_cannot_cancel')) ?>">
                                            <i class="fas fa-lock me-1"></i><?= __('bookings_cannot_cancel') ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="pastTab">
            <?php if (empty($pastBookings)): ?>
                <div class="card-cinema p-5 text-center text-muted">
                    <p class="mb-0"><?= __('bookings_empty_past') ?></p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($pastBookings as $b): ?>
                        <div class="card-cinema p-3 p-md-4 shadow opacity-75">
                            <div class="row align-items-center g-3">
                                <div class="col-md-2 col-4">
                                    <img src="<?= htmlspecialchars($b['poster_url']) ?>" alt="<?= htmlspecialchars($b['movie_title']) ?>" class="img-fluid rounded-3">
                                </div>
                                <div class="col-md-7 col-8">
                                    <span class="badge bg-secondary font-monospace mb-1"><?= __('booking_code_label') ?> <?= htmlspecialchars($b['booking_code']) ?></span>
                                    <h5 class="text-white fw-bold mb-2"><?= htmlspecialchars($b['movie_title']) ?></h5>
                                    <div class="text-muted small">
                                        <div><?= htmlspecialchars($b['theater_name']) ?> | <?= Helper::formatDate($b['show_date']) ?> (<?= Helper::formatTime($b['start_time']) ?>)</div>
                                        <div><?= __('bookings_total_label') ?> <?= Helper::formatMoney($b['total_amount']) ?> (<?= __('bookings_ticket_count', ['count' => $b['ticket_count']]) ?>)</div>
                                    </div>
                                </div>
                                <div class="col-md-3 text-md-end text-start d-flex flex-column gap-2">
                                    <a href="index.php?c=booking&a=ticket&id=<?= $b['id'] ?>" class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-receipt me-1"></i><?= __('bookings_btn_detail') ?>
                                    </a>
                                    <?php if (!empty($b['can_review'])): ?>
                                        <a href="index.php?c=movie&a=detail&id=<?= (int)$b['movie_id'] ?>#reviewSection"
                                           class="btn <?= !empty($b['has_reviewed']) ? 'btn-outline-warning' : 'btn-warning text-dark fw-semibold' ?> w-100">
                                            <i class="fas fa-star me-1"></i><?= !empty($b['has_reviewed']) ? __('bookings_btn_reviewed') : __('bookings_btn_review') ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!empty($upcomingBookings)): ?>
    <?php foreach ($upcomingBookings as $b): ?>
        <?php
        $showTimestamp = strtotime($b['show_date'] . ' ' . $b['start_time']);
        $diffMins = ($showTimestamp - time()) / 60;
        $canCancel = ($b['status'] === 'confirmed' && $diffMins >= 60);
        ?>
        <?php if ($canCancel): ?>
            <div class="modal fade text-start" id="cancelModal<?= $b['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark border-danger shadow-lg">
                        <div class="modal-header border-secondary">
                            <h5 class="modal-title text-white">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i><?= __('bookings_modal_cancel_title') ?>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="index.php?c=user&a=cancelBooking" method="POST">
                            <?= Helper::csrfField() ?>
                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                            <div class="modal-body text-light">
                                <p class="mb-2"><?= __('bookings_modal_cancel_confirm', ['code' => htmlspecialchars($b['booking_code'])]) ?></p>
                                <div class="p-3 bg-black rounded border border-secondary small mb-3">
                                    <div><strong><?= __('bookings_modal_movie') ?></strong> <?= htmlspecialchars($b['movie_title']) ?></div>
                                    <div><strong><?= __('bookings_modal_showtime') ?></strong> <?= Helper::formatTime($b['start_time']) ?> - <?= Helper::formatDate($b['show_date']) ?></div>
                                    <div><strong><?= __('bookings_modal_theater') ?></strong> <?= htmlspecialchars($b['theater_name']) ?> (<?= htmlspecialchars($b['room_name']) ?>)</div>
                                    <div><strong><?= __('bookings_modal_refund_total') ?></strong> <span class="text-danger fw-bold"><?= Helper::formatMoney($b['total_amount']) ?></span></div>
                                </div>
                                <div class="alert alert-warning small mb-0">
                                    <i class="fas fa-info-circle me-1"></i><strong><?= __('bookings_modal_policy_title') ?></strong> <?= __('bookings_modal_policy_desc') ?>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('bookings_modal_btn_close') ?></button>
                                <button type="submit" class="btn btn-danger btn-sm fw-bold"><i class="fas fa-check me-1"></i><?= __('bookings_modal_btn_submit') ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

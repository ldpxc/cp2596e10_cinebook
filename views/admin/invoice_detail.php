<?php

require_once __DIR__ . '/../layouts/admin_header.php';
$e = fn($v) => htmlspecialchars((string)$v);
$b = $booking;
?>

<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <h2 class="h3 fw-bold text-white mb-1"><i class="fas fa-file-invoice text-danger me-2"></i><?= __('inv_detail_title') ?> <code class="text-warning"><?= $e($b['booking_code']) ?></code></h2>
        <p class="text-muted small mb-0"><?= __('inv_th_created') ?>: <?= Helper::formatDateTime($b['created_at']) ?> · <?= __('inv_th_status') ?>: <strong><?= __('inv_status_' . $b['status']) ?></strong></p>
    </div>
    <div class="d-flex gap-2">
        <a href="index.php?c=invoice&a=index" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i><?= __('inv_btn_back') ?></a>
        <?php if ($b['status'] === 'pending'): ?>
        <form method="POST" action="index.php?c=invoice&a=index" class="d-inline">
            <?= Helper::csrfField() ?>
            <input type="hidden" name="action" value="confirm">
            <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
            <input type="hidden" name="redirect" value="index.php?c=invoice&a=detail&id=<?= (int)$b['id'] ?>">
            <button class="btn btn-sm btn-success"><i class="fas fa-check me-1"></i><?= __('inv_btn_confirm') ?></button>
        </form>
        <?php endif; ?>
        <?php if (in_array($b['status'], ['pending', 'confirmed'], true)): ?>
        <form method="POST" action="index.php?c=invoice&a=index" class="d-inline" onsubmit="return confirm('<?= $e(__('inv_confirm_cancel', ['code' => $b['booking_code']])) ?>');">
            <?= Helper::csrfField() ?>
            <input type="hidden" name="action" value="cancel">
            <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
            <input type="hidden" name="redirect" value="index.php?c=invoice&a=detail&id=<?= (int)$b['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-ban me-1"></i><?= __('inv_btn_cancel') ?></button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-cinema p-3 border border-secondary h-100">
            <h6 class="text-danger fw-bold mb-3"><i class="fas fa-user me-2"></i><?= __('inv_detail_customer') ?></h6>
            <p class="mb-1"><strong><?= $e($b['user_name']) ?></strong></p>
            <p class="mb-1 text-muted small"><?= $e($b['user_email']) ?></p>
            <p class="mb-0 text-muted small"><?= $e($b['user_phone'] ?? '') ?></p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-cinema p-3 border border-secondary h-100">
            <h6 class="text-danger fw-bold mb-3"><i class="fas fa-film me-2"></i><?= __('inv_detail_showtime') ?></h6>
            <p class="mb-1"><strong><?= $e($b['movie_title']) ?></strong></p>
            <p class="mb-1 text-muted small"><?= $e($b['theater_name']) ?> · <?= $e($b['room_name']) ?> (<?= $e($b['city_name'] ?? '') ?>)</p>
            <p class="mb-0 text-muted small"><?= Helper::formatDate($b['show_date']) ?> · <?= Helper::formatTime($b['start_time']) ?></p>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-cinema p-3 border border-secondary h-100">
            <h6 class="text-danger fw-bold mb-3"><i class="fas fa-couch me-2"></i><?= __('inv_detail_tickets') ?></h6>
            <table class="table table-dark table-sm mb-3">
                <thead><tr class="text-muted small"><th><?= __('inv_detail_seat') ?></th><th><?= __('inv_detail_seat_class') ?></th><th><?= __('inv_detail_ticket_code') ?></th><th class="text-end"><?= __('inv_detail_price') ?></th></tr></thead>
                <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td><?= $e($t['seat_code']) ?></td>
                        <td><?= $e($t['seat_type_name']) ?></td>
                        <td class="small text-muted"><?= $e($t['ticket_code']) ?></td>
                        <td class="text-end"><?= Helper::formatMoney($t['price']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!empty($foods)): ?>
            <h6 class="text-danger fw-bold mb-2"><i class="fas fa-hamburger me-2"></i><?= __('inv_detail_food') ?></h6>
            <table class="table table-dark table-sm mb-0">
                <tbody>
                <?php foreach ($foods as $f): ?>
                    <tr><td><?= $e($f['name']) ?></td><td class="text-center">x<?= (int)$f['quantity'] ?></td><td class="text-end"><?= Helper::formatMoney($f['total_price']) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-cinema p-3 border border-secondary h-100">
            <h6 class="text-danger fw-bold mb-3"><i class="fas fa-credit-card me-2"></i><?= __('inv_detail_payment') ?></h6>
            <table class="table table-dark table-sm mb-0">
                <tr><td class="text-muted"><?= __('inv_detail_ticket_subtotal') ?></td><td class="text-end"><?= Helper::formatMoney($b['ticket_subtotal']) ?></td></tr>
                <tr><td class="text-muted"><?= __('inv_detail_food_subtotal') ?></td><td class="text-end"><?= Helper::formatMoney($b['food_subtotal']) ?></td></tr>
                <tr><td class="text-muted"><?= __('inv_detail_discount') ?></td><td class="text-end">- <?= Helper::formatMoney($b['discount_amount']) ?></td></tr>
                <tr><td class="text-muted"><?= __('inv_detail_points_discount') ?></td><td class="text-end">- <?= Helper::formatMoney($b['points_discount']) ?></td></tr>
                <tr><td class="fw-bold"><?= __('inv_th_total') ?></td><td class="text-end fw-bold text-warning"><?= Helper::formatMoney($b['total_amount']) ?></td></tr>
                <tr><td class="text-muted"><?= __('inv_detail_method') ?></td><td class="text-end"><?= $e($b['payment_method'] ?? '-') ?></td></tr>
                <tr><td class="text-muted"><?= __('inv_detail_transaction') ?></td><td class="text-end small"><?= $e($b['transaction_code'] ?? '-') ?></td></tr>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

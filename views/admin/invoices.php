<?php

require_once __DIR__ . '/../layouts/admin_header.php';
$e = fn($v) => htmlspecialchars((string)$v);
$statusBadge = function (string $s): string {
    $map = [
        'confirmed' => ['success', __('inv_status_confirmed')],
        'pending'   => ['warning text-dark', __('inv_status_pending')],
        'cancelled' => ['secondary', __('inv_status_cancelled')],
        'expired'   => ['dark border border-secondary', __('inv_status_expired')],
    ];
    [$cls, $label] = $map[$s] ?? ['secondary', $s];
    return '<span class="badge bg-' . $cls . '">' . htmlspecialchars($label) . '</span>';
};
$currentUrl = 'index.php?' . http_build_query(array_merge(['c' => 'invoice', 'a' => 'index'], array_filter($filters, fn($v) => $v !== '' && $v !== null)));
?>

<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <h2 class="h3 fw-bold text-white mb-1"><i class="fas fa-file-invoice text-danger me-2"></i><?= __('inv_title') ?></h2>
        <p class="text-muted small mb-0"><?= __('inv_subtitle') ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        [__('inv_sum_total'), number_format((int)($summary['total_invoices'] ?? 0)), 'fa-receipt', 'danger'],
        [__('inv_sum_confirmed'), number_format((int)($summary['confirmed_count'] ?? 0)), 'fa-check-circle', 'success'],
        [__('inv_sum_pending'), number_format((int)($summary['pending_count'] ?? 0)), 'fa-hourglass-half', 'warning'],
        [__('inv_sum_revenue'), Helper::formatMoney($summary['revenue'] ?? 0), 'fa-coins', 'info'],
    ];
    foreach ($cards as [$label, $value, $icon, $color]): ?>
    <div class="col-6 col-lg-3">
        <div class="card-cinema p-3 border border-secondary shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small"><?= $label ?></span>
                    <h4 class="text-white fw-bold mt-1 mb-0"><?= $value ?></h4>
                </div>
                <div class="p-3 bg-<?= $color ?> bg-opacity-10 text-<?= $color ?> rounded-3 fs-4"><i class="fas <?= $icon ?>"></i></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<form method="GET" action="index.php" class="card-cinema p-3 border border-secondary mb-4">
    <input type="hidden" name="c" value="invoice">
    <input type="hidden" name="a" value="index">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small text-muted"><?= __('inv_filter_keyword') ?></label>
            <input type="text" name="keyword" class="form-control form-control-sm bg-dark text-white border-secondary" value="<?= $e($filters['keyword']) ?>" placeholder="<?= __('inv_filter_keyword_ph') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted"><?= __('inv_filter_status') ?></label>
            <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('inv_filter_all') ?></option>
                <?php foreach (['pending', 'confirmed', 'cancelled', 'expired'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= __('inv_status_' . $s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted"><?= __('inv_filter_theater') ?></label>
            <select name="theater_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('inv_filter_all') ?></option>
                <?php foreach ($theaters as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" <?= (string)$filters['theater_id'] === (string)$t['id'] ? 'selected' : '' ?>><?= $e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted"><?= __('inv_filter_movie') ?></label>
            <select name="movie_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('inv_filter_all') ?></option>
                <?php foreach ($movies as $m): ?>
                    <option value="<?= (int)$m['id'] ?>" <?= (string)$filters['movie_id'] === (string)$m['id'] ? 'selected' : '' ?>><?= $e($m['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted"><?= __('inv_filter_date') ?></label>
            <div class="d-flex gap-1">
                <input type="date" name="date_from" class="form-control form-control-sm bg-dark text-white border-secondary" value="<?= $e($filters['date_from']) ?>">
                <input type="date" name="date_to" class="form-control form-control-sm bg-dark text-white border-secondary" value="<?= $e($filters['date_to']) ?>">
            </div>
        </div>
        <div class="col-12 d-flex gap-2 justify-content-end mt-2">
            <a href="index.php?c=invoice&a=index" class="btn btn-sm btn-outline-secondary"><i class="fas fa-undo me-1"></i><?= __('inv_filter_reset') ?></a>
            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
        </div>
    </div>
</form>

<div class="card-cinema border border-secondary">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th>#</th>
                    <th><?= __('inv_th_code') ?></th>
                    <th><?= __('inv_th_customer') ?></th>
                    <th><?= __('inv_th_movie') ?></th>
                    <th><?= __('inv_th_showtime') ?></th>
                    <th class="text-center"><?= __('inv_th_tickets') ?></th>
                    <th class="text-end"><?= __('inv_th_total') ?></th>
                    <th><?= __('inv_th_status') ?></th>
                    <th><?= __('inv_th_created') ?></th>
                    <th class="text-end"><?= __('inv_th_actions') ?></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($invoices)): ?>
                <tr><td colspan="10" class="text-center py-5 text-muted"><i class="fas fa-file-excel fa-2x d-block mb-2"></i><?= __('inv_empty') ?></td></tr>
            <?php endif; ?>
            <?php foreach ($invoices as $i => $inv): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td><code class="text-warning"><?= $e($inv['booking_code']) ?></code></td>
                    <td>
                        <div class="fw-semibold"><?= $e($inv['user_name']) ?></div>
                        <div class="text-muted small"><?= $e($inv['user_email']) ?></div>
                    </td>
                    <td>
                        <div><?= $e($inv['movie_title']) ?></div>
                        <div class="text-muted small"><?= $e($inv['theater_name']) ?> · <?= $e($inv['room_name']) ?></div>
                    </td>
                    <td class="small"><?= Helper::formatDate($inv['show_date']) ?><br><?= Helper::formatTime($inv['start_time']) ?></td>
                    <td class="text-center"><?= (int)$inv['ticket_count'] ?></td>
                    <td class="text-end fw-bold text-warning"><?= Helper::formatMoney($inv['total_amount']) ?></td>
                    <td><?= $statusBadge($inv['status']) ?></td>
                    <td class="small text-muted"><?= Helper::formatDateTime($inv['created_at']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="index.php?c=invoice&a=detail&id=<?= (int)$inv['id'] ?>" class="btn btn-sm btn-outline-info" title="<?= __('inv_btn_view') ?>"><i class="fas fa-eye"></i></a>
                        <?php if ($inv['status'] === 'pending'): ?>
                        <form method="POST" action="index.php?c=invoice&a=index" class="d-inline">
                            <?= Helper::csrfField() ?>
                            <input type="hidden" name="action" value="confirm">
                            <input type="hidden" name="booking_id" value="<?= (int)$inv['id'] ?>">
                            <input type="hidden" name="redirect" value="<?= $e($currentUrl) ?>">
                            <button class="btn btn-sm btn-outline-success" title="<?= __('inv_btn_confirm') ?>"><i class="fas fa-check"></i></button>
                        </form>
                        <?php endif; ?>
                        <?php if (in_array($inv['status'], ['pending', 'confirmed'], true)): ?>
                        <form method="POST" action="index.php?c=invoice&a=index" class="d-inline" onsubmit="return confirm('<?= $e(__('inv_confirm_cancel', ['code' => $inv['booking_code']])) ?>');">
                            <?= Helper::csrfField() ?>
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="booking_id" value="<?= (int)$inv['id'] ?>">
                            <input type="hidden" name="redirect" value="<?= $e($currentUrl) ?>">
                            <button class="btn btn-sm btn-outline-danger" title="<?= __('inv_btn_cancel') ?>"><i class="fas fa-ban"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

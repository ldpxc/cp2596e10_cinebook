<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <h2 class="h3 fw-bold text-white mb-1"><i class="fas fa-users text-danger me-2"></i><?= __('admin_cust_title') ?></h2>
        <p class="text-muted small mb-0"><?= __('admin_cust_subtitle') ?></p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-cinema p-3 border border-secondary shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small"><?= __('admin_cust_total') ?></span>
                    <h3 class="text-white fw-bold mt-1 mb-0"><?= number_format($totalCustomers) ?></h3>
                </div>
                <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-3 fs-3">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-cinema p-3 border border-secondary shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small"><?= __('admin_cust_revenue') ?></span>
                    <h3 class="text-warning fw-bold mt-1 mb-0"><?= Helper::formatMoney($totalCustomerRevenue) ?></h3>
                </div>
                <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3 fs-3">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-cinema p-3 border border-secondary shadow-sm">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small"><?= __('admin_cust_arpu') ?></span>
                    <h3 class="text-info fw-bold mt-1 mb-0">
                        <?= $totalCustomers > 0 ? Helper::formatMoney($totalCustomerRevenue / $totalCustomers) : '0 ₫' ?>
                    </h3>
                </div>
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3 fs-3">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="customers">
        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark text-muted border-secondary"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_cust_search_placeholder')) ?>" value="<?= htmlspecialchars($filterKeyword ?? '') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="tier" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_cust_all_tiers') ?></option>
                <option value="standard" <?= ($filterTier ?? '') === 'standard' ? 'selected' : '' ?>><?= __('tier_standard_name') ?></option>
                <option value="vip" <?= ($filterTier ?? '') === 'vip' ? 'selected' : '' ?>><?= __('tier_vip_name') ?></option>
                <option value="diamond" <?= ($filterTier ?? '') === 'diamond' ? 'selected' : '' ?>><?= __('tier_diamond_name') ?></option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
            <a href="index.php?c=admin&a=customers" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
        </div>
    </form>
</div>

<div class="card-cinema p-4 shadow">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;"><?= __('admin_reviews_th_no') ?></th>
                    <th><?= __('admin_cust_th_customer') ?></th>
                    <th><?= __('admin_cust_phone') ?></th>
                    <th><?= __('admin_cust_rank') ?></th>
                    <th><?= __('admin_cust_points') ?></th>
                    <th><?= __('admin_cust_orders_tickets') ?></th>
                    <th><?= __('admin_cust_total_spent') ?></th>
                    <th><?= __('admin_cust_registered_date') ?></th>
                    <th class="text-end"><?= __('admin_cust_history_details') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-user-slash fa-2x mb-2 d-block"></i><?= __('admin_cust_empty') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($customers as $idx => $c): ?>
                    <tr>
                        <td class="text-muted small fw-bold"><?= $idx + 1 ?></td>
                        <td>
                            <strong class="text-white d-block"><?= htmlspecialchars($c['full_name']) ?></strong>
                            <span class="text-muted small"><?= htmlspecialchars($c['email']) ?></span>
                        </td>
                        <td class="small text-light font-monospace"><?= htmlspecialchars($c['phone'] ?? __('admin_cust_unupdated')) ?></td>
                        <td>
                            <?= Helper::getMembershipBadge($c['membership_tier'] ?? 'standard') ?>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-warning">
                                <i class="fas fa-coins me-1"></i><?= number_format($c['reward_points'] ?? 0) ?> <?= __('points_unit') ?>
                            </span>
                        </td>
                        <td class="small text-light">
                            <strong><?= number_format($c['total_bookings']) ?></strong> <?= __('admin_reports_th_orders') ?> (<?= number_format($c['total_tickets']) ?> <?= __('bookings_ticket_count', ['count' => '']) ?>)
                        </td>
                        <td>
                            <strong class="text-warning fs-6"><?= Helper::formatMoney($c['total_spent']) ?></strong>
                        </td>
                        <td class="small text-muted"><?= Helper::formatDate($c['created_at']) ?></td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#customerModal<?= $c['id'] ?>" title="<?= htmlspecialchars(__('admin_cust_monthly_btn')) ?>">
                                <i class="fas fa-calendar-alt me-1"></i><?= __('admin_cust_monthly_btn') ?>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($customers)): ?>
    <?php foreach ($customers as $c): ?>
        <div class="modal fade text-start" id="customerModal<?= $c['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content bg-dark text-white border-secondary shadow-lg">
                    <div class="modal-header border-secondary d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0">
                                <i class="fas fa-user-circle text-danger me-2"></i><?= __('admin_cust_modal_profile') ?> <?= htmlspecialchars($c['full_name']) ?>
                            </h5>
                            <span class="text-muted small"><?= htmlspecialchars($c['email']) ?> | <?= __('admin_cust_phone') ?>: <?= htmlspecialchars($c['phone'] ?? '-') ?></span>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="p-3 rounded bg-black border border-secondary text-center">
                                    <span class="text-muted small d-block mb-1"><?= __('admin_cust_total_spent') ?></span>
                                    <strong class="text-warning fs-5"><?= Helper::formatMoney($c['total_spent']) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded bg-black border border-secondary text-center">
                                    <span class="text-muted small d-block mb-1"><?= __('admin_cust_success_bookings') ?></span>
                                    <strong class="text-white fs-5"><?= number_format($c['total_bookings']) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded bg-black border border-secondary text-center">
                                    <span class="text-muted small d-block mb-1"><?= __('admin_cust_total_tickets') ?></span>
                                    <strong class="text-info fs-5"><?= number_format($c['total_tickets']) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 rounded bg-black border border-secondary text-center">
                                    <span class="text-muted small d-block mb-1"><?= __('admin_cust_reward_points') ?></span>
                                    <strong class="text-success fs-5"><?= number_format($c['reward_points']) ?> <?= __('points_unit') ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="card-cinema p-3 bg-black border border-secondary mb-4">
                            <h6 class="text-warning fw-bold mb-3">
                                <i class="fas fa-chart-bar me-2"></i><?= __('admin_cust_monthly_breakdown') ?>
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-dark table-sm table-bordered border-secondary mb-0 text-center align-middle">
                                    <thead>
                                        <tr class="text-muted small bg-secondary bg-opacity-25">
                                            <th><?= __('admin_cust_th_month') ?></th>
                                            <th><?= __('admin_cust_th_month_bookings') ?></th>
                                            <th><?= __('admin_cust_th_month_tickets') ?></th>
                                            <th><?= __('admin_cust_th_month_spent') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($c['monthly_stats'])): ?>
                                            <tr>
                                                <td colspan="4" class="text-muted py-2"><?= __('admin_cust_no_bookings') ?></td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($c['monthly_stats'] as $stat): ?>
                                                <tr>
                                                    <td class="font-monospace fw-bold text-light"><?= htmlspecialchars($stat['month_year']) ?></td>
                                                    <td><span class="badge bg-secondary"><?= $stat['booking_count'] ?></span></td>
                                                    <td><span class="badge bg-dark border border-secondary text-info"><?= $stat['ticket_count'] ?></span></td>
                                                    <td class="text-warning fw-bold"><?= Helper::formatMoney($stat['monthly_spent']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-cinema p-3 bg-black border border-secondary">
                            <h6 class="text-white fw-bold mb-3">
                                <i class="fas fa-list-alt me-2 text-danger"></i><?= __('admin_cust_detail_history') ?>
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover table-sm align-middle mb-0" style="font-size: 13px;">
                                    <thead>
                                        <tr class="text-muted small">
                                            <th><?= __('admin_cust_th_code') ?></th>
                                            <th><?= __('admin_cust_th_movie_showtime') ?></th>
                                            <th><?= __('admin_cust_th_theater') ?></th>
                                            <th><?= __('admin_cust_th_seats_food') ?></th>
                                            <th><?= __('admin_cust_th_total_payment') ?></th>
                                            <th><?= __('admin_reviews_th_status') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($c['booking_history'])): ?>
                                            <tr>
                                                <td colspan="6" class="text-muted text-center py-3"><?= __('admin_cust_no_bookings') ?></td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($c['booking_history'] as $b): ?>
                                                <tr>
                                                    <td>
                                                        <a href="index.php?c=booking&a=ticket&id=<?= $b['id'] ?>" target="_blank" class="text-danger font-monospace fw-bold text-decoration-none">
                                                            <?= htmlspecialchars($b['booking_code']) ?>
                                                            <i class="fas fa-external-link-alt ms-1" style="font-size: 10px;"></i>
                                                        </a>
                                                        <div class="text-muted" style="font-size: 10px;"><?= Helper::formatDateTime($b['created_at']) ?></div>
                                                    </td>
                                                    <td>
                                                        <strong class="text-white d-block"><?= htmlspecialchars(Language::translateMovieTitle((int)($b['movie_id'] ?? 0), $b['movie_title'] ?? '')) ?></strong>
                                                        <span class="text-muted" style="font-size: 11px;">
                                                            <?= Helper::formatTime($b['start_time']) ?> | <?= Helper::formatDate($b['show_date']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="text-light"><?= htmlspecialchars($b['theater_name']) ?></div>
                                                        <span class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($b['room_name']) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="badge bg-secondary"><?= htmlspecialchars($b['seats'] ?? '-') ?></div>
                                                        <?php if (!empty($b['foods'])): ?>
                                                            <div class="text-muted text-truncate mt-1" style="max-width: 200px; font-size: 10px;" title="<?= htmlspecialchars($b['foods']) ?>">
                                                                <i class="fas fa-utensils me-1"></i><?= htmlspecialchars($b['foods']) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <strong class="text-warning"><?= Helper::formatMoney($b['total_amount']) ?></strong>
                                                    </td>
                                                    <td>
                                                        <?php if ($b['status'] === 'confirmed'): ?>
                                                            <span class="badge bg-success"><?= __('notif_confirmed') ?></span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger"><?= __('bookings_badge_cancelled') ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_close') ?></button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

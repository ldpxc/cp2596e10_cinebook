<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">

    <div class="card-cinema p-4 p-md-5 mb-4 shadow border-warning">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="text-muted small"><?= __('points_current_tier') ?></span>
                    <?= Helper::getMembershipBadge($user['membership_tier'] ?? 'standard') ?>
                </div>
                <h2 class="display-6 fw-bold text-white mb-2">
                    <i class="fas fa-coins text-warning me-2"></i><?= number_format((int)($user['reward_points'] ?? 0)) ?>
                    <span class="fs-4 text-warning fw-normal"><?= __('points_reward_title') ?></span>
                </h2>
                <p class="text-light mb-0 small">
                    <?= __('points_cash_value', ['value' => Helper::formatMoney((int)($user['reward_points'] ?? 0) * 1000)]) ?>
                </p>
            </div>
            <div class="col-md-5 text-md-end text-start">
                <a href="index.php?c=movie&a=index" class="btn btn-warning fw-bold px-4 py-2">
                    <i class="fas fa-ticket-alt me-2"></i><?= __('points_btn_book_now') ?>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-cinema p-3 h-100 <?= $user['membership_tier'] === 'standard' ? 'border-secondary' : 'opacity-75' ?>">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-user text-secondary fs-4"></i>
                    <h6 class="text-white fw-bold mb-0"><?= __('tier_standard_name') ?></h6>
                </div>
                <p class="text-muted small mb-2"><?= __('tier_standard_points') ?></p>
                <p class="text-muted small mb-0"><?= __('tier_standard_desc') ?></p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-cinema p-3 h-100 <?= $user['membership_tier'] === 'vip' ? 'border-warning shadow' : 'opacity-75' ?>">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-crown text-warning fs-4"></i>
                    <h6 class="text-warning fw-bold mb-0"><?= __('tier_vip_name') ?></h6>
                </div>
                <p class="text-muted small mb-2"><?= __('tier_vip_points') ?></p>
                <p class="text-muted small mb-0"><?= __('tier_vip_desc') ?></p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-cinema p-3 h-100 <?= $user['membership_tier'] === 'diamond' ? 'border-info shadow' : 'opacity-75' ?>">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-gem text-info fs-4"></i>
                    <h6 class="text-info fw-bold mb-0"><?= __('tier_diamond_name') ?></h6>
                </div>
                <p class="text-muted small mb-2"><?= __('tier_diamond_points') ?></p>
                <p class="text-muted small mb-0"><?= __('tier_diamond_desc') ?></p>
            </div>
        </div>
    </div>

    <div class="card-cinema p-4 shadow">
        <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
            <i class="fas fa-history text-danger me-2"></i><?= __('points_history_title') ?>
        </h5>

        <?php if (empty($transactions)): ?>
            <p class="text-muted text-center py-4 mb-0"><?= __('points_history_empty') ?></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th><?= __('points_col_time') ?></th>
                            <th><?= __('points_col_action') ?></th>
                            <th><?= __('points_col_desc') ?></th>
                            <th class="text-end"><?= __('points_col_change') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td class="small text-muted"><?= Helper::formatDateTime($t['created_at']) ?></td>
                                <td>
                                    <?php if ($t['type'] === 'earned'): ?>
                                        <span class="badge bg-success"><?= __('points_action_earned') ?></span>
                                    <?php elseif ($t['type'] === 'redeemed'): ?>
                                        <span class="badge bg-danger"><?= __('points_action_redeemed') ?></span>
                                    <?php elseif ($t['type'] === 'bonus'): ?>
                                        <span class="badge bg-warning text-dark"><?= __('points_action_bonus') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($t['type']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-light small"><?= htmlspecialchars(Language::translatePointDescription($t['description'])) ?></td>
                                <td class="text-end font-monospace fw-bold <?= $t['points_change'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $t['points_change'] > 0 ? '+' : '' ?><?= $t['points_change'] ?> <?= __('points_unit') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

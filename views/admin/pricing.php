<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-calculator text-danger me-2"></i><?= __('admin_pricing_title') ?></h2>
</div>

<div class="row g-4">

    <div class="col-lg-6">
        <div class="card-cinema p-4 shadow">
            <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                <i class="fas fa-sliders-h text-warning me-2"></i><?= __('admin_pricing_simulate_title') ?>
            </h5>

            <form action="index.php" method="GET">
                <input type="hidden" name="c" value="admin">
                <input type="hidden" name="a" value="pricing">

                <div class="mb-3">
                    <label class="form-label small text-muted"><?= __('admin_pricing_step1') ?></label>
                    <input type="date" name="sim_date" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($simDate) ?>" required>
                    <span class="text-muted small"><?= __('admin_pricing_weekend_hint') ?></span>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted"><?= __('admin_pricing_step2') ?></label>
                    <input type="time" name="sim_time" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($simTime) ?>" required>
                    <span class="text-muted small"><?= __('admin_pricing_peak_hint') ?></span>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted"><?= __('admin_pricing_step3') ?></label>
                    <div class="input-group">
                        <input type="number" name="base_gold" class="form-control bg-dark text-white border-secondary" value="<?= $baseGold ?>" step="5000" required>
                        <span class="input-group-text bg-secondary text-white"><?= __('currency_vnd') ?></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-cinema w-100 py-2">
                    <i class="fas fa-magic me-2"></i><?= __('admin_pricing_btn_run') ?>
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-cinema p-4 shadow border-warning">
            <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                <i class="fas fa-check-circle text-success me-2"></i><?= __('admin_pricing_results_title') ?>
            </h5>

            <div class="mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small"><?= __('admin_pricing_date_type') ?></span>
                    <strong class="<?= $calc['is_weekend'] ? 'text-danger' : 'text-success' ?>">
                        <?= $calc['is_weekend'] ? __('admin_pricing_weekend_surcharge') : __('admin_pricing_weekday_normal') ?>
                    </strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small"><?= __('admin_pricing_time_frame') ?></span>
                    <strong class="<?= $calc['is_peak_hour'] ? 'text-warning' : 'text-success' ?>">
                        <?= $calc['is_peak_hour'] ? __('admin_pricing_peak_surcharge') : __('admin_pricing_standard_hour') ?>
                    </strong>
                </div>
            </div>

            <hr class="border-secondary my-3">

            <h6 class="text-white fw-bold mb-3"><?= __('admin_pricing_seat_rates') ?></h6>

            <div class="p-3 bg-dark rounded border border-secondary mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-secondary mb-1"><?= __('admin_pricing_tier_standard') ?></span>
                    <h6 class="text-white mb-0 fw-bold"><?= __('admin_pricing_seat_gold') ?></h6>
                </div>
                <h4 class="text-light fw-bold mb-0"><?= Helper::formatMoney($calc['pricing'][1]) ?></h4>
            </div>

            <div class="p-3 bg-dark rounded border border-warning mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-warning text-dark mb-1"><?= __('admin_pricing_tier_vip') ?></span>
                    <h6 class="text-warning mb-0 fw-bold"><?= __('admin_pricing_seat_platinum') ?></h6>
                </div>
                <h4 class="text-warning fw-bold mb-0"><?= Helper::formatMoney($calc['pricing'][2]) ?></h4>
            </div>

            <div class="p-3 bg-dark rounded border border-danger mb-0 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-danger mb-1"><?= __('admin_pricing_tier_sweetbox') ?></span>
                    <h6 class="text-danger mb-0 fw-bold"><?= __('admin_pricing_seat_box') ?></h6>
                </div>
                <h4 class="text-danger fw-bold mb-0"><?= Helper::formatMoney($calc['pricing'][3]) ?></h4>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

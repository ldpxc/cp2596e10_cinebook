<?php

require_once __DIR__ . '/../../core/Language.php';
?>
<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold mb-0">
        <i class="fas fa-tags text-danger me-2"></i><?= __('admin_promo_title') ?>
    </h2>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addPromoModal">
        <i class="fas fa-plus me-1"></i><?= __('admin_promo_add_btn') ?>
    </button>
</div>

<div class="card bg-dark border-secondary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead class="table-secondary text-dark">
                    <tr>
                        <th>#</th>
                        <th><?= __('admin_promo_code') ?></th>
                        <th><?= __('admin_promo_name') ?></th>
                        <th><?= __('admin_promo_discount') ?></th>
                        <th><?= __('admin_promo_min_order') ?></th>
                        <th><?= __('admin_promo_period') ?></th>
                        <th><?= __('admin_promo_status') ?></th>
                        <th><?= __('admin_promo_actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($promos)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-5"><?= __('admin_promo_empty') ?></td></tr>
                <?php else: ?>
                    <?php foreach ($promos as $i => $p): ?>
                    <?php
                        $now = time();
                        $start = strtotime($p['start_date']);
                        $end   = strtotime($p['end_date']);
                        $isExpired = $end < $now;
                        $isUpcoming = $start > $now;
                        $isRunning = !$isExpired && !$isUpcoming && $p['is_active'];
                    ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td><code class="text-warning fs-6"><?= htmlspecialchars($p['code']) ?></code></td>
                        <td>
                            <?php if (!empty($p['banner_url'])): ?>
                                <img src="<?= htmlspecialchars($p['banner_url']) ?>" alt="" class="mb-1 d-block" style="height: 40px; max-width: 120px; object-fit: cover; border-radius: 4px;">
                            <?php endif; ?>
                            <strong><?= htmlspecialchars($p['title']) ?></strong>
                            <?php if (!empty($p['description'])): ?>
                                <div class="text-muted small"><?= htmlspecialchars(mb_substr($p['description'], 0, 60)) ?>...</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['discount_type'] === 'percent'): ?>
                                <span class="badge bg-info text-dark fs-6"><?= (int)$p['discount_value'] ?>%</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= Helper::formatMoney($p['discount_value']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= Helper::formatMoney($p['min_order_amount'] ?? 0) ?></td>
                        <td class="small">
                            <div><?= date('d/m/Y', strtotime($p['start_date'])) ?></div>
                            <div class="text-muted">→ <?= date('d/m/Y', strtotime($p['end_date'])) ?></div>
                        </td>
                        <td>
                            <?php if ($isExpired): ?>
                                <span class="badge bg-secondary"><?= __('admin_promo_expired') ?></span>
                            <?php elseif (!$p['is_active']): ?>
                                <span class="badge bg-danger"><?= __('admin_promo_inactive') ?></span>
                            <?php elseif ($isUpcoming): ?>
                                <span class="badge bg-info text-dark"><?= __('admin_promo_upcoming') ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= __('admin_promo_active') ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">

                                <form method="POST" class="d-inline">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="is_active" value="<?= $p['is_active'] ? 0 : 1 ?>">
                                    <button type="submit" class="btn btn-sm <?= $p['is_active'] ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $p['is_active'] ? __('admin_promo_deactivate') : __('admin_promo_activate') ?>">
                                        <i class="fas <?= $p['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                                    </button>
                                </form>

                                <button class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal" data-bs-target="#editPromoModal"
                                    data-id="<?= (int)$p['id'] ?>"
                                    data-code="<?= htmlspecialchars($p['code']) ?>"
                                    data-title="<?= htmlspecialchars($p['title']) ?>"
                                    data-description="<?= htmlspecialchars($p['description'] ?? '') ?>"
                                    data-discount-type="<?= htmlspecialchars($p['discount_type']) ?>"
                                    data-discount-value="<?= (float)$p['discount_value'] ?>"
                                    data-min-order="<?= (float)($p['min_order_amount'] ?? 0) ?>"
                                    data-start="<?= htmlspecialchars(date('Y-m-d', strtotime($p['start_date']))) ?>"
                                    data-end="<?= htmlspecialchars(date('Y-m-d', strtotime($p['end_date']))) ?>"
                                    data-active="<?= (int)$p['is_active'] ?>"
                                    data-banner="<?= htmlspecialchars($p['banner_url'] ?? '') ?>"
                                    title="<?= __('admin_promo_edit') ?>">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form method="POST" class="d-inline" onsubmit="return confirm('<?= htmlspecialchars(__('admin_promo_confirm_delete')) ?>')">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= __('admin_promo_delete') ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addPromoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark border-secondary text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-plus-circle text-danger me-2"></i><?= __('admin_promo_modal_add') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <?php include __DIR__ . '/partials/promo_form.php'; ?>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-save me-1"></i><?= __('btn_save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editPromoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark border-secondary text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-edit text-warning me-2"></i><?= __('admin_promo_modal_edit') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_promo_id">
                <div class="modal-body">
                    <?php include __DIR__ . '/partials/promo_form.php'; ?>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-1"></i><?= __('btn_update') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const promoToday = '<?= date('Y-m-d') ?>';
const nextDay = d => { const x = new Date(d + 'T00:00:00Z'); x.setUTCDate(x.getUTCDate() + 1); return x.toISOString().slice(0, 10); };
function limitPromoDates(modal, oldStart) {
    const start = modal.querySelector('[name="start_date"]');
    const end = modal.querySelector('[name="end_date"]');
    start.min = oldStart && oldStart < promoToday ? oldStart : promoToday;
    const apply = () => {
        const afterStart = start.value ? nextDay(start.value) : promoToday;
        end.min = afterStart > promoToday ? afterStart : promoToday;
    };
    start.onchange = apply;
    apply();
}
limitPromoDates(document.getElementById('addPromoModal'));

document.getElementById('editPromoModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const m = this;
    m.querySelector('#edit_promo_id').value     = btn.dataset.id;
    m.querySelector('[name="code"]').value       = btn.dataset.code;
    m.querySelector('[name="title"]').value      = btn.dataset.title;
    m.querySelector('[name="description"]').value = btn.dataset.description;
    m.querySelector('[name="discount_type"]').value = btn.dataset.discountType;
    m.querySelector('[name="discount_value"]').value = btn.dataset.discountValue;
    m.querySelector('[name="min_order_amount"]').value = btn.dataset.minOrder;
    m.querySelector('[name="start_date"]').value = btn.dataset.start;
    m.querySelector('[name="end_date"]').value   = btn.dataset.end;
    limitPromoDates(m, btn.dataset.start);
    m.querySelector('[name="is_active"]').checked = btn.dataset.active === '1';
    const bannerBox = m.querySelector('.promo-banner-current');
    m.querySelector('[name="remove_banner"]').checked = false;
    m.querySelector('[name="banner_file"]').value = '';
    if (btn.dataset.banner) {
        m.querySelector('.promo-banner-img').src = btn.dataset.banner;
        bannerBox.classList.remove('d-none'); bannerBox.classList.add('d-flex');
    } else {
        bannerBox.classList.add('d-none'); bannerBox.classList.remove('d-flex');
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

<?php

?>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label small text-muted"><?= __('admin_promo_code') ?> <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control bg-dark text-white border-secondary text-uppercase" required maxlength="30" placeholder="<?= htmlspecialchars(__('admin_promo_code_ph')) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label small text-muted"><?= __('admin_promo_name') ?> <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required maxlength="120" placeholder="<?= htmlspecialchars(__('admin_promo_name_placeholder')) ?>">
    </div>
    <div class="col-12">
        <label class="form-label small text-muted"><?= __('admin_promo_description') ?></label>
        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="2" maxlength="500" placeholder="<?= htmlspecialchars(__('admin_promo_desc_placeholder')) ?>"></textarea>
    </div>
    <div class="col-12">
        <label class="form-label small text-muted"><?= __('admin_promo_banner') ?></label>
        <input type="file" name="banner_file" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control bg-dark text-white border-secondary">
        <div class="form-text text-muted small" style="font-size: 11px;"><?= __('admin_promo_banner_hint') ?></div>
        <div class="promo-banner-current d-none mt-2 align-items-center gap-2">
            <img src="" alt="" class="promo-banner-img" style="height: 50px; max-width: 160px; object-fit: cover; border-radius: 4px; border: 1px solid #555;">
            <label class="form-check small text-light mb-0"><input type="checkbox" name="remove_banner" value="1" class="form-check-input"> <?= __('admin_promo_banner_remove') ?></label>
        </div>
    </div>
    <div class="col-md-6">
        <label class="form-label small text-muted"><?= __('admin_promo_discount_type') ?></label>
        <select name="discount_type" class="form-select bg-dark text-white border-secondary">
            <option value="percent"><?= __('admin_promo_type_percent') ?></option>
            <option value="fixed_amount"><?= __('admin_promo_type_fixed') ?></option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label small text-muted"><?= __('admin_promo_discount_value') ?></label>
        <input type="number" name="discount_value" class="form-control bg-dark text-white border-secondary" min="0" step="0.01" required placeholder="<?= htmlspecialchars(__('admin_promo_value_ph')) ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label small text-muted"><?= __('admin_promo_min_order') ?></label>
        <input type="number" name="min_order_amount" class="form-control bg-dark text-white border-secondary" min="0" step="1000" value="0" placeholder="0">
    </div>
    <div class="col-md-4">
        <label class="form-label small text-muted"><?= __('admin_promo_start') ?></label>
        <input type="date" name="start_date" class="form-control bg-dark text-white border-secondary" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small text-muted"><?= __('admin_promo_end') ?></label>
        <input type="date" name="end_date" class="form-control bg-dark text-white border-secondary" required>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_active" id="promoIsActive" value="1" checked>
            <label class="form-check-label" for="promoIsActive"><?= __('admin_promo_is_active') ?></label>
        </div>
    </div>
</div>

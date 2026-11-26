<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card-cinema p-4 p-md-5 shadow-lg border-secondary" style="background-color: #151828; border: 1px solid #2d3356;">
                <div class="text-center mb-4">
                    <h3 class="text-white fw-bold"><i class="fas fa-user-plus text-danger me-2"></i><?= __('auth_register_title') ?></h3>
                    <p class="text-light small" style="color: #cbd5e1 !important;"><?= __('auth_register_subtitle') ?></p>
                </div>

                <?php if (!empty($_SESSION['checkout_booking']['seats'])): ?>
                    <div class="p-3 mb-4 rounded-3 border border-warning bg-black text-start shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom border-secondary">
                            <span class="badge bg-danger"><i class="fas fa-ticket-alt me-1"></i><?= __('auth_pending_order') ?></span>
                            <span class="text-warning small"><i class="fas fa-check-circle me-1"></i><?= __('auth_saved_securely') ?></span>
                        </div>
                        <div class="small text-light">
                            <div class="mb-1"><strong class="text-white"><?= __('auth_selected_seats') ?></strong>
                                <?php foreach ($_SESSION['checkout_booking']['seats'] as $s): ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($s['code']) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php if (!empty($_SESSION['checkout_booking']['food'])): ?>
                                <div class="mb-1"><strong class="text-white"><?= __('ticket_food_label') ?></strong> <?= __('auth_food_items', ['count' => count($_SESSION['checkout_booking']['food'])]) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size: 11px;">
                                <i class="fas fa-arrow-right text-warning me-1"></i><?= __('auth_register_redirect_hint') ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="index.php?c=auth&a=register" method="POST">
                    <?= Helper::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label text-white small fw-bold"><?= __('auth_label_fullname') ?></label>
                        <input type="text" name="full_name" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('auth_placeholder_fullname')) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white small fw-bold"><?= __('auth_label_email') ?> *</label>
                            <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="name@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white small fw-bold"><?= __('auth_label_phone') ?></label>
                            <input type="tel" name="phone" class="form-control bg-dark text-white border-secondary" placeholder="0901234567" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white small fw-bold"><?= __('auth_label_city') ?></label>
                        <select name="city_id" class="form-select bg-dark text-white border-secondary">
                            <option value=""><?= __('auth_select_city_optional') ?></option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars(Language::translateCity($c['name'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-white small fw-bold"><?= __('auth_label_password') ?> *</label>
                            <input type="password" name="password" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('profile_placeholder_new_pwd')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white small fw-bold"><?= __('auth_label_confirm_password') ?></label>
                            <input type="password" name="confirm_password" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('profile_placeholder_confirm_pwd')) ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cinema w-100 py-2 fw-bold mb-3 fs-6">
                        <i class="fas fa-check-circle me-2"></i><?= __('auth_btn_register') ?>
                    </button>

                    <div class="text-center text-light small" style="color: #cbd5e1 !important;">
                        <?= __('auth_have_account') ?> <a href="index.php?c=auth&a=login" class="text-warning text-decoration-none fw-bold"><?= __('auth_login_now') ?></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

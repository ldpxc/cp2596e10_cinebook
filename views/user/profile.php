<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-cinema p-4 shadow text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-danger text-white rounded-circle mb-3" style="width: 70px; height: 70px; font-size: 28px;">
                    <?= strtoupper(mb_substr($user['full_name'], 0, 1)) ?>
                </div>
                <h5 class="text-white fw-bold mb-1"><?= htmlspecialchars($user['full_name']) ?></h5>
                <p class="text-muted small mb-2"><?= htmlspecialchars($user['email']) ?></p>
                <div class="mb-3"><?= Helper::getMembershipBadge($user['membership_tier']) ?></div>

                <div class="p-3 bg-dark rounded border border-warning text-warning mb-3">
                    <span class="small d-block text-muted"><?= __('profile_points_available') ?></span>
                    <strong class="fs-4"><?= number_format($user['reward_points']) ?></strong> <?= __('profile_points_unit') ?>
                </div>

                <div class="list-group list-group-flush text-start small">
                    <a href="index.php?c=auth&a=profile" class="list-group-item list-group-item-action bg-dark text-white border-secondary active">
                        <i class="fas fa-user-edit me-2 text-danger"></i><?= __('profile_menu_profile') ?>
                    </a>
                    <a href="index.php?c=user&a=bookings" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                        <i class="fas fa-ticket-alt me-2 text-warning"></i><?= __('profile_menu_bookings') ?>
                    </a>
                    <a href="index.php?c=user&a=points" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                        <i class="fas fa-coins me-2 text-warning"></i><?= __('profile_menu_points') ?>
                    </a>
                    <a href="index.php?c=user&a=notifications" class="list-group-item list-group-item-action bg-dark text-light border-secondary">
                        <i class="fas fa-bell me-2 text-info"></i><?= __('profile_menu_notifications') ?>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8">

            <div class="card-cinema p-4 mb-4 shadow">
                <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                    <i class="fas fa-id-card text-danger me-2"></i><?= __('profile_update_title') ?>
                </h5>

                <form action="index.php?c=auth&a=profile" method="POST">
                    <?= Helper::csrfField() ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_fullname') ?></label>
                            <input type="text" name="full_name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_email') ?></label>
                            <input type="email" class="form-control bg-secondary text-light border-secondary" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_phone') ?></label>
                            <input type="tel" name="phone" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_age') ?></label>
                            <input type="number" name="age" class="form-control bg-dark text-white border-secondary" value="<?= (int)($user['age'] ?? 0) ?>" min="5" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_language') ?></label>
                            <select name="preferred_language" class="form-select bg-dark text-white border-secondary">
                                <option value="vi" <?= (($user['preferred_language'] ?? 'vi') === 'vi') ? 'selected' : '' ?>><?= __('lang_vietnamese') ?></option>
                                <option value="en" <?= (($user['preferred_language'] ?? '') === 'en') ? 'selected' : '' ?>><?= __('lang_english') ?></option>
                                <option value="zh" <?= (($user['preferred_language'] ?? '') === 'zh') ? 'selected' : '' ?>>中文 (Chinese)</option>
                                <option value="ja" <?= (($user['preferred_language'] ?? '') === 'ja') ? 'selected' : '' ?>>日本語 (Japanese)</option>
                                <option value="hi" <?= (($user['preferred_language'] ?? '') === 'hi') ? 'selected' : '' ?>>हिन्दी (Hindi)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold"><?= __('profile_label_city') ?></label>
                        <select name="city_id" class="form-select bg-dark text-white border-secondary">
                            <option value=""><?= __('profile_select_city') ?></option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (($user['preferred_city_id'] ?? null) == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars(Language::translateCity($c['name'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-cinema px-4 py-2">
                        <i class="fas fa-save me-2"></i><?= __('profile_btn_save') ?>
                    </button>
                </form>
            </div>

            <div class="card-cinema p-4 shadow">
                <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                    <i class="fas fa-key text-warning me-2"></i><?= __('profile_change_pwd_title') ?>
                </h5>

                <form action="index.php?c=auth&a=changePassword" method="POST">
                    <?= Helper::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold"><?= __('profile_label_old_pwd') ?></label>
                        <input type="password" name="old_password" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('profile_placeholder_old_pwd')) ?>" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_new_pwd') ?></label>
                            <input type="password" name="new_password" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('profile_placeholder_new_pwd')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold"><?= __('profile_label_confirm_pwd') ?></label>
                            <input type="password" name="confirm_password" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('profile_placeholder_confirm_pwd')) ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-outline-warning px-4 py-2">
                        <i class="fas fa-sync-alt me-2"></i><?= __('profile_btn_update_pwd') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

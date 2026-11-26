<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card-cinema p-4 p-md-5 shadow-lg" style="background:#151828;border:1px solid #2d3356;">

                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 rounded-circle mb-3"
                         style="width:72px;height:72px;">
                        <i class="fas fa-lock-open text-success" style="font-size:28px;"></i>
                    </div>
                    <h4 class="text-white fw-bold mb-1"><?= __('auth_reset_title') ?></h4>
                    <p class="text-muted small mb-0"><?= __('auth_reset_subtitle') ?></p>
                </div>

                <form action="index.php?c=auth&a=resetPassword" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
                    <input type="hidden" name="email" value="<?= htmlspecialchars($email ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label text-white small fw-bold"><?= __('profile_label_new_pwd') ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-warning">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="new_password"
                                   class="form-control bg-dark text-white border-secondary"
                                   placeholder="<?= htmlspecialchars(__('profile_placeholder_new_pwd')) ?>"
                                   minlength="6" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white small fw-bold"><?= __('profile_label_confirm_pwd') ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-warning">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="confirm_password"
                                   class="form-control bg-dark text-white border-secondary"
                                   placeholder="<?= htmlspecialchars(__('profile_placeholder_confirm_pwd')) ?>"
                                   minlength="6" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cinema w-100 py-2 fw-bold mb-3">
                        <i class="fas fa-sync-alt me-2"></i><?= __('auth_btn_confirm_reset') ?>
                    </button>

                    <div class="text-center">
                        <a href="index.php?c=auth&a=login" class="text-warning text-decoration-none small">
                            <i class="fas fa-arrow-left me-1"></i><?= __('auth_back_login') ?>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

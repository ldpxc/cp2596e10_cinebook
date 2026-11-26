<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card-cinema p-4 p-md-5 shadow-lg" style="background:#151828;border:1px solid #2d3356;">

                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 rounded-circle mb-3"
                         style="width:72px;height:72px;">
                        <i class="fas fa-key text-warning" style="font-size:28px;"></i>
                    </div>
                    <h4 class="text-white fw-bold mb-1"><?= __('auth_forgot_title') ?></h4>
                    <p class="text-muted small mb-0">
                        <?= __('auth_forgot_subtitle') ?>
                    </p>
                </div>

                <?php if (!empty($demoResetLink)): ?>
                    <div class="p-3 mb-4 rounded-3 border border-warning" style="background: rgba(255, 193, 7, 0.08);">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-magic text-warning me-2"></i>
                            <strong class="text-white small"><?= __('auth_demo_title') ?></strong>
                        </div>
                        <p class="text-light small mb-3" style="font-size: 13px;">
                            <?= __('auth_demo_desc') ?>
                        </p>
                        <a href="<?= htmlspecialchars($demoResetLink) ?>" class="btn btn-warning btn-sm fw-bold w-100 py-2">
                            <i class="fas fa-key me-1"></i> <?= __('auth_btn_reset_now') ?>
                        </a>
                    </div>
                <?php endif; ?>

                <form action="index.php?c=auth&a=forgotPassword" method="POST">
                    <?= Helper::csrfField() ?>
                    <div class="mb-4">
                        <label class="form-label text-white small fw-bold"><?= __('auth_label_email') ?></label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-warning">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email"
                                   class="form-control bg-dark text-white border-secondary"
                                   placeholder="email@example.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                   required autofocus>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cinema w-100 py-2 fw-bold mb-3">
                        <i class="fas fa-paper-plane me-2"></i><?= __('auth_btn_send_reset') ?>
                    </button>

                    <div class="text-center">
                        <a href="index.php?c=auth&a=login"
                           class="text-warning text-decoration-none small">
                            <i class="fas fa-arrow-left me-1"></i><?= __('auth_back_login') ?>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

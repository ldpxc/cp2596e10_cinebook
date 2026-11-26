<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <h2 class="h3 fw-bold text-white mb-0">
            <i class="fas fa-user-shield text-danger me-2"></i><?= __('admin_admins_title') ?>
        </h2>
        <span class="text-muted small"><?= __('admin_admins_subtitle') ?></span>
    </div>
    <button class="btn btn-cinema btn-sm" data-bs-toggle="modal" data-bs-target="#addAdminModal">
        <i class="fas fa-user-plus me-1"></i><?= __('admin_admins_add_btn') ?>
    </button>
</div>

<div class="modal fade" id="addAdminModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-secondary shadow-lg">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-user-plus text-danger me-2"></i><?= __('admin_admins_modal_title') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=admins" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create_admin">
                <div class="modal-body">
                    <div class="alert alert-warning border-warning small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        <?= __('admin_admins_notice') ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_admins_th_name') ?> *</label>
                        <input type="text" name="full_name" class="form-control bg-dark text-white border-secondary"
                               placeholder="<?= htmlspecialchars(__('auth_placeholder_fullname')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_admins_th_email') ?> *</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary"
                               placeholder="admin@cinebook.vn" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_admins_th_phone') ?></label>
                        <input type="text" name="phone" class="form-control bg-dark text-white border-secondary"
                               placeholder="09xxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small"><?= __('auth_label_password') ?> * <span class="text-muted"><?= __('admin_admins_password_hint') ?></span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="newAdminPassword" class="form-control bg-dark text-white border-secondary"
                                   placeholder="••••••" minlength="6" required>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="togglePasswordBtn">
                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger btn-sm fw-bold">
                        <i class="fas fa-user-plus me-1"></i><?= __('admin_admins_btn_submit') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-cinema p-4 shadow">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="text-white mb-0">
            <i class="fas fa-list me-1 text-danger"></i><?= __('admin_admins_list_title') ?>
            <span class="badge bg-danger ms-2"><?= count($admins) ?></span>
        </h6>
    </div>

    <?php if (empty($admins)): ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-user-shield fa-3x mb-3"></i>
            <p><?= __('admin_admins_empty') ?></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted small">
                        <th style="width: 50px;"><?= __('admin_reviews_th_no') ?></th>
                        <th><?= __('admin_admins_th_name') ?></th>
                        <th><?= __('admin_admins_th_email') ?></th>
                        <th><?= __('admin_admins_th_phone') ?></th>
                        <th><?= __('admin_admins_th_created') ?></th>
                        <th><?= __('admin_admins_th_tasks') ?></th>
                        <th><?= __('admin_reviews_th_status') ?></th>
                        <th class="text-end"><?= __('admin_reviews_th_action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $idx => $admin): ?>
                        <?php
                            $taskCount = (int)($admin['task_count'] ?? 0);
                            $isDisabled = ($admin['status'] ?? 'active') === 'disabled';
                        ?>
                        <tr>
                            <td class="text-muted small fw-bold"><?= $idx + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle <?= $isDisabled ? 'bg-secondary' : 'bg-danger' ?> d-flex align-items-center justify-content-center text-white fw-bold"
                                         style="width: 36px; height: 36px; font-size: 14px; flex-shrink: 0;">
                                        <?= mb_strtoupper(mb_substr($admin['full_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <strong class="text-white d-block"><?= htmlspecialchars($admin['full_name']) ?></strong>
                                        <?php if ((int)$admin['id'] === $currentUserId): ?>
                                            <span class="badge bg-success" style="font-size: 10px;"><i class="fas fa-user me-1"></i><?= __('admin_admins_badge_you') ?></span>
                                        <?php else: ?>
                                            <span class="badge <?= $isDisabled ? 'bg-secondary' : 'bg-danger' ?>" style="font-size: 10px;"><i class="fas fa-shield-alt me-1"></i><?= __('auth_role_admin') ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-info font-monospace small"><?= htmlspecialchars($admin['email']) ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($admin['phone'] ?? '-') ?></td>
                            <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($admin['created_at'])) ?></td>
                            <td>
                                <?php if ($taskCount > 0): ?>
                                    <span class="badge bg-info text-dark" title="<?= htmlspecialchars(__('admin_admins_has_tasks_title', ['count' => $taskCount])) ?>">
                                        <i class="fas fa-tasks me-1"></i><?= $taskCount ?> <?= __('admin_admins_tasks_count') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" title="<?= htmlspecialchars(__('admin_admins_no_tasks_title')) ?>">
                                        <i class="fas fa-check me-1"></i><?= __('admin_admins_no_tasks') ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isDisabled): ?>
                                    <span class="badge bg-danger"><i class="fas fa-ban me-1"></i><?= __('admin_admins_status_disabled') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i><?= __('admin_admins_active_status') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ((int)$admin['id'] !== $currentUserId): ?>
                                    <div class="d-inline-flex gap-1 align-items-center">

                                        <form action="index.php?c=admin&a=admins" method="POST" class="d-inline m-0">
                                            <?= Helper::csrfField() ?>
                                            <input type="hidden" name="action" value="toggle_admin">
                                            <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                                            <?php if ($isDisabled): ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="<?= htmlspecialchars(__('admin_admins_enable_btn')) ?>">
                                                    <i class="fas fa-user-check me-1"></i><?= __('admin_admins_enable_btn') ?>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="<?= htmlspecialchars(__('admin_admins_disable_btn')) ?>"
                                                        onclick="return confirm('<?= addslashes(__('admin_admins_confirm_disable', ['name' => htmlspecialchars($admin['full_name'])])) ?>');">
                                                    <i class="fas fa-user-slash me-1"></i><?= __('admin_admins_disable_btn') ?>
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                        <?php if ($taskCount > 0): ?>
                                            <button type="button" class="btn btn-sm btn-outline-secondary opacity-50"
                                                    style="cursor: not-allowed;"
                                                    title="<?= htmlspecialchars(__('admin_admins_cannot_delete_has_tasks')) ?>"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-trash-alt me-1"></i><?= __('admin_admins_delete_btn') ?>
                                            </button>
                                        <?php else: ?>
                                            <form action="index.php?c=admin&a=admins" method="POST" class="d-inline m-0"
                                                  onsubmit="return confirm('<?= addslashes(__('admin_admins_confirm_delete', ['name' => htmlspecialchars($admin['full_name'])])) ?>');">
                                                <?= Helper::csrfField() ?>
                                                <input type="hidden" name="action" value="delete_admin">
                                                <input type="hidden" name="admin_id" value="<?= $admin['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= htmlspecialchars(__('admin_admins_delete_btn')) ?>">
                                                    <i class="fas fa-trash-alt me-1"></i><?= __('admin_admins_delete_btn') ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small"><i class="fas fa-lock me-1"></i><?= __('admin_admins_cannot_self_delete') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="card-cinema p-4 mt-4 shadow border border-secondary">
    <h6 class="text-warning mb-3"><i class="fas fa-info-circle me-2"></i><?= __('admin_admins_permissions_title') ?></h6>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-film text-danger mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_movies') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_movies') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-building text-warning mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_theaters') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_theaters') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-calendar-alt text-info mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_showtimes') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_showtimes') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-users text-success mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_customers') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_customers') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-chart-bar text-primary mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_reports') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_reports') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-user-shield text-danger mt-1"></i>
                <div>
                    <strong class="text-white small"><?= __('admin_manage_admins') ?></strong>
                    <div class="text-muted" style="font-size: 11px;"><?= __('admin_admins_perm_admins') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('newAdminPassword');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

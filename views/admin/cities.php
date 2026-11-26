<?php

require_once __DIR__ . '/../layouts/admin_header.php';
$e = fn($v) => htmlspecialchars((string)$v);
?>

<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <div>
        <h2 class="h3 fw-bold text-white mb-1"><i class="fas fa-city text-danger me-2"></i><?= __('city_title') ?></h2>
        <p class="text-muted small mb-0"><?= __('city_subtitle') ?></p>
    </div>
</div>

<div class="row g-3">

    <div class="col-lg-4">
        <div class="card-cinema p-3 border border-secondary">
            <h6 class="text-danger fw-bold mb-3"><i class="fas fa-plus me-2"></i><?= __('city_add_title') ?></h6>
            <form method="POST" action="index.php?c=city&a=index">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create">
                <label class="form-label small text-muted"><?= __('city_name') ?></label>
                <input type="text" name="name" maxlength="100" required class="form-control bg-dark text-white border-secondary mb-3" placeholder="<?= __('city_name_ph') ?>">
                <button class="btn btn-danger w-100"><i class="fas fa-save me-1"></i><?= __('city_btn_add') ?></button>
            </form>
            <p class="text-muted small mt-3 mb-0"><i class="fas fa-info-circle me-1"></i><?= __('city_note') ?></p>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-cinema border border-secondary">
            <form method="GET" action="index.php" class="p-3 border-bottom border-secondary d-flex gap-2">
                <input type="hidden" name="c" value="city"><input type="hidden" name="a" value="index">
                <input type="text" name="keyword" value="<?= $e($keyword) ?>" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="<?= __('city_search_ph') ?>">
                <button class="btn btn-sm btn-outline-light"><i class="fas fa-search"></i></button>
            </form>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small">
                            <th>#</th><th><?= __('city_name') ?></th>
                            <th class="text-center"><?= __('city_th_theaters') ?></th>
                            <th class="text-center"><?= __('city_th_users') ?></th>
                            <th class="text-end"><?= __('inv_th_actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($cities)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4"><?= __('city_empty') ?></td></tr>
                    <?php endif; ?>
                    <?php foreach ($cities as $i => $c): ?>
                        <tr>
                            <td class="text-muted small"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= $e($c['name']) ?></td>
                            <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$c['theater_count'] ?></span></td>
                            <td class="text-center"><?= (int)$c['user_count'] ?></td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editCity<?= (int)$c['id'] ?>"><i class="fas fa-edit"></i></button>
                                <?php if ((int)$c['theater_count'] === 0): ?>
                                <form method="POST" action="index.php?c=city&a=index" class="d-inline" onsubmit="return confirm('<?= $e(__('city_confirm_delete', ['name' => $c['name']])) ?>');">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                                <?php else: ?>
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="<?= __('city_cannot_delete') ?>"><i class="fas fa-lock"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($cities as $c): ?>
<div class="modal fade" id="editCity<?= (int)$c['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="index.php?c=city&a=index" class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-edit text-warning me-2"></i><?= __('city_edit_title') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <label class="form-label small text-muted"><?= __('city_name') ?></label>
                <input type="text" name="name" maxlength="100" required value="<?= $e($c['name']) ?>" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_close') ?></button>
                <button class="btn btn-warning btn-sm"><i class="fas fa-save me-1"></i><?= __('city_btn_save') ?></button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

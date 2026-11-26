<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-utensils text-danger me-2"></i><?= __('admin_food_title') ?></h2>
    <button class="btn btn-cinema btn-sm" data-bs-toggle="modal" data-bs-target="#addFoodModal">
        <i class="fas fa-plus me-1"></i><?= __('admin_food_add_btn') ?>
    </button>
</div>

<div class="modal fade" id="addFoodModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><?= __('admin_food_modal_add') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=food" method="POST">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_food_name') ?></label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_food_name_placeholder')) ?>" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small"><?= __('admin_food_category') ?></label>
                            <select name="category" class="form-select bg-dark text-white border-secondary" required>
                                <option value="combo"><?= __('admin_food_cat_combo') ?></option>
                                <option value="popcorn"><?= __('admin_food_cat_popcorn') ?></option>
                                <option value="drink"><?= __('admin_food_cat_drink') ?></option>
                                <option value="snack"><?= __('admin_food_cat_snack') ?></option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small"><?= __('admin_food_price') ?></label>
                            <input type="number" name="price" class="form-control bg-dark text-white border-secondary" placeholder="79000" step="1000" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_food_image') ?></label>
                        <input type="url" name="image_url" class="form-control bg-dark text-white border-secondary" placeholder="https://...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small"><?= __('admin_food_desc') ?></label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="2" placeholder="<?= htmlspecialchars(__('admin_food_desc_placeholder')) ?>"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger btn-sm"><?= __('admin_food_add_btn') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="food">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark text-muted border-secondary"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_food_placeholder_search')) ?>" value="<?= htmlspecialchars($filterKeyword ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_food_category') ?></option>
                <option value="combo" <?= ($filterCategory ?? '') === 'combo' ? 'selected' : '' ?>><?= __('admin_food_cat_combo') ?></option>
                <option value="popcorn" <?= ($filterCategory ?? '') === 'popcorn' ? 'selected' : '' ?>><?= __('admin_food_cat_popcorn') ?></option>
                <option value="drink" <?= ($filterCategory ?? '') === 'drink' ? 'selected' : '' ?>><?= __('admin_food_cat_drink') ?></option>
                <option value="snack" <?= ($filterCategory ?? '') === 'snack' ? 'selected' : '' ?>><?= __('admin_food_cat_snack') ?></option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="is_active" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_food_status') ?></option>
                <option value="1" <?= ($filterIsActive !== null && $filterIsActive === 1) ? 'selected' : '' ?>><?= __('admin_food_active') ?></option>
                <option value="0" <?= ($filterIsActive !== null && $filterIsActive === 0) ? 'selected' : '' ?>><?= __('admin_food_inactive') ?></option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
            <a href="index.php?c=admin&a=food" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
        </div>
    </form>
</div>

<div class="card-cinema p-4 shadow">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;"><?= __('admin_reviews_th_no') ?></th>
                    <th style="width: 70px;"><?= __('admin_movie_th_poster') ?></th>
                    <th><?= __('admin_food_name') ?></th>
                    <th><?= __('admin_food_category') ?></th>
                    <th><?= __('admin_food_price') ?></th>
                    <th><?= __('admin_food_desc') ?></th>
                    <th><?= __('admin_food_status') ?></th>
                    <th class="text-end"><?= __('admin_reviews_th_action') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($foods)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-utensils fa-2x mb-2 d-block"></i><?= __('admin_food_empty') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($foods as $idx => $f): ?>
                    <?php $transF = Language::translateFood($f); ?>
                    <tr>
                        <td class="small text-muted fw-bold"><?= $idx + 1 ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($f['image_url'] ?? 'https://images.unsplash.com/photo-1572177812156-58036aae439c?w=100') ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                        </td>
                        <td><strong class="text-white"><?= htmlspecialchars($transF['name']) ?></strong></td>
                        <td>
                            <span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($f['category']) ?></span>
                        </td>
                        <td class="text-warning fw-bold"><?= Helper::formatMoney($f['price']) ?></td>
                        <td class="small text-muted"><?= htmlspecialchars($transF['description'] ?? '') ?></td>
                        <td>
                            <?php if ($f['is_active']): ?>
                                <span class="badge bg-success"><?= __('admin_food_active') ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger"><?= __('admin_food_inactive') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap" style="min-width: 105px;">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editFoodModal<?= $f['id'] ?>" title="<?= htmlspecialchars(__('btn_edit')) ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="index.php?c=admin&a=food" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('<?= addslashes(__('admin_food_confirm_delete')) ?>');">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= htmlspecialchars(__('btn_delete')) ?>"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>

                            <div class="modal fade text-start" id="editFoodModal<?= $f['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-white border-secondary">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title"><?= __('admin_food_edit_modal') ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="index.php?c=admin&a=food" method="POST">
                                            <?= Helper::csrfField() ?>
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="id" value="<?= $f['id'] ?>">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small"><?= __('admin_food_name') ?></label>
                                                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($f['name']) ?>" required>
                                                </div>

                                                <div class="row g-2 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label small"><?= __('admin_food_category') ?></label>
                                                        <select name="category" class="form-select bg-dark text-white border-secondary" required>
                                                            <option value="combo" <?= $f['category'] === 'combo' ? 'selected' : '' ?>><?= __('admin_food_cat_combo') ?></option>
                                                            <option value="popcorn" <?= $f['category'] === 'popcorn' ? 'selected' : '' ?>><?= __('admin_food_cat_popcorn') ?></option>
                                                            <option value="drink" <?= $f['category'] === 'drink' ? 'selected' : '' ?>><?= __('admin_food_cat_drink') ?></option>
                                                            <option value="snack" <?= $f['category'] === 'snack' ? 'selected' : '' ?>><?= __('admin_food_cat_snack') ?></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small"><?= __('admin_food_price') ?></label>
                                                        <input type="number" name="price" class="form-control bg-dark text-white border-secondary" value="<?= $f['price'] ?>" step="1000" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small"><?= __('admin_food_image') ?></label>
                                                    <input type="url" name="image_url" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($f['image_url'] ?? '') ?>">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label small"><?= __('admin_food_desc') ?></label>
                                                    <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="2"><?= htmlspecialchars($f['description'] ?? '') ?></textarea>
                                                </div>

                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeSwitch<?= $f['id'] ?>" <?= $f['is_active'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label small" for="activeSwitch<?= $f['id'] ?>"><?= __('admin_food_active') ?></label>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-secondary">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                                                <button type="submit" class="btn btn-danger btn-sm"><?= __('admin_food_update_btn') ?></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

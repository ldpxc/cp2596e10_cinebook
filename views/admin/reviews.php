<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-comments text-danger me-2"></i><?= __('admin_reviews_title') ?></h2>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="reviews">
        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark text-muted border-secondary"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_reviews_placeholder')) ?>" value="<?= htmlspecialchars($filterKeyword ?? '') ?>">
            </div>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_reviews_all_status') ?></option>
                <option value="approved" <?= ($filterStatus ?? '') === 'approved' ? 'selected' : '' ?>><?= __('admin_reviews_approved') ?></option>
                <option value="pending" <?= ($filterStatus ?? '') === 'pending' ? 'selected' : '' ?>><?= __('admin_reviews_hidden') ?></option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
            <a href="index.php?c=admin&a=reviews" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
        </div>
    </form>
</div>

<div class="card-cinema p-4 shadow">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;"><?= __('admin_reviews_th_no') ?></th>
                    <th><?= __('admin_reviews_th_movie') ?></th>
                    <th><?= __('admin_reviews_th_user') ?></th>
                    <th><?= __('admin_reviews_th_rating') ?></th>
                    <th><?= __('admin_reviews_th_comment') ?></th>
                    <th><?= __('admin_reviews_th_time') ?></th>
                    <th><?= __('admin_reviews_th_status') ?></th>
                    <th class="text-end"><?= __('admin_reviews_th_action') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="fas fa-comment-slash fa-2x mb-2 d-block"></i><?= __('admin_reviews_empty') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($reviews as $idx => $rev): ?>
                    <tr>
                        <td class="small text-muted fw-bold"><?= $idx + 1 ?></td>
                        <td><strong class="text-white"><?= htmlspecialchars(Language::translateMovieTitle((int)($rev['movie_id'] ?? 0), $rev['movie_title'] ?? '')) ?></strong></td>
                        <td>
                            <div><?= htmlspecialchars($rev['user_name']) ?></div>
                            <span class="text-muted small" style="font-size: 11px;"><?= htmlspecialchars($rev['user_email']) ?></span>
                        </td>
                        <td class="text-warning small font-monospace fw-bold">
                            <i class="fas fa-star text-warning"></i> <?= $rev['rating'] ?>/5
                        </td>
                        <td class="small text-light" style="max-width: 300px;">
                            <?= htmlspecialchars($rev['comment'] ?? __('admin_reviews_no_text')) ?>
                        </td>
                        <td class="small text-muted"><?= Helper::formatDateTime($rev['created_at']) ?></td>
                        <td>
                            <?php if ($rev['status'] === 'approved'): ?>
                                <span class="badge bg-success"><?= __('admin_reviews_approved') ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= __('admin_reviews_hidden') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($rev['status'] === 'approved'): ?>
                                <a href="index.php?c=admin&a=reviews&reject=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-warning" title="<?= htmlspecialchars(__('admin_reviews_hide_title')) ?>"><i class="fas fa-eye-slash"></i></a>
                            <?php else: ?>
                                <a href="index.php?c=admin&a=reviews&approve=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-success" title="<?= htmlspecialchars(__('admin_reviews_approve_title')) ?>"><i class="fas fa-check"></i></a>
                            <?php endif; ?>
                            <a href="index.php?c=admin&a=reviews&delete=<?= $rev['id'] ?>" class="btn btn-sm btn-outline-danger ms-1" onclick="return confirm('<?= addslashes(__('admin_reviews_confirm_delete')) ?>');" title="<?= htmlspecialchars(__('btn_delete')) ?>"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-film text-danger me-2"></i><?= __('admin_manage_movies') ?></h2>
    <div class="d-flex gap-2">
        <a href="index.php?c=admin&a=movie_meta" class="btn btn-outline-light btn-sm"><i class="fas fa-tags me-1"></i><?= __('meta_btn_manage') ?></a>
        <button class="btn btn-cinema btn-sm" data-bs-toggle="modal" data-bs-target="#addMovieModal">
            <i class="fas fa-plus me-1"></i><?= __('admin_add_movie') ?>
        </button>
    </div>
</div>

<div class="modal fade" id="addMovieModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="fas fa-plus-circle text-danger me-2"></i><?= __('admin_movie_modal_create') ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?c=admin&a=movies" method="POST" enctype="multipart/form-data">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body">
                    <?php $m = null; include __DIR__ . '/partials/movie_form.php'; ?>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                    <button type="submit" class="btn btn-danger btn-sm"><?= __('admin_add_movie') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card-cinema p-3 mb-4 shadow-sm border border-secondary">
    <form action="index.php" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="c" value="admin">
        <input type="hidden" name="a" value="movies">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-dark text-muted border-secondary"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('admin_movie_search_placeholder')) ?>" value="<?= htmlspecialchars($filterKeyword ?? '') ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="genre_id" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('movie_filter_genre') ?></option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= (!empty($filterGenreId) && $filterGenreId == $g['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars(Language::translateGenre($g['name'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary">
                <option value=""><?= __('admin_movie_status') ?></option>
                <option value="now_showing" <?= ($filterStatus ?? '') === 'now_showing' ? 'selected' : '' ?>><?= __('nav_now_showing') ?></option>
                <option value="coming_soon" <?= ($filterStatus ?? '') === 'coming_soon' ? 'selected' : '' ?>><?= __('nav_coming_soon') ?></option>
                <option value="ended" <?= ($filterStatus ?? '') === 'ended' ? 'selected' : '' ?>><?= __('admin_movie_status_ended') ?></option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-danger flex-fill"><i class="fas fa-filter me-1"></i><?= __('btn_filter') ?></button>
            <a href="index.php?c=admin&a=movies" class="btn btn-sm btn-outline-secondary" title="<?= htmlspecialchars(__('btn_clear_filter')) ?>"><i class="fas fa-redo"></i></a>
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
                    <th><?= __('admin_movie_th_title') ?></th>
                    <th><?= __('admin_movie_th_duration') ?></th>
                    <th><?= __('admin_movie_age_rating') ?></th>
                    <th><?= __('admin_movie_th_release') ?></th>
                    <th><?= __('admin_movie_th_status') ?></th>
                    <th><?= __('admin_movie_th_rating') ?></th>
                    <th class="text-end"><?= __('admin_movie_th_actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movies)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="fas fa-film fa-2x mb-2 d-block"></i><?= __('admin_movie_empty_filtered') ?>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($movies as $idx => $m): ?>
                    <tr>
                        <td class="text-muted small"><?= $idx + 1 ?></td>
                        <td>
                            <img src="<?= htmlspecialchars($m['poster_url']) ?>" alt="" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;" onerror="this.src='assets/images/posters/mai.jpg'">
                        </td>
                        <td>
                            <strong class="text-white d-block"><?= htmlspecialchars(Language::translateMovieTitle((int)$m['id'], $m['title'])) ?></strong>
                            <span class="text-muted small"><?= htmlspecialchars(Language::translateMovieLanguage($m['language'])) ?></span>
                        </td>
                        <td class="text-nowrap"><?= __('movie_duration_unit', ['minutes' => $m['duration_minutes']]) ?></td>
                        <td><span class="badge bg-danger"><?= htmlspecialchars($m['age_rating']) ?></span></td>
                        <td class="small text-nowrap">
                            <div><?= Helper::formatDate($m['release_date']) ?></div>
                            <?php if (!empty($m['end_date'])): ?><div class="text-muted">→ <?= Helper::formatDate($m['end_date']) ?></div><?php endif; ?>
                        </td>
                        <td>
                            <?php if ($m['status'] === 'now_showing'): ?>
                                <span class="badge bg-success"><?= __('nav_now_showing') ?></span>
                            <?php elseif ($m['status'] === 'ended'): ?>
                                <span class="badge bg-secondary"><?= __('admin_movie_status_ended') ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><?= __('nav_coming_soon') ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (empty($m['average_rating']) || (float)$m['average_rating'] <= 0): ?>
                                <span class="badge bg-secondary text-light fw-normal"><i class="far fa-star me-1"></i><?= __('admin_movie_no_rating') ?></span>
                            <?php else: ?>
                                <span class="text-warning small fw-bold"><i class="fas fa-star me-1"></i><?= number_format((float)$m['average_rating'], 1) ?> / 5.0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap" style="min-width: 105px;">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editMovieModal<?= $m['id'] ?>" title="<?= htmlspecialchars(__('admin_edit_movie')) ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="index.php?c=admin&a=movies" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('<?= addslashes(__('admin_movie_confirm_delete')) ?>');">
                                    <?= Helper::csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?= htmlspecialchars(__('admin_delete_movie')) ?>"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($movies as $m): ?>
    <div class="modal fade text-start" id="editMovieModal<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary shadow-lg">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title"><i class="fas fa-edit text-warning me-2"></i><?= __('admin_movie_edit_modal_title') ?> #<?= $m['id'] ?> - <?= htmlspecialchars($m['title']) ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="index.php?c=admin&a=movies" method="POST" enctype="multipart/form-data">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <div class="modal-body">
                        <?php include __DIR__ . '/partials/movie_form.php'; ?>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal"><?= __('btn_cancel') ?></button>
                        <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold"><?= __('admin_movie_save_btn') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
document.addEventListener('input', function (e) {
    if (!e.target.classList.contains('people-filter')) return;
    const q = e.target.value.trim().toLowerCase();
    e.target.nextElementSibling.querySelectorAll('.people-item').forEach(function (el) {
        el.style.display = el.textContent.toLowerCase().includes(q) ? 'block' : 'none';
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

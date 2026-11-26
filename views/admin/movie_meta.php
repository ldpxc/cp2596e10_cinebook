<?php

require_once __DIR__ . '/../layouts/admin_header.php';

$tabs = [
    'genres'    => ['fa-theater-masks', 'meta_tab_genres'],
    'languages' => ['fa-language', 'meta_tab_languages'],
    'actors'    => ['fa-user-friends', 'meta_tab_actors'],
    'directors' => ['fa-video', 'meta_tab_directors'],
];
$isPeople = $tab === 'actors' || $tab === 'directors';
$rows = $tab === 'genres' ? $genres : ($tab === 'languages' ? $languages : $people);
$countKey = $tab === 'actors' ? 'actor_count' : ($tab === 'directors' ? 'director_count' : 'movie_count');
$input = 'form-control form-control-sm bg-dark text-white border-secondary';
?>

<div class="d-flex justify-content-between align-items-center pt-2 pb-3 mb-4 border-bottom border-secondary">
    <h2 class="h3 fw-bold text-white mb-0"><i class="fas fa-tags text-danger me-2"></i><?= __('meta_page_title') ?></h2>
    <a href="index.php?c=admin&a=movies" class="btn btn-sm btn-outline-light"><i class="fas fa-film me-1"></i><?= __('admin_nav_movies') ?></a>
</div>

<ul class="nav nav-pills mb-4 gap-2">
    <?php foreach ($tabs as $key => [$icon, $label]): ?>
        <li class="nav-item">
            <a class="nav-link <?= $tab === $key ? 'active bg-danger' : 'text-light border border-secondary' ?>" href="index.php?c=admin&a=movie_meta&tab=<?= $key ?>">
                <i class="fas <?= $icon ?> me-1"></i><?= __($label) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="card-cinema p-4 shadow">

    <form method="POST" action="index.php?c=admin&a=movie_meta&tab=<?= $tab ?>" class="row g-2 mb-4">
        <?= Helper::csrfField() ?>
        <input type="hidden" name="entity" value="<?= $tab ?>">
        <input type="hidden" name="action" value="create">
        <div class="col-md-6">
            <input type="text" name="name" class="<?= $input ?>" maxlength="150" required placeholder="<?= htmlspecialchars(__('meta_new_placeholder_' . $tab)) ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-plus me-1"></i><?= __('meta_add') ?></button>
        </div>
    </form>

    <p class="text-muted small mb-3"><i class="fas fa-info-circle me-1"></i><?= __('meta_hint_in_use') ?><?= $tab === 'languages' ? ' ' . __('meta_hint_languages') : '' ?></p>

    <?php if ($isPeople): ?>
        <form method="GET" class="row g-2 mb-3">
            <input type="hidden" name="c" value="admin">
            <input type="hidden" name="a" value="movie_meta">
            <input type="hidden" name="tab" value="<?= $tab ?>">
            <div class="col-md-4">
                <input type="text" name="keyword" class="<?= $input ?>" value="<?= htmlspecialchars($keyword) ?>" placeholder="<?= htmlspecialchars(__('meta_search_people')) ?>">
            </div>
            <div class="col-auto"><button class="btn btn-sm btn-outline-light"><i class="fas fa-search"></i></button></div>
        </form>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 50px;">#</th>
                    <th><?= __('meta_th_name') ?></th>
                    <th><?= __($tab === 'actors' ? 'meta_th_as_actor' : ($tab === 'directors' ? 'meta_th_as_director' : 'meta_th_movie_count')) ?></th>
                    <th class="text-end"><?= __('admin_movie_th_actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4"><?= __('meta_empty') ?></td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $i => $r): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td>
                            <form method="POST" action="index.php?c=admin&a=movie_meta&tab=<?= $tab ?>" class="d-flex gap-2 m-0">
                                <?= Helper::csrfField() ?>
                                <input type="hidden" name="entity" value="<?= $tab ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="text" name="name" class="<?= $input ?>" maxlength="150" required value="<?= htmlspecialchars($r['name']) ?>">
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="<?= htmlspecialchars(__('btn_update')) ?>"><i class="fas fa-save"></i></button>
                            </form>
                        </td>
                        <td><span class="badge bg-secondary"><?= (int)$r[$countKey] ?></span></td>
                        <?php $inUse = (int)$r[$countKey] > 0; ?>
                        <td class="text-end">
                            <form method="POST" action="index.php?c=admin&a=movie_meta&tab=<?= $tab ?>" class="d-inline m-0"
                                  onsubmit="return confirm('<?= addslashes(__('meta_confirm_delete')) ?>');">
                                <?= Helper::csrfField() ?>
                                <input type="hidden" name="entity" value="<?= $tab ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" <?= $inUse ? 'disabled title="' . htmlspecialchars(__('meta_in_use')) . '"' : '' ?>><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>

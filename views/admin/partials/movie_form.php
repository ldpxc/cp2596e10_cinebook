<?php

$m = $m ?? null;
$sel = fn(string $k, $d = '') => htmlspecialchars((string)($m[$k] ?? $d));
$genreIds = $m['genre_ids'] ?? [];
$actorIds = $m['actor_ids'] ?? [];
$directorIds = $m['director_ids'] ?? [];
$currentLang = $m['language'] ?? 'Tiếng Việt';
$langNames = array_column($languages, 'name');
$input = 'form-control bg-dark text-white border-secondary';
$select = 'form-select bg-dark text-white border-secondary';
?>
<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label class="form-label small"><?= __('admin_movie_title') ?> *</label>
        <input type="text" name="title" class="<?= $input ?>" value="<?= $sel('title') ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small"><?= __('admin_movie_duration') ?> *</label>
        <input type="number" name="duration_minutes" min="1" class="<?= $input ?>" value="<?= $sel('duration_minutes') ?>" placeholder="120" required>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label class="form-label small"><?= __('movie_filter_language') ?> *</label>
        <select name="language" class="<?= $select ?>" required>
            <?php if ($currentLang !== '' && !in_array($currentLang, $langNames, true)): ?>
                <option value="<?= htmlspecialchars($currentLang) ?>" selected><?= htmlspecialchars($currentLang) ?></option>
            <?php endif; ?>
            <?php foreach ($languages as $l): ?>
                <option value="<?= htmlspecialchars($l['name']) ?>" <?= $currentLang === $l['name'] ? 'selected' : '' ?>><?= htmlspecialchars($l['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label small"><?= __('admin_movie_age_rating') ?></label>
        <select name="age_rating" class="<?= $select ?>">
            <?php foreach (['P', 'K', 'C13', 'C16', 'C18'] as $ar): ?>
                <option value="<?= $ar ?>" <?= ($m['age_rating'] ?? 'P') === $ar ? 'selected' : '' ?>><?= __('admin_age_rating_' . $ar) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label small"><?= __('admin_movie_release_date') ?> *</label>
        <input type="date" name="release_date" class="<?= $input ?>" value="<?= $sel('release_date') ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small"><?= __('admin_movie_end_date') ?></label>
        <input type="date" name="end_date" class="<?= $input ?>" value="<?= $sel('end_date') ?>">
        <div class="form-text text-muted small" style="font-size: 11px;"><?= __('admin_movie_status_auto_hint') ?></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label small"><?= __('admin_movie_poster_upload') ?><?= $m ? '' : ' *' ?></label>
        <input type="file" name="poster_file" accept="image/jpeg,image/png,image/webp,image/gif" class="<?= $input ?>">
        <div class="form-text text-muted small" style="font-size: 11px;"><?= __('admin_movie_poster_upload_hint') ?></div>
        <label class="form-label small mt-2 mb-1 text-muted"><?= __('admin_movie_poster_url_label') ?></label>
        <input type="text" name="poster_url" class="<?= $input ?>" value="<?= $sel('poster_url') ?>" placeholder="<?= htmlspecialchars(__('admin_movie_poster_url_placeholder')) ?>">
        <?php if ($m && !empty($m['poster_url'])): ?>
            <img src="<?= htmlspecialchars($m['poster_url']) ?>" alt="Preview" class="mt-2" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #555;" onerror="this.src='assets/images/posters/mai.jpg'">
        <?php endif; ?>
    </div>
    <div class="col-md-6">
        <label class="form-label small"><?= __('admin_movie_trailer') ?></label>
        <input type="url" name="trailer_url" class="<?= $input ?>" value="<?= $sel('trailer_url') ?>" placeholder="https://www.youtube.com/watch?v=...">
    </div>
</div>

<div class="mb-3">
    <label class="form-label small"><?= __('admin_movie_genres') ?></label>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($genres as $g): ?>
            <label class="small text-light me-2">
                <input type="checkbox" name="genres[]" value="<?= $g['id'] ?>" <?= in_array((int)$g['id'], $genreIds, true) ? 'checked' : '' ?>>
                <?= htmlspecialchars(Language::translateGenre($g['name'])) ?>
            </label>
        <?php endforeach; ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <?php foreach (['directors' => [$directorIds, 'admin_movie_director'], 'actors' => [$actorIds, 'admin_movie_cast']] as $field => [$chosen, $labelKey]): ?>
        <div class="col-md-6">
            <label class="form-label small"><?= __($labelKey) ?></label>
            <input type="text" class="form-control form-control-sm bg-dark text-white border-secondary mb-1 people-filter" placeholder="<?= htmlspecialchars(__('admin_movie_people_filter')) ?>">
            <div class="border border-secondary rounded p-2 people-box" style="max-height: 140px; overflow-y: auto;">
                <?php

                $flag = $field === 'actors' ? 'is_actor' : 'is_director';
                $list = array_filter($people, fn($p) => !empty($p[$flag]) || in_array((int)$p['id'], $chosen, true));
                ?>
                <?php foreach ($list as $p): ?>
                    <label class="small text-light people-item" style="display: block;">
                        <input type="checkbox" name="<?= $field ?>[]" value="<?= $p['id'] ?>" <?= in_array((int)$p['id'], $chosen, true) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($p['name']) ?>
                    </label>
                <?php endforeach; ?>
                <?php if (empty($list)): ?>
                    <span class="text-muted small"><?= __('admin_movie_people_empty') ?></span>
                <?php endif; ?>
            </div>
            <a href="index.php?c=admin&a=movie_meta&tab=<?= $field ?>" class="small text-warning"><i class="fas fa-plus-circle me-1"></i><?= __('admin_movie_manage_' . $field) ?></a>
        </div>
    <?php endforeach; ?>
</div>

<div class="mb-3">
    <label class="form-label small"><?= __('admin_movie_synopsis') ?> *</label>
    <textarea name="synopsis" class="<?= $input ?>" rows="3" required><?= $sel('synopsis') ?></textarea>
</div>

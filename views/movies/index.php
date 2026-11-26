<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">

    <div class="card-cinema p-4 mb-4 shadow" style="background-color: #151828; border: 1px solid #2d3356;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <h4 class="text-white fw-bold mb-0">
                <?php if (($filters['status'] ?? '') === 'coming_soon'): ?>
                    <i class="fas fa-calendar-alt text-danger me-2"></i><?= __('nav_coming_soon') ?>
                <?php elseif (($filters['status'] ?? '') === 'active'): ?>
                    <i class="fas fa-search text-danger me-2"></i><?= __('movie_search_results') ?>
                <?php else: ?>
                    <i class="fas fa-video text-danger me-2"></i><?= __('nav_now_showing') ?>
                <?php endif; ?>
            </h4>
            <span class="text-light small" style="color: #cbd5e1 !important;">
                <?= __('movie_filter_subtitle') ?>
            </span>
        </div>

        <form action="index.php" method="GET" class="row g-3">
            <input type="hidden" name="c" value="movie">
            <input type="hidden" name="a" value="index">
            <input type="hidden" name="status" value="<?= ($filters['status'] ?? '') === 'active' ? '' : htmlspecialchars($filters['status'] ?? 'now_showing') ?>">

            <div class="col-md-4 col-12">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_keyword') ?></label>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('movie_filter_keyword_placeholder')) ?>" value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>" style="background-color: #1a1e36 !important; color: #fff !important;">
            </div>

            <div class="col-md-2 col-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_city') ?></label>
                <select name="city_id" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($filters['city_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars(Language::translateCity($c['name'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_theater') ?></label>
                <select name="theater_id" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($theaters as $th): ?>
                        <option value="<?= $th['id'] ?>" <?= ($filters['theater_id'] == $th['id']) ? 'selected' : '' ?>><?= htmlspecialchars($th['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_genre') ?></label>
                <select name="genre_id" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>" <?= ($filters['genre_id'] == $g['id']) ? 'selected' : '' ?>><?= htmlspecialchars(Language::translateGenre($g['name'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_language') ?></label>
                <select name="language" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($languages as $bl): ?>
                        <option value="<?= htmlspecialchars($bl) ?>" <?= ($filters['language'] === $bl) ? 'selected' : '' ?>><?= htmlspecialchars($bl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 col-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_min_rating') ?></label>
                <select name="min_rating" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('filter_all') ?></option>
                    <option value="4.5" <?= ($filters['min_rating'] == 4.5) ? 'selected' : '' ?>><?= __('rating_stars', ['stars' => '4.5']) ?></option>
                    <option value="4.0" <?= ($filters['min_rating'] == 4.0) ? 'selected' : '' ?>><?= __('rating_stars', ['stars' => '4.0']) ?></option>
                    <option value="3.0" <?= ($filters['min_rating'] == 3.0) ? 'selected' : '' ?>><?= __('rating_stars', ['stars' => '3.0']) ?></option>
                </select>
            </div>

            <div class="col-md-3 col-sm-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_filter_date') ?></label>
                <input type="date" name="show_date" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($filters['show_date'] ?? '') ?>" style="background-color: #1a1e36 !important; color: #fff !important;">
            </div>

            <div class="col-md-3 col-sm-6">
                <label class="form-label text-white fw-semibold small mb-1" style="color: #f8fafc !important;"><?= __('movie_sort_label') ?></label>
                <select name="sort" class="form-select bg-dark text-white border-secondary" style="background-color: #1a1e36 !important; color: #fff !important;">
                    <option value=""><?= __('movie_sort_default') ?></option>
                    <?php foreach (['release_desc', 'release_asc', 'rating_desc', 'title_asc'] as $so): ?>
                        <option value="<?= $so ?>" <?= (($filters['sort'] ?? '') === $so) ? 'selected' : '' ?>><?= __('movie_sort_' . $so) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6 col-sm-12 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-cinema flex-grow-1 py-2 fw-bold">
                    <i class="fas fa-search me-2"></i><?= __('btn_apply_filter') ?>
                </button>
                <a href="index.php?c=movie&a=index<?= ($filters['status'] ?? '') === 'active' ? '' : '&status=' . htmlspecialchars($filters['status'] ?? 'now_showing') ?>" class="btn btn-outline-secondary py-2 text-white border-secondary">
                    <i class="fas fa-redo"></i> <?= __('btn_clear_filter') ?>
                </a>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-white fw-bold mb-0"><?= __('movies_found_count', ['count' => '<span class="text-danger">' . count($movies) . '</span>']) ?></h5>
    </div>

    <?php if (empty($movies)): ?>
        <div class="card-cinema p-5 text-center my-4" style="background-color: #151828;">
            <i class="fas fa-film text-secondary fa-3x mb-3"></i>
            <h5 class="text-white"><?= __('movie_empty_title') ?></h5>
            <p class="text-light small" style="color: #cbd5e1 !important;"><?= __('movie_empty_desc') ?></p>
            <a href="index.php?c=movie&a=index" class="btn btn-sm btn-outline-danger mt-2"><?= __('btn_view_all_movies') ?></a>
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach ($movies as $movie): ?>
                <div class="col">
                    <div class="movie-card h-100 shadow">
                        <div class="movie-poster-wrap">
                            <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                            <span class="badge-age bg-danger"><?= htmlspecialchars($movie['age_rating']) ?></span>
                            <?php if ($movie['average_rating'] > 0): ?>
                                <span class="badge-rating"><i class="fas fa-star me-1"></i><?= $movie['average_rating'] ?></span>
                            <?php endif; ?>

                            <div class="movie-overlay">
                                <?php if (!empty($movie['trailer_url'])): ?>
                                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>" data-title="<?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>">
                                        <i class="fas fa-play me-1"></i>Trailer
                                    </button>
                                <?php endif; ?>
                                <?php if (($movie['status'] ?? '') === 'coming_soon'): ?>
                                    <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                        <i class="fas fa-info-circle me-1"></i><?= __('btn_view_details') ?>
                                    </a>
                                <?php else: ?>
                                    <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="btn btn-sm btn-cinema rounded-pill px-4">
                                        <i class="fas fa-ticket-alt me-1"></i><?= __('btn_book_now') ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="p-3">
                            <h6 class="text-white fw-bold mb-2 text-truncate" title="<?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>">
                                <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="text-white text-decoration-none">
                                    <?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>
                                </a>
                            </h6>
                            <div class="d-flex justify-content-between align-items-center small mb-1" style="color: #cbd5e1;">
                                <span><i class="far fa-clock text-danger me-1"></i><?= __('movie_duration_unit', ['minutes' => $movie['duration_minutes']]) ?></span>
                                <span class="badge bg-dark border border-secondary text-warning fw-normal" style="font-size: 11px;">
                                    <i class="fas fa-star me-1"></i><?= $movie['average_rating'] ?>
                                </span>
                            </div>
                            <div class="small text-light" style="color: #e2e8f0 !important; font-size: 0.85rem; line-height: 1.4;">
                                <i class="fas fa-closed-captioning text-warning me-1"></i><?= htmlspecialchars(Language::translateLanguage($movie['language'])) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

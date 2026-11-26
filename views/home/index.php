<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mb-5">
    <div id="heroCarousel" class="carousel slide carousel-fade shadow-lg rounded-4 overflow-hidden position-relative" data-bs-ride="carousel" data-bs-interval="8000" data-bs-pause="hover">
        <div class="carousel-indicators" style="z-index: 15;">
            <?php foreach ($featuredMovies as $index => $fMovie): ?>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($featuredMovies as $index => $fMovie): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="max-height: 520px;">
                    <div class="position-relative">
                        <img src="<?= htmlspecialchars($fMovie['poster_url']) ?>" class="d-block w-100" style="height: 520px; object-fit: cover; filter: brightness(0.65);" alt="<?= htmlspecialchars($fMovie['title']) ?>">
                        <div class="carousel-caption text-start d-flex flex-column justify-content-end p-4 p-md-5" style="top: 0; bottom: 0; left: 0; right: 0; background: linear-gradient(to right, rgba(11,12,22,0.95) 25%, rgba(11,12,22,0.65) 65%, transparent 100%); z-index: 25; pointer-events: none;">
                            <div class="mb-2" style="pointer-events: auto;">
                                <span class="badge bg-danger fs-6 me-2"><?= htmlspecialchars($fMovie['age_rating']) ?></span>
                                <span class="badge bg-warning text-dark fs-6 fw-bold"><i class="fas fa-star me-1"></i><?= $fMovie['average_rating'] ?> / 5.0</span>
                                <span class="badge bg-secondary fs-6 ms-2"><i class="far fa-clock me-1"></i><?= __('movie_duration_unit', ['minutes' => $fMovie['duration_minutes']]) ?></span>
                            </div>
                            <h1 class="display-4 fw-bold text-white mb-2" style="pointer-events: auto;"><?= htmlspecialchars(Language::translateMovieTitle($fMovie['title'])) ?></h1>
                            <p class="text-light d-none d-md-block col-lg-7 mb-4 fs-6" style="line-height: 1.6; color: #e2e8f0 !important; pointer-events: auto;">
                                <?= htmlspecialchars(mb_strimwidth(Language::translateMovieDesc($fMovie['synopsis']), 0, 180, '...')) ?>
                            </p>

                            <div class="d-flex gap-3" style="pointer-events: auto; position: relative; z-index: 30;">
                                <a href="index.php?c=movie&a=detail&id=<?= $fMovie['id'] ?>#showtimeSection" class="btn btn-cinema px-4 py-2 fs-6 shadow">
                                    <i class="fas fa-ticket-alt me-2"></i><?= __('btn_book_now') ?>
                                </a>
                                <?php if (!empty($fMovie['trailer_url'])): ?>
                                    <button type="button" class="btn btn-outline-light px-4 py-2 fs-6 shadow" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?= htmlspecialchars($fMovie['trailer_url']) ?>" data-title="<?= htmlspecialchars($fMovie['title']) ?>">
                                        <i class="fas fa-play me-2"></i><?= __('btn_watch_trailer') ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="width: 5%; z-index: 20;">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="width: 5%; z-index: 20;">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<div class="container mb-5">
    <div class="card-cinema p-4 shadow" style="background-color: #151828; border: 1px solid #2d3356;">
        <h5 class="text-white mb-3 fw-bold"><i class="fas fa-bolt text-warning me-2"></i><?= __('home_quick_search') ?></h5>
        <form action="index.php" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="c" value="movie">
            <input type="hidden" name="a" value="index">
            <div class="col-lg-4 col-md-6">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_keyword') ?></label>
                <input type="text" name="keyword" class="form-control bg-dark text-white border-secondary" placeholder="<?= htmlspecialchars(__('movie_filter_keyword_placeholder')) ?>">
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_city') ?></label>
                <select name="city_id" class="form-select bg-dark text-white border-secondary">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars(Language::translateCity($c['name'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_genre') ?></label>
                <select name="genre_id" class="form-select bg-dark text-white border-secondary">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= htmlspecialchars(Language::translateGenre($g['name'])) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_language') ?></label>
                <select name="language" class="form-select bg-dark text-white border-secondary">
                    <option value=""><?= __('filter_all') ?></option>
                    <?php foreach ($languages as $bl): ?>
                        <option value="<?= htmlspecialchars($bl) ?>"><?= htmlspecialchars($bl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_min_rating') ?></label>
                <select name="min_rating" class="form-select bg-dark text-white border-secondary">
                    <option value=""><?= __('filter_all') ?></option>
                    <option value="4.5"><?= __('rating_stars', ['stars' => '4.5']) ?></option>
                    <option value="4.0"><?= __('rating_stars', ['stars' => '4.0']) ?></option>
                    <option value="3.0"><?= __('rating_stars', ['stars' => '3.0']) ?></option>
                </select>
            </div>
            <div class="col-lg-3 col-md-4">
                <label class="form-label text-light fw-semibold small mb-1" style="color: #f1f5f9 !important;"><?= __('movie_filter_date') ?></label>
                <input type="date" name="show_date" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-lg-3 col-md-12">
                <button type="submit" class="btn btn-cinema w-100 py-2 fw-bold" style="height: 38px;">
                    <i class="fas fa-search me-2"></i><?= __('home_quick_search_btn') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-white mb-0"><i class="fas fa-fire text-danger me-2"></i><?= __('nav_now_showing') ?></h3>
            <p class="text-light small mb-0" style="color: #cbd5e1 !important;"><?= __('home_now_showing_desc') ?></p>
        </div>
        <a href="index.php?c=movie&a=index&status=now_showing" class="btn btn-outline-secondary btn-sm text-light border-secondary"><?= __('home_view_all') ?> <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($nowShowing as $movie): ?>
            <div class="col">
                <div class="movie-card h-100 shadow">
                    <div class="movie-poster-wrap">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <span class="badge-age bg-danger"><?= htmlspecialchars($movie['age_rating']) ?></span>
                        <span class="badge-rating"><i class="fas fa-star me-1"></i><?= $movie['average_rating'] ?></span>

                        <div class="movie-overlay">
                            <?php if (!empty($movie['trailer_url'])): ?>
                                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>" data-title="<?= htmlspecialchars($movie['title']) ?>">
                                    <i class="fas fa-play me-1"></i>Trailer
                                </button>
                            <?php endif; ?>
                            <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="btn btn-sm btn-cinema rounded-pill px-4">
                                <i class="fas fa-ticket-alt me-1"></i><?= __('btn_book_now') ?>
                            </a>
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
</div>

<?php if (!empty($comingSoon)): ?>
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-white mb-0"><i class="fas fa-calendar-check text-warning me-2"></i><?= __('nav_coming_soon') ?></h3>
            <p class="text-light small mb-0" style="color: #cbd5e1 !important;"><?= __('home_coming_soon_desc') ?></p>
        </div>
        <a href="index.php?c=movie&a=index&status=coming_soon" class="btn btn-outline-secondary btn-sm text-light border-secondary"><?= __('home_view_all') ?> <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($comingSoon as $movie): ?>
            <div class="col">
                <div class="movie-card h-100 shadow">
                    <div class="movie-poster-wrap">
                        <img src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                        <span class="badge-age bg-warning text-dark"><?= __('movie_status_coming_soon') ?></span>

                        <div class="movie-overlay">
                            <?php if (!empty($movie['trailer_url'])): ?>
                                <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>" data-title="<?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>">
                                    <i class="fas fa-play me-1"></i>Trailer
                                </button>
                            <?php endif; ?>
                            <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                                <?= __('btn_view_details') ?>
                            </a>
                        </div>
                    </div>
                    <div class="p-3">
                        <h6 class="text-white fw-bold mb-2 text-truncate" title="<?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>">
                            <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>" class="text-white text-decoration-none">
                                <?= htmlspecialchars(Language::translateMovieTitle($movie['title'])) ?>
                            </a>
                        </h6>
                        <div class="d-flex justify-content-between align-items-center small mb-1" style="color: #cbd5e1;">
                            <span><i class="far fa-calendar-alt text-warning me-1"></i><?= __('movie_release_date') ?>:</span>
                            <span class="text-warning fw-bold"><?= Helper::formatDate($movie['release_date']) ?></span>
                        </div>
                        <div class="small text-light" style="color: #e2e8f0 !important; font-size: 0.85rem; line-height: 1.4;">
                            <i class="fas fa-closed-captioning text-warning me-1"></i><?= htmlspecialchars(Language::translateLanguage($movie['language'])) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="container mb-5">
    <div class="mb-4">
        <h3 class="fw-bold text-white mb-0"><i class="fas fa-gift text-danger me-2"></i><?= __('promo_special_title') ?></h3>
        <p class="text-light small mb-0" style="color: #cbd5e1 !important;"><?= __('promo_special_subtitle') ?></p>
    </div>

    <div class="row g-4">
        <?php foreach ($promotions as $promo): ?>
            <div class="col-md-6">
                <div class="card-cinema h-100 border-danger position-relative overflow-hidden" style="background-color: #16192e; border: 1px solid rgba(229, 9, 20, 0.5);">
                    <?php if (!empty($promo['banner_url'])): ?>
                        <img src="<?= htmlspecialchars($promo['banner_url']) ?>" alt="<?= htmlspecialchars($promo['title']) ?>" class="w-100" style="height: 160px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="pe-3">
                            <span class="badge bg-danger fs-6 px-3 py-1 mb-2 font-monospace"><?= __('promo_code_label') ?>: <?= htmlspecialchars($promo['code']) ?></span>
                            <h5 class="text-white fw-bold mb-2"><?= htmlspecialchars(Language::translatePromoTitle($promo['title'])) ?></h5>

                            <p class="mb-3 small" style="color: #e2e8f0 !important; font-size: 0.95rem; line-height: 1.6;">
                                <?= htmlspecialchars(Language::translatePromoDesc($promo['description'] ?? '')) ?>
                            </p>
                            <p class="small text-warning fw-semibold mb-0">
                                <i class="fas fa-calendar-alt me-1"></i><?= __('promo_valid_until') ?>: <?= Helper::formatDate($promo['end_date']) ?>
                            </p>
                        </div>
                        <div class="text-end">
                            <span class="display-6 fw-bold text-danger">
                                <?= $promo['discount_type'] === 'percent' ? (int)$promo['discount_value'] . '%' : number_format($promo['discount_value']/1000) . 'K' ?>
                            </span>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

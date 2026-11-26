<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php

$synopsisShort = mb_strlen($movie['synopsis']) > 180
    ? mb_substr($movie['synopsis'], 0, 180) . '...'
    : $movie['synopsis'];
$hasSynopsisMore = mb_strlen($movie['synopsis']) > 180;

$nearestDays = [];
for ($i = 0; $i < 7; $i++) {
    $ts = strtotime("+$i day");
    $d  = date('Y-m-d', $ts);
    $label = class_exists('Language') ? Language::formatDayLabel($i, date('l', $ts)) : ($i === 0 ? __('today') : ($i === 1 ? __('tomorrow') : date('l', $ts)));
    $nearestDays[] = [
        'date'       => $d,
        'label'      => $label,
        'dayMonth'   => date('d/m', $ts),
        'is_selected'=> ($selectedDate === $d)
    ];
}

$theatersGroup = [];
foreach ($showtimes as $st) {
    $theatersGroup[$st['theater_name']][] = $st;
}
?>

<div class="movie-detail-hero position-relative mb-0" style="background:#0b0c16;">

    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index:0;">
        <img src="<?= htmlspecialchars($movie['poster_url']) ?>"
             alt="" aria-hidden="true"
             style="width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.35);transform:scale(1.08);">
    </div>

    <div class="container position-relative py-4 py-md-5" style="z-index:2;">
        <div class="row g-4 align-items-start">

            <div class="col-md-4 col-lg-3 text-center">
                <div class="position-relative d-inline-block movie-poster-hero shadow-lg">
                    <img src="<?= htmlspecialchars($movie['poster_url']) ?>"
                         alt="<?= htmlspecialchars($movie['title']) ?>"
                         class="rounded-3 w-100"
                         style="max-width:260px;height:390px;object-fit:cover;border:3px solid rgba(255,255,255,0.15);">

                    <span class="position-absolute top-0 start-0 m-2 badge bg-danger fw-bold" style="font-size:13px;">
                        <?= htmlspecialchars($movie['age_rating']) ?>
                    </span>

                    <?php if (!empty($movie['trailer_url'])): ?>
                    <button type="button"
                            class="btn-play-trailer position-absolute top-50 start-50 translate-middle rounded-circle d-flex align-items-center justify-content-center shadow"
                            data-bs-toggle="modal" data-bs-target="#trailerModal"
                            data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>"
                            data-title="<?= htmlspecialchars($movie['title']) ?>"
                            title="Xem Trailer"
                            style="width:64px;height:64px;background:rgba(229,9,20,0.9);border:3px solid #fff;cursor:pointer;transition:transform .2s;">
                        <i class="fas fa-play text-white ms-1" style="font-size:22px;"></i>
                    </button>
                    <?php endif; ?>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-4 mt-3 d-md-none">
                    <button class="btn btn-sm btn-outline-light rounded-pill px-3" id="btnLike" onclick="toggleLike(this)">
                        <i class="far fa-heart text-danger me-1"></i>
                        <span class="like-count"><?= rand(300, 600) ?></span>
                    </button>
                    <button class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="shareMovie()">
                        <i class="fas fa-share-alt me-1"></i><?= __('movie_share') ?>
                    </button>
                </div>
            </div>

            <div class="col-md-8 col-lg-9">

                <h1 class="fw-bold text-white mb-2 lh-sm" style="font-size:clamp(1.5rem,4vw,2.4rem);">
                    <?= htmlspecialchars($movie['title']) ?>
                </h1>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-warning text-dark fw-bold px-2 py-1">
                        <i class="fas fa-star me-1"></i><?= $movie['average_rating'] ?>/5.0
                    </span>
                    <span class="badge bg-dark border border-secondary text-white px-2 py-1">
                        <i class="far fa-clock me-1 text-warning"></i><?= __('movie_duration_unit', ['minutes' => $movie['duration_minutes']]) ?>
                    </span>
                    <span class="badge bg-dark border border-secondary text-white px-2 py-1">
                        <i class="fas fa-calendar-alt me-1 text-warning"></i><?= Helper::formatDate($movie['release_date']) ?>
                    </span>
                </div>

                <div class="d-none d-md-flex align-items-center gap-3 mb-3">
                    <button class="btn btn-sm btn-outline-light rounded-pill px-3" id="btnLikeDesktop" onclick="toggleLike(this)">
                        <i class="far fa-heart text-danger me-1"></i>
                        <span class="like-count"><?= rand(300, 600) ?></span>
                    </button>
                    <button class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="shareMovie()">
                        <i class="fas fa-share-alt me-1"></i><?= __('movie_share') ?>
                    </button>
                </div>

                <div class="mb-3">
                    <p class="text-light mb-1" style="line-height:1.75;font-size:.97rem;" id="synopsisText">
                        <?= nl2br(htmlspecialchars($synopsisShort)) ?>
                    </p>
                    <?php if ($hasSynopsisMore): ?>
                    <p class="text-light mb-0 d-none" style="line-height:1.75;font-size:.97rem;" id="synopsisFull">
                        <?= nl2br(htmlspecialchars($movie['synopsis'])) ?>
                    </p>
                    <button class="btn btn-link p-0 text-danger text-decoration-none small fw-bold" onclick="toggleSynopsis()" id="synopsisToggle">
                        <?= __('movie_view_more') ?> <i class="fas fa-chevron-down ms-1"></i>
                    </button>
                    <?php endif; ?>
                </div>

                <div class="rounded-3 overflow-hidden mb-3" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);">
                    <table class="table table-dark table-borderless mb-0 small" style="background:transparent;">
                        <tbody>
                            <tr>
                                <td class="text-warning fw-bold pe-3 py-2" style="width:110px;white-space:nowrap;">
                                    <i class="fas fa-shield-alt me-1"></i><?= __('movie_censorship') ?>
                                </td>
                                <td class="text-white py-2 fw-semibold"><?= htmlspecialchars($movie['age_rating']) ?></td>
                            </tr>
                            <?php if (!empty($movie['genres'])): ?>
                            <tr>
                                <td class="text-warning fw-bold pe-3 py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <i class="fas fa-tags me-1"></i><?= __('movie_genre') ?>
                                </td>
                                <td class="text-white py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <?= implode(', ', array_map(fn($g) => htmlspecialchars($g['name']), $movie['genres'])) ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <td class="text-warning fw-bold pe-3 py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <i class="fas fa-video me-1"></i><?= __('movie_director') ?>
                                </td>
                                <td class="text-white py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <?= htmlspecialchars($movie['director'] ?? __('movie_updating')) ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-warning fw-bold pe-3 py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <i class="fas fa-users me-1"></i><?= __('movie_cast') ?>
                                </td>
                                <td class="text-white py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <?= htmlspecialchars($movie['cast'] ?? __('movie_updating')) ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-warning fw-bold pe-3 py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <i class="fas fa-language me-1"></i><?= __('movie_filter_language') ?>
                                </td>
                                <td class="text-white py-2" style="border-top:1px solid rgba(255,255,255,0.07);">
                                    <?= htmlspecialchars(Language::translateLanguage($movie['language'])) ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-none d-md-flex gap-3 mt-3">
                    <a href="#showtimeSection"
                       class="btn btn-cinema btn-lg px-5 fw-bold shadow"
                       style="border-radius:50px;min-width:180px;">
                        <i class="fas fa-ticket-alt me-2"></i><?= __('btn_book_now') ?>
                    </a>
                    <?php if (!empty($movie['trailer_url'])): ?>
                    <button type="button"
                            class="btn btn-outline-light btn-lg px-4 fw-bold"
                            data-bs-toggle="modal" data-bs-target="#trailerModal"
                            data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>"
                            data-title="<?= htmlspecialchars($movie['title']) ?>"
                            style="border-radius:50px;">
                        <i class="fas fa-play me-2 text-danger"></i>Trailer
                    </button>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php

require_once __DIR__ . '/../../models/Promotion.php';
$promoModel = new Promotion();
$relatedPromos = array_slice($promoModel->getActive(), 0, 3);
?>
<?php if (!empty($relatedPromos)): ?>
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-white fw-bold mb-0">
            <i class="fas fa-gift text-danger me-2"></i><?= __('movie_news_promos') ?>
        </h5>
        <a href="index.php" class="btn btn-sm btn-outline-secondary text-light border-secondary rounded-pill px-3">
            <?= __('filter_all') ?>
        </a>
    </div>
    <div class="row g-3">
        <?php foreach ($relatedPromos as $promo): ?>
        <div class="col-md-4">
            <div class="card-cinema h-100 p-3 d-flex align-items-center gap-3 position-relative overflow-hidden"
                 style="background:linear-gradient(135deg,#1a0d12 0%,#2a1118 100%);border:1px solid rgba(229,9,20,.35);">

                <div style="position:absolute;right:-20px;top:-20px;width:90px;height:90px;border-radius:50%;background:rgba(229,9,20,.12);"></div>
                <div class="flex-grow-1">
                    <span class="badge bg-danger font-monospace mb-1"><?= __('promo_code_label') ?>: <?= htmlspecialchars($promo['code']) ?></span>
                    <div class="text-white fw-bold small mb-1"><?= htmlspecialchars(Language::translatePromoTitle($promo['title'])) ?></div>
                    <div class="text-warning small fw-semibold">
                        <?= __('promo_valid_until') ?>: <?= Helper::formatDate($promo['end_date']) ?>
                    </div>
                </div>
                <div class="text-danger fw-bold fs-4 flex-shrink-0">
                    <?= $promo['discount_type'] === 'percent'
                        ? (int)$promo['discount_value'] . '%'
                        : number_format($promo['discount_value']/1000) . 'K' ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div id="showtimeSection" class="container mb-5">
    <div class="card-cinema p-4 shadow" style="background:#151828;border:1px solid #2d3356;">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3 pb-3 border-bottom border-secondary">
            <div>
                <h4 class="text-white fw-bold mb-1">
                    <i class="fas fa-calendar-alt text-danger me-2"></i><?= __('showtime_and_seats') ?>
                </h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <p class="text-light small mb-0"><?= __('showtime_and_seats_desc') ?></p>
                    <?php if (!empty($userPreferredCityName) && $selectedCity == $userPreferredCityId): ?>
                        <span class="badge bg-danger bg-opacity-25 text-warning border border-warning small py-1 px-2" style="font-size: 11px;">
                            <i class="fas fa-map-marker-alt me-1 text-danger"></i><?= __('preferred_profile_prefix') ?> <strong><?= htmlspecialchars(Language::translateCity($userPreferredCityName)) ?></strong>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <form action="index.php" method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="hidden" name="c" value="movie">
                <input type="hidden" name="a" value="detail">
                <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                <select name="city_id" class="form-select form-select-sm bg-dark text-white border-secondary"
                        onchange="this.form.submit()" style="min-width:180px;">
                    <option value=""><?= __('select_all_cities') ?></option>
                    <?php foreach ($cities as $c): ?>
                        <?php $isPref = (!empty($userPreferredCityId) && $userPreferredCityId == $c['id']); ?>
                        <option value="<?= $c['id'] ?>" <?= ($selectedCity == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars(Language::translateCity($c['name'])) ?><?= $isPref ? ' ' . __('preferred_profile_badge') : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="input-group input-group-sm" style="width:auto;">
                    <span class="input-group-text bg-dark text-white border-secondary">
                        <i class="fas fa-calendar-day text-danger"></i>
                    </span>
                    <input type="date" name="date"
                           class="form-control form-control-sm bg-dark text-white border-secondary"
                           value="<?= htmlspecialchars($selectedDate) ?>"
                           onchange="this.form.submit()">
                </div>
            </form>
        </div>

        <div class="mb-4 overflow-auto pb-1">
            <div class="d-flex gap-2" style="min-width:max-content;">
                <?php foreach ($nearestDays as $nd): ?>
                    <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>&date=<?= $nd['date'] ?><?= $selectedCity ? '&city_id=' . $selectedCity : '' ?>#showtimeSection"
                       class="btn <?= $nd['is_selected'] ? 'btn-danger shadow fw-bold' : 'btn-outline-secondary text-white' ?> px-3 py-2 text-center flex-shrink-0"
                       style="min-width:85px;border-radius:12px;text-decoration:none;">
                        <div style="font-size:11px;" class="<?= $nd['is_selected'] ? 'text-white' : 'text-muted' ?>"><?= $nd['label'] ?></div>
                        <div class="fw-bold"><?= $nd['dayMonth'] ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($movie['status'] === 'coming_soon'): ?>
            <div class="text-center py-5">
                <i class="fas fa-bullhorn text-warning fa-3x mb-3"></i>
                <h5 class="text-white fw-bold"><?= __('detail_coming_soon_title') ?></h5>
                <p class="text-light small mb-3">
                    <?= __('detail_coming_soon_desc', ['date' => '<strong>' . Helper::formatDate($movie['release_date']) . '</strong>']) ?>
                </p>
                <?php if (!empty($movie['trailer_url'])): ?>
                    <button type="button" class="btn btn-outline-warning rounded-pill px-4"
                            data-bs-toggle="modal" data-bs-target="#trailerModal"
                            data-trailer="<?= htmlspecialchars($movie['trailer_url']) ?>"
                            data-title="<?= htmlspecialchars($movie['title']) ?>">
                        <i class="fas fa-play me-1"></i><?= __('btn_watch_trailer') ?>
                    </button>
                <?php endif; ?>
            </div>
        <?php elseif (empty($showtimes)): ?>
            <div class="text-center py-5">
                <i class="far fa-calendar-times fa-3x mb-3 text-secondary"></i>
                <h5 class="text-white"><?= __('detail_no_showtimes', ['date' => Helper::formatDate($selectedDate)]) ?></h5>
                <p class="text-light small"><?= __('detail_change_date_city') ?></p>
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-4">
                <?php foreach ($theatersGroup as $theaterName => $stList): ?>
                    <div class="p-3 rounded-3 border border-secondary" style="background:rgba(255,255,255,0.03);">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt text-danger fs-5 me-2 flex-shrink-0"></i>
                            <div>
                                <div class="text-white fw-bold"><?= htmlspecialchars($theaterName) ?></div>
                                <div class="text-muted small">
                                    <?= htmlspecialchars($stList[0]['theater_address']) ?>
                                    (<?= htmlspecialchars(Language::translateCity($stList[0]['city_name'])) ?>)
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($stList as $st): ?>
                                <?php $isExpired = Helper::isShowtimeExpired($st['show_date'], $st['start_time']); ?>
                                <?php if ($isExpired): ?>
                                    <button type="button" disabled
                                            class="btn btn-outline-secondary btn-sm px-3 py-2 opacity-50"
                                            style="border-style:dashed;border-radius:10px;min-width:90px;cursor:not-allowed;"
                                            title="<?= __('showtime_passed_tooltip') ?>">
                                        <div class="fw-bold text-muted text-decoration-line-through">
                                            <?= Helper::formatTime($st['start_time']) ?>
                                        </div>
                                        <div class="small text-secondary" style="font-size:11px;">
                                            <?= htmlspecialchars($st['screen_type']) ?>
                                        </div>
                                        <span class="badge bg-secondary mt-1" style="font-size:9px;"><?= __('showtime_passed') ?></span>
                                    </button>
                                <?php else: ?>
                                    <a href="index.php?c=booking&a=seats&showtime_id=<?= $st['id'] ?>"
                                       class="btn btn-outline-danger btn-sm px-3 py-2 shadow-sm"
                                       style="border-radius:10px;min-width:90px;text-decoration:none;"
                                       title="<?= __('showtime_book_tooltip', ['time' => Helper::formatTime($st['start_time'])]) ?>">
                                        <div class="fw-bold text-white fs-6"><?= Helper::formatTime($st['start_time']) ?></div>
                                        <div class="text-light" style="font-size:11px;"><?= htmlspecialchars($st['screen_type']) ?></div>
                                        <?php if ($st['is_peak_hour']): ?>
                                            <span class="badge bg-warning text-dark mt-1" style="font-size:9px;"><?= __('showtime_peak') ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-75 mt-1" style="font-size:9px;">
                                                <i class="fas fa-ticket-alt me-1"></i><?= __('showtime_book_now') ?>
                                            </span>
                                        <?php endif; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="container mb-5" id="reviewSection">
    <div class="card-cinema p-4 shadow" style="background:#151828;border:1px solid #2d3356;">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary gap-2">
            <div>
                <h4 class="text-white fw-bold mb-0">
                    <i class="fas fa-star text-warning me-2"></i><?= __('audience_reviews') ?>
                    <span class="badge bg-dark border border-secondary text-white ms-1" style="font-size:14px;">
                        <?= count($reviews) ?>
                    </span>
                </h4>
                <?php if (!empty($reviews)): ?>
                <div class="d-flex align-items-center gap-1 mt-1">
                    <?php
                    $avg = round($movie['average_rating']);
                    for ($i = 1; $i <= 5; $i++):
                    ?>
                        <i class="fas fa-star <?= $i <= $avg ? 'text-warning' : 'text-secondary' ?>" style="font-size:14px;"></i>
                    <?php endfor; ?>
                    <span class="text-warning fw-bold ms-1"><?= $movie['average_rating'] ?></span>
                    <span class="text-muted small">/5.0</span>
                </div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>&review_sort=latest"
                   class="btn btn-sm <?= $reviewSort === 'latest' ? 'btn-danger' : 'btn-outline-secondary text-white' ?> rounded-pill">
                    <?= __('review_sort_latest') ?>
                </a>
                <a href="index.php?c=movie&a=detail&id=<?= $movie['id'] ?>&review_sort=highest"
                   class="btn btn-sm <?= $reviewSort === 'highest' ? 'btn-danger' : 'btn-outline-secondary text-white' ?> rounded-pill">
                    <?= __('review_sort_highest') ?>
                </a>
            </div>
        </div>

        <?php if (!Helper::isLoggedIn()): ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center p-3 rounded-3 mb-4 border border-secondary" style="background:rgba(255,255,255,0.03);">
                <span class="text-light small">
                    <i class="fas fa-lock text-warning me-2"></i>
                    <?= __('review_login_required') ?>
                </span>
                <a href="index.php?c=auth&a=login" class="btn btn-sm btn-outline-warning rounded-pill mt-2 mt-md-0">
                    <?= __('review_login_btn') ?>
                </a>
            </div>
        <?php elseif (!$canReview && !empty($hasBookedUpcoming)): ?>
            <div class="p-3 rounded-3 mb-4 border border-warning" style="background:rgba(255,193,7,0.08);">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-clock text-warning fs-5"></i>
                    <h6 class="text-white fw-bold mb-0"><?= __('review_wait_title') ?></h6>
                </div>
                <p class="text-light small mb-0">
                    <?= __('review_wait_desc', ['title' => htmlspecialchars(Language::translateMovieTitle($movie['title']))]) ?>
                </p>
            </div>
        <?php elseif (!$canReview): ?>
            <div class="p-3 rounded-3 mb-4 border border-secondary" style="background:rgba(255,255,255,0.03);">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-ticket-alt text-danger fs-5"></i>
                    <h6 class="text-white fw-bold mb-0"><?= __('review_policy_title') ?></h6>
                </div>
                <p class="text-light small mb-2">
                    <?= __('review_policy_desc', ['title' => htmlspecialchars(Language::translateMovieTitle($movie['title']))]) ?>
                </p>
                <a href="#showtimeSection" class="btn btn-sm btn-outline-danger rounded-pill">
                    <i class="fas fa-calendar-check me-1"></i><?= __('review_book_now_btn') ?>
                </a>
            </div>
        <?php else: ?>
            <div class="p-3 rounded-3 mb-4 border border-success" style="background:rgba(40,167,69,0.08);">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-white fw-bold mb-0">
                        <i class="fas fa-edit text-warning me-2"></i><?= __('review_share_thoughts') ?>
                    </h6>
                    <span class="badge bg-success px-2 py-1" style="font-size:11px;">
                        <i class="fas fa-check-circle me-1"></i><?= __('review_verified_buyer') ?>
                    </span>
                </div>
                <form action="index.php?c=movie&a=addReview" method="POST">
                    <?= Helper::csrfField() ?>
                    <input type="hidden" name="movie_id" value="<?= $movie['id'] ?>">

                    <div class="mb-3">
                        <label class="text-light small fw-bold mb-2 d-block"><?= __('review_rate_label') ?></label>
                        <div class="d-flex align-items-center gap-2">
                            <div class="star-rating-widget d-flex gap-1" id="starWidget">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>"
                                           <?= ($userReview && $userReview['rating'] == $i) ? 'checked' : ($i == 5 && !$userReview ? 'checked' : '') ?>
                                           class="d-none">
                                    <label for="star<?= $i ?>" class="star-label" title="<?= $i ?> <?= __('star_title_sao') ?>"
                                           style="font-size:28px;cursor:pointer;color:#6c757d;transition:color .15s;">★</label>
                                <?php endfor; ?>
                            </div>
                            <?php
                            $ratingVal = $userReview ? (int)$userReview['rating'] : 5;
                            $starLabelsMap = [
                                1 => __('star_label_1'),
                                2 => __('star_label_2'),
                                3 => __('star_label_3'),
                                4 => __('star_label_4'),
                                5 => __('star_label_5'),
                            ];
                            ?>
                            <span class="text-warning small fw-bold" id="starLabel">
                                <?= $starLabelsMap[$ratingVal] ?? $starLabelsMap[5] ?>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <textarea name="comment" class="form-control bg-dark text-white border-secondary" rows="3"
                                  placeholder="<?= htmlspecialchars(__('review_placeholder')) ?>"
                                  required><?= htmlspecialchars($userReview['comment'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-cinema btn-sm px-4 fw-bold rounded-pill">
                        <i class="fas fa-paper-plane me-2"></i>
                        <?= $hasReviewed ? __('review_update_btn') : __('review_submit_btn') ?>
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (empty($reviews)): ?>
            <p class="text-center text-muted py-4">
                <i class="far fa-comment-dots fa-2x mb-2 d-block"></i>
                <?= __('review_empty') ?>
            </p>
        <?php else: ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($reviews as $rev): ?>
                    <div class="p-3 rounded-3 border border-secondary" style="background:rgba(255,255,255,0.03);">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="d-inline-flex align-items-center justify-content-center bg-danger text-white rounded-circle fw-bold flex-shrink-0"
                                     style="width:36px;height:36px;font-size:14px;">
                                    <?= strtoupper(mb_substr($rev['user_name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <strong class="text-white d-block"><?= htmlspecialchars($rev['user_name']) ?></strong>
                                    <div class="d-flex gap-1 align-items-center">
                                        <?= Helper::getMembershipBadge($rev['membership_tier'] ?? 'standard') ?>
                                        <span class="badge bg-success bg-opacity-75" style="font-size:10px;">
                                            <i class="fas fa-check-circle me-1"></i><?= __('review_verified_ticket') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <span class="text-muted small"><?= Helper::formatDateTime($rev['created_at']) ?></span>
                        </div>

                        <div class="text-warning mb-2" style="letter-spacing:2px;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?= $i <= $rev['rating'] ? '★' : '☆' ?>
                            <?php endfor; ?>
                            <span class="text-white ms-1 small fw-bold"><?= $rev['rating'] ?>/5</span>
                        </div>
                        <p class="text-light mb-0 small" style="line-height:1.7;">
                            <?= nl2br(htmlspecialchars($rev['comment'])) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="d-md-none position-fixed bottom-0 start-0 end-0 p-3"
     style="background:linear-gradient(to top,#0b0c16 60%,transparent);z-index:1030;">
    <a href="#showtimeSection"
       class="btn btn-cinema w-100 py-3 fw-bold fs-5 shadow-lg"
       style="border-radius:50px;letter-spacing:.5px;">
        <i class="fas fa-ticket-alt me-2"></i><?= __('btn_book_ticket_mobile') ?>
    </a>
</div>

<div class="d-md-none" style="height:80px;"></div>

<div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary p-2 px-3">
                <h6 class="modal-title text-white fw-bold" id="trailerModalLabel">
                    <i class="fas fa-film text-danger me-2"></i>Trailer
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="trailerFrame" src="" title="Trailer"
                            allow="autoplay; encrypted-media" allowfullscreen
                            style="border:none;"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.star-rating-widget { flex-direction: row-reverse; }
.star-label { color: #6c757d; font-size: 28px; cursor: pointer; transition: color .15s; }
.star-rating-widget input:checked ~ label,
.star-rating-widget label:hover,
.star-rating-widget label:hover ~ label { color: #ffc107 !important; }

.movie-poster-hero:hover .btn-play-trailer { transform: translate(-50%,-50%) scale(1.12); }
.btn-play-trailer:hover { background: rgba(229,9,20,1) !important; }

.overflow-auto::-webkit-scrollbar { height: 4px; }
.overflow-auto::-webkit-scrollbar-thumb { background: #3d3f5a; border-radius: 4px; }
</style>

<script>
document.getElementById('trailerModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    let url = btn?.dataset?.trailer || '';
    const title = btn?.dataset?.title || 'Trailer';
    document.getElementById('trailerModalLabel').querySelector('i').nextSibling.textContent = ' ' + title;

    url = url.replace(/(?:youtu\.be\/|youtube\.com\/watch\?v=)([A-Za-z0-9_-]+)/, 'youtube.com/embed/$1?autoplay=1&rel=0');
    document.getElementById('trailerFrame').src = url;
});
document.getElementById('trailerModal').addEventListener('hide.bs.modal', function() {
    document.getElementById('trailerFrame').src = '';
});

function toggleSynopsis() {
    const short = document.getElementById('synopsisText');
    const full = document.getElementById('synopsisFull');
    const btn = document.getElementById('synopsisToggle');
    if (full.classList.contains('d-none')) {
        full.classList.remove('d-none');
        short.classList.add('d-none');
        btn.innerHTML = '<?= __('collapse') ?> <i class="fas fa-chevron-up ms-1"></i>';
    } else {
        full.classList.add('d-none');
        short.classList.remove('d-none');
        btn.innerHTML = '<?= __('expand') ?> <i class="fas fa-chevron-down ms-1"></i>';
    }
}

function toggleLike(btn) {
    const icon = btn.querySelector('i');
    const count = btn.querySelector('.like-count');
    const liked = icon.classList.contains('fas');
    icon.classList.toggle('fas', !liked);
    icon.classList.toggle('far', liked);
    count.textContent = parseInt(count.textContent) + (liked ? -1 : 1);

    document.querySelectorAll('#btnLike, #btnLikeDesktop').forEach(b => {
        if (b !== btn) {
            b.querySelector('i').className = icon.className;
            b.querySelector('.like-count').textContent = count.textContent;
        }
    });
}

function shareMovie() {
    if (navigator.share) {
        navigator.share({
            title: '<?= addslashes($movie['title']) ?>',
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('<?= __('copied_movie_link') ?>');
        });
    }
}

const starLabels = {
    1: '<?= __('star_label_1') ?>',
    2: '<?= __('star_label_2') ?>',
    3: '<?= __('star_label_3') ?>',
    4: '<?= __('star_label_4') ?>',
    5: '<?= __('star_label_5') ?>'
};
document.querySelectorAll('.star-label').forEach(lbl => {
    lbl.addEventListener('click', function() {
        const val = this.getAttribute('for').replace('star','');
        document.getElementById('starLabel').textContent = starLabels[val] || '';
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-4">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold text-white mb-2"><i class="fas fa-sitemap text-danger me-3"></i><?= __('sitemap_title') ?></h2>
        <p class="text-muted"><?= __('sitemap_subtitle') ?></p>
    </div>

    <div class="row g-4">

        <div class="col-lg-4 col-md-6">
            <div class="card-cinema p-4 h-100">
                <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                    <i class="fas fa-globe text-primary me-2"></i><?= __('sitemap_public_pages') ?>
                </h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <a href="index.php" class="text-white fw-bold"><i class="fas fa-chevron-right text-danger me-2"></i><?= __('nav_home') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_home_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=movie&a=index&status=now_showing" class="text-white fw-bold"><i class="fas fa-chevron-right text-danger me-2"></i><?= __('nav_now_showing') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_now_showing_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=movie&a=index&status=coming_soon" class="text-white fw-bold"><i class="fas fa-chevron-right text-danger me-2"></i><?= __('nav_coming_soon') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_coming_soon_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=home&a=terms" class="text-white fw-bold"><i class="fas fa-chevron-right text-danger me-2"></i><?= __('policy_title') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_policy_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=home&a=sitemap" class="text-white fw-bold"><i class="fas fa-chevron-right text-danger me-2"></i><?= __('sitemap_title') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_sitemap_desc') ?></p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-cinema p-4 h-100 border-danger">
                <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                    <i class="fas fa-ticket-alt text-danger me-2"></i><?= __('sitemap_booking_flow') ?>
                </h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <span class="text-warning fw-bold"><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i><?= __('sitemap_step_1') ?></span>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_step_1_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <span class="text-warning fw-bold"><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i><?= __('sitemap_step_2') ?></span>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_step_2_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <span class="text-warning fw-bold"><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i><?= __('sitemap_step_3') ?></span>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_step_3_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <span class="text-warning fw-bold"><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i><?= __('sitemap_step_4') ?></span>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_step_4_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <span class="text-warning fw-bold"><i class="fas fa-circle text-danger me-2" style="font-size: 8px;"></i><?= __('sitemap_step_5') ?></span>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_step_5_desc') ?></p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card-cinema p-4 h-100">
                <h5 class="text-white fw-bold mb-3 pb-2 border-bottom border-secondary">
                    <i class="fas fa-user-circle text-info me-2"></i><?= __('sitemap_account_member') ?>
                </h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <a href="index.php?c=auth&a=login" class="text-white fw-bold"><i class="fas fa-chevron-right text-info me-2"></i><?= __('nav_login') ?> / <?= __('nav_register') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_auth_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=user&a=bookings" class="text-white fw-bold"><i class="fas fa-chevron-right text-info me-2"></i><?= __('nav_my_bookings') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_bookings_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=user&a=points" class="text-white fw-bold"><i class="fas fa-chevron-right text-info me-2"></i><?= __('sitemap_points_title') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_points_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=user&a=notifications" class="text-white fw-bold"><i class="fas fa-chevron-right text-info me-2"></i><?= __('notif_title') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_notif_desc') ?></p>
                    </li>
                    <li class="mb-3">
                        <a href="index.php?c=auth&a=profile" class="text-white fw-bold"><i class="fas fa-chevron-right text-info me-2"></i><?= __('nav_profile') ?></a>
                        <p class="text-muted small ps-3 mb-0"><?= __('sitemap_profile_desc') ?></p>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-cinema p-4 h-100">
                <h5 class="text-white fw-bold mb-1"><i class="fas fa-film text-danger me-2"></i><?= __('sitemap_movies_title') ?></h5>
                <p class="text-muted small mb-3"><?= __('sitemap_movies_desc') ?></p>
                <ul class="list-unstyled mb-0 small" style="columns: 2;">
                    <?php foreach ($movies as $mv): ?>
                        <li class="mb-1"><a href="index.php?c=movie&a=detail&id=<?= (int)$mv['id'] ?>" class="text-light"><i class="fas fa-chevron-right text-danger me-1" style="font-size: 9px;"></i><?= htmlspecialchars($mv['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-cinema p-4 h-100">
                <h5 class="text-white fw-bold mb-1"><i class="fas fa-building text-info me-2"></i><?= __('sitemap_theaters_title') ?></h5>
                <p class="text-muted small mb-3"><?= __('sitemap_theaters_desc') ?></p>
                <ul class="list-unstyled mb-0 small">
                    <?php foreach ($theaters as $th): ?>
                        <li class="mb-1 text-light"><i class="fas fa-map-marker-alt text-info me-1"></i><?= htmlspecialchars($th['name']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (Helper::isAdmin()): ?>
        <?php
        $adminPages = [
            ['c=admin&a=dashboard',   'fa-chart-pie',          'admin_nav_dashboard'],
            ['c=admin&a=movies',      'fa-film',               'admin_nav_movies'],
            ['c=admin&a=movie_meta',  'fa-tags',               'admin_nav_movie_meta'],
            ['c=admin&a=promotions',  'fa-percent',            'admin_nav_promotions'],
            ['c=city&a=index',        'fa-city',               'admin_nav_cities'],
            ['c=admin&a=theaters',    'fa-building',           'admin_nav_theaters'],
            ['c=admin&a=showtimes',   'fa-calendar-alt',       'admin_nav_showtimes'],
            ['c=admin&a=pricing',     'fa-calculator',         'admin_nav_pricing'],
            ['c=admin&a=food',        'fa-utensils',           'admin_nav_food'],
            ['c=admin&a=reviews',     'fa-comments',           'admin_nav_reviews'],
            ['c=admin&a=customers',   'fa-users',              'admin_nav_customers'],
            ['c=invoice&a=index',     'fa-file-invoice',       'admin_nav_invoices'],
            ['c=admin&a=reports',     'fa-file-invoice-dollar','admin_nav_reports'],
            ['c=admin&a=admins',      'fa-user-shield',        'admin_nav_admins'],
        ];
        ?>
        <div class="col-12">
            <div class="card-cinema p-4 border-warning">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="text-white fw-bold mb-0">
                        <i class="fas fa-shield-alt text-warning me-2"></i><?= __('sitemap_admin_portal') ?>
                    </h5>
                    <a href="index.php?c=admin&a=dashboard" class="btn btn-warning btn-sm fw-bold"><?= __('sitemap_enter_admin') ?></a>
                </div>
                <div class="row g-2">
                    <?php foreach ($adminPages as [$url, $icon, $label]): ?>
                        <div class="col-lg-3 col-md-4 col-6">
                            <a href="index.php?<?= $url ?>" class="text-warning fw-bold text-decoration-none"><i class="fas <?= $icon ?> me-2"></i><?= __($label) ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

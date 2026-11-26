<?php

$app = require __DIR__ . '/../../config/app.php';
$currentUser = Helper::currentUser();
$flash = $flash ?? Helper::getFlash();

$unreadNotiCount = 0;
if ($currentUser) {
    require_once __DIR__ . '/../../models/Notification.php';
    $notiModel = new Notification();
    $unreadNotiCount = $notiModel->getUnreadCount($currentUser['id']);
}
?>
<!DOCTYPE html>
<html lang="<?= Language::getCurrentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title><?= htmlspecialchars($pageTitle ?? 'CineBook Cinema') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-cinebook sticky-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="index.php">
            <i class="fas fa-film text-danger me-2"></i>CINE<span>BOOK</span>
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-nowrap">
                <li class="nav-item">
                    <a class="nav-link px-2" href="index.php"><i class="fas fa-home me-1"></i><?= __('nav_home') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="index.php?c=movie&a=index&status=now_showing"><i class="fas fa-video me-1 d-none d-xl-inline"></i><?= __('nav_now_showing') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="index.php?c=movie&a=index&status=coming_soon"><i class="fas fa-calendar-alt me-1 d-none d-xl-inline"></i><?= __('nav_coming_soon') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="index.php?c=home&a=sitemap"><i class="fas fa-sitemap me-1 d-none d-xl-inline"></i><?= __('nav_sitemap') ?></a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-center flex-nowrap">

                <li class="nav-item dropdown me-2">
                    <a class="nav-link dropdown-toggle d-flex align-items-center bg-dark bg-opacity-50 px-2 py-1 rounded border border-secondary border-opacity-25" href="#" id="langSelector" data-bs-toggle="dropdown" aria-expanded="false" title="<?= htmlspecialchars(__('language')) ?>">
                        <span class="fs-6 me-1"><?= Language::getCurrentLangInfo()['flag'] ?></span>
                        <span class="d-none d-lg-inline small fw-semibold text-light"><?= htmlspecialchars(Language::getCurrentLangInfo()['native']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow-sm">
                        <li><h6 class="dropdown-header text-uppercase small text-muted"><i class="fas fa-globe me-1"></i><?= __('language') ?></h6></li>
                        <?php foreach (Language::getSupportedLangs() as $code => $info): ?>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between <?= $code === Language::getCurrentLang() ? 'active' : '' ?>"
                                   href="<?= htmlspecialchars(Language::getSwitchUrl($code)) ?>">
                                    <span><span class="me-2"><?= $info['flag'] ?></span> <?= htmlspecialchars($info['native']) ?></span>
                                    <?php if ($code === Language::getCurrentLang()): ?>
                                        <i class="fas fa-check text-success small ms-2"></i>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <?php if ($currentUser): ?>

                    <li class="nav-item me-2">
                        <a class="nav-link position-relative" href="index.php?c=user&a=notifications" title="<?= htmlspecialchars(__('nav_notifications')) ?>">
                            <i class="fas fa-bell fs-5"></i>
                            <?php if ($unreadNotiCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?= $unreadNotiCount ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <li class="nav-item d-flex align-items-center me-2">
                        <a href="index.php?c=user&a=points" class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1 text-decoration-none" title="<?= htmlspecialchars(__('nav_point_history')) ?>">
                            <i class="fas fa-coins me-1"></i><?= __('nav_reward_points', ['points' => number_format($currentUser['reward_points'] ?? 0)]) ?>
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle fs-5 me-1 text-danger"></i>
                            <span><?= htmlspecialchars($currentUser['full_name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <li><span class="dropdown-item-text text-muted small"><?= __('membership_tier') ?>: <?= Helper::getMembershipBadge($currentUser['membership_tier'] ?? 'standard') ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?c=user&a=bookings"><i class="fas fa-ticket-alt me-2 text-danger"></i><?= __('nav_my_tickets') ?></a></li>
                            <li><a class="dropdown-item" href="index.php?c=user&a=points"><i class="fas fa-coins me-2 text-warning"></i><?= __('nav_point_history') ?></a></li>
                            <li><a class="dropdown-item" href="index.php?c=auth&a=profile"><i class="fas fa-user-edit me-2 text-info"></i><?= __('nav_profile') ?></a></li>
                            <?php if (Helper::isAdmin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-warning" href="index.php?c=admin&a=dashboard"><i class="fas fa-shield-alt me-2"></i><?= __('nav_admin_panel') ?></a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?c=auth&a=logout"><i class="fas fa-sign-out-alt me-2"></i><?= __('nav_logout') ?></a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item me-2">
                        <a class="btn btn-sm btn-outline-light px-3 py-2" href="index.php?c=auth&a=login"><?= __('nav_login') ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-danger px-3 py-2 font-weight-bold" href="index.php?c=auth&a=register"><?= __('nav_register_bonus') ?></a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if ($flash): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
            <i class="fas <?= $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-info-circle' ?> me-2"></i>
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
<?php endif; ?>

<main class="py-4">

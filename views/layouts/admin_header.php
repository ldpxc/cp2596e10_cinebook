<?php

$currentUser = Helper::currentUser();
$flash = $flash ?? Helper::getFlash();
?>
<!DOCTYPE html>
<html lang="<?= Language::getCurrentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title><?= htmlspecialchars($pageTitle ?? 'CineBook Admin') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
    <style>
        .admin-sidebar {
            background-color: #0c0e1a;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            min-height: calc(100vh - 60px);
        }
        .admin-nav-link {
            color: #b3b9c5;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s;
        }
        .admin-nav-link:hover, .admin-nav-link.active {
            background-color: rgba(229, 9, 20, 0.15);
            color: #e50914;
        }
    </style>
</head>
<body class="bg-dark text-white">

<header class="navbar navbar-dark bg-black sticky-top p-2 px-4 shadow border-bottom border-secondary">
    <a class="navbar-brand brand-logo fs-5" href="index.php?c=admin&a=dashboard">
        <i class="fas fa-shield-alt text-danger me-2"></i>CINEBOOK <span>ADMIN</span>
    </a>
    <div class="d-flex align-items-center gap-3">

        <div class="dropdown">
            <button class="btn btn-sm btn-dark dropdown-toggle d-flex align-items-center border border-secondary" type="button" id="adminLangSelector" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="me-1"><?= Language::getCurrentLangInfo()['flag'] ?></span>
                <span class="small fw-semibold"><?= htmlspecialchars(Language::getCurrentLangInfo()['native']) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow-sm" aria-labelledby="adminLangSelector">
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
        </div>

        <a href="index.php" class="btn btn-outline-light btn-sm" target="_blank">
            <i class="fas fa-external-link-alt me-1"></i><?= __('admin_view_website') ?>
        </a>
        <span class="text-muted small"><?= __('admin_hello', ['name' => '<strong class="text-white">' . htmlspecialchars($currentUser['full_name']) . '</strong>']) ?></span>
        <a href="index.php?c=auth&a=logout" class="btn btn-sm btn-danger"><?= __('nav_logout') ?></a>
    </div>
</header>

<div class="container-fluid">
    <div class="row">

        <nav class="col-md-3 col-lg-2 d-md-block admin-sidebar py-3">
            <div class="position-sticky">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'dashboard') ? 'active' : '' ?>" href="index.php?c=admin&a=dashboard">
                            <i class="fas fa-chart-pie"></i> <?= __('admin_nav_dashboard') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'movies') ? 'active' : '' ?>" href="index.php?c=admin&a=movies">
                            <i class="fas fa-film"></i> <?= __('admin_nav_movies') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'movie_meta') ? 'active' : '' ?>" href="index.php?c=admin&a=movie_meta">
                            <i class="fas fa-tags"></i> <?= __('admin_nav_movie_meta') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'theaters') ? 'active' : '' ?>" href="index.php?c=admin&a=theaters">
                            <i class="fas fa-building"></i> <?= __('admin_nav_theaters') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'showtimes') ? 'active' : '' ?>" href="index.php?c=admin&a=showtimes">
                            <i class="fas fa-calendar-alt"></i> <?= __('admin_nav_showtimes') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'pricing') ? 'active' : '' ?>" href="index.php?c=admin&a=pricing">
                            <i class="fas fa-calculator"></i> <?= __('admin_nav_pricing') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'food') ? 'active' : '' ?>" href="index.php?c=admin&a=food">
                            <i class="fas fa-utensils"></i> <?= __('admin_nav_food') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'reviews') ? 'active' : '' ?>" href="index.php?c=admin&a=reviews">
                            <i class="fas fa-comments"></i> <?= __('admin_nav_reviews') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'promotions') ? 'active' : '' ?>" href="index.php?c=admin&a=promotions">
                            <i class="fas fa-tags"></i> <?= __('admin_nav_promotions') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'customers') ? 'active' : '' ?>" href="index.php?c=admin&a=customers">
                            <i class="fas fa-users"></i> <?= __('admin_nav_customers') ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['c'] ?? '') === 'invoice') ? 'active' : '' ?>" href="index.php?c=invoice&a=index">
                            <i class="fas fa-file-invoice"></i> <?= __('admin_nav_invoices') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['c'] ?? '') === 'city') ? 'active' : '' ?>" href="index.php?c=city&a=index">
                            <i class="fas fa-city"></i> <?= __('admin_nav_cities') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'reports') ? 'active' : '' ?>" href="index.php?c=admin&a=reports">
                            <i class="fas fa-file-invoice-dollar"></i> <?= __('admin_nav_reports') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="admin-nav-link <?= (($_GET['a'] ?? '') === 'admins') ? 'active' : '' ?>" href="index.php?c=admin&a=admins">
                            <i class="fas fa-user-shield"></i> <?= __('admin_nav_admins') ?>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <?php if ($flash): ?>
                <?php
                $iconClass = match($flash['type']) {
                    'success' => 'fa-check-circle text-success',
                    'danger' => 'fa-times-circle text-danger',
                    'warning' => 'fa-exclamation-triangle text-warning',
                    default => 'fa-info-circle text-info'
                };
                ?>
                <div id="adminFlashAlert" class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show mb-4 shadow border-0 position-relative overflow-hidden" role="alert" style="border-left: 5px solid currentColor !important; background-color: rgba(255,255,255,0.08);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas <?= $iconClass ?> fs-4 me-3"></i>
                            <div>
                                <strong class="d-block text-white"><?= $flash['type'] === 'success' ? __('flash_success_title') : ($flash['type'] === 'danger' ? __('flash_error_title') : __('flash_info_title')) ?></strong>
                                <span class="text-light small"><?= htmlspecialchars($flash['message']) ?></span>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                    <div id="flashProgressBar" class="position-absolute bottom-0 start-0" style="width: 100%; height: 3px; background: currentColor; opacity: 0.5; transition: width 4s linear;"></div>
                </div>
            <?php endif; ?>

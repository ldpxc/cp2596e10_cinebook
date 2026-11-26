<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../models/Theater.php';
require_once __DIR__ . '/../models/Promotion.php';

class HomeController extends Controller {
    public function index(): void {
        $movieModel = new Movie();
        $theaterModel = new Theater();
        $promoModel = new Promotion();

        $featuredMovies = $movieModel->getFeatured();
        $nowShowing = $movieModel->getNowShowing();
        $comingSoon = $movieModel->getComingSoon();
        $cities = $theaterModel->getCities();
        $theaters = $theaterModel->getAll();
        $genres = $movieModel->getAllGenres();
        $languages = $movieModel->getBaseLanguages();
        $promotions = $promoModel->getActive();

        $this->view('home/index', [
            'pageTitle' => 'CineBook - Đặt Vé Xem Phim Trực Tuyến Hàng Đầu',
            'featuredMovies' => $featuredMovies,
            'nowShowing' => $nowShowing,
            'comingSoon' => $comingSoon,
            'cities' => $cities,
            'theaters' => $theaters,
            'genres' => $genres,
            'languages' => $languages,
            'promotions' => $promotions
        ]);
    }

    public function sitemap(): void {
        $movieModel = new Movie();
        $theaterModel = new Theater();

        $movies = $movieModel->getAll();
        $theaters = $theaterModel->getAll();

        $this->view('home/sitemap', [
            'pageTitle' => 'Sơ đồ Trang Web (Sitemap) - CineBook',
            'movies' => $movies,
            'theaters' => $theaters
        ]);
    }

    public function terms(): void {
        $this->view('home/policy', [
            'pageTitle' => 'Điều Khoản Sử Dụng - CineBook',
            'activeTab' => 'terms'
        ]);
    }

    public function privacy(): void {
        $this->view('home/policy', [
            'pageTitle' => 'Chính Sách Bảo Mật - CineBook',
            'activeTab' => 'privacy'
        ]);
    }

    public function refund(): void {
        $this->view('home/policy', [
            'pageTitle' => 'Quy Định Hoàn / Hủy Vé - CineBook',
            'activeTab' => 'refund'
        ]);
    }

    public function policy(): void {
        $tab = trim($_GET['tab'] ?? 'terms');
        if (!in_array($tab, ['terms', 'privacy', 'refund'])) {
            $tab = 'terms';
        }
        $titles = [
            'terms' => 'Điều Khoản Sử Dụng - CineBook',
            'privacy' => 'Chính Sách Bảo Mật - CineBook',
            'refund' => 'Quy Định Hoàn / Hủy Vé - CineBook'
        ];
        $this->view('home/policy', [
            'pageTitle' => $titles[$tab],
            'activeTab' => $tab
        ]);
    }
}

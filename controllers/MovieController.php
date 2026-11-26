<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../models/Theater.php';
require_once __DIR__ . '/../models/Showtime.php';
require_once __DIR__ . '/../models/Review.php';

class MovieController extends Controller {
    public function index(): void {
        $movieModel = new Movie();
        $theaterModel = new Theater();

        $filters = [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'city_id' => !empty($_GET['city_id']) ? (int)$_GET['city_id'] : null,
            'theater_id' => !empty($_GET['theater_id']) ? (int)$_GET['theater_id'] : null,
            'genre_id' => !empty($_GET['genre_id']) ? (int)$_GET['genre_id'] : null,
            'language' => trim($_GET['language'] ?? ''),
            'min_rating' => !empty($_GET['min_rating']) ? (float)$_GET['min_rating'] : null,
            'show_date' => !empty($_GET['show_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['show_date']) ? $_GET['show_date'] : null,
        ];
        $hasCriteria = (bool)array_filter($filters);

        $status = trim($_GET['status'] ?? '');
        if (!in_array($status, ['now_showing', 'coming_soon'], true)) {
            $status = $hasCriteria ? 'active' : 'now_showing';
        }
        $filters['status'] = $status;

        $sort = trim($_GET['sort'] ?? '');
        $filters['sort'] = in_array($sort, Movie::SORTS, true) ? $sort : '';

        $movies = $movieModel->filterMovies($filters);
        $cities = $theaterModel->getCities();
        $theaters = $theaterModel->getAll();
        $genres = $movieModel->getAllGenres();

        $pageTitle = 'Phim Đang Chiếu - CineBook';
        if ($status === 'coming_soon') {
            $pageTitle = 'Phim Sắp Chiếu - CineBook';
        } elseif ($status === 'active') {
            $pageTitle = !empty($filters['keyword'])
                ? 'Tìm kiếm phim: ' . htmlspecialchars($filters['keyword']) . ' - CineBook'
                : 'Kết quả lọc phim - CineBook';
        }

        $this->view('movies/index', [
            'pageTitle' => $pageTitle,
            'movies' => $movies,
            'cities' => $cities,
            'theaters' => $theaters,
            'genres' => $genres,
            'languages' => $movieModel->getBaseLanguages(),
            'filters' => $filters
        ]);
    }

    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            $this->redirect('index.php?c=movie&a=index');
        }

        $movieModel = new Movie();
        $theaterModel = new Theater();
        $showtimeModel = new Showtime();
        $reviewModel = new Review();

        $movie = $movieModel->getById($id);
        if (!$movie) {
            $this->redirect('index.php?c=movie&a=index');
        }

        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        $reviewSort = $_GET['review_sort'] ?? 'latest';

        $userPreferredCityId = null;
        $userPreferredCityName = null;
        if (Helper::isLoggedIn()) {
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User();
            $dbUser = $userModel->findById((int)Helper::currentUser()['id']);
            if (!empty($dbUser['preferred_city_id'])) {
                $userPreferredCityId = (int)$dbUser['preferred_city_id'];
                $userPreferredCityName = $dbUser['city_name'] ?? null;
            }
        }

        if (isset($_GET['city_id'])) {
            $selectedCity = !empty($_GET['city_id']) ? (int)$_GET['city_id'] : null;
        } else {
            $selectedCity = $userPreferredCityId;
        }

        $cities = $theaterModel->getCities();
        $showtimes = $showtimeModel->getByMovieAndDate($id, $selectedDate, $selectedCity);
        $reviews = $reviewModel->getByMovie($id, $reviewSort);

        require_once __DIR__ . '/../models/Booking.php';
        $bookingModel = new Booking();
        $canReview = false;
        $hasBookedUpcoming = false;
        $hasReviewed = false;
        $userReview = null;

        if (Helper::isLoggedIn()) {
            $userId = Helper::currentUser()['id'];
            $canReview = $bookingModel->hasUserWatchedMovie($userId, $id);
            if (!$canReview) {
                $hasBookedUpcoming = $bookingModel->hasUserBookedMovie($userId, $id);
            }
            $hasReviewed = $reviewModel->hasUserReviewed($userId, $id);
            if ($hasReviewed) {
                $userReview = $reviewModel->getUserReviewForMovie($userId, $id);
            }
        }

        $this->view('movies/detail', [
            'pageTitle' => $movie['title'] . ' - CineBook',
            'movie' => $movie,
            'cities' => $cities,
            'showtimes' => $showtimes,
            'selectedDate' => $selectedDate,
            'selectedCity' => $selectedCity,
            'userPreferredCityId' => $userPreferredCityId,
            'userPreferredCityName' => $userPreferredCityName,
            'reviews' => $reviews,
            'reviewSort' => $reviewSort,
            'canReview' => $canReview,
            'hasBookedUpcoming' => $hasBookedUpcoming,
            'hasReviewed' => $hasReviewed,
            'userReview' => $userReview
        ]);
    }

    public function addReview(): void {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $movieId = (int)($_POST['movie_id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 5);
            $comment = trim($_POST['comment'] ?? '');
            $userId = Helper::currentUser()['id'];

            require_once __DIR__ . '/../models/Booking.php';
            $bookingModel = new Booking();
            if (!$bookingModel->hasUserWatchedMovie($userId, $movieId)) {
                if ($bookingModel->hasUserBookedMovie($userId, $movieId)) {
                    Helper::setFlash('warning', __('review_wait_showtime_flash'));
                } else {
                    Helper::setFlash('danger', __('review_require_booking_flash'));
                }
                $this->redirect("index.php?c=movie&a=detail&id=$movieId");
                return;
            }

            if ($movieId && $rating >= 1 && $rating <= 5) {
                $reviewModel = new Review();
                $reviewModel->create($movieId, $userId, $rating, $comment);
                Helper::setFlash('success', 'Cảm ơn bạn đã gửi đánh giá khách quan về bộ phim!');
            } else {
                Helper::setFlash('danger', 'Dữ liệu đánh giá không hợp lệ.');
            }
            $this->redirect("index.php?c=movie&a=detail&id=$movieId");
        }
        $this->redirect('index.php');
    }
}

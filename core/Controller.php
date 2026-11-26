<?php

abstract class Controller {
    protected function view(string $viewPath, array $data = [], string $layout = 'layouts/header'): void {
        $app = require __DIR__ . '/../config/app.php';
        $flash = $data['flash'] ?? Helper::getFlash();
        $user = $data['user'] ?? Helper::currentUser();
        extract($data);

        $file = __DIR__ . '/../views/' . $viewPath . '.php';
        if (file_exists($file)) {
            require_once $file;
        } else {
            die("View not found: " . htmlspecialchars($viewPath));
        }
    }

    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: " . $url);
        exit;
    }

    protected function requireLogin(?string $redirectUrl = null): void {
        if (!Helper::isLoggedIn()) {
            if ($redirectUrl) {
                $_SESSION['redirect_after_login'] = $redirectUrl;
            } elseif (!empty($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {

                $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
                $_SESSION['redirect_after_login'] = $query ? ('index.php?' . $query) : 'index.php';
            }
            Helper::setFlash('warning', 'Vui lòng đăng nhập để tiếp tục.');
            $this->redirect('index.php?c=auth&a=login');
        }
    }

    protected function validateCsrf(): bool {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            if (!Helper::validateCsrf($token)) {
                Helper::setFlash('danger', 'Yêu cầu không hợp lệ hoặc phiên làm việc đã hết hạn (CSRF Token mismatch). Vui lòng thử lại.');
                $this->redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
                return false;
            }
        }
        return true;
    }

    protected function requireAdmin(): void {
        if (!Helper::isAdmin()) {
            Helper::setFlash('danger', 'Bạn không có quyền truy cập khu vực Quản trị.');
            $this->redirect('index.php');
        }
    }
}

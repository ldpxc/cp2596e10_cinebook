<?php

class Helper {
    public static function formatMoney(float|int|string $amount): string {
        $lang = class_exists('Language') ? Language::getCurrentLang() : 'vi';
        if ($lang === 'en') {
            return number_format((float)$amount, 0, ',', '.') . ' VND';
        }
        return number_format((float)$amount, 0, ',', '.') . ' ₫';
    }

    public static function formatDate(string $date, string $format = 'd/m/Y'): string {
        $lang = class_exists('Language') ? Language::getCurrentLang() : 'vi';
        if ($lang === 'zh' || $lang === 'ja') {
            return date('Y年m月d日', strtotime($date));
        } elseif ($lang === 'en') {
            return date('M d, Y', strtotime($date));
        }
        return date($format, strtotime($date));
    }

    public static function formatTime(string $time): string {
        return date('H:i', strtotime($time));
    }

    public static function formatDateTime(string $dateTime): string {
        $lang = class_exists('Language') ? Language::getCurrentLang() : 'vi';
        if ($lang === 'zh' || $lang === 'ja') {
            return date('Y年m月d日 H:i', strtotime($dateTime));
        } elseif ($lang === 'en') {
            return date('M d, Y H:i', strtotime($dateTime));
        }
        return date('H:i - d/m/Y', strtotime($dateTime));
    }

    public static function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    public static function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }

    public static function isAdmin(): bool {
        return isset($_SESSION['user']) && ($_SESSION['user']['role_id'] == 1 || $_SESSION['user']['role_name'] === 'admin');
    }

    public static function setFlash(string $type, string $message): void {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    public static function getFlash(): ?array {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    public static function getMembershipBadge(string $tier): string {
        $diamondLabel = function_exists('__') ? __('tier_diamond') : 'Kim Cương';
        $vipLabel = function_exists('__') ? __('tier_vip') : 'VIP';
        $standardLabel = function_exists('__') ? __('tier_standard') : 'Tiêu Chuẩn';

        return match($tier) {
            'diamond' => '<span class="badge bg-info text-dark"><i class="fas fa-gem me-1"></i>' . htmlspecialchars($diamondLabel) . '</span>',
            'vip' => '<span class="badge bg-warning text-dark"><i class="fas fa-crown me-1"></i>' . htmlspecialchars($vipLabel) . '</span>',
            default => '<span class="badge bg-secondary"><i class="fas fa-user me-1"></i>' . htmlspecialchars($standardLabel) . '</span>'
        };
    }

    public static function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string {
        $token = htmlspecialchars(self::csrfToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function validateCsrf(?string $token): bool {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function getSessionId(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return session_id();
    }

    public static function sanitize(string $data): string {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    public static function isShowtimeExpired(string $showDate, string $startTime): bool {
        $timestamp = strtotime($showDate . ' ' . $startTime);
        if ($timestamp === false) {
            return false;
        }
        return $timestamp <= time();
    }

    public static function url(string $path = ''): string {
        $app = require __DIR__ . '/../config/app.php';
        $base = $app['base_url'];
        if (empty($path)) return $base;
        return $base . '/' . ltrim($path, '/');
    }
}

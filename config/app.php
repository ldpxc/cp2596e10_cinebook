<?php

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/cinebook/index.php'));
$baseUrl = rtrim($protocol . $host . $scriptDir, '/');

return [
    'app_name' => 'CineBook Cinema',
    'app_tagline' => 'Nền tảng đặt vé xem phim trực tuyến hàng đầu',
    'base_url' => $baseUrl,
    'currency' => 'VNĐ',

    'spend_per_point' => 10000,

    'point_value' => 1000,

    'membership' => [
        'standard' => ['min_points' => 0, 'bonus_percent' => 0, 'label' => 'Thành viên Tiêu Chuẩn'],
        'vip' => ['min_points' => 200, 'bonus_percent' => 5, 'label' => 'Thành viên VIP (Tặng +5% điểm)'],
        'diamond' => ['min_points' => 500, 'bonus_percent' => 10, 'label' => 'Thành viên Kim Cương (Tặng +10% điểm)']
    ]
];

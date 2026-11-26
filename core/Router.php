<?php

class Router {
    public static function dispatch(): void {

        $controllerName = 'HomeController';
        $actionName = 'index';

        if (isset($_GET['c'])) {
            $controllerName = ucfirst($_GET['c']) . 'Controller';
            $actionName = $_GET['a'] ?? 'index';
        } elseif (isset($_GET['url'])) {
            $parts = explode('/', trim($_GET['url'], '/'));
            if (!empty($parts[0])) {
                $controllerName = ucfirst($parts[0]) . 'Controller';
            }
            if (!empty($parts[1])) {
                $actionName = $parts[1];
            }
        }

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $actionName)) {
                    $controller->$actionName();
                    return;
                }
            }
        }

        http_response_code(404);
        echo "<div style='font-family:sans-serif;padding:40px;text-align:center;background:#1a1a2e;color:#fff;min-height:100vh;'>
            <h1 style='color:#e94560;font-size:48px;'>404</h1>
            <h2>Không tìm thấy trang yêu cầu</h2>
            <p>Đường dẫn hoặc chức năng không tồn tại.</p>
            <a href='index.php' style='display:inline-block;margin-top:20px;padding:10px 25px;background:#e94560;color:#fff;text-decoration:none;border-radius:5px;'>Về Trang Chủ</a>
        </div>";
    }
}

<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/City.php';

class CityController extends Controller {
    public function __construct() {
        $this->requireAdmin();
    }

    public function index(): void {
        $cityModel = new City();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';
            $id = (int)($_POST['id'] ?? 0);
            $name = (string)($_POST['name'] ?? '');

            if ($action === 'create') {
                $res = $cityModel->create($name);
            } elseif ($action === 'update') {
                $res = $cityModel->update($id, $name);
            } elseif ($action === 'delete') {
                $res = $cityModel->delete($id);
            } else {
                $res = ['success' => false, 'message' => __('inv_msg_invalid_action')];
            }
            Helper::setFlash($res['success'] ? 'success' : 'danger', $res['message']);
            $this->redirect('index.php?c=city&a=index');
        }

        $keyword = trim($_GET['keyword'] ?? '');
        $this->view('admin/cities', [
            'pageTitle' => __('city_title') . ' - CineBook Admin',
            'cities'    => $cityModel->getAllWithStats($keyword),
            'keyword'   => $keyword,
        ]);
    }
}

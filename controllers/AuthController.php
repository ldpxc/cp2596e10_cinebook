<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Theater.php';

class AuthController extends Controller {
    public function login(): void {
        if (Helper::isLoggedIn()) {
            $this->redirect('index.php');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                Helper::setFlash('danger', 'Vui lòng điền đầy đủ Email và Mật khẩu.');
            } else {
                try {
                    $userModel = new User();
                    $user = $userModel->findByEmail($email);

                    $isPasswordValid = false;
                    if ($user && !empty($user['password_hash'])) {
                        $isPasswordValid = password_verify($password, $user['password_hash']);
                    }

                    if ($user && $isPasswordValid) {

                        if (($user['status'] ?? 'active') === 'disabled') {
                            Helper::setFlash('danger', 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.');
                            $this->view('auth/login', [
                                'pageTitle' => 'Đăng nhập - CineBook'
                            ]);
                            return;
                        }

                        $_SESSION['user'] = [
                            'id' => $user['id'],
                            'full_name' => $user['full_name'],
                            'email' => $user['email'],
                            'phone' => $user['phone'],
                            'role_id' => $user['role_id'],
                            'role_name' => $user['role_name'] ?? ($user['role_id'] == 1 ? 'admin' : 'customer'),
                            'membership_tier' => $user['membership_tier'] ?? 'standard',
                            'reward_points' => (int)($user['reward_points'] ?? 0)
                        ];

                        require_once __DIR__ . '/../models/Seat.php';
                        $seatModel = new Seat();
                        $seatModel->attachUserToHolds(Helper::getSessionId(), (int)$user['id']);

                        Helper::setFlash('success', 'Đăng nhập thành công! Chào mừng ' . htmlspecialchars($user['full_name']));

                        if (!empty($_SESSION['redirect_after_login'])) {
                            $targetUrl = $_SESSION['redirect_after_login'];
                            unset($_SESSION['redirect_after_login']);
                            $this->redirect($targetUrl);
                            return;
                        }

                        if (!empty($_SESSION['checkout_booking']) && !empty($_SESSION['checkout_booking']['seats'])) {
                            $this->redirect('index.php?c=booking&a=checkout');
                            return;
                        }

                        if ($user['role_id'] == 1) {
                            $this->redirect('index.php?c=admin&a=dashboard');
                        } else {
                            $this->redirect('index.php');
                        }
                    } else {
                        Helper::setFlash('danger', 'Email hoặc mật khẩu không chính xác.');
                    }
                } catch (Exception $e) {
                    Helper::setFlash('danger', 'Lỗi đăng nhập: ' . $e->getMessage());
                }
            }
        }

        $this->view('auth/login', [
            'pageTitle' => 'Đăng nhập - CineBook'
        ]);
    }

    public function register(): void {
        if (Helper::isLoggedIn()) {
            $this->redirect('index.php');
        }

        $theaterModel = new Theater();
        $cities = $theaterModel->getCities();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');
            $cityId = !empty($_POST['city_id']) ? (int)$_POST['city_id'] : null;

            if (empty($fullName) || empty($email) || empty($phone) || empty($password)) {
                Helper::setFlash('danger', 'Vui lòng điền đầy đủ các thông tin bắt buộc.');
            } elseif ($password !== $confirmPassword) {
                Helper::setFlash('danger', 'Mật khẩu xác nhận không khớp.');
            } elseif (strlen($password) < 6) {
                Helper::setFlash('danger', 'Mật khẩu phải có tối thiểu 6 ký tự.');
            } else {
                try {
                    $userModel = new User();
                    if ($userModel->findByEmail($email)) {
                        Helper::setFlash('danger', 'Email này đã được sử dụng. Vui lòng chọn email khác.');
                    } else {
                        $userId = $userModel->register($fullName, $email, $phone, $password, $cityId);
                        $user = $userModel->findById($userId);
                        $_SESSION['user'] = [
                            'id' => $user['id'],
                            'full_name' => $user['full_name'],
                            'email' => $user['email'],
                            'phone' => $user['phone'],
                            'role_id' => $user['role_id'],
                            'role_name' => $user['role_name'] ?? 'customer',
                            'membership_tier' => $user['membership_tier'] ?? 'standard',
                            'reward_points' => (int)($user['reward_points'] ?? 50)
                        ];

                        require_once __DIR__ . '/../models/Seat.php';
                        $seatModel = new Seat();
                        $seatModel->attachUserToHolds(Helper::getSessionId(), (int)$user['id']);

                        Helper::setFlash('success', 'Đăng ký thành công! Bạn được tặng 50 điểm thành viên chào mừng.');

                        if (!empty($_SESSION['redirect_after_login'])) {
                            $targetUrl = $_SESSION['redirect_after_login'];
                            unset($_SESSION['redirect_after_login']);
                            $this->redirect($targetUrl);
                            return;
                        }

                        if (!empty($_SESSION['checkout_booking']) && !empty($_SESSION['checkout_booking']['seats'])) {
                            $this->redirect('index.php?c=booking&a=checkout');
                            return;
                        }

                        $this->redirect('index.php');
                    }
                } catch (Exception $e) {
                    Helper::setFlash('danger', 'Lỗi khi tạo tài khoản: ' . $e->getMessage());
                }
            }
        }

        $this->view('auth/register', [
            'pageTitle' => 'Đăng ký tài khoản - CineBook',
            'cities' => $cities
        ]);
    }

    public function logout(): void {
        unset($_SESSION['user']);
        Helper::setFlash('info', 'Bạn đã đăng xuất thành công.');
        $this->redirect('index.php');
    }

    public function profile(): void {
        $this->requireLogin();
        $userModel = new User();
        $theaterModel = new Theater();

        $currentUser = Helper::currentUser();
        $user = $userModel->findById($currentUser['id']);
        $cities = $theaterModel->getCities();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $fullName = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $age = (int)($_POST['age'] ?? 0);
            $language = trim($_POST['preferred_language'] ?? 'vi');
            $cityId = !empty($_POST['city_id']) ? (int)$_POST['city_id'] : null;

            $userModel->updateProfile($currentUser['id'], $fullName, $phone, $age, $language, $cityId);
            $_SESSION['user']['full_name'] = $fullName;
            $_SESSION['user']['phone'] = $phone;

            Helper::setFlash('success', 'Cập nhật thông tin cá nhân thành công!');
            $this->redirect('index.php?c=auth&a=profile');
        }

        $this->view('user/profile', [
            'pageTitle' => 'Hồ Sơ Cá Nhân - CineBook',
            'user' => $user,
            'cities' => $cities
        ]);
    }

    public function forgotPassword(): void {
        if (Helper::isLoggedIn()) {
            $this->redirect('index.php');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $email = trim($_POST['email'] ?? '');

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Helper::setFlash('danger', 'Vui lòng nhập địa chỉ email hợp lệ.');
                $this->redirect('index.php?c=auth&a=forgotPassword');
                return;
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user) {

                $token     = bin2hex(random_bytes(32));
                $expiresAt = date('Y-m-d H:i:s', time() + 3600);
                $userModel->savePasswordResetToken((int)$user['id'], $token, $expiresAt);

                $resetLink = "index.php?c=auth&a=resetPassword&token={$token}&email=" . urlencode($email);
                $_SESSION['demo_reset_link'] = $resetLink;

                Helper::setFlash('success', 'Yêu cầu khôi phục mật khẩu đã được tiếp nhận thành công!');
            } else {
                Helper::setFlash('success', 'Nếu email này đã đăng ký, hướng dẫn đặt lại mật khẩu sẽ được gửi tới bạn trong giây lát.');
            }
            $this->redirect('index.php?c=auth&a=forgotPassword');
            return;
        }

        $demoResetLink = $_SESSION['demo_reset_link'] ?? null;
        unset($_SESSION['demo_reset_link']);

        $this->view('auth/forgot_password', [
            'pageTitle' => 'Quên Mật Khẩu - CineBook',
            'demoResetLink' => $demoResetLink
        ]);
    }

    public function resetPassword(): void {
        if (Helper::isLoggedIn()) {
            $this->redirect('index.php');
        }

        $token = trim($_GET['token'] ?? $_POST['token'] ?? '');
        $email = trim($_GET['email'] ?? $_POST['email'] ?? '');

        if (empty($token) || empty($email)) {
            Helper::setFlash('danger', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect('index.php?c=auth&a=forgotPassword');
            return;
        }

        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (strlen($newPassword) < 6) {
                Helper::setFlash('danger', 'Mật khẩu mới phải có ít nhất 6 ký tự.');
                $this->redirect("index.php?c=auth&a=resetPassword&token={$token}&email=" . urlencode($email));
                return;
            }
            if ($newPassword !== $confirmPassword) {
                Helper::setFlash('danger', 'Mật khẩu xác nhận không khớp. Vui lòng nhập lại.');
                $this->redirect("index.php?c=auth&a=resetPassword&token={$token}&email=" . urlencode($email));
                return;
            }

            $user = $userModel->findByEmail($email);
            if (!$user || !$userModel->verifyPasswordResetToken((int)$user['id'], $token)) {
                Helper::setFlash('danger', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn (1 giờ). Vui lòng thực hiện lại.');
                $this->redirect('index.php?c=auth&a=forgotPassword');
                return;
            }

            $userModel->changePassword((int)$user['id'], $newPassword);
            $userModel->clearPasswordResetToken((int)$user['id']);

            Helper::setFlash('success', 'Mật khẩu đã được đặt lại thành công! Vui lòng đăng nhập bằng mật khẩu mới.');
            $this->redirect('index.php?c=auth&a=login');
            return;
        }

        $user = $userModel->findByEmail($email);
        if (!$user || !$userModel->verifyPasswordResetToken((int)$user['id'], $token)) {
            Helper::setFlash('danger', 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.');
            $this->redirect('index.php?c=auth&a=forgotPassword');
            return;
        }

        $this->view('auth/reset_password', [
            'pageTitle' => 'Đặt Lại Mật Khẩu - CineBook',
            'token'     => $token,
            'email'     => $email
        ]);
    }

    public function changePassword(): void {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $oldPassword = trim($_POST['old_password'] ?? '');
            $newPassword = trim($_POST['new_password'] ?? '');
            $confirmPassword = trim($_POST['confirm_password'] ?? '');

            $userModel = new User();
            $user = $userModel->findById(Helper::currentUser()['id']);

            if (!password_verify($oldPassword, $user['password_hash'])) {
                Helper::setFlash('danger', 'Mật khẩu hiện tại không đúng.');
            } elseif ($newPassword !== $confirmPassword) {
                Helper::setFlash('danger', 'Mật khẩu mới và xác nhận mật khẩu không khớp.');
            } elseif (strlen($newPassword) < 6) {
                Helper::setFlash('danger', 'Mật khẩu mới phải có tối thiểu 6 ký tự.');
            } else {
                $userModel->changePassword($user['id'], $newPassword);
                Helper::setFlash('success', 'Đổi mật khẩu thành công!');
            }
        }
        $this->redirect('index.php?c=auth&a=profile');
    }
}

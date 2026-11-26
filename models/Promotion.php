<?php

require_once __DIR__ . '/../core/Model.php';

class Promotion extends Model {

    public function getActive(): array {
        $promos = $this->fetchAll("SELECT * FROM promotions WHERE is_active = 1 AND ? BETWEEN start_date AND end_date ORDER BY id DESC", [date('Y-m-d H:i:s')]);
        if (class_exists('Language')) {
            foreach ($promos as &$p) {
                $p = Language::translatePromotion($p);
            }
        }
        return $promos;
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM promotions ORDER BY id DESC");
    }

    public function getById(int $id): ?array {
        $row = $this->fetchOne("SELECT * FROM promotions WHERE id = ?", [$id]);
        return $row ?: null;
    }

    public function codeExists(string $code, int $exceptId = 0): bool {
        return (bool)$this->fetchOne("SELECT id FROM promotions WHERE code = ? AND id <> ?", [$code, $exceptId]);
    }

    public function validateInput(array $post, int $exceptId = 0): array {
        $code = strtoupper(trim((string)($post['code'] ?? '')));
        $title = trim((string)($post['title'] ?? ''));
        if ($code === '' || $title === '') {
            throw new RuntimeException(__('admin_promo_code_title_required'));
        }
        if (!preg_match('/^[A-Z0-9_-]{3,30}$/', $code)) {
            throw new RuntimeException(__('admin_promo_code_format'));
        }

        $type = (string)($post['discount_type'] ?? 'percent');
        if ($type === 'fixed') $type = 'fixed_amount';
        if (!in_array($type, ['percent', 'fixed_amount'], true)) {
            throw new RuntimeException(__('admin_promo_type_invalid'));
        }
        $value = (float)($post['discount_value'] ?? 0);
        if ($value <= 0) {
            throw new RuntimeException(__('admin_promo_value_positive'));
        }
        if ($type === 'percent' && $value > 100) {
            throw new RuntimeException(__('admin_promo_percent_range'));
        }
        $minOrder = (float)($post['min_order_amount'] ?? 0);
        if ($minOrder < 0) {
            throw new RuntimeException(__('admin_promo_min_order_invalid'));
        }

        $start = self::dateTime($post['start_date'] ?? '', '00:00:00');
        $end = self::dateTime($post['end_date'] ?? '', '23:59:59');
        if ($start === null || $end === null) {
            throw new RuntimeException(__('admin_promo_date_invalid'));
        }

        $today = date('Y-m-d');
        $startDay = substr($start, 0, 10);
        $endDay = substr($end, 0, 10);
        $old = $exceptId ? $this->getById($exceptId) : null;
        $keepsStart = $old && substr($old['start_date'], 0, 10) === $startDay;
        if ($startDay < $today && !$keepsStart) {
            throw new RuntimeException(__('admin_promo_start_past'));
        }
        if ($endDay <= $startDay) {
            throw new RuntimeException(__('admin_promo_end_before_start'));
        }
        if ($endDay < $today) {
            throw new RuntimeException(__('admin_promo_end_past'));
        }

        if ($this->codeExists($code, $exceptId)) {
            throw new RuntimeException(__('admin_promo_code_duplicate'));
        }

        return [
            'code'             => $code,
            'title'            => $title,
            'description'      => trim((string)($post['description'] ?? '')),
            'discount_type'    => $type,
            'discount_value'   => $value,
            'min_order_amount' => $minOrder,
            'start_date'       => $start,
            'end_date'         => $end,
            'is_active'        => isset($post['is_active']) ? 1 : 0,
        ];
    }

    private static function dateTime($v, string $time): ?string {
        $v = trim((string)$v);
        if ($v === '') return null;
        $d = substr($v, 0, 10);
        $dt = DateTime::createFromFormat('Y-m-d', $d);
        if (!$dt || $dt->format('Y-m-d') !== $d) return null;
        return strlen($v) === 10 ? "$d $time" : $v;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO promotions (code, title, description, banner_url, discount_type, discount_value, min_order_amount, start_date, end_date, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $this->query($sql, [
            $data['code'],
            $data['title'],
            $data['description'],
            $data['banner_url'] ?? null,
            $data['discount_type'],
            $data['discount_value'],
            $data['min_order_amount'],
            $data['start_date'],
            $data['end_date'],
            $data['is_active'],
        ]);
        return (int)$this->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE promotions SET code=?, title=?, description=?, banner_url=?, discount_type=?, discount_value=?,
                min_order_amount=?, start_date=?, end_date=?, is_active=? WHERE id=?";
        $this->query($sql, [
            $data['code'],
            $data['title'],
            $data['description'],
            $data['banner_url'] ?? null,
            $data['discount_type'],
            $data['discount_value'],
            $data['min_order_amount'],
            $data['start_date'],
            $data['end_date'],
            $data['is_active'],
            $id,
        ]);
        return true;
    }

    public function delete(int $id): bool {
        $promo = $this->getById($id);
        $this->query("DELETE FROM promotions WHERE id = ?", [$id]);
        if ($promo) {
            Upload::deleteLocal($promo['banner_url'] ?? null, 'banners');
        }
        return true;
    }

    public function setActive(int $id, int $isActive): bool {
        $this->query("UPDATE promotions SET is_active = ? WHERE id = ?", [$isActive, $id]);
        return true;
    }

    public function publishIfNeeded(int $id): int {
        $promo = $this->getById($id);
        if (!$promo || !(int)$promo['is_active'] || !empty($promo['notified_at'])
            || strtotime($promo['end_date']) < time()) {
            return 0;
        }

        $discountText = $promo['discount_type'] === 'percent'
            ? 'Giảm ' . (float)$promo['discount_value'] . '%'
            : 'Giảm ' . Helper::formatMoney($promo['discount_value']);
        $minOrderText = (float)$promo['min_order_amount'] > 0
            ? 'đơn hàng từ ' . Helper::formatMoney($promo['min_order_amount'])
            : 'mọi đơn hàng';
        $period = 'Thời gian áp dụng: từ ' . Helper::formatDate($promo['start_date']) . ' đến ' . Helper::formatDate($promo['end_date']) . '.';

        $title = "🎁 Ưu đãi mới: {$promo['title']} (Mã: {$promo['code']})";
        $message = "CineBook vừa tung ra mã ưu đãi [{$promo['code']}]: {$discountText} dành cho {$minOrderText}. {$period}";
        if (!empty($promo['description'])) {
            $message .= "\nChi tiết: " . $promo['description'];
        }
        $message .= "\nNhập mã tại bước thanh toán để nhận ngay giá tốt!";

        $stmt = $this->query(
            "INSERT INTO notifications (user_id, title, message, type, is_read, created_at)
             SELECT u.id, ?, ?, 'promotion', 0, ? FROM users u
             JOIN roles r ON r.id = u.role_id WHERE r.name = 'customer'",
            [$title, $message, date('Y-m-d H:i:s')]
        );
        $count = $stmt ? $stmt->rowCount() : 0;
        $this->query("UPDATE promotions SET notified_at = ? WHERE id = ?", [date('Y-m-d H:i:s'), $id]);
        return $count;
    }

    public function validateCode(string $code, float $orderAmount): array {
        $promo = $this->fetchOne(
            "SELECT * FROM promotions WHERE code = ? AND is_active = 1 AND ? BETWEEN start_date AND end_date",
            [strtoupper(trim($code)), date('Y-m-d H:i:s')]
        );

        if (!$promo) {
            return ['valid' => false, 'message' => __('promo_invalid_code')];
        }

        if ($orderAmount < (float)$promo['min_order_amount']) {
            return [
                'valid' => false,
                'message' => __('promo_min_order', ['amount' => Helper::formatMoney($promo['min_order_amount'])])
            ];
        }

        if ($promo['discount_type'] === 'percent') {
            $discount = round(($orderAmount * (float)$promo['discount_value']) / 100);
        } else {
            $discount = (float)$promo['discount_value'];
        }

        $discount = min($discount, $orderAmount);

        return [
            'valid' => true,
            'promo' => $promo,
            'discount' => $discount,
            'message' => __('promo_applied', ['amount' => Helper::formatMoney($discount)])
        ];
    }
}

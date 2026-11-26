<?php

require_once __DIR__ . '/../core/Model.php';

class City extends Model {

    public function getAllWithStats(string $keyword = ''): array {
        $sql = "SELECT c.id, c.name,
                       (SELECT COUNT(*) FROM theaters t WHERE t.city_id = c.id) AS theater_count,
                       (SELECT COUNT(*) FROM users u WHERE u.preferred_city_id = c.id) AS user_count
                FROM cities c";
        $params = [];
        if ($keyword !== '') {
            $sql .= " WHERE c.name LIKE ?";
            $params[] = '%' . $keyword . '%';
        }
        $sql .= " ORDER BY c.name ASC";
        return $this->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM cities WHERE id = ?", [$id]);
    }

    public function nameExists(string $name, int $exceptId = 0): bool {
        $row = $this->fetchOne("SELECT id FROM cities WHERE name = ? AND id <> ?", [trim($name), $exceptId]);
        return (bool)$row;
    }

    public function create(string $name): array {
        $name = trim($name);
        if ($name === '') {
            return ['success' => false, 'message' => __('city_msg_name_required')];
        }
        if (mb_strlen($name) > 100) {
            return ['success' => false, 'message' => __('city_msg_name_too_long')];
        }
        if ($this->nameExists($name)) {
            return ['success' => false, 'message' => __('city_msg_name_exists', ['name' => $name])];
        }
        $this->query("INSERT INTO cities (name) VALUES (?)", [$name]);
        return ['success' => true, 'message' => __('city_msg_created', ['name' => $name])];
    }

    public function update(int $id, string $name): array {
        $name = trim($name);
        if (!$this->findById($id)) {
            return ['success' => false, 'message' => __('city_msg_not_found')];
        }
        if ($name === '') {
            return ['success' => false, 'message' => __('city_msg_name_required')];
        }
        if (mb_strlen($name) > 100) {
            return ['success' => false, 'message' => __('city_msg_name_too_long')];
        }
        if ($this->nameExists($name, $id)) {
            return ['success' => false, 'message' => __('city_msg_name_exists', ['name' => $name])];
        }
        $this->query("UPDATE cities SET name = ? WHERE id = ?", [$name, $id]);
        return ['success' => true, 'message' => __('city_msg_updated', ['name' => $name])];
    }

    public function delete(int $id): array {
        $city = $this->findById($id);
        if (!$city) {
            return ['success' => false, 'message' => __('city_msg_not_found')];
        }
        $count = $this->fetchOne("SELECT COUNT(*) AS n FROM theaters WHERE city_id = ?", [$id]);
        if ((int)($count['n'] ?? 0) > 0) {
            return ['success' => false, 'message' => __('city_msg_has_theaters', ['name' => $city['name'], 'count' => $count['n']])];
        }
        $this->query("UPDATE users SET preferred_city_id = NULL WHERE preferred_city_id = ?", [$id]);
        $this->query("DELETE FROM cities WHERE id = ?", [$id]);
        return ['success' => true, 'message' => __('city_msg_deleted', ['name' => $city['name']])];
    }
}

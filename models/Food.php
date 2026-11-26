<?php

require_once __DIR__ . '/../core/Model.php';

class Food extends Model {
    public function getActive(): array {
        $foods = $this->fetchAll("SELECT * FROM food_beverages WHERE is_active = 1 ORDER BY category ASC, price DESC");
        if (class_exists('Language')) {
            foreach ($foods as &$f) {
                $f = Language::translateFood($f);
            }
        }
        return $foods;
    }

    public function getAll(?string $keyword = null, ?string $category = null, ?int $isActive = null): array {
        $sql = "SELECT * FROM food_beverages WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $kw = '%' . trim($keyword) . '%';
            $params[] = $kw;
            $params[] = $kw;
        }

        if (!empty($category)) {
            $sql .= " AND category = ?";
            $params[] = $category;
        }

        if ($isActive !== null && $isActive !== '') {
            $sql .= " AND is_active = ?";
            $params[] = (int)$isActive;
        }

        $sql .= " ORDER BY category ASC, id DESC";
        return $this->fetchAll($sql, $params);
    }

    public function getById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM food_beverages WHERE id = ?", [$id]);
    }

    public function create(string $name, string $category, ?string $desc, float $price, ?string $imageUrl): int {
        $this->query(
            "INSERT INTO food_beverages (name, category, description, price, image_url, is_active)
             VALUES (?, ?, ?, ?, ?, 1)",
            [$name, $category, $desc, $price, $imageUrl]
        );
        return (int)$this->lastInsertId();
    }

    public function update(int $id, string $name, string $category, ?string $desc, float $price, ?string $imageUrl, bool $isActive): bool {
        $this->query(
            "UPDATE food_beverages SET name = ?, category = ?, description = ?, price = ?, image_url = ?, is_active = ? WHERE id = ?",
            [$name, $category, $desc, $price, $imageUrl, $isActive ? 1 : 0, $id]
        );
        return true;
    }

    public function delete(int $id): bool {
        $this->query("DELETE FROM food_beverages WHERE id = ?", [$id]);
        return true;
    }
}

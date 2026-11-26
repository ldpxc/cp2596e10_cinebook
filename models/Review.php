<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/Movie.php';

class Review extends Model {
    public function getByMovie(int $movieId, string $sort = 'latest'): array {
        $orderBy = match($sort) {
            'highest' => 'r.rating DESC, r.created_at DESC',
            'lowest' => 'r.rating ASC, r.created_at DESC',
            default => 'r.created_at DESC'
        };

        return $this->fetchAll(
            "SELECT r.*, u.full_name as user_name, u.membership_tier
             FROM reviews r
             JOIN users u ON r.user_id = u.id
             WHERE r.movie_id = ? AND r.status = 'approved'
             ORDER BY $orderBy",
            [$movieId]
        );
    }

    public function hasUserReviewed(int $userId, int $movieId): bool {
        $res = $this->fetchOne("SELECT id FROM reviews WHERE user_id = ? AND movie_id = ? LIMIT 1", [$userId, $movieId]);
        return !empty($res);
    }

    public function getReviewedMovieIdsByUser(int $userId): array {
        $rows = $this->fetchAll("SELECT DISTINCT movie_id FROM reviews WHERE user_id = ?", [$userId]);
        $map = [];
        foreach ($rows as $row) {
            $map[(int)$row['movie_id']] = true;
        }
        return $map;
    }

    public function getUserReviewForMovie(int $userId, int $movieId): ?array {
        return $this->fetchOne("SELECT * FROM reviews WHERE user_id = ? AND movie_id = ? LIMIT 1", [$userId, $movieId]);
    }

    public function create(int $movieId, int $userId, int $rating, ?string $comment): int {
        $this->query(
            "INSERT INTO reviews (movie_id, user_id, rating, comment, status) VALUES (?, ?, ?, ?, 'approved')",
            [$movieId, $userId, $rating, $comment]
        );
        $reviewId = (int)$this->lastInsertId();

        $movieModel = new Movie();
        $movieModel->updateAverageRating($movieId);

        return $reviewId;
    }

    public function getAllForAdmin(?string $keyword = null, ?string $status = null): array {
        $sql = "SELECT r.*, m.title as movie_title, u.full_name as user_name, u.email as user_email
                FROM reviews r
                JOIN movies m ON r.movie_id = m.id
                JOIN users u ON r.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }

        if (!empty($keyword)) {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (m.title LIKE ? OR u.full_name LIKE ? OR r.comment LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY r.created_at DESC";
        return $this->fetchAll($sql, $params);
    }

    public function updateStatus(int $id, string $status): bool {
        $review = $this->fetchOne("SELECT movie_id FROM reviews WHERE id = ?", [$id]);
        $this->query("UPDATE reviews SET status = ? WHERE id = ?", [$status, $id]);
        if ($review) {
            $movieModel = new Movie();
            $movieModel->updateAverageRating((int)$review['movie_id']);
        }
        return true;
    }

    public function delete(int $id): bool {
        $review = $this->fetchOne("SELECT movie_id FROM reviews WHERE id = ?", [$id]);
        $this->query("DELETE FROM reviews WHERE id = ?", [$id]);
        if ($review) {
            $movieModel = new Movie();
            $movieModel->updateAverageRating((int)$review['movie_id']);
        }
        return true;
    }
}

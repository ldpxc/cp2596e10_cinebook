<?php

require_once __DIR__ . '/../core/Model.php';

class Movie extends Model {
    public const AGE_RATINGS = ['P', 'K', 'C13', 'C16', 'C18'];
    public const STATUSES = ['now_showing', 'coming_soon', 'ended'];

    private static bool $statusSynced = false;

    public function __construct() {
        parent::__construct();
        self::syncStatuses($this->db);
    }

    private static function statusCase(): string {
        return "CASE WHEN release_date > ? THEN 'coming_soon'
                     WHEN end_date IS NOT NULL AND end_date < ? THEN 'ended'
                     ELSE 'now_showing' END";
    }

    public static function computeStatus(string $releaseDate, ?string $endDate, ?string $today = null): string {
        $today = $today ?? date('Y-m-d');
        if ($releaseDate > $today) return 'coming_soon';
        if (!empty($endDate) && $endDate < $today) return 'ended';
        return 'now_showing';
    }

    public static function syncStatuses(PDO $db, bool $force = false): void {
        if (self::$statusSynced && !$force) return;
        self::$statusSynced = true;
        try {
            $case = self::statusCase();
            $today = date('Y-m-d');
            $db->prepare("UPDATE movies SET status = $case WHERE status <> $case")
               ->execute([$today, $today, $today, $today]);
        } catch (Throwable $e) {

        }
    }

    private function formatMovieRows(array $movies): array {
        if (!class_exists('Language')) return $movies;
        foreach ($movies as &$m) {
            $m = Language::translateMovieData($m);
        }
        return $movies;
    }

    private function formatMovieRow(?array $m): ?array {
        if (!$m || !class_exists('Language')) return $m;
        return Language::translateMovieData($m);
    }

    public function getFeatured(): array {
        $movies = $this->fetchAll("SELECT * FROM movies WHERE status = 'now_showing' ORDER BY average_rating DESC, release_date DESC LIMIT 5");
        return $this->formatMovieRows($movies);
    }

    public function getNowShowing(): array {
        $movies = $this->fetchAll("SELECT * FROM movies WHERE status = 'now_showing' ORDER BY release_date DESC");
        return $this->formatMovieRows($movies);
    }

    public function getComingSoon(): array {
        $movies = $this->fetchAll("SELECT * FROM movies WHERE status = 'coming_soon' ORDER BY release_date ASC");
        return $this->formatMovieRows($movies);
    }

    private function keywordCondition(string $keyword, array &$params): string {
        $kw = '%' . trim($keyword) . '%';
        $params[] = $kw;
        $params[] = $kw;
        return "(m.title LIKE ? OR EXISTS (SELECT 1 FROM movie_people mp JOIN people p ON p.id = mp.person_id WHERE mp.movie_id = m.id AND p.name LIKE ?))";
    }

    public function getAll(?string $keyword = null, ?int $genreId = null, ?string $status = null, bool $translate = true): array {
        $where = ["1=1"];
        $params = [];

        if (!empty($genreId)) {
            $where[] = "EXISTS (SELECT 1 FROM movie_genres mg WHERE mg.movie_id = m.id AND mg.genre_id = ?)";
            $params[] = $genreId;
        }
        if (!empty($status) && in_array($status, self::STATUSES, true)) {
            $where[] = "m.status = ?";
            $params[] = $status;
        }
        if (!empty($keyword)) {
            $where[] = $this->keywordCondition($keyword, $params);
        }

        $rows = $this->fetchAll("SELECT m.* FROM movies m WHERE " . implode(" AND ", $where) . " ORDER BY m.id DESC", $params);
        return $translate ? $this->formatMovieRows($rows) : $rows;
    }

    public function getById(int $id): ?array {
        $movie = $this->fetchOne("SELECT * FROM movies WHERE id = ?", [$id]);
        if ($movie) {
            $movie['genres'] = $this->getGenres($id);
            $movie = $this->formatMovieRow($movie);
        }
        return $movie;
    }

    public function getGenres(int $movieId): array {
        $genres = $this->fetchAll("SELECT g.* FROM genres g JOIN movie_genres mg ON g.id = mg.genre_id WHERE mg.movie_id = ?", [$movieId]);
        if (class_exists('Language')) {
            foreach ($genres as &$g) {
                $g['name'] = Language::translateGenre($g['name']);
            }
        }
        return $genres;
    }

    public function getAllGenres(): array {
        $genres = $this->fetchAll("SELECT * FROM genres ORDER BY name ASC");
        if (class_exists('Language')) {
            foreach ($genres as &$g) {
                $g['name'] = Language::translateGenre($g['name']);
            }
        }
        return $genres;
    }

    public const SORTS = ['release_desc', 'release_asc', 'rating_desc', 'title_asc'];

    public function filterMovies(array $params): array {
        $where = ["1=1"];
        $bindings = [];

        if (!empty($params['genre_id'])) {
            $where[] = "EXISTS (SELECT 1 FROM movie_genres mg WHERE mg.movie_id = m.id AND mg.genre_id = ?)";
            $bindings[] = (int)$params['genre_id'];
        }

        $st = [];
        $stBind = [];
        if (!empty($params['city_id'])) {
            $st[] = "t.city_id = ?";
            $stBind[] = (int)$params['city_id'];
        }
        if (!empty($params['theater_id'])) {
            $st[] = "t.id = ?";
            $stBind[] = (int)$params['theater_id'];
        }
        if (!empty($params['show_date'])) {
            $st[] = "st.show_date = ?";
            $stBind[] = $params['show_date'];
        } elseif ($st) {
            $st[] = "st.show_date >= ?";
            $stBind[] = date('Y-m-d');
        }
        if ($st) {
            $where[] = "EXISTS (SELECT 1 FROM showtimes st
                                JOIN rooms r ON r.id = st.room_id
                                JOIN theaters t ON t.id = r.theater_id
                                WHERE st.movie_id = m.id AND st.status <> 'cancelled' AND " . implode(" AND ", $st) . ")";
            $bindings = array_merge($bindings, $stBind);
        }

        if (!empty($params['language'])) {
            $where[] = "m.language LIKE ?";
            $bindings[] = '%' . $params['language'] . '%';
        }

        if (!empty($params['min_rating'])) {
            $where[] = "m.average_rating >= ?";
            $bindings[] = (float)$params['min_rating'];
        }

        $status = $params['status'] ?? 'now_showing';
        if ($status === 'active') {
            $where[] = "m.status IN ('now_showing', 'coming_soon')";
        } elseif (in_array($status, ['now_showing', 'coming_soon'], true)) {
            $where[] = "m.status = ?";
            $bindings[] = $status;
        } else {
            $where[] = "m.status = 'now_showing'";
        }

        if (!empty($params['keyword'])) {
            $where[] = $this->keywordCondition($params['keyword'], $bindings);
        }

        $sort = $params['sort'] ?? '';
        if (!in_array($sort, self::SORTS, true)) {
            $sort = $status === 'coming_soon' ? 'release_asc' : 'release_desc';
        }
        $order = [
            'release_desc' => 'm.release_date DESC, m.id DESC',
            'release_asc'  => 'm.release_date ASC, m.id ASC',
            'rating_desc'  => 'm.average_rating DESC, m.release_date DESC',
            'title_asc'    => 'm.title ASC',
        ][$sort];

        $results = $this->fetchAll("SELECT m.* FROM movies m WHERE " . implode(" AND ", $where) . " ORDER BY $order", $bindings);
        return $this->formatMovieRows($results);
    }

    public function validateInput(array $d): array {
        $title = trim((string)($d['title'] ?? ''));
        $synopsis = trim((string)($d['synopsis'] ?? ''));
        if ($title === '' || mb_strlen($title) > 255) {
            throw new RuntimeException(__('admin_movie_title_required'));
        }
        if ($synopsis === '') {
            throw new RuntimeException(__('admin_movie_synopsis_required'));
        }

        $duration = filter_var($d['duration_minutes'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 600]]);
        if ($duration === false) {
            throw new RuntimeException(__('admin_movie_duration_invalid'));
        }

        $language = trim((string)($d['language'] ?? ''));
        $langNames = array_column($this->getLanguages(), 'name');
        if (!in_array($language, $langNames, true)) {
            throw new RuntimeException(__('admin_movie_language_invalid'));
        }

        $age = (string)($d['age_rating'] ?? 'P');
        if (!in_array($age, self::AGE_RATINGS, true)) {
            throw new RuntimeException(__('admin_movie_age_invalid'));
        }

        $release = self::validDate($d['release_date'] ?? '');
        if ($release === null) {
            throw new RuntimeException(__('admin_movie_release_invalid'));
        }
        $end = null;
        if (trim((string)($d['end_date'] ?? '')) !== '') {
            $end = self::validDate($d['end_date']);
            if ($end === null) {
                throw new RuntimeException(__('admin_movie_end_invalid'));
            }
            if ($end < $release) {
                throw new RuntimeException(__('admin_movie_end_before_release'));
            }
        }

        $trailer = trim((string)($d['trailer_url'] ?? ''));
        if ($trailer !== '' && !self::isHttpUrl($trailer)) {
            throw new RuntimeException(__('admin_movie_trailer_invalid'));
        }

        $poster = trim((string)($d['poster_url'] ?? ''));
        if ($poster === '') {
            throw new RuntimeException(__('admin_movie_poster_required'));
        }
        if (!self::isHttpUrl($poster) && !preg_match('#^assets/images/[A-Za-z0-9_./-]+$#', $poster)) {
            throw new RuntimeException(__('admin_movie_poster_invalid'));
        }
        if (strpos($poster, '..') !== false) {
            throw new RuntimeException(__('admin_movie_poster_invalid'));
        }

        return [
            'title' => $title,
            'synopsis' => $synopsis,
            'poster_url' => $poster,
            'trailer_url' => $trailer,
            'duration_minutes' => $duration,
            'language' => $language,
            'age_rating' => $age,
            'release_date' => $release,
            'end_date' => $end,
        ];
    }

    private static function validDate($v): ?string {
        $v = trim((string)$v);
        $dt = DateTime::createFromFormat('Y-m-d', $v);
        return ($dt && $dt->format('Y-m-d') === $v) ? $v : null;
    }

    public static function isHttpUrl(string $url): bool {
        return (bool)filter_var($url, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $url) === 1;
    }

    public function create(array $data, array $genreIds = [], ?array $actorIds = null, ?array $directorIds = null): int {
        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower(trim($data['title']))) . '-' . time();
        $this->query(
            "INSERT INTO movies (title, slug, synopsis, poster_url, trailer_url, director, cast, duration_minutes, language, age_rating, release_date, end_date, status)
             VALUES (?, ?, ?, ?, ?, '', '', ?, ?, ?, ?, ?, ?)",
            [
                $data['title'], $slug, $data['synopsis'], $data['poster_url'], $data['trailer_url'],
                $data['duration_minutes'], $data['language'], $data['age_rating'],
                $data['release_date'], $data['end_date'],
                self::computeStatus($data['release_date'], $data['end_date'])
            ]
        );
        $movieId = (int)$this->lastInsertId();

        $this->setGenres($movieId, $genreIds);
        $this->setPeople($movieId, $actorIds ?? [], $directorIds ?? []);

        return $movieId;
    }

    public function update(int $id, array $data, array $genreIds = [], ?array $actorIds = null, ?array $directorIds = null): bool {
        $old = $this->getRawById($id);
        if (!$old) {
            throw new RuntimeException(__('admin_movie_not_found'));
        }
        $this->query(
            "UPDATE movies SET title = ?, synopsis = ?, poster_url = ?, trailer_url = ?,
             duration_minutes = ?, language = ?, age_rating = ?, release_date = ?, end_date = ?, status = ? WHERE id = ?",
            [
                $data['title'], $data['synopsis'], $data['poster_url'], $data['trailer_url'],
                $data['duration_minutes'], $data['language'], $data['age_rating'],
                $data['release_date'], $data['end_date'],
                self::computeStatus($data['release_date'], $data['end_date']),
                $id
            ]
        );

        $this->setGenres($id, $genreIds);
        $this->setPeople($id, $actorIds ?? [], $directorIds ?? []);

        if ($old['poster_url'] !== $data['poster_url']) {
            $this->deletePosterIfUnused($old['poster_url']);
        }
        return true;
    }

    public function setGenres(int $movieId, array $genreIds): void {
        $this->query("DELETE FROM movie_genres WHERE movie_id = ?", [$movieId]);
        foreach (array_unique(array_map('intval', $genreIds)) as $gId) {
            if ($gId > 0) {
                $this->query("INSERT IGNORE INTO movie_genres (movie_id, genre_id) VALUES (?, ?)", [$movieId, $gId]);
            }
        }
    }

    public function setPeople(int $movieId, array $actorIds, array $directorIds): void {
        $this->query("DELETE FROM movie_people WHERE movie_id = ?", [$movieId]);
        foreach (['actor' => $actorIds, 'director' => $directorIds] as $role => $ids) {
            foreach (array_unique(array_map('intval', $ids)) as $pId) {
                if ($pId > 0) {
                    $this->query("INSERT IGNORE INTO movie_people (movie_id, person_id, role) VALUES (?, ?, ?)", [$movieId, $pId, $role]);
                    $col = $role === 'director' ? 'is_director' : 'is_actor';
                    $this->query("UPDATE people SET $col = 1 WHERE id = ?", [$pId]);
                }
            }
        }
        $this->syncPeopleText($movieId);
    }

    public function syncPeopleText(int $movieId): void {
        $names = ['director' => [], 'actor' => []];
        $rows = $this->fetchAll(
            "SELECT mp.role, p.name FROM movie_people mp JOIN people p ON p.id = mp.person_id
             WHERE mp.movie_id = ? ORDER BY p.name ASC", [$movieId]
        );
        foreach ($rows as $r) {
            $names[$r['role']][] = $r['name'];
        }

        $this->query("UPDATE movies SET director = ?, cast = ? WHERE id = ?", [
            mb_substr(implode(', ', $names['director']), 0, 150),
            mb_substr(implode(', ', $names['actor']), 0, 255),
            $movieId
        ]);
    }

    public function attachRelations(array $movies): array {
        $genres = $actors = $directors = [];
        foreach ($this->fetchAll("SELECT movie_id, genre_id FROM movie_genres") as $r) {
            $genres[$r['movie_id']][] = (int)$r['genre_id'];
        }
        foreach ($this->fetchAll("SELECT movie_id, person_id, role FROM movie_people") as $r) {
            if ($r['role'] === 'actor') $actors[$r['movie_id']][] = (int)$r['person_id'];
            else $directors[$r['movie_id']][] = (int)$r['person_id'];
        }
        foreach ($movies as &$m) {
            $m['genre_ids'] = $genres[$m['id']] ?? [];
            $m['actor_ids'] = $actors[$m['id']] ?? [];
            $m['director_ids'] = $directors[$m['id']] ?? [];
        }
        return $movies;
    }

    public function getRawById(int $id): ?array {
        return $this->fetchOne("SELECT * FROM movies WHERE id = ?", [$id]);
    }

    public function getLanguages(): array {
        return $this->fetchAll("SELECT * FROM languages ORDER BY name ASC");
    }

    public function getBaseLanguages(): array {
        $base = [];
        foreach ($this->getLanguages() as $lg) {
            $base[trim(preg_replace('/\s*\(.*$/u', '', $lg['name']))] = true;
        }
        return array_keys($base);
    }

    public function countShowtimes(int $id): int {
        $row = $this->fetchOne("SELECT COUNT(*) AS c FROM showtimes WHERE movie_id = ?", [$id]);
        return (int)($row['c'] ?? 0);
    }

    public function delete(int $id): bool {
        $movie = $this->getRawById($id);
        if (!$movie) {
            throw new RuntimeException(__('admin_movie_not_found'));
        }
        if ($this->countShowtimes($id) > 0) {
            throw new RuntimeException(__('admin_movie_has_showtimes'));
        }
        $this->query("DELETE FROM movies WHERE id = ?", [$id]);
        $this->deletePosterIfUnused($movie['poster_url']);
        return true;
    }

    private function deletePosterIfUnused(?string $poster): void {
        if ($poster === null || $poster === '') return;
        $used = $this->fetchOne("SELECT COUNT(*) AS c FROM movies WHERE poster_url = ?", [$poster]);
        if ((int)$used['c'] === 0) {
            Upload::deleteLocal($poster, 'posters');
        }
    }

    public function updateAverageRating(int $movieId): void {
        $res = $this->fetchOne("SELECT AVG(rating) as avg_rating FROM reviews WHERE movie_id = ? AND status = 'approved'", [$movieId]);
        $avg = $res ? round((float)$res['avg_rating'], 1) : 0.0;
        $this->query("UPDATE movies SET average_rating = ? WHERE id = ?", [$avg, $movieId]);
    }
}

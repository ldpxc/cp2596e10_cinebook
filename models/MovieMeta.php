<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/Movie.php';

class MovieMeta extends Model {

    public function getGenres(): array {
        return $this->fetchAll(
            "SELECT g.*, (SELECT COUNT(*) FROM movie_genres mg WHERE mg.genre_id = g.id) AS movie_count
             FROM genres g ORDER BY g.name ASC"
        );
    }

    public function createGenre(string $name): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        if ($this->fetchOne("SELECT id FROM genres WHERE name = ?", [$name])) return 'duplicate';
        $this->query("INSERT INTO genres (name) VALUES (?)", [$name]);
        return 'ok';
    }

    public function updateGenre(int $id, string $name): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        if ($this->fetchOne("SELECT id FROM genres WHERE name = ? AND id <> ?", [$name, $id])) return 'duplicate';
        $this->query("UPDATE genres SET name = ? WHERE id = ?", [$name, $id]);
        return 'ok';
    }

    public function deleteGenre(int $id): string {
        $used = $this->fetchOne("SELECT COUNT(*) AS c FROM movie_genres WHERE genre_id = ?", [$id]);
        if ((int)$used['c'] > 0) return 'in_use';
        $this->query("DELETE FROM genres WHERE id = ?", [$id]);
        return 'ok';
    }

    public function getLanguages(): array {
        return $this->fetchAll(
            "SELECT l.*, (SELECT COUNT(*) FROM movies m WHERE m.language = l.name) AS movie_count
             FROM languages l ORDER BY l.name ASC"
        );
    }

    public function createLanguage(string $name): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        if ($this->fetchOne("SELECT id FROM languages WHERE name = ?", [$name])) return 'duplicate';
        $this->query("INSERT INTO languages (name) VALUES (?)", [$name]);
        return 'ok';
    }

    public function updateLanguage(int $id, string $name): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        if ($this->fetchOne("SELECT id FROM languages WHERE name = ? AND id <> ?", [$name, $id])) return 'duplicate';
        $old = $this->fetchOne("SELECT name FROM languages WHERE id = ?", [$id]);
        if (!$old) return 'empty';
        $this->query("UPDATE languages SET name = ? WHERE id = ?", [$name, $id]);

        $this->query("UPDATE movies SET language = ? WHERE language = ?", [$name, $old['name']]);
        return 'ok';
    }

    public function deleteLanguage(int $id): string {
        $lang = $this->fetchOne("SELECT name FROM languages WHERE id = ?", [$id]);
        if (!$lang) return 'ok';
        $used = $this->fetchOne("SELECT COUNT(*) AS c FROM movies WHERE language = ?", [$lang['name']]);
        if ((int)$used['c'] > 0) return 'in_use';
        $this->query("DELETE FROM languages WHERE id = ?", [$id]);
        return 'ok';
    }

    private static function roleColumn(string $role): string {
        return $role === 'director' ? 'is_director' : 'is_actor';
    }

    public function getPeople(string $keyword = '', string $role = ''): array {
        $sql = "SELECT p.*,
                    (SELECT COUNT(*) FROM movie_people mp WHERE mp.person_id = p.id AND mp.role = 'actor') AS actor_count,
                    (SELECT COUNT(*) FROM movie_people mp WHERE mp.person_id = p.id AND mp.role = 'director') AS director_count
                FROM people p WHERE 1=1";
        $params = [];
        if ($role !== '') {
            $sql .= " AND p." . self::roleColumn($role) . " = 1";
        }
        if ($keyword !== '') {
            $sql .= " AND p.name LIKE ?";
            $params[] = '%' . $keyword . '%';
        }
        return $this->fetchAll($sql . " ORDER BY p.name ASC", $params);
    }

    public function createPerson(string $name, string $role): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        $col = self::roleColumn($role);
        $old = $this->fetchOne("SELECT id, $col AS has_role FROM people WHERE name = ?", [$name]);
        if ($old) {
            if ((int)$old['has_role'] === 1) return 'duplicate';
            $this->query("UPDATE people SET $col = 1 WHERE id = ?", [(int)$old['id']]);
            return 'ok';
        }
        $this->query("INSERT INTO people (name, $col) VALUES (?, 1)", [$name]);
        return 'ok';
    }

    public function updatePerson(int $id, string $name): string {
        $name = trim($name);
        if ($name === '') return 'empty';
        if ($this->fetchOne("SELECT id FROM people WHERE name = ? AND id <> ?", [$name, $id])) return 'duplicate';
        $this->query("UPDATE people SET name = ? WHERE id = ?", [$name, $id]);
        $this->resyncMoviesOfPerson($id);
        return 'ok';
    }

    public function deletePerson(int $id, string $role): string {
        $used = $this->fetchOne("SELECT COUNT(*) AS c FROM movie_people WHERE person_id = ? AND role = ?", [$id, $role]);
        if ((int)$used['c'] > 0) return 'in_use';
        $col = self::roleColumn($role);
        $this->query("UPDATE people SET $col = 0 WHERE id = ?", [$id]);
        $this->query("DELETE FROM people WHERE id = ? AND is_actor = 0 AND is_director = 0", [$id]);
        return 'ok';
    }

    private function movieIdsOfPerson(int $personId): array {
        $rows = $this->fetchAll("SELECT DISTINCT movie_id FROM movie_people WHERE person_id = ?", [$personId]);
        return array_map(fn($r) => (int)$r['movie_id'], $rows);
    }

    private function resyncMoviesOfPerson(int $personId): void {
        $movie = new Movie();
        foreach ($this->movieIdsOfPerson($personId) as $mid) {
            $movie->syncPeopleText($mid);
        }
    }
}

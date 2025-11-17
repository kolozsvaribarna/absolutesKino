<?php

namespace App\Models;

use PDOException;

class FilmsModel extends Model
{
    public ?int $id = null;
    public ?string $title = null;
    public ?int $length = null;
    public ?string $poster_url = null;
    public ?string $language = null;
    public ?bool $subtitles = null;
    public ?int $release_year = null;
    public ?int $studio_id = null;

    protected static $table = 'films';

    public function __construct(
            ?int  $id = null,
            ?string $title = null,
            ?int $length = null,
            ?string $poster_url = null,
            ?string $language = null,
            ?bool $subtitles = null,
            ?int $release_year = null,
            ?int $studio_id = null)
    {
        parent::__construct();
        if ($id != null) {
            $this->id = $id;
        }
        if ($title != null) {
            $this->title = $title;
        }
        if ($release_year != null) {
            $this->release_year = $release_year;
        }
        if ($language != null) {
            $this->language = $language;
        }
        if ($length != null) {
            $this->length = $length;
        }
        if ($subtitles != null) {
            $this->subtitles = $subtitles;
        }
        if ($poster_url != null) {
            $this->poster_url = $poster_url;
        }
        if ($studio_id != null) {
            $this->studio_id = $studio_id;
        }
    }

    public function saveFilmActors(int $filmId, array $actors) {
        $sql = "
            INSERT INTO film_actors (film_id, actor_id)
            VALUES (:film_id, :actor_id)";

        try {
            foreach ($actors as $actorId) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmId,
                    ':actor_id' => $actorId
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function saveFilmGenres(int $filmId, array $genres) {
        $sql = "
            INSERT INTO film_genres (film_id, genre_id)
            VALUES (:film_id, :genre_id)";

        try {
            foreach ($genres as $genre_id) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmId,
                    ':genre_id' => $genre_id
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function saveFilmDirectors(int $filmId, array $directors) {
        $sql = "
            INSERT INTO film_directors (film_id, director_id)
            VALUES (:film_id, :director_id)";

        try {
            foreach ($directors as $director_id) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmId,
                    ':director_id' => $director_id
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function editFilmDirectors($id, $directors)
    {
        try {
            $this->db->execSql("
                DELETE FROM film_directors WHERE film_id = :film_id",
                [':film_id' => $id]);

            $this->saveFilmDirectors($id, $directors);
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function editFilmGenres($id, $genres)
    {
        try {
            $this->db->execSql("
                DELETE FROM film_genres WHERE film_id = :film_id",
                [':film_id' => $id]);

            $this->saveFilmGenres($id, $genres);
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function editFilmActors($id, $actors)
    {
        try {
            $this->db->execSql("
                DELETE FROM film_actors WHERE film_id = :film_id",
                [':film_id' => $id]);

            $this->saveFilmActors($id, $actors);
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function getGenres() {
        $sql = "
            SELECT GROUP_CONCAT(CONCAT(g.name) SEPARATOR ', ') as genre
            FROM film_genres fg
            JOIN genres g ON fg.genre_id = g.id
            WHERE fg.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }
    public function getActors() {
        $sql = "
            SELECT GROUP_CONCAT(CONCAT(a.first_name, ' ', a.last_name) SEPARATOR ', ') as name
            FROM film_actors fa
            JOIN actors a ON fa.actor_id = a.id
            WHERE fa.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }
    public function getDirectors() {
        $sql = "
            SELECT GROUP_CONCAT(CONCAT(d.first_name, ' ', d.last_name) SEPARATOR ', ') as name
            FROM film_directors fd
            JOIN directors d ON fd.director_id = d.id
            WHERE fd.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }
    public function getStudio() {
        $sql = "
            SELECT s.name as studio
            FROM studios s
            JOIN films f ON f.studio_id = s.id
            WHERE f.id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }
    public function getDirectorIdList() {
        $sql = "
            SELECT d.id
            FROM film_directors fd
            JOIN directors d ON fd.director_id = d.id
            WHERE fd.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return array_column($qryResult, "id");
    }
    public function getActorIdList() {
        $sql = "
            SELECT a.id
            FROM film_actors fa
            JOIN actors a ON fa.actor_id = a.id
            WHERE fa.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return array_column($qryResult, "id");
    }
    public function getGenreIdList() {
        $sql = "
            SELECT g.id
            FROM film_genres fg
            JOIN genres g ON fg.genre_id = g.id
            WHERE fg.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return array_column($qryResult, "id");
    }

    public function filter(array $filters = [], array $orderBy = []): array
    {
        $sql = "SELECT DISTINCT f.* 
            FROM `" . static::$table . "` f";
        $params = [];

        // Join tables only when needed
        if (!empty($filters['actor_id'])) {
            $sql .= " 
            INNER JOIN film_actors fa ON f.id = fa.film_id
        ";
        }

        if (!empty($filters['director_id'])) {
            $sql .= " 
            INNER JOIN film_directors fd ON f.id = fd.film_id
        ";
        }

        if (!empty($filters['genre_id'])) {
            $sql .= " 
            INNER JOIN film_genres fg ON f.id = fg.film_id
        ";
        }

        $where = [];

        // Studio (single)
        if (!empty($filters['studio_id'])) {
            $where[] = "f.studio_id = :studio_id";
            $params['studio_id'] = (int)$filters['studio_id'];
        }

        // Language
        if (!empty($filters['language'])) {
            $where[] = "f.language = :language";
            $params['language'] = strtoupper($filters['language']);
        }

        // Subtitles checkbox (1 or 0)
        if (isset($filters['subtitles'])) {
            $where[] = "f.subtitles = :subtitles";
            $params['subtitles'] = (int)$filters['subtitles'];
        }

        // Actors (MULTI)
        if (!empty($filters['actor_id']) && is_array($filters['actor_id'])) {
            $placeholders = [];
            foreach ($filters['actor_id'] as $i => $actorId) {
                $p = "actor_$i";
                $placeholders[] = ":$p";
                $params[$p] = (int)$actorId;
            }
            $where[] = "fa.actor_id IN (" . implode(", ", $placeholders) . ")";
        }

        // Directors (MULTI)
        if (!empty($filters['director_id']) && is_array($filters['director_id'])) {
            $placeholders = [];
            foreach ($filters['director_id'] as $i => $dirId) {
                $p = "director_$i";
                $placeholders[] = ":$p";
                $params[$p] = (int)$dirId;
            }
            $where[] = "fd.director_id IN (" . implode(", ", $placeholders) . ")";
        }

        // Genres (MULTI)
        if (!empty($filters['genre_id']) && is_array($filters['genre_id'])) {
            $placeholders = [];
            foreach ($filters['genre_id'] as $i => $genreId) {
                $p = "genre_$i";
                $placeholders[] = ":$p";
                $params[$p] = (int)$genreId;
            }
            $where[] = "fg.genre_id IN (" . implode(", ", $placeholders) . ")";
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        // ORDER BY
        $sql .= self::orderBy($orderBy);

        // Execute
        $rows = $this->db->execSql($sql, $params);

        if (empty($rows)) {
            return [];
        }

        // Map rows → model objects
        $out = [];
        foreach ($rows as $row) {
            $out[] = $this->mapToModel($row);
        }

        return $out;
    }
}
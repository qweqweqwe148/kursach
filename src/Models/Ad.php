<?php
namespace Src\Models;

use Config\Database;
use PDO;

class Ad
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function latest(array $filters = []): array
    {
        $sql = 'SELECT ads.*, breeds.name AS breed_name, districts.name AS district_name, users.username, users.phone, users.email
                FROM ads
                JOIN breeds ON breeds.id = ads.breed_id
                JOIN districts ON districts.id = ads.district_id
                JOIN users ON users.id = ads.user_id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['q'])) {
            $sql .= ' AND (ads.title LIKE ? OR ads.description LIKE ? OR ads.pet_name LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        if (!empty($filters['breed_id'])) {
            $sql .= ' AND ads.breed_id = ?';
            $params[] = (int)$filters['breed_id'];
        }
        if (!empty($filters['district_id'])) {
            $sql .= ' AND ads.district_id = ?';
            $params[] = (int)$filters['district_id'];
        }
        if (!empty($filters['status'])) {
            $sql .= ' AND ads.status = ?';
            $params[] = $filters['status'];
        }

        $sql .= ' ORDER BY ads.created_at DESC, ads.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT ads.*, breeds.name AS breed_name, districts.name AS district_name, users.username, users.phone, users.email
            FROM ads
            JOIN breeds ON breeds.id = ads.breed_id
            JOIN districts ON districts.id = ads.district_id
            JOIN users ON users.id = ads.user_id
            WHERE ads.id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findRaw(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM ads WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO ads (user_id, title, pet_name, description, breed_id, district_id, status, photo_path, address, latitude, longitude, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([
            $data['user_id'],
            $data['title'],
            $data['pet_name'] ?? null,
            $data['description'],
            $data['breed_id'],
            $data['district_id'],
            $data['status'] ?? 'lost',
            $data['photo_path'] ?? null,
            $data['address'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE ads SET title = ?, pet_name = ?, description = ?, breed_id = ?, district_id = ?, status = ?, photo_path = ?, address = ?, latitude = ?, longitude = ? WHERE id = ?');
        return $stmt->execute([
            $data['title'],
            $data['pet_name'] ?? null,
            $data['description'],
            $data['breed_id'],
            $data['district_id'],
            $data['status'],
            $data['photo_path'] ?? null,
            $data['address'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $id,
        ]);
    }

    public function close(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE ads SET status = 'closed' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT ads.*, breeds.name AS breed_name, districts.name AS district_name
            FROM ads
            JOIN breeds ON breeds.id = ads.breed_id
            JOIN districts ON districts.id = ads.district_id
            WHERE ads.user_id = ?
            ORDER BY ads.created_at DESC, ads.id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM ads')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM ads WHERE status = ?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }

    public function recent(int $limit = 15): array
    {
        $stmt = $this->db->prepare('SELECT ads.id, ads.title, ads.status, users.email, ads.created_at
            FROM ads JOIN users ON users.id = ads.user_id
            ORDER BY ads.id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function allForAdmin(): array
    {
        return $this->db->query('SELECT ads.id, ads.title, ads.status, ads.created_at, users.email, breeds.name AS breed_name, districts.name AS district_name
            FROM ads
            JOIN users ON users.id = ads.user_id
            LEFT JOIN breeds ON breeds.id = ads.breed_id
            LEFT JOIN districts ON districts.id = ads.district_id
            ORDER BY ads.id DESC')->fetchAll();
    }
}

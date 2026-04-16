<?php
namespace Src\Models;

use Config\Database;
use PDO;

class Response
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function recentDuplicate(int $userId, int $adId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM ad_responses WHERE user_id = ? AND ad_id = ? AND created_at >= (NOW() - INTERVAL 5 MINUTE) LIMIT 1');
        $stmt->execute([$userId, $adId]);
        return (bool)$stmt->fetch();
    }

    public function create(int $userId, int $adId, string $status = 'new'): bool
    {
        $stmt = $this->db->prepare('INSERT INTO ad_responses (user_id, ad_id, status, created_at) VALUES (?, ?, ?, NOW())');
        return $stmt->execute([$userId, $adId, $status]);
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT ad_responses.id AS response_id, ad_responses.status AS response_status, ad_responses.created_at, ads.id AS ad_id, ads.title, ads.status AS ad_status
            FROM ad_responses JOIN ads ON ads.id = ad_responses.ad_id
            WHERE ad_responses.user_id = ?
            ORDER BY ad_responses.id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $responseId, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT ad_responses.id AS response_id, ad_responses.status AS response_status, ad_responses.created_at AS response_created_at,
            ads.id AS ad_id, ads.title, ads.description, ads.status AS ad_status, ads.photo_path, ads.pet_name, ads.address,
            breeds.name AS breed_name, districts.name AS district_name,
            owners.username AS owner_name, owners.phone AS owner_phone, owners.email AS owner_email
            FROM ad_responses
            JOIN ads ON ad_responses.ad_id = ads.id
            JOIN users AS owners ON owners.id = ads.user_id
            LEFT JOIN breeds ON breeds.id = ads.breed_id
            LEFT JOIN districts ON districts.id = ads.district_id
            WHERE ad_responses.id = ? AND ad_responses.user_id = ? LIMIT 1');
        $stmt->execute([$responseId, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function allForAdmin(): array
    {
        return $this->db->query('SELECT ad_responses.id AS response_id, ad_responses.created_at, ad_responses.status, users.email, users.username, ads.title, ads.status AS ad_status
            FROM ad_responses
            JOIN users ON users.id = ad_responses.user_id
            JOIN ads ON ads.id = ad_responses.ad_id
            ORDER BY ad_responses.id DESC')->fetchAll();
    }
}

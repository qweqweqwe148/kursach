<?php
namespace Src\Models;

use Config\Database;
use PDO;

class District
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM districts ORDER BY name ASC')->fetchAll();
    }

    public function create(string $name): bool
    {
        $stmt = $this->db->prepare('INSERT INTO districts (name) VALUES (?)');
        return $stmt->execute([$name]);
    }

    public function existsByName(string $name): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM districts WHERE name = ? LIMIT 1');
        $stmt->execute([$name]);
        return (bool)$stmt->fetch();
    }
}

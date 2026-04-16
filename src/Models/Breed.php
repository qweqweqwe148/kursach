<?php
namespace Src\Models;

use Config\Database;
use PDO;

class Breed
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM breeds ORDER BY name ASC')->fetchAll();
    }

    public function create(string $name): bool
    {
        $stmt = $this->db->prepare('INSERT INTO breeds (name) VALUES (?)');
        return $stmt->execute([$name]);
    }

    public function existsByName(string $name): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM breeds WHERE name = ? LIMIT 1');
        $stmt->execute([$name]);
        return (bool)$stmt->fetch();
    }
}

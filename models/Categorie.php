<?php
require_once __DIR__ . '/../config/Database.php';

// ==========================================================
// Modèle Categorie
// ==========================================================

class Categorie
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM Categorie ORDER BY id")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM Categorie WHERE id = ?");
        $stmt->execute([$id]);
        $categorie = $stmt->fetch();

        return $categorie ?: null;
    }
}

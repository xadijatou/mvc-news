<?php
require_once __DIR__ . '/../config/Database.php';

// ==========================================================
// Modèle Article : toute la logique d'accès aux données
// ==========================================================

class Article
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Récupère tous les articles, éventuellement filtrés par catégorie
     */
    public function getAll(?int $categorieId = null): array
    {
        if ($categorieId) {
            $stmt = $this->db->prepare(
                "SELECT a.*, c.libelle AS categorieLibelle
                 FROM Article a
                 JOIN Categorie c ON a.categorie = c.id
                 WHERE a.categorie = ?
                 ORDER BY a.dateCreation DESC"
            );
            $stmt->execute([$categorieId]);
        } else {
            $stmt = $this->db->query(
                "SELECT a.*, c.libelle AS categorieLibelle
                 FROM Article a
                 JOIN Categorie c ON a.categorie = c.id
                 ORDER BY a.dateCreation DESC"
            );
        }

        return $stmt->fetchAll();
    }

    /**
     * Récupère un seul article par son id
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT a.*, c.libelle AS categorieLibelle
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             WHERE a.id = ?"
        );
        $stmt->execute([$id]);
        $article = $stmt->fetch();

        return $article ?: null;
    }

    /**
     * Crée un nouvel article
     */
    public function create(string $titre, string $contenu, int $categorieId): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$titre, $contenu, $categorieId]);
    }

    /**
     * Met à jour un article existant
     */
    public function update(int $id, string $titre, string $contenu, int $categorieId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE Article
             SET titre = ?, contenu = ?, categorie = ?, dateModification = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$titre, $contenu, $categorieId, $id]);
    }

    /**
     * Supprime un article
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM Article WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

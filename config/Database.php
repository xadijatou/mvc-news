<?php
// ==========================================================
// Connexion à la base de données (pattern Singleton)
// ==========================================================

class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
        // Constructeur privé : empêche l'instanciation directe
    }

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host   = 'localhost';
            $dbname = 'mglsi_news';
            $user   = 'root';
            $pass   = '';

            try {
                self::$instance = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}

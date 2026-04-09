<?php
/**
 * Singleton PDO – Connexion sécurisée à MySQL
 * Toutes les requêtes passent par ce wrapper.
 */

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Ne jamais exposer les détails en production
            if (APP_ENV === 'development') {
                die('<h2>Erreur de connexion DB : ' . htmlspecialchars($e->getMessage()) . '</h2>');
            }
            die('<h2>Service temporairement indisponible. Veuillez réessayer plus tard.</h2>');
        }
    }

    /** Retourne l'instance unique (Singleton) */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Accès direct au PDO pour les modèles */
    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    // ── Méthodes raccourcies ──────────────────────────────────

    /**
     * Exécute une requête préparée et retourne toutes les lignes.
     *
     * @param  string $sql
     * @param  array  $params
     * @return array
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Exécute une requête préparée et retourne une seule ligne.
     *
     * @param  string $sql
     * @param  array  $params
     * @return array|false
     */
    public function fetchOne(string $sql, array $params = []): array|false
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Exécute une requête d'écriture (INSERT / UPDATE / DELETE).
     *
     * @param  string $sql
     * @param  array  $params
     * @return bool
     */
    public function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Retourne le dernier ID inséré.
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * Compte le nombre de lignes d'une requête.
     */
    public function count(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    // Empêcher le clonage et la désérialisation du singleton
    private function __clone() {}
    public function __wakeup() { throw new \Exception("Singleton non sérialisable."); }
}

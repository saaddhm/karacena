<?php
/**
 * Classe de base pour tous les modèles.
 * Fournit les opérations CRUD génériques via PDO.
 */

abstract class Model
{
    protected Database $db;
    protected string $table;       // Nom de la table (à définir dans chaque modèle)
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── Lecture ───────────────────────────────────────────────

    /** Retourne tous les enregistrements */
    public function findAll(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$direction}"
        );
    }

    /** Retourne un enregistrement par son ID */
    public function findById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    /** Retourne un enregistrement par un champ donné */
    public function findBy(string $field, mixed $value): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM `{$this->table}` WHERE `{$field}` = ? LIMIT 1",
            [$value]
        );
    }

    /** Retourne plusieurs enregistrements filtrés */
    public function findAllBy(string $field, mixed $value, string $orderBy = 'id'): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `{$this->table}` WHERE `{$field}` = ? ORDER BY `{$orderBy}` DESC",
            [$value]
        );
    }

    // ── Écriture ──────────────────────────────────────────────

    /**
     * Insère un nouvel enregistrement.
     *
     * @param  array $data  Tableau associatif [colonne => valeur]
     * @return int          ID de l'enregistrement créé
     */
    public function create(array $data): int
    {
        $columns = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $this->db->execute(
            "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})",
            array_values($data)
        );

        return (int) $this->db->lastInsertId();
    }

    /**
     * Met à jour un enregistrement.
     *
     * @param  int   $id
     * @param  array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $set = implode(', ', array_map(fn($col) => "`{$col}` = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;

        return $this->db->execute(
            "UPDATE `{$this->table}` SET {$set} WHERE `{$this->primaryKey}` = ?",
            $values
        );
    }

    /**
     * Supprime un enregistrement par ID.
     */
    public function delete(int $id): bool
    {
        return $this->db->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?",
            [$id]
        );
    }

    /** Compte le nombre total d'enregistrements */
    public function count(): int
    {
        return $this->db->count("SELECT COUNT(*) FROM `{$this->table}`");
    }

    /** Compte les enregistrements filtrés par un champ */
    public function countBy(string $field, mixed $value): int
    {
        return $this->db->count(
            "SELECT COUNT(*) FROM `{$this->table}` WHERE `{$field}` = ?",
            [$value]
        );
    }
}

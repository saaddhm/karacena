<?php
/**
 * Modèle Admin
 */

class Admin extends Model
{
    protected string $table = 'admins';

    /**
     * Authentifie un administrateur.
     * Retourne les données admin si succès, false sinon.
     */
    public function authenticate(string $username, string $password): array|false
    {
        $admin = $this->db->fetchOne(
            "SELECT * FROM admins WHERE (username = ? OR email = ?) AND actif = 1",
            [$username, $username]
        );

        if (!$admin) return false;

        if (!Security::verifyPassword($password, $admin['password'])) return false;

        // Ne jamais retourner le hash du mot de passe
        unset($admin['password']);
        return $admin;
    }

    /**
     * Retourne un admin sans son mot de passe.
     */
    public function findById(int $id): array|false
    {
        $admin = $this->db->fetchOne(
            "SELECT id, username, email, nom, prenom, role, actif, created_at
             FROM admins WHERE id = ?",
            [$id]
        );
        return $admin ?: false;
    }
}

<?php
/**
 * Modèle Spectacle
 * Gère toutes les opérations liées aux spectacles en base de données.
 */

class Spectacle extends Model
{
    protected string $table = 'spectacles';

    // ── Requêtes publiques ────────────────────────────────────

    /**
     * Retourne tous les spectacles actifs, avec leur catégorie.
     */
    public function findActifs(): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.nom AS categorie_nom, c.couleur AS categorie_couleur
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             WHERE s.statut != 'inactif'
             ORDER BY s.date ASC, s.heure ASC"
        );
    }

    /**
     * Retourne les spectacles en vedette (pour la page d'accueil).
     */
    public function findEnVedette(int $limit = 3): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.nom AS categorie_nom, c.couleur AS categorie_couleur
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             WHERE s.statut = 'actif' AND s.en_vedette = 1
             ORDER BY s.date ASC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Retourne les prochains spectacles (à partir d'aujourd'hui).
     */
    public function findProchains(int $limit = 6): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.nom AS categorie_nom, c.couleur AS categorie_couleur
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             WHERE s.statut != 'inactif' AND s.date >= CURDATE()
             ORDER BY s.date ASC, s.heure ASC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Retourne un spectacle avec sa catégorie, par son ID.
     */
    public function findWithCategory(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT s.*, c.nom AS categorie_nom, c.couleur AS categorie_couleur,
                    c.slug AS categorie_slug
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             WHERE s.id = ?",
            [$id]
        );
    }

    /**
     * Recherche et filtrage des spectacles.
     *
     * @param  array $filters  ['q' => '', 'categorie_id' => 0, 'date' => '']
     */
    public function search(array $filters = []): array
    {
        $where  = ['s.statut != ?'];
        $params = ['inactif'];

        if (!empty($filters['q'])) {
            $where[]  = '(s.titre LIKE ? OR s.description LIKE ? OR s.lieu LIKE ?)';
            $term     = '%' . $filters['q'] . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        if (!empty($filters['categorie_id'])) {
            $where[]  = 's.categorie_id = ?';
            $params[] = (int) $filters['categorie_id'];
        }

        if (!empty($filters['date'])) {
            $where[]  = 's.date = ?';
            $params[] = $filters['date'];
        }

        if (!empty($filters['statut'])) {
            $where[]  = 's.statut = ?';
            $params[] = $filters['statut'];
        }

        $whereStr = implode(' AND ', $where);

        return $this->db->fetchAll(
            "SELECT s.*, c.nom AS categorie_nom, c.couleur AS categorie_couleur
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             WHERE {$whereStr}
             ORDER BY s.date ASC, s.heure ASC",
            $params
        );
    }

    // ── Gestion des places ────────────────────────────────────

    /**
     * Décrémente le nombre de places disponibles.
     * Vérifie d'abord qu'il reste assez de places.
     *
     * @param  int $spectacleId
     * @param  int $nbBillets
     * @return bool  true si la mise à jour a réussi
     */
    public function decrementPlaces(int $spectacleId, int $nbBillets): bool
    {
        // Requête atomique avec vérification
        $rows = $this->db->execute(
            "UPDATE spectacles
             SET places_disponibles = places_disponibles - ?
             WHERE id = ? AND places_disponibles >= ?",
            [$nbBillets, $spectacleId, $nbBillets]
        );

        if (!$rows) {
            return false;
        }

        // Met à jour le statut si plus de places
        $this->updateStatutIfComplet($spectacleId);
        return true;
    }

    /**
     * Réincrément les places (annulation de réservation).
     */
    public function incrementPlaces(int $spectacleId, int $nbBillets): bool
    {
        $success = $this->db->execute(
            "UPDATE spectacles
             SET places_disponibles = LEAST(places_disponibles + ?, nombre_places)
             WHERE id = ?",
            [$nbBillets, $spectacleId]
        );

        if ($success) {
            // Remet 'actif' si le spectacle était 'complet'
            $this->db->execute(
                "UPDATE spectacles
                 SET statut = 'actif'
                 WHERE id = ? AND statut = 'complet' AND places_disponibles > 0",
                [$spectacleId]
            );
        }

        return $success;
    }

    /**
     * Met le spectacle en 'complet' si plus de places disponibles.
     */
    private function updateStatutIfComplet(int $spectacleId): void
    {
        $this->db->execute(
            "UPDATE spectacles
             SET statut = 'complet'
             WHERE id = ? AND places_disponibles = 0 AND statut = 'actif'",
            [$spectacleId]
        );
    }

    // ── Admin ─────────────────────────────────────────────────

    /**
     * Retourne tous les spectacles pour le back-office, avec stats.
     */
    public function findAllAdmin(): array
    {
        return $this->db->fetchAll(
            "SELECT s.*,
                    c.nom AS categorie_nom,
                    (s.nombre_places - s.places_disponibles) AS places_vendues,
                    COUNT(r.id) AS nb_reservations
             FROM spectacles s
             LEFT JOIN categories c ON s.categorie_id = c.id
             LEFT JOIN reservations r ON r.spectacle_id = s.id AND r.statut != 'annulee'
             GROUP BY s.id
             ORDER BY s.date ASC"
        );
    }

    /**
     * Calcule les statistiques générales.
     */
    public function getStatistiques(): array
    {
        return $this->db->fetchOne(
            "SELECT
               COUNT(*) AS total,
               SUM(CASE WHEN statut = 'actif' THEN 1 ELSE 0 END) AS actifs,
               SUM(CASE WHEN statut = 'complet' THEN 1 ELSE 0 END) AS complets,
               SUM(CASE WHEN statut = 'inactif' THEN 1 ELSE 0 END) AS inactifs,
               SUM(nombre_places) AS total_places,
               SUM(places_disponibles) AS places_restantes,
               SUM(nombre_places - places_disponibles) AS places_vendues
             FROM spectacles"
        );
    }
}

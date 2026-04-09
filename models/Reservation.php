<?php
/**
 * Modèle Reservation
 * Gère toutes les opérations liées aux réservations.
 */

class Reservation extends Model
{
    protected string $table = 'reservations';

    // ── Lecture ───────────────────────────────────────────────

    /**
     * Retourne une réservation avec les infos du spectacle.
     */
    public function findWithSpectacle(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT r.*,
                    s.titre AS spectacle_titre,
                    s.date  AS spectacle_date,
                    s.heure AS spectacle_heure,
                    s.lieu  AS spectacle_lieu,
                    s.image AS spectacle_image,
                    s.prix_adulte,
                    s.prix_enfant
             FROM reservations r
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             WHERE r.id = ?",
            [$id]
        );
    }

    /**
     * Retourne une réservation par son code unique, avec infos spectacle + ticket.
     */
    public function findByCode(string $code): array|false
    {
        return $this->db->fetchOne(
            "SELECT r.*,
                    s.titre      AS spectacle_titre,
                    s.date       AS spectacle_date,
                    s.heure      AS spectacle_heure,
                    s.lieu       AS spectacle_lieu,
                    s.adresse    AS spectacle_adresse,
                    s.image      AS spectacle_image,
                    s.duree      AS spectacle_duree,
                    s.prix_adulte,
                    s.prix_enfant,
                    t.code_ticket,
                    t.qr_data,
                    t.statut,
                    t.date_validation,
                    t.date_generation
             FROM reservations r
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             LEFT JOIN tickets t ON t.reservation_id = r.id
             WHERE r.code_reservation = ? OR t.code_ticket = ?",
            [$code, $code]
        );
    }

    /**
     * Retourne toutes les réservations pour l'admin, avec filtres.
     */
    public function findAllAdmin(array $filters = []): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['spectacle_id'])) {
            $where[]  = 'r.spectacle_id = ?';
            $params[] = (int) $filters['spectacle_id'];
        }

        if (!empty($filters['statut'])) {
            $where[]  = 'r.statut = ?';
            $params[] = $filters['statut'];
        }

        if (!empty($filters['mode'])) {
            $where[]  = 'r.mode_reservation = ?';
            $params[] = $filters['mode'];
        }

        if (!empty($filters['date_debut'])) {
            $where[]  = 'DATE(r.date_reservation) >= ?';
            $params[] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $where[]  = 'DATE(r.date_reservation) <= ?';
            $params[] = $filters['date_fin'];
        }

        if (!empty($filters['q'])) {
            $where[]  = '(r.nom_complet LIKE ? OR r.email LIKE ? OR r.code_reservation LIKE ?)';
            $term     = '%' . $filters['q'] . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $whereStr = implode(' AND ', $where);

        return $this->db->fetchAll(
            "SELECT r.*,
                    s.titre AS spectacle_titre,
                    s.date  AS spectacle_date,
                    t.code_ticket
             FROM reservations r
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             LEFT JOIN tickets t ON t.reservation_id = r.id
             WHERE {$whereStr}
             ORDER BY r.date_reservation DESC",
            $params
        );
    }

    /**
     * Retourne les réservations d'un spectacle donné.
     */
    public function findBySpectacle(int $spectacleId): array
    {
        return $this->db->fetchAll(
            "SELECT r.*, t.code_ticket
             FROM reservations r
             LEFT JOIN tickets t ON t.reservation_id = r.id
             WHERE r.spectacle_id = ? AND r.statut != 'annulee'
             ORDER BY r.date_reservation DESC",
            [$spectacleId]
        );
    }

    // ── Statistiques ──────────────────────────────────────────

    /**
     * Statistiques globales pour le dashboard.
     */
    public function getStatsDashboard(): array
    {
        return $this->db->fetchOne(
            "SELECT
               COUNT(*) AS total,
               SUM(CASE WHEN statut != 'annulee' THEN nb_total_billets ELSE 0 END) AS billets_vendus,
               SUM(CASE WHEN statut != 'annulee' THEN montant_total ELSE 0 END)    AS recettes,
               SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END)             AS en_attente,
               SUM(CASE WHEN statut = 'confirmee'  THEN 1 ELSE 0 END)             AS confirmees,
               SUM(CASE WHEN statut = 'annulee'    THEN 1 ELSE 0 END)             AS annulees,
               SUM(CASE WHEN mode_reservation = 'en_ligne'   THEN 1 ELSE 0 END)   AS en_ligne,
               SUM(CASE WHEN mode_reservation = 'sur_place'  THEN 1 ELSE 0 END)   AS sur_place
             FROM reservations"
        );
    }

    /**
     * Statistiques par spectacle.
     */
    public function getStatsBySpectacle(): array
    {
        return $this->db->fetchAll(
            "SELECT
               s.id, s.titre, s.date, s.nombre_places, s.places_disponibles, s.statut,
               COUNT(r.id)                                                       AS nb_reservations,
               COALESCE(SUM(CASE WHEN r.statut != 'annulee' THEN r.nb_total_billets END), 0) AS billets,
               COALESCE(SUM(CASE WHEN r.statut != 'annulee' THEN r.montant_total END), 0)    AS recettes
             FROM spectacles s
             LEFT JOIN reservations r ON r.spectacle_id = s.id
             GROUP BY s.id
             ORDER BY s.date ASC"
        );
    }

    /**
     * Réservations récentes (pour le dashboard).
     */
    public function findRecentes(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT r.*, s.titre AS spectacle_titre
             FROM reservations r
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             ORDER BY r.date_reservation DESC
             LIMIT ?",
            [$limit]
        );
    }

    // ── Écriture ──────────────────────────────────────────────

    /**
     * Crée une réservation complète avec décrémentation des places.
     * Utilise une transaction pour garantir l'atomicité.
     *
     * @param  array $data
     * @return int        ID de la réservation créée
     * @throws Exception  En cas d'échec
     */
    public function creerAvecTransaction(array $data): int
    {
        $pdo = $this->db->getPDO();
        $pdo->beginTransaction();

        try {
            // 1. Vérifier les places disponibles (avec verrou)
            $stmt = $pdo->prepare(
                "SELECT places_disponibles FROM spectacles WHERE id = ? FOR UPDATE"
            );
            $stmt->execute([$data['spectacle_id']]);
            $spectacle = $stmt->fetch();

            if (!$spectacle || $spectacle['places_disponibles'] < $data['nb_total_billets']) {
                $pdo->rollBack();
                throw new Exception("Plus assez de places disponibles pour ce spectacle.");
            }

            // 2. Insérer la réservation
            $stmt = $pdo->prepare(
                "INSERT INTO reservations
                 (code_reservation, spectacle_id, nom_complet, email, telephone,
                  nb_adultes, nb_enfants, nb_total_billets, montant_total,
                  mode_reservation, statut, statut_paiement, notes, ip_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $data['code_reservation'],
                $data['spectacle_id'],
                $data['nom_complet'],
                $data['email'],
                $data['telephone'] ?? null,
                $data['nb_adultes'],
                $data['nb_enfants'],
                $data['nb_total_billets'],
                $data['montant_total'],
                $data['mode_reservation'],
                $data['statut'] ?? 'en_attente',
                $data['statut_paiement'] ?? 'non_paye',
                $data['notes'] ?? null,
                $data['ip_address'] ?? null,
            ]);
            $reservationId = (int) $pdo->lastInsertId();

            // 3. Décrémenter les places
            $stmt = $pdo->prepare(
                "UPDATE spectacles
                 SET places_disponibles = places_disponibles - ?
                 WHERE id = ? AND places_disponibles >= ?"
            );
            $stmt->execute([
                $data['nb_total_billets'],
                $data['spectacle_id'],
                $data['nb_total_billets'],
            ]);

            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                throw new Exception("Impossible de réserver : places insuffisantes.");
            }

            // 4. Mettre à jour le statut 'complet' si nécessaire
            $pdo->prepare(
                "UPDATE spectacles SET statut = 'complet'
                 WHERE id = ? AND places_disponibles = 0 AND statut = 'actif'"
            )->execute([$data['spectacle_id']]);

            $pdo->commit();
            return $reservationId;

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime toutes les réservations d’un spectacle (les tickets suivent en CASCADE SQL).
     */
    public function deleteBySpectacleId(int $spectacleId): bool
    {
        return $this->db->execute(
            'DELETE FROM `reservations` WHERE `spectacle_id` = ?',
            [$spectacleId]
        );
    }
}

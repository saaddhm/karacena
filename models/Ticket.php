<?php
/**
 * Modèle Ticket
 */

class Ticket extends Model
{
    protected string $table = 'tickets';

    /**
     * Crée le ticket associé à une réservation.
     */
    public function creerPourReservation(int $reservationId, string $codeReservation, string $spectacleTitre): array
    {
        $codeTicket = CodeGenerator::generateTicketCode();
        $qrData     = CodeGenerator::buildQRData($codeReservation, $codeTicket, $spectacleTitre);

        $id = $this->create([
            'reservation_id'  => $reservationId,
            'code_ticket'     => $codeTicket,
            'qr_data'         => $qrData,
            'statut'          => 0,
        ]);

        return [
            'id'          => $id,
            'code_ticket' => $codeTicket,
            'qr_data'     => $qrData,
        ];
    }

    /**
     * Retourne le ticket d'une réservation (complet).
     */
    public function findByReservationId(int $reservationId): array|false
    {
        return $this->db->fetchOne(
            "SELECT t.*, r.*, s.titre AS spectacle_titre, s.date AS spectacle_date,
                    s.heure AS spectacle_heure, s.lieu AS spectacle_lieu,
                    s.image AS spectacle_image, s.adresse AS spectacle_adresse,
                    s.duree AS spectacle_duree
             FROM tickets t
             INNER JOIN reservations r ON r.id = t.reservation_id
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             WHERE t.reservation_id = ?",
            [$reservationId]
        );
    }

    /**
     * Ticket + réservation + spectacle pour affichage après scan.
     */
    public function findWithDetailsByCodeTicket(string $codeTicket): array|false
    {
        return $this->db->fetchOne(
            "SELECT t.id AS ticket_id, t.code_ticket, t.statut, t.date_validation, t.qr_data,
                    r.id AS reservation_id, r.code_reservation, r.nom_complet, r.email,
                    s.titre AS spectacle_titre, s.date AS spectacle_date, s.heure AS spectacle_heure,
                    s.lieu AS spectacle_lieu
             FROM tickets t
             INNER JOIN reservations r ON r.id = t.reservation_id
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             WHERE t.code_ticket = ?",
            [strtoupper($codeTicket)]
        );
    }

    /**
     * Même chose via code réservation (un seul ticket par réservation).
     */
    public function findWithDetailsByReservationCode(string $codeReservation): array|false
    {
        return $this->db->fetchOne(
            "SELECT t.id AS ticket_id, t.code_ticket, t.statut, t.date_validation, t.qr_data,
                    r.id AS reservation_id, r.code_reservation, r.nom_complet, r.email,
                    s.titre AS spectacle_titre, s.date AS spectacle_date, s.heure AS spectacle_heure,
                    s.lieu AS spectacle_lieu
             FROM tickets t
             INNER JOIN reservations r ON r.id = t.reservation_id
             INNER JOIN spectacles s ON s.id = r.spectacle_id
             WHERE r.code_reservation = ?",
            [strtoupper($codeReservation)]
        );
    }

    /**
     * Résout le texte scanné (QR ou saisie) vers une ligne ticket détaillée.
     */
    public function findForValidationFromScanRaw(string $raw): array|false
    {
        $tkt = CodeGenerator::extractTicketCodeFromScan($raw);
        if ($tkt !== null) {
            $row = $this->findWithDetailsByCodeTicket($tkt);
            if ($row) {
                return $row;
            }
        }
        $res = CodeGenerator::extractReservationCodeFromScan($raw);
        if ($res !== null) {
            return $this->findWithDetailsByReservationCode($res);
        }
        return false;
    }

    /**
     * Marque le ticket comme validé une seule fois (entrée).
     *
     * @return 'ok' | 'deja' | 'introuvable'
     */
    public function marquerValide(int $ticketId): string
    {
        $pdo = $this->db->getPDO();
        $stmt = $pdo->prepare(
            'UPDATE tickets SET statut = 1, date_validation = NOW()
             WHERE id = ? AND statut = 0'
        );
        $stmt->execute([$ticketId]);
        if ($stmt->rowCount() > 0) {
            return 'ok';
        }
        $ex = $this->db->fetchOne('SELECT id, statut FROM tickets WHERE id = ?', [$ticketId]);
        if (!$ex) {
            return 'introuvable';
        }
        return 'deja';
    }
}

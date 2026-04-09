<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Ticket.php';

/**
 * Validation des billets à l'entrée (scan QR).
 */
class ScanController extends Controller
{
    private Ticket $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new Ticket();
    }

    public function index(): void
    {
        $this->requireAdmin();

        $this->renderAdmin('scan', [
            'pageTitle'  => 'Scanner un billet',
            'csrfName'   => CSRF_TOKEN_NAME,
            'csrfToken'  => Security::generateCsrfToken(),
        ]);
    }

    /**
     * POST : payload = texte brut du QR (ou code TKT- / KRC- saisi à la main).
     */
    public function valider(): void
    {
        $this->requireAdmin();

        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'error' => 'Session expirée. Rafraîchissez la page.'], 403);
        }

        $raw = trim((string) ($_POST['payload'] ?? ''));
        if ($raw === '') {
            $this->json(['ok' => false, 'error' => 'Aucun contenu à analyser.'], 422);
        }

        $row = $this->ticketModel->findForValidationFromScanRaw($raw);
        if (!$row) {
            $this->json([
                'ok'    => false,
                'error' => 'Ticket non reconnu. Vérifiez le QR ou saisissez le code TKT-… ou KRC-….',
            ], 404);
        }

        $result = $this->ticketModel->marquerValide((int) $row['ticket_id']);

        if ($result === 'introuvable') {
            $this->json(['ok' => false, 'error' => 'Ticket introuvable.'], 404);
        }

        if ($result === 'deja') {
            $this->json([
                'ok'    => false,
                'code'  => 'deja_utilise',
                'error' => 'Ce billet a déjà été validé (entrée). Réutilisation impossible.',
                'ticket'=> $this->ticketPayloadPublic($row),
            ], 409);
        }

        $row['statut']          = 1;
        $row['date_validation'] = date('Y-m-d H:i:s');

        $this->json([
            'ok'      => true,
            'message' => 'Entrée enregistrée. Bon spectacle !',
            'ticket'  => $this->ticketPayloadPublic($row),
        ]);
    }

    /** Données renvoyées au client (sans email complet si besoin — ici utile pour le contrôle). */
    private function ticketPayloadPublic(array $row): array
    {
        return [
            'code_ticket'      => $row['code_ticket'],
            'code_reservation' => $row['code_reservation'],
            'spectacle_titre'  => $row['spectacle_titre'],
            'spectacle_date'   => $row['spectacle_date'],
            'spectacle_heure'  => $row['spectacle_heure'],
            'spectacle_lieu'   => $row['spectacle_lieu'],
            'nom_complet'      => $row['nom_complet'],
            'statut'           => (int) ($row['statut'] ?? 0),
            'date_validation'  => $row['date_validation'] ?? null,
        ];
    }
}

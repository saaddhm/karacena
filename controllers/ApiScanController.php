<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Ticket.php';

/**
 * API JSON pour l’application mobile scanner (sans session / CSRF).
 * Authentification : en-tête X-Karacena-Scanner-Key = SCANNER_API_KEY (config).
 */
class ApiScanController extends Controller
{
    private Ticket $ticketModel;

    public function __construct()
    {
        $this->ticketModel = new Ticket();
    }

    /**
     * POST JSON : { "payload": "<texte du QR ou code TKT-…>" }
     * ou application/x-www-form-urlencoded : payload=...
     */
    public function valider(): void
    {
        if (SCANNER_API_KEY === '') {
            $this->json([
                'ok'    => false,
                'error' => 'Scanner API désactivée : définissez SCANNER_API_KEY dans la configuration.',
            ], 503);
        }

        $provided = $this->readScannerKeyHeader();
        if ($provided === '' || !hash_equals(SCANNER_API_KEY, $provided)) {
            $this->json(['ok' => false, 'error' => 'Clé scanner invalide ou manquante.'], 401);
        }

        $raw = $this->readPayloadFromRequest();
        if ($raw === '') {
            $this->json(['ok' => false, 'error' => 'Aucun contenu à analyser.'], 422);
        }

        $row = $this->ticketModel->findForValidationFromScanRaw($raw);
        if (!$row) {
            $this->json([
                'ok'    => false,
                'error' => 'Ticket non reconnu. Vérifiez le QR ou le code TKT-… ou KRC-….',
            ], 404);
        }

        $result = $this->ticketModel->marquerValide((int) $row['ticket_id']);

        if ($result === 'introuvable') {
            $this->json(['ok' => false, 'error' => 'Ticket introuvable.'], 404);
        }

        if ($result === 'deja') {
            $this->json([
                'ok'     => false,
                'code'   => 'deja_utilise',
                'error'  => 'Ce billet a déjà été validé (entrée). Réutilisation impossible.',
                'ticket' => $this->ticketPayloadPublic($row),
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

    private function readScannerKeyHeader(): string
    {
        $key = $_SERVER['HTTP_X_KARACENA_SCANNER_KEY'] ?? '';
        $key = is_string($key) ? trim($key) : '';
        if ($key !== '') {
            return $key;
        }
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if (is_string($auth) && preg_match('/Bearer\s+(\S+)/i', $auth, $m)) {
            return trim($m[1]);
        }
        return '';
    }

    private function readPayloadFromRequest(): string
    {
        $ct = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        $ct = is_string($ct) ? strtolower($ct) : '';

        if (strpos($ct, 'application/json') !== false) {
            $body = file_get_contents('php://input');
            if ($body === false || $body === '') {
                return '';
            }
            $data = json_decode($body, true);
            if (!is_array($data)) {
                return '';
            }
            return trim((string) ($data['payload'] ?? ''));
        }

        return trim((string) ($_POST['payload'] ?? ''));
    }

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

<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Reservation.php';
require_once BASE_PATH . '/models/Ticket.php';
require_once BASE_PATH . '/helpers/CodeGenerator.php';

/**
 * Contrôleur des réservations (front office).
 */
class ReservationController extends Controller
{
    private Spectacle    $spectacleModel;
    private Reservation  $reservationModel;
    private Ticket       $ticketModel;

    public function __construct()
    {
        $this->spectacleModel   = new Spectacle();
        $this->reservationModel = new Reservation();
        $this->ticketModel      = new Ticket();
    }

    // ── Formulaire de réservation ─────────────────────────────

    public function create(int $spectacleId): void
    {
        $spectacle = $this->spectacleModel->findWithCategory($spectacleId);

        if (!$spectacle) {
            $this->setFlash('error', 'Spectacle introuvable.');
            $this->redirect('programme');
        }

        if ($spectacle['statut'] === 'complet') {
            $this->setFlash('error', 'Ce spectacle est complet. Aucune place disponible.');
            $this->redirect('spectacle/' . $spectacleId);
        }

        if ($spectacle['statut'] === 'inactif') {
            $this->setFlash('error', 'Ce spectacle n\'est plus disponible à la réservation.');
            $this->redirect('programme');
        }

        $this->render('reservations/create', [
            'pageTitle' => 'Réserver – ' . $spectacle['titre'],
            'spectacle' => $spectacle,
            'csrfField' => Security::csrfField(),
            'errors'    => [],
            'old'       => [],
        ]);
    }

    // ── Traitement de la réservation ──────────────────────────

    public function store(): void
    {
        // 1. Vérification CSRF
        $this->verifyCsrf();

        // 2. Récupération et nettoyage des données
        $spectacleId = (int) $this->post('spectacle_id');
        $nomComplet  = Security::clean($this->post('nom_complet', ''));
        $email       = trim($this->post('email', ''));
        $telephone   = Security::clean($this->post('telephone', ''));
        $nbAdultes   = (int) $this->post('nb_adultes', 0);
        $nbEnfants   = (int) $this->post('nb_enfants', 0);
        $notes       = Security::clean($this->post('notes', ''));

        // 3. Validation
        $errors = [];

        if (!$spectacleId) {
            $errors['spectacle_id'] = 'Spectacle invalide.';
        }
        if (empty($nomComplet) || mb_strlen($nomComplet) < 3) {
            $errors['nom_complet'] = 'Le nom complet est requis (minimum 3 caractères).';
        }
        if (empty($email) || !Security::isValidEmail($email)) {
            $errors['email'] = 'Adresse email invalide.';
        }
        if (!empty($telephone) && !Security::isValidPhone($telephone)) {
            $errors['telephone'] = 'Numéro de téléphone invalide.';
        }
        if ($nbAdultes < 0 || $nbEnfants < 0) {
            $errors['billets'] = 'Le nombre de billets ne peut pas être négatif.';
        }
        $nbTotal = $nbAdultes + $nbEnfants;
        if ($nbTotal <= 0) {
            $errors['billets'] = 'Vous devez sélectionner au moins 1 billet.';
        }
        if ($nbTotal > MAX_TICKETS_PAR_RESERVATION) {
            $errors['billets'] = 'Maximum ' . MAX_TICKETS_PAR_RESERVATION . ' billets par réservation.';
        }

        // 4. Vérification du spectacle et des places
        $spectacle = null;
        if (empty($errors['spectacle_id'])) {
            $spectacle = $this->spectacleModel->findById($spectacleId);
            if (!$spectacle) {
                $errors['spectacle_id'] = 'Spectacle introuvable.';
            } elseif ($spectacle['statut'] === 'complet' || $spectacle['places_disponibles'] < $nbTotal) {
                $errors['billets'] = 'Nombre de places demandées non disponible. Seulement '
                    . $spectacle['places_disponibles'] . ' place(s) restante(s).';
            }
        }

        // 5. En cas d'erreurs, réafficher le formulaire
        if (!empty($errors)) {
            $this->render('reservations/create', [
                'pageTitle' => 'Réserver' . ($spectacle ? ' – ' . $spectacle['titre'] : ''),
                'spectacle' => $spectacle ?? $this->spectacleModel->findById($spectacleId),
                'csrfField' => Security::csrfField(),
                'errors'    => $errors,
                'old'       => $_POST,
            ]);
            return;
        }

        // 6. Calcul du montant
        $montantTotal = ($nbAdultes * (float) $spectacle['prix_adulte'])
                      + ($nbEnfants * (float) $spectacle['prix_enfant']);

        // 7. Création de la réservation (avec transaction)
        $codeReservation = CodeGenerator::generateReservationCode();

        try {
            $reservationId = $this->reservationModel->creerAvecTransaction([
                'code_reservation' => $codeReservation,
                'spectacle_id'     => $spectacleId,
                'nom_complet'      => $nomComplet,
                'email'            => strtolower($email),
                'telephone'        => $telephone ?: null,
                'nb_adultes'       => $nbAdultes,
                'nb_enfants'       => $nbEnfants,
                'nb_total_billets' => $nbTotal,
                'montant_total'    => $montantTotal,
                'mode_reservation' => 'en_ligne',
                'statut'           => 'confirmee',
                'statut_paiement'  => $montantTotal == 0 ? 'paye' : 'non_paye',
                'notes'            => $notes ?: null,
                'ip_address'       => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            // 8. Génération du ticket
            $this->ticketModel->creerPourReservation(
                $reservationId,
                $codeReservation,
                $spectacle['titre']
            );

        } catch (Exception $e) {
            $this->render('reservations/create', [
                'pageTitle' => 'Réserver – ' . $spectacle['titre'],
                'spectacle' => $spectacle,
                'csrfField' => Security::csrfField(),
                'errors'    => ['global' => $e->getMessage()],
                'old'       => $_POST,
            ]);
            return;
        }

        // 9. Redirection vers le ticket
        $this->redirect('ticket/' . $codeReservation);
    }

    // ── Affichage du ticket ───────────────────────────────────

    public function ticket(string $code): void
    {
        $code        = $this->normalizeTicketCode($code);
        $reservation = $this->reservationModel->findByCode($code);

        if (!$reservation) {
            $this->setFlash('error', 'Réservation introuvable.');
            $this->redirect('programme');
        }

        $qrUrl = CodeGenerator::generateQRCodeUrl($reservation['qr_data'] ?? $code, 200);

        $this->render('reservations/ticket', [
            'pageTitle'   => 'Votre Ticket – ' . $reservation['spectacle_titre'],
            'reservation' => $reservation,
            'qrUrl'       => $qrUrl,
        ]);
    }

    /** Version imprimable du ticket (sans layout) */
    public function print(string $code): void
    {
        $code        = $this->normalizeTicketCode($code);
        $reservation = $this->reservationModel->findByCode($code);

        if (!$reservation) {
            die('Réservation introuvable.');
        }

        $qrUrl = CodeGenerator::generateQRCodeUrl($reservation['qr_data'] ?? $code, 200);

        $this->renderRaw(VIEWS_PATH . '/reservations/ticket_print.php', [
            'reservation' => $reservation,
            'qrUrl'       => $qrUrl,
        ]);
    }

    /** Code réservation tel qu’attendu en base (copier-collié depuis URL / messagerie). */
    private function normalizeTicketCode(string $code): string
    {
        return strtoupper(preg_replace('/[^A-Z0-9\-]/i', '', trim($code)));
    }
}

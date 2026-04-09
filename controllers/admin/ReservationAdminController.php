<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Reservation.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Ticket.php';
require_once BASE_PATH . '/helpers/CodeGenerator.php';

/**
 * Contrôleur admin – Gestion des réservations.
 */
class ReservationAdminController extends Controller
{
    private Reservation $reservationModel;
    private Spectacle   $spectacleModel;
    private Ticket      $ticketModel;

    public function __construct()
    {
        $this->reservationModel = new Reservation();
        $this->spectacleModel   = new Spectacle();
        $this->ticketModel      = new Ticket();
    }

    /** Liste des réservations avec filtres */
    public function index(): void
    {
        $this->requireAdmin();

        $filters = [
            'q'           => $this->get('q', ''),
            'spectacle_id'=> (int) $this->get('spectacle_id', 0),
            'statut'      => $this->get('statut', ''),
            'mode'        => $this->get('mode', ''),
            'date_debut'  => $this->get('date_debut', ''),
            'date_fin'    => $this->get('date_fin', ''),
        ];

        $reservations = $this->reservationModel->findAllAdmin($filters);
        $spectacles   = $this->spectacleModel->findAll('date', 'ASC');

        $this->renderAdmin('reservations/index', [
            'pageTitle'    => 'Réservations – Admin',
            'reservations' => $reservations,
            'spectacles'   => $spectacles,
            'filters'      => $filters,
            'success'      => $this->getFlash('success'),
            'error'        => $this->getFlash('error'),
        ]);
    }

    /** Détail d'une réservation */
    public function show(int $id): void
    {
        $this->requireAdmin();

        $reservation = $this->reservationModel->findWithSpectacle($id);
        if (!$reservation) {
            $this->setFlash('error', 'Réservation introuvable.');
            $this->redirect('admin/reservations');
        }

        $ticket = $this->ticketModel->findByReservationId($id);
        $qrUrl  = $ticket ? CodeGenerator::generateQRCodeUrl($ticket['qr_data'] ?? '', 150) : null;

        $this->renderAdmin('reservations/show', [
            'pageTitle'   => 'Réservation #' . $reservation['code_reservation'],
            'reservation' => $reservation,
            'ticket'      => $ticket,
            'qrUrl'       => $qrUrl,
            'success'     => $this->getFlash('success'),
        ]);
    }

    /** Formulaire réservation sur place */
    public function create(): void
    {
        $this->requireAdmin();

        $spectacles = $this->spectacleModel->findActifs();

        $this->renderAdmin('reservations/create', [
            'pageTitle'  => 'Réservation sur place – Admin',
            'spectacles' => $spectacles,
            'csrfField'  => Security::csrfField(),
            'errors'     => [],
            'old'        => [],
        ]);
    }

    /** Enregistrement réservation sur place */
    public function store(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $spectacleId = (int) $this->post('spectacle_id');
        $nomComplet  = Security::clean($this->post('nom_complet', ''));
        $email       = trim($this->post('email', ''));
        $telephone   = Security::clean($this->post('telephone', ''));
        $nbAdultes   = (int) $this->post('nb_adultes', 0);
        $nbEnfants   = (int) $this->post('nb_enfants', 0);
        $notes       = Security::clean($this->post('notes', ''));
        $statutPaie  = $this->post('statut_paiement', 'non_paye');

        $errors = [];

        if (!$spectacleId) $errors['spectacle_id'] = 'Spectacle requis.';
        if (mb_strlen($nomComplet) < 2) $errors['nom_complet'] = 'Nom requis.';
        if (!empty($email) && !Security::isValidEmail($email)) $errors['email'] = 'Email invalide.';

        $nbTotal = $nbAdultes + $nbEnfants;
        if ($nbTotal <= 0) $errors['billets'] = 'Au moins 1 billet requis.';

        $spectacle = null;
        if (empty($errors['spectacle_id'])) {
            $spectacle = $this->spectacleModel->findById($spectacleId);
            if (!$spectacle) {
                $errors['spectacle_id'] = 'Spectacle introuvable.';
            } elseif ($spectacle['places_disponibles'] < $nbTotal) {
                $errors['billets'] = 'Seulement ' . $spectacle['places_disponibles'] . ' place(s) disponible(s).';
            }
        }

        if (!empty($errors)) {
            $this->renderAdmin('reservations/create', [
                'pageTitle'  => 'Réservation sur place – Admin',
                'spectacles' => $this->spectacleModel->findActifs(),
                'csrfField'  => Security::csrfField(),
                'errors'     => $errors,
                'old'        => $_POST,
            ]);
            return;
        }

        $montant         = ($nbAdultes * (float) $spectacle['prix_adulte'])
                         + ($nbEnfants * (float) $spectacle['prix_enfant']);
        $codeReservation = CodeGenerator::generateReservationCode();

        try {
            $reservationId = $this->reservationModel->creerAvecTransaction([
                'code_reservation' => $codeReservation,
                'spectacle_id'     => $spectacleId,
                'nom_complet'      => $nomComplet,
                'email'            => $email ? strtolower($email) : 'surplace@karacena.ma',
                'telephone'        => $telephone ?: null,
                'nb_adultes'       => $nbAdultes,
                'nb_enfants'       => $nbEnfants,
                'nb_total_billets' => $nbTotal,
                'montant_total'    => $montant,
                'mode_reservation' => 'sur_place',
                'statut'           => 'confirmee',
                'statut_paiement'  => in_array($statutPaie, ['non_paye', 'paye']) ? $statutPaie : 'non_paye',
                'notes'            => $notes ?: null,
                'ip_address'       => $_SERVER['REMOTE_ADDR'] ?? null,
            ]);

            $this->ticketModel->creerPourReservation(
                $reservationId,
                $codeReservation,
                $spectacle['titre']
            );

        } catch (Exception $e) {
            $this->renderAdmin('reservations/create', [
                'pageTitle'  => 'Réservation sur place – Admin',
                'spectacles' => $this->spectacleModel->findActifs(),
                'csrfField'  => Security::csrfField(),
                'errors'     => ['global' => $e->getMessage()],
                'old'        => $_POST,
            ]);
            return;
        }

        // Redirection vers le ticket pour impression immédiate
        $this->redirect('admin/reservations/imprimer/' . $reservationId);
    }

    /** Changement de statut de réservation */
    public function changeStatut(int $id): void
    {
        $this->requireAdmin();

        $statut   = $this->post('statut', '');
        $valides  = ['en_attente', 'confirmee', 'annulee'];

        if (!in_array($statut, $valides, true)) {
            $this->setFlash('error', 'Statut invalide.');
            $this->redirect('admin/reservations/voir/' . $id);
        }

        $reservation = $this->reservationModel->findById($id);
        if (!$reservation) {
            $this->redirect('admin/reservations');
        }

        // Si annulation, réincrémenter les places
        if ($statut === 'annulee' && $reservation['statut'] !== 'annulee') {
            $this->spectacleModel->incrementPlaces(
                (int) $reservation['spectacle_id'],
                (int) $reservation['nb_total_billets']
            );
        }
        // Si réactivation depuis annulation, décrémenter à nouveau
        if ($reservation['statut'] === 'annulee' && $statut !== 'annulee') {
            $this->spectacleModel->decrementPlaces(
                (int) $reservation['spectacle_id'],
                (int) $reservation['nb_total_billets']
            );
        }

        $this->reservationModel->update($id, ['statut' => $statut]);
        $this->setFlash('success', 'Statut mis à jour.');
        $this->redirect('admin/reservations/voir/' . $id);
    }

    /** Changement statut paiement */
    public function changePaiement(int $id): void
    {
        $this->requireAdmin();

        $statut  = $this->post('statut_paiement', '');
        $valides = ['non_paye', 'paye', 'rembourse'];

        if (in_array($statut, $valides, true)) {
            $this->reservationModel->update($id, ['statut_paiement' => $statut]);
            $this->setFlash('success', 'Statut de paiement mis à jour.');
        }

        $this->redirect('admin/reservations/voir/' . $id);
    }

    /** Annulation rapide */
    public function annuler(int $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $reservation = $this->reservationModel->findById($id);
        if ($reservation && $reservation['statut'] !== 'annulee') {
            $this->spectacleModel->incrementPlaces(
                (int) $reservation['spectacle_id'],
                (int) $reservation['nb_total_billets']
            );
            $this->reservationModel->update($id, ['statut' => 'annulee']);
        }

        $this->setFlash('success', 'Réservation annulée.');
        $this->redirect('admin/reservations');
    }

    /** Ticket vue admin */
    public function ticket(int $id): void
    {
        $this->requireAdmin();

        $ticket = $this->ticketModel->findByReservationId($id);
        if (!$ticket) {
            $this->setFlash('error', 'Ticket introuvable.');
            $this->redirect('admin/reservations/voir/' . $id);
        }

        $qrUrl = CodeGenerator::generateQRCodeUrl($ticket['qr_data'] ?? '', 200);

        $this->renderAdmin('reservations/ticket', [
            'pageTitle' => 'Ticket – ' . $ticket['code_ticket'],
            'ticket'    => $ticket,
            'qrUrl'     => $qrUrl,
        ]);
    }

    /** Version imprimable du ticket */
    public function imprimer(int $id): void
    {
        $this->requireAdmin();

        $ticket = $this->ticketModel->findByReservationId($id);
        if (!$ticket) {
            die('Ticket introuvable.');
        }

        $qrUrl = CodeGenerator::generateQRCodeUrl($ticket['qr_data'] ?? '', 200);

        $this->renderRaw(VIEWS_PATH . '/reservations/ticket_print.php', [
            'reservation' => $ticket,
            'qrUrl'       => $qrUrl,
        ]);
    }
}

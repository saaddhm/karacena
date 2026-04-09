<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Admin.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Reservation.php';
require_once BASE_PATH . '/models/Contact.php';

/**
 * Contrôleur admin principal : login, dashboard, statistiques.
 */
class AdminController extends Controller
{
    private Admin       $adminModel;
    private Spectacle   $spectacleModel;
    private Reservation $reservationModel;
    private Contact     $contactModel;

    public function __construct()
    {
        $this->adminModel       = new Admin();
        $this->spectacleModel   = new Spectacle();
        $this->reservationModel = new Reservation();
        $this->contactModel     = new Contact();
    }

    // ── Authentification ──────────────────────────────────────

    public function loginForm(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            $this->redirect('admin/dashboard');
        }

        $this->render('admin/login', [
            'pageTitle'  => 'Administration – Connexion',
            'csrfField'  => Security::csrfField(),
            'error'      => $this->getFlash('error'),
        ], false);
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $username = trim($this->post('username', ''));
        $password = $this->post('password', '');

        if (empty($username) || empty($password)) {
            $this->setFlash('error', 'Identifiant et mot de passe requis.');
            $this->redirect('admin/login');
        }

        $admin = $this->adminModel->authenticate($username, $password);

        if (!$admin) {
            $this->setFlash('error', 'Identifiants incorrects.');
            $this->redirect('admin/login');
        }

        // Régénération de l'ID de session pour éviter la fixation
        Security::regenerateSession();

        $_SESSION['admin_id']    = $admin['id'];
        $_SESSION['admin_nom']   = $admin['prenom'] . ' ' . $admin['nom'];
        $_SESSION['admin_role']  = $admin['role'];

        $this->redirect('admin/dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('admin/login');
    }

    // ── Dashboard ─────────────────────────────────────────────

    public function dashboard(): void
    {
        $this->requireAdmin();

        $statsRes  = $this->reservationModel->getStatsDashboard();
        $statsSpe  = $this->spectacleModel->getStatistiques();
        $recentes  = $this->reservationModel->findRecentes(8);
        $bySpecta  = $this->reservationModel->getStatsBySpectacle();
        $nonLus    = $this->contactModel->countNonLus();

        $this->renderAdmin('dashboard', [
            'pageTitle' => 'Dashboard – Karacena Admin',
            'statsRes'  => $statsRes,
            'statsSpe'  => $statsSpe,
            'recentes'  => $recentes,
            'bySpecta'  => $bySpecta,
            'nonLus'    => $nonLus,
        ]);
    }

    // ── Statistiques ──────────────────────────────────────────

    public function statistiques(): void
    {
        $this->requireAdmin();

        $statsRes  = $this->reservationModel->getStatsDashboard();
        $statsSpe  = $this->spectacleModel->getStatistiques();
        $bySpecta  = $this->reservationModel->getStatsBySpectacle();

        $this->renderAdmin('statistiques', [
            'pageTitle' => 'Statistiques – Karacena Admin',
            'statsRes'  => $statsRes,
            'statsSpe'  => $statsSpe,
            'bySpecta'  => $bySpecta,
        ]);
    }

    // ── Messages contact ──────────────────────────────────────

    public function contacts(): void
    {
        $this->requireAdmin();

        $messages = $this->contactModel->findAll('created_at', 'DESC');
        $nonLus   = $this->contactModel->countNonLus();

        $this->renderAdmin('contacts', [
            'pageTitle' => 'Messages – Karacena Admin',
            'messages'  => $messages,
            'nonLus'    => $nonLus,
            'csrfField' => Security::csrfField(),
        ]);
    }

    public function marquerLu(int $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();
        $this->contactModel->update($id, ['lu' => 1]);
        $this->redirect('admin/contacts');
    }
}

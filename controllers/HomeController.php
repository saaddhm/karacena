<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Category.php';

/**
 * Contrôleur de la page d'accueil et des pages statiques.
 */
class HomeController extends Controller
{
    private Spectacle $spectacleModel;

    public function __construct()
    {
        $this->spectacleModel = new Spectacle();
    }

    /** Page d'accueil */
    public function index(): void
    {
        $spectaclesVedette = $this->spectacleModel->findEnVedette(3);
        $prochains         = $this->spectacleModel->findProchains(6);

        $this->render('home/index', [
            'pageTitle'         => 'Karacena 2026 – Festival des Arts Vivants',
            'spectaclesVedette' => $spectaclesVedette,
            'prochains'         => $prochains,
            'flash_success'     => $this->getFlash('success'),
            'flash_error'       => $this->getFlash('error'),
        ]);
    }

    /** Page À propos */
    public function about(): void
    {
        $this->render('pages/about', [
            'pageTitle' => 'À Propos – Karacena 2026',
        ]);
    }

    /** Page FAQ */
    public function faq(): void
    {
        $this->render('pages/faq', [
            'pageTitle' => 'FAQ – Karacena 2026',
        ]);
    }

    /** Mentions légales */
    public function mentions(): void
    {
        $this->render('pages/mentions', [
            'pageTitle' => 'Mentions Légales – Karacena 2026',
        ]);
    }
}

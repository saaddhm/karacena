<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Category.php';

/**
 * Contrôleur des spectacles (front office).
 */
class SpectacleController extends Controller
{
    private Spectacle $spectacleModel;
    private Category  $categoryModel;

    public function __construct()
    {
        $this->spectacleModel = new Spectacle();
        $this->categoryModel  = new Category();
    }

    /** Liste des spectacles avec recherche et filtres */
    public function index(): void
    {
        $filters = [
            'q'           => $this->get('q', ''),
            'categorie_id'=> (int) $this->get('categorie', 0),
            'date'        => $this->get('date', ''),
        ];

        $spectacles  = $this->spectacleModel->search($filters);
        $categories  = $this->categoryModel->findAll();

        $this->render('spectacles/index', [
            'pageTitle'  => 'Programme – Karacena 2026',
            'spectacles' => $spectacles,
            'categories' => $categories,
            'filters'    => $filters,
        ]);
    }

    /** Détail d'un spectacle (slug optionnel pour l’URL SEO) */
    public function show(int $id, string $slug = ''): void
    {
        $spectacle = $this->spectacleModel->findWithCategory($id);

        if (!$spectacle) {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Spectacle introuvable']);
            return;
        }

        $this->render('spectacles/show', [
            'pageTitle' => $spectacle['titre'] . ' – Karacena 2026',
            'spectacle' => $spectacle,
        ]);
    }

    /** API AJAX – disponibilité d'un spectacle */
    public function disponibilite(int $id): void
    {
        $spectacle = $this->spectacleModel->findById($id);

        if (!$spectacle) {
            $this->json(['error' => 'Spectacle introuvable'], 404);
        }

        $this->json([
            'places_disponibles' => (int) $spectacle['places_disponibles'],
            'nombre_places'      => (int) $spectacle['nombre_places'],
            'statut'             => $spectacle['statut'],
            'prix_adulte'        => (float) $spectacle['prix_adulte'],
            'prix_enfant'        => (float) $spectacle['prix_enfant'],
        ]);
    }
}

<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Spectacle.php';
require_once BASE_PATH . '/models/Category.php';
require_once BASE_PATH . '/models/Reservation.php';
require_once BASE_PATH . '/helpers/CodeGenerator.php';

/**
 * Contrôleur admin – Gestion des spectacles (CRUD complet).
 */
class SpectacleAdminController extends Controller
{
    private Spectacle   $spectacleModel;
    private Category    $categoryModel;
    private Reservation $reservationModel;

    public function __construct()
    {
        $this->spectacleModel   = new Spectacle();
        $this->categoryModel    = new Category();
        $this->reservationModel = new Reservation();
    }

    /** Liste des spectacles */
    public function index(): void
    {
        $this->requireAdmin();

        $spectacles = $this->spectacleModel->findAllAdmin();
        $categories = $this->categoryModel->findAll();

        $this->renderAdmin('spectacles/index', [
            'pageTitle'  => 'Spectacles – Admin',
            'spectacles' => $spectacles,
            'categories' => $categories,
            'success'    => $this->getFlash('success'),
            'error'      => $this->getFlash('error'),
        ]);
    }

    /** Formulaire création */
    public function create(): void
    {
        $this->requireAdmin();

        $categories = $this->categoryModel->findAll();

        $this->renderAdmin('spectacles/create', [
            'pageTitle'  => 'Nouveau spectacle – Admin',
            'categories' => $categories,
            'csrfField'  => Security::csrfField(),
            'errors'     => [],
            'old'        => [],
        ]);
    }

    /** Enregistrement création */
    public function store(): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        [$data, $errors] = $this->validateSpectacleForm();

        if (!empty($errors)) {
            $this->renderAdmin('spectacles/create', [
                'pageTitle'  => 'Nouveau spectacle – Admin',
                'categories' => $this->categoryModel->findAll(),
                'csrfField'  => Security::csrfField(),
                'errors'     => $errors,
                'old'        => $_POST,
            ]);
            return;
        }

        // Gestion de l'upload d'image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filename = Security::uploadImage(
                $_FILES['image'],
                UPLOADS_PATH . '/spectacles',
                'spe'
            );
            if ($filename) {
                $data['image'] = $filename;
            } else {
                $errors['image'] = 'Erreur lors de l\'upload de l\'image. Formats acceptés : JPG, PNG, WEBP (max 5 Mo).';
                $this->renderAdmin('spectacles/create', [
                    'pageTitle'  => 'Nouveau spectacle – Admin',
                    'categories' => $this->categoryModel->findAll(),
                    'csrfField'  => Security::csrfField(),
                    'errors'     => $errors,
                    'old'        => $_POST,
                ]);
                return;
            }
        }

        // Slug unique
        $data['slug'] = $this->uniqueSlug($data['titre']);

        $id = $this->spectacleModel->create($data);

        $this->setFlash('success', 'Spectacle "' . Security::e($data['titre']) . '" créé avec succès.');
        $this->redirect('admin/spectacles');
    }

    /** Formulaire modification */
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $spectacle  = $this->spectacleModel->findById($id);
        if (!$spectacle) {
            $this->setFlash('error', 'Spectacle introuvable.');
            $this->redirect('admin/spectacles');
        }

        $categories = $this->categoryModel->findAll();

        $this->renderAdmin('spectacles/edit', [
            'pageTitle'  => 'Modifier – ' . $spectacle['titre'],
            'spectacle'  => $spectacle,
            'categories' => $categories,
            'csrfField'  => Security::csrfField(),
            'errors'     => [],
            'old'        => $spectacle,
            'success'    => $this->getFlash('success'),
        ]);
    }

    /** Enregistrement modification */
    public function update(int $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $spectacle = $this->spectacleModel->findById($id);
        if (!$spectacle) {
            $this->setFlash('error', 'Spectacle introuvable.');
            $this->redirect('admin/spectacles');
        }

        [$data, $errors] = $this->validateSpectacleForm($id);

        if (!empty($errors)) {
            $this->renderAdmin('spectacles/edit', [
                'pageTitle'  => 'Modifier – ' . $spectacle['titre'],
                'spectacle'  => $spectacle,
                'categories' => $this->categoryModel->findAll(),
                'csrfField'  => Security::csrfField(),
                'errors'     => $errors,
                'old'        => array_merge($spectacle, $_POST),
            ]);
            return;
        }

        // Gestion de l'image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $filename = Security::uploadImage(
                $_FILES['image'],
                UPLOADS_PATH . '/spectacles',
                'spe'
            );
            if ($filename) {
                // Supprime l'ancienne image si ce n'est pas l'image par défaut
                if ($spectacle['image'] && $spectacle['image'] !== 'default.jpg') {
                    $oldPath = UPLOADS_PATH . '/spectacles/' . $spectacle['image'];
                    if (file_exists($oldPath)) unlink($oldPath);
                }
                $data['image'] = $filename;
            }
        }

        // Recalcul des places disponibles si nombre_places change
        $diff = (int) $data['nombre_places'] - (int) $spectacle['nombre_places'];
        if ($diff !== 0) {
            $data['places_disponibles'] = max(0, (int) $spectacle['places_disponibles'] + $diff);
        }

        $this->spectacleModel->update($id, $data);

        $this->setFlash('success', 'Spectacle mis à jour avec succès.');
        $this->redirect('admin/spectacles/modifier/' . $id);
    }

    /** Suppression */
    public function delete(int $id): void
    {
        $this->requireAdmin();
        $this->verifyCsrf();

        $spectacle = $this->spectacleModel->findById($id);
        if (!$spectacle) {
            $this->setFlash('error', 'Spectacle introuvable.');
            $this->redirect('admin/spectacles');
        }

        // Supprimer l'image associée
        if ($spectacle['image'] && $spectacle['image'] !== 'default.jpg') {
            $imgPath = UPLOADS_PATH . '/spectacles/' . $spectacle['image'];
            if (file_exists($imgPath)) unlink($imgPath);
        }

        $nbRes = $this->reservationModel->countBy('spectacle_id', $id);
        $this->reservationModel->deleteBySpectacleId($id);
        $this->spectacleModel->delete($id);

        $msg = 'Spectacle supprimé.';
        if ($nbRes > 0) {
            $msg .= ' ' . $nbRes . ' réservation' . ($nbRes > 1 ? 's' : '') . ' associée' . ($nbRes > 1 ? 's' : '') . ' supprimée' . ($nbRes > 1 ? 's' : '') . '.';
        }
        $this->setFlash('success', $msg);
        $this->redirect('admin/spectacles');
    }

    /** Changement de statut (AJAX ou formulaire) */
    public function changeStatut(int $id): void
    {
        $this->requireAdmin();

        $statut    = $this->post('statut', '');
        $validStat = ['actif', 'inactif', 'complet'];

        if (!in_array($statut, $validStat, true)) {
            $this->setFlash('error', 'Statut invalide.');
            $this->redirect('admin/spectacles');
        }

        $this->spectacleModel->update($id, ['statut' => $statut]);
        $this->setFlash('success', 'Statut mis à jour.');
        $this->redirect('admin/spectacles');
    }

    // ── Validation du formulaire ──────────────────────────────

    /**
     * Valide le formulaire spectacle et retourne [données, erreurs].
     */
    private function validateSpectacleForm(?int $editId = null): array
    {
        $errors = [];

        $titre       = Security::clean($this->post('titre', ''));
        $description = Security::clean($this->post('description', ''));
        $descCourte  = Security::clean($this->post('description_courte', ''));
        $date        = $this->post('date', '');
        $heure       = $this->post('heure', '');
        $lieu        = Security::clean($this->post('lieu', ''));
        $adresse     = Security::clean($this->post('adresse', ''));
        $nbPlaces    = (int) $this->post('nombre_places', 0);
        $prixAdulte  = (float) str_replace(',', '.', $this->post('prix_adulte', '0'));
        $prixEnfant  = (float) str_replace(',', '.', $this->post('prix_enfant', '0'));
        $duree       = (int) $this->post('duree', 0) ?: null;
        $artistes    = Security::clean($this->post('artistes', ''));
        $statut      = $this->post('statut', 'actif');
        $enVedette   = (int) (bool) $this->post('en_vedette');
        $categorieId = (int) $this->post('categorie_id') ?: null;

        if (mb_strlen($titre) < 3)       $errors['titre']        = 'Titre requis (min. 3 caractères).';
        if (mb_strlen($description) < 20) $errors['description']  = 'Description requise (min. 20 caractères).';
        if (empty($date))                 $errors['date']         = 'Date requise.';
        if (empty($heure))                $errors['heure']        = 'Heure requise.';
        if (mb_strlen($lieu) < 2)         $errors['lieu']         = 'Lieu requis.';
        if ($nbPlaces <= 0)               $errors['nombre_places']= 'Nombre de places doit être > 0.';
        if ($prixAdulte < 0)              $errors['prix_adulte']  = 'Prix adulte invalide.';
        if ($prixEnfant < 0)              $errors['prix_enfant']  = 'Prix enfant invalide.';

        $validStatuts = ['actif', 'inactif', 'complet'];
        if (!in_array($statut, $validStatuts, true)) {
            $errors['statut'] = 'Statut invalide.';
            $statut = 'actif';
        }

        $data = [
            'titre'              => $titre,
            'description'        => $description,
            'description_courte' => $descCourte ?: null,
            'date'               => $date,
            'heure'              => $heure,
            'lieu'               => $lieu,
            'adresse'            => $adresse ?: null,
            'nombre_places'      => $nbPlaces,
            'prix_adulte'        => round($prixAdulte, 2),
            'prix_enfant'        => round($prixEnfant, 2),
            'duree'              => $duree,
            'artistes'           => $artistes ?: null,
            'statut'             => $statut,
            'en_vedette'         => $enVedette,
            'categorie_id'       => $categorieId,
        ];

        // Pour la création, initialiser les places_disponibles = nombre_places
        if ($editId === null) {
            $data['places_disponibles'] = $nbPlaces;
        }

        return [$data, $errors];
    }

    /** Génère un slug unique */
    private function uniqueSlug(string $titre): string
    {
        $base = CodeGenerator::generateSlug($titre);
        $slug = $base;
        $i    = 1;

        while ($this->spectacleModel->findBy('slug', $slug)) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}

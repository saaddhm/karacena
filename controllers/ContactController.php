<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/models/Contact.php';

/**
 * Contrôleur de la page Contact.
 */
class ContactController extends Controller
{
    private Contact $contactModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
    }

    public function index(): void
    {
        $this->render('pages/contact', [
            'pageTitle' => 'Contact – Karacena 2026',
            'csrfField' => Security::csrfField(),
            'errors'    => [],
            'old'       => [],
            'success'   => $this->getFlash('success'),
        ]);
    }

    public function send(): void
    {
        $this->verifyCsrf();

        $nom     = Security::clean($this->post('nom', ''));
        $email   = trim($this->post('email', ''));
        $sujet   = Security::clean($this->post('sujet', ''));
        $message = Security::clean($this->post('message', ''));

        $errors = [];
        if (mb_strlen($nom) < 2)              $errors['nom']     = 'Nom invalide.';
        if (!Security::isValidEmail($email))  $errors['email']   = 'Email invalide.';
        if (mb_strlen($sujet) < 5)            $errors['sujet']   = 'Sujet trop court.';
        if (mb_strlen($message) < 20)         $errors['message'] = 'Message trop court (min. 20 caractères).';

        if (!empty($errors)) {
            $this->render('pages/contact', [
                'pageTitle' => 'Contact – Karacena 2026',
                'csrfField' => Security::csrfField(),
                'errors'    => $errors,
                'old'       => $_POST,
                'success'   => null,
            ]);
            return;
        }

        $this->contactModel->create([
            'nom'     => $nom,
            'email'   => strtolower($email),
            'sujet'   => $sujet,
            'message' => $message,
        ]);

        $this->setFlash('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.');
        $this->redirect('contact');
    }
}

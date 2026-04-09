<?php
/**
 * Crée un nouvel administrateur en base (ligne de commande uniquement).
 *
 * Usage :
 *   php scripts/create_admin.php <identifiant> <email> <mot_de_passe> [nom] [prenom] [role]
 *
 * Rôles : super_admin | admin | agent   (défaut : admin)
 *
 * Exemple :
 *   php scripts/create_admin.php karim karim@karacena.ma "MonMot2026!" Karim Alami admin
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Ce script doit être exécuté en ligne de commande.\n");
    exit(1);
}

$root = dirname(__DIR__);
require_once $root . '/config/database.php';
require_once BASE_PATH . '/helpers/Security.php';
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/models/Admin.php';

$args = array_slice($argv, 1);

if (count($args) < 3) {
    fwrite(STDERR, <<<TXT
Usage : php scripts/create_admin.php <identifiant> <email> <mot_de_passe> [nom] [prenom] [role]

  role : super_admin | admin | agent   (défaut : admin)

Exemple :
  php scripts/create_admin.php karim karim@karacena.ma "MonMot2026!"

TXT);
    exit(1);
}

[$username, $email, $password] = $args;
$nom    = $args[3] ?? '';
$prenom = $args[4] ?? '';
$role   = $args[5] ?? 'admin';

$username = trim($username);
$email    = trim(strtolower($email));
$nom      = trim($nom) !== '' ? trim($nom) : null;
$prenom   = trim($prenom) !== '' ? trim($prenom) : null;

$allowedRoles = ['super_admin', 'admin', 'agent'];
if (!in_array($role, $allowedRoles, true)) {
    fwrite(STDERR, "Rôle invalide. Utilisez : super_admin, admin ou agent.\n");
    exit(1);
}

if (strlen($username) < 2) {
    fwrite(STDERR, "Identifiant trop court (min. 2 caractères).\n");
    exit(1);
}

if (!Security::isValidEmail($email)) {
    fwrite(STDERR, "Email invalide.\n");
    exit(1);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Mot de passe trop court (min. 8 caractères).\n");
    exit(1);
}

$adminModel = new Admin();

if ($adminModel->findBy('username', $username)) {
    fwrite(STDERR, "Un compte existe déjà avec cet identifiant.\n");
    exit(1);
}

if ($adminModel->findBy('email', $email)) {
    fwrite(STDERR, "Un compte existe déjà avec cet email.\n");
    exit(1);
}

$data = [
    'username' => $username,
    'email'    => $email,
    'password' => Security::hashPassword($password),
    'role'     => $role,
];

if ($nom !== null) {
    $data['nom'] = $nom;
}
if ($prenom !== null) {
    $data['prenom'] = $prenom;
}

$id = $adminModel->create($data);

echo "Administrateur créé avec succès (id = {$id}).\n";
echo "Connexion : {$username} ou {$email}\n";
exit(0);

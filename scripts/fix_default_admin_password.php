<?php
/**
 * Met à jour le hash du compte admin pour le mot de passe « password ».
 * À lancer une fois si la connexion admin échoue après un ancien import SQL.
 *
 *   php scripts/fix_default_admin_password.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "CLI uniquement.\n");
    exit(1);
}

$hash = '$2y$12$ktdOmAI.Af8Q6XUpg0mbjeFlrPUmKAW0rKmiUH/EBIH44qarPZLUi';

require_once dirname(__DIR__) . '/config/database.php';
require_once BASE_PATH . '/core/Database.php';

$db = Database::getInstance();
$db->execute(
    'UPDATE `admins` SET `password` = ? WHERE `username` = ? LIMIT 1',
    [$hash, 'admin']
);

echo "Hash admin mis à jour. Connexion : identifiant admin, mot de passe password\n";

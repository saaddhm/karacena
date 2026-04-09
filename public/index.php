<?php
/**
 * Point d'entrée unique – Karacena 2026
 * Configure l'autoload minimal, la session et le routeur.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

require_once BASE_PATH . '/helpers/Security.php';
Security::startSession();

require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/Model.php';
require_once BASE_PATH . '/core/App.php';
require_once BASE_PATH . '/helpers/CodeGenerator.php';

$app = new App();
require BASE_PATH . '/routes/web.php';
$app->run();

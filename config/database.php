<?php
/**
 * Configuration de la base de données et constantes globales
 * Karacena 2026
 */

// ── Environnement ────────────────────────────────────────────
define('APP_ENV',  'development'); // 'development' | 'production'
define('APP_NAME', 'Karacena 2026');
define('APP_VERSION', '1.0.0');

// ── URL de base ──────────────────────────────────────────────
// En développement XAMPP : dossier public (assets + front controller)
// En production : https://www.karacena.ma (adapter si le docroot pointe vers /public)
define('BASE_URL', 'http://192.168.1.23/karacena/public');
define('BASE_PATH', dirname(__DIR__)); // Racine du projet

// ── Chemins physiques ────────────────────────────────────────
define('PUBLIC_PATH',     BASE_PATH . '/public');
define('VIEWS_PATH',      BASE_PATH . '/views');
define('UPLOADS_PATH',    PUBLIC_PATH . '/uploads');
define('UPLOADS_URL',     BASE_URL . '/uploads');

// ── Base de données MySQL ────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'karacena');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// ── Sécurité ─────────────────────────────────────────────────
define('SECRET_KEY', 'K4r4c3n4_S3cr3t_K3y_2026!@#$'); // Changer en production
define('CSRF_TOKEN_NAME', '_csrf_token');

// Application mobile (Flutter) : clé envoyée dans l’en-tête X-Karacena-Scanner-Key.
// Générez une valeur longue et aléatoire en production. Vide = endpoint /api/scan/valider désactivé.
define('SCANNER_API_KEY', 'K4r4c3n4_Sc4nn3r_Dev_2026');

// ── Paramètres de l'application ──────────────────────────────
define('MAX_TICKETS_PAR_RESERVATION', 20);
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5 Mo
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// ── Affichage des erreurs (dev uniquement) ───────────────────
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ── Fuseau horaire ───────────────────────────────────────────
date_default_timezone_set('Africa/Casablanca');

<?php
/**
 * Définition de toutes les routes de l'application.
 * $app est l'instance de la classe App (routeur).
 */

// ============================================================
//  FRONT OFFICE – Site public
// ============================================================

// Accueil
$app->get('/',                         'HomeController@index');

// À propos
$app->get('/a-propos',                 'HomeController@about');

// FAQ
$app->get('/faq',                      'HomeController@faq');

// Mentions légales / CGV
$app->get('/mentions-legales',         'HomeController@mentions');

// Programme / Liste des spectacles
$app->get('/programme',                'SpectacleController@index');

// Détail d'un spectacle  (id + slug pour SEO)
$app->get('/spectacle/{id}/{any}',     'SpectacleController@show');
$app->get('/spectacle/{id}',           'SpectacleController@show');

// Réservation – formulaire (GET)
$app->get('/reservation/{id}',         'ReservationController@create');

// Réservation – traitement (POST)
$app->post('/reservation/store',       'ReservationController@store');

// Confirmation & ticket
$app->get('/ticket/{code}',            'ReservationController@ticket');

// Ticket version imprimable (sans layout)
$app->get('/ticket/{code}/imprimer',   'ReservationController@print');

// Contact
$app->get('/contact',                  'ContactController@index');
$app->post('/contact/envoyer',         'ContactController@send');

// AJAX – vérifier disponibilité
$app->get('/api/disponibilite/{id}',   'SpectacleController@disponibilite');

// Application mobile scanner (Flutter) — clé X-Karacena-Scanner-Key
$app->post('/api/scan/valider',        'ApiScanController@valider');


// ============================================================
//  BACK OFFICE – Administration
// ============================================================

// Authentification
$app->get('/admin/login',              'admin/AdminController@loginForm');
$app->post('/admin/login',             'admin/AdminController@login');
$app->get('/admin/logout',             'admin/AdminController@logout');

// Dashboard
$app->get('/admin',                    'admin/AdminController@dashboard');
$app->get('/admin/dashboard',          'admin/AdminController@dashboard');

// Statistiques
$app->get('/admin/statistiques',       'admin/AdminController@statistiques');

// Gestion des spectacles
$app->get('/admin/spectacles',                    'admin/SpectacleAdminController@index');
$app->get('/admin/spectacles/creer',              'admin/SpectacleAdminController@create');
$app->post('/admin/spectacles/creer',             'admin/SpectacleAdminController@store');
$app->get('/admin/spectacles/modifier/{id}',      'admin/SpectacleAdminController@edit');
$app->post('/admin/spectacles/modifier/{id}',     'admin/SpectacleAdminController@update');
$app->post('/admin/spectacles/supprimer/{id}',    'admin/SpectacleAdminController@delete');
$app->post('/admin/spectacles/statut/{id}',       'admin/SpectacleAdminController@changeStatut');

// Gestion des réservations
$app->get('/admin/reservations',                  'admin/ReservationAdminController@index');
$app->get('/admin/reservations/creer',            'admin/ReservationAdminController@create');
$app->post('/admin/reservations/creer',           'admin/ReservationAdminController@store');
$app->get('/admin/reservations/voir/{id}',        'admin/ReservationAdminController@show');
$app->post('/admin/reservations/statut/{id}',     'admin/ReservationAdminController@changeStatut');
$app->post('/admin/reservations/paiement/{id}',   'admin/ReservationAdminController@changePaiement');
$app->post('/admin/reservations/annuler/{id}',    'admin/ReservationAdminController@annuler');
$app->get('/admin/reservations/ticket/{id}',      'admin/ReservationAdminController@ticket');
$app->get('/admin/reservations/imprimer/{id}',    'admin/ReservationAdminController@imprimer');

// Gestion des messages contact
$app->get('/admin/contacts',                      'admin/AdminController@contacts');
$app->post('/admin/contacts/lire/{id}',           'admin/AdminController@marquerLu');

// Scanner QR billets (entrée)
$app->get('/admin/scan',                          'admin/ScanController@index');
$app->post('/admin/scan/valider',                 'admin/ScanController@valider');

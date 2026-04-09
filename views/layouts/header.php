<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f3a704">
  <meta name="description" content="Karacena 2026 – Festival des Arts Vivants. Théâtre, cirque contemporain, danse et musique.">
  <title><?= Security::e($pageTitle ?? 'Karacena 2026') ?></title>

  <!-- Google Fonts : Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- CSS principal -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/layout-fixes.css">

  <!-- Favicon -->
  <link rel="icon" href="<?= BASE_URL ?>/assets/images/favicon.png" type="image/png">
</head>
<body>

<!-- ── BARRE DE NAVIGATION ─────────────────────────────── -->
<header class="site-header" id="site-header">
  <nav class="navbar" role="navigation" aria-label="Navigation principale">
    <div class="nav-container">

      <!-- Logo -->
      <a href="<?= BASE_URL ?>/" class="navbar-brand" aria-label="Karacena 2026 – Accueil">
        <span class="brand-icon">✦</span>
        <span class="brand-text">Karacena</span>
        <span class="brand-year">2026</span>
      </a>

      <!-- Bouton menu mobile -->
      <button class="nav-toggle" id="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-menu">
        <span></span><span></span><span></span>
      </button>

      <!-- Liens de navigation -->
      <ul class="nav-menu" id="nav-menu" role="list">
        <li><a href="<?= BASE_URL ?>/"           class="nav-link">Accueil</a></li>
        <li><a href="<?= BASE_URL ?>/programme"  class="nav-link">Programme</a></li>
        <li><a href="<?= BASE_URL ?>/a-propos"   class="nav-link">À propos</a></li>
        <li><a href="<?= BASE_URL ?>/contact"    class="nav-link">Contact</a></li>
        <li>
          <a href="<?= BASE_URL ?>/programme" class="nav-cta">
            <i class="bi bi-ticket-perforated-fill"></i> Réserver
          </a>
        </li>
      </ul>

    </div>
  </nav>
</header>

<!-- ── CONTENU PRINCIPAL ──────────────────────────────── -->
<main id="main-content">

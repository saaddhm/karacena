<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta http-equiv="Permissions-Policy" content="camera=(self), microphone=()">
  <meta name="theme-color" content="#f3a704">
  <title><?= Security::e($pageTitle ?? 'Administration – Karacena') ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <!-- CSS Admin -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">

<!-- ── SIDEBAR ────────────────────────────────────────── -->
<div class="admin-wrapper">

  <aside class="admin-sidebar" id="admin-sidebar" aria-label="Menu administration">

    <!-- Logo admin -->
    <div class="sidebar-brand">
      <span class="brand-icon">✦</span>
      <div>
        <div class="brand-name">Karacena</div>
        <div class="brand-sub">Administration</div>
      </div>
    </div>

    <!-- Navigation admin -->
    <nav class="sidebar-nav" aria-label="Navigation administration">
      <div class="nav-section-title">Principal</div>
      <ul>
        <li>
          <a href="<?= BASE_URL ?>/admin/dashboard"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/dashboard') !== false || ($_SERVER['REQUEST_URI'] ?? '') === parse_url(BASE_URL, PHP_URL_PATH) . '/admin' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
          </a>
        </li>
      </ul>

      <div class="nav-section-title">Gestion</div>
      <ul>
        <li>
          <a href="<?= BASE_URL ?>/admin/spectacles"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/spectacles') !== false ? 'active' : '' ?>">
            <i class="bi bi-camera-video"></i>
            <span>Spectacles</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>/admin/reservations"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/reservations') !== false ? 'active' : '' ?>">
            <i class="bi bi-ticket-perforated"></i>
            <span>Réservations</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>/admin/reservations/creer"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/reservations/creer') !== false ? 'active' : '' ?>">
            <i class="bi bi-plus-circle"></i>
            <span>Vente sur place</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>/admin/scan"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/scan') !== false ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i>
            <span>Scanner billets</span>
          </a>
        </li>
      </ul>

      <div class="nav-section-title">Rapports</div>
      <ul>
        <li>
          <a href="<?= BASE_URL ?>/admin/statistiques"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/statistiques') !== false ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line"></i>
            <span>Statistiques</span>
          </a>
        </li>
        <li>
          <a href="<?= BASE_URL ?>/admin/contacts"
             class="<?= strpos($_SERVER['REQUEST_URI'] ?? '', '/admin/contacts') !== false ? 'active' : '' ?>">
            <i class="bi bi-envelope"></i>
            <span>Messages</span>
          </a>
        </li>
      </ul>
    </nav>

    <!-- Infos utilisateur connecté -->
    <div class="sidebar-user">
      <div class="user-avatar">
        <i class="bi bi-person-circle"></i>
      </div>
      <div class="user-info">
        <div class="user-name"><?= Security::e($_SESSION['admin_nom'] ?? 'Admin') ?></div>
        <div class="user-role"><?= Security::e($_SESSION['admin_role'] ?? '') ?></div>
      </div>
      <a href="<?= BASE_URL ?>/admin/logout" class="user-logout" title="Déconnexion">
        <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>

  </aside>

  <!-- ── CONTENU PRINCIPAL ─────────────────────────── -->
  <div class="admin-main" id="admin-main">

    <!-- Voile mobile (ferme la sidebar au clic) -->
    <div class="admin-sidebar-backdrop" id="admin-sidebar-backdrop" aria-hidden="true"></div>

    <!-- Topbar -->
    <div class="admin-topbar">
      <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="admin-sidebar">
        <i class="bi bi-list"></i>
      </button>
      <div class="topbar-breadcrumb">
        <span><?= Security::e($pageTitle ?? 'Dashboard') ?></span>
      </div>
      <div class="topbar-actions">
        <a href="<?= BASE_URL ?>/" class="topbar-link" target="_blank" title="Voir le site public">
          <i class="bi bi-box-arrow-up-right"></i> Site public
        </a>
      </div>
    </div>

    <!-- Contenu de la page admin -->
    <div class="admin-content">

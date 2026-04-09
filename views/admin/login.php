<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f3a704">
  <title>Administration – Connexion · Karacena 2026</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      color: #e8e4d9;
      background: #101010;
      background-image:
        radial-gradient(ellipse 100% 80% at 50% -20%, rgba(243, 167, 4, 0.32), transparent 55%),
        radial-gradient(ellipse 80% 50% at 100% 50%, rgba(192, 79, 10, 0.14), transparent 45%);
    }
    .login-wrap { width: 100%; max-width: 420px; padding: 24px; }
    .login-brand { text-align: center; margin-bottom: 28px; }
    .brand-icon { font-size: 2.25rem; color: #fdc627; display: block; margin-bottom: 8px; }
    .brand-name {
      font-size: 1.65rem;
      font-weight: 800;
      letter-spacing: 0.12em;
      color: #f8fafc;
    }
    .brand-sub {
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.28em;
      text-transform: uppercase;
      color: #94a3b8;
      margin-top: 6px;
    }
    .login-card {
      background: rgba(28, 26, 23, 0.88);
      border: 1px solid rgba(253, 198, 39, 0.18);
      border-radius: 16px;
      padding: 36px 32px;
      backdrop-filter: blur(16px);
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
    }
    .login-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 6px; color: #f8fafc; }
    .login-subtitle { font-size: 0.85rem; color: #94a3b8; margin-bottom: 28px; line-height: 1.5; }
    .alert-error {
      background: rgba(244, 63, 94, 0.12);
      border: 1px solid rgba(244, 63, 94, 0.35);
      color: #fda4af;
      border-radius: 10px;
      padding: 12px 14px;
      margin-bottom: 20px;
      font-size: 0.875rem;
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }
    .form-group { margin-bottom: 18px; }
    .form-label {
      display: block;
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: #94a3b8;
      margin-bottom: 8px;
    }
    .form-input {
      width: 100%;
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(148, 163, 184, 0.2);
      border-radius: 10px;
      padding: 12px 16px;
      color: #f1f5f9;
      font-family: inherit;
      font-size: 0.95rem;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input::placeholder { color: rgba(148, 163, 184, 0.7); }
    .form-input:focus {
      outline: none;
      border-color: #f3a704;
      box-shadow: 0 0 0 3px rgba(243, 167, 4, 0.22);
    }
    .input-wrap { position: relative; }
    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      pointer-events: none;
    }
    .input-wrap .form-input { padding-left: 44px; }
    .toggle-pass {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #64748b;
      cursor: pointer;
      padding: 4px;
    }
    .toggle-pass:hover { color: #94a3b8; }
    .btn-login {
      width: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      background: linear-gradient(135deg, #f9dd7a 0%, #f3a704 45%, #c89403 100%);
      color: #1a1408;
      border: none;
      border-radius: 12px;
      padding: 14px 18px;
      font-family: inherit;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      margin-top: 10px;
      box-shadow: 0 4px 20px rgba(243, 167, 4, 0.35);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-login:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 28px rgba(243, 167, 4, 0.45);
    }
    .back-link { text-align: center; margin-top: 22px; }
    .back-link a {
      color: #64748b;
      font-size: 0.85rem;
      text-decoration: none;
      transition: color 0.2s;
    }
    .back-link a:hover { color: #fdc627; }
    .login-footer {
      text-align: center;
      margin-top: 28px;
      font-size: 0.65rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: rgba(148, 163, 184, 0.45);
    }
  </style>
</head>
<body>

<div class="login-wrap">

  <div class="login-brand">
    <span class="brand-icon">✦</span>
    <div class="brand-name">KARACENA</div>
    <div class="brand-sub">Administration 2026</div>
  </div>

  <div class="login-card">
    <h1 class="login-title">Connexion</h1>
    <p class="login-subtitle">Accès réservé au personnel autorisé.</p>

    <?php if (!empty($error)): ?>
    <div class="alert-error" role="alert">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <?= Security::e($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/login" novalidate>
      <?= $csrfField ?>

      <div class="form-group">
        <label for="username" class="form-label">Identifiant</label>
        <div class="input-wrap">
          <i class="bi bi-person-fill input-icon"></i>
          <input
            type="text"
            id="username"
            name="username"
            class="form-input"
            placeholder="admin"
            autocomplete="username"
            required
            autofocus
          >
        </div>
      </div>

      <div class="form-group">
        <label for="password" class="form-label">Mot de passe</label>
        <div class="input-wrap">
          <i class="bi bi-lock-fill input-icon"></i>
          <input
            type="password"
            id="password"
            name="password"
            class="form-input"
            placeholder="••••••••••••"
            autocomplete="current-password"
            required
          >
          <button type="button" class="toggle-pass" id="toggle-pass" aria-label="Afficher/masquer le mot de passe">
            <i class="bi bi-eye-fill" id="eye-icon"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i>
        Se connecter
      </button>
    </form>
  </div>

  <div class="back-link">
    <a href="<?= BASE_URL ?>/">← Retour au site public</a>
  </div>

  <div class="login-footer">KARACENA 2026 · SYSTÈME D'ADMINISTRATION</div>
</div>

<script>
  document.getElementById('toggle-pass').addEventListener('click', function() {
    const pw   = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (pw.type === 'password') {
      pw.type = 'text';
      icon.className = 'bi bi-eye-slash-fill';
      this.setAttribute('aria-label', 'Masquer le mot de passe');
    } else {
      pw.type = 'password';
      icon.className = 'bi bi-eye-fill';
      this.setAttribute('aria-label', 'Afficher le mot de passe');
    }
  });
</script>
</body>
</html>

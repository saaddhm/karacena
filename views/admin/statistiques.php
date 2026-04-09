<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Statistiques</h1>
    <p class="admin-page-sub">Vue d'ensemble de l'édition 2026</p>
  </div>
</div>

<!-- ── KPIs ──────────────────────────────────────────────── -->
<div class="admin-kpi-grid">
  <div class="kpi-card kpi-card--gold">
    <div class="kpi-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= (int)($statsRes['total'] ?? 0) ?></div>
      <div class="kpi-label">Réservations</div>
      <div class="kpi-sub">
        <?= (int)($statsRes['confirmees'] ?? 0) ?> confirmées ·
        <?= (int)($statsRes['en_attente'] ?? 0) ?> en attente
      </div>
    </div>
  </div>
  <div class="kpi-card kpi-card--red">
    <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= (int)($statsRes['billets_vendus'] ?? 0) ?></div>
      <div class="kpi-label">Billets vendus</div>
      <div class="kpi-sub">
        <?= (int)($statsSpe['places_vendues'] ?? 0) ?> / <?= (int)($statsSpe['total_places'] ?? 0) ?> places
      </div>
    </div>
  </div>
  <div class="kpi-card kpi-card--green">
    <div class="kpi-icon"><i class="bi bi-currency-exchange"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= CodeGenerator::formatMontant((float)($statsRes['recettes'] ?? 0)) ?></div>
      <div class="kpi-label">Recettes estimées</div>
    </div>
  </div>
  <div class="kpi-card kpi-card--dark">
    <div class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
    <div class="kpi-body">
      <?php
        $taux = ((int)($statsSpe['total_places'] ?? 0) > 0)
          ? round((int)($statsSpe['places_vendues'] ?? 0) / (int)$statsSpe['total_places'] * 100, 1)
          : 0;
      ?>
      <div class="kpi-value"><?= $taux ?>%</div>
      <div class="kpi-label">Taux de remplissage</div>
    </div>
  </div>
</div>

<!-- ── MODES DE RÉSERVATION ──────────────────────────────── -->
<div class="admin-stats-row">

  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Mode de réservation</h2>
    </div>
    <div class="stats-mode-grid">
      <div class="stats-mode-item">
        <div class="mode-icon mode-icon--online"><i class="bi bi-globe"></i></div>
        <div class="mode-value"><?= (int)($statsRes['en_ligne'] ?? 0) ?></div>
        <div class="mode-label">En ligne</div>
        <?php
          $total = max(1, (int)($statsRes['total'] ?? 1));
          $pctOl = round((int)($statsRes['en_ligne'] ?? 0) / $total * 100);
        ?>
        <div class="mode-pct"><?= $pctOl ?>%</div>
      </div>
      <div class="stats-mode-item">
        <div class="mode-icon mode-icon--onsite"><i class="bi bi-building"></i></div>
        <div class="mode-value"><?= (int)($statsRes['sur_place'] ?? 0) ?></div>
        <div class="mode-label">Sur place</div>
        <div class="mode-pct"><?= 100 - $pctOl ?>%</div>
      </div>
    </div>
  </div>

  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Statuts des spectacles</h2>
    </div>
    <div class="stats-mode-grid">
      <div class="stats-mode-item">
        <div class="mode-icon mode-icon--active"><i class="bi bi-check-circle-fill"></i></div>
        <div class="mode-value"><?= (int)($statsSpe['actifs'] ?? 0) ?></div>
        <div class="mode-label">Actifs</div>
      </div>
      <div class="stats-mode-item">
        <div class="mode-icon mode-icon--full"><i class="bi bi-x-circle-fill"></i></div>
        <div class="mode-value"><?= (int)($statsSpe['complets'] ?? 0) ?></div>
        <div class="mode-label">Complets</div>
      </div>
      <div class="stats-mode-item">
        <div class="mode-icon mode-icon--inactive"><i class="bi bi-pause-circle-fill"></i></div>
        <div class="mode-value"><?= (int)($statsSpe['inactifs'] ?? 0) ?></div>
        <div class="mode-label">Inactifs</div>
      </div>
    </div>
  </div>

</div>

<!-- ── TABLEAU PAR SPECTACLE ─────────────────────────────── -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Détails par spectacle</h2>
  </div>

  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Spectacle</th>
          <th>Date</th>
          <th>Capacité</th>
          <th>Vendus</th>
          <th>Restants</th>
          <th>Remplissage</th>
          <th>Réservations</th>
          <th>Recettes</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bySpecta as $s): ?>
        <?php
          $pTotal = (int)$s['nombre_places'];
          $pVendu = (int)$s['billets'];
          $pDispo = (int)$s['places_disponibles'];
          $pct    = $pTotal > 0 ? round($pVendu / $pTotal * 100) : 0;
        ?>
        <tr>
          <td><strong><?= Security::e(mb_substr($s['titre'], 0, 30)) ?></strong></td>
          <td><?= date('d/m/Y', strtotime($s['date'])) ?></td>
          <td class="text-center"><?= $pTotal ?></td>
          <td class="text-center"><?= $pVendu ?></td>
          <td class="text-center"><?= $pDispo ?></td>
          <td>
            <div class="places-bar places-bar--mini">
              <div class="places-fill
                <?= $pct >= 90 ? 'places-fill--danger' : ($pct >= 60 ? 'places-fill--warn' : '') ?>"
                style="width:<?= $pct ?>%"></div>
            </div>
            <small><?= $pct ?>%</small>
          </td>
          <td class="text-center"><?= (int)$s['nb_reservations'] ?></td>
          <td><?= CodeGenerator::formatMontant((float)$s['recettes']) ?></td>
          <td>
            <span class="badge-statut badge-statut--<?= $s['statut'] ?>"><?= $s['statut'] ?></span>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2"><strong>TOTAUX</strong></td>
          <td class="text-center"><strong><?= (int)($statsSpe['total_places'] ?? 0) ?></strong></td>
          <td class="text-center"><strong><?= (int)($statsSpe['places_vendues'] ?? 0) ?></strong></td>
          <td class="text-center"><strong><?= (int)($statsSpe['places_restantes'] ?? 0) ?></strong></td>
          <td><strong><?= $taux ?>%</strong></td>
          <td class="text-center"><strong><?= (int)($statsRes['total'] ?? 0) ?></strong></td>
          <td><strong class="text-gold"><?= CodeGenerator::formatMontant((float)($statsRes['recettes'] ?? 0)) ?></strong></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

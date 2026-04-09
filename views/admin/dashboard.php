<!-- ══════════════════════════════════════════════════════════
     DASHBOARD ADMIN
══════════════════════════════════════════════════════════ -->

<!-- ── KPI CARDS ─────────────────────────────────────────── -->
<div class="admin-kpi-grid">

  <div class="kpi-card kpi-card--gold">
    <div class="kpi-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= number_format((int)($statsRes['total'] ?? 0)) ?></div>
      <div class="kpi-label">Réservations totales</div>
    </div>
  </div>

  <div class="kpi-card kpi-card--red">
    <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= number_format((int)($statsRes['billets_vendus'] ?? 0)) ?></div>
      <div class="kpi-label">Billets vendus</div>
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
    <div class="kpi-icon"><i class="bi bi-camera-video-fill"></i></div>
    <div class="kpi-body">
      <div class="kpi-value"><?= (int)($statsSpe['total'] ?? 0) ?></div>
      <div class="kpi-label">Spectacles</div>
      <div class="kpi-sub">
        <?= (int)($statsSpe['actifs'] ?? 0) ?> actifs ·
        <?= (int)($statsSpe['complets'] ?? 0) ?> complets
      </div>
    </div>
  </div>

</div>

<!-- ── DEUX COLONNES : RÉSERVATIONS RÉCENTES + STATS SPECTACLES ── -->
<div class="admin-dashboard-grid">

  <!-- Colonne gauche : réservations récentes -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">
        <i class="bi bi-clock-history"></i> Réservations récentes
      </h2>
      <a href="<?= BASE_URL ?>/admin/reservations" class="card-link-all">
        Voir tout <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Code</th>
            <th>Client</th>
            <th>Spectacle</th>
            <th>Billets</th>
            <th>Montant</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentes)): ?>
          <tr><td colspan="6" class="table-empty">Aucune réservation pour le moment.</td></tr>
          <?php else: ?>
          <?php foreach ($recentes as $r): ?>
          <tr>
            <td>
              <a href="<?= BASE_URL ?>/admin/reservations/voir/<?= $r['id'] ?>"
                 class="code-link">
                <?= Security::e($r['code_reservation']) ?>
              </a>
            </td>
            <td><?= Security::e(mb_substr($r['nom_complet'], 0, 20)) ?></td>
            <td><?= Security::e(mb_substr($r['spectacle_titre'], 0, 25)) ?></td>
            <td class="text-center"><?= (int)$r['nb_total_billets'] ?></td>
            <td><?= CodeGenerator::formatMontant((float)$r['montant_total']) ?></td>
            <td>
              <span class="badge-statut badge-statut--<?= $r['statut'] ?>">
                <?= ucfirst($r['statut']) ?>
              </span>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Colonne droite : stats par spectacle -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">
        <i class="bi bi-bar-chart-fill"></i> Remplissage par spectacle
      </h2>
      <a href="<?= BASE_URL ?>/admin/statistiques" class="card-link-all">
        Détails <i class="bi bi-arrow-right"></i>
      </a>
    </div>

    <div class="spectacles-stats-list">
      <?php foreach ($bySpecta as $s): ?>
      <?php
        $pct = (int)$s['nombre_places'] > 0
          ? round(((int)$s['nombre_places'] - (int)$s['places_disponibles']) / (int)$s['nombre_places'] * 100)
          : 0;
      ?>
      <div class="spe-stat-item">
        <div class="spe-stat-header">
          <span class="spe-stat-titre"><?= Security::e(mb_substr($s['titre'], 0, 30)) ?></span>
          <span class="spe-stat-date"><?= date('d/m', strtotime($s['date'])) ?></span>
        </div>
        <div class="spe-stat-bar-wrap">
          <div class="spe-stat-bar">
            <div class="spe-stat-fill
              <?= $pct >= 90 ? 'spe-stat-fill--danger' : ($pct >= 60 ? 'spe-stat-fill--warning' : 'spe-stat-fill--ok') ?>"
              style="width: <?= $pct ?>%">
            </div>
          </div>
          <span class="spe-stat-pct"><?= $pct ?>%</span>
        </div>
        <div class="spe-stat-nums">
          <?= (int)$s['billets'] ?> billets ·
          <?= (int)$s['places_disponibles'] ?> restantes ·
          <?= CodeGenerator::formatMontant((float)$s['recettes']) ?>
          <span class="badge-statut badge-statut--<?= $s['statut'] ?>" style="margin-left:6px">
            <?= $s['statut'] ?>
          </span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<!-- ── ACTIONS RAPIDES ────────────────────────────────────── -->
<div class="admin-quick-actions">
  <h3 class="quick-title">Actions rapides</h3>
  <div class="quick-grid">
    <a href="<?= BASE_URL ?>/admin/spectacles/creer" class="quick-btn">
      <i class="bi bi-plus-circle-fill"></i>
      <span>Nouveau spectacle</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/reservations/creer" class="quick-btn">
      <i class="bi bi-ticket-perforated-fill"></i>
      <span>Vente sur place</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/reservations" class="quick-btn">
      <i class="bi bi-list-ul"></i>
      <span>Toutes les réservations</span>
    </a>
    <a href="<?= BASE_URL ?>/admin/statistiques" class="quick-btn">
      <i class="bi bi-bar-chart-line-fill"></i>
      <span>Statistiques</span>
    </a>
    <?php if (($nonLus ?? 0) > 0): ?>
    <a href="<?= BASE_URL ?>/admin/contacts" class="quick-btn quick-btn--alert">
      <i class="bi bi-envelope-fill"></i>
      <span><?= (int)$nonLus ?> message(s) non lu(s)</span>
    </a>
    <?php endif; ?>
  </div>
</div>

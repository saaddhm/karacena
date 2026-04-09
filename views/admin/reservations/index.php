<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Réservations</h1>
    <p class="admin-page-sub"><?= count($reservations) ?> résultat(s)</p>
  </div>
  <a href="<?= BASE_URL ?>/admin/reservations/creer" class="btn-admin-primary">
    <i class="bi bi-plus-lg"></i> Vente sur place
  </a>
</div>

<!-- ── MESSAGES ─────────────────────────────────────────── -->
<?php if (!empty($success)): ?>
<div class="admin-alert admin-alert--success">
  <i class="bi bi-check-circle-fill"></i> <?= Security::e($success) ?>
</div>
<?php endif; ?>

<!-- ── FILTRES ───────────────────────────────────────────── -->
<div class="admin-card admin-card--filters">
  <form method="GET" action="<?= BASE_URL ?>/admin/reservations" class="filters-form">

    <div class="filter-row">
      <div class="filter-item filter-item--search">
        <input type="search" name="q"
               value="<?= Security::e($filters['q'] ?? '') ?>"
               placeholder="Rechercher par nom, email, code..."
               class="form-input form-input--sm">
      </div>

      <div class="filter-item">
        <select name="spectacle_id" class="form-input form-select form-input--sm">
          <option value="">Tous les spectacles</option>
          <?php foreach ($spectacles as $s): ?>
          <option value="<?= $s['id'] ?>"
            <?= (int)($filters['spectacle_id'] ?? 0) === (int)$s['id'] ? 'selected' : '' ?>>
            <?= Security::e(mb_substr($s['titre'], 0, 35)) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="filter-item">
        <select name="statut" class="form-input form-select form-input--sm">
          <option value="">Tous les statuts</option>
          <option value="en_attente" <?= ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' ?>>En attente</option>
          <option value="confirmee"  <?= ($filters['statut'] ?? '') === 'confirmee'  ? 'selected' : '' ?>>Confirmée</option>
          <option value="annulee"    <?= ($filters['statut'] ?? '') === 'annulee'    ? 'selected' : '' ?>>Annulée</option>
        </select>
      </div>

      <div class="filter-item">
        <select name="mode" class="form-input form-select form-input--sm">
          <option value="">Tous les modes</option>
          <option value="en_ligne"  <?= ($filters['mode'] ?? '') === 'en_ligne'  ? 'selected' : '' ?>>En ligne</option>
          <option value="sur_place" <?= ($filters['mode'] ?? '') === 'sur_place' ? 'selected' : '' ?>>Sur place</option>
        </select>
      </div>

      <div class="filter-item filter-item--date">
        <input type="date" name="date_debut" class="form-input form-input--sm"
               value="<?= Security::e($filters['date_debut'] ?? '') ?>"
               title="Date début">
        <span>–</span>
        <input type="date" name="date_fin" class="form-input form-input--sm"
               value="<?= Security::e($filters['date_fin'] ?? '') ?>"
               title="Date fin">
      </div>

      <div class="filter-item">
        <button type="submit" class="btn-admin-secondary btn-admin-secondary--sm">
          <i class="bi bi-funnel"></i> Filtrer
        </button>
        <a href="<?= BASE_URL ?>/admin/reservations" class="btn-admin-ghost btn-admin-ghost--sm">
          <i class="bi bi-x-lg"></i>
        </a>
      </div>
    </div>

  </form>
</div>

<!-- ── TABLE ─────────────────────────────────────────────── -->
<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table admin-table--hover">
      <thead>
        <tr>
          <th>Code</th>
          <th>Client</th>
          <th>Spectacle</th>
          <th>Billets</th>
          <th>Montant</th>
          <th>Mode</th>
          <th>Statut</th>
          <th>Paiement</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($reservations)): ?>
        <tr><td colspan="10" class="table-empty">Aucune réservation trouvée.</td></tr>
        <?php else: ?>
        <?php foreach ($reservations as $r): ?>
        <tr>
          <td>
            <a href="<?= BASE_URL ?>/admin/reservations/voir/<?= $r['id'] ?>"
               class="code-link">
              <?= Security::e($r['code_reservation']) ?>
            </a>
          </td>
          <td>
            <div><?= Security::e(mb_substr($r['nom_complet'], 0, 22)) ?></div>
            <small class="text-muted"><?= Security::e(mb_substr($r['email'], 0, 22)) ?></small>
          </td>
          <td>
            <div><?= Security::e(mb_substr($r['spectacle_titre'], 0, 22)) ?></div>
            <small class="text-muted"><?= date('d/m/Y', strtotime($r['spectacle_date'])) ?></small>
          </td>
          <td class="text-center">
            <span class="badge-count"><?= (int)$r['nb_total_billets'] ?></span>
            <small class="text-muted d-block">
              <?php
                $parts = [];
                if ($r['nb_adultes'] > 0) $parts[] = $r['nb_adultes'].'A';
                if ($r['nb_enfants'] > 0) $parts[] = $r['nb_enfants'].'E';
                echo implode('+', $parts);
              ?>
            </small>
          </td>
          <td class="font-mono"><?= CodeGenerator::formatMontant((float)$r['montant_total']) ?></td>
          <td>
            <span class="badge-mode badge-mode--<?= $r['mode_reservation'] ?>">
              <?= $r['mode_reservation'] === 'en_ligne' ? '🌐 En ligne' : '🏢 Sur place' ?>
            </span>
          </td>
          <td>
            <span class="badge-statut badge-statut--<?= $r['statut'] ?>">
              <?= ucfirst($r['statut']) ?>
            </span>
          </td>
          <td>
            <span class="badge-paiement badge-paiement--<?= $r['statut_paiement'] ?>">
              <?= ucfirst($r['statut_paiement']) ?>
            </span>
          </td>
          <td>
            <small><?= date('d/m/Y H:i', strtotime($r['date_reservation'])) ?></small>
          </td>
          <td>
            <div class="table-actions">
              <a href="<?= BASE_URL ?>/admin/reservations/voir/<?= $r['id'] ?>"
                 class="btn-icon btn-icon--view" title="Voir">
                <i class="bi bi-eye-fill"></i>
              </a>
              <a href="<?= BASE_URL ?>/admin/reservations/imprimer/<?= $r['id'] ?>"
                 class="btn-icon btn-icon--print" title="Imprimer" target="_blank">
                <i class="bi bi-printer-fill"></i>
              </a>
              <?php if ($r['statut'] !== 'annulee'): ?>
              <form method="POST"
                    action="<?= BASE_URL ?>/admin/reservations/annuler/<?= $r['id'] ?>"
                    onsubmit="return confirm('Annuler cette réservation ?')">
                <?= Security::csrfField() ?>
                <button type="submit" class="btn-icon btn-icon--delete" title="Annuler">
                  <i class="bi bi-x-circle-fill"></i>
                </button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

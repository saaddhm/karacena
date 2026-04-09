<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Spectacles</h1>
    <p class="admin-page-sub"><?= count($spectacles) ?> spectacle(s) au total</p>
  </div>
  <a href="<?= BASE_URL ?>/admin/spectacles/creer" class="btn-admin-primary">
    <i class="bi bi-plus-lg"></i> Nouveau spectacle
  </a>
</div>

<!-- ── MESSAGES ──────────────────────────────────────────── -->
<?php if (!empty($success)): ?>
<div class="admin-alert admin-alert--success">
  <i class="bi bi-check-circle-fill"></i> <?= Security::e($success) ?>
</div>
<?php endif; ?>
<?php if (!empty($error)): ?>
<div class="admin-alert admin-alert--error">
  <i class="bi bi-exclamation-triangle-fill"></i> <?= Security::e($error) ?>
</div>
<?php endif; ?>

<!-- ── TABLE DES SPECTACLES ──────────────────────────────── -->
<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table admin-table--hover">
      <thead>
        <tr>
          <th style="width:50px">#</th>
          <th>Affiche</th>
          <th>Titre</th>
          <th>Date & Heure</th>
          <th>Lieu</th>
          <th>Places</th>
          <th>Tarifs</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($spectacles)): ?>
        <tr><td colspan="9" class="table-empty">Aucun spectacle créé.</td></tr>
        <?php else: ?>
        <?php foreach ($spectacles as $s): ?>
        <tr>
          <td class="text-muted"><?= $s['id'] ?></td>

          <td>
            <?php
              $img = $s['image'] && $s['image'] !== 'default.jpg'
                ? UPLOADS_URL . '/spectacles/' . Security::e($s['image'])
                : BASE_URL . '/assets/images/spectacle-default.jpg';
            ?>
            <img src="<?= $img ?>" alt="" class="table-thumbnail" width="50" height="50">
          </td>

          <td>
            <strong><?= Security::e($s['titre']) ?></strong>
            <?php if (!empty($s['categorie_nom'])): ?>
            <br><small class="text-muted"><?= Security::e($s['categorie_nom']) ?></small>
            <?php endif; ?>
            <?php if ($s['en_vedette']): ?>
            <span class="badge-star" title="En vedette">★</span>
            <?php endif; ?>
          </td>

          <td>
            <?= date('d/m/Y', strtotime($s['date'])) ?><br>
            <small><?= CodeGenerator::formatHeure($s['heure']) ?></small>
          </td>

          <td><?= Security::e(mb_substr($s['lieu'], 0, 30)) ?></td>

          <td>
            <div class="places-mini">
              <?php
                $pDisp  = (int)$s['places_disponibles'];
                $pTotal = (int)$s['nombre_places'];
                $pVendu = $pTotal - $pDisp;
                $pct    = $pTotal > 0 ? round($pVendu / $pTotal * 100) : 0;
              ?>
              <div class="places-bar places-bar--mini">
                <div class="places-fill
                  <?= $pct >= 90 ? 'places-fill--danger' : ($pct >= 60 ? 'places-fill--warn' : '') ?>"
                  style="width:<?= $pct ?>%"></div>
              </div>
              <small><?= $pDisp ?>/<?= $pTotal ?> dispo</small>
            </div>
          </td>

          <td>
            <small>
              A: <?= CodeGenerator::formatMontant((float)$s['prix_adulte']) ?><br>
              E: <?= CodeGenerator::formatMontant((float)$s['prix_enfant']) ?>
            </small>
          </td>

          <td>
            <span class="badge-statut badge-statut--<?= $s['statut'] ?>">
              <?= $s['statut'] ?>
            </span>
          </td>

          <td>
            <div class="table-actions">
              <!-- Modifier -->
              <a href="<?= BASE_URL ?>/admin/spectacles/modifier/<?= $s['id'] ?>"
                 class="btn-icon btn-icon--edit" title="Modifier">
                <i class="bi bi-pencil-fill"></i>
              </a>

              <!-- Changement rapide de statut -->
              <div class="dropdown-statut">
                <button class="btn-icon btn-icon--statut" title="Changer le statut">
                  <i class="bi bi-toggles"></i>
                </button>
                <div class="dropdown-menu-statut">
                  <?php foreach (['actif', 'inactif', 'complet'] as $st): ?>
                  <?php if ($st !== $s['statut']): ?>
                  <form method="POST"
                        action="<?= BASE_URL ?>/admin/spectacles/statut/<?= $s['id'] ?>"
                        style="display:inline">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="statut" value="<?= $st ?>">
                    <button type="submit" class="dropdown-item">→ <?= $st ?></button>
                  </form>
                  <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- Supprimer -->
              <form method="POST"
                    action="<?= BASE_URL ?>/admin/spectacles/supprimer/<?= $s['id'] ?>"
                    onsubmit="return confirm('Supprimer définitivement ce spectacle ?')">
                <?= Security::csrfField() ?>
                <button type="submit" class="btn-icon btn-icon--delete" title="Supprimer">
                  <i class="bi bi-trash3-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Réservation</h1>
    <p class="admin-page-sub"><?= Security::e($reservation['code_reservation']) ?></p>
  </div>
  <div class="header-btns">
    <a href="<?= BASE_URL ?>/admin/reservations/imprimer/<?= $reservation['id'] ?>"
       class="btn-admin-primary" target="_blank">
      <i class="bi bi-printer-fill"></i> Imprimer ticket
    </a>
    <a href="<?= BASE_URL ?>/admin/reservations" class="btn-admin-secondary">
      <i class="bi bi-arrow-left"></i> Retour
    </a>
  </div>
</div>

<?php if (!empty($success)): ?>
<div class="admin-alert admin-alert--success">
  <i class="bi bi-check-circle-fill"></i> <?= Security::e($success) ?>
</div>
<?php endif; ?>

<div class="admin-detail-grid">

  <!-- ── INFORMATIONS PRINCIPALES ─────────────────────── -->
  <div class="detail-main">

    <!-- Infos réservation -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Détails de la réservation</h2>
        <div class="badges-row">
          <span class="badge-statut badge-statut--<?= $reservation['statut'] ?>">
            <?= ucfirst($reservation['statut']) ?>
          </span>
          <span class="badge-paiement badge-paiement--<?= $reservation['statut_paiement'] ?>">
            <?= ucfirst($reservation['statut_paiement']) ?>
          </span>
          <span class="badge-mode badge-mode--<?= $reservation['mode_reservation'] ?>">
            <?= $reservation['mode_reservation'] === 'en_ligne' ? '🌐 En ligne' : '🏢 Sur place' ?>
          </span>
        </div>
      </div>

      <div class="detail-grid-2">
        <div class="detail-item">
          <span class="detail-label">Code réservation</span>
          <strong class="detail-value font-mono"><?= Security::e($reservation['code_reservation']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Date de réservation</span>
          <strong class="detail-value"><?= date('d/m/Y à H:i', strtotime($reservation['date_reservation'])) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Nom complet</span>
          <strong class="detail-value"><?= Security::e($reservation['nom_complet']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Email</span>
          <strong class="detail-value"><?= Security::e($reservation['email']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Téléphone</span>
          <strong class="detail-value"><?= Security::e($reservation['telephone'] ?? 'Non renseigné') ?></strong>
        </div>
        <?php if (!empty($reservation['notes'])): ?>
        <div class="detail-item detail-item--full">
          <span class="detail-label">Notes</span>
          <strong class="detail-value"><?= Security::e($reservation['notes']) ?></strong>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Infos spectacle -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Spectacle réservé</h2>
      </div>
      <div class="detail-grid-2">
        <div class="detail-item">
          <span class="detail-label">Titre</span>
          <strong class="detail-value"><?= Security::e($reservation['spectacle_titre']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Date</span>
          <strong class="detail-value"><?= CodeGenerator::formatDate($reservation['spectacle_date']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Heure</span>
          <strong class="detail-value"><?= CodeGenerator::formatHeure($reservation['spectacle_heure']) ?></strong>
        </div>
        <div class="detail-item">
          <span class="detail-label">Lieu</span>
          <strong class="detail-value"><?= Security::e($reservation['spectacle_lieu']) ?></strong>
        </div>
      </div>
    </div>

    <!-- Billets et montant -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Billets & Facturation</h2>
      </div>
      <table class="admin-table">
        <thead>
          <tr><th>Type</th><th>Qté</th><th>Prix unit.</th><th>Sous-total</th></tr>
        </thead>
        <tbody>
          <?php if ((int)$reservation['nb_adultes'] > 0): ?>
          <tr>
            <td>Adulte</td>
            <td><?= (int)$reservation['nb_adultes'] ?></td>
            <td><?= CodeGenerator::formatMontant((float)$reservation['prix_adulte']) ?></td>
            <td><?= CodeGenerator::formatMontant((int)$reservation['nb_adultes'] * (float)$reservation['prix_adulte']) ?></td>
          </tr>
          <?php endif; ?>
          <?php if ((int)$reservation['nb_enfants'] > 0): ?>
          <tr>
            <td>Enfant</td>
            <td><?= (int)$reservation['nb_enfants'] ?></td>
            <td><?= CodeGenerator::formatMontant((float)$reservation['prix_enfant']) ?></td>
            <td><?= CodeGenerator::formatMontant((int)$reservation['nb_enfants'] * (float)$reservation['prix_enfant']) ?></td>
          </tr>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3"><strong>TOTAL</strong></td>
            <td><strong class="text-gold"><?= CodeGenerator::formatMontant((float)$reservation['montant_total']) ?></strong></td>
          </tr>
        </tfoot>
      </table>
    </div>

  </div>

  <!-- ── COLONNE ACTIONS ────────────────────────────────── -->
  <div class="detail-side">

    <!-- QR Code & Ticket -->
    <?php if (!empty($ticket)): ?>
    <div class="admin-card admin-card--qr">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Ticket</h2>
      </div>
      <div class="qr-center">
        <?php if ($qrUrl): ?>
        <img src="<?= Security::e($qrUrl) ?>" alt="QR Code" class="admin-qr-img">
        <?php endif; ?>
        <div class="ticket-code-display"><?= Security::e($ticket['code_ticket']) ?></div>
      </div>
      <a href="<?= BASE_URL ?>/admin/reservations/imprimer/<?= $reservation['id'] ?>"
         class="btn-admin-primary btn-admin-primary--full" target="_blank">
        <i class="bi bi-printer-fill"></i> Imprimer
      </a>
    </div>
    <?php endif; ?>

    <!-- Changer le statut -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Statut réservation</h2>
      </div>
      <form method="POST"
            action="<?= BASE_URL ?>/admin/reservations/statut/<?= $reservation['id'] ?>">
        <?= Security::csrfField() ?>
        <div class="form-group">
          <select name="statut" class="form-input form-select">
            <?php foreach (['en_attente', 'confirmee', 'annulee'] as $st): ?>
            <option value="<?= $st ?>" <?= $reservation['statut'] === $st ? 'selected' : '' ?>>
              <?= ucfirst($st) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn-admin-secondary btn-admin-secondary--full">
          Mettre à jour le statut
        </button>
      </form>
    </div>

    <!-- Changer le paiement -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Statut paiement</h2>
      </div>
      <form method="POST"
            action="<?= BASE_URL ?>/admin/reservations/paiement/<?= $reservation['id'] ?>">
        <?= Security::csrfField() ?>
        <div class="form-group">
          <select name="statut_paiement" class="form-input form-select">
            <?php foreach (['non_paye', 'paye', 'rembourse'] as $sp): ?>
            <option value="<?= $sp ?>" <?= $reservation['statut_paiement'] === $sp ? 'selected' : '' ?>>
              <?= ucfirst($sp) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn-admin-secondary btn-admin-secondary--full">
          Mettre à jour
        </button>
      </form>
    </div>

    <!-- Annuler -->
    <?php if ($reservation['statut'] !== 'annulee'): ?>
    <div class="admin-card">
      <form method="POST"
            action="<?= BASE_URL ?>/admin/reservations/annuler/<?= $reservation['id'] ?>"
            onsubmit="return confirm('Annuler cette réservation ? Les places seront restituées.')">
        <?= Security::csrfField() ?>
        <button type="submit" class="btn-admin-danger btn-admin-danger--full">
          <i class="bi bi-x-circle-fill"></i> Annuler cette réservation
        </button>
      </form>
    </div>
    <?php endif; ?>

  </div>

</div>

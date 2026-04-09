<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Vente sur place</h1>
    <p class="admin-page-sub">Créez une réservation au guichet et imprimez le ticket immédiatement.</p>
  </div>
  <a href="<?= BASE_URL ?>/admin/reservations" class="btn-admin-secondary">
    <i class="bi bi-arrow-left"></i> Retour
  </a>
</div>

<?php if (!empty($errors['global'])): ?>
<div class="admin-alert admin-alert--error">
  <i class="bi bi-exclamation-triangle-fill"></i> <?= Security::e($errors['global']) ?>
</div>
<?php endif; ?>

<div class="admin-form-grid">

  <div class="admin-form-main">
    <div class="admin-card">
      <form method="POST" action="<?= BASE_URL ?>/admin/reservations/creer"
            class="admin-form" novalidate>
        <?= $csrfField ?>

        <!-- Spectacle -->
        <div class="form-group <?= !empty($errors['spectacle_id']) ? 'has-error' : '' ?>">
          <label class="form-label">Spectacle *</label>
          <select name="spectacle_id" id="spectacle-select" class="form-input form-select" required>
            <option value="">– Sélectionner un spectacle –</option>
            <?php foreach ($spectacles as $s): ?>
            <option value="<?= $s['id'] ?>"
              data-adulte="<?= (float)$s['prix_adulte'] ?>"
              data-enfant="<?= (float)$s['prix_enfant'] ?>"
              data-dispo="<?= (int)$s['places_disponibles'] ?>"
              <?= (int)($old['spectacle_id'] ?? 0) === (int)$s['id'] ? 'selected' : '' ?>>
              <?= Security::e($s['titre']) ?> –
              <?= date('d/m/Y', strtotime($s['date'])) ?> à
              <?= CodeGenerator::formatHeure($s['heure']) ?>
              (<?= $s['places_disponibles'] ?> places)
            </option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($errors['spectacle_id'])): ?>
          <span class="form-error"><?= Security::e($errors['spectacle_id']) ?></span>
          <?php endif; ?>
        </div>

        <!-- Infos places -->
        <div class="dispo-info" id="dispo-info" style="display:none">
          <i class="bi bi-people-fill"></i>
          <span id="dispo-text"></span>
        </div>

        <!-- Client -->
        <div class="form-row form-row--2">
          <div class="form-group <?= !empty($errors['nom_complet']) ? 'has-error' : '' ?>">
            <label class="form-label">Nom complet *</label>
            <input type="text" name="nom_complet" class="form-input"
                   value="<?= Security::e($old['nom_complet'] ?? '') ?>"
                   placeholder="Nom du client" required>
            <?php if (!empty($errors['nom_complet'])): ?>
            <span class="form-error"><?= Security::e($errors['nom_complet']) ?></span>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label">Téléphone</label>
            <input type="tel" name="telephone" class="form-input"
                   value="<?= Security::e($old['telephone'] ?? '') ?>"
                   placeholder="+212 6 XX XX XX XX">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-input"
                 value="<?= Security::e($old['email'] ?? '') ?>"
                 placeholder="client@email.com (optionnel)">
          <?php if (!empty($errors['email'])): ?>
          <span class="form-error"><?= Security::e($errors['email']) ?></span>
          <?php endif; ?>
        </div>

        <!-- Billets -->
        <?php if (!empty($errors['billets'])): ?>
        <div class="admin-alert admin-alert--error admin-alert--sm">
          <?= Security::e($errors['billets']) ?>
        </div>
        <?php endif; ?>

        <div class="form-row form-row--2">
          <div class="form-group">
            <label class="form-label">
              Billets adulte
              <span class="tarif-hint" id="hint-adulte"></span>
            </label>
            <div class="qty-input">
              <button type="button" class="qty-btn qty-btn--minus" data-target="nb_adultes">−</button>
              <input type="number" id="nb_adultes" name="nb_adultes"
                     class="form-input qty-field"
                     value="<?= (int)($old['nb_adultes'] ?? 1) ?>"
                     min="0" max="50">
              <button type="button" class="qty-btn qty-btn--plus" data-target="nb_adultes">+</button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">
              Billets enfant
              <span class="tarif-hint" id="hint-enfant"></span>
            </label>
            <div class="qty-input">
              <button type="button" class="qty-btn qty-btn--minus" data-target="nb_enfants">−</button>
              <input type="number" id="nb_enfants" name="nb_enfants"
                     class="form-input qty-field"
                     value="<?= (int)($old['nb_enfants'] ?? 0) ?>"
                     min="0" max="50">
              <button type="button" class="qty-btn qty-btn--plus" data-target="nb_enfants">+</button>
            </div>
          </div>
        </div>

        <!-- Paiement -->
        <div class="form-row form-row--2">
          <div class="form-group">
            <label class="form-label">Statut paiement</label>
            <select name="statut_paiement" class="form-input form-select">
              <option value="non_paye" <?= ($old['statut_paiement'] ?? '') === 'non_paye' ? 'selected' : '' ?>>Non payé</option>
              <option value="paye"     <?= ($old['statut_paiement'] ?? '') === 'paye'     ? 'selected' : '' ?>>Payé</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Montant estimé</label>
            <div class="form-input form-input--readonly" id="montant-display">0,00 DH</div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Notes</label>
          <textarea name="notes" class="form-input form-textarea" rows="2"
                    placeholder="Notes internes..."><?= Security::e($old['notes'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-admin-primary btn-admin-primary--full">
          <i class="bi bi-printer-fill"></i>
          Valider et imprimer le ticket
        </button>

      </form>
    </div>
  </div>

  <!-- Sidebar info -->
  <div class="admin-form-side">
    <div class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Guide guichet</h2>
      </div>
      <ul class="guide-list">
        <li><i class="bi bi-1-circle-fill"></i> Sélectionnez le spectacle</li>
        <li><i class="bi bi-2-circle-fill"></i> Saisissez les infos du client</li>
        <li><i class="bi bi-3-circle-fill"></i> Choisissez le nombre de billets</li>
        <li><i class="bi bi-4-circle-fill"></i> Validez → le ticket s'imprime automatiquement</li>
      </ul>
      <div class="guide-note">
        <i class="bi bi-info-circle-fill"></i>
        Les places sont décomptées immédiatement à la validation.
      </div>
    </div>
  </div>

</div>

<script>
(function() {
  const sel     = document.getElementById('spectacle-select');
  const nA      = document.getElementById('nb_adultes');
  const nE      = document.getElementById('nb_enfants');
  const dispoEl = document.getElementById('dispo-info');
  const dispoTx = document.getElementById('dispo-text');
  const montant = document.getElementById('montant-display');
  const hA      = document.getElementById('hint-adulte');
  const hE      = document.getElementById('hint-enfant');

  function fmt(n) { return n.toFixed(2).replace('.',',') + ' DH'; }

  function update() {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) { dispoEl.style.display='none'; return; }

    const pA   = parseFloat(opt.dataset.adulte) || 0;
    const pE   = parseFloat(opt.dataset.enfant) || 0;
    const dispo= parseInt(opt.dataset.dispo) || 0;

    hA.textContent = pA > 0 ? '(' + fmt(pA) + ')' : '';
    hE.textContent = pE > 0 ? '(' + fmt(pE) + ')' : '';

    dispoEl.style.display = '';
    dispoTx.textContent   = dispo + ' place(s) disponible(s)';

    const na = parseInt(nA.value) || 0;
    const ne = parseInt(nE.value) || 0;
    const total = na * pA + ne * pE;
    montant.textContent = fmt(total);
  }

  sel.addEventListener('change', update);
  nA.addEventListener('input', update);
  nE.addEventListener('input', update);

  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const inp = document.getElementById(this.dataset.target);
      const d   = this.classList.contains('qty-btn--plus') ? 1 : -1;
      inp.value = Math.max(0, parseInt(inp.value || 0) + d);
      update();
    });
  });

  update();
})();
</script>

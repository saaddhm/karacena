<?php
$old = $old ?? [];
$errors = $errors ?? [];
?>

<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<section class="page-hero page-hero--reservation">
  <div class="page-hero-content">
    <div class="section-ornament" aria-hidden="true">✦</div>
    <h1 class="page-hero-title">Réservation</h1>
    <p class="page-hero-subtitle"><?= Security::e($spectacle['titre'] ?? '') ?></p>
  </div>
</section>

<section class="section">
  <div class="section-container">
    <div class="reservation-layout">

      <!-- ── FORMULAIRE ──────────────────────────────────── -->
      <div class="reservation-form-wrap">

        <?php if (!empty($errors['global'])): ?>
        <div class="alert alert--error" role="alert">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <?= Security::e($errors['global']) ?>
        </div>
        <?php endif; ?>

        <form
          method="POST"
          action="<?= BASE_URL ?>/reservation/store"
          class="reservation-form"
          id="reservation-form"
          novalidate
        >
          <?= $csrfField ?>
          <input type="hidden" name="spectacle_id" value="<?= $spectacle['id'] ?? '' ?>">

          <!-- Section : vos coordonnées -->
          <fieldset class="form-fieldset">
            <legend class="fieldset-legend">
              <span class="ornament">✦</span> Vos coordonnées
            </legend>

            <div class="form-row">
              <div class="form-group <?= !empty($errors['nom_complet']) ? 'has-error' : '' ?>">
                <label for="nom_complet" class="form-label">
                  Nom complet <span class="required" aria-hidden="true">*</span>
                </label>
                <input
                  type="text"
                  id="nom_complet"
                  name="nom_complet"
                  class="form-input"
                  value="<?= Security::e($old['nom_complet'] ?? '') ?>"
                  placeholder="Votre nom et prénom"
                  required
                  autocomplete="name"
                >
                <?php if (!empty($errors['nom_complet'])): ?>
                <span class="form-error" role="alert"><?= Security::e($errors['nom_complet']) ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="form-row form-row--2">
              <div class="form-group <?= !empty($errors['email']) ? 'has-error' : '' ?>">
                <label for="email" class="form-label">
                  Email <span class="required" aria-hidden="true">*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  class="form-input"
                  value="<?= Security::e($old['email'] ?? '') ?>"
                  placeholder="votre@email.com"
                  required
                  autocomplete="email"
                >
                <?php if (!empty($errors['email'])): ?>
                <span class="form-error" role="alert"><?= Security::e($errors['email']) ?></span>
                <?php endif; ?>
              </div>

              <div class="form-group <?= !empty($errors['telephone']) ? 'has-error' : '' ?>">
                <label for="telephone" class="form-label">Téléphone</label>
                <input
                  type="tel"
                  id="telephone"
                  name="telephone"
                  class="form-input"
                  value="<?= Security::e($old['telephone'] ?? '') ?>"
                  placeholder="+212 6 XX XX XX XX"
                  autocomplete="tel"
                >
                <?php if (!empty($errors['telephone'])): ?>
                <span class="form-error" role="alert"><?= Security::e($errors['telephone']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </fieldset>

          <!-- Section : billets -->
          <fieldset class="form-fieldset">
            <legend class="fieldset-legend">
              <span class="ornament">✦</span> Vos billets
            </legend>

            <?php if (!empty($errors['billets'])): ?>
            <div class="alert alert--error alert--sm">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <?= Security::e($errors['billets']) ?>
            </div>
            <?php endif; ?>

            <div class="form-row form-row--2">
              <div class="form-group">
                <label for="nb_adultes" class="form-label">
                  Billets adulte
                  <span class="tarif-hint">
                    (<?= CodeGenerator::formatMontant((float) ($spectacle['prix_adulte'] ?? 0)) ?>)
                  </span>
                </label>
                <div class="qty-input">
                  <button type="button" class="qty-btn qty-btn--minus"
                          data-target="nb_adultes" aria-label="Diminuer">−</button>
                  <input
                    type="number"
                    id="nb_adultes"
                    name="nb_adultes"
                    class="form-input qty-field"
                    value="<?= (int)($old['nb_adultes'] ?? 1) ?>"
                    min="0"
                    max="<?= MAX_TICKETS_PAR_RESERVATION ?>"
                    data-price="<?= (float)($spectacle['prix_adulte'] ?? 0) ?>"
                    inputmode="numeric"
                  >
                  <button type="button" class="qty-btn qty-btn--plus"
                          data-target="nb_adultes" aria-label="Augmenter">+</button>
                </div>
              </div>

              <div class="form-group">
                <label for="nb_enfants" class="form-label">
                  Billets enfant
                  <?php if (!empty($spectacle['age_minimum_enfant'])): ?>
                  <span class="tarif-hint">
                    (<?= $spectacle['age_minimum_enfant'] ?>–<?= $spectacle['age_maximum_enfant'] ?> ans ·
                    <?= CodeGenerator::formatMontant((float)($spectacle['prix_enfant'] ?? 0)) ?>)
                  </span>
                  <?php endif; ?>
                </label>
                <div class="qty-input">
                  <button type="button" class="qty-btn qty-btn--minus"
                          data-target="nb_enfants" aria-label="Diminuer">−</button>
                  <input
                    type="number"
                    id="nb_enfants"
                    name="nb_enfants"
                    class="form-input qty-field"
                    value="<?= (int)($old['nb_enfants'] ?? 0) ?>"
                    min="0"
                    max="<?= MAX_TICKETS_PAR_RESERVATION ?>"
                    data-price="<?= (float)($spectacle['prix_enfant'] ?? 0) ?>"
                    inputmode="numeric"
                  >
                  <button type="button" class="qty-btn qty-btn--plus"
                          data-target="nb_enfants" aria-label="Augmenter">+</button>
                </div>
              </div>
            </div>

            <!-- Notes optionnelles -->
            <div class="form-group">
              <label for="notes" class="form-label">Notes (optionnel)</label>
              <textarea
                id="notes"
                name="notes"
                class="form-input form-textarea"
                rows="2"
                placeholder="Accessibilité, demande particulière..."
              ><?= Security::e($old['notes'] ?? '') ?></textarea>
            </div>
          </fieldset>

          <!-- Récapitulatif du montant -->
          <div class="order-summary" id="order-summary">
            <h3 class="summary-title">Récapitulatif</h3>
            <div class="summary-lines" id="summary-lines">
              <div class="summary-line" id="line-adulte" style="display:none">
                <span id="label-adulte">0× Adulte</span>
                <span id="price-adulte">0,00 DH</span>
              </div>
              <div class="summary-line" id="line-enfant" style="display:none">
                <span id="label-enfant">0× Enfant</span>
                <span id="price-enfant">0,00 DH</span>
              </div>
            </div>
            <div class="summary-total">
              <span>Total</span>
              <span id="total-amount" class="total-price">0,00 DH</span>
            </div>
            <div class="summary-places">
              <i class="bi bi-people-fill"></i>
              <span id="summary-nb-billets">0</span> billet(s) ·
              <span id="summary-places-dispo">
                <?= (int)($spectacle['places_disponibles'] ?? 0) ?> place(s) disponible(s)
              </span>
            </div>
          </div>

          <button type="submit" class="btn btn-submit-reservation" id="submit-btn">
            <i class="bi bi-lock-fill"></i>
            Confirmer ma réservation
          </button>

          <p class="form-disclaimer">
            <i class="bi bi-shield-check-fill"></i>
            Vos données sont protégées. Aucun paiement en ligne n'est requis pour confirmer.
          </p>
        </form>
      </div>

      <!-- ── SIDEBAR SPECTACLE ───────────────────────────── -->
      <?php if ($spectacle): ?>
      <aside class="reservation-spectacle-info">
        <?php
          $img = $spectacle['image'] && $spectacle['image'] !== 'default.jpg'
            ? UPLOADS_URL . '/spectacles/' . Security::e($spectacle['image'])
            : BASE_URL . '/assets/images/spectacle-default.jpg';
        ?>
        <div class="res-spe-card">
          <img src="<?= $img ?>" alt="<?= Security::e($spectacle['titre']) ?>" class="res-spe-img">
          <div class="res-spe-body">
            <h3><?= Security::e($spectacle['titre']) ?></h3>
            <ul class="res-spe-meta">
              <li><i class="bi bi-calendar3"></i> <?= CodeGenerator::formatDate($spectacle['date']) ?></li>
              <li><i class="bi bi-clock"></i> <?= CodeGenerator::formatHeure($spectacle['heure']) ?></li>
              <li><i class="bi bi-geo-alt"></i> <?= Security::e($spectacle['lieu']) ?></li>
              <li>
                <i class="bi bi-people"></i>
                <?= (int)$spectacle['places_disponibles'] ?> place(s) disponible(s)
              </li>
            </ul>
          </div>
        </div>
      </aside>
      <?php endif; ?>

    </div>
  </div>
</section>

<script>
(function() {
  const prixAdulte = <?= (float)($spectacle['prix_adulte'] ?? 0) ?>;
  const prixEnfant = <?= (float)($spectacle['prix_enfant'] ?? 0) ?>;
  const maxPlaces  = <?= (int)($spectacle['places_disponibles'] ?? 0) ?>;

  function fmt(n) {
    return n.toFixed(2).replace('.', ',') + ' DH';
  }

  function update() {
    const nA = Math.max(0, parseInt(document.getElementById('nb_adultes').value) || 0);
    const nE = Math.max(0, parseInt(document.getElementById('nb_enfants').value) || 0);
    const total = nA * prixAdulte + nE * prixEnfant;

    // Lignes adulte
    const lineA = document.getElementById('line-adulte');
    if (nA > 0) {
      document.getElementById('label-adulte').textContent = nA + '× Adulte';
      document.getElementById('price-adulte').textContent = fmt(nA * prixAdulte);
      lineA.style.display = '';
    } else { lineA.style.display = 'none'; }

    // Lignes enfant
    const lineE = document.getElementById('line-enfant');
    if (nE > 0) {
      document.getElementById('label-enfant').textContent = nE + '× Enfant';
      document.getElementById('price-enfant').textContent = fmt(nE * prixEnfant);
      lineE.style.display = '';
    } else { lineE.style.display = 'none'; }

    document.getElementById('total-amount').textContent = fmt(total);
    document.getElementById('summary-nb-billets').textContent = nA + nE;

    // Validation
    const btn = document.getElementById('submit-btn');
    const ok  = (nA + nE > 0) && (nA + nE <= maxPlaces);
    btn.disabled = !ok;
    btn.style.opacity = ok ? '1' : '0.5';
  }

  // Boutons +/-
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const input = document.getElementById(this.dataset.target);
      const delta = this.classList.contains('qty-btn--plus') ? 1 : -1;
      const val   = Math.max(0, Math.min(parseInt(input.value || 0) + delta, <?= MAX_TICKETS_PAR_RESERVATION ?>));
      input.value = val;
      update();
    });
  });

  document.querySelectorAll('.qty-field').forEach(f => f.addEventListener('input', update));

  update();
})();
</script>

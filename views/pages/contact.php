<section class="page-hero">
  <div class="page-hero-content">
    <div class="section-ornament" aria-hidden="true">✦</div>
    <h1 class="page-hero-title">Contact</h1>
    <p class="page-hero-subtitle">Une question ? Nous sommes là.</p>
  </div>
</section>

<section class="section">
  <div class="section-container">
    <div class="contact-layout">

      <!-- Formulaire -->
      <div class="contact-form-wrap">

        <?php if (!empty($success)): ?>
        <div class="flash flash--success">
          <i class="bi bi-check-circle-fill"></i>
          <?= Security::e($success) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/contact/envoyer"
              class="reservation-form" novalidate>
          <?= $csrfField ?>

          <div class="form-row form-row--2">
            <div class="form-group <?= !empty($errors['nom']) ? 'has-error' : '' ?>">
              <label class="form-label">Nom complet *</label>
              <input type="text" name="nom" class="form-input"
                     value="<?= Security::e($old['nom'] ?? '') ?>"
                     placeholder="Votre nom" required>
              <?php if (!empty($errors['nom'])): ?>
              <span class="form-error"><?= Security::e($errors['nom']) ?></span>
              <?php endif; ?>
            </div>

            <div class="form-group <?= !empty($errors['email']) ? 'has-error' : '' ?>">
              <label class="form-label">Email *</label>
              <input type="email" name="email" class="form-input"
                     value="<?= Security::e($old['email'] ?? '') ?>"
                     placeholder="votre@email.com" required>
              <?php if (!empty($errors['email'])): ?>
              <span class="form-error"><?= Security::e($errors['email']) ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="form-group <?= !empty($errors['sujet']) ? 'has-error' : '' ?>">
            <label class="form-label">Sujet *</label>
            <input type="text" name="sujet" class="form-input"
                   value="<?= Security::e($old['sujet'] ?? '') ?>"
                   placeholder="Objet de votre message" required>
            <?php if (!empty($errors['sujet'])): ?>
            <span class="form-error"><?= Security::e($errors['sujet']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= !empty($errors['message']) ? 'has-error' : '' ?>">
            <label class="form-label">Message *</label>
            <textarea name="message" class="form-input form-textarea" rows="6"
                      placeholder="Votre message..." required
            ><?= Security::e($old['message'] ?? '') ?></textarea>
            <?php if (!empty($errors['message'])): ?>
            <span class="form-error"><?= Security::e($errors['message']) ?></span>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn btn-submit-reservation">
            <i class="bi bi-send-fill"></i> Envoyer le message
          </button>
        </form>
      </div>

      <!-- Infos de contact -->
      <div class="contact-info-wrap">
        <h2 class="section-title" style="font-size:1.4rem; text-align:left; margin-bottom:1.5rem">
          Nos coordonnées
        </h2>

        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <strong>Email</strong>
            <p>contact@karacena.ma</p>
          </div>
        </div>

        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <strong>Téléphone</strong>
            <p>+212 5 22 XX XX XX<br>Lun–Ven, 9h–18h</p>
          </div>
        </div>

        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <strong>Adresse</strong>
            <p>Bureau du Festival Karacena<br>
               Avenue de l'Art, Casablanca 20000<br>
               Maroc</p>
          </div>
        </div>

        <div class="contact-info-card">
          <div class="contact-info-icon"><i class="bi bi-calendar3"></i></div>
          <div>
            <strong>Dates du festival</strong>
            <p>15 – 20 Juillet 2026</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

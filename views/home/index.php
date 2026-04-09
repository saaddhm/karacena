<?php
// helpers disponibles via extract() dans Controller::render()
use function Security\e;
?>

<!-- ══════════════════════════════════════════════════════════
     HERO – Section principale
══════════════════════════════════════════════════════════ -->
<section class="hero" id="hero" aria-label="Présentation du festival">

  <!-- Rideau décoratif -->
  <div class="hero-curtain hero-curtain--left"  aria-hidden="true"></div>
  <div class="hero-curtain hero-curtain--right" aria-hidden="true"></div>

  <!-- Effet spotlight -->
  <div class="hero-spotlight" aria-hidden="true"></div>

  <div class="hero-content">
    <div class="hero-badge">
      <span class="badge-dot"></span>
      Édition 2026 · Maroc
    </div>

    <h1 class="hero-title">
      <span class="hero-title-main">KARACENA</span>
      <span class="hero-title-sub">Festival des Arts Vivants</span>
    </h1>

    <p class="hero-description">
      Théâtre, cirque contemporain, danse et musique.<br>
      Une célébration de la création artistique au cœur du Maroc.
    </p>

    <div class="hero-dates">
      <i class="bi bi-calendar3"></i>
      15 – 20 Juillet 2026
    </div>

    <div class="hero-actions">
      <a href="<?= BASE_URL ?>/programme" class="btn btn-primary-hero">
        <i class="bi bi-collection-play"></i>
        Découvrir le programme
      </a>
      <a href="<?= BASE_URL ?>/a-propos" class="btn btn-ghost-hero">
        En savoir plus
      </a>
    </div>
  </div>

  <!-- Scroll indicator -->
  <div class="hero-scroll" aria-hidden="true">
    <div class="scroll-line"></div>
    <span>Défiler</span>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     FLASH MESSAGES
══════════════════════════════════════════════════════════ -->
<?php if (!empty($flash_success)): ?>
  <div class="flash flash--success" role="alert">
    <i class="bi bi-check-circle-fill"></i>
    <?= Security::e($flash_success) ?>
    <button class="flash-close" aria-label="Fermer">×</button>
  </div>
<?php endif; ?>
<?php if (!empty($flash_error)): ?>
  <div class="flash flash--error" role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <?= Security::e($flash_error) ?>
    <button class="flash-close" aria-label="Fermer">×</button>
  </div>
<?php endif; ?>


<!-- ══════════════════════════════════════════════════════════
     SPECTACLES EN VEDETTE
══════════════════════════════════════════════════════════ -->
<?php if (!empty($spectaclesVedette)): ?>
<section class="section section--vedette" id="vedette">
  <div class="section-container">

    <div class="section-header">
      <div class="section-ornament" aria-hidden="true">✦ ✦ ✦</div>
      <h2 class="section-title">Spectacles en vedette</h2>
      <p class="section-subtitle">Les incontournables de cette édition</p>
    </div>

    <div class="spectacles-grid spectacles-grid--vedette">
      <?php foreach ($spectaclesVedette as $s): ?>
      <article class="spectacle-card spectacle-card--vedette">

        <!-- Image / Affiche -->
        <div class="card-image">
          <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>">
            <?php
              $img = $s['image'] && $s['image'] !== 'default.jpg'
                ? UPLOADS_URL . '/spectacles/' . Security::e($s['image'])
                : BASE_URL . '/assets/images/spectacle-default.jpg';
            ?>
            <img src="<?= $img ?>" alt="Affiche – <?= Security::e($s['titre']) ?>" loading="lazy">
          </a>

          <!-- Badge statut -->
          <?php if ($s['statut'] === 'complet'): ?>
            <span class="card-badge card-badge--complet">Complet</span>
          <?php elseif ($s['places_disponibles'] <= 20): ?>
            <span class="card-badge card-badge--limite">Dernières places</span>
          <?php endif; ?>

          <!-- Badge catégorie -->
          <?php if (!empty($s['categorie_nom'])): ?>
            <span class="card-categorie" style="--cat-color: <?= Security::e($s['categorie_couleur'] ?? '#8b0000') ?>">
              <?= Security::e($s['categorie_nom']) ?>
            </span>
          <?php endif; ?>
        </div>

        <!-- Infos -->
        <div class="card-body">
          <h3 class="card-title">
            <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>">
              <?= Security::e($s['titre']) ?>
            </a>
          </h3>

          <div class="card-meta">
            <span class="meta-item">
              <i class="bi bi-calendar3"></i>
              <?= CodeGenerator::formatDate($s['date']) ?>
            </span>
            <span class="meta-item">
              <i class="bi bi-clock"></i>
              <?= CodeGenerator::formatHeure($s['heure']) ?>
            </span>
            <span class="meta-item">
              <i class="bi bi-geo-alt"></i>
              <?= Security::e($s['lieu']) ?>
            </span>
          </div>

          <p class="card-description">
            <?= Security::e(mb_substr($s['description_courte'] ?? $s['description'], 0, 130)) ?>…
          </p>

          <div class="card-footer">
            <div class="card-prix">
              <span class="prix-label">À partir de</span>
              <span class="prix-value"><?= CodeGenerator::formatMontant((float) $s['prix_adulte']) ?></span>
            </div>

            <div class="card-places">
              <div class="places-bar">
                <?php
                  $pct = $s['nombre_places'] > 0
                    ? round(($s['nombre_places'] - $s['places_disponibles']) / $s['nombre_places'] * 100)
                    : 100;
                ?>
                <div class="places-fill" style="width: <?= $pct ?>%"></div>
              </div>
              <span class="places-text">
                <?= (int) $s['places_disponibles'] ?> place(s) restante(s)
              </span>
            </div>

            <?php if ($s['statut'] !== 'complet'): ?>
              <a href="<?= BASE_URL ?>/reservation/<?= $s['id'] ?>" class="btn btn-reserve">
                <i class="bi bi-ticket-perforated"></i> Réserver
              </a>
            <?php else: ?>
              <span class="btn btn-complet" role="status">
                <i class="bi bi-x-circle"></i> Complet
              </span>
            <?php endif; ?>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
<?php endif; ?>


<!-- ══════════════════════════════════════════════════════════
     SECTION CHIFFRES / AMBIANCE
══════════════════════════════════════════════════════════ -->
<section class="section section--dark section--chiffres" aria-label="Chiffres du festival">
  <div class="section-container">
    <div class="chiffres-grid">
      <div class="chiffre-item">
        <div class="chiffre-number" data-count="6">6</div>
        <div class="chiffre-label">Spectacles</div>
      </div>
      <div class="chiffre-item">
        <div class="chiffre-number" data-count="6">6</div>
        <div class="chiffre-label">Jours de festival</div>
      </div>
      <div class="chiffre-item">
        <div class="chiffre-number" data-count="1420">1 420</div>
        <div class="chiffre-label">Places disponibles</div>
      </div>
      <div class="chiffre-item">
        <div class="chiffre-number" data-count="5">5</div>
        <div class="chiffre-label">Villes du Maroc</div>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     PROCHAINS SPECTACLES
══════════════════════════════════════════════════════════ -->
<?php if (!empty($prochains)): ?>
<section class="section" id="prochains">
  <div class="section-container">

    <div class="section-header">
      <div class="section-ornament" aria-hidden="true">✦ ✦ ✦</div>
      <h2 class="section-title">Programme complet</h2>
      <p class="section-subtitle">Tous les spectacles de l'édition 2026</p>
    </div>

    <div class="spectacles-grid spectacles-grid--list">
      <?php foreach ($prochains as $s): ?>
      <article class="spectacle-card spectacle-card--compact">
        <div class="card-date-block">
          <span class="date-day"><?= date('d', strtotime($s['date'])) ?></span>
          <span class="date-month"><?= strtoupper(date_format(date_create($s['date']), 'M')) ?></span>
        </div>

        <div class="card-image-sm">
          <?php
            $img = $s['image'] && $s['image'] !== 'default.jpg'
              ? UPLOADS_URL . '/spectacles/' . Security::e($s['image'])
              : BASE_URL . '/assets/images/spectacle-default.jpg';
          ?>
          <img src="<?= $img ?>" alt="<?= Security::e($s['titre']) ?>" loading="lazy">
        </div>

        <div class="card-body">
          <h3 class="card-title">
            <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>">
              <?= Security::e($s['titre']) ?>
            </a>
          </h3>
          <div class="card-meta">
            <span><i class="bi bi-clock"></i> <?= CodeGenerator::formatHeure($s['heure']) ?></span>
            <span><i class="bi bi-geo-alt"></i> <?= Security::e($s['lieu']) ?></span>
            <?php if (!empty($s['duree'])): ?>
            <span><i class="bi bi-hourglass-split"></i> <?= CodeGenerator::formatDuree($s['duree']) ?></span>
            <?php endif; ?>
          </div>
        </div>

        <div class="card-actions">
          <div class="card-prix-sm">
            <?= CodeGenerator::formatMontant((float) $s['prix_adulte']) ?>
          </div>
          <?php if ($s['statut'] === 'complet'): ?>
            <span class="badge-complet">Complet</span>
          <?php else: ?>
            <a href="<?= BASE_URL ?>/reservation/<?= $s['id'] ?>" class="btn btn-reserve btn-sm">
              <i class="bi bi-ticket-perforated" aria-hidden="true"></i> Réserver
            </a>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <div class="section-cta">
      <a href="<?= BASE_URL ?>/programme" class="btn btn-outline-gold">
        <i class="bi bi-grid-3x3-gap"></i>
        Voir tout le programme
      </a>
    </div>

  </div>
</section>
<?php endif; ?>


<!-- ══════════════════════════════════════════════════════════
     SECTION COMMENT ÇA MARCHE
══════════════════════════════════════════════════════════ -->
<section class="section section--dark section--howto">
  <div class="section-container">
    <div class="section-header">
      <div class="section-ornament" aria-hidden="true">✦ ✦ ✦</div>
      <h2 class="section-title">Comment réserver ?</h2>
    </div>

    <div class="steps-grid">
      <div class="step-item">
        <div class="step-number">01</div>
        <div class="step-icon"><i class="bi bi-search"></i></div>
        <h3>Choisissez votre spectacle</h3>
        <p>Parcourez notre programme et trouvez le spectacle qui vous fait rêver.</p>
      </div>
      <div class="step-item">
        <div class="step-number">02</div>
        <div class="step-icon"><i class="bi bi-person-fill-add"></i></div>
        <h3>Renseignez vos informations</h3>
        <p>Indiquez le nombre de billets adulte et enfant, et vos coordonnées.</p>
      </div>
      <div class="step-item">
        <div class="step-number">03</div>
        <div class="step-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
        <h3>Recevez votre ticket</h3>
        <p>Votre ticket avec QR code est généré immédiatement. Imprimez-le ou présentez-le sur mobile.</p>
      </div>
      <div class="step-item">
        <div class="step-number">04</div>
        <div class="step-icon"><i class="bi bi-stars"></i></div>
        <h3>Vivez la magie</h3>
        <p>Présentez votre ticket à l'entrée et laissez-vous emporter par la magie du spectacle vivant.</p>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════════════════════
     CTA FINAL
══════════════════════════════════════════════════════════ -->
<section class="section section--cta">
  <div class="section-container text-center">
    <div class="section-ornament" aria-hidden="true">✦</div>
    <h2 class="section-title">Prêt pour l'aventure artistique ?</h2>
    <p class="section-subtitle">Des billets à partir de <strong>80 DH</strong> · Réservation 100% en ligne</p>
    <a href="<?= BASE_URL ?>/programme" class="btn btn-primary-hero btn-primary-hero--large">
      <i class="bi bi-ticket-perforated-fill"></i>
      Réserver mes places maintenant
    </a>
  </div>
</section>

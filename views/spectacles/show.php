<?php
$img = $spectacle['image'] && $spectacle['image'] !== 'default.jpg'
  ? UPLOADS_URL . '/spectacles/' . Security::e($spectacle['image'])
  : BASE_URL . '/assets/images/spectacle-default.jpg';
?>

<!-- ── EN-TÊTE DU SPECTACLE ───────────────────────────── -->
<section class="spectacle-hero" style="--hero-img: url('<?= $img ?>')">
  <div class="spectacle-hero-overlay"></div>
  <div class="spectacle-hero-content">
    <div class="section-container">

      <?php if (!empty($spectacle['categorie_nom'])): ?>
      <span class="spectacle-categorie"
            style="--cat-color: <?= Security::e($spectacle['categorie_couleur'] ?? '#8b0000') ?>">
        <?= Security::e($spectacle['categorie_nom']) ?>
      </span>
      <?php endif; ?>

      <h1 class="spectacle-hero-title"><?= Security::e($spectacle['titre']) ?></h1>

      <div class="spectacle-hero-meta">
        <span><i class="bi bi-calendar3"></i> <?= CodeGenerator::formatDate($spectacle['date']) ?></span>
        <span><i class="bi bi-clock"></i> <?= CodeGenerator::formatHeure($spectacle['heure']) ?></span>
        <?php if (!empty($spectacle['duree'])): ?>
        <span><i class="bi bi-hourglass-split"></i> <?= CodeGenerator::formatDuree($spectacle['duree']) ?></span>
        <?php endif; ?>
        <span><i class="bi bi-geo-alt-fill"></i> <?= Security::e($spectacle['lieu']) ?></span>
      </div>

      <?php if ($spectacle['statut'] === 'complet'): ?>
        <span class="hero-badge-statut hero-badge-statut--complet">
          <i class="bi bi-x-circle-fill"></i> Complet
        </span>
      <?php elseif ((int)$spectacle['places_disponibles'] <= 20): ?>
        <span class="hero-badge-statut hero-badge-statut--limite">
          <i class="bi bi-exclamation-triangle-fill"></i>
          Dernières places – <?= (int) $spectacle['places_disponibles'] ?> restante(s)
        </span>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- ── CONTENU PRINCIPAL ──────────────────────────────── -->
<section class="section spectacle-detail">
  <div class="section-container">
    <div class="spectacle-layout">

      <!-- Colonne principale : description -->
      <div class="spectacle-main">

        <div class="spectacle-description-block">
          <h2 class="block-title">
            <span class="ornament">✦</span> À propos du spectacle
          </h2>
          <div class="spectacle-description">
            <?php
              // Convertit les sauts de ligne en paragraphes
              $paragraphes = array_filter(explode("\n\n", $spectacle['description']));
              foreach ($paragraphes as $p):
            ?>
            <p><?= nl2br(Security::e($p)) ?></p>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if (!empty($spectacle['artistes'])): ?>
        <div class="spectacle-artistes-block">
          <h2 class="block-title">
            <span class="ornament">✦</span> Distribution
          </h2>
          <div class="artistes-list">
            <?php foreach (explode(',', $spectacle['artistes']) as $artiste): ?>
            <span class="artiste-tag"><?= Security::e(trim($artiste)) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

      </div>

      <!-- Sidebar : réservation -->
      <aside class="spectacle-sidebar">

        <div class="reservation-card">
          <!-- Affiche -->
          <div class="res-card-image">
            <img src="<?= $img ?>" alt="Affiche <?= Security::e($spectacle['titre']) ?>">
          </div>

          <div class="res-card-body">
            <h3 class="res-card-title">Informations</h3>

            <ul class="res-info-list">
              <li>
                <i class="bi bi-calendar3"></i>
                <div>
                  <strong>Date</strong>
                  <span><?= CodeGenerator::formatDate($spectacle['date']) ?></span>
                </div>
              </li>
              <li>
                <i class="bi bi-clock"></i>
                <div>
                  <strong>Heure</strong>
                  <span><?= CodeGenerator::formatHeure($spectacle['heure']) ?>
                    <?php if (!empty($spectacle['duree'])): ?>
                      · <?= CodeGenerator::formatDuree($spectacle['duree']) ?>
                    <?php endif; ?>
                  </span>
                </div>
              </li>
              <li>
                <i class="bi bi-geo-alt-fill"></i>
                <div>
                  <strong>Lieu</strong>
                  <span><?= Security::e($spectacle['lieu']) ?></span>
                  <?php if (!empty($spectacle['adresse'])): ?>
                  <small><?= Security::e($spectacle['adresse']) ?></small>
                  <?php endif; ?>
                </div>
              </li>
            </ul>

            <div class="tarifs-block">
              <h4>Tarifs</h4>
              <div class="tarifs-grid">
                <div class="tarif-row">
                  <span class="tarif-label">
                    <i class="bi bi-person-fill"></i> Adulte
                  </span>
                  <span class="tarif-price"><?= CodeGenerator::formatMontant((float) $spectacle['prix_adulte']) ?></span>
                </div>
                <?php if ((float)$spectacle['prix_enfant'] > 0): ?>
                <div class="tarif-row">
                  <span class="tarif-label">
                    <i class="bi bi-person-fill"></i> Enfant
                    <?php if (!empty($spectacle['age_minimum_enfant']) && !empty($spectacle['age_maximum_enfant'])): ?>
                    <small>(<?= $spectacle['age_minimum_enfant'] ?>–<?= $spectacle['age_maximum_enfant'] ?> ans)</small>
                    <?php endif; ?>
                  </span>
                  <span class="tarif-price"><?= CodeGenerator::formatMontant((float) $spectacle['prix_enfant']) ?></span>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Places disponibles -->
            <?php
              $pDisp  = (int) $spectacle['places_disponibles'];
              $pTotal = (int) $spectacle['nombre_places'];
              $pct    = $pTotal > 0 ? round(($pTotal - $pDisp) / $pTotal * 100) : 100;
            ?>
            <div class="places-section" id="places-section"
                 data-spectacle-id="<?= $spectacle['id'] ?>">
              <div class="places-header">
                <span>Places disponibles</span>
                <strong id="places-count">
                  <?= $spectacle['statut'] === 'complet' ? 0 : $pDisp ?>
                </strong>
              </div>
              <div class="places-bar places-bar--large">
                <div class="places-fill" id="places-fill" style="width: <?= $pct ?>%"></div>
              </div>
              <div class="places-sub">
                <?= $pDisp ?> / <?= $pTotal ?> places disponibles
              </div>
            </div>

            <!-- Bouton de réservation -->
            <?php if ($spectacle['statut'] === 'complet'): ?>
            <button type="button" class="btn btn-reserve btn-reserve--full btn-reserve--disabled" disabled>
              <i class="bi bi-x-circle-fill"></i> Spectacle complet
            </button>
            <?php elseif ($spectacle['statut'] === 'inactif'): ?>
            <button type="button" class="btn btn-reserve btn-reserve--full btn-reserve--disabled" disabled>
              <i class="bi bi-pause-circle-fill"></i> Réservation fermée
            </button>
            <?php else: ?>
            <a href="<?= BASE_URL ?>/reservation/<?= $spectacle['id'] ?>"
               class="btn btn-reserve btn-reserve--full">
              <i class="bi bi-ticket-perforated-fill"></i>
              Réserver mes places
            </a>
            <?php endif; ?>

          </div>
        </div>

      </aside>

    </div>

    <!-- Retour au programme -->
    <div class="back-link">
      <a href="<?= BASE_URL ?>/programme">
        <i class="bi bi-arrow-left"></i> Retour au programme
      </a>
    </div>

  </div>
</section>

<script>
// Mise à jour en temps réel des places disponibles
(function() {
  const section = document.getElementById('places-section');
  if (!section) return;

  const id      = section.dataset.spectacleId;
  const count   = document.getElementById('places-count');
  const fill    = document.getElementById('places-fill');

  function refresh() {
    fetch(`<?= BASE_URL ?>/api/disponibilite/${id}`)
      .then(r => r.json())
      .then(d => {
        if (d.places_disponibles !== undefined) {
          count.textContent = d.places_disponibles;
          const pct = d.nombre_places > 0
            ? Math.round((d.nombre_places - d.places_disponibles) / d.nombre_places * 100)
            : 100;
          fill.style.width = pct + '%';
        }
      })
      .catch(() => {});
  }

  // Refresh toutes les 30 secondes
  setInterval(refresh, 30000);
})();
</script>

<!-- ══════════════════════════════════════════════════════════
     PAGE PROGRAMME
══════════════════════════════════════════════════════════ -->

<!-- En-tête de page -->
<section class="page-hero page-hero--programme">
  <div class="page-hero-content">
    <div class="section-ornament" aria-hidden="true">✦ ✦ ✦</div>
    <h1 class="page-hero-title">Programme 2026</h1>
    <p class="page-hero-subtitle">Découvrez tous les spectacles de cette édition</p>
  </div>
</section>

<section class="section">
  <div class="section-container">

    <!-- ── FILTRES ET RECHERCHE ─────────────────────────── -->
    <form class="filters-bar" method="GET" action="<?= BASE_URL ?>/programme" role="search">
      <div class="filter-search">
        <i class="bi bi-search"></i>
        <input
          type="search"
          name="q"
          value="<?= Security::e($filters['q'] ?? '') ?>"
          placeholder="Rechercher un spectacle, un lieu..."
          class="filter-input"
          aria-label="Recherche"
        >
      </div>

      <div class="filter-group">
        <select name="categorie" class="filter-select" aria-label="Catégorie">
          <option value="">Toutes les catégories</option>
          <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>"
            <?= ((int)($filters['categorie_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
            <?= Security::e($cat['nom']) ?>
          </option>
          <?php endforeach; ?>
        </select>

        <input
          type="date"
          name="date"
          value="<?= Security::e($filters['date'] ?? '') ?>"
          class="filter-input filter-input--date"
          aria-label="Date"
          min="2026-07-15"
          max="2026-07-20"
        >

        <button type="submit" class="btn-filter">
          <i class="bi bi-funnel"></i> Filtrer
        </button>

        <?php if (!empty($filters['q']) || !empty($filters['categorie_id']) || !empty($filters['date'])): ?>
        <a href="<?= BASE_URL ?>/programme" class="btn-filter-reset">
          <i class="bi bi-x-lg"></i> Effacer
        </a>
        <?php endif; ?>
      </div>
    </form>

    <!-- Compteur résultats -->
    <div class="results-count" aria-live="polite">
      <?= count($spectacles) ?> spectacle(s) trouvé(s)
    </div>

    <!-- ── GRILLE DES SPECTACLES ────────────────────────── -->
    <?php if (empty($spectacles)): ?>
    <div class="empty-state">
      <div class="empty-icon"><i class="bi bi-camera-video-off"></i></div>
      <h3>Aucun spectacle trouvé</h3>
      <p>Essayez de modifier vos critères de recherche.</p>
      <a href="<?= BASE_URL ?>/programme" class="btn btn-outline-gold">Voir tous les spectacles</a>
    </div>
    <?php else: ?>

    <div class="spectacles-grid spectacles-grid--programme" id="spectacles-grid">
      <?php foreach ($spectacles as $s): ?>
      <article class="spectacle-card" data-statut="<?= $s['statut'] ?>">

        <!-- Affiche -->
        <div class="card-image">
          <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>" aria-label="Voir <?= Security::e($s['titre']) ?>">
            <?php
              $img = $s['image'] && $s['image'] !== 'default.jpg'
                ? UPLOADS_URL . '/spectacles/' . Security::e($s['image'])
                : BASE_URL . '/assets/images/spectacle-default.jpg';
            ?>
            <img src="<?= $img ?>" alt="Affiche – <?= Security::e($s['titre']) ?>" loading="lazy">
          </a>

          <?php if ($s['statut'] === 'complet'): ?>
            <span class="card-badge card-badge--complet">Complet</span>
          <?php elseif ((int)$s['places_disponibles'] <= 20 && (int)$s['places_disponibles'] > 0): ?>
            <span class="card-badge card-badge--limite">Dernières places</span>
          <?php endif; ?>

          <?php if (!empty($s['categorie_nom'])): ?>
          <span class="card-categorie"
                style="--cat-color: <?= Security::e($s['categorie_couleur'] ?? '#8b0000') ?>">
            <?= Security::e($s['categorie_nom']) ?>
          </span>
          <?php endif; ?>
        </div>

        <!-- Corps -->
        <div class="card-body">
          <h2 class="card-title">
            <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>">
              <?= Security::e($s['titre']) ?>
            </a>
          </h2>

          <div class="card-meta">
            <span class="meta-item">
              <i class="bi bi-calendar3"></i>
              <?= CodeGenerator::formatDate($s['date']) ?>
            </span>
            <span class="meta-item">
              <i class="bi bi-clock"></i>
              <?= CodeGenerator::formatHeure($s['heure']) ?>
              <?php if (!empty($s['duree'])): ?>
                · <?= CodeGenerator::formatDuree($s['duree']) ?>
              <?php endif; ?>
            </span>
            <span class="meta-item">
              <i class="bi bi-geo-alt-fill"></i>
              <?= Security::e($s['lieu']) ?>
            </span>
          </div>

          <p class="card-description">
            <?= Security::e(mb_substr($s['description_courte'] ?? $s['description'], 0, 140)) ?>…
          </p>

          <!-- Artistes -->
          <?php if (!empty($s['artistes'])): ?>
          <p class="card-artistes">
            <i class="bi bi-person-fill"></i>
            <?= Security::e($s['artistes']) ?>
          </p>
          <?php endif; ?>

          <!-- Footer card -->
          <div class="card-footer">
            <div class="card-tarifs">
              <div class="tarif-item">
                <span class="tarif-label">Adulte</span>
                <span class="tarif-value"><?= CodeGenerator::formatMontant((float) $s['prix_adulte']) ?></span>
              </div>
              <?php if ((float)$s['prix_enfant'] > 0): ?>
              <div class="tarif-item">
                <span class="tarif-label">Enfant</span>
                <span class="tarif-value"><?= CodeGenerator::formatMontant((float) $s['prix_enfant']) ?></span>
              </div>
              <?php endif; ?>
            </div>

            <!-- Places restantes -->
            <?php
              $pDisp  = (int) $s['places_disponibles'];
              $pTotal = (int) $s['nombre_places'];
              $pct    = $pTotal > 0 ? round(($pTotal - $pDisp) / $pTotal * 100) : 100;
            ?>
            <div class="card-places">
              <div class="places-bar">
                <div class="places-fill" style="width: <?= $pct ?>%"
                     role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                </div>
              </div>
              <span class="places-text">
                <?php if ($s['statut'] === 'complet'): ?>
                  <span class="text-complet">Complet</span>
                <?php else: ?>
                  <?= $pDisp ?> place(s) restante(s)
                <?php endif; ?>
              </span>
            </div>

            <!-- Actions -->
            <div class="card-btns">
              <a href="<?= BASE_URL ?>/spectacle/<?= $s['id'] ?>" class="btn btn-details">
                <i class="bi bi-info-circle"></i> Détails
              </a>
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
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <?php endif; ?>

  </div>
</section>

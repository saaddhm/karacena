<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Nouveau spectacle</h1>
    <p class="admin-page-sub">Remplissez le formulaire pour ajouter un spectacle au programme.</p>
  </div>
  <a href="<?= BASE_URL ?>/admin/spectacles" class="btn-admin-secondary">
    <i class="bi bi-arrow-left"></i> Retour
  </a>
</div>

<?php if (!empty($errors)): ?>
<div class="admin-alert admin-alert--error">
  <i class="bi bi-exclamation-triangle-fill"></i>
  Veuillez corriger les erreurs ci-dessous.
</div>
<?php endif; ?>

<form method="POST"
      action="<?= BASE_URL ?>/admin/spectacles/creer"
      enctype="multipart/form-data"
      class="admin-form"
      novalidate>
  <?= $csrfField ?>

  <div class="admin-form-grid">

    <!-- ── COLONNE PRINCIPALE ────────────────────────────── -->
    <div class="admin-form-main">

      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Informations générales</h2>
        </div>

        <!-- Titre -->
        <div class="form-group <?= !empty($errors['titre']) ? 'has-error' : '' ?>">
          <label class="form-label">Titre du spectacle *</label>
          <input type="text" name="titre" class="form-input"
                 value="<?= Security::e($old['titre'] ?? '') ?>"
                 placeholder="Ex : Les Ombres Dansantes" required>
          <?php if (!empty($errors['titre'])): ?>
          <span class="form-error"><?= Security::e($errors['titre']) ?></span>
          <?php endif; ?>
        </div>

        <!-- Description courte -->
        <div class="form-group">
          <label class="form-label">Description courte</label>
          <input type="text" name="description_courte" class="form-input"
                 value="<?= Security::e($old['description_courte'] ?? '') ?>"
                 placeholder="Résumé en 1-2 phrases (affiché dans les cartes)" maxlength="500">
        </div>

        <!-- Description longue -->
        <div class="form-group <?= !empty($errors['description']) ? 'has-error' : '' ?>">
          <label class="form-label">Description complète *</label>
          <textarea name="description" class="form-input form-textarea" rows="6"
                    placeholder="Décrivez le spectacle en détail..."
                    required><?= Security::e($old['description'] ?? '') ?></textarea>
          <?php if (!empty($errors['description'])): ?>
          <span class="form-error"><?= Security::e($errors['description']) ?></span>
          <?php endif; ?>
        </div>

        <!-- Artistes -->
        <div class="form-group">
          <label class="form-label">Artistes / Distribution</label>
          <input type="text" name="artistes" class="form-input"
                 value="<?= Security::e($old['artistes'] ?? '') ?>"
                 placeholder="Ex : Compagnie Lumina, Directrice : Aïcha El Farsi">
          <small class="form-hint">Séparez par des virgules pour créer des tags.</small>
        </div>
      </div>

      <!-- ── DATE, HEURE, LIEU ────────────────────────────── -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Date, Heure & Lieu</h2>
        </div>

        <div class="form-row form-row--3">
          <div class="form-group <?= !empty($errors['date']) ? 'has-error' : '' ?>">
            <label class="form-label">Date *</label>
            <input type="date" name="date" class="form-input"
                   value="<?= Security::e($old['date'] ?? '') ?>"
                   min="2026-01-01" required>
            <?php if (!empty($errors['date'])): ?>
            <span class="form-error"><?= Security::e($errors['date']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= !empty($errors['heure']) ? 'has-error' : '' ?>">
            <label class="form-label">Heure *</label>
            <input type="time" name="heure" class="form-input"
                   value="<?= Security::e($old['heure'] ?? '') ?>" required>
            <?php if (!empty($errors['heure'])): ?>
            <span class="form-error"><?= Security::e($errors['heure']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label class="form-label">Durée (minutes)</label>
            <input type="number" name="duree" class="form-input"
                   value="<?= Security::e($old['duree'] ?? '') ?>"
                   placeholder="90" min="1" max="600">
          </div>
        </div>

        <div class="form-group <?= !empty($errors['lieu']) ? 'has-error' : '' ?>">
          <label class="form-label">Nom du lieu *</label>
          <input type="text" name="lieu" class="form-input"
                 value="<?= Security::e($old['lieu'] ?? '') ?>"
                 placeholder="Ex : Grande Scène du Festival" required>
          <?php if (!empty($errors['lieu'])): ?>
          <span class="form-error"><?= Security::e($errors['lieu']) ?></span>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Adresse complète</label>
          <input type="text" name="adresse" class="form-input"
                 value="<?= Security::e($old['adresse'] ?? '') ?>"
                 placeholder="Avenue du Théâtre, Casablanca">
        </div>
      </div>

      <!-- ── TARIFS & PLACES ──────────────────────────────── -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Tarifs & Places</h2>
        </div>

        <div class="form-row form-row--3">
          <div class="form-group <?= !empty($errors['nombre_places']) ? 'has-error' : '' ?>">
            <label class="form-label">Nombre de places *</label>
            <input type="number" name="nombre_places" class="form-input"
                   value="<?= Security::e($old['nombre_places'] ?? '') ?>"
                   placeholder="200" min="1" max="10000" required>
            <?php if (!empty($errors['nombre_places'])): ?>
            <span class="form-error"><?= Security::e($errors['nombre_places']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= !empty($errors['prix_adulte']) ? 'has-error' : '' ?>">
            <label class="form-label">Prix adulte (DH) *</label>
            <input type="number" name="prix_adulte" class="form-input"
                   value="<?= Security::e($old['prix_adulte'] ?? '') ?>"
                   placeholder="150.00" min="0" step="0.01" required>
            <?php if (!empty($errors['prix_adulte'])): ?>
            <span class="form-error"><?= Security::e($errors['prix_adulte']) ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group <?= !empty($errors['prix_enfant']) ? 'has-error' : '' ?>">
            <label class="form-label">Prix enfant (DH)</label>
            <input type="number" name="prix_enfant" class="form-input"
                   value="<?= Security::e($old['prix_enfant'] ?? '0') ?>"
                   placeholder="75.00" min="0" step="0.01">
          </div>
        </div>

        <div class="form-row form-row--2">
          <div class="form-group">
            <label class="form-label">Âge min. enfant</label>
            <input type="number" name="age_minimum_enfant" class="form-input"
                   value="<?= Security::e($old['age_minimum_enfant'] ?? '5') ?>"
                   min="0" max="18">
          </div>
          <div class="form-group">
            <label class="form-label">Âge max. enfant</label>
            <input type="number" name="age_maximum_enfant" class="form-input"
                   value="<?= Security::e($old['age_maximum_enfant'] ?? '12') ?>"
                   min="0" max="18">
          </div>
        </div>
      </div>

    </div>

    <!-- ── COLONNE LATÉRALE ──────────────────────────────── -->
    <div class="admin-form-side">

      <!-- Statut & Options -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Statut & Options</h2>
        </div>

        <div class="form-group <?= !empty($errors['statut']) ? 'has-error' : '' ?>">
          <label class="form-label">Statut</label>
          <select name="statut" class="form-input form-select">
            <option value="actif"   <?= (($old['statut'] ?? 'actif') === 'actif')   ? 'selected' : '' ?>>Actif</option>
            <option value="inactif" <?= (($old['statut'] ?? '') === 'inactif') ? 'selected' : '' ?>>Inactif</option>
            <option value="complet" <?= (($old['statut'] ?? '') === 'complet') ? 'selected' : '' ?>>Complet</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Catégorie</label>
          <select name="categorie_id" class="form-input form-select">
            <option value="">– Aucune catégorie –</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"
              <?= (int)($old['categorie_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
              <?= Security::e($cat['nom']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-checkbox">
            <input type="checkbox" name="en_vedette" value="1"
              <?= !empty($old['en_vedette']) ? 'checked' : '' ?>>
            <span>Mettre en vedette sur la page d'accueil</span>
          </label>
        </div>
      </div>

      <!-- Image -->
      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Affiche / Image</h2>
        </div>

        <?php if (!empty($errors['image'])): ?>
        <div class="admin-alert admin-alert--error admin-alert--sm">
          <?= Security::e($errors['image']) ?>
        </div>
        <?php endif; ?>

        <div class="image-upload-zone" id="image-upload-zone">
          <div class="upload-preview" id="upload-preview">
            <i class="bi bi-image upload-icon"></i>
            <p>Cliquez ou glissez une image</p>
            <small>JPG, PNG, WEBP · Max 5 Mo</small>
          </div>
          <img id="preview-img" src="" alt="Aperçu" style="display:none">
        </div>

        <input type="file" name="image" id="image-input"
               accept="image/jpeg,image/png,image/webp"
               class="form-input-file">

        <label for="image-input" class="btn-upload-label">
          <i class="bi bi-upload"></i> Choisir une image
        </label>
      </div>

      <!-- Boutons de soumission -->
      <div class="admin-card admin-card--actions">
        <button type="submit" class="btn-admin-primary btn-admin-primary--full">
          <i class="bi bi-check-lg"></i> Créer le spectacle
        </button>
        <a href="<?= BASE_URL ?>/admin/spectacles" class="btn-admin-secondary btn-admin-secondary--full">
          Annuler
        </a>
      </div>

    </div>

  </div>
</form>

<script>
// Prévisualisation de l'image
document.getElementById('image-input').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    const preview = document.getElementById('preview-img');
    const zone    = document.getElementById('upload-preview');
    preview.src   = e.target.result;
    preview.style.display = 'block';
    zone.style.display    = 'none';
  };
  reader.readAsDataURL(file);
});
</script>

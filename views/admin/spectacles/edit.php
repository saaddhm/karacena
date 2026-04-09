<!-- ── EN-TÊTE ──────────────────────────────────────────── -->
<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Modifier le spectacle</h1>
    <p class="admin-page-sub"><?= Security::e($spectacle['titre']) ?></p>
  </div>
  <a href="<?= BASE_URL ?>/admin/spectacles" class="btn-admin-secondary">
    <i class="bi bi-arrow-left"></i> Retour
  </a>
</div>

<?php if (!empty($success)): ?>
<div class="admin-alert admin-alert--success">
  <i class="bi bi-check-circle-fill"></i> <?= Security::e($success) ?>
</div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
<div class="admin-alert admin-alert--error">
  <i class="bi bi-exclamation-triangle-fill"></i> Veuillez corriger les erreurs ci-dessous.
</div>
<?php endif; ?>

<form method="POST"
      action="<?= BASE_URL ?>/admin/spectacles/modifier/<?= $spectacle['id'] ?>"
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

        <div class="form-group <?= !empty($errors['titre']) ? 'has-error' : '' ?>">
          <label class="form-label">Titre *</label>
          <input type="text" name="titre" class="form-input"
                 value="<?= Security::e($old['titre'] ?? '') ?>" required>
          <?php if (!empty($errors['titre'])): ?>
          <span class="form-error"><?= Security::e($errors['titre']) ?></span>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Description courte</label>
          <input type="text" name="description_courte" class="form-input"
                 value="<?= Security::e($old['description_courte'] ?? '') ?>" maxlength="500">
        </div>

        <div class="form-group <?= !empty($errors['description']) ? 'has-error' : '' ?>">
          <label class="form-label">Description complète *</label>
          <textarea name="description" class="form-input form-textarea" rows="6" required
            ><?= Security::e($old['description'] ?? '') ?></textarea>
          <?php if (!empty($errors['description'])): ?>
          <span class="form-error"><?= Security::e($errors['description']) ?></span>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Artistes / Distribution</label>
          <input type="text" name="artistes" class="form-input"
                 value="<?= Security::e($old['artistes'] ?? '') ?>">
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Date, Heure & Lieu</h2>
        </div>

        <div class="form-row form-row--3">
          <div class="form-group <?= !empty($errors['date']) ? 'has-error' : '' ?>">
            <label class="form-label">Date *</label>
            <input type="date" name="date" class="form-input"
                   value="<?= Security::e($old['date'] ?? '') ?>" required>
          </div>
          <div class="form-group <?= !empty($errors['heure']) ? 'has-error' : '' ?>">
            <label class="form-label">Heure *</label>
            <input type="time" name="heure" class="form-input"
                   value="<?= Security::e($old['heure'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Durée (min)</label>
            <input type="number" name="duree" class="form-input"
                   value="<?= Security::e($old['duree'] ?? '') ?>" min="1" max="600">
          </div>
        </div>

        <div class="form-group <?= !empty($errors['lieu']) ? 'has-error' : '' ?>">
          <label class="form-label">Lieu *</label>
          <input type="text" name="lieu" class="form-input"
                 value="<?= Security::e($old['lieu'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Adresse</label>
          <input type="text" name="adresse" class="form-input"
                 value="<?= Security::e($old['adresse'] ?? '') ?>">
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Tarifs & Places</h2>
        </div>

        <div class="form-row form-row--3">
          <div class="form-group <?= !empty($errors['nombre_places']) ? 'has-error' : '' ?>">
            <label class="form-label">Nombre total de places *</label>
            <input type="number" name="nombre_places" class="form-input"
                   value="<?= Security::e($old['nombre_places'] ?? '') ?>" min="1" required>
            <small class="form-hint">
              Places actuellement disponibles : <strong><?= (int)$spectacle['places_disponibles'] ?></strong>
            </small>
          </div>
          <div class="form-group <?= !empty($errors['prix_adulte']) ? 'has-error' : '' ?>">
            <label class="form-label">Prix adulte (DH) *</label>
            <input type="number" name="prix_adulte" class="form-input"
                   value="<?= Security::e($old['prix_adulte'] ?? '') ?>" min="0" step="0.01" required>
          </div>
          <div class="form-group">
            <label class="form-label">Prix enfant (DH)</label>
            <input type="number" name="prix_enfant" class="form-input"
                   value="<?= Security::e($old['prix_enfant'] ?? '0') ?>" min="0" step="0.01">
          </div>
        </div>
      </div>
    </div>

    <!-- ── COLONNE LATÉRALE ──────────────────────────────── -->
    <div class="admin-form-side">

      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Statut & Options</h2>
        </div>

        <div class="form-group">
          <label class="form-label">Statut</label>
          <select name="statut" class="form-input form-select">
            <?php foreach (['actif', 'inactif', 'complet'] as $st): ?>
            <option value="<?= $st ?>" <?= ($old['statut'] ?? '') === $st ? 'selected' : '' ?>>
              <?= ucfirst($st) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Catégorie</label>
          <select name="categorie_id" class="form-input form-select">
            <option value="">– Aucune –</option>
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
            <span>En vedette sur l'accueil</span>
          </label>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Affiche actuelle</h2>
        </div>

        <?php
          $imgActuelle = $spectacle['image'] && $spectacle['image'] !== 'default.jpg'
            ? UPLOADS_URL . '/spectacles/' . Security::e($spectacle['image'])
            : BASE_URL . '/assets/images/spectacle-default.jpg';
        ?>
        <img src="<?= $imgActuelle ?>" alt="Affiche actuelle"
             class="admin-current-img" id="preview-img">

        <input type="file" name="image" id="image-input"
               accept="image/jpeg,image/png,image/webp"
               class="form-input-file">

        <label for="image-input" class="btn-upload-label">
          <i class="bi bi-upload"></i> Changer l'image
        </label>
        <small class="form-hint">Laissez vide pour conserver l'image actuelle.</small>
      </div>

      <div class="admin-card admin-card--actions">
        <button type="submit" class="btn-admin-primary btn-admin-primary--full">
          <i class="bi bi-check-lg"></i> Enregistrer les modifications
        </button>
        <a href="<?= BASE_URL ?>/admin/spectacles" class="btn-admin-secondary btn-admin-secondary--full">
          Annuler
        </a>

        <hr class="divider">

        <!-- Danger zone : suppression -->
        <form method="POST"
              action="<?= BASE_URL ?>/admin/spectacles/supprimer/<?= $spectacle['id'] ?>"
              onsubmit="return confirm('Supprimer définitivement ce spectacle et toutes ses données ?')">
          <?= Security::csrfField() ?>
          <button type="submit" class="btn-admin-danger btn-admin-danger--full">
            <i class="bi bi-trash3-fill"></i> Supprimer ce spectacle
          </button>
        </form>
      </div>

    </div>

  </div>
</form>

<script>
document.getElementById('image-input').addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = e => { document.getElementById('preview-img').src = e.target.result; };
  reader.readAsDataURL(file);
});
</script>

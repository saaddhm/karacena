<!-- ══════════════════════════════════════════════════════════
     PAGE TICKET – Confirmation de réservation
══════════════════════════════════════════════════════════ -->

<!-- En-tête succès -->
<section class="page-hero page-hero--ticket">
  <div class="page-hero-content">
    <div class="success-icon">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <h1 class="page-hero-title">Réservation confirmée !</h1>
    <p class="page-hero-subtitle">
      Votre ticket est prêt. Conservez-le précieusement.
    </p>
  </div>
</section>

<section class="section">
  <div class="section-container section-container--narrow">

    <!-- ── TICKET PRINCIPAL ─────────────────────────────── -->
    <div class="ticket-card" id="ticket-card">

      <!-- En-tête du ticket -->
      <div class="ticket-header">
        <div class="ticket-brand">
          <span class="brand-icon">✦</span>
          <span>KARACENA 2026</span>
        </div>
        <div class="ticket-type">BILLET D'ENTRÉE</div>
      </div>

      <!-- Ligne de perforation décorative -->
      <div class="ticket-perforation" aria-hidden="true">
        <div class="perf-circle perf-circle--left"></div>
        <div class="perf-line"></div>
        <div class="perf-circle perf-circle--right"></div>
      </div>

      <!-- Corps du ticket -->
      <div class="ticket-body">

        <div class="ticket-main-info">
          <!-- Infos spectacle -->
          <div class="ticket-spectacle">
            <?php
              $img = $reservation['spectacle_image'] && $reservation['spectacle_image'] !== 'default.jpg'
                ? UPLOADS_URL . '/spectacles/' . Security::e($reservation['spectacle_image'])
                : BASE_URL . '/assets/images/spectacle-default.jpg';
            ?>
            <img src="<?= $img ?>"
                 alt="<?= Security::e($reservation['spectacle_titre']) ?>"
                 class="ticket-affiche">

            <div class="ticket-spectacle-info">
              <h2 class="ticket-spectacle-titre">
                <?= Security::e($reservation['spectacle_titre']) ?>
              </h2>
              <ul class="ticket-meta-list">
                <li>
                  <i class="bi bi-calendar3"></i>
                  <?= CodeGenerator::formatDate($reservation['spectacle_date']) ?>
                </li>
                <li>
                  <i class="bi bi-clock"></i>
                  <?= CodeGenerator::formatHeure($reservation['spectacle_heure']) ?>
                </li>
                <li>
                  <i class="bi bi-geo-alt-fill"></i>
                  <?= Security::e($reservation['spectacle_lieu']) ?>
                </li>
                <?php if (!empty($reservation['spectacle_adresse'])): ?>
                <li>
                  <i class="bi bi-map"></i>
                  <?= Security::e($reservation['spectacle_adresse']) ?>
                </li>
                <?php endif; ?>
              </ul>
            </div>
          </div>

          <!-- QR Code -->
          <div class="ticket-qr">
            <img src="<?= Security::e($qrUrl) ?>"
                 alt="QR Code de votre ticket"
                 class="ticket-qr-img"
                 loading="lazy">
            <div class="ticket-code"><?= Security::e($reservation['code_ticket'] ?? $reservation['code_reservation']) ?></div>
          </div>
        </div>

        <!-- Ligne de perforation décorative -->
        <div class="ticket-separator" aria-hidden="true"></div>

        <!-- Détails billets -->
        <div class="ticket-billets">
          <div class="billet-grid">
            <?php if ((int)$reservation['nb_adultes'] > 0): ?>
            <div class="billet-item">
              <div class="billet-count"><?= (int) $reservation['nb_adultes'] ?></div>
              <div class="billet-type">Adulte(s)</div>
              <div class="billet-price">
                <?= CodeGenerator::formatMontant((int)$reservation['nb_adultes'] * (float)$reservation['prix_adulte']) ?>
              </div>
            </div>
            <?php endif; ?>
            <?php if ((int)$reservation['nb_enfants'] > 0): ?>
            <div class="billet-item">
              <div class="billet-count"><?= (int) $reservation['nb_enfants'] ?></div>
              <div class="billet-type">Enfant(s)</div>
              <div class="billet-price">
                <?= CodeGenerator::formatMontant((int)$reservation['nb_enfants'] * (float)$reservation['prix_enfant']) ?>
              </div>
            </div>
            <?php endif; ?>
            <div class="billet-item billet-item--total">
              <div class="billet-count"><?= (int) $reservation['nb_total_billets'] ?></div>
              <div class="billet-type">Total billets</div>
              <div class="billet-price billet-price--total">
                <?= CodeGenerator::formatMontant((float) $reservation['montant_total']) ?>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Pied du ticket -->
      <div class="ticket-perforation ticket-perforation--bottom" aria-hidden="true">
        <div class="perf-circle perf-circle--left"></div>
        <div class="perf-line"></div>
        <div class="perf-circle perf-circle--right"></div>
      </div>

      <div class="ticket-footer">
        <div class="ticket-client">
          <strong><?= Security::e($reservation['nom_complet']) ?></strong>
          <span><?= Security::e($reservation['email']) ?></span>
          <?php if (!empty($reservation['telephone'])): ?>
          <span><?= Security::e($reservation['telephone']) ?></span>
          <?php endif; ?>
        </div>
        <div class="ticket-codes">
          <div class="ticket-code-item">
            <span class="ticket-code-label">Réservation</span>
            <strong class="ticket-code-value">
              <?= Security::e($reservation['code_reservation']) ?>
            </strong>
          </div>
          <div class="ticket-code-item">
            <span class="ticket-code-label">Émis le</span>
            <strong class="ticket-code-value">
              <?= date('d/m/Y à H:i', strtotime($reservation['date_reservation'])) ?>
            </strong>
          </div>
          <div class="ticket-code-item">
            <span class="ticket-code-label">Mode</span>
            <strong class="ticket-code-value">
              <?= $reservation['mode_reservation'] === 'en_ligne' ? 'En ligne' : 'Sur place' ?>
            </strong>
          </div>
        </div>
      </div>

    </div>
    <!-- /.ticket-card -->

    <!-- ── ACTIONS ─────────────────────────────────────── -->
    <div class="ticket-actions">
      <a href="<?= BASE_URL ?>/ticket/<?= Security::e($reservation['code_reservation']) ?>/imprimer"
         class="btn-ticket-action btn-ticket-action--print"
         target="_blank"
         title="Ouvrir la version imprimable">
        <i class="bi bi-printer-fill"></i>
        Imprimer le ticket
      </a>
      <a href="<?= BASE_URL ?>/programme"
         class="btn-ticket-action btn-ticket-action--outline">
        <i class="bi bi-calendar3"></i>
        Voir d'autres spectacles
      </a>
    </div>

    <!-- ── INFOS PRATIQUES ─────────────────────────────── -->
    <div class="ticket-info-box">
      <h3><i class="bi bi-info-circle-fill"></i> Infos pratiques</h3>
      <ul>
        <li>Présentez ce ticket (imprimé ou sur mobile) à l'entrée.</li>
        <li>Arrivez 30 minutes avant le début du spectacle.</li>
        <li>Le QR code sera scanné à votre entrée (une seule validation possible).</li>
        <?php if (array_key_exists('statut', $reservation)): ?>
        <li>
          <?php if ((int) ($reservation['statut'] ?? 0) === 1): ?>
            <strong>Entrée validée</strong>
            <?php if (!empty($reservation['date_validation'])): ?>
              le <?= Security::e(date('d/m/Y à H:i', strtotime((string) $reservation['date_validation']))) ?>
            <?php endif; ?>
          <?php else: ?>
            Statut à l'entrée : <strong>non validé</strong> (présentez ce billet au contrôle).
          <?php endif; ?>
        </li>
        <?php endif; ?>
        <li>
          Conservez votre code de réservation :
          <strong><?= Security::e($reservation['code_reservation']) ?></strong>
        </li>
      </ul>
    </div>

  </div>
</section>

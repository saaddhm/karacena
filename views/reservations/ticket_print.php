<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ticket – <?= Security::e($reservation['spectacle_titre'] ?? '') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Raleway:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{background:#f5f0e8;font-family:'Raleway',sans-serif;color:#1a0a0a;padding:20px}
    .ticket{max-width:700px;margin:0 auto;background:#fff;border:1px solid #c9a84c;border-radius:12px;overflow:hidden;box-shadow:0 4px 30px rgba(0,0,0,.15)}
    .ticket-header{background:#1a0a0a;color:#c9a84c;padding:18px 28px;display:flex;justify-content:space-between;align-items:center}
    .brand{font-family:'Playfair Display',serif;font-size:1.4rem;letter-spacing:3px}
    .ticket-type{font-size:.75rem;letter-spacing:2px;text-transform:uppercase;opacity:.8}
    .perf{height:0;border-top:2px dashed #c9a84c;margin:0 28px;position:relative}
    .perf::before,.perf::after{content:'';position:absolute;top:-12px;width:22px;height:22px;border-radius:50%;background:#f5f0e8;border:1px solid #c9a84c}
    .perf::before{left:-36px}.perf::after{right:-36px}
    .body{display:flex;gap:24px;padding:24px 28px}
    .info{flex:1}
    .spectacle-name{font-family:'Playfair Display',serif;font-size:1.5rem;color:#1a0a0a;margin-bottom:14px}
    .meta{list-style:none;margin-bottom:16px}
    .meta li{display:flex;align-items:center;gap:8px;padding:4px 0;font-size:.88rem;color:#444;border-bottom:1px solid #f0e8d8}
    .billets{margin-top:14px}
    .billet-row{display:flex;justify-content:space-between;padding:6px 0;font-size:.88rem;border-bottom:1px dotted #ddd}
    .billet-row.total{font-weight:700;font-size:1rem;border-bottom:none;color:#8b0000;padding-top:10px}
    .qr-zone{display:flex;flex-direction:column;align-items:center;gap:10px;min-width:150px}
    .qr-img{width:140px;height:140px;border:2px solid #c9a84c;border-radius:4px}
    .code{font-family:monospace;font-size:.7rem;background:#1a0a0a;color:#c9a84c;padding:4px 10px;border-radius:4px;letter-spacing:1px;text-align:center;word-break:break-all}
    .footer{background:#fdf6e3;border-top:1px solid #e0d5b0;padding:14px 28px;display:flex;justify-content:space-between;align-items:center;font-size:.8rem;color:#666}
    .footer strong{color:#1a0a0a}
    .watermark{text-align:center;padding:12px;font-size:.7rem;color:#999;letter-spacing:2px;text-transform:uppercase}
    @media print{body{background:#fff;padding:0}.ticket{box-shadow:none;border:1pt solid #c9a84c}@page{margin:1cm}}
    .affiche{width:80px;height:80px;object-fit:cover;border-radius:6px;border:2px solid #c9a84c;margin-right:14px;float:left}
  </style>
</head>
<body>

<div class="ticket">

  <div class="ticket-header">
    <div class="brand">✦ KARACENA 2026</div>
    <div class="ticket-type">Billet d'Entrée Officiel</div>
  </div>

  <div class="perf"></div>

  <div class="body">
    <div class="info">
      <?php
        $img = !empty($reservation['spectacle_image']) && $reservation['spectacle_image'] !== 'default.jpg'
          ? UPLOADS_URL . '/spectacles/' . Security::e($reservation['spectacle_image'])
          : BASE_URL . '/assets/images/spectacle-default.jpg';
      ?>
      <img src="<?= $img ?>" alt="" class="affiche">
      <h2 class="spectacle-name"><?= Security::e($reservation['spectacle_titre'] ?? '') ?></h2>
      <div style="clear:both"></div>

      <ul class="meta">
        <li>📅 <?= CodeGenerator::formatDate($reservation['spectacle_date'] ?? '') ?></li>
        <li>🕐 <?= CodeGenerator::formatHeure($reservation['spectacle_heure'] ?? '') ?></li>
        <li>📍 <?= Security::e($reservation['spectacle_lieu'] ?? '') ?></li>
        <?php if (!empty($reservation['spectacle_adresse'])): ?>
        <li>🗺️ <?= Security::e($reservation['spectacle_adresse']) ?></li>
        <?php endif; ?>
      </ul>

      <div class="billets">
        <?php if ((int)($reservation['nb_adultes'] ?? 0) > 0): ?>
        <div class="billet-row">
          <span><?= (int)$reservation['nb_adultes'] ?>× Adulte</span>
          <span><?= CodeGenerator::formatMontant((int)$reservation['nb_adultes'] * (float)$reservation['prix_adulte']) ?></span>
        </div>
        <?php endif; ?>
        <?php if ((int)($reservation['nb_enfants'] ?? 0) > 0): ?>
        <div class="billet-row">
          <span><?= (int)$reservation['nb_enfants'] ?>× Enfant</span>
          <span><?= CodeGenerator::formatMontant((int)$reservation['nb_enfants'] * (float)$reservation['prix_enfant']) ?></span>
        </div>
        <?php endif; ?>
        <div class="billet-row total">
          <span>TOTAL</span>
          <span><?= CodeGenerator::formatMontant((float)($reservation['montant_total'] ?? 0)) ?></span>
        </div>
      </div>
    </div>

    <div class="qr-zone">
      <img src="<?= Security::e($qrUrl) ?>" alt="QR Code" class="qr-img">
      <div class="code"><?= Security::e($reservation['code_ticket'] ?? $reservation['code_reservation'] ?? '') ?></div>
    </div>
  </div>

  <div class="perf"></div>

  <div class="footer">
    <div>
      <strong><?= Security::e($reservation['nom_complet'] ?? '') ?></strong><br>
      <?= Security::e($reservation['email'] ?? '') ?>
      <?php if (!empty($reservation['telephone'])): ?> · <?= Security::e($reservation['telephone']) ?><?php endif; ?>
    </div>
    <div style="text-align:right">
      Réf : <strong><?= Security::e($reservation['code_reservation'] ?? '') ?></strong><br>
      Émis le <?= date('d/m/Y H:i', strtotime($reservation['date_reservation'] ?? 'now')) ?><br>
      <?= $reservation['mode_reservation'] === 'sur_place' ? 'Guichet' : 'En ligne' ?>
    </div>
  </div>

  <div class="watermark">
    Ce billet est personnel et non remboursable · Festival Karacena 2026
  </div>

</div>

<script>
  window.addEventListener('load', function() {
    setTimeout(function() { window.print(); }, 500);
  });
</script>

</body>
</html>

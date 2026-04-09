<section class="page-hero">
  <div class="page-hero-content">
    <div class="section-ornament" aria-hidden="true">✦</div>
    <h1 class="page-hero-title">FAQ</h1>
    <p class="page-hero-subtitle">Foire aux questions</p>
  </div>
</section>

<section class="section">
  <div class="section-container section-container--narrow">

    <?php $faqs = [
      ['q' => 'Comment réserver mes billets en ligne ?',
       'r' => 'Rendez-vous sur la page Programme, choisissez votre spectacle, cliquez sur "Réserver" et remplissez le formulaire. Un ticket est généré immédiatement avec un QR code unique.'],
      ['q' => 'Puis-je réserver sur place ?',
       'r' => 'Oui. Un guichet est disponible à l\'entrée de chaque lieu. L\'équipe du festival peut également créer une réservation sur place depuis notre système.'],
      ['q' => 'Les billets sont-ils nominatifs ?',
       'r' => 'Oui, les billets sont nominatifs. Votre nom figure sur le ticket. Présentez une pièce d\'identité à l\'entrée si demandé.'],
      ['q' => 'Quelle est la politique d\'annulation ?',
       'r' => 'Les billets ne sont pas remboursables sauf en cas d\'annulation du spectacle par les organisateurs. En cas d\'annulation, vous serez remboursé intégralement.'],
      ['q' => 'À partir de quel âge le tarif enfant s\'applique-t-il ?',
       'r' => 'Le tarif enfant s\'applique aux enfants de 5 à 12 ans. Les enfants de moins de 5 ans entrent gratuitement (sans réservation de place).'],
      ['q' => 'Dois-je imprimer mon ticket ?',
       'r' => 'Non, vous pouvez présenter votre ticket directement sur votre smartphone. La version imprimable est cependant disponible depuis la page de confirmation.'],
      ['q' => 'Comment accéder à mon ticket après réservation ?',
       'r' => 'Conservez l\'URL de confirmation ou votre code de réservation (format KRC-XXXXXXXX). Vous pouvez retrouver votre ticket à tout moment via ce code.'],
      ['q' => 'Quand les portes ouvrent-elles ?',
       'r' => 'Les portes ouvrent 30 à 45 minutes avant le début du spectacle. Nous recommandons d\'arriver 20 minutes à l\'avance pour éviter les files d\'attente.'],
    ]; ?>

    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
      <div class="faq-item">
        <button class="faq-question" aria-expanded="false" aria-controls="faq-<?= $i ?>">
          <span class="faq-num"><?= str_pad($i+1, 2, '0', STR_PAD_LEFT) ?></span>
          <span><?= Security::e($f['q']) ?></span>
          <i class="bi bi-plus-lg faq-icon"></i>
        </button>
        <div class="faq-answer" id="faq-<?= $i ?>" hidden>
          <p><?= Security::e($f['r']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="section-cta" style="margin-top:3rem">
      <p style="color:var(--text-muted); margin-bottom:1rem">
        Vous n'avez pas trouvé la réponse à votre question ?
      </p>
      <a href="<?= BASE_URL ?>/contact" class="btn-outline-gold">
        <i class="bi bi-envelope"></i> Nous contacter
      </a>
    </div>

  </div>
</section>

<script>
document.querySelectorAll('.faq-question').forEach(btn => {
  btn.addEventListener('click', function() {
    const expanded = this.getAttribute('aria-expanded') === 'true';
    // Ferme tous les autres
    document.querySelectorAll('.faq-question').forEach(b => {
      b.setAttribute('aria-expanded', 'false');
      const ans = document.getElementById(b.getAttribute('aria-controls'));
      if (ans) ans.hidden = true;
      b.querySelector('.faq-icon').className = 'bi bi-plus-lg faq-icon';
    });
    if (!expanded) {
      this.setAttribute('aria-expanded', 'true');
      const ans = document.getElementById(this.getAttribute('aria-controls'));
      if (ans) ans.hidden = false;
      this.querySelector('.faq-icon').className = 'bi bi-dash-lg faq-icon';
    }
  });
});
</script>

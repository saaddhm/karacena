</main>
<!-- ── FIN CONTENU PRINCIPAL ──────────────────────────── -->

<!-- ── FOOTER ─────────────────────────────────────────── -->
<footer class="site-footer">
  <div class="footer-curtain" aria-hidden="true"></div>

  <div class="footer-container">

    <!-- Colonne 1 : Identité -->
    <div class="footer-col footer-brand">
      <div class="footer-logo">
        <span class="brand-icon">✦</span>
        <span class="brand-text">Karacena</span>
        <span class="brand-year">2026</span>
      </div>
      <p class="footer-tagline">
        Festival des Arts Vivants<br>
        <em>Théâtre · Cirque · Danse · Musique</em>
      </p>
      <div class="footer-social">
        <a href="#" aria-label="Facebook" class="social-link"><i class="bi bi-facebook"></i></a>
        <a href="#" aria-label="Instagram" class="social-link"><i class="bi bi-instagram"></i></a>
        <a href="#" aria-label="YouTube" class="social-link"><i class="bi bi-youtube"></i></a>
      </div>
    </div>

    <!-- Colonne 2 : Navigation -->
    <div class="footer-col">
      <h3 class="footer-heading">Navigation</h3>
      <ul class="footer-links">
        <li><a href="<?= BASE_URL ?>/">Accueil</a></li>
        <li><a href="<?= BASE_URL ?>/programme">Programme</a></li>
        <li><a href="<?= BASE_URL ?>/a-propos">À propos</a></li>
        <li><a href="<?= BASE_URL ?>/contact">Contact</a></li>
        <li><a href="<?= BASE_URL ?>/faq">FAQ</a></li>
      </ul>
    </div>

    <!-- Colonne 3 : Infos pratiques -->
    <div class="footer-col">
      <h3 class="footer-heading">Infos pratiques</h3>
      <ul class="footer-links footer-info">
        <li><i class="bi bi-calendar3"></i> Juillet 2026</li>
        <li><i class="bi bi-geo-alt"></i> Maroc – plusieurs villes</li>
        <li><i class="bi bi-envelope"></i> contact@karacena.ma</li>
        <li><i class="bi bi-telephone"></i> +212 5 22 XX XX XX</li>
      </ul>
    </div>

    <!-- Colonne 4 : Légal -->
    <div class="footer-col">
      <h3 class="footer-heading">Légal</h3>
      <ul class="footer-links">
        <li><a href="<?= BASE_URL ?>/mentions-legales">Mentions légales</a></li>
        <li><a href="<?= BASE_URL ?>/faq">FAQ</a></li>
        <li><a href="<?= BASE_URL ?>/admin/login">Espace admin</a></li>
      </ul>
    </div>

  </div>

  <div class="footer-bottom">
    <p>
      &copy; <?= date('Y') ?> Karacena Festival. Tous droits réservés.
      <span class="footer-sep">·</span>
      Conçu avec <span class="heart" aria-label="amour">♥</span> pour les arts vivants.
    </p>
  </div>
</footer>
<!-- ── FIN FOOTER ─────────────────────────────────────── -->

<!-- JS principal -->
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>

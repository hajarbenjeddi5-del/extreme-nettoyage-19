<?php
/** @var array $settings */
$phone = $settings['phone'] ?? '+33 7 68 96 15 46';
$email = $settings['email'] ?? 'extreme.nettoyage19@gmail.com';
$address = $settings['address'] ?? 'Terrasson-Lavilledieu, Dordogne, France';
$hours = $settings['opening_hours'] ?? 'Lun - Sam : 8h00 - 19h00';
$instagram = $settings['instagram_url'] ?? 'https://www.instagram.com/extreme_nettoyage19';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-logo-glass">
    <img
        src="/assets/images/logo1.png"
        alt="Extrême Nettoyage 19"
        loading="lazy"
    >
</div>
        <p>Nettoyage classique et extrême, discrétion et qualité garanties à Terrasson-Lavilledieu et environs.</p>
      </div>
      <div>
        <h4>Navigation</h4>
        <ul>
          <li><a href="/a-propos">À propos</a></li>
          <li><a href="/services">Nos services</a></li>
          <li><a href="/galerie">Galerie avant / après</a></li>
          <li><a href="/temoignages">Témoignages</a></li>
        </ul>
      </div>
      <div>
        <h4>Services</h4>
        <ul>
          <li><a href="/services#classique">Nettoyage classique</a></li>
          <li><a href="/services#extreme">Nettoyage extrême</a></li>
          <li><a href="/devis">Demander un devis</a></li>
          <li><a href="/contact">Nous contacter</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><?= htmlspecialchars($address) ?></li>
          <li><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>"><?= htmlspecialchars($phone) ?></a></li>
          <li><a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></li>
          <li><?= htmlspecialchars($hours) ?></li>
        </ul>
        <?php if (!empty($instagram)): ?>
        <a class="footer-social" href="<?= htmlspecialchars($instagram) ?>" target="_blank" rel="noopener" aria-label="Suivez-nous sur Instagram">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="2" y="2" width="20" height="20" rx="5"/>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
          </svg>
        </a>
        <?php endif; ?>
      </div>
    </div>
    <div class="footer-zone">
      <h4>Zone d'intervention</h4>
      <p>Nous intervenons à Terrasson-Lavilledieu, Brive-la-Gaillarde et dans toutes les communes environnantes (rayon de 40 km). Déplacement rapide et devis gratuit.</p>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> Extrême Nettoyage 19. Tous droits réservés.</span>
      <span>Conçu avec soin pour un résultat maximum.</span>
    </div>
  </div>
</footer>
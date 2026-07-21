<?php
/** @var array $settings */
$phone = $settings['phone'] ?? '+33 7 68 96 15 46';
$email = $settings['email'] ?? 'extreme.nettoyage19@gmail.com';
$address = $settings['address'] ?? 'Terrasson-Lavilledieu, Dordogne, France';
$hours = $settings['opening_hours'] ?? 'Lun - Sam : 8h00 - 19h00';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="/assets/images/logo1.png" alt="Extrême Nettoyage 19">
        <p>Nettoyage classique et nettoyage extrême pour particuliers et professionnels à Terrasson-Lavilledieu et ses environs. Intervention rapide, discrète et sans compromis sur la qualité.</p>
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
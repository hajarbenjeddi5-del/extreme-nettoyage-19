<?php
/** @var array $settings */
$currentUri = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$phone = $settings['phone'] ?? '+33 7 68 96 15 46';
?>
<header class="site-header">
  <div class="container nav">
    <a href="/" class="nav-brand">
      <img src="/assets/images/logo1.png" alt="Logo Extrême Nettoyage 19">
      <span class="name">Extrême Nettoyage 19<span>Propreté extrême, résultat maximum</span></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="/" class="<?= $currentUri === '' ? 'active' : '' ?>">Accueil</a>
      
      <a href="/services" class="<?= str_starts_with($currentUri, 'services') ? 'active' : '' ?>">Services</a>
      <a href="/galerie" class="<?= $currentUri === 'galerie' ? 'active' : '' ?>">Galerie</a>
      <a href="/temoignages" class="<?= $currentUri === 'temoignages' ? 'active' : '' ?>">Témoignages</a>
      <a href="/a-propos" class="<?= $currentUri === 'a-propos' ? 'active' : '' ?>">À propos</a>
      <a href="/contact" class="<?= $currentUri === 'contact' ? 'active' : '' ?>">Contact</a>
    </nav>

    <div class="nav-actions">
      <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" class="nav-call">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <?= htmlspecialchars($phone) ?>
      </a>
      <a href="/devis" class="btn btn-primary btn-sm">Devis gratuit</a>
      <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

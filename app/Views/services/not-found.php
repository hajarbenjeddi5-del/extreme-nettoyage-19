<?php
/** @var array $settings */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$heroTitle = 'Service introuvable';
$heroSubtitle = "Ce service n'existe pas ou n'est plus disponible.";
$breadcrumb = [['label' => 'Services', 'url' => '/services'], ['label' => 'Introuvable']];
require __DIR__ . '/../partials/page-hero.php';
?>
<section class="section">
  <div class="container">
    <div class="empty-state">
      <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
      <p>Nous n'avons pas trouvé ce service. Il a peut-être été renommé ou retiré.</p>
      <a href="/services" class="btn btn-primary" style="margin-top:24px;">Voir tous nos services</a>
    </div>
  </div>
</section>

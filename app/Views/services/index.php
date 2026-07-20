<?php
/** @var array $services */
/** @var array $categories */
/** @var array $settings */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$heroTitle = 'Nos Services';
$heroSubtitle = "Nettoyage classique et nettoyage extrême : une réponse adaptée à chaque besoin, du quotidien aux situations les plus délicates.";
$breadcrumb = [['label' => 'Services']];
require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="filter-chips" id="serviceFilters">
      <button class="filter-chip active" data-filter="all">Tous les services</button>
      <?php foreach ($categories as $cat): ?>
        <button class="filter-chip" data-filter="<?= htmlspecialchars($cat['slug']) ?>"><?= htmlspecialchars($cat['name']) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="grid-3">
      <?php foreach ($services as $service): ?>
  <?php $isExtreme = $service['category_slug'] === 'nettoyage-extreme'; ?>
  <div class="card service-card reveal" data-service-group="<?= htmlspecialchars($service['category_slug']) ?>" style="padding:0; overflow:hidden;">
    <div class="service-card-img-wrap" style="height:180px; background:var(--ice); overflow:hidden;">
      <?php if (!empty($service['banner_image'])): ?>
        <img src="<?= htmlspecialchars($service['banner_image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="service-card-img" style="width:100%; height:100%; object-fit:cover;">
      <?php else: ?>
        <img src="/assets/images/logo1.png" alt="<?= htmlspecialchars($service['title']) ?>" style="width:60%; height:60%; object-fit:contain; opacity:0.5; margin:20% 20%;">
      <?php endif; ?>
    </div>
    <div style="padding:24px;">
      <span class="tag <?= $isExtreme ? 'tag--extreme' : 'tag--classique' ?>"><?= htmlspecialchars($service['category_name']) ?></span>
      <h3><?= htmlspecialchars($service['title']) ?></h3>
      <p><?= htmlspecialchars($service['short_description'] ?? '') ?></p>
    </div>
  </div>
<?php endforeach; ?>

      <?php if (empty($services)): ?>
        <div class="empty-state" style="grid-column: 1 / -1;">
          <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
          <p>Aucun service disponible pour le moment.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<<section class="section section--ice">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Un besoin spécifique non listé ici ?</h2>
        <p>Décrivez-nous votre situation, nous vous proposons la solution adaptée.</p>
      </div>
      <a href="/devis" class="btn btn-primary">Demander un devis</a>
    </div>
  </div>
</section>
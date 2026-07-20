<?php
/** @var array $items */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var array $categories */
/** @var string|null $activeCategory */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$heroTitle = 'Galerie Avant / Après';
$heroSubtitle = "Nos réalisations en images : découvrez la transformation de chaque intervention, nettoyage classique comme nettoyage extrême.";
$breadcrumb = [['label' => 'Galerie']];

if (!function_exists('en19_query_with')) {
    function en19_query_with(array $overrides): string {
        $params = array_merge($_GET, $overrides);
        $params = array_filter($params, fn($v) => $v !== null && $v !== '');
        return '/galerie' . (!empty($params) ? '?' . http_build_query($params) : '');
    }
}

require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="filter-chips">
      <a href="<?= htmlspecialchars(en19_query_with(['categorie' => null, 'page' => null])) ?>"
         class="filter-chip <?= !$activeCategory ? 'active' : '' ?>">Toutes les réalisations</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= htmlspecialchars(en19_query_with(['categorie' => $cat['slug'], 'page' => null])) ?>"
           class="filter-chip <?= $activeCategory === $cat['slug'] ? 'active' : '' ?>"><?= htmlspecialchars($cat['name']) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($items)): ?>
    <div class="gallery-grid">
      <?php foreach ($items as $i => $item): ?>
        <div class="card gallery-card reveal">
          <div class="compare-slider">
            <div class="compare-media" data-compare>
              <span class="compare-label">Avant / Après</span>
              <img src="<?= htmlspecialchars($item['after_image']) ?>" alt="Après — <?= htmlspecialchars($item['title']) ?>" class="compare-img compare-img--after">
              <div class="compare-img--before-wrap">
                <img src="<?= htmlspecialchars($item['before_image']) ?>" alt="Avant — <?= htmlspecialchars($item['title']) ?>" class="compare-img compare-img--before">
              </div>
              <div class="compare-tags"><span>Avant</span><span>Après</span></div>
              <div class="compare-divider"></div>
              <div class="compare-handle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7l-5 5 5 5"/><path d="M16 7l5 5-5 5"/></svg>
              </div>
              <input type="range" class="compare-range" min="0" max="100" value="50" step="0.1"
                     aria-label="Curseur de comparaison avant / après — <?= htmlspecialchars($item['title']) ?>">
            </div>
          </div>
          <div class="gallery-info">
            <?php if (!empty($item['category_name'])): ?>
              <span class="cat"><?= htmlspecialchars($item['category_name']) ?></span>
            <?php endif; ?>
            <h3><?= htmlspecialchars($item['title']) ?></h3>
            <?php if (!empty($item['description'])): ?>
              <p><?= htmlspecialchars($item['description']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav class="pagination" aria-label="Pagination galerie">
        <?php if ($currentPage > 1): ?>
          <a href="<?= htmlspecialchars(en19_query_with(['page' => $currentPage - 1])) ?>">&larr;</a>
        <?php else: ?>
          <span class="disabled">&larr;</span>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php if ($p === $currentPage): ?>
            <span class="current"><?= $p ?></span>
          <?php else: ?>
            <a href="<?= htmlspecialchars(en19_query_with(['page' => $p])) ?>"><?= $p ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a href="<?= htmlspecialchars(en19_query_with(['page' => $currentPage + 1])) ?>">&rarr;</a>
        <?php else: ?>
          <span class="disabled">&rarr;</span>
        <?php endif; ?>
      </nav>
    <?php endif; ?>

    <?php else: ?>
      <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        <p>Aucune réalisation disponible pour cette catégorie pour le moment.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section--ice">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Votre situation pourrait ressembler à l'une de ces transformations ?</h2>
        <p>Demandez votre devis gratuit, réponse sous 24h.</p>
      </div>
      <a href="/devis" class="btn btn-primary">Demander un devis</a>
    </div>
  </div>
</section>

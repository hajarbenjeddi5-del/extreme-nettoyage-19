<?php
/**
 * Bandeau d'en-tête réutilisable pour les pages internes (hors accueil).
 * @var string $heroTitle
 * @var string|null $heroSubtitle
 * @var array $breadcrumb  Liste ['label' => string, 'url' => string|null]
 */
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Fil d'Ariane">
      <a href="/">Accueil</a>
      <?php foreach ($breadcrumb ?? [] as $crumb): ?>
        <span class="sep">/</span>
        <?php if (!empty($crumb['url'])): ?>
          <a href="<?= htmlspecialchars($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
        <?php else: ?>
          <span class="current"><?= htmlspecialchars($crumb['label']) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <h1><?= htmlspecialchars($heroTitle ?? '') ?></h1>
    <?php if (!empty($heroSubtitle)): ?>
      <p class="page-hero-subtitle"><?= htmlspecialchars($heroSubtitle) ?></p>
    <?php endif; ?>
  </div>
</section>

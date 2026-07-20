<?php
/** @var array $service */
/** @var array $related */
/** @var array $settings */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$isExtreme = $service['category_slug'] === 'nettoyage-extreme';

$advantages = [];
if (!empty($service['advantages'])) {
    $decoded = json_decode($service['advantages'], true);
    if (is_array($decoded)) {
        $advantages = $decoded;
    } else {
        $advantages = array_filter(array_map('trim', explode("\n", $service['advantages'])));
    }
}

$heroTitle = $service['title'];
$heroSubtitle = $service['short_description'] ?? null;
$breadcrumb = [
    ['label' => 'Services', 'url' => '/services'],
    ['label' => $service['title']],
];
require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container service-hero">
    <div class="reveal">
      <div class="service-banner">
        <?php if (!empty($service['banner_image'])): ?>
          <img src="<?= htmlspecialchars($service['banner_image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
        <?php else: ?>
          <img src="/assets/images/logo1.jpeg" alt="<?= htmlspecialchars($service['title']) ?>" style="object-fit:contain; background: var(--ice); padding: 60px;">
        <?php endif; ?>
      </div>

      <div style="margin-top:32px;">
        <span class="tag <?= $isExtreme ? 'tag--extreme' : 'tag--classique' ?>" style="display:inline-block;"><?= htmlspecialchars($service['category_name']) ?></span>
        <h2 style="margin-top:16px;">Description du service</h2>
        <p style="margin-top:16px; font-size:1.05rem; white-space: pre-line;"><?= htmlspecialchars($service['full_description'] ?? $service['short_description'] ?? '') ?></p>

        <?php if (!empty($advantages)): ?>
          <h3 style="margin-top:32px; margin-bottom:8px;">Ce qui est inclus</h3>
          <ul class="advantages-list">
            <?php foreach ($advantages as $advantage): ?>
              <li>
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                <span><?= htmlspecialchars(is_array($advantage) ? ($advantage['label'] ?? '') : $advantage) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <aside class="service-sidebar reveal">
      <h3>Pourquoi choisir Extrême Nettoyage 19 ?</h3>
      <ul>
        <li><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg> Devis gratuit sous 24h</li>
        <li><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg> Équipe assurée et discrète</li>
        <li><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg> Intervention rapide 7j/7</li>
      </ul>
      <a href="/devis" class="btn btn-primary btn-block">Demander un devis</a>
      <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $settings['phone'] ?? '')) ?>" class="btn btn-navy btn-block" style="margin-top:12px;">Appeler maintenant</a>
    </aside>
  </div>
</section>

<?php if (!empty($related)): ?>
<section class="section section--ice">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">À découvrir aussi</span>
      <h2>Autres services de cette catégorie</h2>
    </div>
    <div class="related-services">
      <?php foreach ($related as $r): ?>
        <div class="card service-card reveal">
          <span class="tag <?= $isExtreme ? 'tag--extreme' : 'tag--classique' ?>"><?= $isExtreme ? 'Extrême' : 'Classique' ?></span>
          <h3><?= htmlspecialchars($r['title']) ?></h3>
          <p><?= htmlspecialchars($r['short_description'] ?? '') ?></p>
          <a href="/services/<?= htmlspecialchars($r['slug']) ?>" class="link">
            En savoir plus
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

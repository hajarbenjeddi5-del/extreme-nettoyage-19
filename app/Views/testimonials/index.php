<?php
/** @var array $testimonials */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $total */
/** @var float $avgRating */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$heroTitle = 'Témoignages Clients';
$heroSubtitle = " Ce que nos clients, particuliers et professionnels, disent de nos interventions à Terrasson-Lavilledieu.";
$breadcrumb = [['label' => 'Témoignages']];

if (!function_exists('en19_testi_query_with')) {
    function en19_testi_query_with(array $overrides): string {
        $params = array_merge($_GET, $overrides);
        $params = array_filter($params, fn($v) => $v !== null && $v !== '');
        return '/temoignages' . (!empty($params) ? '?' . http_build_query($params) : '');
    }
}

require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="rating-summary">
      <span class="score"><?= htmlspecialchars((string) $avgRating) ?></span>
      <div>
        <div class="stars"><?= str_repeat('★', (int) round($avgRating)) . str_repeat('☆', 5 - (int) round($avgRating)) ?></div>
        <span class="count"><?= (int) $total ?> avis clients</span>
      </div>
    </div>

    <?php if (!empty($testimonials)): ?>
      <div class="testi-grid">
        <?php foreach ($testimonials as $t): ?>
          <div class="card testi-card reveal">
            <div class="testi-stars"><?= str_repeat('★', (int) $t['rating']) . str_repeat('☆', 5 - (int) $t['rating']) ?></div>
            <p class="quote">« <?= htmlspecialchars($t['content']) ?> »</p>
            <div class="testi-person">
              <div class="testi-avatar"><?= strtoupper(substr($t['client_name'], 0, 1)) ?></div>
              <div>
                <strong><?= htmlspecialchars($t['client_name']) ?></strong>
                <span><?= htmlspecialchars($t['client_city'] ?? '') ?><?= !empty($t['service_title']) ? ' · ' . htmlspecialchars($t['service_title']) : '' ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Pagination témoignages">
          <?php if ($currentPage > 1): ?>
            <a href="<?= htmlspecialchars(en19_testi_query_with(['page' => $currentPage - 1])) ?>">&larr;</a>
          <?php else: ?>
            <span class="disabled">&larr;</span>
          <?php endif; ?>
          <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p === $currentPage): ?>
              <span class="current"><?= $p ?></span>
            <?php else: ?>
              <a href="<?= htmlspecialchars(en19_testi_query_with(['page' => $p])) ?>"><?= $p ?></a>
            <?php endif; ?>
          <?php endfor; ?>
          <?php if ($currentPage < $totalPages): ?>
            <a href="<?= htmlspecialchars(en19_testi_query_with(['page' => $currentPage + 1])) ?>">&rarr;</a>
          <?php else: ?>
            <span class="disabled">&rarr;</span>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php else: ?>
      <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
        <p>Aucun témoignage disponible pour le moment.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section--ice">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Vous aussi, vous avez fait appel à nous ?</h2>
        <p>Partagez votre expérience en nous contactant, nous serions ravis de la publier ici.</p>
      </div>
      <a href="/contact" class="btn btn-primary">Laisser un avis</a>
    </div>
  </div>
</section>

<?php
/** @var array $testimonials */
/** @var int $currentPage */
/** @var int $totalPages */
/** @var int $total */
/** @var float $avgRating */

$extraCss = [
    '/assets/css/pages.css',
    '/assets/css/testimonials.css',
];
$extraJs = [];

$displayRating = number_format((float) $avgRating, 1, ',', ' ');

if (!function_exists('testimonialUrl')) {
    function testimonialUrl(int $page): string
    {
        return '/temoignages?' . http_build_query(['page' => $page]);
    }
}

if (!function_exists('testimonialInitials')) {
    function testimonialInitials(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name));
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: 'EN';
    }
}
?>

<!-- Hero -->
<section class="reviews-hero">
    <div class="reviews-hero__decoration reviews-hero__decoration--one"></div>
    <div class="reviews-hero__decoration reviews-hero__decoration--two"></div>

    <div class="container reviews-hero__content">
        <div class="reviews-hero__copy">
            <span class="reviews-eyebrow">Témoignages clients</span>

            <h1>Avis de nos clients</h1>
            <span class="reviews-title-line" aria-hidden="true"></span>

            <p>
                Découvrez les retours d'expérience de particuliers, syndics et
                entreprises ayant fait confiance à Extrême Nettoyage 19.
            </p>
        </div>

        <aside class="hero-rating" aria-label="Note moyenne des clients">
            <span class="hero-rating__label">Satisfaction client</span>

            <div class="hero-rating__score">
                <strong><?= htmlspecialchars($displayRating) ?></strong>
                <span>/ 5</span>
            </div>

            <div
                class="review-stars"
                role="img"
                aria-label="<?= htmlspecialchars($displayRating) ?> étoiles sur 5"
            >
                <?php for ($star = 1; $star <= 5; $star++): ?>
                    <span class="<?= $star <= round($avgRating) ? 'is-filled' : '' ?>">★</span>
                <?php endfor; ?>
            </div>

            <span class="hero-rating__caption">
                Basé sur <?= (int) $total ?> avis client<?= $total > 1 ? 's' : '' ?>
            </span>
        </aside>
    </div>
</section>

<!-- Review summary -->
<section class="review-summary-section" aria-label="Résumé des avis">
    <div class="container">
        <div class="google-review-summary">
            <div class="google-review-summary__badge" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2.5l2.89 5.85 6.46.94-4.67 4.55 1.1 6.43L12 17.23l-5.78 3.04 1.1-6.43-4.67-4.55 6.46-.94L12 2.5z"/>
                </svg>
            </div>

            <div class="google-review-summary__content">
                <span class="google-review-summary__label">
                    Note moyenne de nos clients
                </span>

                <div class="google-review-summary__rating">
                    <strong><?= htmlspecialchars($displayRating) ?></strong>

                    <div class="review-stars" aria-hidden="true">
                        <?php for ($star = 1; $star <= 5; $star++): ?>
                            <span class="<?= $star <= round($avgRating) ? 'is-filled' : '' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                </div>

                <span class="google-review-summary__count">
                    <?= (int) $total ?> avis vérifié<?= $total > 1 ? 's' : '' ?>
                </span>
            </div>

            <div class="google-review-summary__trust">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2l7 3v6c0 4.97-2.99 9.63-7 11-4.01-1.37-7-6.03-7-11V5l7-3z"/>
                    <path d="M8.5 12l2.2 2.2 4.8-5"/>
                </svg>
                <span>Avis clients vérifiés</span>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section">
    <div class="container">
        <header class="testimonials-heading">
            <span class="reviews-eyebrow">Ils nous font confiance</span>
            <h2>Des clients satisfaits, des résultats visibles</h2>
            <p>
                Chaque intervention est réalisée avec exigence, discrétion et
                respect des lieux comme des personnes.
            </p>
        </header>

        <?php if (!empty($testimonials)): ?>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                    <?php
                    $name = $testimonial['client_name'] ?? 'Client';
                    $city = $testimonial['client_city'] ?? '';
                    $photo = $testimonial['client_photo'] ?? '';
                    $rating = min(5, max(0, (int) ($testimonial['rating'] ?? 5)));
                    ?>

                    <article class="testimonial-card">
                        <span class="testimonial-card__quote" aria-hidden="true">“</span>

                        <header class="testimonial-card__header">
                            <div class="testimonial-avatar">
                                <?php if (!empty($photo)): ?>
                                    <img
                                        src="<?= htmlspecialchars($photo) ?>"
                                        alt="Photo de <?= htmlspecialchars($name) ?>"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <span aria-hidden="true">
                                        <?= htmlspecialchars(testimonialInitials($name)) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="testimonial-person">
                                <h3><?= htmlspecialchars($name) ?></h3>

                                <?php if (!empty($city)): ?>
                                    <span class="testimonial-person__city">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 21s7-6.1 7-12a7 7 0 10-14 0c0 5.9 7 12 7 12z"/>
                                            <circle cx="12" cy="9" r="2.5"/>
                                        </svg>
                                        <?= htmlspecialchars($city) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </header>

                        <div
                            class="review-stars testimonial-card__stars"
                            role="img"
                            aria-label="<?= $rating ?> étoiles sur 5"
                        >
                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                <span class="<?= $star <= $rating ? 'is-filled' : '' ?>">★</span>
                            <?php endfor; ?>
                        </div>

                        <blockquote>
                            <p>
                                « <?= htmlspecialchars($testimonial['content'] ?? '') ?> »
                            </p>
                        </blockquote>

                        <?php if (!empty($testimonial['service_title'])): ?>
                            <footer class="testimonial-card__service">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20 6L9 17l-5-5"/>
                                </svg>
                                <span>
                                    <?= htmlspecialchars($testimonial['service_title']) ?>
                                </span>
                            </footer>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="reviews-pagination" aria-label="Pagination des témoignages">
                    <?php if ($currentPage > 1): ?>
                        <a
                            class="reviews-pagination__arrow"
                            href="<?= htmlspecialchars(testimonialUrl($currentPage - 1)) ?>"
                            aria-label="Page précédente"
                        >
                            ←
                        </a>
                    <?php endif; ?>

                    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                        <?php if ($page === $currentPage): ?>
                            <span
                                class="reviews-pagination__page is-current"
                                aria-current="page"
                            >
                                <?= $page ?>
                            </span>
                        <?php else: ?>
                            <a
                                class="reviews-pagination__page"
                                href="<?= htmlspecialchars(testimonialUrl($page)) ?>"
                            >
                                <?= $page ?>
                            </a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a
                            class="reviews-pagination__arrow"
                            href="<?= htmlspecialchars(testimonialUrl($currentPage + 1)) ?>"
                            aria-label="Page suivante"
                        >
                            →
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="reviews-empty">
                <span aria-hidden="true">★</span>
                <h2>Les témoignages arrivent bientôt</h2>
                <p>
                    Nos clients pourront prochainement partager leur expérience.
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Trust banner -->
<section class="trust-banner-section">
    <div class="container">
        <div class="trust-banner">
            <div class="trust-banner__copy">
                <span class="trust-banner__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2l7 3v6c0 4.97-2.99 9.63-7 11-4.01-1.37-7-6.03-7-11V5l7-3z"/>
                        <path d="M8.5 12l2.2 2.2 4.8-5"/>
                    </svg>
                </span>

                <p>
                    Plus de <strong>100 interventions</strong> réalisées avec
                    sérieux, discrétion et professionnalisme.
                </p>
            </div>

            <ul class="trust-banner__benefits">
                <li><span>✓</span> Réactivité</li>
                <li><span>✓</span> Discrétion</li>
                <li><span>✓</span> Résultat garanti</li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="reviews-cta-section">
    <div class="container">
        <div class="reviews-cta">
            <div>
                <span class="reviews-eyebrow">Votre satisfaction compte</span>
                <h2>Vous avez fait appel à nos services ?</h2>
                <p>
                    Partagez votre expérience et aidez d'autres clients à choisir
                    une équipe de confiance.
                </p>
            </div>

            <a href="/contact" class="reviews-cta__button">
                Laisser un avis
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
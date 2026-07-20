<?php
/** @var array $settings */
/** @var float $avgRating */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$heroTitle = 'À propos d\'Extrême Nettoyage 19';
$heroSubtitle = "Une équipe agadirie spécialisée dans le nettoyage classique et le nettoyage extrême, engagée pour un résultat impeccable et un accompagnement humain.";
$breadcrumb = [['label' => 'À propos']];
require __DIR__ . '/../partials/page-hero.php';
?>

<!-- ======================== NOTRE HISTOIRE ======================== -->
<section class="section">
  <div class="container about-story">
    <div class="reveal" style="border-radius: var(--radius-lg); overflow:hidden; box-shadow: var(--shadow-lg);">
      <img src="/assets/images/logo.jpeg" alt="Extrême Nettoyage 19" style="width:100%; aspect-ratio: 1/1; object-fit:contain; background: var(--ice); padding: 40px;">
    </div>
    <div class="reveal">
      <span class="eyebrow">Notre histoire</span>
      <h2>Née d'une exigence : ne jamais transiger sur le résultat</h2>
      <p style="margin-top:18px; font-size:1.05rem;">Extrême Nettoyage 19 est née à Terrasson-Lavilledieu, en Dordogne, avec une conviction simple : le nettoyage professionnel ne se limite pas à l'entretien courant. Certaines situations — insalubrité, syndrome de Diogène, sinistres, décès — demandent une expertise, un matériel et surtout une posture humaine que peu d'entreprises proposent.</p>
      <p style="margin-top:14px; font-size:1.05rem;">Nous avons donc bâti deux pôles complémentaires : un service de nettoyage classique fiable au quotidien pour particuliers et professionnels, et une équipe dédiée aux interventions extrêmes, formée à traiter chaque situation avec méthode, discrétion et respect.</p>
      <div class="hero-actions" style="margin-top:28px;">
        <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="/services" class="btn btn-navy">Voir nos services</a>
      </div>
    </div>
  </div>
</section>

<!-- ======================== NOS VALEURS ======================== -->
<section class="section section--ice">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Nos valeurs</span>
      <h2>Ce qui guide chacune de nos interventions</h2>
    </div>
    <div class="values-grid">
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg></div>
        <h3>Discrétion</h3>
        <p>Véhicules et tenues neutres, communication confidentielle, respect total de votre vie privée.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 10-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 000-7.78z"/></svg></div>
        <h3>Respect humain</h3>
        <p>Une écoute attentive et sans jugement, en particulier dans les situations les plus sensibles.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg></div>
        <h3>Rigueur</h3>
        <p>Des protocoles précis, du matériel professionnel certifié et un contrôle qualité systématique.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
        <h3>Réactivité</h3>
        <p>Devis sous 24h et interventions rapides, y compris en urgence pour les sinistres.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
        <h3>Expertise</h3>
        <p>Une équipe formée aux techniques de désinfection, désodorisation et remise en état complète.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg></div>
        <h3>Transparence</h3>
        <p>Un devis clair et détaillé avant toute intervention, sans surprise sur la facture finale.</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================== CHIFFRES CLÉS ======================== -->
<section class="section section--navy">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Extrême Nettoyage 19 en chiffres</span>
      <h2>La confiance de nos clients, intervention après intervention</h2>
    </div>
    <div class="stat-band">
      <div><strong>500+</strong><span>Interventions réalisées</span></div>
      <div><strong>24h</strong><span>Délai de réponse devis</span></div>
      <div><strong><?= htmlspecialchars((string) $avgRating) ?>/5</strong><span>Note moyenne clients</span></div>
      <div><strong>7j/7</strong><span>Disponibilité urgences</span></div>
    </div>
  </div>
</section>

<!-- ======================== CTA ======================== -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2>Une situation à traiter, une question à poser ?</h2>
        <p>Notre équipe vous répond rapidement, en toute confidentialité.</p>
      </div>
      <a href="/contact" class="btn btn-primary">Nous contacter</a>
    </div>
  </div>
</section>

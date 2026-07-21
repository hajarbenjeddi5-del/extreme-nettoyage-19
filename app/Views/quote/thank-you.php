<?php
/** @var array $settings */
/** @var string|null $reference */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$whatsapp = $settings['whatsapp'] ?? '33768961546';
$phone    = $settings['phone']    ?? '+33 7 68 96 15 46';

$heroTitle = 'Demande envoyée avec succès';
$heroSubtitle = null;
$breadcrumb = [['label' => 'Devis', 'url' => '/devis'], ['label' => 'Merci']];
require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container">
    <div class="thank-you reveal">
      <div class="icon-circle">
        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
      </div>
      <h2>Merci, votre demande a bien été reçue !</h2>
      <p style="margin-top:14px; font-size:1.05rem;">Notre équipe va étudier votre demande et vous recontactera sous 24h ouvrées avec un devis clair et détaillé.</p>

      <?php if (!empty($reference)): ?>
        <div class="reference">Référence : <?= htmlspecialchars($reference) ?></div>
        <p style="font-size:0.9rem;">Conservez cette référence, elle vous permettra de suivre votre demande auprès de notre équipe.</p>
      <?php endif; ?>

      <div class="next-steps">
        <h3 style="margin-bottom:16px;">Et maintenant ?</h3>
        <ul>
          <li><span>1.</span><span><strong>Analyse de votre demande</strong> par notre équipe (sous 24h ouvrées).</span></li>
          <li><span>2.</span><span><strong>Contact téléphonique ou par email</strong> pour préciser les détails si besoin.</span></li>
          <li><span>3.</span><span><strong>Envoi du devis</strong> détaillé et sans engagement.</span></li>
          <li><span>4.</span><span><strong>Planification de l'intervention</strong> à la date qui vous convient.</span></li>
        </ul>
      </div>

      <div class="hero-actions" style="justify-content:center; margin-top:36px;">
        <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" class="btn btn-navy">Appeler maintenant</a>
        <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>" target="_blank" rel="noopener" class="btn btn-primary">Discuter sur WhatsApp</a>
        <a href="/" class="btn btn-outline" style="color:var(--navy); border-color: var(--border);">Retour à l'accueil</a>
      </div>
    </div>
  </div>
</section>

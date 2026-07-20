<?php
/** @var array $settings */
/** @var string $csrfToken */
/** @var array $errors */
/** @var array $old */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$phone = $settings['phone'] ?? '+212 6 00 00 00 00';
$whatsapp = $settings['whatsapp'] ?? '212600000000';
$email = $settings['email'] ?? 'contact@extreme-nettoyage19.ma';
$address = $settings['address'] ?? 'Terrasson-Lavilledieu, Dordogne, France';
$hours = $settings['opening_hours'] ?? 'Lun - Sam : 8h00 - 19h00';
$mapsEmbed = $settings['google_maps_embed'] ?? '';

$heroTitle = 'Contactez-nous';
$heroSubtitle = "Une question, une urgence, un projet ? Notre équipe vous répond rapidement par téléphone, WhatsApp, email ou via le formulaire ci-dessous.";
$breadcrumb = [['label' => 'Contact']];
require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container contact-grid">
    <div class="reveal">
      <span class="eyebrow">Nos coordonnées</span>
      <h2>Plusieurs façons de nous joindre</h2>

      <div class="contact-info-list">
        <div class="contact-info-item">
          <div class="icon-badge" style="width:44px;height:44px;margin-bottom:0;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <div>
            <h4>Téléphone</h4>
            <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>"><?= htmlspecialchars($phone) ?></a>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="icon-badge" style="width:44px;height:44px;margin-bottom:0;">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M17.47 14.38c-.28-.14-1.68-.83-1.94-.92-.26-.1-.45-.14-.64.14-.19.28-.74.92-.9 1.1-.17.19-.33.21-.61.07-.28-.14-1.19-.44-2.26-1.4-.84-.75-1.4-1.67-1.57-1.95-.16-.28-.02-.43.13-.57.13-.13.28-.33.42-.5.14-.16.19-.28.28-.47.1-.19.05-.35-.02-.5-.07-.14-.64-1.54-.87-2.11-.23-.55-.47-.48-.64-.49h-.55c-.19 0-.5.07-.76.35-.26.28-1 .98-1 2.4s1.02 2.78 1.17 2.97c.14.19 2.01 3.07 4.87 4.3.68.29 1.21.47 1.63.6.68.22 1.31.19 1.8.11.55-.08 1.68-.68 1.92-1.35.24-.66.24-1.23.16-1.35-.07-.12-.26-.19-.54-.33z"/><path d="M12.02 2C6.5 2 2 6.48 2 12c0 1.85.5 3.58 1.38 5.08L2 22l5.06-1.33A9.94 9.94 0 0 0 12.02 22C17.5 22 22 17.52 22 12S17.5 2 12.02 2zm0 18.15c-1.65 0-3.2-.46-4.52-1.26l-.32-.19-3 .79.8-2.92-.21-.3A8.11 8.11 0 0 1 3.85 12c0-4.5 3.67-8.15 8.17-8.15S20.15 7.5 20.15 12s-3.63 8.15-8.13 8.15z"/></svg>
          </div>
          <div>
            <h4>WhatsApp</h4>
            <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>" target="_blank" rel="noopener">Discuter sur WhatsApp</a>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="icon-badge" style="width:44px;height:44px;margin-bottom:0;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16v16H4z" opacity="0"/><path d="M3 8l9 6 9-6M4 4h16a1 1 0 011 1v14a1 1 0 01-1 1H4a1 1 0 01-1-1V5a1 1 0 011-1z"/></svg>
          </div>
          <div>
            <h4>Email</h4>
            <a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="icon-badge" style="width:44px;height:44px;margin-bottom:0;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <div>
            <h4>Adresse</h4>
            <p><?= htmlspecialchars($address) ?></p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="icon-badge" style="width:44px;height:44px;margin-bottom:0;">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <div>
            <h4>Horaires</h4>
            <p><?= htmlspecialchars($hours) ?></p>
          </div>
        </div>
      </div>

      <?php if (!empty($mapsEmbed)): ?>
        <div class="map-embed reveal"><?= $mapsEmbed /* contenu de confiance, saisi en back-office */ ?></div>
      <?php else: ?>
        <div class="map-embed reveal">
           <iframe src="https://www.google.com/maps?q=<?= urlencode($address) ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Localisation Extrême Nettoyage 19"></iframe>
        </div>
      <?php endif; ?>
    </div>

    <div class="reveal">
      <div class="contact-form-card">
        <h2 style="font-size:1.5rem;">Envoyez-nous un message</h2>
        <p style="margin-top:8px; margin-bottom:24px;">Nous vous répondons généralement sous quelques heures ouvrées.</p>

        <?php if (!empty($errors)): ?>
          <ul class="field-errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form action="/contact" method="POST" novalidate>
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
          <div class="form-row">
            <div class="field">
              <label for="full_name">Nom complet *</label>
              <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($old['fullName'] ?? '') ?>" required>
            </div>
            <div class="field">
              <label for="phone">Téléphone</label>
              <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>">
            </div>
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="subject">Sujet</label>
            <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($old['subject'] ?? '') ?>" placeholder="Ex : Demande d'information, réclamation, partenariat...">
          </div>
          <div class="field">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required placeholder="Décrivez votre demande..."><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Envoyer le message</button>
        </form>
      </div>
    </div>
  </div>
</section>

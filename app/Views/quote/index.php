<?php
/** @var array $services */
/** @var array $settings */
/** @var string $csrfToken */
/** @var array $errors */
/** @var array $old */
$extraCss = ['/assets/css/pages.css'];
$extraJs = [];
$phone    = $settings['phone']    ?? '+33 7 68 96 15 46';

$heroTitle = 'Demander un Devis Gratuit';
$heroSubtitle = "Décrivez votre besoin en quelques minutes, nous vous répondons avec un devis clair et détaillé sous 24h ouvrées.";
$breadcrumb = [['label' => 'Devis']];
require __DIR__ . '/../partials/page-hero.php';
?>

<section class="section">
  <div class="container" style="max-width: 880px;">

    <div class="trust-strip" style="border:none; padding-block:0; margin-bottom:36px;">
      <div class="container" style="padding-inline:0;">
        <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>100% gratuit et sans engagement</div>
        <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>Réponse sous 24h ouvrées</div>
        <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg>Discrétion garantie</div>
      </div>
    </div>

    <?php if (!empty($errors)): ?>
      <ul class="field-errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form class="quote-form-card reveal" action="/devis" method="POST" enctype="multipart/form-data" id="quoteForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

      <div class="form-section">
        <h3><span class="step-num">1</span> Vos coordonnées</h3>
        <div class="form-row">
          <div class="field">
            <label for="first_name">Prénom *</label>
            <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($old['firstName'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="last_name">Nom *</label>
            <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($old['lastName'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="phone">Téléphone *</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3><span class="step-num">2</span> Lieu de l'intervention</h3>
        <div class="field">
          <label for="address">Adresse</label>
          <input type="text" id="address" name="address" value="<?= htmlspecialchars($old['address'] ?? '') ?>" placeholder="Rue, quartier...">
        </div>
        <div class="field">
          <label for="city">Ville</label>
          <input type="text" id="city" name="city" value="<?= htmlspecialchars($old['city'] ?? '') ?>" placeholder="Terrasson-Lavilledieu, Brive-la-Gaillarde...">
        </div>
      </div>

      <div class="form-section">
        <h3><span class="step-num">3</span> Votre besoin</h3>
        <div class="form-row">
          <div class="field">
            <label for="service_id">Type de service</label>
            <select id="service_id" name="service_id">
              <option value="">Sélectionner un service (optionnel)</option>
              <?php $currentCategory = null; foreach ($services as $service): ?>
                <?php if ($currentCategory !== $service['category_name']): ?>
                  <?php if ($currentCategory !== null): ?></optgroup><?php endif; ?>
                  <optgroup label="<?= htmlspecialchars($service['category_name']) ?>">
                  <?php $currentCategory = $service['category_name']; ?>
                <?php endif; ?>
                <option value="<?= (int) $service['id'] ?>" <?= (isset($old['serviceId']) && (int) $old['serviceId'] === (int) $service['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($service['title']) ?>
                </option>
              <?php endforeach; if ($currentCategory !== null): ?></optgroup><?php endif; ?>
            </select>
          </div>
          <div class="field">
            <label for="surface_m2">Surface approximative (m²)</label>
            <input type="number" id="surface_m2" name="surface_m2" min="0" step="0.5" value="<?= htmlspecialchars($old['surface'] ?? '') ?>">
          </div>
        </div>
        <div class="field">
          <label for="desired_date">Date souhaitée</label>
          <input type="date" id="desired_date" name="desired_date" value="<?= htmlspecialchars($old['desiredDate'] ?? '') ?>">
        </div>
        <div class="field">
          <label for="description">Description de votre besoin *</label>
          <textarea id="description" name="description" required placeholder="Décrivez la situation : type de nettoyage, urgence, particularités..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="form-section">
        <h3><span class="step-num">4</span> Photos (facultatif)</h3>
        <label class="file-drop" for="photos">
          <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><path d="M17 8l-5-5-5 5"/><path d="M12 3v12"/></svg>
          <p>Cliquez pour ajouter jusqu'à 5 photos (JPEG, PNG, WebP — 5 Mo max chacune)</p>
          <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple style="display:none;">
        </label>
        <div class="file-preview-list" id="filePreviewList"></div>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Envoyer ma demande de devis</button>
    </form>

    <p style="text-align:center; margin-top:24px; font-size:0.9rem;">
      Besoin d'une réponse immédiate ? Appelez-nous au
      <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" style="color:var(--green-dark); font-weight:600;"><?= htmlspecialchars($phone) ?></a>
    </p>
  </div>
</section>
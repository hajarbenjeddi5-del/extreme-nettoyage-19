<?php
/** @var array $services */
/** @var array $testimonials */
/** @var array $settings */
/** @var string $csrfToken */
$extraCss = ['/assets/css/home.css'];
$extraJs = [];
?>

<!-- ============================= HERO ============================= -->
<section class="hero">
  <div class="hero-before"></div>
  <div class="hero-after"></div>
  

  <div class="hero-content">
    <div class="hero-inner">
      
      <h1>Propreté <em>Extrême</em>,<br>Résultat Maximum</h1>
      <p class="lead">Des interventions rigoureuses pour votre maison, vos bureaux, ou les situations les plus délicates : insalubrité, Diogène, sinistres. Une équipe formée, discrète et équipée.</p>
      <div class="hero-actions">
        <a href="/devis" class="btn btn-primary">Demander un devis gratuit</a>
        <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $settings['phone'] ?? '')) ?>" class="btn btn-outline">Appeler maintenant</a>
      </div>
      <div class="hero-stats">
     <div><strong class="counter" data-target="500" data-suffix="+">0</strong><span>Interventions réalisées</span></div>
     <div><strong class="counter" data-target="24" data-suffix="h">0</strong><span>Délai de réponse devis</span></div>
     <div><strong class="counter" data-target="4.9" data-suffix="/5" data-decimals="1">0</strong><span>Satisfaction client</span></div>
     </div>
    </div>

    <div class="hero-quote-card reveal">
  <h3>Devis gratuit en 2 minutes</h3>
  <p>Réponse sous 24h ouvrées.</p>

  <div class="hero-quote-trust">
    <span><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>100% gratuit</span>
    <span><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>Sous 24h</span>
    <span><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg>Sans engagement</span>
  </div>

  <form id="heroQuoteForm" novalidate>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? '') ?>">
    <div class="field field--icon">
      <label for="hero_full_name">Nom complet *</label>
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <input type="text" id="hero_full_name" name="full_name" required>
    </div>
    <div class="field field--icon">
      <label for="hero_phone">Téléphone *</label>
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      <input type="tel" id="hero_phone" name="phone" required>
    </div>
    <div class="field field--icon">
      <label for="hero_email">Email *</label>
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 6l-10 7L2 6"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
      <input type="email" id="hero_email" name="email" required>
    </div>
    <div class="field">
      <label for="hero_description">Votre besoin *</label>
      <textarea id="hero_description" name="description" required placeholder="Décrivez brièvement votre besoin (type de nettoyage, surface, urgence...)"></textarea>
    </div>
    <button type="submit" class="btn btn-primary btn-block">Envoyer ma demande</button>
    <div class="hero-quote-form-msg" id="heroQuoteFormMsg"></div>
  </form>
</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const counters = document.querySelectorAll('.counter');
  const animate = (el) => {
    const target = parseFloat(el.dataset.target);
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const suffix = el.dataset.suffix || '';
    const duration = 1400;
    const start = performance.now();

    const step = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = target * eased;
      el.textContent = value.toFixed(decimals) + suffix;
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animate(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });

  counters.forEach(c => observer.observe(c));
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('heroQuoteForm');
  const msgBox = document.getElementById('heroQuoteFormMsg');
  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const fullName = form.full_name.value.trim();
    const parts = fullName.split(/\s+/);
    const firstName = parts[0] || '';
    const lastName = parts.length > 1 ? parts.slice(1).join(' ') : parts[0] || '';

    const formData = new FormData();
    formData.append('csrf_token', form.csrf_token.value);
    formData.append('first_name', firstName);
    formData.append('last_name', lastName);
    formData.append('phone', form.phone.value.trim());
    formData.append('email', form.email.value.trim());
    formData.append('description', form.description.value.trim());

    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Envoi en cours...';
    msgBox.className = 'hero-quote-form-msg';

    try {
      const res = await fetch('/devis', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
      });
      const data = await res.json();

      if (data.success) {
        msgBox.textContent = 'Merci ! Votre demande a bien été envoyée (réf. ' + data.reference + '). Nous vous répondons sous 24h.';
        msgBox.classList.add('show', 'success');
        form.reset();
      } else {
        msgBox.textContent = (data.errors && data.errors[0]) || "Une erreur est survenue. Merci de réessayer.";
        msgBox.classList.add('show', 'error');
      }
    } catch (err) {
      msgBox.textContent = "Impossible d'envoyer la demande. Vérifiez votre connexion et réessayez.";
      msgBox.classList.add('show', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Envoyer ma demande';
    }
  });
});
</script>

<!-- ======================== BANDEAU CONFIANCE ======================== -->
<div class="trust-strip">
  <div class="container">
    <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>Équipe assurée &amp; formée</div>
    <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l3 6 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></svg>Produits professionnels certifiés</div>
    <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>Intervention rapide 7j/7</div>
    <div class="trust-item"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg>Discrétion garantie</div>
  </div>
</div>

<!-- ======================== PRÉSENTATION ======================== -->
<section class="section">
  <div class="container grid-2">
    <div class="reveal">
      <span class="eyebrow">Qui sommes-nous</span>
      <h2>Une expertise complète, du nettoyage courant aux situations extrêmes</h2>
      <p style="margin-top:18px; font-size:1.05rem;">Extrême Nettoyage 19 accompagne particuliers, syndics et entreprises de Terrasson-Lavilledieu, Dordogne, France, avec deux pôles d'intervention complémentaires : un service de nettoyage classique fiable au quotidien, et une équipe spécialisée dans les nettoyages extrêmes  insalubrité, syndrome de Diogène, sinistres et décès  traités avec méthode, matériel adapté et respect absolu des personnes concernées.</p>
      <div class="hero-actions" style="margin-top:28px;">
        <a href="/a-propos" class="btn btn-navy">Découvrir l'entreprise</a>
      </div>
    </div>
    <div class="reveal" style="border-radius: var(--radius-lg); overflow:hidden; box-shadow: var(--shadow-lg);">
      <img src="/assets/images/logo1.png" alt="Extrême Nettoyage 19" style="width:100%; aspect-ratio: 1/1; object-fit:contain; background: var(--ice); padding: 40px;">
    </div>
  </div>
</section>

<!-- ======================== POURQUOI NOUS CHOISIR ======================== -->
<section class="section section--ice">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Pourquoi nous choisir</span>
      <h2>Un partenaire de confiance, jusque dans les situations les plus difficiles</h2>
    </div>
    <div class="why-grid">
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg></div>
        <h3>Devis clair sous 24h</h3>
        <p>Une réponse rapide et sans surprise, avant toute intervention.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4.5 8-11V5l-8-3-8 3v6c0 6.5 8 11 8 11z"/></svg></div>
        <h3>Discrétion totale</h3>
        <p>Véhicules et tenues neutres pour les interventions sensibles.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg></div>
        <h3>Équipement spécialisé</h3>
        <p>Matériel professionnel pour la désinfection et la désodorisation.</p>
      </div>
      <div class="card why-card reveal">
        <div class="icon-badge"><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 10-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 000-7.78z"/></svg></div>
        <h3>Accompagnement humain</h3>
        <p>Une équipe formée à l'écoute des situations les plus délicates.</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================== SERVICES ======================== -->
<section class="section" id="services">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Nos services</span>
      <h2>Deux expertises, une seule exigence de résultat</h2>
      <p>Du nettoyage régulier à l'intervention extrême, chaque prestation est adaptée à votre situation.</p>
    </div>

    <div class="service-tabs">
      <button class="service-tab active" data-tab-target="all">Tous les services</button>
      <button class="service-tab" data-tab-target="nettoyage-classique">Nettoyage classique</button>
      <button class="service-tab" data-tab-target="nettoyage-extreme">Nettoyage extrême</button>
    </div>

    <div class="grid-3">
  <?php $svcIndex = 0; foreach ($services as $service): $svcIndex++; ?>
  <?php $isExtreme = $service['category_slug'] === 'nettoyage-extreme'; ?>
  <div class="card service-card reveal <?= $svcIndex > 3 ? 'extra-service-card' : '' ?>"
       data-service-group="<?= htmlspecialchars($service['category_slug']) ?>"
       style="padding:0; overflow:hidden; <?= $svcIndex > 3 ? 'display:none;' : '' ?>">
    <div class="service-card-img-wrap" style="height:180px; background:var(--ice); overflow:hidden;">
      <?php if (!empty($service['banner_image'])): ?>
        <img src="<?= htmlspecialchars($service['banner_image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="service-card-img" style="width:100%; height:100%; object-fit:cover;">
      <?php else: ?>
        <img src="/assets/images/logo1.png" alt="<?= htmlspecialchars($service['title']) ?>" style="width:60%; height:60%; object-fit:contain; opacity:0.5; margin:20% 20%;">
      <?php endif; ?>
    </div>
    <div style="padding:24px;">
      <span class="tag <?= $isExtreme ? 'tag--extreme' : 'tag--classique' ?>"><?= $isExtreme ? 'Extrême' : 'Classique' ?></span>
      <h3><?= htmlspecialchars($service['title']) ?></h3>
      <p><?= htmlspecialchars($service['short_description'] ?? '') ?></p>
    </div>
  </div>
  <?php endforeach; ?>


      <?php if (empty($services)): ?>
        <?php
        // Repli statique tant que la base de données n'est pas encore alimentée.
        $fallback = [
          ['title' => 'Nettoyage Maison', 'desc' => 'Un intérieur impeccable du sol au plafond.', 'slug' => 'nettoyage-maison', 'extreme' => false],
          ['title' => 'Nettoyage Bureaux', 'desc' => 'Un environnement de travail sain et professionnel.', 'slug' => 'nettoyage-bureaux', 'extreme' => false],
          ['title' => 'Nettoyage Vitres', 'desc' => 'Vitres et baies vitrées sans traces.', 'slug' => 'nettoyage-vitres', 'extreme' => false],
          ['title' => 'Syndrome de Diogène', 'desc' => 'Intervention discrète, humaine et complète.', 'slug' => 'syndrome-de-diogene', 'extreme' => true],
          ['title' => 'Nettoyage Après Sinistre', 'desc' => 'Remise en état après un sinistre.', 'slug' => 'nettoyage-apres-sinistre', 'extreme' => true],
          ['title' => 'Désinfection', 'desc' => 'Élimination des bactéries, virus et nuisibles.', 'slug' => 'desinfection', 'extreme' => true],
        ];
        foreach ($fallback as $service):
        ?>
        <div class="card service-card reveal" data-service-group="<?= $service['extreme'] ? 'nettoyage-extreme' : 'nettoyage-classique' ?>" style="padding:0; overflow:hidden;">
          <div class="service-card-img-wrap" style="height:180px; background:var(--ice); overflow:hidden;">
            <img src="/assets/images/logo1.png" alt="<?= htmlspecialchars($service['title']) ?>" style="width:60%; height:60%; object-fit:contain; opacity:0.5; margin:20% 20%;">
          </div>
          <div style="padding:24px;">
            <span class="tag <?= $service['extreme'] ? 'tag--extreme' : 'tag--classique' ?>"><?= $service['extreme'] ? 'Extrême' : 'Classique' ?></span>
            <h3><?= htmlspecialchars($service['title']) ?></h3>
            <p><?= htmlspecialchars($service['desc']) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div style="text-align:center; margin-top:44px;">
      <a href="/services" class="btn btn-navy">Voir tous nos services</a>
    </div>
  </div>
</section>

<!-- ======================== PROCESSUS ======================== -->
<section class="section section--navy">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Notre processus</span>
      <h2>Une intervention structurée, à chaque étape</h2>
    </div>
    <div class="process-list">
      <div class="process-step reveal">
        <span class="num">01</span>
        <h3>Prise de contact</h3>
        <p>Vous décrivez votre besoin par téléphone, WhatsApp ou formulaire.</p>
      </div>
      <div class="process-step reveal">
        <span class="num">02</span>
        <h3>Évaluation &amp; devis</h3>
        <p>Diagnostic sur place ou par photos, devis gratuit sous 24h.</p>
      </div>
      <div class="process-step reveal">
        <span class="num">03</span>
        <h3>Intervention</h3>
        <p>Notre équipe intervient avec le matériel et les protocoles adaptés.</p>
      </div>
      <div class="process-step reveal">
        <span class="num">04</span>
        <h3>Contrôle qualité</h3>
        <p>Vérification finale et validation avec vous avant remise des lieux.</p>
      </div>
    </div>
  </div>
</section>



<!-- ======================== FAQ ======================== -->
<section class="section section--ice">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Questions fréquentes</span>
      <h2>Tout ce qu'il faut savoir avant de nous contacter</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item open">
        <button class="faq-question">Intervenez-vous en urgence ?<span class="icon">+</span></button>
        <div class="faq-answer"><p>Oui, nous proposons des interventions rapides, y compris pour les sinistres et situations urgentes, selon disponibilité de nos équipes.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Le devis est-il vraiment gratuit ?<span class="icon">+</span></button>
        <div class="faq-answer"><p>Oui, chaque demande de devis est gratuite et sans engagement. Nous répondons sous 24h ouvrées.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Comment se déroule une intervention Diogène ou insalubrité ?<span class="icon">+</span></button>
        <div class="faq-answer"><p>Après un diagnostic discret, notre équipe intervient avec un protocole dédié : tri, débarras, désinfection et désodorisation, dans le respect des personnes concernées.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question">Travaillez-vous avec les particuliers et les professionnels ?<span class="icon">+</span></button>
        <div class="faq-answer"><p>Oui, nous intervenons aussi bien pour des particuliers que pour des syndics, entreprises et commerces.</p></div>
      </div>
    </div>
  </div>
</section>


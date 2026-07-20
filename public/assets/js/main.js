/**
 * Extrême Nettoyage 19 — interactions front-end (vanilla JS, sans dépendances)
 */
document.addEventListener('DOMContentLoaded', () => {

  /* ---- Menu mobile ---- */
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks = document.querySelector('.nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      navToggle.classList.toggle('active');
      navToggle.setAttribute('aria-expanded', navLinks.classList.contains('open'));
    });
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => navLinks.classList.remove('open'));
    });
  }

  /* ---- En-tête : ombre au scroll ---- */
  const header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.style.boxShadow = window.scrollY > 12 ? '0 4px 20px rgba(10,43,92,0.08)' : 'none';
    }, { passive: true });
  }

  /* ---- Révélation au scroll (IntersectionObserver) ---- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(el => observer.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

 /* ---- Onglets de services (Classique / Extrême) + limite 3 par filtre ---- */
  const tabs = document.querySelectorAll('.service-tab');
  const panels = document.querySelectorAll('[data-service-group]');
  const showAllBtn = document.getElementById('showAllServicesBtn');
  const SERVICE_LIMIT = 3;
  let currentFilter = 'all';
  let servicesExpanded = false;

  function applyServiceFilter() {
    let shown = 0;
    panels.forEach(panel => {
      const matches = currentFilter === 'all' || panel.dataset.serviceGroup === currentFilter;
      if (!matches) {
        panel.style.display = 'none';
        return;
      }
      if (servicesExpanded || shown < SERVICE_LIMIT) {
        panel.style.display = '';
        shown++;
      } else {
        panel.style.display = 'none';
      }
    });
    if (showAllBtn) {
      showAllBtn.textContent = servicesExpanded ? 'Voir moins' : 'Voir tous nos services';
    }
  }

  if (tabs.length && panels.length) {
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        currentFilter = tab.dataset.tabTarget;
        servicesExpanded = false;
        applyServiceFilter();
      });
    });
    applyServiceFilter();
  }

  if (showAllBtn) {
    showAllBtn.addEventListener('click', () => {
      servicesExpanded = !servicesExpanded;
      applyServiceFilter();
    });
  }

  /* ---- Accordéon FAQ ---- */
  document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
      if (!wasOpen) item.classList.add('open');
    });
  });

  /* ---- Curseur de comparaison Avant / Après (galerie) ---- */
  document.querySelectorAll('[data-compare]').forEach(media => {
    const range = media.querySelector('.compare-range');
    if (!range) return;

    const setPosition = (value) => {
      const pos = Math.min(100, Math.max(0, value));
      media.style.setProperty('--pos', pos + '%');
    };

    setPosition(range.value);
    range.addEventListener('input', () => setPosition(range.value));

    const startDrag = () => media.classList.add('is-dragging');
    const stopDrag = () => media.classList.remove('is-dragging');
    range.addEventListener('pointerdown', startDrag);
    window.addEventListener('pointerup', stopDrag);
    range.addEventListener('touchstart', startDrag, { passive: true });
    window.addEventListener('touchend', stopDrag);

    /* Clic n'importe où sur la carte : déplacer le curseur à cet endroit */
    media.addEventListener('click', (e) => {
      if (e.target === range) return;
      const rect = media.getBoundingClientRect();
      const pct = ((e.clientX - rect.left) / rect.width) * 100;
      range.value = pct;
      setPosition(pct);
    });
  });

  /* ---- Filtres de la page Services (déplacé ici : la CSP bloque les <script> inline) ---- */
  const serviceFilterBox = document.getElementById('serviceFilters');
  const serviceCards = document.querySelectorAll('[data-service-group]');
  if (serviceFilterBox && serviceCards.length) {
    const filterChips = serviceFilterBox.querySelectorAll('.filter-chip');
    filterChips.forEach(chip => {
      chip.type = 'button';
      chip.addEventListener('click', () => {
        filterChips.forEach(c => c.classList.remove('active'));
        chip.classList.add('active');
        const filter = chip.dataset.filter;
        serviceCards.forEach(card => {
          card.style.display = (filter === 'all' || card.dataset.serviceGroup === filter) ? '' : 'none';
        });
      });
    });
  }

  /* ---- Formulaire de devis : aperçu des fichiers + validation (déplacé ici : CSP) ---- */
  const photosInput = document.getElementById('photos');
  const filePreviewList = document.getElementById('filePreviewList');
  if (photosInput && filePreviewList) {
    photosInput.addEventListener('change', () => {
      filePreviewList.innerHTML = '';
      Array.from(photosInput.files).slice(0, 5).forEach(file => {
        const span = document.createElement('span');
        span.textContent = file.name;
        filePreviewList.appendChild(span);
      });
    });
  }

  const quoteForm = document.getElementById('quoteForm');
  if (quoteForm) {
    quoteForm.addEventListener('submit', (e) => {
      const requiredFields = quoteForm.querySelectorAll('[required]');
      let valid = true;
      requiredFields.forEach(field => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#e05353';
        } else {
          field.style.borderColor = '';
        }
      });
      if (!valid) e.preventDefault();
    });
  }

  /* ---- Validation légère du formulaire de contact rapide ---- */
  const quickForm = document.querySelector('#quick-contact-form');
  if (quickForm) {
    quickForm.addEventListener('submit', (e) => {
      const requiredFields = quickForm.querySelectorAll('[required]');
      let valid = true;
      requiredFields.forEach(field => {
        if (!field.value.trim()) {
          valid = false;
          field.style.borderColor = '#e05353';
        } else {
          field.style.borderColor = '';
        }
      });
      if (!valid) {
        e.preventDefault();
      }
    });
  }

});
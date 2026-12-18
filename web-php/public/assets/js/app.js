document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.querySelector('#symptomSearch');
  const cards = [...document.querySelectorAll('.symptom-card')];
  const selectedCount = document.querySelector('#selectedCount');
  const animatedElements = [...document.querySelectorAll('[data-animate]')];
  const loadingOverlay = document.querySelector('#loadingOverlay');
  const loadingForms = [...document.querySelectorAll('[data-loading-submit]')];
  const tiltElements = [...document.querySelectorAll('[data-tilt]')];

  const refreshCount = () => {
    if (!selectedCount) return;
    selectedCount.textContent = String(document.querySelectorAll('.symptom-card input:checked').length);
  };

  const filterSymptoms = () => {
    if (!searchInput) return;
    const term = searchInput.value.trim().toLowerCase();

    cards.forEach((card) => {
      const haystack = card.dataset.filter || '';
      card.style.display = haystack.includes(term) ? '' : 'none';
    });
  };

  cards.forEach((card) => {
    const input = card.querySelector('input');
    if (!input) return;
    input.addEventListener('change', refreshCount);
  });

  if (searchInput) {
    searchInput.addEventListener('input', filterSymptoms);
  }

  animatedElements.forEach((element, index) => {
    const delay = Math.min(index * 45, 600);
    window.setTimeout(() => {
      element.classList.add('is-visible');
    }, 120 + delay);
  });

  cards.forEach((card, index) => {
    card.style.transitionDelay = `${Math.min(index * 18, 320)}ms`;
  });

  loadingForms.forEach((form) => {
    form.addEventListener('submit', () => {
      if (!loadingOverlay) return;
      loadingOverlay.classList.add('is-visible');
      loadingOverlay.setAttribute('aria-hidden', 'false');
    });
  });

  tiltElements.forEach((element) => {
    const limit = 7;

    element.addEventListener('mousemove', (event) => {
      const rect = element.getBoundingClientRect();
      const px = (event.clientX - rect.left) / rect.width;
      const py = (event.clientY - rect.top) / rect.height;
      const rotateY = (px - 0.5) * limit;
      const rotateX = (0.5 - py) * limit;

      element.style.transform = `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-2px)`;
    });

    element.addEventListener('mouseleave', () => {
      element.style.transform = '';
    });
  });

  refreshCount();

  // NLP Auto-check symptoms
  const nlpMappedSymptoms = document.querySelectorAll('.mapping-card');
  if (nlpMappedSymptoms.length > 0) {
    nlpMappedSymptoms.forEach((card) => {
      const code = card.querySelector('.mapping-code')?.textContent.trim();
      if (code) {
        const checkbox = document.querySelector(`input[value="${code}"]`);
        if (checkbox) {
          checkbox.checked = true;
        }
      }
    });
    refreshCount();
  }

  // Smooth scroll to results
  const nlpResults = document.querySelector('.nlp-results');
  if (nlpResults) {
    setTimeout(() => {
      nlpResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 300);
  }
});

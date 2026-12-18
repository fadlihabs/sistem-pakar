document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Sidebar Drawer
  const sidebar = document.querySelector('#appSidebar');
  const backdrop = document.querySelector('#sidebarBackdrop');
  const openBtn = document.querySelector('#sidebarOpenBtn');
  const closeBtn = document.querySelector('#sidebarCloseBtn');

  const toggleSidebar = (open) => {
    if (!sidebar || !backdrop) return;
    sidebar.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
  };

  if (openBtn) openBtn.addEventListener('click', () => toggleSidebar(true));
  if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
  if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') toggleSidebar(false);
  });

  // 2. Loading Overlay on Form Submit
  const loadingOverlay = document.querySelector('#loadingOverlay');
  document.querySelectorAll('[data-loading-submit]').forEach((form) => {
    form.addEventListener('submit', () => {
      if (!loadingOverlay) return;
      loadingOverlay.classList.add('is-visible');
      loadingOverlay.setAttribute('aria-hidden', 'false');
    });
  });

  // 3. Example NLP Quick-Fill Chips
  document.querySelectorAll('[data-nlp-example]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const targetId = chip.getAttribute('data-target') || 'nlpInput';
      const textarea = document.getElementById(targetId);
      if (!textarea) return;
      textarea.value = chip.getAttribute('data-nlp-example') || '';
      textarea.focus();
    });
  });

  // 4. Diagnosis Page: Symptom Grid Search, Category Filter & Sticky Summary
  const symptomGrid = document.querySelector('#symptomGrid');
  const symptomSearch = document.querySelector('#symptomSearch');
  const categoryTabs = [...document.querySelectorAll('[data-category-tab]')];
  const selectedCountEl = document.querySelector('#selectedCount');
  const selectedChipsEl = document.querySelector('#selectedChips');
  const summaryEmptyEl = document.querySelector('#summaryEmpty');
  const clearSelectionBtn = document.querySelector('#clearSelectionBtn');
  const symptomEmptyEl = document.querySelector('#symptomEmpty');

  let activeCategory = 'all';

  if (symptomGrid) {
    const cards = [...symptomGrid.querySelectorAll('.symptom-card')];

    const syncSummary = () => {
      const checkedCards = cards.filter((card) => {
        const input = card.querySelector('input[type="checkbox"]');
        const isChecked = Boolean(input && input.checked);
        card.classList.toggle('is-selected', isChecked);
        return isChecked;
      });

      if (selectedCountEl) {
        selectedCountEl.textContent = String(checkedCards.length);
      }

      if (selectedChipsEl) {
        selectedChipsEl.innerHTML = '';

        checkedCards.forEach((card) => {
          const code = card.dataset.code || '';
          const name = card.dataset.name || '';
          const chip = document.createElement('div');
          chip.className = 'selected-chip';

          const info = document.createElement('div');
          info.className = 'selected-chip__info';

          const badge = document.createElement('span');
          badge.className = 'code-badge';
          badge.textContent = code;

          const text = document.createElement('span');
          text.className = 'selected-chip__text';
          text.textContent = name;
          text.title = `${code} — ${name}`;

          info.appendChild(badge);
          info.appendChild(text);

          const removeBtn = document.createElement('button');
          removeBtn.type = 'button';
          removeBtn.className = 'selected-chip__remove';
          removeBtn.setAttribute('aria-label', `Hapus ${code}`);
          removeBtn.textContent = '×';
          removeBtn.addEventListener('click', () => {
            const input = card.querySelector('input[type="checkbox"]');
            if (input) {
              input.checked = false;
              syncSummary();
            }
          });

          chip.appendChild(info);
          chip.appendChild(removeBtn);
          selectedChipsEl.appendChild(chip);
        });
      }

      if (summaryEmptyEl) {
        summaryEmptyEl.style.display = checkedCards.length === 0 ? '' : 'none';
      }
    };

    const filterCards = () => {
      const query = (symptomSearch ? symptomSearch.value : '').trim().toLowerCase();
      let visibleCount = 0;

      cards.forEach((card) => {
        const haystack = (card.dataset.filter || '').toLowerCase();
        const cat = card.dataset.category || 'all';
        const matchText = query === '' || haystack.includes(query);
        const matchCat = activeCategory === 'all' || cat === activeCategory;
        const visible = matchText && matchCat;
        card.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
      });

      if (symptomEmptyEl) {
        symptomEmptyEl.style.display = visibleCount === 0 ? '' : 'none';
      }
    };

    cards.forEach((card) => {
      const input = card.querySelector('input[type="checkbox"]');
      if (input) {
        input.addEventListener('change', syncSummary);
      }
    });

    if (symptomSearch) {
      symptomSearch.addEventListener('input', filterCards);
    }

    categoryTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        activeCategory = tab.getAttribute('data-category-tab') || 'all';
        categoryTabs.forEach((btn) => btn.classList.toggle('is-active', btn === tab));
        filterCards();
      });
    });

    if (clearSelectionBtn) {
      clearSelectionBtn.addEventListener('click', () => {
        cards.forEach((card) => {
          const input = card.querySelector('input[type="checkbox"]');
          if (input) input.checked = false;
        });
        syncSummary();
      });
    }

    syncSummary();
    filterCards();
  }

  // 5. Generic Client-Side Filter for Data Gejala, Kerusakan, and Aturan Pages
  const filterableContainer = document.querySelector('[data-filter-container]');
  const tableSearchInput = document.querySelector('#tableSearch');
  const tableCategoryTabs = [...document.querySelectorAll('[data-table-category]')];
  const filterCountEl = document.querySelector('#filterCount');
  const filterEmptyRow = document.querySelector('#filterEmptyState');

  if (filterableContainer) {
    const items = [...filterableContainer.querySelectorAll('[data-filter-item]')];
    let activeTableCat = 'all';

    const runTableFilter = () => {
      const term = (tableSearchInput ? tableSearchInput.value : '').trim().toLowerCase();
      let shown = 0;

      items.forEach((item) => {
        const hay = (item.getAttribute('data-filter-text') || '').toLowerCase();
        const cat = item.getAttribute('data-filter-cat') || 'all';
        const matchText = term === '' || hay.includes(term);
        const matchCat = activeTableCat === 'all' || cat === activeTableCat;
        const ok = matchText && matchCat;
        item.style.display = ok ? '' : 'none';
        if (ok) shown++;
      });

      if (filterCountEl) {
        filterCountEl.textContent = String(shown);
      }
      if (filterEmptyRow) {
        filterEmptyRow.style.display = shown === 0 ? '' : 'none';
      }
    };

    if (tableSearchInput) {
      tableSearchInput.addEventListener('input', runTableFilter);
    }

    tableCategoryTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        activeTableCat = tab.getAttribute('data-table-category') || 'all';
        tableCategoryTabs.forEach((btn) => btn.classList.toggle('is-active', btn === tab));
        runTableFilter();
      });
    });

    runTableFilter();
  }

  // 6. Topbar Quick Search live sync when on searchable page
  const topbarSearchInput = document.querySelector('#topbarSearchInput');
  if (topbarSearchInput && (symptomSearch || tableSearchInput)) {
    topbarSearchInput.addEventListener('input', () => {
      const target = symptomSearch || tableSearchInput;
      if (target) {
        target.value = topbarSearchInput.value;
        target.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });
  }
});

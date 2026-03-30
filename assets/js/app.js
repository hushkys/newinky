const NW = (() => {
  // === Newinky - Czech News Aggregator ===
  const THEMES = {
    midnight: { name: 'Midnight', desc: 'Temný s fialovými akcenty', preview: 'linear-gradient(135deg, #0a0d14, #1e1b4b)' },
    aurora: { name: 'Aurora', desc: 'Temný se zelenými akcenty', preview: 'linear-gradient(135deg, #051014, #064e3b)' },
    contrast: { name: 'Vysoký kontrast', desc: 'Maximální čitelnost', preview: 'linear-gradient(135deg, #000000, #1a1a1a)' },
    ivory: { name: 'Ivory', desc: 'Světlý čistý design', preview: 'linear-gradient(135deg, #f8fafc, #e2e8f0)' },
    sand: { name: 'Sand', desc: 'Teplý písečný vzhled', preview: 'linear-gradient(135deg, #fefbf6, #fde68a)' },
  };

  // Sort options
  const SORT_OPTIONS = {
    newest: { name: 'Nejnovější', icon: 'clock-desc' },
    oldest: { name: 'Nejstarší', icon: 'clock-asc' },
    trust: { name: 'Důvěryhodnost', icon: 'shield' },
    trending: { name: 'Trending', icon: 'fire' },
  };

  const CATEGORY_ICONS = {
    domaci: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>',
    politika: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"/><path d="M19 10v2a7 7 0 01-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>',
    zahranicni: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>',
    ekonomika: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23,6 13.5,15.5 8.5,10.5 1,18"/><polyline points="17,6 23,6 23,12"/></svg>',
    technologie: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
    sport: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0010 10"/><path d="M12 22a10 10 0 0010-10"/><path d="M2 12a10 10 0 0010 10"/><path d="M2 12a10 10 0 0110-10"/></svg>',
    veda: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>',
    kultura: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="5.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="15.5" r="2.5"/><path d="M8 17V5l12-2v12"/></svg>',
    auto: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14v-5H5v5zm0-5l1.5-4.5h11L19 12H5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>',
    hry: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="16" cy="10" r="1"/><circle cx="18" cy="12" r="1"/><circle cx="16" cy="14" r="1"/><circle cx="14" cy="12" r="1"/></svg>',
    hudba: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
    cestovani: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="7.5 4.21 12 6.81 16.5 4.21"/><polyline points="7.5 19.79 7.5 14.6 3 12"/><polyline points="21 12 16.5 14.6 16.5 19.79"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>',
    filmy: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="7" x2="7" y2="7"/><line x1="2" y1="17" x2="7" y2="17"/><line x1="17" y1="17" x2="22" y2="17"/><line x1="17" y1="7" x2="22" y2="7"/></svg>',
  };

  // === State ===
  const state = {
    articles: [],
    categories: {},
    categoryCounts: {},
    categoryOrder: JSON.parse(localStorage.getItem('nw-category-order') || '[]'), // User's custom category order
    sources: [],
    sourceCounts: {},
    sourceMap: {}, // name -> source object (for icons, colors)
    customColors: JSON.parse(localStorage.getItem('nw-custom-colors') || '{}'),
    lastRefresh: null,
    theme: localStorage.getItem('nw-theme') || 'midnight',
    sortBy: localStorage.getItem('nw-sort') || 'newest',
    autoTimer: null,
    currentArticle: null, // Currently open article for TTS
    draggedCategory: null, // Currently dragged category key
    
    // Charts/Rankings data
    charts: {
      tracks: [],
      artists: [],
      genres: {},
      currentGenre: null,
      currentCountry: 'cz',
    },
    
    // Rankings data (unified Music/Movies/TV/Netflix/ČT)
    rankings: {
      currentTab: 'music', // 'music' | 'movies' | 'tv' | 'netflix' | 'ct'
      music: [],
      movies: [],
      tv: [],
      netflix: [],
      netflixTv: [],
      ct: [],
      musicCountry: 'cz',
      updated: {},
    },
    
    // Filters - sources is now an array for multi-select
    filters: {
      category: null,
      sources: [], // Changed from single source to array
      search: '',
    },
    
    // UI
    currentSection: 'home',
    modalOpen: false,
    sidebarOpen: false,
    mobileSearchOpen: false,
    
    // Virtual scrolling
    virtualScroll: {
      observer: null,
      batchSize: 20,
      loadedCount: 0,
      sortedArticles: [],
    },
  };

  // === Helpers ===
  const qs = (sel) => document.querySelector(sel);
  const qsa = (sel) => Array.from(document.querySelectorAll(sel));
  
  // Remove diacritics for search (č→c, ř→r, etc.)
  function removeDiacritics(str) {
    const diacriticsMap = {
      'á': 'a', 'č': 'c', 'ď': 'd', 'é': 'e', 'ě': 'e', 'í': 'i', 'ň': 'n',
      'ó': 'o', 'ř': 'r', 'š': 's', 'ť': 't', 'ú': 'u', 'ů': 'u', 'ý': 'y', 'ž': 'z',
      'Á': 'a', 'Č': 'c', 'Ď': 'd', 'É': 'e', 'Ě': 'e', 'Í': 'i', 'Ň': 'n',
      'Ó': 'o', 'Ř': 'r', 'Š': 's', 'Ť': 't', 'Ú': 'u', 'Ů': 'u', 'Ý': 'y', 'Ž': 'z',
    };
    return str.toLowerCase().replace(/[áčďéěíňóřšťúůýžÁČĎÉĚÍŇÓŘŠŤÚŮÝŽ]/g, char => diacriticsMap[char] || char);
  }
  
  function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  // Escape string for use in JavaScript onclick handlers
  function escapeJs(str) {
    if (!str) return '';
    return str.replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '\\"');
  }

  function debounce(fn, delay) {
    let timeout;
    return (...args) => {
      clearTimeout(timeout);
      timeout = setTimeout(() => fn(...args), delay);
    };
  }

  // === Initialization ===
  function init() {
    bindNav();
    bindSearch();
    bindModal();
    bindMobileMenu();
    bindFilters();
    applyTheme(state.theme);
    navigate('home');
    reload();
    startAutoRefresh();
  }

  function bindNav() {
    qsa('.nav-item[data-section]').forEach((btn) => {
      btn.addEventListener('click', () => {
        closeSidebar();
        navigate(btn.dataset.section);
      });
    });
    qsa('.bottom-nav-item[data-section]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const section = btn.dataset.section;
        if (section === 'categories-mobile') {
          openCategoriesModal();
        } else {
          navigate(section);
        }
      });
    });
    qs('#refreshBtn').addEventListener('click', () => reload());
  }

  function bindSearch() {
    const searchInput = qs('#searchInput');
    const searchClear = qs('#searchClear');
    const mobileSearchInput = qs('#mobileSearchInput');
    const mobileSearchClear = qs('#mobileSearchClear');
    
    const handleSearch = debounce((value) => {
      state.filters.search = value;
      updateFiltersUI();
      
      // Navigate to feed and render with animation when searching
      if (value && value.length >= 2) {
        if (state.currentSection !== 'feed') {
          navigate('feed');
        } else {
          renderFeedAnimated();
        }
      } else if (!value) {
        renderCurrentView();
      }
    }, 150); // Faster debounce for more responsive feel
    
    const onInput = (input, clearBtn) => (e) => {
      const value = e.target.value;
      clearBtn.classList.toggle('hidden', !value);
      handleSearch(value);
      // Sync both inputs
      if (input === searchInput) {
        mobileSearchInput.value = value;
      } else {
        searchInput.value = value;
      }
    };
    
    // Focus on search should open mobile search bar
    searchInput.addEventListener('focus', () => {
      if (state.currentSection === 'home' && searchInput.value.length >= 2) {
        navigate('feed');
      }
    });
    
    searchInput.addEventListener('input', onInput(searchInput, searchClear));
    mobileSearchInput.addEventListener('input', onInput(mobileSearchInput, mobileSearchClear));
    
    const clearSearch = () => {
      searchInput.value = '';
      mobileSearchInput.value = '';
      searchClear.classList.add('hidden');
      mobileSearchClear.classList.add('hidden');
      state.filters.search = '';
      updateFiltersUI();
      renderCurrentView();
    };
    
    searchClear.addEventListener('click', clearSearch);
    mobileSearchClear.addEventListener('click', clearSearch);
  }

  function bindModal() {
    qs('#modalClose').addEventListener('click', closeModal);
    qs('#modalCloseBottom').addEventListener('click', closeModal);
    qs('.modal-backdrop').addEventListener('click', closeModal);
    
    qs('#categoriesModalClose').addEventListener('click', closeCategoriesModal);
    qs('#categoriesModal .modal-backdrop').addEventListener('click', closeCategoriesModal);
    
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (state.modalOpen) closeModal();
        closeCategoriesModal();
        closeSidebar();
      }
    });
  }

  function bindMobileMenu() {
    qs('#mobileMenuBtn').addEventListener('click', toggleSidebar);
    qs('#sidebarOverlay').addEventListener('click', closeSidebar);
    
    qs('#mobileSearchBtn').addEventListener('click', () => {
      const mobileSearch = qs('#mobileSearch');
      mobileSearch.classList.toggle('hidden');
      if (!mobileSearch.classList.contains('hidden')) {
        qs('#mobileSearchInput').focus();
      }
    });
  }

  function bindFilters() {
    qs('#clearFilters').addEventListener('click', clearAllFilters);
  }

  // === Data Loading ===
  async function reload(showToast = true) {
    if (showToast) toast('Načítám zprávy...', 'info', 1500, true);
    
    try {
      const params = new URLSearchParams();
      // Don't apply filters for the main data load
      const res = await axios.get('/api/news');
      
      state.articles = res.data.articles || [];
      state.categories = res.data.categories || {};
      state.categoryCounts = res.data.category_counts || {};
      state.sources = res.data.sources || [];
      state.sourceCounts = res.data.source_counts || {};
      state.lastRefresh = res.data.last_refresh;
      
      // Build source map for quick lookup (icons, colors)
      state.sourceMap = {};
      state.sources.forEach(s => {
        state.sourceMap[s.name] = s;
      });
      
      qs('#lastRefresh').textContent = state.lastRefresh ? `Aktualizováno ${state.lastRefresh}` : '';
      qs('#totalCount').textContent = state.articles.length;
      
      renderCategoryNav();
      renderCurrentView();
      
      if (showToast) toast('Zprávy načteny', 'success', 1500, true);
    } catch (e) {
      console.error('Failed to load news:', e);
      toast('Nepodařilo se načíst zprávy', 'danger');
    }
  }

  function startAutoRefresh() {
    if (state.autoTimer) clearInterval(state.autoTimer);
    state.autoTimer = setInterval(() => reload(false), 5 * 60 * 1000);
  }

  // === Filtering ===
  function getFilteredArticles() {
    let articles = [...state.articles];
    
    if (state.filters.category) {
      articles = articles.filter(a => a.category === state.filters.category);
    }
    
    // Multi-source filter
    if (state.filters.sources.length > 0) {
      articles = articles.filter(a => state.filters.sources.includes(a.source));
    }
    
    if (state.filters.search) {
      const queryNormalized = removeDiacritics(state.filters.search);
      const words = queryNormalized.split(/\s+/).filter(w => w.length > 0);
      
      articles = articles.filter(a => {
        // Normalize searchable text (remove diacritics)
        const searchable = removeDiacritics(`${a.title} ${a.summary} ${a.source}`);
        return words.every(word => searchable.includes(word));
      });
    }
    
    return articles;
  }

  function sortArticles(articles) {
    const sorted = [...articles];
    
    switch (state.sortBy) {
      case 'oldest':
        sorted.sort((a, b) => (a.timestamp || 0) - (b.timestamp || 0));
        break;
      case 'trust':
        sorted.sort((a, b) => {
          const trustDiff = (b.trust || 5) - (a.trust || 5);
          if (trustDiff !== 0) return trustDiff;
          return (b.timestamp || 0) - (a.timestamp || 0);
        });
        break;
      case 'trending':
        // Combine recency with trust score
        const now = Date.now() / 1000;
        sorted.sort((a, b) => {
          const ageA = (now - (a.timestamp || 0)) / 3600; // hours
          const ageB = (now - (b.timestamp || 0)) / 3600;
          const scoreA = (a.trust || 5) * Math.max(0, 24 - ageA) / 24;
          const scoreB = (b.trust || 5) * Math.max(0, 24 - ageB) / 24;
          return scoreB - scoreA;
        });
        break;
      case 'newest':
      default:
        sorted.sort((a, b) => (b.timestamp || 0) - (a.timestamp || 0));
    }
    
    return sorted;
  }

  function setSortBy(sortKey) {
    if (SORT_OPTIONS[sortKey]) {
      state.sortBy = sortKey;
      localStorage.setItem('nw-sort', sortKey);
      renderCurrentView();
    }
  }

  function setFilter(type, value) {
    state.filters[type] = value || null;
    updateFiltersUI();
    
    // Navigate to feed view when filtering (from home, charts, or sources)
    if (value && (state.currentSection === 'home' || state.currentSection === 'charts' || state.currentSection === 'sources' || state.currentSection === 'settings')) {
      navigate('feed');
    } else {
      renderCurrentView();
    }
  }

  // Toggle source in multi-select filter
  function toggleSourceFilter(sourceName) {
    const idx = state.filters.sources.indexOf(sourceName);
    if (idx === -1) {
      state.filters.sources.push(sourceName);
    } else {
      state.filters.sources.splice(idx, 1);
    }
    updateFiltersUI();
    
    if (state.filters.sources.length > 0 && state.currentSection === 'home') {
      navigate('feed');
    } else {
      renderCurrentView();
    }
  }

  function clearSourceFilters() {
    state.filters.sources = [];
    updateFiltersUI();
    renderCurrentView();
  }

  function clearAllFilters() {
    state.filters.category = null;
    state.filters.sources = [];
    state.filters.search = '';
    qs('#searchInput').value = '';
    qs('#mobileSearchInput').value = '';
    qs('#searchClear').classList.add('hidden');
    qs('#mobileSearchClear').classList.add('hidden');
    updateFiltersUI();
    renderCurrentView();
  }

  function updateFiltersUI() {
    const filtersBar = qs('#activeFilters');
    const filterTags = qs('#filterTags');
    const hasFilters = state.filters.category || state.filters.sources.length > 0 || state.filters.search;
    
    filtersBar.classList.toggle('hidden', !hasFilters);
    
    if (!hasFilters) return;
    
    let tagsHtml = '';
    
    if (state.filters.category) {
      const cat = state.categories[state.filters.category];
      const catLabel = cat?.name || state.filters.category;
      
      tagsHtml += `
        <span class="filter-tag">
          ${catLabel}
          <svg onclick="NW.setFilter('category', null)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </span>
      `;
    }
    
    // Show each selected source as a tag
    state.filters.sources.forEach(sourceName => {
      const src = state.sourceMap[sourceName];
      const icon = src?.icon ? `<img src="${src.icon}" class="filter-tag-icon" onerror="this.style.display='none'">` : '';
      const jsName = escapeJs(sourceName);
      tagsHtml += `
        <span class="filter-tag">
          ${icon}${escapeHtml(sourceName)}
          <svg onclick="NW.toggleSourceFilter('${jsName}')" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </span>
      `;
    });
    
    if (state.filters.search) {
      tagsHtml += `
        <span class="filter-tag">
          "${escapeHtml(state.filters.search)}"
          <svg onclick="NW.clearSearch()" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        </span>
      `;
    }
    
    filterTags.innerHTML = tagsHtml;
  }

  function clearSearch() {
    state.filters.search = '';
    qs('#searchInput').value = '';
    qs('#mobileSearchInput').value = '';
    qs('#searchClear').classList.add('hidden');
    qs('#mobileSearchClear').classList.add('hidden');
    updateFiltersUI();
    renderCurrentView();
  }

  // === Navigation ===
  function navigate(section) {
    state.currentSection = section;
    
    // Update nav active states
    qsa('.nav-item').forEach(el => el.classList.remove('active'));
    qsa('.bottom-nav-item').forEach(el => el.classList.remove('active'));
    
    qsa(`.nav-item[data-section="${section}"]`).forEach(el => el.classList.add('active'));
    qsa(`.bottom-nav-item[data-section="${section}"]`).forEach(el => el.classList.add('active'));
    
    // Update page title
    const titles = {
      home: { title: 'Domů', subtitle: 'Nejnovější zprávy z vašich zdrojů' },
      feed: { title: 'Všechny zprávy', subtitle: `${getFilteredArticles().length} článků` },
      sources: { title: 'Zdroje', subtitle: `${state.sources.length} aktivních zdrojů` },
      settings: { title: 'Nastavení', subtitle: 'Přizpůsobte si aplikaci' },
      charts: { title: 'Žebříčky', subtitle: 'Hudba, filmy a seriály' },
    };
    
    if (state.filters.category && state.categories[state.filters.category]) {
      titles.feed = {
        title: state.categories[state.filters.category].name,
        subtitle: `${getFilteredArticles().length} článků`,
      };
    }
    
    const info = titles[section] || { title: section, subtitle: '' };
    qs('#pageTitle').textContent = info.title;
    qs('#pageSubtitle').textContent = info.subtitle;
    
    // Show/hide views
    qsa('.view').forEach(v => v.classList.add('hidden'));
    const view = qs(`#view-${section}`);
    if (view) view.classList.remove('hidden');
    
    // Render content
    renderCurrentView();
    
    // Load charts data if navigating to charts
    if (section === 'charts') {
      loadRankings(state.rankings.currentTab);
    }
  }

  function renderCurrentView() {
    const section = state.currentSection;
    if (section === 'home') renderHome();
    else if (section === 'feed') {
      // Use animated render when searching
      if (state.filters.search && state.filters.search.length >= 2) {
        renderFeedAnimated();
      } else {
        renderFeed();
      }
    }
    else if (section === 'sources') renderSources();
    else if (section === 'settings') renderSettings();
    else if (section === 'charts') renderCharts();
    
    // Update subtitle with article count
    if (section === 'feed') {
      qs('#pageSubtitle').textContent = `${getFilteredArticles().length} článků`;
    }
  }

  // === Rendering ===
  function renderCategoryNav() {
    const container = qs('#categoryNav');
    if (!container) return;
    
    // Get ordered category keys
    const categoryKeys = getOrderedCategoryKeys();
    
    let html = '';
    for (const key of categoryKeys) {
      const cat = state.categories[key];
      if (!cat) continue;
      
      const count = state.categoryCounts[key] || 0;
      const isActive = state.filters.category === key;
      html += `
        <button class="nav-item category-draggable ${isActive ? 'active' : ''}" 
                data-category="${key}"
                draggable="true"
                onclick="NW.setFilter('category', '${key}')">
          <span class="drag-handle">
            <svg viewBox="0 0 24 24" fill="currentColor" width="12" height="12">
              <circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/>
              <circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/>
              <circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/>
            </svg>
          </span>
          <span class="cat-dot" style="background:${cat.color}"></span>
          <span>${cat.name}</span>
          <span class="nav-badge">${count}</span>
        </button>
      `;
    }
    container.innerHTML = html;
    
    // Bind drag events
    bindCategoryDragEvents();
  }
  
  function getOrderedCategoryKeys() {
    const allKeys = Object.keys(state.categories);
    
    // If we have a saved order, use it (filtering out keys that no longer exist)
    if (state.categoryOrder.length > 0) {
      const validOrder = state.categoryOrder.filter(key => allKeys.includes(key));
      // Add any new categories that aren't in the saved order
      const newKeys = allKeys.filter(key => !validOrder.includes(key));
      return [...validOrder, ...newKeys];
    }
    
    return allKeys;
  }
  
  function bindCategoryDragEvents() {
    const container = qs('#categoryNav');
    if (!container) return;
    
    const items = container.querySelectorAll('.category-draggable');
    
    items.forEach(item => {
      item.addEventListener('dragstart', handleCategoryDragStart);
      item.addEventListener('dragend', handleCategoryDragEnd);
      item.addEventListener('dragover', handleCategoryDragOver);
      item.addEventListener('dragenter', handleCategoryDragEnter);
      item.addEventListener('dragleave', handleCategoryDragLeave);
      item.addEventListener('drop', handleCategoryDrop);
    });
  }
  
  function handleCategoryDragStart(e) {
    const item = e.target.closest('.category-draggable');
    if (!item) return;
    
    state.draggedCategory = item.dataset.category;
    item.classList.add('dragging');
    
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', item.dataset.category);
    
    // Slight delay to allow the drag image to be captured
    setTimeout(() => {
      item.style.opacity = '0.5';
    }, 0);
  }
  
  function handleCategoryDragEnd(e) {
    const item = e.target.closest('.category-draggable');
    if (item) {
      item.classList.remove('dragging');
      item.style.opacity = '';
    }
    
    // Remove all drag-over states
    qsa('.category-draggable').forEach(el => {
      el.classList.remove('drag-over');
    });
    
    state.draggedCategory = null;
  }
  
  function handleCategoryDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
  }
  
  function handleCategoryDragEnter(e) {
    e.preventDefault();
    const item = e.target.closest('.category-draggable');
    if (item && item.dataset.category !== state.draggedCategory) {
      item.classList.add('drag-over');
    }
  }
  
  function handleCategoryDragLeave(e) {
    const item = e.target.closest('.category-draggable');
    if (item) {
      item.classList.remove('drag-over');
    }
  }
  
  function handleCategoryDrop(e) {
    e.preventDefault();
    
    const targetItem = e.target.closest('.category-draggable');
    if (!targetItem || !state.draggedCategory) return;
    
    const targetKey = targetItem.dataset.category;
    const draggedKey = state.draggedCategory;
    
    if (targetKey === draggedKey) return;
    
    // Get current order
    const currentOrder = getOrderedCategoryKeys();
    
    // Find indices
    const draggedIndex = currentOrder.indexOf(draggedKey);
    const targetIndex = currentOrder.indexOf(targetKey);
    
    if (draggedIndex === -1 || targetIndex === -1) return;
    
    // Remove dragged item and insert at target position
    currentOrder.splice(draggedIndex, 1);
    currentOrder.splice(targetIndex, 0, draggedKey);
    
    // Save new order
    state.categoryOrder = currentOrder;
    localStorage.setItem('nw-category-order', JSON.stringify(currentOrder));
    
    // Re-render categories
    renderCategoryNav();
    
    toast('Pořadí kategorií uloženo', 'success', 1500);
  }
  
  function resetCategoryOrder() {
    state.categoryOrder = [];
    localStorage.removeItem('nw-category-order');
    renderCategoryNav();
    toast('Pořadí kategorií obnoveno', 'info', 1500);
  }

  function renderHome() {
    const view = qs('#view-home');
    const articles = getFilteredArticles();
    
    if (!articles.length) {
      view.innerHTML = state.articles.length ? emptyState('Žádné výsledky', 'Zkuste upravit filtry') : spinner();
      return;
    }
    
    const sorted = [...articles].sort((a, b) => (b.timestamp || 0) - (a.timestamp || 0));
    
    // Filter articles with quality images for the home page
    const withImages = sorted.filter(a => a.image);
    
    // Hero - best article with image
    const hero = withImages[0] || sorted[0];
    
    // Featured articles - next 4 with images (for 2x2 grid)
    const featured = withImages.slice(1, 5);
    
    // Latest news - next 6 articles (can be without images)
    const latest = sorted.filter(a => a !== hero && !featured.includes(a)).slice(0, 6);
    
    // Categories overview - compact grid
    const categoriesHtml = Object.entries(state.categories).map(([key, cat]) => {
      const count = state.categoryCounts[key] || 0;
      return `
        <div class="category-chip" onclick="NW.setFilter('category', '${key}')" style="--cat-color: ${cat.color}">
          <span class="category-chip-icon">${CATEGORY_ICONS[key] || CATEGORY_ICONS.domaci}</span>
          <span class="category-chip-name">${cat.name}</span>
          <span class="category-chip-count">${count}</span>
        </div>
      `;
    }).join('');
    
    // Featured card HTML generator
    const featuredCard = (a) => `
      <article class="featured-card" onclick='NW.openArticle(${JSON.stringify(a)})'>
        <div class="featured-card-image" style="background-image: url('${escapeHtml(a.image)}')"></div>
        <div class="featured-card-content">
          <div class="featured-card-meta">
            <span class="badge-source-sm" style="background:${a.source_color}">${escapeHtml(a.source)}</span>
            <span class="time-ago">${escapeHtml(a.published || '')}</span>
          </div>
          <h4 class="featured-card-title">${escapeHtml(a.title)}</h4>
        </div>
      </article>
    `;
    
    // Latest item HTML generator (compact list style)
    const latestItem = (a) => `
      <article class="latest-item" onclick='NW.openArticle(${JSON.stringify(a)})'>
        ${a.image ? `<div class="latest-item-thumb" style="background-image: url('${escapeHtml(a.image)}')"></div>` : ''}
        <div class="latest-item-content">
          <h5 class="latest-item-title">${escapeHtml(a.title)}</h5>
          <div class="latest-item-meta">
            <span class="badge-source-sm" style="background:${a.source_color}">${escapeHtml(a.source)}</span>
            <span class="latest-item-time">${escapeHtml(a.published || '')}</span>
          </div>
        </div>
      </article>
    `;
    
    view.innerHTML = `
      <div class="home-hero" onclick='NW.openArticle(${JSON.stringify(hero)})'>
        ${hero.image ? `<div class="home-hero-bg" style="background-image: url('${escapeHtml(hero.image)}')"></div>` : ''}
        <div class="home-hero-overlay"></div>
        <div class="home-hero-content">
          <div class="home-hero-meta">
            <span class="badge-source" style="background:${hero.source_color}">${escapeHtml(hero.source)}</span>
            <span class="badge-category">${escapeHtml(hero.category_name)}</span>
            <span class="home-hero-time">${escapeHtml(hero.published || '')}</span>
          </div>
          <h1 class="home-hero-title">${escapeHtml(hero.title)}</h1>
          <p class="home-hero-summary">${escapeHtml(hero.summary)}</p>
        </div>
      </div>
      
      <div class="home-categories">
        ${categoriesHtml}
      </div>
      
      ${featured.length > 0 ? `
        <div class="home-section-header">
          <h3 class="home-section-title">Hlavní zprávy</h3>
        </div>
        <div class="featured-grid">
          ${featured.map(featuredCard).join('')}
        </div>
      ` : ''}
      
      <div class="home-section-header">
        <h3 class="home-section-title">Nejnovější</h3>
        <button class="btn btn-ghost" onclick="NW.navigate('feed')">Zobrazit vše</button>
      </div>
      <div class="latest-list">
        ${latest.map(latestItem).join('')}
      </div>
    `;
  }

  function renderFeed() {
    const view = qs('#view-feed');
    const articles = getFilteredArticles();
    
    if (!articles.length) {
      view.innerHTML = state.articles.length ? emptyState('Žádné výsledky', 'Zkuste upravit filtry nebo vyhledávání') : spinner();
      return;
    }
    
    const sorted = sortArticles(articles);
    
    // Store sorted articles for virtual scrolling
    state.virtualScroll.sortedArticles = sorted;
    state.virtualScroll.loadedCount = 0;
    
    // Get source color (custom or default)
    const getSourceColor = (name) => state.customColors[name] || state.sourceMap[name]?.color || '#6366f1';
    
    // Sort dropdown
    const sortDropdown = `
      <div class="sort-dropdown">
        <button class="sort-btn" onclick="NW.toggleSortDropdown()">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="16" y2="12"/><line x1="4" y1="18" x2="12" y2="18"/>
          </svg>
          <span>${SORT_OPTIONS[state.sortBy]?.name || 'Řadit'}</span>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9"/>
          </svg>
        </button>
        <div class="sort-menu hidden" id="sortMenu">
          ${Object.entries(SORT_OPTIONS).map(([key, opt]) => `
            <button class="sort-option ${state.sortBy === key ? 'active' : ''}" onclick="NW.setSortBy('${key}')">
              ${opt.name}
              ${state.sortBy === key ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>' : ''}
            </button>
          `).join('')}
        </div>
      </div>
    `;
    
    // Source filter chips with icons and multi-select
    const sourceChips = Object.keys(state.sourceCounts).sort().map(src => {
      const isActive = state.filters.sources.includes(src);
      const srcData = state.sourceMap[src] || {};
      const color = getSourceColor(src);
      const icon = srcData.icon ? `<img src="${srcData.icon}" class="chip-icon" onerror="this.style.display='none'">` : '';
      const count = state.sourceCounts[src] || '';
      const jsSrc = escapeJs(src);
      return `<button class="chip ${isActive ? 'active' : ''}" onclick="NW.toggleSourceFilter('${jsSrc}')" style="${isActive ? `background:${color}22; border-color:${color}` : ''}">
        ${icon}<span class="chip-name">${escapeHtml(src)}</span><span class="chip-count">${count}</span>
      </button>`;
    }).join('');
    
    const clearBtn = state.filters.sources.length > 0 
      ? `<button class="chip chip-clear" onclick="NW.clearSourceFilters()">Zrušit filtry (${state.filters.sources.length})</button>` 
      : '';
    
    // Initial batch of articles
    const initialBatch = sorted.slice(0, state.virtualScroll.batchSize);
    state.virtualScroll.loadedCount = initialBatch.length;
    
    view.innerHTML = `
      <div class="feed-header">
        ${sortDropdown}
        <div class="filter-bar">
          ${clearBtn}
          ${sourceChips}
        </div>
      </div>
      <div class="card-grid" id="feedCardGrid">
        ${initialBatch.map(articleCard).join('')}
      </div>
      ${sorted.length > state.virtualScroll.batchSize ? '<div class="load-more-sentinel" id="loadMoreSentinel"></div>' : ''}
    `;
    
    // Set up Intersection Observer for infinite scroll
    setupVirtualScrollObserver();
  }
  
  function setupVirtualScrollObserver() {
    // Cleanup previous observer
    if (state.virtualScroll.observer) {
      state.virtualScroll.observer.disconnect();
    }
    
    const sentinel = qs('#loadMoreSentinel');
    if (!sentinel) return;
    
    state.virtualScroll.observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          loadMoreArticles();
        }
      });
    }, {
      rootMargin: '200px', // Load before reaching the sentinel
    });
    
    state.virtualScroll.observer.observe(sentinel);
  }
  
  function loadMoreArticles() {
    const { sortedArticles, loadedCount, batchSize } = state.virtualScroll;
    
    if (loadedCount >= sortedArticles.length) {
      // All loaded, remove sentinel
      const sentinel = qs('#loadMoreSentinel');
      if (sentinel) sentinel.remove();
      if (state.virtualScroll.observer) {
        state.virtualScroll.observer.disconnect();
      }
      return;
    }
    
    const container = qs('#feedCardGrid');
    if (!container) return;
    
    const nextBatch = sortedArticles.slice(loadedCount, loadedCount + batchSize);
    state.virtualScroll.loadedCount += nextBatch.length;
    
    // Append new cards with animation
    nextBatch.forEach((article, index) => {
      const wrapper = document.createElement('div');
      wrapper.innerHTML = articleCard(article);
      const card = wrapper.firstElementChild;
      card.classList.add('card-animate-in');
      card.style.animationDelay = `${index * 30}ms`;
      container.appendChild(card);
    });
    
    // Move sentinel to end
    const sentinel = qs('#loadMoreSentinel');
    if (sentinel && state.virtualScroll.loadedCount < sortedArticles.length) {
      container.after(sentinel);
    } else if (sentinel) {
      sentinel.remove();
      if (state.virtualScroll.observer) {
        state.virtualScroll.observer.disconnect();
      }
    }
  }

  function toggleSortDropdown() {
    const menu = qs('#sortMenu');
    if (menu) {
      menu.classList.toggle('hidden');
      // Close on click outside
      if (!menu.classList.contains('hidden')) {
        setTimeout(() => {
          document.addEventListener('click', closeSortDropdown);
        }, 10);
      }
    }
  }

  function closeSortDropdown(e) {
    const menu = qs('#sortMenu');
    const btn = e?.target?.closest('.sort-dropdown');
    if (menu && !btn) {
      menu.classList.add('hidden');
      document.removeEventListener('click', closeSortDropdown);
    }
  }

  // Animated version for live search - cards appear one by one
  function renderFeedAnimated() {
    const view = qs('#view-feed');
    const articles = getFilteredArticles();
    
    if (!articles.length) {
      view.innerHTML = state.articles.length 
        ? emptyState('Žádné výsledky', 'Zkuste jiný výraz nebo méně znaků') 
        : spinner();
      return;
    }
    
    const sorted = sortArticles(articles);
    const maxShow = Math.min(sorted.length, 30); // Limit for performance
    
    // Get source color (custom or default)
    const getSourceColor = (name) => state.customColors[name] || state.sourceMap[name]?.color || '#6366f1';
    
    // Source filter chips
    const sourceChips = Object.keys(state.sourceCounts).sort().map(src => {
      const isActive = state.filters.sources.includes(src);
      const srcData = state.sourceMap[src] || {};
      const color = getSourceColor(src);
      const icon = srcData.icon ? `<img src="${srcData.icon}" class="chip-icon" onerror="this.style.display='none'">` : '';
      const count = state.sourceCounts[src] || '';
      const jsSrc = escapeJs(src);
      return `<button class="chip ${isActive ? 'active' : ''}" onclick="NW.toggleSourceFilter('${jsSrc}')" style="${isActive ? `background:${color}22; border-color:${color}` : ''}">
        ${icon}<span class="chip-name">${escapeHtml(src)}</span><span class="chip-count">${count}</span>
      </button>`;
    }).join('');
    
    const clearBtn = state.filters.sources.length > 0 
      ? `<button class="chip chip-clear" onclick="NW.clearSourceFilters()">Zrušit filtry (${state.filters.sources.length})</button>` 
      : '';
    
    // Search info header
    const searchInfo = state.filters.search 
      ? `<div class="search-results-info">Nalezeno <strong>${articles.length}</strong> článků pro "<em>${escapeHtml(state.filters.search)}</em>"</div>`
      : '';
    
    view.innerHTML = `
      <div class="filter-bar">
        ${clearBtn}
        ${sourceChips}
      </div>
      ${searchInfo}
      <div class="card-grid card-grid-animated" id="searchResults"></div>
    `;
    
    const container = qs('#searchResults');
    
    // Stagger animation - add cards one by one
    sorted.slice(0, maxShow).forEach((article, index) => {
      setTimeout(() => {
        const cardHtml = articleCard(article);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = cardHtml;
        const card = wrapper.firstElementChild;
        card.classList.add('card-animate-in');
        card.style.animationDelay = `${index * 30}ms`;
        container.appendChild(card);
      }, index * 20); // 20ms between each card start
    });
    
    // Show "more results" indicator if truncated
    if (sorted.length > maxShow) {
      setTimeout(() => {
        const moreHtml = `<div class="search-more-results">+ dalších ${sorted.length - maxShow} výsledků</div>`;
        container.insertAdjacentHTML('beforeend', moreHtml);
      }, maxShow * 20 + 100);
    }
  }

  function renderSources() {
    const view = qs('#view-sources');
    
    if (!state.sources.length) {
      view.innerHTML = spinner();
      return;
    }
    
    // Get source color (custom or default)
    const getSourceColor = (name) => state.customColors[name] || state.sourceMap[name]?.color || '#6366f1';
    
    // Group by category
    const grouped = {};
    for (const src of state.sources) {
      const cat = src.category || 'other';
      if (!grouped[cat]) grouped[cat] = [];
      grouped[cat].push(src);
    }
    
    let html = '';
    for (const [catKey, sources] of Object.entries(grouped)) {
      const catInfo = state.categories[catKey] || { name: catKey, color: '#6366f1' };
      html += `
        <div class="settings-section">
          <h4 class="settings-title" style="color: ${catInfo.color}">${catInfo.name}</h4>
          <div class="sources-grid">
            ${sources.map(src => {
              const count = state.sourceCounts[src.name] || 0;
              const isActive = state.filters.sources.includes(src.name);
              const color = getSourceColor(src.name);
              const icon = src.icon ? `<img src="${src.icon}" class="source-icon" onerror="this.style.display='none'">` : '';
              const jsName = escapeJs(src.name);
              return `
                <div class="source-card ${isActive ? 'active' : ''}" onclick="NW.toggleSourceFilter('${jsName}')" style="${isActive ? `border-color:${color}` : ''}">
                  ${icon}
                  <div class="source-dot" style="background:${color}"></div>
                  <div class="source-info">
                    <div class="source-name">${escapeHtml(src.name)}</div>
                    <div class="source-count">${count} článků</div>
                  </div>
                  ${isActive ? `<svg class="source-check" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>` : ''}
                </div>
              `;
            }).join('')}
          </div>
        </div>
      `;
    }
    
    view.innerHTML = html;
  }

  function renderSettingsSources() {
    // Get source color (custom or default)
    const getSourceColor = (name) => state.customColors[name] || state.sourceMap[name]?.color || '#6366f1';
    
    // Group sources by category
    const grouped = {};
    for (const src of state.sources) {
      const cat = src.category || 'other';
      if (!grouped[cat]) grouped[cat] = [];
      grouped[cat].push(src);
    }
    
    let html = '';
    for (const [catKey, sources] of Object.entries(grouped)) {
      const catInfo = state.categories[catKey] || { name: catKey, color: '#6366f1' };
      html += `
        <div class="settings-subsection">
          <h5 class="settings-subtitle" style="color: ${catInfo.color}">${catInfo.name}</h5>
          <div class="sources-grid">
            ${sources.map(src => {
              const count = state.sourceCounts[src.name] || 0;
              const color = getSourceColor(src.name);
              const icon = src.icon ? `<img src="${src.icon}" class="source-icon" onerror="this.style.display='none'">` : '';
              const hasCustomColor = !!state.customColors[src.name];
              const jsName = escapeJs(src.name);
              return `
                <div class="source-card source-editable">
                  ${icon}
                  <input type="color" class="source-color-input" value="${color}" 
                    onchange="NW.setSourceColor('${jsName}', this.value)" 
                    title="Změnit barvu">
                  <div class="source-info" onclick="NW.filterBySource('${jsName}')">
                    <div class="source-name">${escapeHtml(src.name)}</div>
                    <div class="source-count">${count} článků</div>
                  </div>
                  ${hasCustomColor ? `<button class="source-reset-btn" onclick="NW.resetSourceColor('${jsName}')" title="Obnovit výchozí barvu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                  </button>` : ''}
                  <svg class="source-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" onclick="NW.filterBySource('${jsName}')">
                    <polyline points="9 18 15 12 9 6"/>
                  </svg>
                </div>
              `;
            }).join('')}
          </div>
        </div>
      `;
    }
    return html;
  }

  function setSourceColor(sourceName, color) {
    state.customColors[sourceName] = color;
    localStorage.setItem('nw-custom-colors', JSON.stringify(state.customColors));
    renderCurrentView();
    toast(`Barva pro ${sourceName} změněna`, 'success', 1500);
  }

  function resetSourceColor(sourceName) {
    delete state.customColors[sourceName];
    localStorage.setItem('nw-custom-colors', JSON.stringify(state.customColors));
    renderCurrentView();
    toast(`Barva pro ${sourceName} obnovena`, 'info', 1500);
  }

  function renderSettings() {
    const view = qs('#view-settings');
    
    const themeCards = Object.entries(THEMES).map(([key, t]) => {
      const active = state.theme === key;
      return `
        <div class="theme-card ${active ? 'active' : ''}" onclick="NW.setTheme('${key}')">
          <div class="theme-preview" style="background: ${t.preview}"></div>
          <div class="theme-info">
            <div class="theme-name">${t.name}</div>
            <div class="theme-desc">${t.desc}</div>
          </div>
        </div>
      `;
    }).join('');
    
    // Check if category order has been customized
    const hasCustomOrder = state.categoryOrder.length > 0;
    
    view.innerHTML = `
      <div class="settings-section">
        <h4 class="settings-title">Vzhled aplikace</h4>
        <div class="theme-grid">
          ${themeCards}
        </div>
      </div>
      
      <div class="settings-section">
        <h4 class="settings-title">Pořadí kategorií</h4>
        <p class="settings-desc">Přetáhněte kategorie v postranním panelu pro změnu pořadí.</p>
        ${hasCustomOrder ? `
          <button class="btn btn-ghost" onclick="NW.resetCategoryOrder()" style="margin-top: 12px">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
              <path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8"/>
              <path d="M3 3v5h5"/>
            </svg>
            Obnovit výchozí pořadí
          </button>
        ` : '<p class="muted small" style="margin-top: 8px">Používáte výchozí pořadí kategorií.</p>'}
      </div>
      
      <div class="settings-section">
        <h4 class="settings-title">Statistiky</h4>
        <div class="sources-grid">
          <div class="source-card">
            <div class="source-info">
              <div class="source-name">${state.articles.length}</div>
              <div class="source-count">Celkem článků</div>
            </div>
          </div>
          <div class="source-card">
            <div class="source-info">
              <div class="source-name">${state.sources.length}</div>
              <div class="source-count">Aktivních zdrojů</div>
            </div>
          </div>
          <div class="source-card">
            <div class="source-info">
              <div class="source-name">${Object.keys(state.categories).length}</div>
              <div class="source-count">Kategorií</div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="settings-section">
        <h4 class="settings-title">Zdroje</h4>
        ${renderSettingsSources()}
      </div>
    `;
  }

  // === Rankings (Music/Movies/TV) ===
  async function loadRankings(type = 'music', country = null) {
    const view = qs('#view-charts');
    if (!view) return;
    
    state.rankings.currentTab = type;
    
    // Use saved country for music, or the provided one
    if (type === 'music' && country) {
      state.rankings.musicCountry = country;
    }
    
    // Check if we already have data for this type (for quick tab switching)
    const hasData = type === 'music' ? state.rankings.music.length > 0 
                  : type === 'movies' ? state.rankings.movies.length > 0 
                  : type === 'tv' ? state.rankings.tv.length > 0
                  : type === 'netflix' ? state.rankings.netflix.length > 0
                  : type === 'netflix-tv' ? state.rankings.netflixTv.length > 0
                  : type === 'ct' ? state.rankings.ct.length > 0
                  : false;
    
    // If switching tabs and we have data, just re-render
    if (hasData && !country) {
      renderRankings();
      return;
    }
    
    // Show loading state
    view.innerHTML = spinner();
    
    try {
      let url = `/api/rankings?type=${type}`;
      if (type === 'music') {
        url += `&country=${state.rankings.musicCountry}&limit=25`;
      } else {
        url += '&limit=15';
      }
      
      const res = await axios.get(url);
      const data = res.data;
      
      if (type === 'music') {
        state.rankings.music = data.items || [];
      } else if (type === 'movies') {
        state.rankings.movies = data.items || [];
      } else if (type === 'tv') {
        state.rankings.tv = data.items || [];
      } else if (type === 'netflix' || type === 'netflix-films') {
        state.rankings.netflix = data.items || [];
      } else if (type === 'netflix-tv') {
        state.rankings.netflixTv = data.items || [];
      } else if (type === 'ct') {
        state.rankings.ct = data.items || [];
      }
      
      state.rankings.updated[type] = data.updated || '';
      
      renderRankings();
    } catch (e) {
      console.error('Rankings load error:', e);
      view.innerHTML = emptyState('Chyba', 'Nepodařilo se načíst žebříčky');
    }
  }

  function renderRankings() {
    const view = qs('#view-charts');
    if (!view) return;
    
    const { currentTab, music, movies, tv, netflix, ct, musicCountry, updated } = state.rankings;
    
    // Main type tabs
    const typeTabs = [
      { type: 'music', name: 'Hudba', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>' },
      { type: 'movies', name: 'Filmy', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/></svg>' },
      { type: 'tv', name: 'Seriály', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="15" rx="2"/><polyline points="17 2 12 7 7 2"/></svg>' },
      { type: 'netflix', name: 'Netflix', icon: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M5.398 0v.006c3.028 8.556 5.37 15.175 8.348 23.596 2.344.058 4.85.398 4.854.398-2.8-7.924-5.923-16.747-8.487-24h-4.715zm8.489 0v9.63L18.6 22.951c-.043-7.86-.004-15.913.002-22.95l-4.715-.001zm-8.49 0l-.002 14.566c.003 2.193.002 4.386.002 6.58 1.097-.063 3.255-.363 4.713-.558V0h-4.713z"/></svg>' },
      { type: 'ct', name: 'ČT', icon: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>' },
    ];
    
    const typeTabsHtml = typeTabs.map(t => `
      <button class="ranking-type-tab ${currentTab === t.type ? 'active' : ''}" onclick="NW.loadRankings('${t.type}')">
        ${t.icon}
        <span>${t.name}</span>
      </button>
    `).join('');
    
    // Country tabs for music
    const countries = [
      { code: 'cz', name: 'Česko', flag: '🇨🇿' },
      { code: 'sk', name: 'Slovensko', flag: '🇸🇰' },
      { code: 'us', name: 'USA', flag: '🇺🇸' },
      { code: 'gb', name: 'UK', flag: '🇬🇧' },
      { code: 'de', name: 'Německo', flag: '🇩🇪' },
      { code: 'pl', name: 'Polsko', flag: '🇵🇱' },
    ];
    
    const countryTabsHtml = currentTab === 'music' ? `
      <div class="ranking-country-tabs">
        ${countries.map(c => `
          <button class="chart-tab ${musicCountry === c.code ? 'active' : ''}" onclick="NW.loadRankings('music', '${c.code}')">
            <span class="chart-tab-flag">${c.flag}</span>
            <span class="chart-tab-name">${c.name}</span>
          </button>
        `).join('')}
      </div>
    ` : '';
    
    // Render content based on current tab
    let contentHtml = '';
    
    if (currentTab === 'music') {
      contentHtml = renderMusicRankings(music, musicCountry, countries, updated.music);
    } else if (currentTab === 'movies') {
      contentHtml = renderMovieRankings(movies, updated.movies);
    } else if (currentTab === 'tv') {
      contentHtml = renderTvRankings(tv, updated.tv);
    } else if (currentTab === 'netflix') {
      contentHtml = renderNetflixRankings(netflix, updated.netflix);
    } else if (currentTab === 'ct') {
      contentHtml = renderCtRankings(ct, updated.ct);
    }
    
    view.innerHTML = `
      <div class="rankings-container">
        <div class="ranking-type-tabs">
          ${typeTabsHtml}
        </div>
        ${countryTabsHtml}
        ${contentHtml}
      </div>
    `;
  }
  
  function renderMusicRankings(tracks, countryCode, countries, updated) {
    if (!tracks.length) {
      return `<div class="rankings-empty">${spinner()}</div>`;
    }
    
    const countryName = countries.find(c => c.code === countryCode)?.name || countryCode.toUpperCase();
    
    const trackCards = tracks.map((t, i) => `
      <div class="chart-item chart-item-animate" style="animation-delay: ${i * 20}ms">
        <div class="chart-position ${i < 3 ? 'top' : ''}">${t.position}</div>
        <div class="chart-image">
          ${t.image ? `<img src="${escapeHtml(t.image)}" alt="" loading="lazy" onerror="this.style.display='none'">` : 
            `<div class="chart-image-placeholder">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>
              </svg>
            </div>`}
        </div>
        <div class="chart-info">
          <div class="chart-name">${escapeHtml(t.name)}</div>
          <div class="chart-artist">${escapeHtml(t.artist)}</div>
        </div>
        <a class="chart-link" href="${escapeHtml(t.url)}" target="_blank" rel="noopener" title="Přehrát">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polygon points="5 3 19 12 5 21 5 3"/>
          </svg>
        </a>
      </div>
    `).join('');
    
    return `
      <div class="section-header">
        <h3 class="section-title">Top skladby - ${escapeHtml(countryName)}</h3>
        ${updated ? `<span class="section-time">Aktualizováno ${updated}</span>` : ''}
      </div>
      <div class="chart-list">
        ${trackCards}
      </div>
    `;
  }
  
  function renderMovieRankings(movies, updated) {
    if (!movies.length) {
      return `<div class="rankings-empty">${spinner()}</div>`;
    }
    
    const movieCards = movies.map((m, i) => {
      const hasUrl = m.url && m.url !== '#';
      const tag = hasUrl ? 'a' : 'div';
      const linkAttrs = hasUrl ? `href="${escapeHtml(m.url)}" target="_blank" rel="noopener"` : '';
      
      return `
      <${tag} ${linkAttrs} class="ranking-card ranking-card-poster ranking-item-animate" style="animation-delay: ${i * 30}ms">
        <div class="ranking-position ${i < 3 ? 'top' : ''}">${m.position}</div>
        <div class="ranking-poster">
          ${m.image ? `<img src="${escapeHtml(m.image)}" alt="" loading="lazy" onerror="this.parentElement.classList.add('no-poster')">` : ''}
          <div class="ranking-poster-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="2" width="20" height="20" rx="2.18"/>
              <line x1="7" y1="2" x2="7" y2="22"/>
              <line x1="17" y1="2" x2="17" y2="22"/>
            </svg>
          </div>
        </div>
        <div class="ranking-info">
          <div class="ranking-title">${escapeHtml(m.name)}</div>
          <div class="ranking-meta">
            ${m.year ? `<span class="ranking-year">${m.year}</span>` : ''}
            ${m.genre ? `<span class="ranking-genre">${escapeHtml(m.genre)}</span>` : ''}
            ${m.price ? `<span class="ranking-price">${escapeHtml(m.price)}</span>` : ''}
          </div>
          ${m.summary ? `<p class="ranking-overview">${escapeHtml(m.summary)}</p>` : ''}
        </div>
      </${tag}>
    `}).join('');
    
    return `
      <div class="section-header">
        <h3 class="section-title">Top filmy</h3>
        <span class="section-badge">iTunes CZ</span>
      </div>
      <div class="rankings-grid rankings-grid-posters">
        ${movieCards}
      </div>
    `;
  }
  
  function renderTvRankings(shows, updated) {
    if (!shows.length) {
      return `<div class="rankings-empty">${spinner()}</div>`;
    }
    
    const showCards = shows.map((s, i) => {
      const hasUrl = s.url && s.url !== '#';
      const tag = hasUrl ? 'a' : 'div';
      const linkAttrs = hasUrl ? `href="${escapeHtml(s.url)}" target="_blank" rel="noopener"` : '';
      
      return `
      <${tag} ${linkAttrs} class="ranking-card ranking-card-poster ranking-item-animate" style="animation-delay: ${i * 30}ms">
        <div class="ranking-position ${i < 3 ? 'top' : ''}">${s.position}</div>
        <div class="ranking-poster">
          ${s.image ? `<img src="${escapeHtml(s.image)}" alt="" loading="lazy" onerror="this.parentElement.classList.add('no-poster')">` : ''}
          <div class="ranking-poster-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="7" width="20" height="15" rx="2"/>
              <polyline points="17 2 12 7 7 2"/>
            </svg>
          </div>
        </div>
        <div class="ranking-info">
          <div class="ranking-title">${escapeHtml(s.name)}</div>
          <div class="ranking-meta">
            ${s.season ? `<span class="ranking-season">${escapeHtml(s.season)}</span>` : ''}
            ${s.year ? `<span class="ranking-year">${s.year}</span>` : ''}
            ${s.genre ? `<span class="ranking-genre">${escapeHtml(s.genre)}</span>` : ''}
          </div>
        </div>
      </${tag}>
    `}).join('');
    
    return `
      <div class="section-header">
        <h3 class="section-title">Top seriály</h3>
        <span class="section-badge">iTunes US</span>
      </div>
      <div class="rankings-grid rankings-grid-posters">
        ${showCards}
      </div>
    `;
  }
  
  function renderNetflixRankings(items, updated) {
    if (!items.length) {
      return `<div class="rankings-empty">${spinner()}</div>`;
    }
    
    const cards = items.map((item, i) => {
      const hasUrl = item.url && item.url !== '#';
      const tag = hasUrl ? 'a' : 'div';
      const linkAttrs = hasUrl ? `href="${escapeHtml(item.url)}" target="_blank" rel="noopener"` : '';
      
      return `
      <${tag} ${linkAttrs} class="ranking-card ranking-card-poster ranking-item-animate" style="animation-delay: ${i * 30}ms">
        <div class="ranking-position ${i < 3 ? 'top' : ''}">${item.position}</div>
        <div class="ranking-poster">
          ${item.image ? `<img src="${escapeHtml(item.image)}" alt="" loading="lazy" onerror="this.parentElement.classList.add('no-poster')">` : ''}
          <div class="ranking-poster-placeholder">
            <svg viewBox="0 0 24 24" fill="currentColor">
              <path d="M5.398 0v.006c3.028 8.556 5.37 15.175 8.348 23.596 2.344.058 4.85.398 4.854.398-2.8-7.924-5.923-16.747-8.487-24h-4.715zm8.489 0v9.63L18.6 22.951c-.043-7.86-.004-15.913.002-22.95l-4.715-.001zm-8.49 0l-.002 14.566c.003 2.193.002 4.386.002 6.58 1.097-.063 3.255-.363 4.713-.558V0h-4.713z"/>
            </svg>
          </div>
        </div>
        <div class="ranking-info">
          <div class="ranking-title">${escapeHtml(item.name)}</div>
          <div class="ranking-meta">
            <span class="ranking-type">${item.type === 'film' ? 'Film' : 'Seriál'}</span>
          </div>
        </div>
      </${tag}>
    `}).join('');
    
    return `
      <div class="section-header">
        <h3 class="section-title">Netflix Top 10 - Česko</h3>
        ${updated ? `<span class="section-time">Aktualizováno ${updated}</span>` : ''}
      </div>
      <div class="rankings-grid rankings-grid-posters">
        ${cards}
      </div>
    `;
  }
  
  function renderCtRankings(items, updated) {
    if (!items.length) {
      return `<div class="rankings-empty">${spinner()}</div>`;
    }
    
    const cards = items.map((item, i) => {
      const hasUrl = item.url && item.url !== '#';
      const tag = hasUrl ? 'a' : 'div';
      const linkAttrs = hasUrl ? `href="${escapeHtml(item.url)}" target="_blank" rel="noopener"` : '';
      
      return `
      <${tag} ${linkAttrs} class="ranking-card ranking-card-poster ranking-item-animate" style="animation-delay: ${i * 30}ms">
        <div class="ranking-position ${i < 3 ? 'top' : ''}">${item.position}</div>
        <div class="ranking-poster">
          ${item.image ? `<img src="${escapeHtml(item.image)}" alt="" loading="lazy" onerror="this.parentElement.classList.add('no-poster')">` : ''}
          <div class="ranking-poster-placeholder">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2" y="3" width="20" height="14" rx="2"/>
              <polygon points="10 7 16 10 10 13 10 7"/>
            </svg>
          </div>
        </div>
        <div class="ranking-info">
          <div class="ranking-title">${escapeHtml(item.name)}</div>
          <div class="ranking-meta">
            <span class="ranking-source">ČT iVysílání</span>
          </div>
        </div>
      </${tag}>
    `}).join('');
    
    return `
      <div class="section-header">
        <h3 class="section-title">Nejsledovanější na ČT</h3>
        ${updated ? `<span class="section-time">${updated}</span>` : ''}
      </div>
      <div class="rankings-grid rankings-grid-posters">
        ${cards}
      </div>
    `;
  }

  // Keep old loadCharts for backwards compatibility
  async function loadCharts(country = 'cz') {
    return loadRankings('music', country);
  }

  function renderCharts() {
    return renderRankings();
  }

  function articleCard(a) {
    const hasImage = !!a.image;
    const cardClass = hasImage ? 'card-article card-featured' : 'card-article card-compact';
    
    // onload handler to detect small/blurry images - switch to horizontal layout
    const imgOnload = `onload="if(this.naturalWidth<300||this.naturalHeight<200){this.parentElement.classList.remove('card-featured');this.parentElement.classList.add('card-small-thumb')}"`;
    const imgOnerror = `onerror="this.style.display='none';this.parentElement.classList.remove('card-featured');this.parentElement.classList.add('card-compact')"`;
    
    return `
      <article class="${cardClass}">
        ${hasImage ? `<img class="card-thumb" src="${escapeHtml(a.image)}" alt="" loading="lazy" ${imgOnload} ${imgOnerror}>` : ''}
        <div class="card-body">
          <div class="card-meta">
            <span class="badge-source" style="background:${a.source_color}">${escapeHtml(a.source)}</span>
            <span class="badge-category">${escapeHtml(a.category_name)}</span>
            <span class="muted small">${escapeHtml(a.published || '')}</span>
          </div>
          <h4 class="card-title">${escapeHtml(a.title)}</h4>
          ${hasImage ? `<p class="card-summary">${escapeHtml(a.summary)}</p>` : ''}
          <div class="card-actions">
            <button class="btn btn-primary" onclick='NW.openArticle(${JSON.stringify(a)})'>Číst</button>
            <a class="btn btn-ghost" href="${escapeHtml(a.link)}" target="_blank" rel="noopener">Zdroj</a>
          </div>
        </div>
      </article>
    `;
  }

  // === Article Modal ===
  async function openArticle(article) {
    state.currentArticle = article;
    
    qs('#articleTitle').textContent = article.title;
    qs('#articleSource').textContent = article.source;
    qs('#articleSource').style.background = article.source_color;
    qs('#articleCategory').textContent = article.category_name || '';
    qs('#articlePublished').textContent = article.published || '';
    qs('#articleLink').href = article.link;
    
    const imgWrap = qs('#articleImage');
    imgWrap.innerHTML = article.image 
      ? `<img src="${escapeHtml(article.image)}" alt="" onload="if(this.naturalWidth<400)this.parentElement.style.display='none'" onerror="this.parentElement.style.display='none'">` 
      : '';
    imgWrap.style.display = article.image ? '' : 'none';
    
    const sourceDomain = new URL(article.link).hostname.replace('www.', '');
    
    // Show summary immediately
    const summaryHtml = article.summary ? `<p>${escapeHtml(article.summary)}</p>` : '';
    qs('#articleContent').innerHTML = summaryHtml + `<div class="article-loading-more"><div class="spinner-ring"></div><span>Načítám více...</span></div>`;
    
    // Reset TTS button
    stopSpeaking();
    
    openModal();
    
    try {
      const res = await axios.get(`/api/article?url=${encodeURIComponent(article.link)}`, { timeout: 10000 });
      const content = res.data.content || '';
      
      if (content && content !== 'Obsah se nepodařilo načíst.') {
        // Split into paragraphs and take first 3
        const paragraphs = content.split(/\n\n+/).filter(p => p.trim() && p.trim().length > 20);
        const preview = paragraphs.slice(0, 3);
        const hasMore = paragraphs.length > 3;
        
        if (preview.length > 0) {
          let html = preview.map(p => `<p>${escapeHtml(p.trim())}</p>`).join('');
          
          if (hasMore) {
            html += `<p class="article-continue">Článek pokračuje na <a href="${escapeHtml(article.link)}" target="_blank" rel="noopener">${escapeHtml(sourceDomain)}</a>...</p>`;
          }
          
          qs('#articleContent').innerHTML = html;
          return;
        }
      }
      
      // Fallback to RSS summary only
      qs('#articleContent').innerHTML = article.summary 
        ? `<p>${escapeHtml(article.summary)}</p><p class="article-continue">Celý článek na <a href="${escapeHtml(article.link)}" target="_blank" rel="noopener">${escapeHtml(sourceDomain)}</a></p>` 
        : `<p class="muted">Náhled není k dispozici.</p>`;
        
    } catch (e) {
      console.error('Article fetch error:', e);
      // Fallback to RSS summary on error
      qs('#articleContent').innerHTML = article.summary 
        ? `<p>${escapeHtml(article.summary)}</p><p class="article-continue">Celý článek na <a href="${escapeHtml(article.link)}" target="_blank" rel="noopener">${escapeHtml(sourceDomain)}</a></p>` 
        : `<p class="muted">Náhled není k dispozici.</p>`;
    }
  }
  
  // === Text-to-Speech ===
  function speakArticle() {
    if (!state.currentArticle) return;
    
    // Stop if already speaking
    if (speechSynthesis.speaking) {
      stopSpeaking();
      return;
    }
    
    const content = qs('#articleContent');
    const text = state.currentArticle.title + '. ' + content.textContent;
    
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'cs-CZ';
    utterance.rate = 1;
    
    // Find Czech voice if available
    const voices = speechSynthesis.getVoices();
    const czechVoice = voices.find(v => v.lang.startsWith('cs'));
    if (czechVoice) {
      utterance.voice = czechVoice;
    }
    
    utterance.onstart = () => {
      qs('#speakBtn').classList.add('speaking');
    };
    
    utterance.onend = () => {
      qs('#speakBtn').classList.remove('speaking');
    };
    
    utterance.onerror = () => {
      qs('#speakBtn').classList.remove('speaking');
    };
    
    speechSynthesis.speak(utterance);
  }
  
  function stopSpeaking() {
    speechSynthesis.cancel();
    const btn = qs('#speakBtn');
    if (btn) btn.classList.remove('speaking');
  }

  function openModal() {
    state.modalOpen = true;
    qs('#modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    state.modalOpen = false;
    state.currentArticle = null;
    stopSpeaking();
    qs('#modal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  // === Categories Modal (Mobile) ===
  function openCategoriesModal() {
    const body = qs('#categoriesModalBody');
    
    const html = Object.entries(state.categories).map(([key, cat]) => {
      const count = state.categoryCounts[key] || 0;
      return `
        <div class="category-card" onclick="NW.selectCategoryMobile('${key}')">
          <div class="category-icon" style="background:${cat.color}">
            ${CATEGORY_ICONS[key] || CATEGORY_ICONS.domaci}
          </div>
          <div class="category-name">${cat.name}</div>
          <div class="category-count">${count} článků</div>
        </div>
      `;
    }).join('');
    
    body.innerHTML = `<div class="categories-grid">${html}</div>`;
    qs('#categoriesModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeCategoriesModal() {
    qs('#categoriesModal').classList.add('hidden');
    document.body.style.overflow = '';
  }

  function selectCategoryMobile(key) {
    closeCategoriesModal();
    setFilter('category', key);
    navigate('feed');
  }

  function filterBySource(sourceName) {
    // Clear sources and set only this one for direct navigation
    state.filters.sources = [sourceName];
    updateFiltersUI();
    navigate('feed');
  }

  // === Sidebar (Mobile) ===
  function toggleSidebar() {
    state.sidebarOpen = !state.sidebarOpen;
    qs('.sidebar').classList.toggle('open', state.sidebarOpen);
    qs('#sidebarOverlay').classList.toggle('visible', state.sidebarOpen);
    qs('#sidebarOverlay').classList.toggle('hidden', !state.sidebarOpen);
  }

  function closeSidebar() {
    state.sidebarOpen = false;
    qs('.sidebar').classList.remove('open');
    qs('#sidebarOverlay').classList.remove('visible');
    qs('#sidebarOverlay').classList.add('hidden');
  }

  // === Theme ===
  function applyTheme(themeKey) {
    const key = THEMES[themeKey] ? themeKey : 'midnight';
    state.theme = key;
    localStorage.setItem('nw-theme', key);
    document.documentElement.setAttribute('data-theme', key);
  }

  function setTheme(themeKey) {
    applyTheme(themeKey);
    renderSettings();
  }

  // === UI Helpers ===
  function spinner() {
    return `<div class="spinner"><div class="spinner-ring"></div><span>Načítám...</span></div>`;
  }

  function emptyState(title, subtitle) {
    return `
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <circle cx="11" cy="11" r="8"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <p><strong>${escapeHtml(title)}</strong><br>${escapeHtml(subtitle)}</p>
      </div>
    `;
  }

  function toast(msg, type = 'info', timeout = 2500, replace = false) {
    const wrap = qs('#alerts');
    if (replace) wrap.innerHTML = '';
    const el = document.createElement('div');
    el.className = `alert ${type}`;
    el.textContent = msg;
    wrap.appendChild(el);
    if (timeout) setTimeout(() => el.remove(), timeout);
  }

  // === Public API ===
  return {
    init,
    navigate,
    reload,
    setFilter,
    toggleSourceFilter,
    clearSourceFilters,
    clearSearch,
    openArticle,
    setTheme,
    selectCategoryMobile,
    filterBySource,
    setSourceColor,
    resetSourceColor,
    speakArticle,
    setSortBy,
    toggleSortDropdown,
    loadCharts,
    loadRankings,
    resetCategoryOrder,
  };
})();

document.addEventListener('DOMContentLoaded', NW.init);

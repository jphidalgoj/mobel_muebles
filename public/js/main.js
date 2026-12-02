/**
 * MOBEL - Modern & Luxury Furniture
 * Interactive Engine: Preloader, Hero Slider, Catalog Filtering, Video Crossfade,
 * Wishlist, Quick View Modal, and Mobile UX.
 */

function safeAssetUrl(path) {
  const fallback = ((window.MOBEL_BASE_URL || '').replace(/\/+$/, '')) + '/images/logo-dark.png';
  if (!path) return fallback;
  let clean = String(path).trim().replace(/\\/g, '/');
  if (!clean) return fallback;

  if (/^(https?:)?\/\//i.test(clean) || clean.startsWith('data:')) {
    try {
      return clean.includes('%') ? clean : encodeURI(clean);
    } catch (e) {
      return clean;
    }
  }

  let full = clean;
  if (!clean.startsWith('/')) {
    clean = clean.replace(/^public\//i, '');
    const base = (window.MOBEL_BASE_URL || '').replace(/\/+$/, '');
    full = base ? `${base}/${clean}` : `/${clean}`;
  }

  try {
    return full.includes('%') ? full : encodeURI(full);
  } catch (e) {
    return full;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  // --- 1. PRELOADER & INITIALIZATION ---
  initPreloader();

  // --- 2. HEADER & MOBILE DRAWER ---
  initHeaderAndDrawer();

  // --- 3. HERO SLIDER ---
  initHeroSlider();

  // --- 4. DYNAMIC CATALOG ---
  initCatalog();

  // --- 5. VIDEO SHOWCASE CONTROLLER (SECUENCIA CONTINUA) ---
  initVideoShowcase();

  // --- 5.1. AUDITORIUM VIDEO CONTROLS ---
  initAuditoriumVideoControls();

  // --- 6. GALERÍA DE ESPACIOS & LIGHTBOX ---
  initGallery();

  // --- 7. WISHLIST MANAGEMENT ---
  initWishlist();

  // --- 8. QUICK VIEW MODAL ---
  initQuickView();

  // --- 9. GENERAL INTERACTIVE ELEMENTS ---
  initGeneralInteractions();
});

/* ==========================================================================
   1. PRELOADER ANIMATION
   ========================================================================== */
function initPreloader() {
  const preloader = document.getElementById('preloader');
  const progressFill = document.getElementById('preloaderFill');
  const numberText = document.getElementById('preloaderNumber');

  if (!preloader) return;

  let progress = 0;
  const interval = setInterval(() => {
    progress += Math.floor(Math.random() * 8) + 4;
    if (progress > 100) progress = 100;

    if (progressFill) progressFill.style.width = progress + '%';
    if (numberText) numberText.textContent = progress + '%';

    if (progress === 100) {
      clearInterval(interval);
      setTimeout(() => {
        preloader.classList.add('fade-out');
        document.body.classList.remove('modal-open');
      }, 400);
    }
  }, 45);

  // Fallback to guarantee preloader is removed even on slow network
  window.addEventListener('load', () => {
    setTimeout(() => {
      if (preloader && !preloader.classList.contains('fade-out')) {
        if (progressFill) progressFill.style.width = '100%';
        if (numberText) numberText.textContent = '100%';
        preloader.classList.add('fade-out');
      }
    }, 1800);
  });
}

/* ==========================================================================
   2. HEADER, STICKY & MOBILE DRAWER
   ========================================================================== */
function initHeaderAndDrawer() {
  const header = document.querySelector('.site-header');
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const drawer = document.getElementById('mobileDrawer');
  const drawerOverlay = document.getElementById('drawerOverlay');
  const drawerCloseBtn = document.getElementById('drawerCloseBtn');

  // Sticky header on scroll
  window.addEventListener('scroll', () => {
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }, { passive: true });

  // Open drawer
  const openDrawer = () => {
    drawer.classList.add('active');
    drawerOverlay.classList.add('active');
    document.body.classList.add('modal-open');
  };

  // Close drawer
  const closeDrawer = () => {
    drawer.classList.remove('active');
    drawerOverlay.classList.remove('active');
    document.body.classList.remove('modal-open');
  };

  if (hamburgerBtn) hamburgerBtn.addEventListener('click', openDrawer);
  if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  // Close drawer on link click
  document.querySelectorAll('.drawer-link').forEach(link => {
    link.addEventListener('click', () => {
      closeDrawer();
    });
  });

  // Mobile bottom bar menu button
  const bottomMenuBtn = document.getElementById('bottomMenuBtn');
  if (bottomMenuBtn) {
    bottomMenuBtn.addEventListener('click', (e) => {
      e.preventDefault();
      openDrawer();
    });
  }
}

/* ==========================================================================
   3. HERO SLIDER ENGINE
   ========================================================================== */
function initHeroSlider() {
  const slides = document.querySelectorAll('.hero-slide');
  const dotsContainer = document.getElementById('heroSliderDots');
  const progressBar = document.getElementById('heroProgressBar');
  const prevBtn = document.getElementById('heroPrevBtn');
  const nextBtn = document.getElementById('heroNextBtn');
  const sliderTrack = document.getElementById('heroSliderTrack');

  if (!slides.length) return;

  let currentSlide = 0;
  const slideCount = slides.length;
  const duration = 5500; // 5.5s per slide
  let slideTimer = null;
  let progressStartTime = 0;
  let progressAnimFrame = null;

  // Create dots
  dotsContainer.innerHTML = '';
  slides.forEach((_, idx) => {
    const dot = document.createElement('button');
    dot.className = `slider-dot ${idx === 0 ? 'active' : ''}`;
    dot.setAttribute('aria-label', `Ir al slide ${idx + 1}`);
    dot.addEventListener('click', () => {
      goToSlide(idx);
    });
    dotsContainer.appendChild(dot);
  });

  const dots = dotsContainer.querySelectorAll('.slider-dot');
  const transitionAccent = document.createElement('div');
  transitionAccent.className = 'hero-transition-accent';
  transitionAccent.setAttribute('aria-hidden', 'true');
  if (sliderTrack) sliderTrack.appendChild(transitionAccent);
  let accentAnimation;
  slides.forEach((slide, index) => { slide.inert = index !== currentSlide; });

  function updateSlide(index) {
    if (index !== currentSlide && !matchMedia('(prefers-reduced-motion: reduce)').matches && transitionAccent.animate) {
      if (accentAnimation) accentAnimation.cancel();
      accentAnimation = transitionAccent.animate([
        { transform: 'translateX(-110%) skewX(-12deg)', opacity: 0 },
        { opacity: 0.65, offset: 0.3 },
        { transform: 'translateX(110%) skewX(-12deg)', opacity: 0 }
      ], { duration: 1000, easing: 'cubic-bezier(.32,.72,0,1)' });
    }
    slides.forEach((slide, idx) => {
      slide.classList.toggle('active', idx === index);
      slide.inert = idx !== index;
    });
    dots.forEach((dot, idx) => {
      dot.classList.toggle('active', idx === index);
    });
    currentSlide = index;
    restartProgressBar();
  }

  function nextSlide() {
    const nextIndex = (currentSlide + 1) % slideCount;
    updateSlide(nextIndex);
  }

  function prevSlide() {
    const prevIndex = (currentSlide - 1 + slideCount) % slideCount;
    updateSlide(prevIndex);
  }

  function goToSlide(index) {
    updateSlide(index);
    startAutoSlide();
  }

  function restartProgressBar() {
    cancelAnimationFrame(progressAnimFrame);
    if (!progressBar) return;
    progressBar.style.width = '0%';
    progressStartTime = performance.now();

    function step(currentTime) {
      const elapsed = currentTime - progressStartTime;
      const progress = Math.min((elapsed / duration) * 100, 100);
      progressBar.style.width = `${progress}%`;

      if (elapsed < duration) {
        progressAnimFrame = requestAnimationFrame(step);
      }
    }

    progressAnimFrame = requestAnimationFrame(step);
  }

  function startAutoSlide() {
    clearInterval(slideTimer);
    restartProgressBar();
    slideTimer = setInterval(nextSlide, duration);
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoSlide();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoSlide();
    });
  }

  // Touch Swipe Support for Mobile
  let touchStartX = 0;
  let touchEndX = 0;

  if (sliderTrack) {
    sliderTrack.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    sliderTrack.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });
  }

  function handleSwipe() {
    const threshold = 40;
    if (touchEndX < touchStartX - threshold) {
      // swipe left -> next
      nextSlide();
      startAutoSlide();
    } else if (touchEndX > touchStartX + threshold) {
      // swipe right -> prev
      prevSlide();
      startAutoSlide();
    }
  }

  // Start auto play
  startAutoSlide();
}

/* ==========================================================================
   4. DYNAMIC FURNITURE CATALOG
   ========================================================================== */
function initCatalog() {
  const productsContainer = document.getElementById('productsGrid');
  const filterTabs = document.querySelectorAll('.filter-tab-btn');
  const sortSelect = document.getElementById('catalogSortSelect');
  const countDisplay = document.getElementById('catalogCountDisplay');
  const categoryTiles = document.querySelectorAll('.category-tile');

  const productsData = window.MOBEL_PRODUCTS || (typeof MOBEL_PRODUCTS !== 'undefined' ? MOBEL_PRODUCTS : []);
  if (!productsContainer || !productsData || !productsData.length) return;

  let currentCategory = 'todos';
  let currentSort = 'featured';

  // ---- PAGINACIÓN ----
  const PRODUCTS_PER_PAGE = 12;
  let currentPage = 1;

  // Compute category counts
  updateCategoryCounts();

  function updateCategoryCounts() {
    const list = window.MOBEL_PRODUCTS || productsData;
    filterTabs.forEach(tab => {
      const cat = tab.getAttribute('data-category');
      const badge = tab.querySelector('.tab-count');
      if (badge) {
        if (cat === 'todos') {
          badge.textContent = list.length;
        } else {
          const count = list.filter(p => p.category === cat).length;
          badge.textContent = count;
        }
      }
    });
  }

  function renderProducts() {
    const list = window.MOBEL_PRODUCTS || productsData;
    let filtered = currentCategory === 'todos'
      ? [...list]
      : list.filter(p => p.category === currentCategory);

    // Apply sorting
    if (currentSort === 'price-asc') {
      filtered.sort((a, b) => getProductMinPrice(a) - getProductMinPrice(b));
    } else if (currentSort === 'price-desc') {
      filtered.sort((a, b) => getProductMinPrice(b) - getProductMinPrice(a));
    } else if (currentSort === 'rating') {
      filtered.sort((a, b) => b.rating - a.rating);
    }

    // ---- PAGINACIÓN: calcular páginas ----
    const totalItems = filtered.length;
    const totalPages = Math.ceil(totalItems / PRODUCTS_PER_PAGE);
    if (currentPage > totalPages) currentPage = totalPages || 1;
    const startIdx = (currentPage - 1) * PRODUCTS_PER_PAGE;
    const endIdx = startIdx + PRODUCTS_PER_PAGE;
    const pageItems = filtered.slice(startIdx, endIdx);

    // Update count display
    if (countDisplay) {
      countDisplay.innerHTML = totalItems > 0
        ? `Mostrando <strong>${startIdx + 1}–${Math.min(endIdx, totalItems)}</strong> de ${totalItems} diseños exclusivos`
        : `Mostrando <strong>0</strong> diseños exclusivos`;
    }

    // Libera los elementos anteriores al cambiar de categoría u orden.
    if (sectionMotionObserver) {
      productsContainer.querySelectorAll('.motion-ready').forEach(card => sectionMotionObserver.unobserve(card));
    }
    productsContainer.innerHTML = '';

    const wishlist = getWishlist();

    pageItems.forEach(product => {
      const isLiked = wishlist.includes(product.id);
      const card = document.createElement('div');
      card.className = 'product-card';
      card.setAttribute('data-id', product.id);

      // Badges
      let badgeHtml = '';
      if (product.badge) {
        const badgeClass = product.badge.toLowerCase().includes('lujo') || product.badge.toLowerCase().includes('bestseller') ? 'gold' :
                           product.badge.toLowerCase().includes('icono') || product.badge.toLowerCase().includes('marca') ? 'teal' : '';
        badgeHtml = `<span class="product-badge-tag ${badgeClass}">${product.badge}</span>`;
      }

      // Format Price
      const formattedPrice = `$${product.price.toLocaleString('es-EC')}`;
      const formattedOldPrice = product.oldPrice ? `$${product.oldPrice.toLocaleString('es-EC')}` : '';

      // Safe image URL
      const safeImg = safeAssetUrl(product.image);
      const fallbackImg = safeAssetUrl('images/logo-dark.png');

      card.innerHTML = `
        <div class="product-card-media">
          ${badgeHtml}
          <button class="wishlist-toggle-btn ${isLiked ? 'liked' : ''}" data-id="${product.id}" aria-label="Guardar en favoritos">
            <svg viewBox="0 0 24 24" fill="${isLiked ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
          </button>
          <img src="${safeImg}" alt="${product.name}" class="product-card-img" loading="lazy" onerror="this.onerror=null;this.src='${fallbackImg}';">
          <div class="product-quick-view-overlay">
            <button class="quick-view-btn" data-id="${product.id}">Vista Rápida</button>
          </div>
        </div>
        <div class="product-card-body">
          <span class="product-cat-label">${product.categoryLabel}</span>
          <h3 class="product-card-title">${product.name}</h3>
          <div class="product-rating-box">
            <div class="rating-stars">
              ${'★'.repeat(Math.floor(product.rating))}
            </div>
            <span>${product.rating} (${product.reviews})</span>
          </div>
          ${renderProductVariants(product)}
          <div class="product-card-actions">
            <a href="${getProductQuoteLink(product)}" target="_blank" rel="noopener noreferrer" class="btn-card-quote">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
              </svg>
              Cotizar
            </a>
            <button class="btn-card-view-details quick-view-btn" data-id="${product.id}" aria-label="Ver detalles">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"></path>
              </svg>
            </button>
          </div>
        </div>
      `;

      productsContainer.appendChild(card);
    });

    // Attach listeners to newly rendered items
    attachCardListeners();
    observeMotionElements(productsContainer.querySelectorAll('.product-card'));

    // ---- RENDERIZAR PAGINACIÓN ----
    renderPagination(totalPages);
  }

  function renderPagination(totalPages) {
    // Remove any existing pagination container
    const existing = document.getElementById('catalogPagination');
    if (existing) existing.remove();

    if (totalPages <= 1) return;

    const paginationContainer = document.createElement('div');
    paginationContainer.id = 'catalogPagination';
    paginationContainer.className = 'catalog-pagination';

    // Previous button
    const prevBtn = document.createElement('button');
    prevBtn.className = 'pagination-btn pagination-prev';
    prevBtn.disabled = currentPage === 1;
    prevBtn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>`;
    prevBtn.setAttribute('aria-label', 'Página anterior');
    prevBtn.addEventListener('click', () => goToPage(currentPage - 1));
    paginationContainer.appendChild(prevBtn);

    // Page number buttons with ellipsis logic
    const pages = generatePageNumbers(currentPage, totalPages);
    pages.forEach(p => {
      if (p === '...') {
        const dots = document.createElement('span');
        dots.className = 'pagination-dots';
        dots.textContent = '···';
        paginationContainer.appendChild(dots);
      } else {
        const btn = document.createElement('button');
        btn.className = 'pagination-btn pagination-num' + (p === currentPage ? ' active' : '');
        btn.textContent = p;
        btn.setAttribute('aria-label', 'Página ' + p);
        btn.addEventListener('click', () => goToPage(p));
        paginationContainer.appendChild(btn);
      }
    });

    // Next button
    const nextBtn = document.createElement('button');
    nextBtn.className = 'pagination-btn pagination-next';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>`;
    nextBtn.setAttribute('aria-label', 'Página siguiente');
    nextBtn.addEventListener('click', () => goToPage(currentPage + 1));
    paginationContainer.appendChild(nextBtn);

    // Insert pagination after the products grid
    productsContainer.parentNode.insertBefore(paginationContainer, productsContainer.nextSibling);
  }

  function generatePageNumbers(current, total) {
    // Always show first, last, current, and neighbors; use ellipsis for gaps
    const pages = [];
    if (total <= 7) {
      for (let i = 1; i <= total; i++) pages.push(i);
    } else {
      pages.push(1);
      if (current > 3) pages.push('...');
      for (let i = Math.max(2, current - 1); i <= Math.min(total - 1, current + 1); i++) {
        pages.push(i);
      }
      if (current < total - 2) pages.push('...');
      pages.push(total);
    }
    return pages;
  }

  function goToPage(page) {
    currentPage = page;
    renderProducts();
    // Scroll suavemente al inicio del catálogo
    const catalogSection = document.getElementById('catalogo');
    if (catalogSection) {
      catalogSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }

  // Filter tab clicks
  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      filterTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      currentCategory = tab.getAttribute('data-category');
      currentPage = 1;
      renderProducts();
    });
  });

  // Sort change
  if (sortSelect) {
    sortSelect.addEventListener('change', (e) => {
      currentSort = e.target.value;
      currentPage = 1;
      renderProducts();
    });
  }

  // Category tiles click in Quick Showcase
  categoryTiles.forEach(tile => {
    tile.addEventListener('click', () => {
      const cat = tile.getAttribute('data-category');
      const targetTab = document.querySelector(`.filter-tab-btn[data-category="${cat}"]`);
      if (targetTab) {
        filterTabs.forEach(t => t.classList.remove('active'));
        targetTab.classList.add('active');
        currentCategory = cat;
        currentPage = 1;
        renderProducts();
        const catalogSection = document.getElementById('catalogo');
        if (catalogSection) {
          catalogSection.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });

  // Attach Wishlist & Quick View handlers
  function attachCardListeners() {
    // Wishlist buttons
    document.querySelectorAll('.wishlist-toggle-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const id = btn.getAttribute('data-id');
        toggleWishlist(id, btn);
      });
    });

    // Quick view buttons
    document.querySelectorAll('.quick-view-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const id = btn.getAttribute('data-id');
        openQuickViewModal(id);
      });
    });
  }

  // Initial render
  renderProducts();

  // Expose function to jump to category from anywhere
  window.jumpToCategory = function(cat) {
    const targetTab = document.querySelector(`.filter-tab-btn[data-category="${cat}"]`);
    if (targetTab) {
      filterTabs.forEach(t => t.classList.remove('active'));
      targetTab.classList.add('active');
      currentCategory = cat;
      currentPage = 1;
      renderProducts();
      const catalogSection = document.getElementById('catalogo');
      if (catalogSection) catalogSection.scrollIntoView({ behavior: 'smooth' });
    }
  };
}

/* ==========================================================================
   5. VIDEO SHOWCASE ENGINE (SECUENCIA CONTINUA AUTOMÁTICA ESCENA 1 -> 2)
   Videos pasan en secuencia uno a uno, sin audio.
   ========================================================================== */
const MOBEL_VIDEOS = [
  {
    title: 'Escena 01: Armonía y Espacio',
    desc: 'Aprecia cómo la luz, los volúmenes y las proporciones se integran con el mobiliario MOBEL para crear una atmósfera envolvente.',
    tag: 'Interiorismo en Vivo'
  },
  {
    title: 'Escena 02: Texturas & Detalles',
    desc: 'Explora la perfección de los ensambles, maderas nobles y acabados de autor concebidos para perdurar por generaciones.',
    tag: 'Artesanía de Precisión'
  }
];

function initVideoShowcase() {
  const video1 = document.getElementById('videoPlayer1');
  const video2 = document.getElementById('videoPlayer2');
  const wrapper = document.querySelector('.video-container-wrapper');
  const bigPlayBtn = document.getElementById('videoBigPlayBtn');
  const sceneTabs = document.querySelectorAll('.scene-tab-pill');
  const progressBar = document.getElementById('videoTimelineFill');
  const titleElem = document.getElementById('videoSceneTitle');
  const descElem = document.getElementById('videoSceneDesc');
  const tagElem = document.getElementById('videoTagLabel');
  const sequenceBadge = document.getElementById('videoSequenceBadge');

  if (!video1 || !video2) return;

  const videos = [video1, video2];
  let currentActiveIndex = 0;
  let isPlaying = true;
  let isTransitioning = false;

  // Ambos videos NUNCA tienen audio (estricto silencio como solicitado)
  videos.forEach(v => {
    v.muted = true;
    v.defaultMuted = true;
    v.volume = 0;
    v.removeAttribute('loop');
  });

  // Pre-cargar video 2 para transición inmediata
  video2.load();

  function playActiveVideo() {
    const active = videos[currentActiveIndex];
    if (!active) return;
    active.muted = true;
    const p = active.play();
    if (p !== undefined) {
      p.then(() => {
        isPlaying = true;
        if (wrapper) wrapper.classList.remove('is-paused');
        updatePlayButtonState();
      }).catch(() => {
        isPlaying = false;
        if (wrapper) wrapper.classList.add('is-paused');
        updatePlayButtonState();
      });
    }
  }

  // Iniciar reproducción automática de escena 1
  playActiveVideo();

  function switchScene(index, manual = false) {
    if (index === currentActiveIndex && !manual) return;
    if (isTransitioning) return;
    isTransitioning = true;

    const currentVid = videos[currentActiveIndex];
    const nextVid = videos[index];
    const sceneData = MOBEL_VIDEOS[index];

    // Reiniciar y asegurar silencio absoluto en el siguiente video
    nextVid.currentTime = 0;
    nextVid.muted = true;
    nextVid.volume = 0;

    // Reproducir de inmediato
    const playPromise = nextVid.play();
    if (playPromise !== undefined) {
      playPromise.catch(() => {});
    }

    // Transición visual cruzada suave (crossfade)
    nextVid.classList.add('active');
    currentVid.classList.remove('active');

    // Pausar el video previo tras el desvanecimiento para optimizar memoria
    setTimeout(() => {
      currentVid.pause();
      currentVid.currentTime = 0;
      isTransitioning = false;
    }, 900);

    currentActiveIndex = index;
    isPlaying = true;
    if (wrapper) wrapper.classList.remove('is-paused');
    updatePlayButtonState();

    // Actualizar títulos e información descriptiva
    if (titleElem && sceneData) titleElem.textContent = sceneData.title;
    if (descElem && sceneData) descElem.textContent = sceneData.desc;
    if (tagElem && sceneData) tagElem.textContent = sceneData.tag;

    // Actualizar indicador de secuencia
    if (sequenceBadge) {
      sequenceBadge.textContent = `Secuencia en curso: Escena 0${index + 1} de 02`;
    }

    // Actualizar tabs activos
    sceneTabs.forEach((tab, idx) => {
      tab.classList.toggle('active', idx === index);
    });
  }

  // Secuencia automática: cuando video 1 termina pasa a video 2
  video1.addEventListener('ended', () => {
    switchScene(1);
  });

  // Cuando video 2 termina, retorna cíclicamente a video 1
  video2.addEventListener('ended', () => {
    switchScene(0);
  });

  // Detección precisa de finalización (salvaguarda si el evento ended se retrasa)
  [video1, video2].forEach((vid, idx) => {
    vid.addEventListener('timeupdate', () => {
      if (vid.duration && (vid.duration - vid.currentTime < 0.25) && currentActiveIndex === idx && !isTransitioning) {
        const nextIdx = (idx + 1) % videos.length;
        switchScene(nextIdx);
      }
    });
  });

  // Selector manual por tabs
  sceneTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const idx = parseInt(tab.getAttribute('data-scene'), 10);
      switchScene(idx, true);
    });
  });

  // Botón central de Pausa/Play sutil
  if (bigPlayBtn) {
    bigPlayBtn.addEventListener('click', () => {
      const activeVid = videos[currentActiveIndex];
      if (activeVid.paused) {
        activeVid.play();
        isPlaying = true;
        if (wrapper) wrapper.classList.remove('is-paused');
      } else {
        activeVid.pause();
        isPlaying = false;
        if (wrapper) wrapper.classList.add('is-paused');
      }
      updatePlayButtonState();
    });
  }

  function updatePlayButtonState() {
    if (!bigPlayBtn) return;
    if (isPlaying) {
      bigPlayBtn.innerHTML = `
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
          <rect x="6" y="4" width="4" height="16"></rect>
          <rect x="14" y="4" width="4" height="16"></rect>
        </svg>
      `;
      bigPlayBtn.setAttribute('aria-label', 'Pausar secuencia');
    } else {
      bigPlayBtn.innerHTML = `
        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" style="margin-left:3px">
          <polygon points="5 3 19 12 5 21 5 3"></polygon>
        </svg>
      `;
      bigPlayBtn.setAttribute('aria-label', 'Reproducir secuencia');
    }
  }

  // Reproducción garantizada cuando entra en el viewport
  if ('IntersectionObserver' in window && wrapper) {
    const videoObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const activeVid = videos[currentActiveIndex];
          if (activeVid && activeVid.paused && isPlaying) {
            activeVid.play().catch(() => {});
          }
        }
      });
    }, { threshold: 0.15 });
    videoObserver.observe(wrapper);
  }

  // Barra de progreso sincronizada
  function updateProgress() {
    const activeVid = videos[currentActiveIndex];
    if (activeVid && activeVid.duration) {
      const progress = (activeVid.currentTime / activeVid.duration) * 100;
      if (progressBar) progressBar.style.width = `${progress}%`;
    }
    requestAnimationFrame(updateProgress);
  }
  requestAnimationFrame(updateProgress);
}

/* ==========================================================================
   5.1. AUDITORIUM VIDEO CONTROLS (Play/Pausa, Volumen, Timeline, Fullscreen)
   ========================================================================== */
function initAuditoriumVideoControls() {
  const video = document.getElementById('auditoriumVideoPlayer');
  const card = document.getElementById('auditoriumVideoCard');
  const playBtn = document.getElementById('auditoriumPlayBtn');
  const playIcon = document.getElementById('auditoriumPlayIcon');
  const volumeBtn = document.getElementById('auditoriumVolumeBtn');
  const volumeIcon = document.getElementById('auditoriumVolumeIcon');
  const volumeSlider = document.getElementById('auditoriumVolumeSlider');
  const timelineTrack = document.getElementById('auditoriumTimelineTrack');
  const timelineBar = document.getElementById('auditoriumTimelineBar');
  const timeDisplay = document.getElementById('auditoriumTimeDisplay');
  const fullscreenBtn = document.getElementById('auditoriumFullscreenBtn');

  if (!video || !playBtn) return;

  let isMuted = true;
  let lastVolume = 0.8;

  // --- ICONOS SVG INTERNOS (van dentro de <svg id="auditoriumPlayIcon"> y <svg id="auditoriumVolumeIcon">) ---
  const SHAPE_PAUSE = `<rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect>`;
  const SHAPE_PLAY = `<polygon points="5 3 19 12 5 21 5 3"></polygon>`;
  const SHAPE_VOLUME_OFF = `<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="currentColor"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line>`;
  const SHAPE_VOLUME_ON = `<polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="currentColor"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path><path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>`;

  // Sincronizar estado inicial
  video.muted = true;
  if (volumeSlider) volumeSlider.value = 0;

  function togglePlay() {
    if (video.paused) {
      video.play().catch(() => {});
    } else {
      video.pause();
    }
  }

  // --- PLAY / PAUSE ---
  playBtn.addEventListener('click', togglePlay);
  video.addEventListener('click', togglePlay);

  video.addEventListener('play', () => {
    if (playIcon) playIcon.innerHTML = SHAPE_PAUSE;
    playBtn.setAttribute('aria-label', 'Pausar video');
  });
  video.addEventListener('pause', () => {
    if (playIcon) playIcon.innerHTML = SHAPE_PLAY;
    playBtn.setAttribute('aria-label', 'Reproducir video');
  });

  // --- VOLUMEN ---
  if (volumeBtn) {
    volumeBtn.addEventListener('click', () => {
      isMuted = !isMuted;
      video.muted = isMuted;
      if (isMuted) {
        if (video.volume > 0) lastVolume = video.volume;
        if (volumeSlider) volumeSlider.value = 0;
        if (volumeIcon) volumeIcon.innerHTML = SHAPE_VOLUME_OFF;
        volumeBtn.setAttribute('aria-label', 'Activar audio');
      } else {
        const targetVol = lastVolume > 0 ? lastVolume : 0.8;
        video.volume = targetVol;
        if (volumeSlider) volumeSlider.value = targetVol;
        if (volumeIcon) volumeIcon.innerHTML = SHAPE_VOLUME_ON;
        volumeBtn.setAttribute('aria-label', 'Silenciar audio');
      }
    });
  }

  if (volumeSlider) {
    volumeSlider.addEventListener('input', () => {
      const val = parseFloat(volumeSlider.value);
      video.volume = val;
      if (val === 0) {
        video.muted = true;
        isMuted = true;
        if (volumeIcon) volumeIcon.innerHTML = SHAPE_VOLUME_OFF;
        if (volumeBtn) volumeBtn.setAttribute('aria-label', 'Activar audio');
      } else {
        video.muted = false;
        isMuted = false;
        lastVolume = val;
        if (volumeIcon) volumeIcon.innerHTML = SHAPE_VOLUME_ON;
        if (volumeBtn) volumeBtn.setAttribute('aria-label', 'Silenciar audio');
      }
    });
  }

  // --- FORMATO TIEMPO ---
  function fmt(sec) {
    if (!sec || isNaN(sec)) return '0:00';
    const m = Math.floor(sec / 60);
    const s = Math.floor(sec % 60);
    return m + ':' + (s < 10 ? '0' : '') + s;
  }

  function updateTimeline() {
    if (video.duration) {
      const pct = (video.currentTime / video.duration) * 100;
      if (timelineBar) timelineBar.style.width = pct + '%';
      if (timeDisplay) timeDisplay.textContent = fmt(video.currentTime) + ' / ' + fmt(video.duration);
    }
  }

  // --- TIMELINE + TIEMPO ---
  video.addEventListener('loadedmetadata', updateTimeline);
  video.addEventListener('timeupdate', updateTimeline);

  if (timelineTrack) {
    timelineTrack.addEventListener('click', (e) => {
      const rect = timelineTrack.getBoundingClientRect();
      const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
      if (video.duration) {
        video.currentTime = pct * video.duration;
      }
    });
  }

  // --- FULLSCREEN ---
  if (fullscreenBtn && card) {
    fullscreenBtn.addEventListener('click', () => {
      if (!document.fullscreenElement) {
        const req = card.requestFullscreen || card.webkitRequestFullscreen || card.msRequestFullscreen;
        if (req) req.call(card);
      } else {
        const exit = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;
        if (exit) exit.call(document);
      }
    });
  }
}

/* ==========================================================================
   6. SECCIÓN GALERÍA DE ESPACIOS (SECUENCIA VISUAL PEEK CAROUSEL)
   Inspirado en Tempo Design Ecuador con hotspots interactivos y preview lateral
   ========================================================================== */
function initGallery() {
  const stage = document.querySelector('.gallery-sequence-stage');
  const track = document.getElementById('gallerySequenceTrack');
  const tabs = document.querySelectorAll('.gallery-tab-link');
  const prevBtn = document.getElementById('gallerySeqPrevBtn');
  const nextBtn = document.getElementById('gallerySeqNextBtn');
  const titleElem = document.getElementById('galleryAmbientTitle');
  const descElem = document.getElementById('galleryAmbientDesc');
  const swatchesElem = document.getElementById('galleryAmbientSwatches');
  const counterElem = document.getElementById('galleryAmbientCounter');
  const quoteBtn = document.getElementById('galleryQuoteAmbientBtn');

  if (!track || typeof MOBEL_GALLERY_SEQUENCE === 'undefined') return;

  let currentCategory = 'salas';
  let currentIndex = 0;
  let slidesData = MOBEL_GALLERY_SEQUENCE[currentCategory] || [];
  let isDragging = false;
  let startX = 0;

  function renderCategory(cat) {
    currentCategory = cat;
    currentIndex = 0;
    slidesData = MOBEL_GALLERY_SEQUENCE[cat] || [];

    // Clear track
    track.innerHTML = '';

    slidesData.forEach((item, index) => {
      const slide = document.createElement('div');
      slide.className = `gallery-sequence-slide ${index === 0 ? 'active' : ''}`;
      slide.setAttribute('data-index', index);

      // Hotspots HTML
      let hotspotsHtml = '';
      if (item.hotspots && item.hotspots.length) {
        hotspotsHtml = `
          <div class="gallery-hotspots-container">
            ${item.hotspots.map(spot => `
              <div class="scene-hotspot-pin" style="top: ${spot.y}%; left: ${spot.x}%;">
                <div class="hotspot-beacon"></div>
                <div class="hotspot-dot"></div>
                <div class="hotspot-card-tooltip">
                  <div class="hotspot-tooltip-title">${spot.name}</div>
                  <a href="${getWhatsAppLink(spot.name)}" target="_blank" style="display:inline-block; margin-top:4px; font-size:0.7rem; color:#C5A059; font-weight:700;">
                    Cotizar Mueble →
                  </a>
                </div>
              </div>
            `).join('')}
          </div>
        `;
      }

      slide.innerHTML = `
        <img src="${safeAssetUrl(item.image)}" alt="${item.title}" class="gallery-slide-img" loading="lazy" onerror="this.onerror=null;this.src='${safeAssetUrl('images/logo-dark.png')}';">
        ${hotspotsHtml}
      `;

      // Clicking on peeking neighbor slide makes it active
      slide.addEventListener('click', (e) => {
        if (!e.target.closest('.hotspot-card-tooltip') && index !== currentIndex) {
          goToSlide(index);
        }
      });

      track.appendChild(slide);
    });

    // Handle pin mobile tap to toggle
    track.querySelectorAll('.scene-hotspot-pin').forEach(pin => {
      pin.addEventListener('click', (e) => {
        e.stopPropagation();
        track.querySelectorAll('.scene-hotspot-pin').forEach(p => {
          if (p !== pin) p.classList.remove('active');
        });
        pin.classList.toggle('active');
      });
    });

    // Update meta bar & position after DOM layout
    setTimeout(() => {
      updateActiveSlide();
    }, 50);
  }

  function updateActiveSlide(animate = true) {
    const slides = track.querySelectorAll('.gallery-sequence-slide');
    if (!slides.length) return;

    slides.forEach((slide, idx) => {
      slide.classList.toggle('active', idx === currentIndex);
    });

    // Calculate center offset for peek view
    const stageWidth = stage.offsetWidth;
    const activeSlide = slides[currentIndex];
    if (activeSlide) {
      const slideWidth = activeSlide.offsetWidth;
      const slideOffsetLeft = activeSlide.offsetLeft;
      const targetOffset = (stageWidth / 2) - (slideOffsetLeft + slideWidth / 2);

      track.style.transition = animate ? 'transform 0.65s cubic-bezier(0.16, 1, 0.3, 1)' : 'none';
      track.style.transform = `translateX(${targetOffset}px)`;
    }

    // Update Meta Bar Information
    const currentData = slidesData[currentIndex];
    if (currentData) {
      if (titleElem) titleElem.textContent = currentData.title;
      if (descElem) descElem.textContent = currentData.desc;

      // Swatches
      if (swatchesElem && currentData.palette) {
        swatchesElem.innerHTML = currentData.palette.map(color => `
          <div class="swatch-dot" style="background-color: ${color};" title="Tono de ambiente"></div>
        `).join('');
      }

      // Counter
      if (counterElem) {
        const currentNum = String(currentIndex + 1).padStart(2, '0');
        const totalNum = String(slidesData.length).padStart(2, '0');
        counterElem.innerHTML = `${currentNum} <span>/ ${totalNum}</span>`;
      }

      // Quote CTA
      if (quoteBtn) {
        const text = `Hola MOBEL, me interesa cotizar una propuesta similar al ambiente: *${currentData.title}* de su galería de espacios.`;
        quoteBtn.href = `https://wa.me/593999333496?text=${encodeURIComponent(text)}`;
      }
    }
  }

  function nextSlide() {
    if (currentIndex < slidesData.length - 1) {
      currentIndex++;
    } else {
      currentIndex = 0; // loop
    }
    updateActiveSlide();
  }

  function prevSlide() {
    if (currentIndex > 0) {
      currentIndex--;
    } else {
      currentIndex = slidesData.length - 1; // loop
    }
    updateActiveSlide();
  }

  function goToSlide(index) {
    currentIndex = index;
    updateActiveSlide();
  }

  if (nextBtn) nextBtn.addEventListener('click', nextSlide);
  if (prevBtn) prevBtn.addEventListener('click', prevSlide);

  // Category Tab Clicks
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const cat = tab.getAttribute('data-gallery-tab');
      renderCategory(cat);
    });
  });

  // Mobile Touch Swipe Support
  let touchStartX = 0;
  let touchEndX = 0;

  stage.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });

  stage.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    const diff = touchEndX - touchStartX;
    if (Math.abs(diff) > 40) {
      if (diff < 0) {
        nextSlide();
      } else {
        prevSlide();
      }
    }
  }, { passive: true });

  // Recalculate on window resize
  window.addEventListener('resize', () => {
    updateActiveSlide(false);
  });

  // Close open tooltips when clicking outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.scene-hotspot-pin')) {
      track.querySelectorAll('.scene-hotspot-pin.active').forEach(p => p.classList.remove('active'));
    }
  });

  // Initial render
  renderCategory('salas');
}

/* ==========================================================================
   6. WISHLIST MANAGEMENT
   ========================================================================== */
function getWishlist() {
  try {
    return JSON.parse(localStorage.getItem('mobel_wishlist')) || [];
  } catch (e) {
    return [];
  }
}

function saveWishlist(list) {
  try {
    localStorage.setItem('mobel_wishlist', JSON.stringify(list));
  } catch (e) {}
  updateWishlistCounters();
}

function updateWishlistCounters() {
  const list = getWishlist();
  const count = list.length;
  document.querySelectorAll('.wishlist-counter-badge').forEach(badge => {
    badge.textContent = count;
  });
}

function toggleWishlist(id, btnElement) {
  let list = getWishlist();
  const exists = list.includes(id);

  if (exists) {
    list = list.filter(item => item !== id);
    if (btnElement) {
      btnElement.classList.remove('liked');
      btnElement.querySelector('svg')?.setAttribute('fill', 'none');
    }
    showToast('Removido de favoritos');
  } else {
    list.push(id);
    if (btnElement) {
      btnElement.classList.add('liked');
      btnElement.querySelector('svg')?.setAttribute('fill', 'currentColor');
    }
    showToast('¡Guardado en tus favoritos!');
  }

  saveWishlist(list);
  renderWishlistDrawerItems();
}

function initWishlist() {
  updateWishlistCounters();

  const wishlistBtn = document.getElementById('headerWishlistBtn');
  const bottomWishlistBtn = document.getElementById('bottomWishlistBtn');
  const drawer = document.getElementById('wishlistDrawer');
  const drawerOverlay = document.getElementById('drawerOverlay');
  const closeBtn = document.getElementById('wishlistCloseBtn');

  const openDrawer = () => {
    renderWishlistDrawerItems();
    drawer.classList.add('active');
    drawerOverlay.classList.add('active');
    document.body.classList.add('modal-open');
  };

  const closeDrawer = () => {
    drawer.classList.remove('active');
    drawerOverlay.classList.remove('active');
    document.body.classList.remove('modal-open');
  };

  if (wishlistBtn) wishlistBtn.addEventListener('click', openDrawer);
  if (bottomWishlistBtn) bottomWishlistBtn.addEventListener('click', (e) => {
    e.preventDefault();
    openDrawer();
  });
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
}

function renderWishlistDrawerItems() {
  const container = document.getElementById('wishlistItemsContainer');
  const list = window.MOBEL_PRODUCTS || (typeof MOBEL_PRODUCTS !== 'undefined' ? MOBEL_PRODUCTS : []);
  if (!container || !list) return;

  const ids = getWishlist();
  const products = list.filter(p => ids.includes(p.id));

  if (products.length === 0) {
    container.innerHTML = `
      <div class="wishlist-empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        <p>Aún no has guardado muebles favoritos.</p>
        <span style="font-size:0.8rem; color:#999; display:block; margin-top:6px;">Explora el catálogo y dale click al corazón en tus piezas preferidas.</span>
      </div>
    `;
    return;
  }

  container.innerHTML = '';
  products.forEach(prod => {
    const item = document.createElement('div');
    item.className = 'wishlist-item-card';
    item.innerHTML = `
      <img src="${safeAssetUrl(prod.image)}" alt="${prod.name}" class="wishlist-item-img" onerror="this.onerror=null;this.src='${safeAssetUrl('images/logo-dark.png')}';">
      <div class="wishlist-item-info">
        <h4 class="wishlist-item-title">${prod.name}</h4>
        <span class="wishlist-item-price">${prod.categoryLabel}</span>
      </div>
      <a href="${getProductQuoteLink(prod)}" target="_blank" class="btn-card-quote" style="padding: 6px 10px; font-size: 0.72rem;">
        Cotizar
      </a>
      <button class="wishlist-item-remove" data-id="${prod.id}" title="Eliminar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="3 6 5 6 21 6"></polyline>
          <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
        </svg>
      </button>
    `;

    item.querySelector('.wishlist-item-remove').addEventListener('click', () => {
      toggleWishlist(prod.id);
      // Also update card in catalog if present
      const cardBtn = document.querySelector(`.wishlist-toggle-btn[data-id="${prod.id}"]`);
      if (cardBtn) {
        cardBtn.classList.remove('liked');
        cardBtn.querySelector('svg')?.setAttribute('fill', 'none');
      }
    });

    container.appendChild(item);
  });
}

/* ==========================================================================
   7. QUICK VIEW MODAL
   ========================================================================== */
function initQuickView() {
  const modalOverlay = document.getElementById('quickViewOverlay');
  const closeBtn = document.getElementById('quickViewCloseBtn');

  if (!modalOverlay) return;

  const closeModal = () => {
    modalOverlay.classList.remove('active');
    document.body.classList.remove('modal-open');
  };

  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  modalOverlay.addEventListener('click', (e) => {
    if (e.target === modalOverlay) closeModal();
  });

  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });
}

function openQuickViewModal(productId) {
  const modalOverlay = document.getElementById('quickViewOverlay');
  const list = window.MOBEL_PRODUCTS || (typeof MOBEL_PRODUCTS !== 'undefined' ? MOBEL_PRODUCTS : []);
  if (!modalOverlay || !list.length) return;

  const product = list.find(p => String(p.id) === String(productId) || String(p.db_id) === String(productId));
  if (!product) return;

  // Populate modal data
  const mainImg = document.getElementById('modalMainImg');
  const thumbContainer = document.getElementById('modalThumbnails');
  const catTag = document.getElementById('modalCatTag');
  const prodTitle = document.getElementById('modalProdTitle');
  const currentPrice = document.getElementById('modalCurrentPrice');
  const oldPrice = document.getElementById('modalOldPrice');
  const prodDesc = document.getElementById('modalProdDesc');
  const specDim = document.getElementById('modalSpecDim');
  const specMat = document.getElementById('modalSpecMat');
  const waBtn = document.getElementById('modalWaBtn');

  if (catTag) catTag.textContent = product.categoryLabel;
  if (prodTitle) prodTitle.textContent = product.name;
  if (currentPrice) {
    currentPrice.textContent = '';
    if (currentPrice.parentElement) currentPrice.parentElement.style.display = 'none';
  }
  if (oldPrice) {
    oldPrice.textContent = '';
  }
  const variantsContainer = document.getElementById('modalVariants');
  if (variantsContainer) variantsContainer.innerHTML = renderProductVariants(product);
  if (currentPrice) currentPrice.parentElement.hidden = getProductVariants(product).length > 0;
  if (prodDesc) prodDesc.textContent = product.description;
  if (specDim) specDim.textContent = product.dimensions;
  if (specMat) specMat.textContent = product.materials;

  // Main Image & Gallery thumbnails
  const gallery = product.gallery && product.gallery.length ? product.gallery : [product.image];
  if (mainImg) {
    mainImg.onerror = function() {
      this.onerror = null;
      this.src = safeAssetUrl('images/logo-dark.png');
    };
    mainImg.src = safeAssetUrl(gallery[0]);
  }

  if (thumbContainer) {
    thumbContainer.innerHTML = '';
    gallery.forEach((imgSrc, idx) => {
      const thumb = document.createElement('div');
      thumb.className = `modal-thumb ${idx === 0 ? 'active' : ''}`;
      thumb.innerHTML = `<img src="${safeAssetUrl(imgSrc)}" alt="${product.name} miniatura ${idx + 1}" onerror="this.onerror=null;this.src='${safeAssetUrl('images/logo-dark.png')}';">`;
      thumb.addEventListener('click', () => {
        thumbContainer.querySelectorAll('.modal-thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
        if (mainImg) mainImg.src = safeAssetUrl(imgSrc);
      });
      thumbContainer.appendChild(thumb);
    });
  }

  // WhatsApp CTA Link
  if (waBtn) {
    waBtn.href = getProductQuoteLink(product);
  }

  modalOverlay.classList.add('active');
  document.body.classList.add('modal-open');
}

/* ==========================================================================
   8. GENERAL INTERACTIONS & HELPERS
   ========================================================================== */
function getWhatsAppLink(productName) {
  const phone = "593999333496"; // MOBEL Ecuador Ventas (0999 333 496 / 098 174 5374)
  const text = `Hola MOBEL, estoy visitando su página web y me gustaría recibir información personalizada, cotización y disponibilidad para: *${productName}*.`;
  return `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
}

function showToast(message) {
  let toast = document.getElementById('mobelToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'mobelToast';
    toast.style.cssText = `
      position: fixed;
      bottom: 80px;
      left: 50%;
      transform: translateX(-50%) translateY(30px);
      background: #111;
      color: #fff;
      padding: 12px 24px;
      border-radius: 30px;
      font-size: 0.85rem;
      font-weight: 600;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      z-index: 99999;
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      pointer-events: none;
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1px solid rgba(255,255,255,0.15);
    `;
    document.body.appendChild(toast);
  }

  toast.innerHTML = `
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#c5a059" stroke-width="2">
      <polyline points="20 6 9 17 4 12"></polyline>
    </svg>
    <span>${message}</span>
  `;

  toast.style.opacity = '1';
  toast.style.transform = 'translateX(-50%) translateY(0)';

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(-50%) translateY(30px)';
  }, 2600);
}

function initGeneralInteractions() {
  // Newsletter submission with instant feedback
  const newsletterForm = document.getElementById('newsletterForm');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = newsletterForm.querySelector('.newsletter-input');
      if (input && input.value.trim()) {
        showToast('¡Gracias por unirte a MOBEL Privé! Código de bienvenida: MOBEL50');
        input.value = '';
      }
    });
  }

  // Smooth scroll for internal links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const targetId = this.getAttribute('href');
      if (targetId && targetId !== '#') {
        const targetElem = document.querySelector(targetId);
        if (targetElem) {
          e.preventDefault();
          targetElem.scrollIntoView({ behavior: 'smooth' });
        }
      }
    });
  });
}

function getProductVariants(product) {
  return Array.isArray(product.variants) ? product.variants : [];
}
function getProductMinPrice(product) {
  const variants = getProductVariants(product);
  return variants.length ? Math.min(...variants.map(option => option.price)) : product.price;
}
function escapeProductText(value) {
  return String(value).replace(/[&<>"']/g, char => ({'&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;'}[char]));
}
function formatOptionPrice(price) {
  return '$' + price.toLocaleString('es-EC', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function renderProductVariants(product) {
  const variants = getProductVariants(product);
  if (!variants.length) return '';
  return '<div class="variant-chips-row"><span class="variant-chips-title">Medidas / Opciones:</span><div class="variant-chips-list">' + variants.map(option =>
    '<span class="variant-chip-pill">' + escapeProductText(option.title) + '</span>'
  ).join('') + '</div></div>';
}
function getProductQuoteLink(product) {
  const variants = getProductVariants(product);
  if (!variants.length) return getWhatsAppLink(product.name);
  const options = variants.map(option => '• ' + option.title).join('\n');
  const text = 'Hola MOBEL, me interesa cotizar y consultar la disponibilidad del mueble *' + product.name + '*. Opciones de interés:\n' + options;
  return 'https://wa.me/593999333496?text=' + encodeURIComponent(text);
}

// Inicialización independiente del slider y del resto de componentes.
document.addEventListener('DOMContentLoaded', initSectionMotion);

// Animaciones de entrada: observación nativa, sin bloquear el desplazamiento táctil.
let sectionMotionObserver;
function observeMotionElements(elements) {
  if (!sectionMotionObserver || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  elements.forEach((element, index) => {
    if (element.classList.contains('motion-ready')) return;
    element.style.setProperty('--motion-delay', (index % 3) * 70 + 'ms');
    element.classList.add('motion-ready');
    sectionMotionObserver.observe(element);
  });
}
function initSectionMotion() {
  const sections = Array.from(document.querySelectorAll('body > section, main > section'));
  const labels = ['Diseño para vivir', 'Encuentra tu pieza', 'Detalles que inspiran', 'Hecho para tu hogar'];
  sections.slice(0, -1).forEach((section, index) => {
    const bridge = document.createElement('div');
    bridge.className = 'section-bridge';
    bridge.setAttribute('aria-hidden', 'true');
    const label = document.createElement('span');
    label.textContent = labels[index % labels.length];
    bridge.append(document.createElement('i'), label);
    section.after(bridge);
  });
  if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  sectionMotionObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
      } else if (entry.boundingClientRect.bottom <= 0 || entry.boundingClientRect.top >= window.innerHeight) {
        // Reinicia únicamente cuando el elemento ya salió de la pantalla.
        entry.target.classList.remove('is-visible');
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });
  observeMotionElements(document.querySelectorAll('.section-tag, .section-title, .section-subtitle, .about-lead, .about-text, .about-stat-item, .benefit-card, .testimonial-card, .showroom-card, .section-bridge, .product-card'));
}

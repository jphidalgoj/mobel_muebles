<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>MOBEL | Mobiliario Contemporáneo & Diseño de Interiores de Alta Gama</title>
  <meta name="description" content="Descubre la exclusiva colección de muebles MOBEL. Salas, comedores, dormitorios y accesorios con diseño vanguardista, maderas nobles y confort absoluto.">
  <meta name="theme-color" content="#121212">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('images/logo-white.png') }}">

  <!-- Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ time() }}">
</head>
<body>

  <!-- ==========================================================================
       1. ANIMATED SVG PRELOADER (COMEDOR & MUEBLES MOBEL)
       ========================================================================== -->
  <div id="preloader" class="preloader" aria-label="Cargando experiencia MOBEL">
    <div class="preloader-content">
      <div class="preloader-svg-box">
        <svg class="preloader-svg" viewBox="0 0 300 170" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <!-- Gradient for warm pendant light spread -->
            <linearGradient id="lampGlowGrad" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#C5A059" stop-opacity="0.6"/>
              <stop offset="60%" stop-color="#C5A059" stop-opacity="0.15"/>
              <stop offset="100%" stop-color="#C5A059" stop-opacity="0"/>
            </linearGradient>
            <!-- Linear gradient for lines -->
            <linearGradient id="goldLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#C5A059"/>
              <stop offset="50%" stop-color="#FFF"/>
              <stop offset="100%" stop-color="#C5A059"/>
            </linearGradient>
          </defs>

          <!-- Light cone from pendant lamp -->
          <polygon points="128,45 172,45 255,145 45,145" fill="url(#lampGlowGrad)" class="svg-glow-cone"/>

          <!-- Overhead Pendant Lamp -->
          <line x1="150" y1="0" x2="150" y2="30" stroke="#C5A059" stroke-width="1.8" class="svg-stroke-anim"/>
          <path d="M 132 30 L 168 30 L 176 45 L 124 45 Z" stroke="#FFF" stroke-width="1.8" fill="#1A1A1A" class="svg-stroke-anim"/>
          <!-- Glowing bulb -->
          <circle cx="150" cy="45" r="4.5" fill="#E8C87A" class="svg-fill-pulse"/>

          <!-- Table Centerpiece: Vase & Sprig -->
          <path d="M 147 88 L 153 88 L 155 96 L 145 96 Z" stroke="#C5A059" stroke-width="1.4" class="svg-stroke-anim"/>
          <path d="M 150 88 Q 146 76 142 70 M 150 84 Q 155 77 158 72" stroke="#FFF" stroke-width="1.2" stroke-linecap="round" class="svg-stroke-anim"/>

          <!-- Sleek Dining Table -->
          <!-- Table Top with subtle bevel -->
          <rect x="70" y="96" width="160" height="6" rx="2" stroke="url(#goldLineGrad)" stroke-width="1.8" fill="#151515" class="svg-stroke-anim"/>
          <!-- Table Base / Architectural Angled Legs -->
          <line x1="90" y1="102" x2="80" y2="145" stroke="#FFF" stroke-width="2" stroke-linecap="round" class="svg-stroke-anim"/>
          <line x1="210" y1="102" x2="220" y2="145" stroke="#FFF" stroke-width="2" stroke-linecap="round" class="svg-stroke-anim"/>
          <!-- Cross support bar -->
          <line x1="84" y1="130" x2="216" y2="130" stroke="#C5A059" stroke-width="1.2" stroke-dasharray="3,3" class="svg-stroke-anim"/>

          <!-- Left Modernist Dining Chair -->
          <path d="M 44 68 C 44 88 48 108 52 114" stroke="#FFF" stroke-width="1.8" stroke-linecap="round" class="svg-stroke-anim"/>
          <rect x="42" y="114" width="24" height="4.5" rx="1.5" stroke="#C5A059" stroke-width="1.5" fill="#222" class="svg-stroke-anim"/>
          <line x1="45" y1="118.5" x2="38" y2="145" stroke="#FFF" stroke-width="1.6" stroke-linecap="round" class="svg-stroke-anim"/>
          <line x1="63" y1="118.5" x2="68" y2="145" stroke="#FFF" stroke-width="1.6" stroke-linecap="round" class="svg-stroke-anim"/>

          <!-- Right Modernist Dining Chair -->
          <path d="M 256 68 C 256 88 252 108 248 114" stroke="#FFF" stroke-width="1.8" stroke-linecap="round" class="svg-stroke-anim"/>
          <rect x="234" y="114" width="24" height="4.5" rx="1.5" stroke="#C5A059" stroke-width="1.5" fill="#222" class="svg-stroke-anim"/>
          <line x1="255" y1="118.5" x2="262" y2="145" stroke="#FFF" stroke-width="1.6" stroke-linecap="round" class="svg-stroke-anim"/>
          <line x1="237" y1="118.5" x2="232" y2="145" stroke="#FFF" stroke-width="1.6" stroke-linecap="round" class="svg-stroke-anim"/>

          <!-- Minimalist Floor Reference Line -->
          <line x1="24" y1="145" x2="276" y2="145" stroke="rgba(255,255,255,0.25)" stroke-width="1.2" stroke-linecap="round" stroke-dasharray="5,5"/>
        </svg>
      </div>

      <div class="preloader-brand">
        <img src="{{ asset('images/logo-white.png') }}" alt="MOBEL Logo">
      </div>

      <p class="preloader-status">Diseñando tu experiencia...</p>

      <div class="preloader-progress-bar">
        <div id="preloaderFill" class="preloader-progress-fill"></div>
      </div>

      <span id="preloaderNumber" class="preloader-number">0%</span>
    </div>
  </div>

  <!-- ==========================================================================
       2. TOP ANNOUNCEMENT BAR (ESTILO TEMPO DESIGN)
       ========================================================================== -->
  <div class="top-announcement">
    <div class="announcement-inner">
      <span class="announcement-pill">Especial 2026</span>
      <span>Hasta 12 meses sin intereses | Envíos a todo el país | WhatsApp: 098 174 5374 - 0999 333 496</span>
      <div style="display:inline-flex; align-items:center; gap:12px;">
        <a href="https://wa.me/593981745374?text=Hola%20MOBEL,%20deseo%20asesoria%20en%20linea" target="_blank" rel="noopener" class="announcement-link">Asesoría WhatsApp</a>
        @auth
          <a href="{{ route('dashboard') }}" class="announcement-link" style="color: #E8C87A; font-weight: 700;">⚙️ Panel Admin</a>
        @else
          <a href="{{ route('login') }}" class="announcement-link" style="opacity: 0.8; font-size: 0.72rem;">Acceso Admin</a>
        @endauth
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       3. SITE HEADER
       ========================================================================== -->
  <header class="site-header">
    <div class="container header-inner">
      <!-- Left: Hamburger & Search -->
      <div class="header-left">
        <button id="hamburgerBtn" class="hamburger-btn" aria-label="Abrir menú de navegación">
          <span></span>
          <span></span>
          <span></span>
        </button>
        <button class="header-search-btn" onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})" aria-label="Buscar muebles">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <span>Buscar en catálogo...</span>
        </button>
      </div>

      <!-- Center: Logo MOBEL -->
      <div class="header-center">
        <a href="#" class="brand-logo-link" aria-label="MOBEL - Inicio">
          <img src="{{ asset('images/logo-dark.png') }}" alt="MOBEL Luxury Furniture">
        </a>
      </div>

      <!-- Right: Actions & Balance -->
      <div class="header-right">
        <button id="headerWishlistBtn" class="header-action-btn" onclick="openWishlistDrawer()" aria-label="Ver muebles favoritos">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
          </svg>
          <span id="wishlistCountBadge" class="wishlist-badge-count" style="display:none;">0</span>
        </button>
        @auth
          <a href="{{ route('dashboard') }}" class="btn-primary" style="padding: 6px 14px; font-size: 0.78rem;">
            Dashboard
          </a>
        @endauth
      </div>
    </div>

    <!-- Desktop Navigation Menu Bar -->
    <nav class="desktop-nav">
      <div class="container">
        <ul class="desktop-nav-list">
          <li class="desktop-nav-item"><a href="#catalogo" onclick="jumpToCategory('todos')">Catálogo</a></li>
          @foreach ($categories as $cat)
            @php
              $shortName = match($cat->slug) {
                'sofas' => 'Salas',
                'comedores' => 'Comedores',
                'camas' => 'Dormitorios',
                'accesorios' => 'Sitiales',
                'muebles' => 'Muebles',
                'personalizados' => 'A Medida',
                default => $cat->name
              };
            @endphp
            <li class="desktop-nav-item"><a href="#catalogo" onclick="jumpToCategory('{{ $cat->slug }}')">{{ $shortName }}</a></li>
          @endforeach
          <li class="desktop-nav-item"><a href="#video-experiencia">Experiencia Video</a></li>
          <li class="desktop-nav-item"><a href="#nosotros">Nosotros</a></li>
          <li class="desktop-nav-item"><a href="#auditorios">Auditorios</a></li>
          <li class="desktop-nav-item"><a href="#galeria">Galería</a></li>
          <li class="desktop-nav-item highlight"><a href="#showrooms">Nuestra Tienda</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- ==========================================================================
       4. MOBILE SLIDE DRAWER
       ========================================================================== -->
  <div id="drawerOverlay" class="mobile-drawer-overlay"></div>

  <div id="mobileDrawer" class="mobile-drawer" role="dialog" aria-modal="true">
    <div class="drawer-header">
      <div class="drawer-logo">
        <img src="{{ asset('images/logo-dark.png') }}" alt="MOBEL">
      </div>
      <button id="drawerCloseBtn" class="drawer-close-btn" aria-label="Cerrar menú">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>

    <div class="drawer-body">
      <div class="drawer-nav-group">
        <h4 class="drawer-group-title">Mobiliario de Colección</h4>
        <a href="#catalogo" onclick="jumpToCategory('todos')" class="drawer-link">
          <span>Catálogo Completo</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        @foreach ($categories as $cat)
          <a href="#catalogo" onclick="jumpToCategory('{{ $cat->slug }}')" class="drawer-link">
            <span>{{ $cat->name }}</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </a>
        @endforeach
      </div>

      <div class="drawer-nav-group">
        <h4 class="drawer-group-title">Experiencia & Conoce Más</h4>
        <a href="#video-experiencia" class="drawer-link">
          <span>Videos de Espacios Vivos</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        <a href="#nosotros" class="drawer-link">
          <span>Sobre Nosotros</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        <a href="#auditorios" class="drawer-link">
          <span>Auditorios Corporativos</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        <a href="#galeria" class="drawer-link">
          <span>Galería de Inspiración</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
        <a href="#showrooms" class="drawer-link">
          <span>Nuestra tienda</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </a>
      </div>

      <div class="drawer-contact-card">
        <h5 class="drawer-contact-title">Atención & Contacto Oficial</h5>
        <p class="drawer-contact-desc">Comunícate con nuestros interioristas para cotizaciones y asesoría:</p>
        <div style="display:flex; flex-direction:column; gap:8px;">
          <a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20necesito%20asistencia%20inmediata" target="_blank" rel="noopener noreferrer" class="drawer-wa-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
            </svg>
            WhatsApp: 0999 333 496
          </a>
          <a href="https://wa.me/593981745374?text=Hola%20MOBEL,%20necesito%20asistencia%20inmediata" target="_blank" rel="noopener noreferrer" class="drawer-wa-btn" style="background:#1b8e49;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
            </svg>
            WhatsApp: 098 174 5374
          </a>
        </div>
        <div style="margin-top:12px; font-size:0.75rem; color:#555; display:flex; flex-direction:column; gap:5px;">
          <a href="mailto:mobel.inf@gmail.com" style="color:inherit;">✉️ mobel.inf@gmail.com</a>
          <a href="https://instagram.com/mobel_studio.ec" target="_blank" style="color:inherit;">📸 &#64;mobel_studio.ec</a>
          <a href="https://facebook.com" target="_blank" style="color:inherit;">📘 MOBEL Amoblamos tu Espacio</a>
        </div>
      </div>
    </div>

    <div class="drawer-footer">
      <p>© 2026 MOBEL Ecuador. Diseño Exclusivo.</p>
    </div>
  </div>

  <!-- ==========================================================================
       SPECIAL CHRISTMAS GALA SECTION (DINÁMICA & DESACTIVABLE DESDE DASHBOARD)
       ========================================================================== -->
  @if ($christmasEnabled)
    <section id="navidad-mobel" class="christmas-hero-section" aria-label="Colección de Gala Navideña MOBEL">
      <canvas id="christmasSnowCanvas"></canvas>
      <div class="container christmas-inner text-center">
        <!-- Top Badge -->
        <div class="christmas-top-badge">
          <span class="sparkle">✦</span>
          <span>Temporada de Gala & Fin de Año • MOBEL Private Suite</span>
          <span class="sparkle">✦</span>
        </div>

        <!-- Section Title & Subtitle -->
        <h2 class="christmas-main-title">Celebra el Lujo de Estar en Casa</h2>
        <p class="christmas-subtitle">
          Piezas maestras de arquitectura interior concebidas para elevar tus veladas más memorables. Maderas nobles seleccionadas, acabados artesanales y asesoría privada para recibir la Nochebuena con esplendor.
        </p>

        <!-- Live Countdown Timer to Christmas Eve -->
        <div class="christmas-countdown-wrapper">
          <div class="countdown-box">
            <span id="xmasDays" class="countdown-number">00</span>
            <span class="countdown-label">Días</span>
          </div>
          <span class="countdown-separator">:</span>
          <div class="countdown-box">
            <span id="xmasHours" class="countdown-number">00</span>
            <span class="countdown-label">Horas</span>
          </div>
          <span class="countdown-separator">:</span>
          <div class="countdown-box">
            <span id="xmasMinutes" class="countdown-number">00</span>
            <span class="countdown-label">Minutos</span>
          </div>
          <span class="countdown-separator">:</span>
          <div class="countdown-box">
            <span id="xmasSeconds" class="countdown-number">00</span>
            <span class="countdown-label">Segundos</span>
          </div>
        </div>

        <!-- Dynamic Ambience Stage & Interactive Voucher -->
        <div class="christmas-stage-grid">
          <!-- Left: Ambience Switcher Controls & Voucher -->
          <div class="christmas-ambience-panel">
            <div class="ambience-selector-header">
              <span class="ambience-selector-tag">Experiencias de Temporada</span>
              <h3 class="ambience-selector-title">Selecciona tu Ambiente Festivo</h3>
            </div>

            <!-- Mood Buttons -->
            <div class="ambience-options">
              <button type="button" class="ambience-btn active" data-ambience="cena" onclick="selectChristmasAmbience('cena')">
                <span class="ambience-btn-icon">🕯️</span>
                <div class="ambience-btn-text">
                  <h5>La Gran Cena de Nochebuena</h5>
                  <p>Comedores en nogal y roble, iluminación tenue y anfitriones de etiqueta.</p>
                </div>
              </button>

              <button type="button" class="ambience-btn" data-ambience="salon" onclick="selectChristmasAmbience('salon')">
                <span class="ambience-btn-icon">🛋️</span>
                <div class="ambience-btn-text">
                  <h5>Salón de Brindis & Encuentros</h5>
                  <p>Salas modulares con tapicería bouclé y asientos para recibir a toda la familia.</p>
                </div>
              </button>

              <button type="button" class="ambience-btn" data-ambience="descanso" onclick="selectChristmasAmbience('descanso')">
                <span class="ambience-btn-icon">✨</span>
                <div class="ambience-btn-text">
                  <h5>Suite de Paz & Serenidad</h5>
                  <p>Dormitorios capitoné y maderas cálidas para cerrar el año con descanso absoluto.</p>
                </div>
              </button>
            </div>

            <!-- Interactive Voucher Box -->
            <div class="christmas-voucher-box">
              <div id="voucherUnrevealed" class="voucher-unrevealed">
                <div>
                  <div style="font-size:0.75rem; font-weight:700; color:#e8c985; text-transform:uppercase;">Obsequio Exclusivo</div>
                  <div style="font-size:0.88rem; color:#fff; font-weight:600;">Bono de $100 USD en tu Proyecto</div>
                </div>
                <button type="button" class="voucher-btn" onclick="revealChristmasVoucher()">
                  🎁 Abrir Regalo
                </button>
              </div>

              <div id="voucherRevealed" class="voucher-revealed">
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                  <div>
                    <span style="font-size:0.72rem; color:#a4b3aa; display:block;">Código Concierge Aplicado:</span>
                    <span class="voucher-code-pill">NOCHEBUENA-MOBEL</span>
                  </div>
                  <button type="button" id="copyCodeBtn" onclick="copyChristmasCode()" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.25); color:#fff; font-size:0.75rem; padding:6px 12px; border-radius:6px; cursor:pointer;">
                    📋 Copiar Código
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Visual Stage Showcase Card -->
          <div class="christmas-showcase-card">
            <img id="showcaseImg" src="{{ asset('images/comedores/Comedor_elegante_1.png') }}" alt="Cena de Nochebuena MOBEL" class="christmas-showcase-bg">
            <div class="christmas-showcase-overlay"></div>
            <div class="christmas-showcase-content">
              <span id="showcaseTag" class="showcase-tag">COLECCIÓN COMEDORES</span>
              <h4 id="showcaseTitle" class="showcase-title">Comedor de Gala Nochebuena</h4>
              <p id="showcaseDesc" class="showcase-desc">Mesa imperial en madera noble con sillas ergonómicas de alta tapicería para compartir momentos inolvidables.</p>
              <div class="showcase-actions">
                <a id="showcaseWaBtn" href="https://wa.me/593999333496?text=Hola%20MOBEL,%20deseo%20cotizar%20el%20ambiente%20Cena%20de%20Nochebuena%20con%20el%20bono%20especial" target="_blank" class="showcase-wa-btn">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                  Cotizar por WhatsApp
                </a>
                <a id="showcaseExploreBtn" href="#catalogo" onclick="jumpToCategory('comedores')" class="showcase-explore-btn">
                  Ver Colección →
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endif

  <!-- ==========================================================================
       5. HERO SECTION: DYNAMIC AUTOMATIC SLIDER
       ========================================================================== -->
  <section class="hero-slider-section" aria-label="Destacados MOBEL">
    <div id="heroSliderTrack" class="hero-slider-track">
      <!-- Slide 1: Sala de lujo -->
      <div class="hero-slide active">
        <img src="{{ asset('images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}" alt="Sala de lujo MOBEL" class="hero-slide-bg">
        <div class="hero-slide-overlay"></div>
        <div class="container hero-slide-content">
          <div class="hero-text-wrapper">
            <span class="hero-badge-pill">Colección 2026 • Edición Limitada</span>
            <span class="hero-slide-tag">ESTÉTICA & ARQUITECTURA</span>
            <h1 class="hero-slide-title">El Arte de Habitar con Distinción</h1>
            <p class="hero-slide-desc">Salas de diseño concebidas para transformar cada espacio en una experiencia de lujo, calidez envolvente y confort superior.</p>
            <div class="hero-cta-group">
              <a href="#catalogo" onclick="jumpToCategory('sofas')" class="btn-primary">
                Ver Colección Salas
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
              <a href="#showrooms" class="btn-outline-white">Visitar la tienda</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2: Comedor de lujo -->
      <div class="hero-slide">
        <img src="{{ asset('images/portada/Comedor de lujo con acentos turquesa.png') }}" alt="Comedor de lujo con acentos turquesa" class="hero-slide-bg">
        <div class="hero-slide-overlay"></div>
        <div class="container hero-slide-content">
          <div class="hero-text-wrapper">
            <span class="hero-badge-pill">Maderas Nobles Certificadas</span>
            <span class="hero-slide-tag">DISEÑO EXCLUSIVO</span>
            <h2 class="hero-slide-title">Momentos Inolvidables Alrededor de la Mesa</h2>
            <p class="hero-slide-desc">Comedores que fusionan ebanistería noble y siluetas contemporáneas para crear el epicentro perfecto de tus reuniones.</p>
            <div class="hero-cta-group">
              <a href="#catalogo" onclick="jumpToCategory('comedores')" class="btn-primary">
                Explorar Comedores
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
              <a href="#catalogo" onclick="jumpToCategory('accesorios')" class="btn-outline-white">Ver Sitiales Teal</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3: Dormitorio de lujo -->
      <div class="hero-slide">
        <img src="{{ asset('images/portada/Dormitorio MOBEL con diseño y confort.png') }}" alt="Dormitorio MOBEL de confort" class="hero-slide-bg">
        <div class="hero-slide-overlay"></div>
        <div class="container hero-slide-content">
          <div class="hero-text-wrapper">
            <span class="hero-badge-pill">Santuario del Descanso</span>
            <span class="hero-slide-tag">ALTA COSTURA EN CAMAS</span>
            <h2 class="hero-slide-title">Tu Refugio Privado de Paz y Elegancia</h2>
            <p class="hero-slide-desc">Camas y dormitorios diseñados para despertar tus sentidos y brindarte el descanso que mereces con texturas suaves y acogedoras.</p>
            <div class="hero-cta-group">
              <a href="#catalogo" onclick="jumpToCategory('camas')" class="btn-primary">
                Descubrir Dormitorios
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
              <a href="#showrooms" class="btn-outline-white">Visitar la tienda</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Hero Controls: Progress bar, Dots & Arrows -->
    <div class="hero-controls">
      <div class="container hero-controls-inner">
        <div id="heroSliderDots" class="slider-dots"></div>

        <div class="slider-progress-track">
          <div id="heroProgressBar" class="slider-progress-bar"></div>
        </div>

        <div class="slider-arrows">
          <button id="heroPrevBtn" class="slider-arrow-btn" aria-label="Slide anterior">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <button id="heroNextBtn" class="slider-arrow-btn" aria-label="Siguiente slide">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       6. QUICK CATEGORIES SHOWCASE (COLECCIONES DESTACADAS)
       ========================================================================== -->
  <section class="categories-showcase" aria-label="Categorías principales">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">COLECCIONES EXCLUSIVAS</span>
        <h2 class="section-title">Encuentra la Inspiración para Cada Espacio</h2>
        <p class="section-subtitle">Piezas seleccionadas con los más altos estándares de diseño moderno, confort ergonómico y acabados de autor.</p>
      </div>

      <div class="category-tiles-grid">
        @foreach ($categories as $cat)
          <div class="category-tile" data-category="{{ $cat->slug }}" onclick="jumpToCategory('{{ $cat->slug }}')">
            <img src="{{ \App\Models\Product::resolveImageUrl($cat->image ?: 'images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}" alt="{{ $cat->name }} MOBEL" class="category-tile-img" loading="lazy" onerror="this.onerror=null;this.src='{{ \App\Models\Product::resolveImageUrl('images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}';">
            <div class="category-tile-overlay">
              <span class="category-tile-count">{{ $products->where('category_slug', $cat->slug)->count() }} Modelos</span>
              <h3 class="category-tile-name">{{ $cat->name }}</h3>
              <span class="category-tile-explore">
                Explorar Colección
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </span>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       7. DYNAMIC CATALOG SECTION (MUEBLES EN VENTA)
       ========================================================================== -->
  <section id="catalogo" class="catalog-section" aria-label="Catálogo de productos">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">CATÁLOGO EXCLUSIVO</span>
        <h2 class="section-title">Piezas Creadas para Perdurar</h2>
        <p class="section-subtitle">Explora nuestras colecciones exclusivas de diseño contemporáneo, maderas nobles y confort ergonómico de autor.</p>
      </div>

      <!-- Filter Tabs -->
      <div class="catalog-controls">
        <div class="catalog-tabs" role="tablist">
          <button class="filter-tab-btn active" data-category="todos" role="tab">
            <span>Todos los Muebles</span>
            <span class="tab-count">{{ $products->count() }}</span>
          </button>
          @foreach ($categories as $cat)
            <button class="filter-tab-btn" data-category="{{ $cat->slug }}" role="tab">
              <span>{{ $cat->name }}</span>
              <span class="tab-count">{{ $products->where('category_slug', $cat->slug)->count() }}</span>
            </button>
          @endforeach
        </div>

        <!-- Secondary Toolbar: Results Count & Sorting -->
        <div class="catalog-toolbar">
          <div id="catalogCountDisplay" class="catalog-count-text">
            Cargando piezas exclusivas...
          </div>
          <div class="catalog-sort-wrapper">
            <label for="catalogSortSelect" class="catalog-sort-label">Ordenar:</label>
            <select id="catalogSortSelect" class="catalog-sort-select">
              <option value="featured">Destacados MOBEL</option>
              <option value="rating">Mejor valorados ★</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Dynamic Product Cards Grid -->
      <div id="productsGrid" class="products-grid">
        <!-- Rendered via js/main.js from window.MOBEL_PRODUCTS -->
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       8. SEAMLESS VIDEO SHOWCASE SECTION (SECUENCIA CONTINUA 1 -> 2)
       ========================================================================== -->
  <section id="video-experiencia" class="video-showcase-section" aria-label="Experiencia audiovisual MOBEL">
    <div class="container video-showcase-container">
      <div class="section-header video-header-centered" style="color:#ffffff;">
        <span class="section-tag">CINEMÁTICA MOBEL</span>
        <h2 class="section-title" style="color:#ffffff;">El Espacio en Movimiento</h2>
        <p class="section-subtitle" style="color:#b5b5b5;">Aprecia la fluidez de nuestros ambientes en una secuencia visual inmersiva que conecta arquitectura, luz y ebanistería.</p>
      </div>

      <div class="video-container-wrapper">
        <!-- Video 1 (Secuencia escena 1) -->
        <video id="videoPlayer1" class="video-player-element active" playsinline muted autoplay preload="auto">
          <source src="{{ asset('images/video/escena_1.mp4') }}" type="video/mp4">
          Tu navegador no soporta reproducción de video HTML5.
        </video>

        <!-- Video 2 (Secuencia escena 2) -->
        <video id="videoPlayer2" class="video-player-element" playsinline muted preload="auto">
          <source src="{{ asset('images/video/escena_2.mp4') }}" type="video/mp4">
        </video>

        <!-- Overlay UI & Controls -->
        <div class="video-glass-overlay">
          <!-- Top Row -->
          <div class="video-top-bar">
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <span class="video-tag-pill">
                <span class="live-indicator"></span>
                <span id="videoTagLabel">Interiorismo en Vivo</span>
              </span>
              <span id="videoSequenceBadge" class="video-tag-pill" style="background: rgba(197, 160, 89, 0.25); border-color: var(--color-gold); color: #fff;">
                Secuencia en curso: Escena 01 de 02
              </span>
            </div>
          </div>

          <!-- Center Play/Pause button (subtle overlay) -->
          <div class="video-center-play">
            <button id="videoBigPlayBtn" class="video-big-play-btn" aria-label="Pausar / Continuar secuencia">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                <rect x="6" y="4" width="4" height="16"></rect>
                <rect x="14" y="4" width="4" height="16"></rect>
              </svg>
            </button>
          </div>

          <!-- Bottom Row: Title, Description, Scene Pills, Timeline -->
          <div class="video-bottom-bar">
            <div class="video-info-box">
              <h3 id="videoSceneTitle" class="video-scene-title">Escena 01: Armonía y Espacio</h3>
              <p id="videoSceneDesc" class="video-scene-desc">Aprecia cómo la luz, los volúmenes y las proporciones se integran con el mobiliario MOBEL para crear una atmósfera envolvente.</p>
            </div>

            <!-- Scene Switchers -->
            <div class="video-scene-switcher">
              <button class="scene-tab-pill active" data-scene="0">
                <span>01</span> Espacios Vivos
              </button>
              <button class="scene-tab-pill" data-scene="1">
                <span>02</span> Texturas & Detalles
              </button>
            </div>

            <!-- Timeline -->
            <div class="video-timeline">
              <div id="videoTimelineFill" class="video-timeline-fill"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       9. SECCIÓN NOSOTROS (HISTORIA, FILOSOFÍA & MAESTRÍA MOBEL)
       ========================================================================== -->
  <section id="nosotros" class="about-section" aria-label="Sobre Nosotros">
    <div class="container">
      <div class="about-grid">
        <div class="about-content-col">
          <span class="section-tag">NUESTRA ESENCIA & TRAYECTORIA</span>
          <h2 class="section-title">El Arte de Concebir Espacios con Alma y Carácter</h2>
          
          <p class="about-lead">
            En MOBEL no solo diseñamos mobiliario; creamos el escenario donde transcurren los momentos más memorables de tu vida.
          </p>

          <p class="about-text">
            Nacimos con la convicción de elevar el diseño de interiores en el Ecuador fusionando la pureza geométrica contemporánea con la inigualable calidez de nuestras maderas nobles. Cada comedor, sofá o dormitorio es concebido por arquitectos y moldeado a mano por maestros ebanistas de dilatada experiencia.
          </p>

          <p class="about-text">
            Trabajamos exclusivamente con maderas secadas al horno bajo rigurosos estándares de sustentabilidad (seike, roble, nogal y laurel), acompañadas por textiles europeos con tecnología repelente a líquidos y herrajes alemanes de cierre suave.
          </p>

          <div class="about-stats-grid">
            <div class="about-stat-item">
              <div class="about-stat-number">+15<span></span></div>
              <div class="about-stat-label">Años de Tradición y Liderazgo</div>
            </div>
            <div class="about-stat-item">
              <div class="about-stat-number">+8.5k<span></span></div>
              <div class="about-stat-label">Espacios Diseñados en Ecuador</div>
            </div>
            <div class="about-stat-item">
              <div class="about-stat-number">100%<span></span></div>
              <div class="about-stat-label">Maderas Nobles Certificadas</div>
            </div>
            <div class="about-stat-item">
              <div class="about-stat-number">5<span> Años</span></div>
              <div class="about-stat-label">Garantía Estructural Total</div>
            </div>
          </div>

          <div class="about-cta-row">
            <a href="#catalogo" onclick="jumpToCategory('todos')" class="btn-primary">
              Explorar Nuestro Catálogo
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
            <a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20quisiera%20conversar%20con%20un%20disenador%20sobre%20mi%20proyecto" target="_blank" rel="noopener noreferrer" class="btn-outline-white" style="color:var(--color-dark); border-color:var(--color-dark);">
              Contactar a un Diseñador
            </a>
          </div>
        </div>

        <div class="about-visual-col">
          <div class="about-img-main">
            <img src="{{ asset('images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}" alt="Salón contemporáneo MOBEL" loading="lazy">
          </div>
          <div class="about-img-secondary">
            <img src="{{ asset('images/comedores/Comedor_elegante_2.png') }}" alt="Detalle de ebanistería MOBEL" loading="lazy">
          </div>
          <div class="about-badge-seal">
            <div class="seal-title">Calidad Certificada</div>
            <div class="seal-desc">Ebanistería fina y diseño contemporáneo hecho en Ecuador.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       9.1. SECCIÓN AUDITORIOS Y PROYECTOS CORPORATIVOS (VIDEO IZQUIERDA - IMAGEN DERECHA)
       ========================================================================== -->
  <section id="auditorios" class="auditorium-showcase-section" aria-label="Auditorios y Proyectos Corporativos MOBEL">
    <div class="container">
      <div class="auditorium-header">
        <span class="section-tag">INGENIERÍA & ARQUITECTURA CORPORATIVA</span>
        <h2 class="section-title">Auditorios Personalizados: Diseño, Fabricación e Instalación</h2>
        <p class="section-subtitle">Soluciones integrales de alto tráfico para auditorios, salas magnas y espacios corporativos con la maestría y ergonomía de MOBEL.</p>
      </div>

      <div class="auditorium-grid">
        <!-- Columna Izquierda: Video en ejecución -->
        <div class="auditorium-video-col">
          <div class="auditorium-video-card" id="auditoriumVideoCard">
            <video id="auditoriumVideoPlayer" class="auditorium-video-player" autoplay muted loop playsinline preload="auto">
              <source src="{{ asset('images/seccion_video/202611301621.mp4') }}" type="video/mp4">
              Tu navegador no soporta reproducción de video.
            </video>
            
            <div class="auditorium-video-badge">
              <span class="auditorium-live-dot"></span>
              <span>PROYECTO EN EJECUCIÓN • MOBEL</span>
            </div>

            <!-- Controles de Video: Reproducción y Volumen -->
            <div class="auditorium-video-controls">
              <div class="auditorium-controls-left">
                <!-- Botón Reproducir / Pausar -->
                <button type="button" id="auditoriumPlayBtn" class="auditorium-ctrl-btn" aria-label="Pausar video" title="Reproducir / Pausar">
                  <svg id="auditoriumPlayIcon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="6" y="4" width="4" height="16"></rect>
                    <rect x="14" y="4" width="4" height="16"></rect>
                  </svg>
                </button>

                <!-- Botón de Volumen / Silencio -->
                <button type="button" id="auditoriumVolumeBtn" class="auditorium-ctrl-btn" aria-label="Activar audio" title="Activar / Silenciar audio">
                  <svg id="auditoriumVolumeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" fill="currentColor"></polygon>
                    <line x1="23" y1="9" x2="17" y2="15"></line>
                    <line x1="17" y1="9" x2="23" y2="15"></line>
                  </svg>
                </button>

                <!-- Slider de Volumen -->
                <div class="auditorium-volume-slider-box">
                  <input type="range" id="auditoriumVolumeSlider" min="0" max="1" step="0.05" value="0" aria-label="Control de volumen" class="auditorium-volume-range">
                </div>
              </div>

              <!-- Línea de Tiempo y Tiempo -->
              <div class="auditorium-timeline-box">
                <div class="auditorium-timeline-track" id="auditoriumTimelineTrack">
                  <div class="auditorium-timeline-bar" id="auditoriumTimelineBar"></div>
                </div>
                <span class="auditorium-time-display" id="auditoriumTimeDisplay">0:00 / 0:00</span>
              </div>

              <!-- Botón Pantalla Completa -->
              <button type="button" id="auditoriumFullscreenBtn" class="auditorium-ctrl-btn" aria-label="Pantalla completa" title="Pantalla completa">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Columna Derecha: Imagen y Detalles -->
        <div class="auditorium-content-col">
          <div class="auditorium-img-wrapper">
            <img src="{{ asset('images/seccion_video/Auditorios personalizados_ diseño e instalación.png') }}" alt="Auditorios personalizados: diseño e instalación MOBEL" class="auditorium-feature-img" loading="lazy">
            <div class="auditorium-img-seal">
              <div class="seal-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
              </div>
              <div class="seal-text">
                <strong>Ingeniería Acústica</strong>
                <span>Maderas nobles & Butacas de precisión</span>
              </div>
            </div>
          </div>

          <div class="auditorium-text-box">
            <p class="auditorium-lead">
              Transformamos recintos en escenarios de confort acústico y prestancia visual para universidades, instituciones y corporaciones en todo el Ecuador.
            </p>

            <div class="auditorium-perks">
              <div class="auditorium-perk-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Butacas ergonómicas con retorno amortiguado y textil ignífugo</span>
              </div>
              <div class="auditorium-perk-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Revestimientos y paneles fonoabsorbentes en maderas nobles certificadas</span>
              </div>
              <div class="auditorium-perk-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-gold)" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Fabricación directa e instalación profesional llave en mano con garantía</span>
              </div>
            </div>

            <div class="auditorium-actions">
              <a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20deseo%20cotizar%20un%20proyecto%20de%20auditorio%20personalizado" target="_blank" rel="noopener noreferrer" class="btn-primary">
                Cotizar Proyecto de Auditorio
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </a>
              <a href="https://wa.me/593981745374?text=Hola%20MOBEL,%20quisiera%20asesoria%20tecnica%20para%20un%20auditorio" target="_blank" rel="noopener noreferrer" class="btn-outline-white" style="color:var(--color-dark); border-color:var(--color-dark);">
                Asesoría Técnica Especializada
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       9.5. SECCIÓN GALERÍA DE ESPACIOS (SECUENCIA VISUAL)
       ========================================================================== -->
  <section id="galeria" class="gallery-section" aria-label="Galería de Espacios en Secuencia">
    <div class="container">
      <div class="gallery-top-bar">
        <div class="gallery-header-info">
          <span class="section-tag">LOOKBOOK MOBEL 2026</span>
          <h2 class="section-title" style="margin-bottom:0;">Ambientes que Inspiran</h2>
        </div>

        <!-- Category Tabs Navigation -->
        <div class="gallery-tabs-row" role="tablist">
          <button class="gallery-tab-link active" data-gallery-tab="salas" role="tab">Salas</button>
          <button class="gallery-tab-link" data-gallery-tab="comedores" role="tab">Comedores</button>
          <button class="gallery-tab-link" data-gallery-tab="camas" role="tab">Dormitorios</button>
          <button class="gallery-tab-link" data-gallery-tab="detalles" role="tab">Sitiales</button>
        </div>
      </div>
    </div>

    <!-- Sequence Carousel Stage -->
    <div class="gallery-sequence-stage">
      <!-- Nav Arrows -->
      <button id="gallerySeqPrevBtn" class="gallery-nav-arrow gallery-arrow-prev" aria-label="Ambiente anterior">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
      </button>

      <button id="gallerySeqNextBtn" class="gallery-nav-arrow gallery-arrow-next" aria-label="Siguiente ambiente">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
      </button>

      <!-- Carousel Track with peeking neighbor slides -->
      <div id="gallerySequenceTrack" class="gallery-sequence-track">
        <!-- Rendered dynamically by js/main.js from MOBEL_GALLERY_SEQUENCE -->
      </div>
    </div>

    <div class="container">
      <!-- Sequence Meta Bar -->
      <div class="gallery-meta-bar">
        <div class="gallery-ambient-info">
          <h3 id="galleryAmbientTitle">Penthouse Cumbayá: Confort & Líneas Puras</h3>
          <p id="galleryAmbientDesc">Composición modular en tono gris cálido con alfombra geométrica y mesa auxiliar escultórica.</p>
        </div>

        <div class="gallery-action-group">
          <!-- Ambient Color Palette -->
          <div class="ambient-swatches">
            <span class="swatch-title">Paleta:</span>
            <div id="galleryAmbientSwatches" class="swatch-dots"></div>
          </div>

          <!-- Slide Counter -->
          <div id="galleryAmbientCounter" class="gallery-counter-text">
            01 <span>/ 04</span>
          </div>

          <!-- Direct Quotation CTA -->
          <a id="galleryQuoteAmbientBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-primary" style="padding: 10px 20px; font-size: 0.8rem;">
            Cotizar Ambiente
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       10. BENEFICIOS & COMPROMISO MOBEL
       ========================================================================== -->
  <section class="benefits-section" aria-label="Por qué elegir MOBEL">
    <div class="container">
      <div class="benefits-grid">
        <div class="benefit-card">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
          </div>
          <h4 class="benefit-title">Garantía de 5 Años</h4>
          <p class="benefit-desc">Estructuras construidas con ensambles de ebanistería tradicional pensadas para durar generaciones.</p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="3" width="15" height="13"></rect>
              <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
              <circle cx="5.5" cy="18.5" r="2.5"></circle>
              <circle cx="18.5" cy="18.5" r="2.5"></circle>
            </svg>
          </div>
          <h4 class="benefit-title">Envíos a Todo el Ecuador</h4>
          <p class="benefit-desc">Embalaje de máxima protección y transporte especializado puerta a puerta con personal capacitado.</p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
              <path d="M2 17l10 5 10-5"></path>
              <path d="M2 12l10 5 10-5"></path>
            </svg>
          </div>
          <h4 class="benefit-title">Maderas Nobles Certificadas</h4>
          <p class="benefit-desc">Roble, seike, nogal y laurel procedentes de plantaciones sostenibles con secado computarizado al horno.</p>
        </div>

        <div class="benefit-card">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"></circle>
              <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
          </div>
          <h4 class="benefit-title">Crédito Directo & 12M</h4>
          <p class="benefit-desc">Facilidades de pago sin intereses con todas las tarjetas de crédito y financiamiento directo.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       11. TESTIMONIOS DE CLIENTES
       ========================================================================== -->
  <section class="testimonials-section" aria-label="Opiniones de clientes">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">VOCES DE NUESTROS CLIENTES</span>
        <h2 class="section-title">Hogares que Inspiran</h2>
        <p class="section-subtitle">Conoce las experiencias de familias y profesionales que eligieron MOBEL para transformar sus residencias.</p>
      </div>

      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div>
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-quote">"El juego de comedor Gala en nogal superó todas nuestras expectativas. Los acabados de las sillas y la veta de la mesa son de un nivel digno de las mejores casas de diseño europeas."</p>
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">MC</div>
            <div>
              <div class="author-name">María Clara Endara</div>
              <div class="author-city">Quito • Cumbayá</div>
            </div>
          </div>
        </div>

        <div class="testimonial-card">
          <div>
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-quote">"La asesoría en 3D fue fundamental. Pudimos visualizar el sofá modular en nuestra sala antes de ordenarlo y el resultado es impecable. El lino es sumamente fácil de limpiar."</p>
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">RA</div>
            <div>
              <div class="author-name">Arq. Rodrigo Albornoz</div>
              <div class="author-city">Guayaquil • Samborondón</div>
            </div>
          </div>
        </div>

        <div class="testimonial-card">
          <div>
            <div class="testimonial-stars">★★★★★</div>
            <p class="testimonial-quote">"La cama King Suite Minimal cambió totalmente la energía de nuestro dormitorio. El confort de los acolchados y la solidez de la madera justifican cada centavo invertido."</p>
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">SV</div>
            <div>
              <div class="author-name">Sofía Valdivieso</div>
              <div class="author-city">Cuenca • Challuabamba</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       12. SHOWROOMS & PUNTOS DE EXPERIENCIA
       ========================================================================== -->
  <section id="showrooms" class="showrooms-section" aria-label="Nuestra tienda en San Antonio de Ibarra">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">NUESTRA TIENDA</span>
        <h2 class="section-title">Visítanos en San Antonio de Ibarra</h2>
        <p class="section-subtitle" style="color:#a8a8a8;">Conoce nuestros muebles de cerca, descubre sus acabados y encuentra las piezas para tu hogar con asesoría personalizada.</p>
      </div>
      <div class="showrooms-grid showroom-single">
        <div class="showroom-card">
          <span class="section-tag">MOBEL · IMBABURA</span>
          <h3 class="showroom-city">San Antonio de Ibarra</h3>
          <p class="showroom-address">Nuestra única tienda está en San Antonio de Ibarra, Ecuador.</p>
          <p class="showroom-schedule">Escríbenos para recibir la ubicación exacta y coordinar tu visita.</p>
          <a href="https://wa.me/593999333496?text=Hola%20MOBEL%2C%20quisiera%20la%20ubicaci%C3%B3n%20exacta%20y%20el%20horario%20de%20la%20tienda%20en%20San%20Antonio%20de%20Ibarra%20para%20coordinar%20mi%20visita." target="_blank" rel="noopener noreferrer" class="showroom-wa-link">
            <span>Coordinar visita · 0999 333 496</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       13. NEWSLETTER / CLUB PRIVÉ MOBEL
       ========================================================================== -->
  <section class="newsletter-section" aria-label="Suscripción al boletín">
    <div class="container">
      <div class="newsletter-box">
        <span class="section-tag">CLUB PRIVÉ MOBEL</span>
        <h2 class="section-title">Únete a Nuestra Comunidad Exclusiva</h2>
        <p class="section-subtitle">Recibe un bono de bienvenida de $50 USD en tu primera compra superior a $500, lanzamientos de nuevas colecciones e invitaciones privadas.</p>

        <form id="newsletterForm" class="newsletter-form">
          <input type="email" class="newsletter-input" placeholder="Ingresa tu correo electrónico..." required aria-label="Correo electrónico">
          <button type="submit" class="newsletter-btn">Suscribirme</button>
        </form>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       14. FOOTER
       ========================================================================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top-grid">
        <div class="footer-brand-col">
          <img src="{{ asset('images/logo-white.png') }}" alt="MOBEL Furniture">
          <p class="footer-desc">MOBEL es sinónimo de diseño vanguardista, artesanía meticulosa y maderas nobles. Creamos ambientes que elevan el bienestar y celebran la vida en familia en todo el Ecuador.</p>
        </div>

        <div>
          <h4 class="footer-heading">Colecciones</h4>
          <ul class="footer-links-list">
            <li><a href="#catalogo" onclick="jumpToCategory('sofas')">Salas</a></li>
            <li><a href="#catalogo" onclick="jumpToCategory('comedores')">Comedores</a></li>
            <li><a href="#catalogo" onclick="jumpToCategory('camas')">Dormitorios</a></li>
            <li><a href="#catalogo" onclick="jumpToCategory('accesorios')">Sitiales</a></li>
            <li><a href="#catalogo" onclick="jumpToCategory('todos')">Catálogo Completo</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Servicios</h4>
          <ul class="footer-links-list">
            <li><a href="#nosotros">Sobre Nosotros</a></li>
            <li><a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20deseo%20asesoria%20personalizada" target="_blank">Cotizaciones WhatsApp</a></li>
            <li><a href="#showrooms">Coordinar visita a la tienda</a></li>
            <li><a href="#showrooms">Envíos a todo el Ecuador</a></li>
            <li><a href="#beneficios">Garantía Estructural 5 Años</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-heading">Contacto Directo</h4>
          <ul class="footer-links-list">
            <li><strong>WhatsApp 1:</strong> <a href="https://wa.me/593999333496" target="_blank" style="color:#C5A059; font-weight:600;">0999 333 496</a></li>
            <li><strong>WhatsApp 2:</strong> <a href="https://wa.me/593981745374" target="_blank" style="color:#C5A059; font-weight:600;">098 174 5374</a></li>
            <li><strong>Correo:</strong> <a href="mailto:mobel.inf@gmail.com">mobel.inf@gmail.com</a></li>
            <li><strong>Instagram:</strong> <a href="https://instagram.com/mobel_studio.ec" target="_blank">mobel_studio.ec</a></li>
            <li><strong>Facebook:</strong> <a href="https://facebook.com" target="_blank">MOBEL Amoblamos tu Espacio</a></li>
            @auth
              <li style="margin-top: 10px;"><a href="{{ route('dashboard') }}" style="color:#E8C87A; font-weight:700;">⚙️ Ir al Panel de Administración</a></li>
            @else
              <li style="margin-top: 10px;"><a href="{{ route('login') }}" style="color:#888;">🔒 Acceso Administrativo</a></li>
            @endauth
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© 2026 MOBEL Ecuador S.A. Todos los derechos reservados. Diseñado con altos estándares arquitectónicos.</div>
        <div>Inspirado en la elegancia de Tempo Design Ecuador</div>
      </div>
    </div>
  </footer>

  <!-- ==========================================================================
       15. MOBILE STICKY BOTTOM BAR
       ========================================================================== -->
  <nav class="mobile-bottom-bar" aria-label="Navegación móvil inferior">
    <a href="#" class="bottom-bar-item active">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
      </svg>
      <span>Inicio</span>
    </a>

    <a href="#catalogo" onclick="jumpToCategory('todos')" class="bottom-bar-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="7" height="7"></rect>
        <rect x="14" y="3" width="7" height="7"></rect>
        <rect x="14" y="14" width="7" height="7"></rect>
        <rect x="3" y="14" width="7" height="7"></rect>
      </svg>
      <span>Catálogo</span>
    </a>

    <a href="#galeria" class="bottom-bar-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
        <circle cx="8.5" cy="8.5" r="1.5"></circle>
        <polyline points="21 15 16 10 5 21"></polyline>
      </svg>
      <span>Galería</span>
    </a>

    <a href="#" id="bottomWishlistBtn" class="bottom-bar-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
      </svg>
      <span class="bottom-bar-badge wishlist-counter-badge">0</span>
      <span>Favoritos</span>
    </a>

    <a href="#" id="bottomMenuBtn" class="bottom-bar-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
      <span>Menú</span>
    </a>
  </nav>

  <!-- Floating WhatsApp Action Button -->
  <a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20quisiera%20asesoria%20personalizada" target="_blank" rel="noopener noreferrer" class="floating-wa-btn" aria-label="Chatear con asesor por WhatsApp: 0999 333 496">
    <svg viewBox="0 0 24 24" fill="currentColor">
      <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
    </svg>
  </a>

  <!-- ==========================================================================
       16. QUICK VIEW MODAL
       ========================================================================== -->
  <div id="quickViewOverlay" class="modal-overlay" role="dialog" aria-modal="true" aria-label="Detalles del producto">
    <div class="quick-view-modal">
      <button id="quickViewCloseBtn" class="modal-close-btn" aria-label="Cerrar modal">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>

      <div class="quick-view-grid">
        <div class="modal-gallery-col">
          <div class="modal-main-img-wrap">
            <img id="modalMainImg" src="" alt="Mueble MOBEL" class="modal-main-img">
          </div>
          <div id="modalThumbnails" class="modal-thumbnails"></div>
        </div>

        <div class="modal-info-col">
          <span id="modalCatTag" class="modal-cat-tag">Categoría</span>
          <h2 id="modalProdTitle" class="modal-prod-title">Nombre del Producto</h2>

          <div class="modal-price-row" style="display:none !important;">
            <span id="modalCurrentPrice" class="modal-current-price"></span>
            <span id="modalOldPrice" class="modal-old-price"></span>
          </div>

          <div id="modalVariants"></div>

          <p id="modalProdDesc" class="modal-prod-desc">Descripción detallada del producto.</p>

          <div class="modal-specs-list">
            <div class="spec-row">
              <span class="spec-name">Dimensiones:</span>
              <span id="modalSpecDim" class="spec-val">-</span>
            </div>
            <div class="spec-row">
              <span class="spec-name">Materiales:</span>
              <span id="modalSpecMat" class="spec-val">-</span>
            </div>
            <div class="spec-row">
              <span class="spec-name">Garantía:</span>
              <span class="spec-val">5 años de garantía estructural MOBEL</span>
            </div>
            <div class="spec-row">
              <span class="spec-name">Disponibilidad:</span>
              <span class="spec-val" style="color:#25d366; font-weight:600;">En Stock / Entrega Inmediata</span>
            </div>
          </div>

          <div class="modal-cta-box">
            <a id="modalWaBtn" href="#" target="_blank" rel="noopener noreferrer" class="btn-modal-wa">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/>
              </svg>
              Solicitar Cotización por WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================================================
       17. WISHLIST SLIDE-OVER DRAWER
       ========================================================================== -->
  <div id="wishlistDrawer" class="wishlist-drawer" role="dialog" aria-modal="true" aria-label="Muebles favoritos">
    <div class="wishlist-header">
      <h3 style="font-family: var(--font-display); font-size:1.15rem; font-weight:700;">Tus Favoritos MOBEL</h3>
      <button id="wishlistCloseBtn" class="drawer-close-btn" aria-label="Cerrar favoritos">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18"></line>
          <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>

    <div id="wishlistItemsContainer" class="wishlist-items-list">
      <!-- Injected dynamically via js/main.js -->
    </div>

    <div class="wishlist-footer">
      <a href="https://wa.me/593999333496?text=Hola%20MOBEL,%20deseo%20cotizar%20toda%20mi%20lista%20de%20muebles%20favoritos" target="_blank" rel="noopener noreferrer" class="btn-primary" style="width:100%; text-align:center;">
        Cotizar Todos mis Favoritos
      </a>
    </div>
  </div>

  <!-- Scripts -->
  <script>
    // Base URL para resolver rutas de imágenes de forma segura en local y producción
    window.MOBEL_BASE_URL = @json(rtrim(request()->getBaseUrl(), '/'));
    // Productos cargados en tiempo real directamente desde la base de datos Laravel
    window.MOBEL_PRODUCTS = @json($productsFrontend);
  </script>
  <script src="{{ asset('js/gallery-data.js') }}?v={{ time() }}"></script>
  <script src="{{ asset('js/main.js') }}?v={{ time() }}"></script>

  @if ($christmasEnabled)
    <script>
      (function() {
        // --- 1. STARDUST GOLDEN SNOW CANVAS ---
        const canvas = document.getElementById('christmasSnowCanvas');
        if (canvas) {
          const ctx = canvas.getContext('2d');
          let width = canvas.width = canvas.offsetWidth;
          let height = canvas.height = canvas.offsetHeight;

          window.addEventListener('resize', () => {
            if (!canvas) return;
            width = canvas.width = canvas.offsetWidth;
            height = canvas.height = canvas.offsetHeight;
          });

          const flakes = [];
          const flakeCount = Math.min(65, Math.floor(width / 16));

          for (let i = 0; i < flakeCount; i++) {
            flakes.push({
              x: Math.random() * width,
              y: Math.random() * height,
              radius: Math.random() * 2.2 + 0.6,
              speedY: Math.random() * 0.7 + 0.3,
              speedX: (Math.random() - 0.5) * 0.4,
              opacity: Math.random() * 0.7 + 0.3,
              sparkleSpeed: Math.random() * 0.03 + 0.01,
              sparkleVal: Math.random() * Math.PI,
              isGold: Math.random() > 0.35
            });
          }

          function animateSnow() {
            ctx.clearRect(0, 0, width, height);

            for (let i = 0; i < flakes.length; i++) {
              const f = flakes[i];
              f.y += f.speedY;
              f.x += f.speedX + Math.sin(f.sparkleVal) * 0.25;
              f.sparkleVal += f.sparkleSpeed;

              if (f.y > height) {
                f.y = -5;
                f.x = Math.random() * width;
              }
              if (f.x > width) f.x = 0;
              if (f.x < 0) f.x = width;

              const alpha = (Math.sin(f.sparkleVal) * 0.3 + 0.7) * f.opacity;
              ctx.beginPath();
              ctx.arc(f.x, f.y, f.radius, 0, Math.PI * 2);
              ctx.fillStyle = f.isGold 
                ? `rgba(229, 195, 122, ${alpha})` 
                : `rgba(255, 255, 255, ${alpha * 0.8})`;
              ctx.shadowColor = f.isGold ? '#e5c37a' : '#ffffff';
              ctx.shadowBlur = f.radius * 2;
              ctx.fill();
            }

            requestAnimationFrame(animateSnow);
          }
          animateSnow();
        }

        // --- 2. COUNTDOWN TIMER TO CHRISTMAS EVE ---
        function updateChristmasCountdown() {
          const now = new Date();
          let currentYear = now.getFullYear();
          let target = new Date(currentYear, 11, 24, 23, 59, 59);
          if (now.getTime() > target.getTime()) {
            target = new Date(currentYear + 1, 11, 24, 23, 59, 59);
          }

          const diff = target.getTime() - now.getTime();
          const days = Math.floor(diff / (1000 * 60 * 60 * 24));
          const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
          const minutes = Math.floor((diff / 1000 / 60) % 60);
          const seconds = Math.floor((diff / 1000) % 60);

          const daysEl = document.getElementById('xmasDays');
          const hoursEl = document.getElementById('xmasHours');
          const minsEl = document.getElementById('xmasMinutes');
          const secsEl = document.getElementById('xmasSeconds');

          if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
          if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
          if (minsEl) minsEl.textContent = String(minutes).padStart(2, '0');
          if (secsEl) secsEl.textContent = String(seconds).padStart(2, '0');
        }
        updateChristmasCountdown();
        setInterval(updateChristmasCountdown, 1000);

        // --- 3. AMBIENCE SCENE SWITCHER ---
        const ambienceData = {
          cena: {
            tag: 'COLECCIÓN COMEDORES',
            title: 'Comedor de Gala Nochebuena',
            desc: 'Mesa imperial en madera noble con sillas ergonómicas de alta tapicería para compartir momentos inolvidables.',
            img: "{{ asset('images/comedores/Comedor_elegante_1.png') }}",
            category: 'comedores',
            waText: 'Hola MOBEL, deseo cotizar el Comedor de Gala Nochebuena con el beneficio de temporada.'
          },
          salon: {
            tag: 'COLECCIÓN SALAS',
            title: 'Salón de Brindis & Encuentros',
            desc: 'Salas modulares de confort premium con tapicería bouclé y asientos para recibir a toda la familia en las fiestas.',
            img: "{{ asset('images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}",
            category: 'sofas',
            waText: 'Hola MOBEL, deseo cotizar el Salón de Brindis & Encuentros con la asesoría navideña.'
          },
          descanso: {
            tag: 'COLECCIÓN DORMITORIOS',
            title: 'Suite de Paz & Serenidad',
            desc: 'Dormitorios de autor con cabeceras acolchonadas y maderas cálidas para despedir el año con descanso absoluto.',
            img: "{{ asset('images/camas/Dormitorio_acolchonado_1.png') }}",
            category: 'camas',
            waText: 'Hola MOBEL, deseo cotizar la Suite de Serenidad y descanso con el beneficio de temporada.'
          }
        };

        window.selectChristmasAmbience = function(type) {
          const data = ambienceData[type];
          if (!data) return;

          // Update active buttons
          document.querySelectorAll('.ambience-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.ambience === type);
          });

          // Transition showcase
          const img = document.getElementById('showcaseImg');
          const tag = document.getElementById('showcaseTag');
          const title = document.getElementById('showcaseTitle');
          const desc = document.getElementById('showcaseDesc');
          const waBtn = document.getElementById('showcaseWaBtn');
          const exploreBtn = document.getElementById('showcaseExploreBtn');

          if (img) {
            img.style.opacity = '0.3';
            setTimeout(() => {
              img.src = data.img;
              img.alt = data.title;
              img.style.opacity = '1';
            }, 200);
          }

          if (tag) tag.textContent = data.tag;
          if (title) title.textContent = data.title;
          if (desc) desc.textContent = data.desc;
          if (waBtn) {
            waBtn.href = `https://wa.me/593999333496?text=${encodeURIComponent(data.waText)}`;
          }
          if (exploreBtn) {
            exploreBtn.onclick = function() {
              if (typeof jumpToCategory === 'function') {
                jumpToCategory(data.category);
              }
            };
          }
        };

        // --- 4. INTERACTIVE VOUCHER REVEAL ---
        window.revealChristmasVoucher = function() {
          const unrevealed = document.getElementById('voucherUnrevealed');
          const revealed = document.getElementById('voucherRevealed');
          if (unrevealed && revealed) {
            unrevealed.style.display = 'none';
            revealed.style.display = 'block';
          }
        };

        window.copyChristmasCode = function() {
          const code = 'NOCHEBUENA-MOBEL';
          navigator.clipboard.writeText(code).then(() => {
            const btn = document.getElementById('copyCodeBtn');
            if (btn) {
              const oldHtml = btn.innerHTML;
              btn.innerHTML = '✓ ¡Copiado!';
              btn.style.background = '#C5A059';
              btn.style.color = '#111';
              setTimeout(() => {
                btn.innerHTML = oldHtml;
                btn.style.background = 'rgba(255,255,255,0.1)';
                btn.style.color = '#fff';
              }, 2500);
            }
          });
        };
      })();
    </script>
  @endif
</body>
</html>

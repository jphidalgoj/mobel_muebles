<!DOCTYPE html>
<html lang="es">
    <head>
        @include('partials.head')
        <link rel="stylesheet" href="{{ asset('css/mobel-auth.css') }}?v={{ time() }}">
    </head>
    <body class="mobel-auth-body">
        <div class="mobel-auth-shell">
            <!-- Panel Izquierdo: Showroom MOBEL -->
            <aside class="mobel-auth-visual" aria-label="Showroom MOBEL">
                <img
                    src="{{ asset('images/portada/Sala de lujo MOBEL con acentos cálidos.png') }}"
                    alt="Showroom MOBEL Muebles & Espacios"
                    class="mobel-auth-bg-img"
                >
                <div class="mobel-auth-bg-overlay"></div>

                <div class="mobel-auth-top">
                    <a href="{{ route('home') }}" class="mobel-auth-brand" aria-label="MOBEL Inicio">
                        <img src="{{ asset('images/logo-white.png') }}" alt="MOBEL Logo">
                    </a>

                    <a href="{{ route('home') }}" class="mobel-back-store-pill">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                        Volver a la tienda
                    </a>
                </div>

                <div class="mobel-auth-editorial">
                    <span class="mobel-auth-eyebrow">Panel Administrativo • Ecuador</span>
                    <h2 class="mobel-auth-quote">
                        El arte de concebir espacios con <em>alma y carácter</em>.
                    </h2>
                    <p class="mobel-auth-subquote">
                        Administra colecciones, categorías, variantes y campañas de temporada en tiempo real desde un entorno diseñado a la medida de MOBEL.
                    </p>

                    <div class="mobel-auth-metrics">
                        <span class="mobel-metric-chip">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            Catálogo en vivo
                        </span>
                        <span class="mobel-metric-chip">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                            Maderas nobles certificadas
                        </span>
                    </div>
                </div>
            </aside>

            <!-- Panel Derecho: Tarjeta de Acceso -->
            <main class="mobel-auth-panel">
                <div class="mobel-mobile-topbar">
                    <a href="{{ route('home') }}" class="mobel-mobile-back">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                        Volver al catálogo MOBEL
                    </a>
                </div>

                <div class="mobel-auth-card">
                    <div class="mobel-card-logo">
                        <a href="{{ route('home') }}" aria-label="MOBEL Inicio">
                            <img src="{{ asset('images/logo-dark.png') }}" alt="MOBEL">
                        </a>
                        <div class="mobel-card-divider"></div>
                    </div>

                    <div class="mobel-auth-form">
                        {{ $slot }}
                    </div>
                </div>

                <div class="mobel-auth-footer">
                    <strong>MOBEL</strong> Muebles &amp; Espacios &bull; Acceso Seguro
                </div>
            </main>
        </div>
        @fluxScripts
    </body>
</html>

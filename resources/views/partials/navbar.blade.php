{{-- Barra superior (Topbar) --}}
<div class="topbar py-1">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-medium">Grifería de Alta Calidad</span>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('about') }}">Nosotros</a>
            <span class="opacity-50">|</span>
            <a href="{{ route('contact') }}">Contacto</a>
            @if (!empty($siteSettings?->phone))
                <span class="opacity-50 d-none d-sm-inline">|</span>
                <a href="tel:{{ preg_replace('/\D/', '', $siteSettings->phone) }}" class="d-none d-sm-inline">
                    <i class="bi bi-telephone me-1"></i>{{ $siteSettings->phone }}
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Barra principal --}}
<nav class="navbar navbar-expand-lg bg-white border-bottom main-navbar sticky-top shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            @if (!empty($siteSettings?->logo))
                <img src="{{ Storage::url($siteSettings->logo) }}" alt="{{ $siteSettings->site_name ?? 'Grifería Viena' }}" height="44" style="object-fit: contain;">
            @else
                <span class="fw-bold fs-4 text-dark border border-dark px-2 py-1 lh-1">VIENA</span>
            @endif
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active fw-semibold' : '' }}" href="{{ route('catalog.index') }}">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-semibold' : '' }}" href="{{ route('contact') }}">Contacto</a>
                </li>
            </ul>

            <form class="d-flex" role="search" action="{{ route('catalog.index') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input class="form-control border-secondary-subtle" type="search" name="q" value="{{ request('q') }}" placeholder="¿Qué estás buscando?" aria-label="Buscar">
                    <button class="btn btn-viena" type="submit" aria-label="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</nav>
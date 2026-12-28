@extends('layouts.app')

@section('title', ($settings->site_name ?? 'Grifería Viena') . ' | Inicio')

@section('content')
    {{-- 1. Banner Carrusel --}}
    @php
        $banners = !empty($settings?->home_banners) ? array_values($settings->home_banners) : [];
        if (empty($banners) && !empty($settings?->home_banner)) {
            $banners = [$settings->home_banner];
        }
    @endphp

    @if (count($banners) > 0)
        <div id="homeHeroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach ($banners as $index => $banner)
                    <button type="button"
                            data-bs-target="#homeHeroCarousel"
                            data-bs-slide-to="{{ $index }}"
                            class="{{ $index === 0 ? 'active' : '' }}"
                            aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-label="Banner {{ $index + 1 }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner">
                @foreach ($banners as $index => $banner)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ Storage::url($banner) }}" class="d-block w-100" alt="Banner {{ $index + 1 }} - {{ $settings->site_name ?? 'Grifería Viena' }}">
                    </div>
                @endforeach
            </div>

            @if (count($banners) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#homeHeroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            @endif
        </div>
    @else
        <section class="bg-viena text-white py-5 text-center">
            <div class="container py-5">
                <h1 class="display-5 fw-bold mb-3">{{ $settings->site_name ?? 'Grifería Viena' }}</h1>
                <p class="lead opacity-75 mb-4">Grifería de alta calidad para cocina, baño, duchas y accesorios.</p>
                <a href="{{ route('contact') }}" class="btn btn-light text-viena fw-semibold px-4">Solicitar cotización</a>
            </div>
        </section>
    @endif

    {{-- 2. Categorías (mosaico asimétrico) --}}
    <section class="container py-5">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="badge bg-viena p-2"><i class="bi bi-grid-fill"></i></span>
            <h2 class="fw-bold text-viena mb-0 fs-3">Categorías</h2>
        </div>

        @if ($categories->isNotEmpty())
            <div class="row g-3">
                @foreach ($categories->take(5) as $index => $category)
                    @if ($index === 0)
                        <div class="col-lg-5">
                            <a href="{{ route('catalog.index', ['categoria' => $category->slug]) }}" class="category-tile text-decoration-none" style="min-height: 436px;">
                                @if ($category->image)
                                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}">
                                @endif
                                <div class="category-tile-overlay">
                                    <h3 class="text-white fw-bold mb-0">{{ strtoupper($category->name) }}</h3>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-7">
                            <div class="row g-3 h-100">
                    @else
                                <div class="col-6">
                                    <a href="{{ route('catalog.index', ['categoria' => $category->slug]) }}" class="category-tile text-decoration-none">
                                        @if ($category->image)
                                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}">
                                        @endif
                                        <div class="category-tile-overlay">
                                            <h5 class="text-white fw-bold mb-0">{{ strtoupper($category->name) }}</h5>
                                        </div>
                                    </a>
                                </div>
                    @endif
                @endforeach
                @if ($categories->isNotEmpty())
                            </div>
                        </div>
                @endif
            </div>
        @else
            <p class="text-muted">Aún no hay categorías activas cargadas en <code>/admin</code>.</p>
        @endif
    </section>

    {{-- 3. Productos destacados (4 columnas) --}}
    <section class="bg-light py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-viena p-2"><i class="bi bi-star-fill"></i></span>
                    <div>
                        <h2 class="fw-bold text-viena mb-0 fs-3">Destacados</h2>
                        <small class="text-muted">Lo mejor en {{ $settings->site_name ?? 'Grifería Viena' }}</small>
                    </div>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-viena fw-semibold text-decoration-none">
                    Ver todos los productos <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($featuredProducts as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('catalog.show', $product->slug) }}" class="text-decoration-none">
                            <div class="card h-100 product-card bg-white">
                                @if ($product->image)
                                    <img src="{{ Storage::url($product->image) }}" class="product-card-img w-100" alt="{{ $product->name }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center product-card-img">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <small class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem;">
                                        {{ $product->brand?->name ?? $product->category?->name ?? 'VIENA' }}
                                    </small>
                                    <h6 class="fw-semibold text-dark mt-1 mb-2">{{ $product->name }}</h6>
                                    <small class="text-secondary mt-auto">SKU: {{ $product->sku }}</small>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-muted">Marca productos como destacados en <code>/admin</code> para mostrarlos aquí.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
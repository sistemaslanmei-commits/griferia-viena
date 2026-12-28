@extends('layouts.app')

@section('title', 'Catálogo | ' . ($siteSettings->site_name ?? 'Grifería Viena'))

@section('content')
    <section class="bg-viena text-white py-4">
        <div class="container">
            <h1 class="h2 fw-bold mb-1">Catálogo de Productos</h1>
            <p class="mb-0 small opacity-75">Explora nuestras líneas de grifería, duchas y accesorios.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            {{-- Columna de filtros --}}
            <aside class="col-lg-3">
                <form action="{{ route('catalog.index') }}" method="GET" class="card border-0 shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-viena mb-0">Filtros</h6>
                        @if (request()->hasAny(['q', 'categoria', 'marca']))
                            <a href="{{ route('catalog.index') }}" class="small text-decoration-none text-danger">Limpiar</a>
                        @endif
                    </div>

                    {{-- Buscador --}}
                    <div class="mb-3">
                        <label for="catalog-search" class="form-label small fw-semibold">Buscar</label>
                        <input
                            id="catalog-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control form-control-sm"
                            placeholder="Nombre o SKU..."
                        >
                    </div>

                    {{-- Categorías --}}
                    <div class="mb-3">
                        <label for="catalog-category" class="form-label small fw-semibold">Categoría</label>
                        <select id="catalog-category" name="categoria" class="form-select form-select-sm">
                            <option value="">Todas las categorías</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(request('categoria') === $category->slug)>
                                    {{ $category->name }}
                                </option>
                                @foreach ($category->children as $child)
                                    <option value="{{ $child->slug }}" @selected(request('categoria') === $child->slug)>
                                        — {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    {{-- Marcas --}}
                    <div class="mb-3">
                        <label for="catalog-brand" class="form-label small fw-semibold">Marca</label>
                        <select id="catalog-brand" name="marca" class="form-select form-select-sm">
                            <option value="">Todas las marcas</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->slug }}" @selected(request('marca') === $brand->slug)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-viena btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i> Aplicar filtros
                    </button>
                </form>
            </aside>

            {{-- Listado de productos --}}
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-muted">
                        Mostrando {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} de {{ $products->total() }} productos
                    </span>
                </div>

                <div class="row g-4">
                    @forelse ($products as $product)
                        <div class="col-6 col-md-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <a href="{{ route('catalog.show', $product->slug) }}" class="text-decoration-none">
                                    @if ($product->image)
                                        <img
                                            src="{{ Storage::url($product->image) }}"
                                            class="card-img-top"
                                            alt="{{ $product->name }}"
                                            style="height: 210px; object-fit: cover;"
                                        >
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 210px;">
                                            <i class="bi bi-image fs-1 text-secondary"></i>
                                        </div>
                                    @endif
                                </a>

                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted text-uppercase">{{ $product->brand?->name ?? $product->category?->name }}</small>
                                    <h6 class="fw-bold mt-1 mb-1">
                                        <a href="{{ route('catalog.show', $product->slug) }}" class="text-dark text-decoration-none">
                                            {{ $product->name }}
                                        </a>
                                    </h6>
                                    <small class="text-secondary mb-3">SKU: {{ $product->sku }}</small>

                                    <a href="{{ route('catalog.show', $product->slug) }}" class="btn btn-outline-dark btn-sm mt-auto">
                                        Ver ficha técnica
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border text-center py-5">
                                <i class="bi bi-search fs-2 text-muted d-block mb-2"></i>
                                <p class="mb-2 fw-semibold">No encontramos productos con esos filtros.</p>
                                <a href="{{ route('catalog.index') }}" class="btn btn-viena btn-sm">Ver todo el catálogo</a>
                            </div>
                        </div>
                    @endforelse
                </div>

                @if ($products->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
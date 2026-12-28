@extends('layouts.app')

@section('title', $product->name . ' | ' . ($siteSettings->site_name ?? 'Grifería Viena'))
@section('meta_description', $product->short_description ?? ($product->name . ' - SKU ' . $product->sku))

@section('content')
    <section class="bg-light border-bottom py-2">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-viena">Inicio</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-decoration-none text-viena">Catálogo</a></li>
                    @if ($product->category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('catalog.index', ['categoria' => $product->category->slug]) }}" class="text-decoration-none text-viena">
                                {{ $product->category->name }}
                            </a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-5">
            {{-- Galería de imágenes --}}
            <div class="col-lg-6">
                @php
                    $gallery = collect([$product->image])
                        ->merge($product->images ?? [])
                        ->filter()
                        ->unique()
                        ->values();
                @endphp

                @if ($gallery->isNotEmpty())
                    <div class="border rounded bg-white p-2 mb-3 text-center">
                        <img
                            id="mainProductImage"
                            src="{{ Storage::url($gallery->first()) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid rounded"
                            style="max-height: 440px; object-fit: contain;"
                        >
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach ($gallery as $img)
                                <button
                                    type="button"
                                    class="btn p-1 border rounded bg-white gallery-thumb"
                                    data-src="{{ Storage::url($img) }}"
                                >
                                    <img src="{{ Storage::url($img) }}" alt="{{ $product->name }}" style="width: 72px; height: 72px; object-fit: cover;" class="rounded">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="border rounded bg-light d-flex align-items-center justify-content-center" style="height: 380px;">
                        <i class="bi bi-image fs-1 text-secondary"></i>
                    </div>
                @endif
            </div>

            {{-- Información del producto --}}
            <div class="col-lg-6">
                @if ($product->brand)
                    <span class="badge bg-viena mb-2">{{ $product->brand->name }}</span>
                @endif
                <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>
                <p class="text-muted small mb-3">
                    SKU: <strong class="text-dark">{{ $product->sku }}</strong>
                    @if ($product->category)
                        <span class="mx-2">|</span>
                        Categoría: <strong class="text-dark">{{ $product->category->name }}</strong>
                    @endif
                </p>

                @if ($product->short_description)
                    <p class="lead fs-6 mb-4">{{ $product->short_description }}</p>
                @endif

                <div class="d-flex flex-wrap gap-2 mb-4">
                    @if ($product->datasheet)
                        <a href="{{ Storage::url($product->datasheet) }}" target="_blank" rel="noopener" class="btn btn-viena">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Descargar ficha técnica (PDF)
                        </a>
                    @endif
                    <a href="{{ route('contact') }}" class="btn btn-outline-dark">
                        <i class="bi bi-envelope me-1"></i> Consultar / Cotizar
                    </a>
                </div>

                @if ($product->description)
                    <div class="border-top pt-4 mb-4">
                        <h5 class="fw-bold text-viena mb-2">Descripción</h5>
                        <div class="text-secondary">{!! nl2br(e($product->description)) !!}</div>
                    </div>
                @endif

                @if (!empty($product->technical_specifications))
                    <div class="border-top pt-4">
                        <h5 class="fw-bold text-viena mb-3">Especificaciones técnicas</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <tbody>
                                    @foreach ($product->technical_specifications as $specKey => $specValue)
                                        <tr>
                                            <th class="w-50 text-dark">
                                                {{ is_array($specValue) ? ($specValue['label'] ?? $specValue['key'] ?? $specKey) : $specKey }}
                                            </th>
                                            <td class="text-secondary">
                                                {{ is_array($specValue) ? ($specValue['value'] ?? '') : $specValue }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Productos relacionados --}}
        @if ($relatedProducts->isNotEmpty())
            <hr class="my-5">
            <h3 class="h4 fw-bold text-viena mb-4">Productos relacionados</h3>
            <div class="row g-4">
                @foreach ($relatedProducts as $related)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <a href="{{ route('catalog.show', $related->slug) }}">
                                @if ($related->image)
                                    <img src="{{ Storage::url($related->image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 180px;">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                    </div>
                                @endif
                            </a>
                            <div class="card-body">
                                <small class="text-muted">{{ $related->brand?->name }}</small>
                                <h6 class="fw-bold mt-1 mb-0">
                                    <a href="{{ route('catalog.show', $related->slug) }}" class="text-dark text-decoration-none">
                                        {{ $related->name }}
                                    </a>
                                </h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.gallery-thumb').forEach(btn => {
            btn.addEventListener('click', () => {
                const main = document.getElementById('mainProductImage');
                if (main) main.src = btn.dataset.src;
            });
        });
    </script>
@endpush
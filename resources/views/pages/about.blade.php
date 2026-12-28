@extends('layouts.app')

@section('title', 'Nosotros | ' . ($settings->site_name ?? 'Grifería Viena'))

@section('content')
    <section class="bg-viena text-white py-5">
        <div class="container">
            <h1 class="fw-bold">Nosotros</h1>
            <p class="mb-0 opacity-75">Conoce la trayectoria y compromiso de {{ $settings->site_name ?? 'Grifería Viena' }}.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <h2 class="fw-bold text-viena mb-3">Especialistas en grifería de alta calidad</h2>
                <p>
                    En {{ $settings->site_name ?? 'Grifería Viena' }} ofrecemos soluciones confiables y estéticas para hogares,
                    edificios y proyectos comerciales, combinando materiales resistentes con asesoría personalizada.
                </p>
            </div>
            <div class="col-lg-5">
                @if (!empty($settings?->about_banner))
                    <img src="{{ Storage::url($settings->about_banner) }}" alt="Nosotros" class="img-fluid rounded shadow-sm">
                @endif
            </div>
        </div>

        @if ($services->isNotEmpty())
            <hr class="my-5">
            <h3 class="fw-bold text-viena mb-4">Nuestros servicios</h3>
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-bold text-viena">{{ $service->name }}</h5>
                                <p class="text-muted small mb-0">{{ $service->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
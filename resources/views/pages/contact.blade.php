@extends('layouts.app')

@section('title', 'Contacto | ' . ($settings->site_name ?? 'Grifería Viena'))

@section('content')
    <section class="bg-viena text-white py-5">
        <div class="container">
            <h1 class="fw-bold">Contacto</h1>
            <p class="mb-0 opacity-75">Envíanos tu consulta o solicita una cotización personalizada.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-5">
            <div class="col-lg-5">
                <h3 class="fw-bold text-viena mb-3">Datos de atención</h3>
                <ul class="list-unstyled">
                    @if (!empty($settings?->address))
                        <li class="mb-3"><i class="bi bi-geo-alt-fill text-viena me-2"></i>{{ $settings->address }}</li>
                    @endif
                    @if (!empty($settings?->phone))
                        <li class="mb-3"><i class="bi bi-telephone-fill text-viena me-2"></i>{{ $settings->phone }}</li>
                    @endif
                    @if (!empty($settings?->whatsapp))
                        <li class="mb-3"><i class="bi bi-whatsapp text-success me-2"></i>{{ $settings->whatsapp }}</li>
                    @endif
                    @if (!empty($settings?->email))
                        <li class="mb-3"><i class="bi bi-envelope-fill text-viena me-2"></i>{{ $settings->email }}</li>
                    @endif
                </ul>
            </div>
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h4 class="fw-bold text-viena mb-3">Formulario de contacto</h4>
                    <p class="text-muted small mb-0">
                        *(La lógica de envío y almacenamiento en <code>contact_messages</code> se conectará en los próximos días).*
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
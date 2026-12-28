<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings->site_name ?? 'Grifería Viena') . ' | Grifería de Alta Calidad')</title>
    <meta name="description" content="@yield('meta_description', 'Grifería Viena - Grifería de alta calidad para cocina, baño, duchas y accesorios.')">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --viena-primary: #640202;
            --viena-primary-dark: #470000;
            --viena-black: #111111;
            --viena-light: #f8f9fa;
            --viena-border: #e5e7eb;
        }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #1f2937;
            background-color: #ffffff;
        }
        .bg-viena { background-color: var(--viena-primary) !important; }
        .text-viena { color: var(--viena-primary) !important; }
        .btn-viena {
            background-color: var(--viena-primary);
            color: #ffffff;
            border: none;
        }
        .btn-viena:hover {
            background-color: var(--viena-primary-dark);
            color: #ffffff;
        }
        .topbar {
            background-color: var(--viena-primary);
            color: #ffffff;
            font-size: 0.85rem;
        }
        .topbar a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
        }
        .topbar a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .main-navbar .nav-link {
            color: var(--viena-black);
            font-weight: 500;
        }
        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: var(--viena-primary);
        }
        .hero-carousel img {
            height: 720px;
            object-fit: cover;
        }
        @media (max-width: 767.98px) {
            .hero-carousel img {
                height: 480px;
            }
        }
        .category-tile {
            position: relative;
            overflow: hidden;
            border-radius: 0.75rem;
            display: block;
            height: 100%;
            min-height: 210px;
            background-color: #e9ecef;
        }
        .category-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .category-tile:hover img {
            transform: scale(1.05);
        }
        .category-tile-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(17, 17, 17, 0.72), rgba(17, 17, 17, 0.08));
            display: flex;
            align-items: flex-end;
            padding: 1.25rem;
        }
        .product-card {
            border: 1px solid var(--viena-border);
            border-radius: 0.5rem;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .product-card:hover {
            box-shadow: 0 0.5rem 1.25rem rgba(17, 17, 17, 0.08);
            transform: translateY(-2px);
        }
        .product-card-img {
            height: 220px;
            object-fit: cover;
            border-top-left-radius: 0.5rem;
            border-top-right-radius: 0.5rem;
        }
        .floating-actions {
            position: fixed;
            right: 1.25rem;
            bottom: 1.25rem;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        .floating-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            color: #fff;
            text-decoration: none;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    @include('partials.navbar')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- Botones flotantes (Volver arriba + WhatsApp) --}}
    <div class="floating-actions">
        <a href="#" class="floating-btn bg-dark" aria-label="Volver arriba" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">
            <i class="bi bi-arrow-up fs-5"></i>
        </a>
        @if (!empty($siteSettings?->whatsapp))
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings->whatsapp) }}"
               target="_blank" rel="noopener"
               class="floating-btn"
               style="background-color: #25d366;"
               aria-label="WhatsApp">
                <i class="bi bi-whatsapp fs-4"></i>
            </a>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
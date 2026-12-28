<footer class="bg-viena text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                @if (!empty($siteSettings?->logo))
                    <div class="bg-white d-inline-block p-2 rounded mb-3">
                        <img src="{{ Storage::url($siteSettings->logo) }}" alt="{{ $siteSettings->site_name ?? 'Grifería Viena' }}" height="38">
                    </div>
                @else
                    <h4 class="fw-bold mb-3">{{ $siteSettings->site_name ?? 'Grifería Viena' }}</h4>
                @endif
                <ul class="list-unstyled small mb-0 opacity-90">
                    @if (!empty($siteSettings?->email))
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>{{ $siteSettings->email }}</li>
                    @endif
                    @if (!empty($siteSettings?->whatsapp))
                        <li class="mb-2"><i class="bi bi-whatsapp me-2"></i>{{ $siteSettings->whatsapp }}</li>
                    @endif
                    @if (!empty($siteSettings?->phone))
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>{{ $siteSettings->phone }}</li>
                    @endif
                    @if (!empty($siteSettings?->address))
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>{{ $siteSettings->address }}</li>
                    @endif
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h6 class="fw-bold mb-3">Acerca de Viena</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none opacity-75">Inicio</a></li>
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none opacity-75">Nosotros</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white text-decoration-none opacity-75">Contacto</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h6 class="fw-bold mb-3">Síguenos</h6>
                <div class="d-flex gap-2">
                    @if (!empty($siteSettings?->facebook_url))
                        <a href="{{ $siteSettings->facebook_url }}" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-circle text-viena" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if (!empty($siteSettings?->instagram_url))
                        <a href="{{ $siteSettings->instagram_url }}" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-circle text-viena" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if (!empty($siteSettings?->youtube_url))
                        <a href="{{ $siteSettings->youtube_url }}" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-circle text-viena" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif
                    @if (!empty($siteSettings?->tiktok_url))
                        <a href="{{ $siteSettings->tiktok_url }}" target="_blank" rel="noopener" class="btn btn-light btn-sm rounded-circle text-viena" aria-label="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <hr class="border-light opacity-25 my-4">
        <div class="text-center small opacity-75">
            &copy; {{ date('Y') }} {{ $siteSettings->site_name ?? 'Grifería Viena' }}. Todos los derechos reservados.
        </div>
    </div>
</footer>
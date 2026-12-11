<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', setting('site_name'))</title>
  <meta name="description" content="@yield('description', setting('footer_desc'))">
  <meta name="keywords" content="@yield('keywords', 'furnitur rotan, rattan furniture, kursi rotan, meja rotan, lemari rotan, Cirebon, Plumbon')">
  <meta name="author" content="{{ setting('site_name') }}">
  <meta name="theme-color" content="#1F3B2C">
  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title', setting('site_name'))">
  <meta property="og:description" content="@yield('description', setting('footer_desc'))">
  <meta property="og:image" content="{{ site_image('home_hero_image') }}">
  <meta property="og:locale" content="id_ID">
  <link rel="icon" type="image/png" href="{{ site_image('favicon') }}">
  <link rel="apple-touch-icon" href="{{ site_image('favicon') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..600&family=Manrope:wght@300..800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('template/assets/css/style.css') }}" rel="stylesheet">

  <script>document.documentElement.classList.add('js');</script>
  @stack('styles')
</head>
<body>

  <a class="skip-link" href="#konten">Lewati ke konten utama</a>

  <nav class="navbar navbar-expand-lg navbar-light sticky-top" id="mainNav" aria-label="Navigasi utama">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}" aria-label="{{ setting('site_name') }} — kembali ke beranda">
        <img src="{{ site_image('logo') }}" alt="Logo {{ setting('site_name') }}" class="navbar-logo" width="480" height="318" fetchpriority="high">
        <span class="navbar-brand-text">{{ setting('site_name') }}</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Buka menu navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}" @if(request()->routeIs('katalog')) aria-current="page" @endif>Katalog</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('sejarah') ? 'active' : '' }}" href="{{ route('sejarah') }}" @if(request()->routeIs('sejarah')) aria-current="page" @endif>Sejarah</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}" @if(request()->routeIs('tentang')) aria-current="page" @endif>Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('alamat') ? 'active' : '' }}" href="{{ route('alamat') }}" @if(request()->routeIs('alamat')) aria-current="page" @endif>Alamat</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 nav-cta-wrap">
          <a class="btn btn-brand btn-nav d-none d-lg-inline-flex" href="{{ request()->routeIs('alamat') ? route('katalog') : route('alamat') }}">
            {{ request()->routeIs('alamat') ? 'Lihat Katalog' : 'Hubungi Kami' }} <i class="bi bi-arrow-right ms-2"></i>
          </a>
          <a class="btn btn-wa btn-nav w-100 d-lg-none" href="{{ wa_link() }}" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
          </a>
        </div>
      </div>
    </div>
  </nav>

  <main id="konten">
    @yield('content')
  </main>

  <footer class="footer">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <div class="footer-brand-card">
            <img src="{{ site_image('logo') }}" alt="Logo {{ setting('site_name') }}" class="footer-logo" width="480" height="318" loading="lazy">
          </div>
          <p class="footer-desc">
            {{ setting('footer_desc') }}
          </p>
          <div class="footer-contact-mini">
            <a href="{{ wa_link() }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ setting('site_name') }}"><i class="bi bi-whatsapp"></i></a>
            <a href="tel:{{ setting('contact_phone_link') }}" aria-label="Telepon {{ setting('site_name') }}"><i class="bi bi-telephone"></i></a>
            <a href="mailto:{{ setting('contact_email') }}" aria-label="Email {{ setting('site_name') }}"><i class="bi bi-envelope"></i></a>
            @if(setting('social_instagram'))
              <a href="{{ setting('social_instagram') }}" target="_blank" rel="noopener" aria-label="Instagram {{ setting('site_name') }}"><i class="bi bi-instagram"></i></a>
            @endif
            @if(setting('social_tiktok'))
              <a href="{{ setting('social_tiktok') }}" target="_blank" rel="noopener" aria-label="TikTok {{ setting('site_name') }}"><i class="bi bi-tiktok"></i></a>
            @endif
          </div>
        </div>

        <div class="col-6 col-lg-2">
          <h3>Menu</h3>
          <ul class="list-unstyled footer-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('katalog') }}">Katalog</a></li>
            <li><a href="{{ route('sejarah') }}">Sejarah</a></li>
            <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
            <li><a href="{{ route('alamat') }}">Alamat</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-2">
          <h3>Katalog</h3>
          <ul class="list-unstyled footer-links">
            @foreach(\App\Models\Category::orderBy('urutan')->get() as $footerCategory)
              <li><a href="{{ route('katalog') }}?kategori={{ $footerCategory->slug }}">{{ $footerCategory->nama }} Rotan</a></li>
            @endforeach
            <li><a href="{{ route('katalog') }}">Lihat Semua</a></li>
          </ul>
        </div>

        <div class="col-lg-4">
          <h3>Hubungi Kami</h3>
          <ul class="list-unstyled footer-contact">
            <li><i class="bi bi-geo-alt"></i><span>{!! nl2br(e(setting('contact_address'))) !!}</span></li>
            <li><i class="bi bi-telephone"></i><a href="tel:{{ setting('contact_phone_link') }}">{{ setting('contact_phone_display') }}</a></li>
            <li><i class="bi bi-whatsapp"></i><a href="{{ wa_link() }}" target="_blank" rel="noopener">{{ setting('contact_phone_display') }}</a></li>
            <li><i class="bi bi-envelope"></i><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>
            @if(setting('social_instagram'))
              <li><i class="bi bi-instagram"></i><a href="{{ setting('social_instagram') }}" target="_blank" rel="noopener">@ethnicrattanfurniture</a></li>
            @endif
            @if(setting('social_tiktok'))
              <li><i class="bi bi-tiktok"></i><a href="{{ setting('social_tiktok') }}" target="_blank" rel="noopener">@ethnicrattanfurniture</a></li>
            @endif
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p class="mb-0">© <span id="year">{{ date('Y') }}</span> {{ setting('site_name') }}. Seluruh hak cipta dilindungi.</p>
        <p class="mb-0 footer-made">{{ setting('footer_made') }}</p>
      </div>
    </div>
  </footer>

  <div class="floating-actions">
    <button type="button" class="back-to-top" id="backToTop" aria-label="Kembali ke atas halaman" title="Kembali ke atas">
      <i class="bi bi-arrow-up"></i>
    </button>
    <a class="wa-float" href="{{ wa_link() }}" target="_blank" rel="noopener" aria-label="Chat customer service via WhatsApp">
      <span class="wa-label">{{ setting('wa_float_text') }}</span>
      <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
  </div>

  @stack('modals')

  <script>
    window.ETHNIC_WA = @json(wa_number());
    window.ETHNIC_CATEGORIES = @json(\App\Models\Category::orderBy('urutan')->pluck('slug')->all());
  </script>
  @stack('config')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('template/assets/js/main.js') }}"></script>
  @stack('scripts')
</body>
</html>

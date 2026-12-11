@extends('site.layout')

@section('title', 'Katalog Furnitur Rotan — ' . setting('site_name'))
@section('description', setting('katalog_hero_lead'))

@push('config')
<script>window.ETHNIC_PRODUCTS = @json($catalogProducts);</script>
@endpush

@section('content')
<header class="page-hero page-hero--katalog">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Katalog</li>
      </ol>
    </nav>
    <p class="eyebrow eyebrow-light">{{ setting('katalog_hero_eyebrow') }}</p>
    <h1 class="page-hero-title">{!! setting('katalog_hero_title') !!}</h1>
    <p class="page-hero-lead">
      {{ setting('katalog_hero_lead') }}
    </p>
  </div>
</header>

<section class="section section-catalog section-catalog-page" id="katalog">
  <div class="container">
    <div class="catalog-toolbar">
      <div class="search-box">
        <i class="bi bi-search" aria-hidden="true"></i>
        <label class="visually-hidden" for="productSearch">Cari produk</label>
        <input type="search" id="productSearch" class="form-control" placeholder="{{ setting('katalog_search_placeholder') }}" autocomplete="off">
        <button type="button" class="search-clear" id="clearSearch" aria-label="Hapus pencarian" hidden>
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <div class="filter-chips" id="categoryFilters" role="group" aria-label="Filter kategori produk">
        <button type="button" class="filter-chip active" data-category="all" aria-pressed="true">Semua</button>
        @foreach($categories as $category)
          <button type="button" class="filter-chip" data-category="{{ $category->slug }}" aria-pressed="false">{{ $category->nama }}</button>
        @endforeach
      </div>
    </div>

    <div class="catalog-meta">
      <p id="resultCount" class="mb-0" aria-live="polite">Menampilkan produk…</p>
      <span class="catalog-hint d-none d-md-inline"><i class="bi bi-cursor me-1"></i>Klik produk untuk melihat detail</span>
    </div>

    <div class="row g-4" id="productGrid"></div>

    <div id="catalogEmpty" class="empty-state d-none">
      <span class="empty-icon"><i class="bi bi-search"></i></span>
      <h3>Produk tidak ditemukan</h3>
      <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
      <button type="button" class="btn btn-outline-brand" id="resetFilters">
        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Pencarian
      </button>
    </div>

    <nav class="catalog-pagination" aria-label="Navigasi halaman katalog">
      <ul class="pagination" id="pagination"></ul>
    </nav>

    <noscript>
      <div class="alert alert-warning mt-4">Aktifkan JavaScript untuk menjelajahi katalog produk kami, atau hubungi kami via WhatsApp untuk melihat koleksi lengkap.</div>
    </noscript>

    <div class="custom-order-box reveal">
      <div class="custom-order-icon"><i class="bi bi-rulers"></i></div>
      <div class="custom-order-copy">
        <h2>{{ setting('katalog_custom_title') }}</h2>
        <p>{{ setting('katalog_custom_text') }}</p>
      </div>
      <a class="btn btn-brand" href="{{ wa_link('Halo ' . setting('site_name') . ', saya ingin konsultasi furnitur rotan custom.') }}" target="_blank" rel="noopener">
        <i class="bi bi-whatsapp me-2"></i>{{ setting('katalog_custom_button') }}
      </a>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-card reveal">
      <div class="cta-copy">
        <p class="eyebrow eyebrow-light">{{ setting('katalog_cta_eyebrow') }}</p>
        <h2>{!! setting('katalog_cta_title') !!}</h2>
        <p>{{ setting('katalog_cta_text') }}</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-accent btn-lg" href="{{ wa_link('Halo ' . setting('site_name') . ', saya ingin dibantu memilih furnitur rotan.') }}" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2"></i>{{ setting('katalog_cta_button_1_text') }}
        </a>
        <a class="btn btn-outline-light btn-lg" href="{{ route('alamat') }}">
          <i class="bi bi-geo-alt me-2"></i>{{ setting('katalog_cta_button_2_text') }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

@push('modals')
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <button type="button" class="btn-close modal-close" data-bs-dismiss="modal" aria-label="Tutup detail produk"></button>
      <div class="modal-body p-0">
        <div class="row g-0">
          <div class="col-md-6">
            <div class="modal-product-image">
              <img id="modalImage" src="{{ site_image('home_hero_image') }}" alt="" width="1200" height="900">
              <span class="product-badge" id="modalCategory"></span>
            </div>
          </div>
          <div class="col-md-6">
            <div class="modal-product-body">
              <p class="product-cat mb-1">Ethnic Rattan Collection</p>
              <h2 id="productModalTitle" class="modal-product-title">Nama Produk</h2>
              <p class="modal-product-desc" id="modalDesc"></p>
              <ul class="modal-specs list-unstyled" id="modalSpecs"></ul>
              <p class="modal-price-note">
                <i class="bi bi-info-circle me-1"></i>Harga menyesuaikan ukuran, model, dan finishing. Hubungi kami untuk penawaran terbaik.
              </p>
              <a class="btn btn-wa w-100" id="modalWa" href="#" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp me-2"></i>Tanya Harga via WhatsApp
              </a>
              <a class="btn btn-outline-brand w-100 mt-2" href="{{ route('alamat') }}">
                Konsultasi di Workshop
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endpush

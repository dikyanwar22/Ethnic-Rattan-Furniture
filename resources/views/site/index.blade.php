@extends('site.layout')

@section('title', setting('site_name') . ' — Furnitur Rotan Handmade Cirebon')
@section('description', setting('footer_desc'))

@section('content')
<header class="hero">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6">
        <p class="eyebrow reveal">{{ setting('home_hero_eyebrow') }}</p>
        <h1 class="hero-title reveal" style="--delay:.08s">
          {!! setting('home_hero_title') !!}
        </h1>
        <p class="hero-lead reveal" style="--delay:.16s">
          {{ setting('home_hero_lead') }}
        </p>
        <div class="hero-actions reveal" style="--delay:.24s">
          <a class="btn btn-brand btn-lg" href="{{ route('katalog') }}">
            Jelajahi Katalog <i class="bi bi-arrow-right ms-2"></i>
          </a>
          <a class="btn btn-outline-brand btn-lg" href="{{ wa_link('Halo ' . setting('site_name') . ', saya ingin konsultasi mengenai furnitur rotan.') }}" target="_blank" rel="noopener">
            <i class="bi bi-whatsapp me-2"></i>Konsultasi Gratis
          </a>
        </div>
        <ul class="hero-checks reveal" style="--delay:.32s">
          <li><i class="bi bi-check2-circle"></i> Rotan alami pilihan</li>
          <li><i class="bi bi-check2-circle"></i> Buatan tangan</li>
          <li><i class="bi bi-check2-circle"></i> Custom ukuran</li>
        </ul>
      </div>

      <div class="col-lg-6">
        <div class="hero-visual reveal" style="--delay:.2s">
          <div class="hero-image-wrap">
            <img src="{{ site_image('home_hero_image') }}" alt="Ruang tamu hangat dengan furnitur rotan alami" width="1200" height="675" fetchpriority="high">
            <div class="hero-badge">
              <span class="hero-badge-icon"><i class="bi bi-hand-thumbs-up"></i></span>
              <span>
                <strong>{{ setting('home_badge_title') }}</strong>
                <small>{{ setting('home_badge_text') }}</small>
              </span>
            </div>
          </div>
          <div class="hero-tag">
            <strong>{{ setting('home_tag_number') }}</strong>
            <span>{{ setting('home_tag_text') }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="hero-stats reveal" style="--delay:.36s">
      @for($i = 1; $i <= 3; $i++)
        <div class="hero-stat">
          <strong>{{ setting('home_stat_' . $i . '_title') }}</strong>
          <span>{{ setting('home_stat_' . $i . '_text') }}</span>
        </div>
      @endfor
    </div>
  </div>
</header>

<section class="home-features" aria-label="Keunggulan {{ setting('site_name') }}">
  <div class="container">
    <div class="row g-3 g-lg-4">
      @for($i = 1; $i <= 4; $i++)
        <div class="col-6 col-lg-3">
          <div class="feature-item">
            <span class="feature-icon"><i class="bi {{ setting('home_feature_' . $i . '_icon') }}"></i></span>
            <div>
              <h3>{{ setting('home_feature_' . $i . '_title') }}</h3>
              <p>{{ setting('home_feature_' . $i . '_text') }}</p>
            </div>
          </div>
        </div>
      @endfor
    </div>
  </div>
</section>

<section class="section section-collections">
  <div class="container">
    <div class="section-head">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('home_categories_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('home_categories_title') !!}</h2>
      </div>
      <p class="section-sub">
        {{ setting('home_categories_sub') }}
      </p>
    </div>

    <div class="row g-3 g-lg-4">
      @foreach($categories as $index => $category)
        <div class="col-6 col-lg-3">
          <a class="category-card reveal" @if($index > 0) style="--delay:{{ $index * 0.06 }}s" @endif href="{{ route('katalog') }}?kategori={{ $category->slug }}">
            <img src="{{ $category->image_url }}" alt="Koleksi {{ $category->nama }} rotan" width="1200" height="1500" loading="lazy">
            <span class="category-count">{{ $category->products_count }} Produk</span>
            <div class="category-info">
              <div>
                <h3>{{ $category->nama }}</h3>
                <p>{{ $category->deskripsi }}</p>
              </div>
              <span class="category-arrow"><i class="bi bi-arrow-up-right"></i></span>
            </div>
          </a>
        </div>
      @endforeach
    </div>

    <div class="text-center mt-4 mt-lg-5">
      <a class="btn btn-outline-brand" href="{{ route('katalog') }}">
        {{ setting('home_categories_button') }} <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>

<section class="section section-story">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-center">
      <div class="col-lg-6">
        <div class="about-media reveal">
          <img src="{{ site_image('home_story_image') }}" alt="Suasana ruang dengan nuansa furnitur rotan" class="about-main" width="1200" height="633" loading="lazy">
          <div class="about-stat">
            <strong>{{ setting('sejarah_stat_1_title') }}</strong>
            <span>Berawal dari tempat<br>kecil di Plumbon</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <p class="eyebrow reveal">{{ setting('home_story_eyebrow') }}</p>
        <h2 class="section-title reveal" style="--delay:.08s">{!! setting('home_story_title') !!}</h2>
        <p class="about-lead reveal" style="--delay:.14s">
          {{ setting('home_story_lead') }}
        </p>
        <div class="story-stats reveal" style="--delay:.2s">
          @for($i = 1; $i <= 3; $i++)
            <div class="story-stat">
              <strong>{{ setting('home_story_stat_' . $i . '_title') }}</strong>
              <span>{{ setting('home_story_stat_' . $i . '_text') }}</span>
            </div>
          @endfor
        </div>
        <div class="d-flex flex-wrap gap-2 reveal" style="--delay:.26s">
          <a class="btn btn-brand" href="{{ route('sejarah') }}">
            {{ setting('home_story_button_1_text') }} <i class="bi bi-arrow-right ms-2"></i>
          </a>
          <a class="btn btn-outline-brand" href="{{ route('tentang') }}">{{ setting('home_story_button_2_text') }}</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-values">
  <div class="container">
    <div class="section-head section-head-centered">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('home_values_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('home_values_title') !!}</h2>
      </div>
    </div>
    <div class="row g-4">
      @for($i = 1; $i <= 3; $i++)
        <div class="col-md-4">
          <article class="value-card reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.08 }}s" @endif>
            <span class="value-icon"><i class="bi {{ setting('home_value_' . $i . '_icon') }}"></i></span>
            <h3>{{ setting('home_value_' . $i . '_title') }}</h3>
            <p>{{ setting('home_value_' . $i . '_text') }}</p>
          </article>
        </div>
      @endfor
    </div>
    <div class="text-center mt-4 mt-lg-5 reveal">
      <a class="btn btn-outline-brand" href="{{ route('tentang') }}">
        {{ setting('home_values_button') }} <i class="bi bi-arrow-right ms-2"></i>
      </a>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-card reveal">
      <div class="cta-copy">
        <p class="eyebrow eyebrow-light">{{ setting('home_cta_eyebrow') }}</p>
        <h2>{!! setting('home_cta_title') !!}</h2>
        <p>{{ setting('home_cta_text') }}</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-accent btn-lg" href="{{ wa_link() }}" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2"></i>{{ setting('home_cta_button_1_text') }}
        </a>
        <a class="btn btn-outline-light btn-lg" href="{{ route('alamat') }}">
          <i class="bi bi-geo-alt me-2"></i>{{ setting('home_cta_button_2_text') }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

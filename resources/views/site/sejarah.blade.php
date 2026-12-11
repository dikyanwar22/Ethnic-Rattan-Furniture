@extends('site.layout')

@section('title', 'Sejarah Kami — ' . setting('site_name'))
@section('description', setting('sejarah_hero_lead'))

@section('content')
<header class="page-hero page-hero--sejarah">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Sejarah</li>
      </ol>
    </nav>
    <p class="eyebrow eyebrow-light">{{ setting('sejarah_hero_eyebrow') }}</p>
    <h1 class="page-hero-title">{!! setting('sejarah_hero_title') !!}</h1>
    <p class="page-hero-lead">
      {{ setting('sejarah_hero_lead') }}
    </p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-center">
      <div class="col-lg-5">
        <div class="history-media reveal">
          <img src="{{ site_image('sejarah_intro_image') }}" alt="Suasana ruang dengan furnitur rotan buatan tangan" width="1200" height="800" loading="lazy">
          <blockquote class="history-quote">
            <i class="bi bi-quote" aria-hidden="true"></i>
            <p>{{ setting('sejarah_quote') }}</p>
            <footer>— {{ setting('sejarah_quote_author') }}</footer>
          </blockquote>
        </div>
      </div>

      <div class="col-lg-7">
        <p class="eyebrow reveal">{{ setting('sejarah_intro_eyebrow') }}</p>
        <h2 class="section-title reveal" style="--delay:.08s">{!! setting('sejarah_intro_title') !!}</h2>
        <p class="about-lead reveal" style="--delay:.14s">
          {{ setting('sejarah_intro_lead') }}
        </p>
        <p class="about-text reveal" style="--delay:.18s">
          {{ setting('sejarah_intro_text') }}
        </p>
        <div class="story-stats reveal" style="--delay:.22s">
          @for($i = 1; $i <= 3; $i++)
            <div class="story-stat">
              <strong>{{ setting('sejarah_stat_' . $i . '_title') }}</strong>
              <span>{{ setting('sejarah_stat_' . $i . '_text') }}</span>
            </div>
          @endfor
        </div>
        <a class="btn btn-brand reveal" style="--delay:.26s" href="{{ route('katalog') }}">
          {{ setting('sejarah_intro_button') }} <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>

    <div class="history-panel reveal">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <p class="eyebrow eyebrow-light">{{ setting('sejarah_panel_eyebrow') }}</p>
          <h3 class="history-panel-title">{{ setting('sejarah_panel_title') }}</h3>
          <p class="history-panel-lead">
            {{ setting('sejarah_panel_lead') }}
          </p>
          <a class="btn btn-outline-light" href="{{ route('tentang') }}">
            {{ setting('sejarah_panel_button') }} <i class="bi bi-arrow-right ms-2"></i>
          </a>
        </div>
        <div class="col-lg-8">
          <div class="timeline">
            @for($i = 1; $i <= 5; $i++)
              <article class="timeline-item reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.06 }}s" @endif>
                <span class="timeline-year">{{ setting('timeline_' . $i . '_year') }}</span>
                <h3>{{ setting('timeline_' . $i . '_title') }}</h3>
                <p>{{ setting('timeline_' . $i . '_text') }}</p>
              </article>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-values">
  <div class="container">
    <div class="section-head section-head-centered">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('sejarah_values_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('sejarah_values_title') !!}</h2>
      </div>
      <p class="section-sub">{{ setting('sejarah_values_sub') }}</p>
    </div>

    <div class="row g-4">
      @for($i = 1; $i <= 3; $i++)
        <div class="col-md-4">
          <article class="value-card reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.08 }}s" @endif>
            <span class="value-icon"><i class="bi {{ setting('sejarah_value_' . $i . '_icon') }}"></i></span>
            <h3>{{ setting('sejarah_value_' . $i . '_title') }}</h3>
            <p>{{ setting('sejarah_value_' . $i . '_text') }}</p>
          </article>
        </div>
      @endfor
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-card reveal">
      <div class="cta-copy">
        <p class="eyebrow eyebrow-light">{{ setting('sejarah_cta_eyebrow') }}</p>
        <h2>{!! setting('sejarah_cta_title') !!}</h2>
        <p>{{ setting('sejarah_cta_text') }}</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-accent btn-lg" href="{{ wa_link() }}" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2"></i>{{ setting('sejarah_cta_button_1_text') }}
        </a>
        <a class="btn btn-outline-light btn-lg" href="{{ route('katalog') }}">
          <i class="bi bi-grid me-2"></i>{{ setting('sejarah_cta_button_2_text') }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

@extends('site.layout')

@section('title', 'Tentang Kami — ' . setting('site_name'))
@section('description', setting('tentang_hero_lead'))

@php
  $misiItems = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) setting('tentang_misi_items'))));
@endphp

@section('content')
<header class="page-hero page-hero--tentang">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
      </ol>
    </nav>
    <p class="eyebrow eyebrow-light">{{ setting('tentang_hero_eyebrow') }}</p>
    <h1 class="page-hero-title">{!! setting('tentang_hero_title') !!}</h1>
    <p class="page-hero-lead">
      {{ setting('tentang_hero_lead') }}
    </p>
  </div>
</header>

<section class="section section-about">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-center">
      <div class="col-lg-6">
        <div class="about-media reveal">
          <img src="{{ site_image('tentang_image_main') }}" alt="Suasana studio dan tempat furniture rotan" class="about-main" width="1200" height="800" loading="lazy">
          <img src="{{ site_image('tentang_image_small') }}" alt="Detail kursi rotan anyaman tangan" class="about-small" width="1200" height="1800" loading="lazy">
          <div class="about-stat">
            <strong>{{ setting('tentang_stat_number') }}</strong>
            <span>{!! nl2br(e(setting('tentang_stat_text'))) !!}</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <p class="eyebrow reveal">{{ setting('tentang_eyebrow') }}</p>
        <h2 class="section-title reveal" style="--delay:.08s">{!! setting('tentang_title') !!}</h2>
        <p class="about-lead reveal" style="--delay:.14s">
          {{ setting('tentang_lead') }}
        </p>
        <p class="about-text reveal" style="--delay:.18s">
          {{ setting('tentang_text') }}
        </p>

        <ul class="about-list reveal" style="--delay:.22s">
          @for($i = 1; $i <= 3; $i++)
            <li><i class="bi bi-check2-circle"></i><span>{{ setting('tentang_list_' . $i) }}</span></li>
          @endfor
        </ul>

        <a class="btn btn-brand reveal" style="--delay:.26s" href="{{ route('alamat') }}">
          {{ setting('tentang_button') }} <i class="bi bi-arrow-right ms-2"></i>
        </a>
      </div>
    </div>

    <div class="row g-4 value-row">
      @for($i = 1; $i <= 3; $i++)
        <div class="col-md-4">
          <article class="value-card reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.08 }}s" @endif>
            <span class="value-icon"><i class="bi {{ setting('tentang_value_' . $i . '_icon') }}"></i></span>
            <h3>{{ setting('tentang_value_' . $i . '_title') }}</h3>
            <p>{{ setting('tentang_value_' . $i . '_text') }}</p>
          </article>
        </div>
      @endfor
    </div>
  </div>
</section>

<section class="section section-vm">
  <div class="container">
    <div class="section-head">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('tentang_vm_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('tentang_vm_title') !!}</h2>
      </div>
      <p class="section-sub">
        {{ setting('tentang_vm_sub') }}
      </p>
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <article class="vm-card vm-card-dark reveal">
          <span class="vm-label">{{ setting('tentang_visi_label') }}</span>
          <h3>{{ setting('tentang_visi_title') }}</h3>
          <p>
            {{ setting('tentang_visi_text') }}
          </p>
        </article>
      </div>
      <div class="col-lg-7">
        <article class="vm-card reveal" style="--delay:.08s">
          <span class="vm-label">{{ setting('tentang_misi_label') }}</span>
          <h3>{{ setting('tentang_misi_title') }}</h3>
          <ul>
            @foreach($misiItems as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </div>
</section>

<section class="section section-process">
  <div class="container">
    <div class="section-head section-head-centered">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('tentang_process_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('tentang_process_title') !!}</h2>
      </div>
    </div>

    <div class="row g-4">
      @for($i = 1; $i <= 3; $i++)
        <div class="col-md-4">
          <article class="process-card reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.08 }}s" @endif>
            <span class="process-number">0{{ $i }}</span>
            <h3>{{ setting('tentang_process_' . $i . '_title') }}</h3>
            <p>{{ setting('tentang_process_' . $i . '_text') }}</p>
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
        <p class="eyebrow eyebrow-light">{{ setting('tentang_cta_eyebrow') }}</p>
        <h2>{!! setting('tentang_cta_title') !!}</h2>
        <p>{{ setting('tentang_cta_text') }}</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-accent btn-lg" href="{{ wa_link('Halo ' . setting('site_name') . ', saya ingin bertanya tentang furnitur rotan.') }}" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2"></i>{{ setting('tentang_cta_button_1_text') }}
        </a>
        <a class="btn btn-outline-light btn-lg" href="{{ route('alamat') }}">
          <i class="bi bi-geo-alt me-2"></i>{{ setting('tentang_cta_button_2_text') }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

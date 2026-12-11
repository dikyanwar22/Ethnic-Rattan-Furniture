@extends('site.layout')

@section('title', 'Alamat & Kontak — ' . setting('site_name'))
@section('description', setting('alamat_hero_lead'))

@section('content')
<header class="page-hero page-hero--alamat">
  <div class="container">
    <nav aria-label="Breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Alamat</li>
      </ol>
    </nav>
    <p class="eyebrow eyebrow-light">{{ setting('alamat_hero_eyebrow') }}</p>
    <h1 class="page-hero-title">{!! setting('alamat_hero_title') !!}</h1>
    <p class="page-hero-lead">
      {{ setting('alamat_hero_lead') }}
    </p>
  </div>
</header>

<section class="section section-contact" id="alamat">
  <div class="container">
    <div class="section-head">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('alamat_contact_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('alamat_contact_title') !!}</h2>
      </div>
      <p class="section-sub">
        {{ setting('alamat_contact_sub') }}
      </p>
    </div>

    <div class="row g-4 g-xl-5">
      <div class="col-lg-5">
        <div class="contact-stack">
          <a class="contact-card" href="{{ maps_url() }}" target="_blank" rel="noopener">
            <span class="contact-icon"><i class="bi bi-geo-alt"></i></span>
            <div>
              <h3>{{ setting('alamat_address_card_title') }}</h3>
              <p>{{ setting('contact_address') }}</p>
            </div>
            <i class="bi bi-arrow-up-right contact-arrow" aria-hidden="true"></i>
          </a>

          <a class="contact-card" href="tel:{{ setting('contact_phone_link') }}">
            <span class="contact-icon"><i class="bi bi-telephone"></i></span>
            <div>
              <h3>{{ setting('alamat_phone_card_title') }}</h3>
              <p>{{ setting('contact_phone_display') }}</p>
            </div>
            <i class="bi bi-arrow-up-right contact-arrow" aria-hidden="true"></i>
          </a>

          <a class="contact-card" href="{{ wa_link() }}" target="_blank" rel="noopener">
            <span class="contact-icon contact-icon-wa"><i class="bi bi-whatsapp"></i></span>
            <div>
              <h3>{{ setting('alamat_wa_card_title') }}</h3>
              <p>{{ setting('contact_phone_display') }}</p>
            </div>
            <i class="bi bi-arrow-up-right contact-arrow" aria-hidden="true"></i>
          </a>

          <a class="contact-card" href="mailto:{{ setting('contact_email') }}">
            <span class="contact-icon"><i class="bi bi-envelope"></i></span>
            <div>
              <h3>{{ setting('alamat_email_card_title') }}</h3>
              <p>{{ setting('contact_email') }}</p>
            </div>
            <i class="bi bi-arrow-up-right contact-arrow" aria-hidden="true"></i>
          </a>
        </div>

        <div class="hours-card">
          <span class="hours-icon"><i class="bi bi-clock"></i></span>
          <div>
            <strong>{{ setting('alamat_hours_title') }}</strong>
            <p>{{ setting('contact_hours_weekday') }}</p>
            <p class="mb-0">{{ setting('contact_hours_sunday') }}</p>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="inquiry-card">
          <h3>{{ setting('alamat_form_title') }}</h3>
          <p class="inquiry-sub">{{ setting('alamat_form_sub') }}</p>

          <form id="inquiryForm" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label" for="inquiryName">Nama</label>
                <input type="text" class="form-control" id="inquiryName" name="nama" placeholder="Nama lengkap" required autocomplete="name">
                <div class="invalid-feedback">Mohon isi nama Anda.</div>
              </div>
              <div class="col-sm-6">
                <label class="form-label" for="inquiryPhone">No. WhatsApp</label>
                <input type="tel" class="form-control" id="inquiryPhone" name="whatsapp" placeholder="08xxxxxxxxxx" pattern="[0-9+\-\s()]{8,20}" required autocomplete="tel">
                <div class="invalid-feedback">Mohon isi nomor WhatsApp yang valid.</div>
              </div>
              <div class="col-12">
                <label class="form-label" for="inquiryCategory">Kategori yang diminati</label>
                <select class="form-select" id="inquiryCategory" name="kategori" required>
                  <option value="" selected disabled>Pilih kategori…</option>
                  @foreach(\App\Models\Category::orderBy('urutan')->get() as $category)
                    <option value="{{ $category->nama }}">{{ $category->nama }} rotan</option>
                  @endforeach
                  <option value="Furnitur Custom">Furnitur custom</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
                <div class="invalid-feedback">Silakan pilih salah satu kategori.</div>
              </div>
              <div class="col-12">
                <label class="form-label" for="inquiryMessage">Pertanyaan / kebutuhan Anda</label>
                <textarea class="form-control" id="inquiryMessage" name="pesan" rows="4" placeholder="Contoh: Saya ingin meja makan rotan ukuran 120×80 cm, finishing natural." required></textarea>
                <div class="invalid-feedback">Mohon tuliskan pertanyaan atau kebutuhan Anda.</div>
              </div>
              <div class="col-12">
                <button class="btn btn-brand btn-lg w-100" type="submit">
                  <i class="bi bi-whatsapp me-2"></i>{{ setting('alamat_form_button') }}
                </button>
                <p class="form-note">
                  <i class="bi bi-info-circle me-1"></i>{{ setting('alamat_form_note') }}
                </p>
                <div id="formFeedback" class="mt-3" role="status" aria-live="polite"></div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="map-card reveal">
      <div class="map-head">
        <div class="d-flex align-items-center gap-3">
          <span class="map-pin"><i class="bi bi-geo-alt-fill"></i></span>
          <div>
            <h3 class="mb-0">{{ setting('alamat_map_title') }}</h3>
            <p class="mb-0">{{ setting('alamat_map_address') }}</p>
          </div>
        </div>
        <a class="btn btn-outline-brand" href="{{ maps_url() }}" target="_blank" rel="noopener">
          <i class="bi bi-signpost-2 me-2"></i>{{ setting('alamat_direction_button') }}
        </a>
      </div>
      <div class="map-frame">
        <iframe
          src="{{ setting('maps_embed') }}"
          title="Peta lokasi {{ setting('site_name') }}"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<section class="section section-faq">
  <div class="container">
    <div class="section-head">
      <div class="section-head-main">
        <p class="eyebrow">{{ setting('alamat_faq_eyebrow') }}</p>
        <h2 class="section-title">{!! setting('alamat_faq_title') !!}</h2>
      </div>
      <p class="section-sub">
        {{ setting('alamat_faq_sub') }}
      </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="accordion faq-accordion" id="faqAccordion">
          @for($i = 1; $i <= 5; $i++)
            <div class="accordion-item reveal" @if($i > 1) style="--delay:{{ ($i - 1) * 0.05 }}s" @endif>
              <h3 class="accordion-header" id="faqHeading{{ $i }}">
                <button class="accordion-button {{ $i === 1 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="{{ $i === 1 ? 'true' : 'false' }}" aria-controls="faq{{ $i }}">
                  {{ setting('faq_' . $i . '_q') }}
                </button>
              </h3>
              <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 1 ? 'show' : '' }}" aria-labelledby="faqHeading{{ $i }}" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  {{ setting('faq_' . $i . '_a') }}
                </div>
              </div>
            </div>
          @endfor
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-card reveal">
      <div class="cta-copy">
        <p class="eyebrow eyebrow-light">{{ setting('alamat_cta_eyebrow') }}</p>
        <h2>{!! setting('alamat_cta_title') !!}</h2>
        <p>{{ setting('alamat_cta_text') }}</p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-accent btn-lg" href="{{ wa_link() }}" target="_blank" rel="noopener">
          <i class="bi bi-whatsapp me-2"></i>{{ setting('alamat_cta_button_1_text') }}
        </a>
        <a class="btn btn-outline-light btn-lg" href="tel:{{ setting('contact_phone_link') }}">
          <i class="bi bi-telephone me-2"></i>{{ setting('alamat_cta_button_2_text') }}
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

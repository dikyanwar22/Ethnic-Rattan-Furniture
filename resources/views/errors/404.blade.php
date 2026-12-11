@extends('site.layout')

@section('title', 'Halaman Tidak Ditemukan — ' . setting('site_name'))

@section('content')
<section class="section" style="padding-top:9rem;padding-bottom:6rem;">
  <div class="container text-center">
    <p class="eyebrow">Error 404</p>
    <h1 class="section-title display-4 fw-bold" style="font-size:clamp(4rem,12vw,8rem);">404</h1>
    <h2 class="mb-3">Halaman Tidak Ditemukan</h2>
    <p class="mb-4" style="max-width:520px;margin-inline:auto;">
      Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
      <a href="{{ route('home') }}" class="btn btn-brand">
        <i class="bi bi-house me-2"></i>Kembali ke Beranda
      </a>
      <a href="{{ route('katalog') }}" class="btn btn-outline-brand">
        <i class="bi bi-grid me-2"></i>Lihat Katalog
      </a>
    </div>
  </div>
</section>
@endsection

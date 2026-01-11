@extends('layout.default')
@section('content')
<div class="content-wrapper">
@include('layout.breadcrumb')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="error-page">
        <h2 class="headline text-warning">404</h2>

        <div class="error-content">
          <h3>
            <i class="fas fa-exclamation-triangle text-warning"></i>
            Halaman Tidak Ditemukan
          </h3>

          <p>
            Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.
            Silakan kembali ke dashboard.
          </p>

          <a href="{{ url()->previous() }}" class="btn btn-secondary mr-2">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>

          <a href="{{ url('/dashboard') }}" class="btn btn-primary">
            <i class="fas fa-home"></i> Dashboard
          </a>

        </div>
      </div>
    </div>
  </section>
  <!-- End Main content -->
</div>
@endsection

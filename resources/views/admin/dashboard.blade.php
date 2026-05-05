@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <small class="text-muted">Selamat datang kembali</small>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Statistik --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3 id="category">-</h3>
                            <p>Total Kategori</p>
                        </div>
                        <div class="icon"><i class="fas fa-folder"></i></div>
                        <a href="{{ url('Navigation/task/my_task') }}" class="small-box-footer text-white">
                            Lihat Semua <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3 id="product">-</h3>
                            <p>Total Produk</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                        <a href="{{ url('Navigation/task/my_task') }}" class="small-box-footer text-white">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3 id="waiting">-</h3>
                            <p>Total Menunggu</p>
                        </div>
                        <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="small-box-footer">Sedang berjalan</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3 id="confirmed">-</h3>
                            <p>Total Dikonfirmasi</p>
                        </div>
                        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="small-box-footer">Perlu perhatian</div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
$(document).ready(function () {

$.ajax({
    url: '{{ url("dashboard/get") }}',
    method: 'GET',
    success: function (res) {
        if (res.status !== 'success') return;
        $('#category').text(res.statistik.category);
        $('#product').text(res.statistik.product);
        $('#waiting').text(res.statistik.waiting);
        $('#confirmed').text(res.statistik.confirmed);
    }
});

});
</script>
@endpush

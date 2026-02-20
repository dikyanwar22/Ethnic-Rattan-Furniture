@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <small class="text-muted">Selamat datang kembali! Berikut ringkasan tugas Anda hari ini.</small>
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
                            <h3 id="stat_total">-</h3>
                            <p>Total Tugas</p>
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
                            <h3 id="stat_selesai">-</h3>
                            <p>Tugas Selesai</p>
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
                            <h3 id="stat_progress">-</h3>
                            <p>Dalam Progress</p>
                        </div>
                        <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="small-box-footer">Sedang berjalan</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3 id="stat_terlambat">-</h3>
                            <p>Terlambat</p>
                        </div>
                        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="small-box-footer">Perlu perhatian</div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-clock mr-1"></i> Aktivitas Terbaru
                            </h3>
                        </div>

                        <div class="card-body p-0">
                            <div style="max-height: 400px; overflow-y: auto; padding: 1rem;">
                                <ul class="list-unstyled mb-0" id="aktivitas_list">
                                    <li class="text-center py-3">
                                        <i class="fas fa-spinner fa-spin"></i> Memuat...
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $.ajax({
        url: '{{ url("dashboard/get") }}',
        method: 'GET',
        success: function (res) {
            if (res.status !== 'success') return;

            // Statistik
            $('#stat_total').text(res.statistik.total);
            $('#stat_selesai').text(res.statistik.selesai);
            $('#stat_progress').text(res.statistik.in_progress);
            $('#stat_terlambat').text(res.statistik.terlambat);

            // Aktivitas
            if (res.aktivitas.length === 0) {
                $('#aktivitas_list').html('<li class="text-center text-muted">Belum ada aktivitas</li>');
                return;
            }

            var html = '';
            $.each(res.aktivitas, function (i, a) {
                html += '<li class="mb-3 d-flex align-items-start">';
                html += '  <div class="mr-3 mt-1">';
                html += '    <span class="badge badge-circle badge-primary p-2"><i class="fas fa-user"></i></span>';
                html += '  </div>';
                html += '  <div>';
                html += '    <strong>' + a.user_name + '</strong> ' + a.aksi + ' ';
                html += '    <a href="{{ url("Navigation/task/all_task_detail") }}/' + a.task_id + '">' + a.task_name + '</a>';
                html += '    <br><small class="text-muted"><i class="far fa-clock mr-1"></i>' + a.waktu + '</small>';
                if (a.timeline) {
                    html += '    <br><small class="text-muted">— ' + a.timeline + '</small>';
                }
                html += '  </div>';
                html += '</li>';
                if (i < res.aktivitas.length - 1) {
                    html += '<hr class="my-2">';
                }
            });

            $('#aktivitas_list').html(html);
        },
        error: function () {
            $('#aktivitas_list').html('<li class="text-center text-danger">Gagal memuat aktivitas</li>');
        }
    });

});
</script>
@endpush

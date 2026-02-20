@extends('layout.default')

@section('content')
<div class="content-wrapper">
    @include('layout.breadcrumb')

    <section class="content">
        <div class="container-fluid">

            <!-- FILTER -->
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Filter Laporan</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Nama Atasan</label>
                                <select id="filter_atasan" class="form-control">
                                    <option value="">-- Semua Atasan --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Anggota</label>
                                <select id="filter_anggota" class="form-control">
                                    <option value="">-- Semua Anggota --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status</label>
                                <select id="filter_status" class="form-control">
                                    <option value="">-- Semua Status --</option>
                                    <option value="1">To Do</option>
                                    <option value="2">In Progress</option>
                                    <option value="3">Done</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Dari Tanggal</label>
                                <input type="date" id="filter_dari" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sampai Tanggal</label>
                                <input type="date" id="filter_sampai" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button id="btn_cari" class="btn btn-primary mr-2">
                                        <i class="fas fa-search"></i> Tarik Laporan
                                    </button>
                                    <button id="btn_reset" type="button" class="btn btn-secondary">
                                        Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUMMARY -->
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner"><h3 id="stat_total">0</h3><p>Total Task</p></div>
                        <div class="icon"><i class="fas fa-tasks"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner"><h3 id="stat_done">0</h3><p>Done</p></div>
                        <div class="icon"><i class="fas fa-check"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner"><h3 id="stat_progress">0</h3><p>In Progress</p></div>
                        <div class="icon"><i class="fas fa-spinner"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner"><h3 id="stat_overdue">0</h3><p>Overdue</p></div>
                        <div class="icon"><i class="fas fa-exclamation-circle"></i></div>
                    </div>
                </div>
            </div>

            <!-- REPORT TABLE -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-alt"></i> Hasil Laporan</h3>
                    <div class="card-tools">
                        <button id="btn_excel" class="btn btn-success btn-sm mr-1">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                        <button id="btn_pdf" class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="40">#</th>
                                <th>Nama Atasan</th>
                                <th>Task</th>
                                <th>Anggota</th>
                                <th width="120">Status</th>
                                <th width="120">Mulai</th>
                                <th width="120">Deadline</th>
                                <th width="100">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="report_list">
                            <tr>
                                <td colspan="8" class="text-center py-3 text-muted">
                                    Silahkan pilih filter dan klik <strong>Tarik Laporan</strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    var badge_map = { 1: 'secondary', 2: 'warning', 3: 'success' };

    // Load filter dropdown
    $.ajax({
        url: '{{ url("report/get_filter") }}',
        method: 'GET',
        success: function (res) {
            if (res.status !== 'success') return;

            $.each(res.atasan, function (i, a) {
                $('#filter_atasan').append('<option value="' + a.id + '">' + a.name + '</option>');
            });

            $.each(res.anggota, function (i, a) {
                $('#filter_anggota').append('<option value="' + a.id + '">' + a.name + '</option>');
            });
        }
    });

    // Tarik laporan
    $('#btn_cari').on('click', function () {
        var params = getParams();

        $('#report_list').html('<tr><td colspan="8" class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat data...</td></tr>');

        $.ajax({
            url: '{{ url("report/get_data") }}',
            method: 'GET',
            data: params,
            success: function (res) {
                if (res.status !== 'success') return;

                // Statistik
                $('#stat_total').text(res.statistik.total);
                $('#stat_done').text(res.statistik.done);
                $('#stat_progress').text(res.statistik.in_progress);
                $('#stat_overdue').text(res.statistik.overdue);

                // Tabel
                if (res.tasks.length === 0) {
                    $('#report_list').html('<tr><td colspan="8" class="text-center text-muted py-3">Tidak ada data</td></tr>');
                    return;
                }

                var html = '';
                $.each(res.tasks, function (i, t) {
                    var badge = badge_map[t.task_status] || 'secondary';
                    var ket_color = t.keterangan === 'Overdue' ? 'danger' : (t.keterangan === 'Selesai' ? 'success' : 'info');
                    html += '<tr>';
                    html += '<td>' + (i + 1) + '</td>';
                    html += '<td>' + t.leader + '</td>';
                    html += '<td>' + t.task_name + '</td>';
                    html += '<td>' + t.assign_to + '</td>';
                    html += '<td><span class="badge badge-' + badge + '">' + t.status_label + '</span></td>';
                    html += '<td>' + t.start_at + '</td>';
                    html += '<td>' + t.end_at + '</td>';
                    html += '<td><span class="badge badge-' + ket_color + '">' + t.keterangan + '</span></td>';
                    html += '</tr>';
                });

                $('#report_list').html(html);
            },
            error: function () {
                $('#report_list').html('<tr><td colspan="8" class="text-center text-danger">Gagal memuat data</td></tr>');
            }
        });
    });

    // Reset
    $('#btn_reset').on('click', function () {
        $('#filter_atasan').val('');
        $('#filter_anggota').val('');
        $('#filter_status').val('');
        $('#filter_dari').val('');
        $('#filter_sampai').val('');
        $('#stat_total, #stat_done, #stat_progress, #stat_overdue').text('0');
        $('#report_list').html('<tr><td colspan="8" class="text-center py-3 text-muted">Silahkan pilih filter dan klik <strong>Tarik Laporan</strong></td></tr>');
    });

    // Export Excel
    $('#btn_excel').on('click', function () {
        var params = $.param(getParams());
        window.location.href = '{{ url("report/export_excel") }}?' + params;
    });

    // Export PDF
    $('#btn_pdf').on('click', function () {
        var params = $.param(getParams());
        window.location.href = '{{ url("report/export_pdf") }}?' + params;
    });

    function getParams() {
        return {
            atasan  : $('#filter_atasan').val(),
            anggota : $('#filter_anggota').val(),
            status  : $('#filter_status').val(),
            dari    : $('#filter_dari').val(),
            sampai  : $('#filter_sampai').val(),
        };
    }

});
</script>
@endpush

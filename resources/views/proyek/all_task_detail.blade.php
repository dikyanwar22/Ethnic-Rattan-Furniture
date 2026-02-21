@extends('layout.default')

<style type="text/css">
    /* Scroll untuk tab Ringkasan */
    #overview {
        max-height: 550px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Scroll untuk tab Timeline */
    #timeline {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Scroll untuk tab Tim */
    #team {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Scroll untuk tab File */
    #files {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Custom Scrollbar - Webkit browsers (Chrome, Safari, Edge) */
    #overview::-webkit-scrollbar,
    #timeline::-webkit-scrollbar,
    #team::-webkit-scrollbar,
    #files::-webkit-scrollbar {
        width: 8px;
    }

    #overview::-webkit-scrollbar-track,
    #timeline::-webkit-scrollbar-track,
    #team::-webkit-scrollbar-track,
    #files::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    #overview::-webkit-scrollbar-thumb,
    #timeline::-webkit-scrollbar-thumb,
    #team::-webkit-scrollbar-thumb,
    #files::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    #overview::-webkit-scrollbar-thumb:hover,
    #timeline::-webkit-scrollbar-thumb:hover,
    #team::-webkit-scrollbar-thumb:hover,
    #files::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Firefox */
    #overview,
    #timeline,
    #team,
    #files {
        scrollbar-width: thin;
        scrollbar-color: #888 #f1f1f1;
        scroll-behavior: smooth;
    }
</style>

@section('content')
<div class="content-wrapper">
@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

{{-- PROJECT HEADER --}}
<div class="card bg-primary" id="task_header">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3>
                    <span id="h_task_name">-</span>
                    <span id="h_badge" class="badge badge-secondary ml-2">-</span>
                </h3>
                <div class="row">
                    <div class="col-md-4">
                        <small>Atasan Task</small><br>
                        <strong id="h_leader">-</strong>
                    </div>
                    <div class="col-md-4">
                        <small>Deadline</small><br>
                        <strong id="h_deadline">-</strong>
                    </div>
                    <div class="col-md-4">
                        <small>Mulai</small><br>
                        <strong id="h_start">-</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <h1 class="mb-0" id="h_progress">0%</h1>
                <small>Complete</small>
            </div>
        </div>
    </div>
</div>

{{-- STATISTIC --}}
<div class="row mt-3">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3 id="stat_total">0</h3><p>Total Timeline</p></div>
            <div class="icon"><i class="fas fa-list"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3 id="stat_selesai">0</h3><p>Selesai</p></div>
            <div class="icon"><i class="fas fa-check"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3 id="stat_progress">0</h3><p>Progress</p></div>
            <div class="icon"><i class="fas fa-spinner"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3 id="stat_terlambat">0</h3><p>Terlambat</p></div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
</div>

{{-- TABS --}}
<div class="card">
    <div class="card-header p-2">
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#overview">Ringkasan</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#timeline">Timeline</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#team">Tim</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#files">File</a></li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">

            {{-- OVERVIEW --}}
            <div class="tab-pane active" id="overview">
                <div class="row">
                    <div class="col-md-8">
                        <h6 class="font-weight-bold mb-2">Deskripsi Task</h6>
                        <p class="text-muted" id="ov_description">-</p>
                        <h6 class="font-weight-bold mt-4 mb-2">Anggota Task</h6>
                        <div id="ov_members"></div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-primary">
                                <i class="fas fa-info-circle"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Status Task</span>
                                <span class="info-box-number" id="ov_status">-</span>
                                <small id="ov_date">-</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TIMELINE --}}
            <div class="tab-pane" id="timeline">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 font-weight-bold">Riwayat Timeline</h6>
                    <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalTambahAktivitas">
                        <i class="fas fa-plus"></i> Tambah Aktivitas
                    </button>
                </div>
                <div id="timeline_list">
                    <div class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>
                </div>
            </div>

            {{-- TEAM --}}
            <div class="tab-pane" id="team">
                <div class="row" id="team_list">
                    <div class="col-12 text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>
                </div>
            </div>

            {{-- FILES --}}
            <div class="tab-pane" id="files">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 font-weight-bold">File Task</h6>
                </div>
                <div class="card card-outline card-primary">
                    <div class="card-body p-0">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama File</th>
                                    <th width="160">Timeline</th>
                                    <th width="120">Tanggal</th>
                                    <th width="120">Diupload Oleh</th>
                                    <th width="80" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="files_list">
                                <tr><td colspan="5" class="text-center py-3"><i class="fas fa-spinner fa-spin"></i> Memuat...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</div>
</section>
</div>

{{-- MODAL TAMBAH AKTIVITAS --}}
<div class="modal fade" id="modalTambahAktivitas" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-tasks"></i> Tambah Aktivitas</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Judul Aktivitas <span class="text-danger">*</span></label>
                            <input type="text" id="tl_timeline" class="form-control" placeholder="Contoh: Review UI Design">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Status <span class="text-danger">*</span></label>
                            <select id="tl_status" class="form-control">
                                <option value="1">To Do</option>
                                <option value="2">In Progress</option>
                                <option value="3">Done</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tanggal Timeline <span class="text-danger">*</span></label>
                            <input type="date" id="tl_date" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Upload File <small class="text-muted">(opsional)</small></label>
                            <input type="file" id="tl_file" class="form-control">
                            <small class="text-muted">Format: pdf, jpg, png, docx, xlsx. Maks 10MB</small>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" id="btn_save_timeline" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan Aktivitas
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    var task_id    = {{ $task_id }};
    var status_map = { 1: 'To Do', 2: 'In Progress', 3: 'Done' };
    var badge_map  = { 1: 'secondary', 2: 'warning', 3: 'success' };
    var card_map   = { 1: 'primary', 2: 'warning', 3: 'success' };

    function formatDate(dt) {
        if (!dt) return '-';
        return new Date(dt).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    // Load semua data
    function loadDetail() {
        $.ajax({
            url: '{{ url("Menu/task/task_detail_get") }}/' + task_id,
            method: 'GET',
            success: function (res) {
                if (res.status !== 'success') return;

                var t   = res.task;
                var st  = res.statistik;

                // Header
                $('#h_task_name').text(t.task_name);
                $('#h_description').text(t.description || '-');
                $('#h_leader').text(res.leader);
                $('#h_deadline').text(formatDate(t.end_at));
                $('#h_start').text(formatDate(t.start_at));
                $('#h_progress').text(st.progress + '%');
                $('#h_badge').removeClass().addClass('badge badge-' + badge_map[t.task_status]).text(status_map[t.task_status]);

                // Statistik
                $('#stat_total').text(st.total);
                $('#stat_selesai').text(st.selesai);
                $('#stat_progress').text(st.in_progress);
                $('#stat_terlambat').text(st.terlambat);

                // Overview
                $('#ov_description').text(t.description || '-');
                $('#ov_status').text(status_map[t.task_status] || '-');
                $('#ov_date').text('Deadline: ' + formatDate(t.end_at));

                var members_html = '';
                $.each(res.team, function (i, m) {
                    members_html += '<span class="badge badge-info mr-1 mb-1 p-2">' + m.name + ' (' + m.level + ')</span>';
                });
                $('#ov_members').html(members_html);

                // Timeline
                renderTimeline(res.timelines);

                // Team
                renderTeam(res.team);

                // Files
                renderFiles(res.files);
            },
            error: function () {
                Swal.fire('Error', 'Gagal memuat data', 'error');
            }
        });
    }

    function renderTimeline(timelines) {
        if (timelines.length === 0) {
            $('#timeline_list').html('<p class="text-muted text-center">Belum ada timeline</p>');
            return;
        }

        var html = '';
        $.each(timelines, function (i, t) {
            var badge = badge_map[t.timeline_status] || 'secondary';
            var status = status_map[t.timeline_status] || '-';
            html += '<div class="callout callout-' + badge + '">';
            html += '  <div class="d-flex justify-content-between">';
            html += '    <strong>' + t.timeline + '</strong>';
            html += '    <span class="badge badge-' + badge + '">' + status + '</span>';
            html += '  </div>';
            html += '  <small class="text-muted">';
            html += '    <i class="far fa-calendar mr-1"></i>' + formatDate(t.timeline_date);
            html += '    &nbsp;|&nbsp; <i class="fas fa-user mr-1"></i>' + t.created_by_name;
            if (t.file) {
                html += '    &nbsp;|&nbsp; <i class="' + t.file_icon + ' mr-1"></i>';
                html += '    <a href="{{ asset("uploads/task") }}/' + t.file + '" target="_blank">' + t.file + '</a>';
            }
            html += '  </small>';
            html += '</div>';
        });

        $('#timeline_list').html(html);
    }

    function renderTeam(team) {
        if (team.length === 0) {
            $('#team_list').html('<div class="col-12 text-center text-muted">Tidak ada anggota</div>');
            return;
        }

        var colors = ['primary', 'info', 'success', 'warning', 'danger'];
        var html   = '';
        $.each(team, function (i, m) {
            var color   = colors[i % colors.length];
            var avatar  = m.avatar ? '{{ asset("") }}' + m.avatar : '{{ asset("adminlte/dist/img/user1-128x128.jpg") }}';
            var badge   = badge_map[m.last_status] || 'secondary';
            var status  = m.last_status ? status_map[m.last_status] : '-';

            html += '<div class="col-md-4 mb-3">';
            html += '  <div class="card card-outline card-' + color + '">';
            html += '    <div class="card-body box-profile text-center">';
            html += '      <img class="profile-user-img img-fluid img-circle" src="' + avatar + '" alt="avatar">';
            html += '      <h6 class="profile-username mt-2 mb-0">' + m.name + '</h6>';
            html += '      <small class="text-muted">' + m.level + '</small>';
            html += '      <ul class="list-group list-group-unbordered mt-3 mb-0">';
            html += '        <li class="list-group-item px-0">';
            html += '          <b>Timeline</b><span class="float-right">' + m.total + '</span>';
            html += '        </li>';
            html += '        <li class="list-group-item px-0">';
            html += '          <b>Status Terakhir</b>';
            html += '          <span class="badge badge-' + badge + ' float-right">' + status + '</span>';
            html += '        </li>';
            html += '      </ul>';
            html += '    </div>';
            html += '  </div>';
            html += '</div>';
        });

        $('#team_list').html(html);
    }

    function renderFiles(files) {
        if (files.length === 0) {
            $('#files_list').html('<tr><td colspan="5" class="text-center text-muted py-3">Belum ada file</td></tr>');
            return;
        }

        var html = '';
        $.each(files, function (i, f) {
            html += '<tr>';
            html += '  <td><i class="' + f.file_icon + ' mr-1"></i>' + f.file + '</td>';
            html += '  <td>' + f.timeline + '</td>';
            html += '  <td>' + formatDate(f.timeline_date) + '</td>';
            html += '  <td>' + f.created_by_name + '</td>';
            html += '  <td class="text-center">';
            html += '    <a href="{{ asset("uploads/task") }}/' + f.file + '" target="_blank" class="text-primary">';
            html += '      <i class="fas fa-download"></i>';
            html += '    </a>';
            html += '  </td>';
            html += '</tr>';
        });

        $('#files_list').html(html);
    }

    $('#btn_save_timeline').on('click', function () {
    var timeline = $('#tl_timeline').val();
    var status   = $('#tl_status').val();
    var date     = $('#tl_date').val();
    var file     = $('#tl_file')[0].files[0]; // opsional

    if (!timeline) { Swal.fire('Peringatan', 'Judul aktivitas wajib diisi!', 'warning'); return; }
    if (!date)     { Swal.fire('Peringatan', 'Tanggal wajib diisi!', 'warning'); return; }

    var formData = new FormData();
    formData.append('_token',          '{{ csrf_token() }}');
    formData.append('task_id',         task_id);
    formData.append('timeline',        timeline);
    formData.append('timeline_status', status);
    formData.append('timeline_date',   date);
    if (file) formData.append('file', file); // hanya append jika ada file

    $.ajax({
        url: '{{ url("Menu/task/save_timeline") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            if (res.status === 'success') {
                Swal.fire('Berhasil!', 'Aktivitas berhasil disimpan!', 'success').then(() => {
                    $('#modalTambahAktivitas').modal('hide');
                    $('#tl_timeline').val('');
                    $('#tl_date').val('');
                    $('#tl_file').val('');
                    loadDetail();
                });
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Error', xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan', 'error');
        }
    });
});

    // Upload File
    $('#fileInput').on('change', function () {
        var name = this.files[0] ? this.files[0].name : '';
        $('#filePreview').text(name ? 'File dipilih: ' + name : '');
    });

    $('#btn_upload_file').on('click', function () {
        var file = $('#fileInput')[0].files[0];
        if (!file) { Swal.fire('Peringatan', 'Pilih file terlebih dahulu!', 'warning'); return; }

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('task_id', task_id);
        formData.append('file', file);

        $.ajax({
            url: '{{ url("Menu/task/upload_file") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Berhasil!', 'File berhasil diupload!', 'success').then(() => {
                        $('#modalUploadFile').modal('hide');
                        $('#fileInput').val('');
                        $('#filePreview').text('');
                        loadDetail();
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan', 'error');
            }
        });
    });

    // Init
    loadDetail();
});
</script>
@endpush

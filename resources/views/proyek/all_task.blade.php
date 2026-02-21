@extends('layout.default')
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<style type="text/css">
    .select2-results__option {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .select2-selection--single {
        height: 38px !important;
        padding: 6px 12px !important;
    }
    .select2-selection__rendered {
        line-height: 26px !important;
    }
</style>
@section('content')
<div class="content-wrapper">
@include('layout.breadcrumb')

<section class="content">
<div class="container-fluid">

{{-- HEADER --}}
<div class="mb-4">
    <h2>Dashboard</h2>
    <p class="text-muted">Selamat datang kembali! Berikut ringkasan Tugas Anda hari ini.</p>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Tugas</h4>
    <a href="{{ url('Menu/task/create_task') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tugas Baru
    </a>
</div>

{{-- STATISTIC --}}
<div class="row mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card border-left-primary shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Total Tugas</small>
                    <h3 id="stat_total">-</h3>
                    <small class="text-muted">Semua task</small>
                </div>
                <i class="fas fa-folder fa-2x text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-left-success shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Tugas Selesai</small>
                    <h3 id="stat_selesai">-</h3>
                    <small class="text-success">Status Done</small>
                </div>
                <i class="fas fa-check-circle fa-2x text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-left-warning shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Dalam Progress</small>
                    <h3 id="stat_progress">-</h3>
                    <small class="text-muted">Status In Progress</small>
                </div>
                <i class="fas fa-hourglass-half fa-2x text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card border-left-danger shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Terlambat</small>
                    <h3 id="stat_terlambat">-</h3>
                    <small class="text-danger">Perlu perhatian</small>
                </div>
                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
            </div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-5">
                <input type="text" id="filter_search" class="form-control" placeholder="Cari Tugas...">
            </div>
            <div class="col-md-4">
                <select id="filter_status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="1">To Do</option>
                    <option value="2">In Progress</option>
                    <option value="3">Selesai</option>
                </select>
            </div>
            <div class="col-md-3">
              <select id="filter_leader" data-placeholder="Semua Atasan" style="width:100%">
                  <option value="">Semua Atasan</option>
              </select>
            </div>
            <div class="col-md-3 mt-3">
              <select id="filter_assign" data-placeholder="Semua Anggota" style="width:100%">
                  <option value="">Semua Anggota</option>
              </select>
            </div>
            <div class="col-md-3 mt-3">
                <input type="date" id="filter_date_from" class="form-control" placeholder="Dari Tanggal">
            </div>
            <div class="col-md-3 mt-3">
                <input type="date" id="filter_date_to" class="form-control" placeholder="Sampai Tanggal">
            </div>
            <div class="col-md-3 text-right mt-3">
                <button id="btn_cari" class="btn btn-primary btn-block">
                    <i class="fa fa-search"></i> Cari
                </button>
            </div>
        </div>
    </div>
</div>

{{-- CONTENT --}}
<div class="row">

    {{-- TUGAS AKTIF --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Tugas Aktif</h5>
                <a href="{{ url('Menu/task/my_task') }}">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row" id="tugas_aktif_list">
                    <div class="col-12 text-center py-3">
                        <i class="fas fa-spinner fa-spin"></i> Memuat data...
                    </div>
                </div>
            </div>
            <div class="card-footer clearfix bg-white border-0">
                <ul class="pagination pagination-sm m-0 float-md-right justify-content-center" id="pagination_aktif"></ul>
            </div>
        </div>
    </div>

    {{-- TUGAS SAYA --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Tugas Saya Hari Ini</h5>
            </div>
            <div class="card-body" style="max-height:500px;overflow:auto" id="tugas_saya_list">
                <div class="text-center py-3">
                    <i class="fas fa-spinner fa-spin"></i> Memuat data...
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
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
$(document).ready(function () {

    var all_aktif  = [];
    var filtered   = [];
    var all_users  = {};
    var per_page   = 4;
    var cur_page   = 1;

    var status_map   = { 1: 'To Do', 2: 'In Progress', 3: 'Done' };
    var badge_map    = { 1: 'secondary', 2: 'warning', 3: 'success' };
    var progress_map = { 1: 0, 2: 50, 3: 100 };
    var color_map    = { 1: 'primary', 2: 'warning', 3: 'success' };

    function getNames(ids_string) {
        if (!ids_string) return '-';
        return ids_string.split(',').map(function (id) {
            return all_users[id.trim()] || 'Unknown';
        }).join(', ');
    }

    function formatDate(dt) {
        if (!dt) return '-';
        return new Date(dt).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    var today     = new Date();
    var tglTo     = today.toISOString().split('T')[0];

    var lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
    var tglFrom   = lastMonth.toISOString().split('T')[0];

    $('#filter_date_from').val(tglFrom);
    $('#filter_date_to').val(tglTo);

    $.ajax({
        url: '{{ url("Menu/task/all_task_get") }}',
        method: 'GET',
        data: {
          date_from: $('#filter_date_from').val(),
          date_to:   $('#filter_date_to').val()
        },
        success: function (res) {
            if (res.status !== 'success') return;

            // Build users map
            $.each(res.users, function (id, u) {
                all_users[id] = u.name;
            });

            // Statistik
            $('#stat_total').text(res.statistik.total);
            $('#stat_selesai').text(res.statistik.selesai);
            $('#stat_progress').text(res.statistik.in_progress);
            $('#stat_terlambat').text(res.statistik.terlambat);

            // UBAH BAGIAN INI: Populate filter anggota dan atasan dengan Select2
            $.each(res.users, function (id, u) {
                $('#filter_assign').append('<option value="' + id + '">' + u.name + '</option>');
                $('#filter_leader').append('<option value="' + id + '">' + u.name + '</option>');
            });

            // Initialize Select2 SETELAH populate data
            $('#filter_assign, #filter_leader').select2({
                allowClear: true,
                width: '100%'
            });
            // END UBAH

            // Tugas Aktif
            all_aktif = res.tugas_aktif;
            filtered  = all_aktif;
            renderAktif();
            renderPagination();

            // Tugas Saya
            renderTugasSaya(res.tugas_saya);
        },
        error: function () {
            $('#tugas_aktif_list').html('<div class="col-12 text-center text-danger">Gagal memuat data</div>');
        }
    });

    function renderAktif() {
        var start     = (cur_page - 1) * per_page;
        var page_data = filtered.slice(start, start + per_page);

        if (page_data.length === 0) {
            $('#tugas_aktif_list').html('<div class="col-12 text-center text-muted py-3">Tidak ada data</div>');
            return;
        }

        var html = '';
        $.each(page_data, function (i, t) {
            var badge   = badge_map[t.task_status]    || 'secondary';
            var color   = color_map[t.task_status]    || 'primary';
            var progress = progress_map[t.task_status] || 0;
            var status  = status_map[t.task_status]   || '-';

            html += '<div class="col-md-6 mb-3">';
            html += '  <div class="card border">';
            html += '    <div class="card-body">';
            html += '      <div class="d-flex justify-content-between mb-2">';
            html += '        <strong>' + t.task_name + '</strong>';
            html += '        <span class="badge badge-' + badge + '">' + status + '</span>';
            html += '      </div>';
            html += '      <p class="text-muted small">' + (t.description || '-') + '</p>';
            html += '      <small class="text-muted">Anggota: ' + getNames(t.assign_to) + '</small><br>';
            html += '      <small class="text-muted">Progress</small>';
            html += '      <div class="progress mb-2" style="height:6px">';
            html += '        <div class="progress-bar bg-' + color + '" style="width:' + progress + '%"></div>';
            html += '      </div>';
            html += '      <div class="d-flex justify-content-between">';
            html += '        <small>' + progress + '%</small>';
            html += '        <small class="text-muted"><i class="far fa-calendar"></i> ' + formatDate(t.end_at) + '</small>';
            html += '      </div>';
            html += '      <div class="mt-2 text-right">';
            html += '        <a href="{{ url("Menu/task/all_task_detail") }}/' + t.id + '" class="btn btn-xs btn-outline-info btn-sm"><i class="fas fa-eye"></i> Detail</a>&ensp;';
            html += '        <a href="{{ url("Menu/task/edit_task") }}/' + t.id + '" class="btn btn-xs btn-outline-info btn-sm"><i class="fas fa-edit"></i> Edit</a>';
            html += '      </div>';
            html += '    </div>';
            html += '  </div>';
            html += '</div>';
        });

        $('#tugas_aktif_list').html(html);
    }

    function renderTugasSaya(tasks) {
        if (tasks.length === 0) {
            $('#tugas_saya_list').html('<p class="text-center text-muted">Tidak ada tugas hari ini</p>');
            return;
        }

        var html = '';
        $.each(tasks, function (i, t) {
            var badge   = badge_map[t.task_status]  || 'secondary';
            var status  = status_map[t.task_status] || '-';
            var deadline = formatDate(t.end_at);

            html += '<div class="card mb-2 border-left-' + badge + '">';
            html += '  <div class="card-body p-3">';
            html += '    <div class="custom-control custom-checkbox">';
            html += '      <input type="checkbox" class="custom-control-input" id="task_' + t.id + '" ' + (t.task_status == 3 ? 'checked' : '') + '>';
            html += '      <label class="custom-control-label" for="task_' + t.id + '">';
            html += '        <strong>' + t.task_name + '</strong>';
            html += '      </label>';
            html += '    </div>';
            html += '    <div class="d-flex justify-content-between mt-2">';
            html += '      <span class="badge badge-' + badge + '">' + status + '</span>';
            html += '      <small class="text-muted"><i class="far fa-clock"></i> ' + deadline + '</small>';
            html += '    </div>';
            html += '  </div>';
            html += '</div>';
        });

        $('#tugas_saya_list').html(html);
    }

    function renderPagination() {
        var total_page = Math.ceil(filtered.length / per_page);
        var html = '';

        html += '<li class="page-item ' + (cur_page == 1 ? 'disabled' : '') + '">';
        html += '<a class="page-link" href="#" data-page="' + (cur_page - 1) + '">«</a></li>';

        for (var i = 1; i <= total_page; i++) {
            html += '<li class="page-item ' + (cur_page == i ? 'active' : '') + '">';
            html += '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
        }

        html += '<li class="page-item ' + (cur_page == total_page || total_page == 0 ? 'disabled' : '') + '">';
        html += '<a class="page-link" href="#" data-page="' + (cur_page + 1) + '">»</a></li>';

        $('#pagination_aktif').html(html);
    }

    $(document).on('click', '#pagination_aktif .page-link', function (e) {
        e.preventDefault();
        var page       = parseInt($(this).data('page'));
        var total_page = Math.ceil(filtered.length / per_page);
        if (page < 1 || page > total_page) return;
        cur_page = page;
        renderAktif();
        renderPagination();
    });

    $('#btn_cari').on('click', function () {
      var search  = $('#filter_search').val().toLowerCase();
      var status  = $('#filter_status').val();
      var assign  = $('#filter_assign').val();
      var leader  = $('#filter_leader').val();
      var newFrom = $('#filter_date_from').val();
      var newTo   = $('#filter_date_to').val();

      if (newFrom !== tglFrom || newTo !== tglTo) {
          tglFrom = newFrom;
          tglTo   = newTo;

          $.ajax({
              url: '{{ url("Menu/task/all_task_get") }}',
              method: 'GET',
              data: { date_from: tglFrom, date_to: tglTo },
              success: function (res) {
                  if (res.status !== 'success') return;

                  all_aktif = res.tugas_aktif;

                  $('#stat_total').text(res.statistik.total);
                  $('#stat_selesai').text(res.statistik.selesai);
                  $('#stat_progress').text(res.statistik.in_progress);
                  $('#stat_terlambat').text(res.statistik.terlambat);

                  renderTugasSaya(res.tugas_saya);
                  applyFilter(search, status, assign, leader);
              },
              error: function () {
                  $('#tugas_aktif_list').html('<div class="col-12 text-center text-danger">Gagal memuat data</div>');
              }
          });
          return;
      }

      applyFilter(search, status, assign, leader);
  });

  function applyFilter(search, status, assign, leader) {
      filtered = all_aktif.filter(function (t) {
          var match_search = !search || t.task_name.toLowerCase().includes(search);
          var match_status = !status || t.task_status == status;
          var match_assign = !assign || t.assign_to.split(',').map(function(x){ return x.trim(); }).includes(assign);
          var match_leader = !leader || t.leader.split(',').map(function(x){ return x.trim(); }).includes(leader);
          return match_search && match_status && match_assign && match_leader;
      });

      cur_page = 1;
      renderAktif();
      renderPagination();
  }

});
</script>
@endpush

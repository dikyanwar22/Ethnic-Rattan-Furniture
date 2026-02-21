@extends('layout.default')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap4.min.css') }}">
<style>
    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #495057;
        vertical-align: middle;
    }
    .table tbody tr:hover { background: #f1f4ff; }
    .table tbody td { vertical-align: middle; font-size: 0.88rem; }
    .progress { height: 6px; border-radius: 10px; background: #e9ecef; }
    .task-name { font-weight: 600; color: #212529; font-size: 0.9rem; }
    .task-desc { color: #6c757d; font-size: 0.78rem; margin-top: 2px; }

    /* sembunyikan search bawaan datatables */
    #task_table_filter { display: none; }
    #task_table_length { display: none; }

    /* pagination elegan */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 14px !important;
        margin: 0 2px !important;
        border-radius: 6px !important;
        border: 1px solid #dee2e6 !important;
        background: #fff !important;
        color: #495057 !important;
        font-size: 0.88rem !important;
        font-weight: 500 !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #007bff !important;
        border-color: #007bff !important;
        color: #fff !important;
        font-weight: 600 !important;
        box-shadow: 0 4px 10px rgba(0,123,255,0.3) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #e8f0fe !important;
        border-color: #007bff !important;
        color: #007bff !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #f8f9fa !important;
        border-color: #e9ecef !important;
        color: #adb5bd !important;
        box-shadow: none !important;
        cursor: not-allowed !important;
    }
    .dataTables_wrapper .dataTables_info {
        font-size: 0.82rem;
        color: #6c757d;
        padding-top: 12px;
    }
</style>

<div class="content-wrapper">
@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold">
                <i class="fas fa-tasks mr-2 text-primary"></i>Semua Tugas
            </h5>
            <a href="{{ url('Menu/task/create_task') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Tugas
            </a>
        </div>
    </div>

    {{-- FILTER --}}
<div class="card mb-3" style="border-radius:8px;">
    <div class="card-body py-2">
        <div class="row align-items-center">
            <div class="col-md-4 mb-2 mb-md-0">
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-white border-right-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                    </div>
                    <input type="text" id="filter_search"
                           class="form-control form-control-sm border-left-0"
                           placeholder="Cari task...">
                </div>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <select id="filter_status" class="form-control form-control-sm">
                    <option value="">Semua Status</option>
                    <option value="1">To Do</option>
                    <option value="2">In Progress</option>
                    <option value="3">Done</option>
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <input type="date" id="filter_date_from" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <input type="date" id="filter_date_to" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
    <div class="input-group input-group-sm">
        <button id="btn_cari" class="btn btn-primary btn-sm flex-fill">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        <button id="btn_reset_filter" class="btn btn-secondary btn-sm ml-1" title="Reset" style="width:36px;">
            <i class="fas fa-undo"></i>
        </button>
    </div>
</div>
        </div>
    </div>
</div>

    {{-- TASK LIST --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table id="task_table" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>Task</th>
                        <th width="180">Anggota</th>
                        <th width="120">Deadline</th>
                        <th width="130">Progress</th>
                        <th width="110">Status</th>
                        <th width="90" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>
</section>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/dataTables.bootstrap4.min.js') }}"></script>
<script>
$(document).ready(function () {

    var users_map    = {};
    var all_tasks    = [];
    var dt_table     = null;

    var status_map   = { 1: 'To Do', 2: 'In Progress', 3: 'Done' };
    var badge_map    = { 1: 'secondary', 2: 'warning', 3: 'success' };
    var progress_map = { 1: 0, 2: 50, 3: 100 };

    // Set default date: bulan kemarin s/d akhir bulan ini
    var today     = new Date();
    var tglTo     = today.toISOString().split('T')[0];
    var lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
    var tglFrom   = lastMonth.toISOString().split('T')[0];

    $('#filter_date_from').val(tglFrom);
    $('#filter_date_to').val(tglTo);

    function getNames(ids_string) {
        if (!ids_string) return '-';
        return ids_string.split(',').map(function (id) {
            return users_map[id.trim()] || 'Unknown';
        }).join(', ');
    }

    function buildRows(tasks) {
        var rows = [];
        $.each(tasks, function (i, t) {
            var status_label   = status_map[t.task_status]   || '-';
            var badge_color    = badge_map[t.task_status]    || 'secondary';
            var progress       = progress_map[t.task_status] || 0;
            var progress_color = progress == 100 ? 'success' : (progress > 0 ? 'warning' : 'secondary');
            var end_at         = t.end_at ? new Date(t.end_at).toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' }) : '-';
            var is_overdue     = t.end_at && new Date(t.end_at) < new Date() && t.task_status != 3;
            var deadline_html  = is_overdue
                ? '<small class="text-danger font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i>' + end_at + '</small>'
                : '<small>' + end_at + '</small>';

            rows.push([
                i + 1,
                '<div class="task-name">' + t.task_name + '</div><div class="task-desc">' + (t.description || '-') + '</div>',
                '<small>' + getNames(t.assign_to) + '</small>',
                deadline_html,
                '<div class="progress mb-1"><div class="progress-bar bg-' + progress_color + '" style="width:' + progress + '%"></div></div><small class="text-muted">' + progress + '%</small>',
                '<span class="badge badge-' + badge_color + '">' + status_label + '</span>',
                '<a href="{{ url("Menu/task/edit_task") }}/' + t.id + '" class="btn btn-xs btn-outline-info btn-sm mr-1" title="Edit"><i class="fas fa-edit"></i></a>' +
                '<a href="{{ url("Menu/task/all_task_detail") }}/' + t.id + '" class="btn btn-xs btn-outline-primary btn-sm" title="Detail"><i class="fas fa-eye"></i></a>'
            ]);
        });
        return rows;
    }

    function initTable(rows) {
        if (dt_table) {
            dt_table.destroy();
            $('#task_table tbody').empty();
        }

        dt_table = $('#task_table').DataTable({
            data:         rows,
            responsive:   true,
            autoWidth:    false,
            lengthChange: false,
            searching:    false,
            columnDefs:   [{ orderable: false, targets: [4, 5, 6] }],
            order:        [[0, 'asc']],
            pageLength:   10,
            language: {
                info:      'Menampilkan _START_ - _END_ dari _TOTAL_ tugas',
                infoEmpty: 'Tidak ada data',
                paginate: { previous: '&laquo;', next: '&raquo;' }
            },
        });
    }

    function applyFilterLocal() {
        var search = $('#filter_search').val().toLowerCase();
        var status = $('#filter_status').val();

        var filtered = all_tasks.filter(function (t) {
            var match_search = !search || t.task_name.toLowerCase().includes(search) || (t.description && t.description.toLowerCase().includes(search));
            var match_status = !status || t.task_status == status;
            return match_search && match_status;
        });

        initTable(buildRows(filtered));
    }

    // Load data dari server
    function loadData(date_from, date_to) {
        $.ajax({
            url: '{{ url("Menu/task/get_task") }}',
            method: 'GET',
            data: { date_from: date_from, date_to: date_to },
            success: function (res) {
                if (res.status !== 'success') return;

                users_map = {};
                $.each(res.users, function (i, u) {
                    users_map[u.id] = u.name;
                });

                all_tasks = res.tasks;

                // Reset filter lokal saat reload dari server
                $('#filter_search').val('');
                $('#filter_status').val('');

                initTable(buildRows(all_tasks));
            },
            error: function (xhr) {
                console.error('Error:', xhr.responseText);
            }
        });
    }

    // Load awal dengan default date
    loadData(tglFrom, tglTo);

    // Filter lokal (search & status) — realtime
    $('#filter_search').on('keyup', function () { applyFilterLocal(); });
    $('#filter_status').on('change', function () { applyFilterLocal(); });

    // Tombol Cari — reload dari server dengan date baru
    $('#btn_cari').on('click', function () {
        var newFrom = $('#filter_date_from').val();
        var newTo   = $('#filter_date_to').val();
        tglFrom = newFrom;
        tglTo   = newTo;
        loadData(tglFrom, tglTo);
    });

    // Tombol Reset — kembalikan ke default
    $('#btn_reset_filter').on('click', function () {
        var today     = new Date();
        tglTo         = today.toISOString().split('T')[0];
        var lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        tglFrom       = lastMonth.toISOString().split('T')[0];

        $('#filter_date_from').val(tglFrom);
        $('#filter_date_to').val(tglTo);
        $('#filter_search').val('');
        $('#filter_status').val('');

        loadData(tglFrom, tglTo);
    });

});
</script>
@endpush

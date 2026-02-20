@extends('layout.default')

@section('content')
<div class="content-wrapper">

@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Semua Tugas</h5>

            <a href="{{ url('Navigation/task/create_task') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Tugas
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="text" class="form-control form-control-sm"
                           placeholder="Cari task...">
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <select class="form-control form-control-sm">
                        <option value="">Status</option>
                        <option>Open</option>
                        <option>On Progress</option>
                        <option>Done</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <select class="form-control form-control-sm">
                        <option value="">Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select class="form-control form-control-sm">
                        <option value="">Assigned</option>
                        <option>John Doe</option>
                        <option>Sarah</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- TASK LIST --}}
    <div class="card">
        <div class="card-body p-0">
            <table id="task_table" class="table table-hover table-sm mb-0">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>Task</th>
                        <th width="140">Assigned</th>
                        <th width="120">Deadline</th>
                        <th width="120">Progress</th>
                        <th width="120">Status</th>
                        <th width="80" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

</div>
</section>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function () {

    var users_map    = {};
    var status_map   = { 1: 'To Do', 2: 'In Progress', 3: 'Done' };
    var badge_map    = { 1: 'secondary', 2: 'warning', 3: 'success' };
    var progress_map = { 1: 0, 2: 50, 3: 100 };

    function getNames(ids_string) {
        if (!ids_string) return '-';
        return ids_string.split(',').map(function (id) {
            return users_map[id.trim()] || 'Unknown';
        }).join(', ');
    }

    $.ajax({
        url: '{{ url("Navigation/task/get_task") }}',
        method: 'GET',
        success: function (res) {
            if (res.status !== 'success') return;

            // Build users_map
            $.each(res.users, function (i, u) {
                users_map[u.id] = u.name;
            });

            // Build rows
            var rows = [];
            $.each(res.tasks, function (i, t) {
                var status_label   = status_map[t.task_status]   || '-';
                var badge_color    = badge_map[t.task_status]    || 'secondary';
                var progress       = progress_map[t.task_status] || 0;
                var progress_color = progress == 100 ? 'success' : (progress > 0 ? 'warning' : 'secondary');
                var end_at         = t.end_at ? new Date(t.end_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';

                rows.push([
                    i + 1,
                    '<strong>' + t.task_name + '</strong><br><small class="text-muted">' + (t.description || '-') + '</small>',
                    '<small>' + getNames(t.leader) + '</small>',
                    '<small>' + getNames(t.assign_to) + '</small>',
                    '<small>' + end_at + '</small>',
                    '<div class="progress progress-xs"><div class="progress-bar bg-' + progress_color + '" style="width:' + progress + '%"></div></div><small>' + progress + '%</small>',
                    '<span class="badge badge-' + badge_color + '">' + status_label + '</span>',
                    '<a href="#" class="text-info"><i class="fas fa-edit"></i></a>'
                ]);
            });

            // Init DataTables
            $('#task_table').DataTable({
                data: rows,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                columnDefs: [
                    { orderable: false, targets: [5, 6, 7] }
                ],
                order: [[0, 'asc']],
                pageLength: 10,
            });
        }
    });

});
</script>

@endsection

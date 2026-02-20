@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-users mr-2"></i>Team</h1>
                    <small class="text-muted">Semua anggota tim yang terdaftar.</small>
                </div>
                <div class="col-sm-6 text-right d-flex align-items-center justify-content-end">
                    <a href="{{ url('Menu/team/store') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus mr-1"></i> Tambah Employee
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            @endif

            {{-- Toolbar Filter --}}
            <div class="card card-outline card-primary mb-3">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <div class="col-md-3 mb-2 mb-md-0">
                            <select id="filterBy" class="form-control form-control-sm">
                                <option value="all">Filter: Semua</option>
                                <option value="name">Filter: Nama</option>
                                <option value="email">Filter: Email</option>
                            </select>
                        </div>
                        <div class="col-md-5 mb-2 mb-md-0">
                            <div class="input-group input-group-sm">
                                <input type="text" id="searchInput" class="form-control"
                                       placeholder="Ketik untuk mencari...">
                                <div class="input-group-append">
                                    <button class="btn btn-default" id="clearSearch" title="Reset">
                                        <i class="fas fa-times text-muted"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2 mb-md-0">
                            <select id="perPage" class="form-control form-control-sm">
                                <option value="8">8 / hal</option>
                                <option value="12">12 / hal</option>
                                <option value="24">24 / hal</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-right">
                            <small class="text-muted" id="totalInfo">-</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Grid --}}
            <div class="row" id="employeeGrid">
                <div class="col-12 text-center py-5">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2 text-muted">Memuat data...</p>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="row mt-2" id="paginationRow" style="display:none!important">
                <div class="col-12 d-flex justify-content-center">
                    <ul class="pagination pagination-sm" id="paginationLinks"></ul>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    var currentPage  = 1;
    var searchTimer  = null;
    var avatarBase   = '{{ asset("uploads/avatars") }}/';
    var defaultAvatar = '{{ asset("dist/img/avatar5.png") }}';
    var editBase     = '{{ url("Menu/team/edit") }}/';

    function loadEmployees() {
        var search  = $('#searchInput').val().trim();
        var filter  = $('#filterBy').val();
        var perPage = $('#perPage').val();

        $('#employeeGrid').html(
            '<div class="col-12 text-center py-5">' +
            '<i class="fas fa-spinner fa-spin fa-2x text-primary"></i>' +
            '<p class="mt-2 text-muted">Memuat data...</p></div>'
        );
        $('#paginationRow').hide();

        $.ajax({
            url: '{{ url("Menu/team/employee/data") }}',
            method: 'GET',
            data: { page: currentPage, per_page: perPage, search: search, filter: filter },
            success: function (res) {
                if (res.status !== 'success' || res.data.length === 0) {
                    $('#employeeGrid').html(
                        '<div class="col-12 text-center py-5 text-muted">' +
                        '<i class="fas fa-user-slash fa-3x mb-3 d-block"></i>' +
                        'Tidak ada employee ditemukan.</div>'
                    );
                    $('#totalInfo').text('0 employee');
                    return;
                }

                // Semua looping di JS
                var html = '';
                $.each(res.data, function (i, emp) {
                    var avatar     = emp.avatar ? avatarBase + emp.avatar : defaultAvatar;
                    var levelBadge = emp.level_name
                        ? '<span class="badge badge-info">' + $('<s>').text(emp.level_name).html() + '</span>'
                        : '<span class="badge badge-secondary">No Level</span>';

                    // Inisial untuk fallback avatar
                    var initials = emp.name.trim().split(' ')
                        .map(function(w){ return w.charAt(0); }).join('').substring(0,2).toUpperCase();

                    html += '<div class="col-xl-3 col-lg-4 col-md-6 mb-4">';
                    html += '<div class="card shadow-sm h-100 border-0">';

                    // Card Header dengan gradient
                    html += '<div class="card-header text-center py-4 bg-gradient-primary border-0">';
                    html += '<img src="' + avatar + '" alt="' + $('<s>').text(emp.name).html() + '" ';
                    html += 'class="img-circle elevation-3" ';
                    html += 'style="width:75px;height:75px;object-fit:cover;border:3px solid rgba(255,255,255,0.5);" ';
                    html += 'onerror="this.onerror=null;this.src=\'' + defaultAvatar + '\'">';
                    html += '</div>';

                    // Card Body
                    html += '<div class="card-body text-center pt-3 pb-2">';
                    html += '<h6 class="mb-1 font-weight-bold">' + $('<s>').text(emp.name).html() + '</h6>';
                    html += levelBadge;
                    html += '<hr class="my-2">';
                    html += '<p class="text-sm text-muted mb-1 text-truncate" title="' + $('<s>').text(emp.email).html() + '">';
                    html += '<i class="fas fa-envelope mr-1"></i>' + $('<s>').text(emp.email).html();
                    html += '</p>';
                    html += '<small class="text-muted"><i class="fas fa-calendar-alt mr-1"></i>Bergabung: ' + emp.created_at.substring(0, 10) + '</small>';
                    html += '</div>';

                    // Card Footer
                    html += '<div class="card-footer bg-white border-0 text-center pt-0 pb-3">';
                    html += '<a href="' + editBase + emp.id + '" class="btn btn-sm btn-outline-primary px-3">';
                    html += '<i class="fas fa-edit mr-1"></i>Edit</a>';
                    html += '</div>';

                    html += '</div></div>';
                });

                $('#employeeGrid').html(html);

                // Info total
                var from = (res.page - 1) * res.per_page + 1;
                var to   = Math.min(res.page * res.per_page, res.total);
                $('#totalInfo').text(from + '–' + to + ' dari ' + res.total);

                // Render pagination
                renderPagination(res.page, res.last_page);
            },
            error: function () {
                $('#employeeGrid').html(
                    '<div class="col-12 text-center py-5 text-danger">' +
                    '<i class="fas fa-exclamation-triangle fa-2x mb-2 d-block"></i>' +
                    'Gagal memuat data. Coba refresh halaman.</div>'
                );
            }
        });
    }

    function renderPagination(current, last) {
        if (last <= 1) {
            $('#paginationRow').hide();
            return;
        }

        var html = '';

        // Prev
        html += '<li class="page-item ' + (current === 1 ? 'disabled' : '') + '">';
        html += '<a class="page-link page-btn" data-page="' + (current - 1) + '" href="#">';
        html += '<i class="fas fa-chevron-left"></i></a></li>';

        var start = Math.max(1, current - 2);
        var end   = Math.min(last, current + 2);

        if (start > 1) {
            html += '<li class="page-item"><a class="page-link page-btn" data-page="1" href="#">1</a></li>';
            if (start > 2) html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }

        for (var p = start; p <= end; p++) {
            html += '<li class="page-item ' + (p === current ? 'active' : '') + '">';
            html += '<a class="page-link page-btn" data-page="' + p + '" href="#">' + p + '</a></li>';
        }

        if (end < last) {
            if (end < last - 1) html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
            html += '<li class="page-item"><a class="page-link page-btn" data-page="' + last + '" href="#">' + last + '</a></li>';
        }

        // Next
        html += '<li class="page-item ' + (current === last ? 'disabled' : '') + '">';
        html += '<a class="page-link page-btn" data-page="' + (current + 1) + '" href="#">';
        html += '<i class="fas fa-chevron-right"></i></a></li>';

        $('#paginationLinks').html(html);
        $('#paginationRow').show();
    }

    // Event: klik pagination
    $(document).on('click', '.page-btn', function (e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'));
        if (!page || page === currentPage) return;
        currentPage = page;
        loadEmployees();
        $('html, body').animate({ scrollTop: 0 }, 200);
    });

    // Event: search dengan debounce
    $('#searchInput').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            currentPage = 1;
            loadEmployees();
        }, 400);
    });

    // Event: ganti filter
    $('#filterBy').on('change', function () {
        currentPage = 1;
        loadEmployees();
    });

    // Event: ganti per page
    $('#perPage').on('change', function () {
        currentPage = 1;
        loadEmployees();
    });

    // Event: clear search
    $('#clearSearch').on('click', function () {
        $('#searchInput').val('');
        currentPage = 1;
        loadEmployees();
    });

    // Load awal
    loadEmployees();
});
</script>
@endpush

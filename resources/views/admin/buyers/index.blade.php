@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-users mr-2"></i>Manajemen User</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Summary card --}}
            <div class="row mb-3">
                <div class="col-md-4 col-6">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total User</span>
                            <span class="info-box-number" id="count-total">-</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-success">
                            <i class="fas fa-user-check"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">User Aktif</span>
                            <span class="info-box-number" id="count-active">-</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-secondary">
                            <i class="fas fa-user-slash"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Off</span>
                            <span class="info-box-number" id="count-inactive">-</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i> Daftar User
                    </h3>
                    <div class="card-tools">
                        <div class="btn-group btn-group-sm" id="filter-status">
                            <button class="btn btn-outline-secondary active" data-filter="all">Semua</button>
                            <button class="btn btn-outline-success" data-filter="active">Aktif</button>
                            <button class="btn btn-outline-secondary" data-filter="inactive">Off</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="mb-1">Dari Tanggal</label>
                            <input type="date" id="filter_date_from" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="mb-1">Sampai Tanggal</label>
                            <input type="date" id="filter_date_to" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="mb-1">Nama User</label>
                            <input type="text" id="filter_name" class="form-control" placeholder="Cari nama user...">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="btn-filter-user" class="btn btn-primary mr-2">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <button type="button" id="btn-reset-filter-user" class="btn btn-secondary">
                                <i class="fas fa-sync-alt mr-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <small id="filter-name-hint" class="text-muted d-block mb-2" style="display:none;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Jika nama diisi, filter tanggal diabaikan.
                    </small>
                    <div class="table-responsive">
                        <table id="table-users"
                               class="table table-bordered table-striped table-hover"
                               width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="6%">Avatar</th>
                                    <th>Nama / Email</th>
                                    <th width="10%">Level</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Bergabung</th>
                                    <th width="13%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function () {

    // ══════════════════════════════════════════════
    // DATATABLE
    // ══════════════════════════════════════════════
    var table = $('#table-users').DataTable({
        ajax: {
            url : '{{ url("users/data") }}',
            type: 'GET',
            data: function (d) {
                d.date_from = $('#filter_date_from').val();
                d.date_to   = $('#filter_date_to').val();
                d.name      = $('#filter_name').val();
            }
        },
        columns: [
            { data: 'no',      width: '5%' },
            { data: 'avatar',  width: '6%',  orderable: false, searchable: false },
            { data: 'name' },
            { data: 'level',   width: '10%' },
            { data: 'status',  width: '10%' },
            { data: 'joined',  width: '10%' },
            { data: 'action',  width: '13%', orderable: false, searchable: false },
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        responsive: true,
        drawCallback: function () {
            updateSummary();
        }
    });

    // ══════════════════════════════════════════════
    // FILTER TANGGAL & NAMA
    // ══════════════════════════════════════════════
    $('#btn-filter-user').on('click', function () {
        table.ajax.reload();
    });

    // Jika nama diisi, filter tanggal diabaikan
    function toggleDateFilterByName() {
        var hasName = $('#filter_name').val().trim() !== '';
        $('#filter_date_from, #filter_date_to').prop('disabled', hasName);
        $('#filter-name-hint').toggle(hasName);
    }

    $('#filter_name').on('input', toggleDateFilterByName);

    $('#filter_name').on('keypress', function (e) {
        if (e.which === 13) {
            table.ajax.reload();
        }
    });

    $('#btn-reset-filter-user').on('click', function () {
        var today = '{{ date('Y-m-d') }}';
        $('#filter_date_from, #filter_date_to').val(today).prop('disabled', false);
        $('#filter_name').val('');
        $('#filter-name-hint').hide();
        $('#filter-status button').removeClass('active');
        $('#filter-status button[data-filter="all"]').addClass('active');
        table.search('');
        table.ajax.reload();
    });

    // ══════════════════════════════════════════════
    // SUMMARY COUNT
    // ══════════════════════════════════════════════
    function updateSummary() {
        var rows     = table.rows({ search: 'applied' }).data();
        var total    = rows.length;
        var active   = 0;
        var inactive = 0;

        for (var i = 0; i < rows.length; i++) {
            if (rows[i].status.indexOf('badge-success') !== -1) active++;
            else inactive++;
        }

        $('#count-total').text(total);
        $('#count-active').text(active);
        $('#count-inactive').text(inactive);
    }

    // ══════════════════════════════════════════════
    // FILTER STATUS - INJECT KE SEARCH BOX
    // ══════════════════════════════════════════════
    $('#filter-status button').on('click', function () {
        $('#filter-status button').removeClass('active');
        $(this).addClass('active');

        var filter = $(this).data('filter');

        if (filter === 'active') {
            table.search('Aktif').draw();
        } else if (filter === 'inactive') {
            table.search('Off').draw();
        } else {
            table.search('').draw();
        }
    });

    // ══════════════════════════════════════════════
    // TOGGLE AKTIF / Off
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-toggle', function () {
        var id  = $(this).data('id');
        var btn = $(this);

        btn.prop('disabled', true);

        $.ajax({
            url : '{{ url("users/toggle") }}/' + id,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    table.ajax.reload(null, false);
                    toastr.success(res.message);
                } else {
                    toastr.error(res.message);
                }
            },
            error: function (xhr) {
                var msg = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                toastr.error(msg);
            },
            complete: function () {
                btn.prop('disabled', false);
            }
        });
    });

});
</script>
@endpush
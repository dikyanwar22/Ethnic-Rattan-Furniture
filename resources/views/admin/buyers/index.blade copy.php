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
                            <span class="info-box-text">Nonaktif</span>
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
                            <button class="btn btn-outline-secondary" data-filter="inactive">Nonaktif</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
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
    // FILTER STATUS - DIPERBAIKI
    // ══════════════════════════════════════════════
    $('#filter-status button').on('click', function () {
        $('#filter-status button').removeClass('active');
        $(this).addClass('active');

        var filter = $(this).data('filter');

        // Clear existing search functions
        $.fn.dataTable.ext.search.pop();

        if (filter === 'active') {
            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                // data[4] adalah kolom status (index 4)
                return data[4].indexOf('badge-success') !== -1;
            });
        } else if (filter === 'inactive') {
            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                // data[4] adalah kolom status (index 4)
                return data[4].indexOf('badge-secondary') !== -1;
            });
        }

        table.draw();
    });

    // ══════════════════════════════════════════════
    // TOGGLE AKTIF / NONAKTIF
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
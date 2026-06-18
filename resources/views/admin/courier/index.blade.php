@extends('layout.default')
@section('content')

<style>
/* ══════════════════════════════════════════
   FIX: Prevent horizontal scroll global
══════════════════════════════════════════ */
html, body {
    overflow-x: hidden !important;
    max-width: 100%;
}

/* ══════════════════════════════════════════
   TABLE RESPONSIVE
══════════════════════════════════════════ */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

#table-courier, #table-layanan {
    min-width: 600px; /* paksa tabel scroll horizontal di dalam wrapper, bukan body */
}

/* ══════════════════════════════════════════
   KOLOM AKSI: susun tombol jadi rapi & tidak melebar
══════════════════════════════════════════ */
#table-courier td:last-child,
#table-courier th:last-child {
    white-space: nowrap;
}

.aksi-wrapper {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-wrap: nowrap;
}

.aksi-wrapper .btn-layanan {
    font-size: 11px;
    padding: 4px 8px;
}

/* ══════════════════════════════════════════
   MOBILE: perkecil elemen, modal full-width
══════════════════════════════════════════ */
@media (max-width: 576px) {
    .content-header h1 {
        font-size: 18px;
    }
    .card-body {
        padding: 10px;
    }

    /* Modal full-screen di HP biar nyaman */
    .modal-dialog {
        margin: 8px;
        max-width: calc(100% - 16px);
    }
    .modal-dialog.modal-lg {
        max-width: calc(100% - 16px);
    }

    /* Form layanan: stack vertikal di HP */
    #modalLayanan .row > [class*="col-"] {
        margin-bottom: 8px;
    }

    /* Tombol aksi lebih kecil di HP */
    .aksi-wrapper .btn {
        font-size: 11px;
        padding: 4px 6px;
    }
    .aksi-wrapper .btn-layanan span {
        display: none; /* sembunyikan text "Layanan", sisakan icon saja */
    }

    /* DataTables search/length: stack di HP */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        text-align: left !important;
        margin-bottom: 8px;
    }
    .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        margin-left: 0 !important;
    }
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-truck mr-2"></i>Kurir</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-primary" id="btn-tambah">
                        <i class="fas fa-plus mr-1"></i> Tambah Kurir
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Tabel Kurir --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Daftar Kurir</h3>
                </div>
                <div class="card-body">
                 <div class="table-responsive">
                    <table id="table-courier" class="table table-bordered table-striped table-hover" width="100%">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Kurir</th>
                                <th width="12%">Layanan</th>
                                <th width="10%">Status</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

{{-- ══════════════════════════════════════════
     MODAL TAMBAH / EDIT KURIR
══════════════════════════════════════════ --}}
<div class="modal fade" id="modalKurir" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="modalKurirTitle">Tambah Kurir</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="kurir_id">
                <div class="form-group">
                    <label>Nama Kurir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kurir_name" placeholder="Contoh: JNE">
                    <small class="text-danger d-none" id="err_kurir_name">Nama wajib diisi</small>
                </div>
                <div class="form-group">
                    <label>Kode <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="kurir_code"
                           placeholder="Contoh: jne" style="text-transform:lowercase;">
                    <small class="text-muted">Huruf kecil, tanpa spasi</small>
                    <small class="text-danger d-none" id="err_kurir_code">Kode wajib diisi</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-save-kurir">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════
     MODAL HAPUS KURIR
══════════════════════════════════════════ --}}
<div class="modal fade" id="modalDeleteKurir" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Kurir</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-2"></i>
                <p>Yakin hapus kurir <strong id="delete_kurir_name"></strong>?</p>
                <p class="text-muted small">Semua layanan kurir ini juga akan terhapus.</p>
                <input type="hidden" id="delete_kurir_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-delete-kurir">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════
     MODAL LAYANAN
══════════════════════════════════════════ --}}
<div class="modal fade" id="modalLayanan" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">
                    <i class="fas fa-list mr-1"></i>
                    Layanan Kurir — <span id="layanan_kurir_name"></span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="layanan_courier_id">

                {{-- Form tambah/edit layanan --}}
                <div class="card card-outline card-primary mb-3">
                    <div class="card-header">
                        <h6 class="card-title mb-0" id="form-layanan-title">
                            <i class="fas fa-plus mr-1"></i> Tambah Layanan
                        </h6>
                    </div>
                    <div class="card-body">
                        <input type="hidden" id="layanan_id">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nama Layanan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="layanan_service"
                                           placeholder="REG" style="text-transform:uppercase;">
                                    <small class="text-danger d-none" id="err_layanan_service">Wajib diisi</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Harga/Kg <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control" id="layanan_price_per_kg"
                                               placeholder="10000" min="0">
                                    </div>
                                    <small class="text-danger d-none" id="err_layanan_price">Wajib diisi</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Harga Minimum <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control" id="layanan_min_price"
                                               placeholder="8000" min="0">
                                    </div>
                                    <small class="text-danger d-none" id="err_layanan_min">Wajib diisi</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Estimasi</label>
                                    <input type="text" class="form-control" id="layanan_estimated"
                                           placeholder="2-3 hari">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm" id="btn-save-layanan">
                                <i class="fas fa-save mr-1"></i> Simpan Layanan
                            </button>
                            <button class="btn btn-secondary btn-sm d-none" id="btn-cancel-edit-layanan">
                                <i class="fas fa-times mr-1"></i> Batal Edit
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tabel layanan --}}
                <div class="table-responsive">
                <table class="table table-bordered table-sm" id="table-layanan">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Layanan</th>
                            <th>Harga/Kg</th>
                            <th>Min. Harga</th>
                            <th>Estimasi</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="layanan-list">
                        <tr>
                            <td colspan="6" class="text-center text-muted">Memuat...</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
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

    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    // ══════════════════════════════════════════════
    // DATATABLE KURIR
    // ══════════════════════════════════════════════
    var table = $('#table-courier').DataTable({
        ajax: { url: '{{ url("Menu/setting/data") }}', type: 'GET' },
        columns: [
            { data: 'no',      width: '5%' },
            { data: 'name' },
            { data: 'layanan', width: '12%' },
            { data: 'status',  width: '10%' },
            { data: 'action',  orderable: false, searchable: false },
        ],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
        responsive: true,
    });

    // ══════════════════════════════════════════════
    // MODAL TAMBAH KURIR
    // ══════════════════════════════════════════════
    $('#btn-tambah').on('click', function () {
        $('#modalKurirTitle').text('Tambah Kurir');
        $('#kurir_id').val('');
        $('#kurir_name').val('');
        $('#kurir_code').val('');
        $('.text-danger[id^="err_kurir"]').addClass('d-none');
        $('#modalKurir').modal('show');
    });

    // ══════════════════════════════════════════════
    // MODAL EDIT KURIR
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-edit', function () {
        $('#modalKurirTitle').text('Edit Kurir');
        $('#kurir_id').val($(this).data('id'));
        $('#kurir_name').val($(this).data('name'));
        $('#kurir_code').val($(this).data('code'));
        $('.text-danger[id^="err_kurir"]').addClass('d-none');
        $('#modalKurir').modal('show');
    });

    // ══════════════════════════════════════════════
    // RESET MODAL KURIR
    // ══════════════════════════════════════════════
    $('#modalKurir').on('hidden.bs.modal', function () {
        $('#btn-save-kurir').prop('disabled', false)
            .html('<i class="fas fa-save mr-1"></i> Simpan');
    });

    // ══════════════════════════════════════════════
    // SIMPAN KURIR
    // ══════════════════════════════════════════════
    $('#btn-save-kurir').on('click', function () {
        var name = $('#kurir_name').val().trim();
        var code = $('#kurir_code').val().trim();
        var valid = true;

        if (!name) { $('#err_kurir_name').removeClass('d-none'); valid = false; }
        else        { $('#err_kurir_name').addClass('d-none'); }

        if (!code) { $('#err_kurir_code').removeClass('d-none'); valid = false; }
        else        { $('#err_kurir_code').addClass('d-none'); }

        if (!valid) return;

        var id  = $('#kurir_id').val();
        var url = id
            ? '{{ url("Menu/setting/update") }}/' + id
            : '{{ url("Menu/setting/store") }}';

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: url, type: 'POST',
            data: { _token: '{{ csrf_token() }}', name: name, code: code },
            success: function (res) {
                if (res.success) {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                    $('#modalKurir').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function (xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                var msg = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    if (errors.code) msg = errors.code[0];
                    else if (errors.name) msg = errors.name[0];
                }
                toastr.error(msg);
            }
        });
    });

    // ══════════════════════════════════════════════
    // TOGGLE AKTIF / NONAKTIF
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-toggle', function () {
        var id = $(this).data('id');
        $.ajax({
            url: '{{ url("Menu/setting/toggle") }}/' + id,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            }
        });
    });

    // ══════════════════════════════════════════════
    // HAPUS KURIR
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-delete', function () {
        $('#delete_kurir_id').val($(this).data('id'));
        $('#delete_kurir_name').text($(this).data('name'));
        $('#modalDeleteKurir').modal('show');
    });

    $('#btn-confirm-delete-kurir').on('click', function () {
        var id  = $('#delete_kurir_id').val();
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');

        $.ajax({
            url: '{{ url("Menu/setting/delete") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    btn.prop('disabled', false).html('<i class="fas fa-trash mr-1"></i> Hapus');
                    $('#modalDeleteKurir').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function () {
                btn.prop('disabled', false).html('<i class="fas fa-trash mr-1"></i> Hapus');
                toastr.error('Terjadi kesalahan');
            }
        });
    });

    $('#modalDeleteKurir').on('hidden.bs.modal', function () {
        $('#btn-confirm-delete-kurir').prop('disabled', false)
            .html('<i class="fas fa-trash mr-1"></i> Hapus');
    });

    // ══════════════════════════════════════════════
    // BUKA MODAL LAYANAN
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-layanan', function () {
        var courierId   = $(this).data('id');
        var courierName = $(this).data('name');

        $('#layanan_courier_id').val(courierId);
        $('#layanan_kurir_name').text(courierName);
        $('#layanan_id').val('');
        $('#layanan_service').val('');
        $('#layanan_price_per_kg').val('');
        $('#layanan_min_price').val('');
        $('#layanan_estimated').val('');
        $('#form-layanan-title').html('<i class="fas fa-plus mr-1"></i> Tambah Layanan');
        $('#btn-cancel-edit-layanan').addClass('d-none');

        loadLayanan(courierId);
        $('#modalLayanan').modal('show');
    });

    // ══════════════════════════════════════════════
    // LOAD LAYANAN
    // ══════════════════════════════════════════════
    function loadLayanan(courierId) {
        $('#layanan-list').html('<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Memuat...</td></tr>');

        $.ajax({
            url: '{{ url("Menu/setting/services") }}/' + courierId,
            type: 'GET',
            success: function (res) {
                if (!res.data || res.data.length === 0) {
                    $('#layanan-list').html('<tr><td colspan="6" class="text-center text-muted">Belum ada layanan</td></tr>');
                    return;
                }

                var html = '';
                $.each(res.data, function (i, item) {
                    html += '<tr>';
                    html += '<td>' + (i + 1) + '</td>';
                    html += '<td><span class="badge badge-primary">' + item.service + '</span></td>';
                    html += '<td>' + formatRupiah(item.price_per_kg) + '/kg</td>';
                    html += '<td>' + formatRupiah(item.min_price) + '</td>';
                    html += '<td>' + (item.estimated_days || '<span class="text-muted">-</span>') + '</td>';
                    html += '<td>';
                    html += '  <button class="btn btn-xs btn-warning btn-edit-layanan mr-1"';
                    html += '    data-id="' + item.id + '"';
                    html += '    data-service="' + item.service + '"';
                    html += '    data-price="' + item.price_per_kg + '"';
                    html += '    data-min="' + item.min_price + '"';
                    html += '    data-est="' + (item.estimated_days || '') + '">';
                    html += '    <i class="fas fa-edit"></i>';
                    html += '  </button>';
                    html += '  <button class="btn btn-xs btn-danger btn-delete-layanan"';
                    html += '    data-id="' + item.id + '"';
                    html += '    data-service="' + item.service + '">';
                    html += '    <i class="fas fa-trash"></i>';
                    html += '  </button>';
                    html += '</td>';
                    html += '</tr>';
                });

                $('#layanan-list').html(html);
            }
        });
    }

    // ══════════════════════════════════════════════
    // SIMPAN LAYANAN
    // ══════════════════════════════════════════════
    $('#btn-save-layanan').on('click', function () {
        var service   = $('#layanan_service').val().trim();
        var price     = $('#layanan_price_per_kg').val().trim();
        var minPrice  = $('#layanan_min_price').val().trim();
        var estimated = $('#layanan_estimated').val().trim();
        var valid     = true;

        if (!service) { $('#err_layanan_service').removeClass('d-none'); valid = false; }
        else           { $('#err_layanan_service').addClass('d-none'); }

        if (!price) { $('#err_layanan_price').removeClass('d-none'); valid = false; }
        else         { $('#err_layanan_price').addClass('d-none'); }

        if (!minPrice) { $('#err_layanan_min').removeClass('d-none'); valid = false; }
        else            { $('#err_layanan_min').addClass('d-none'); }

        if (!valid) return;

        var layananId  = $('#layanan_id').val();
        var courierId  = $('#layanan_courier_id').val();
        var url        = layananId
            ? '{{ url("Menu/setting/services/update") }}/' + layananId
            : '{{ url("Menu/setting/services/store") }}';

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');

        $.ajax({
            url: url, type: 'POST',
            data: {
                _token         : '{{ csrf_token() }}',
                courier_id     : courierId,
                service        : service,
                price_per_kg   : price,
                min_price      : minPrice,
                estimated_days : estimated || null,
            },
            success: function (res) {
                if (res.success) {
                    btn.prop('disabled', false)
                       .html('<i class="fas fa-save mr-1"></i> Simpan Layanan');

                    // Reset form
                    $('#layanan_id').val('');
                    $('#layanan_service').val('');
                    $('#layanan_price_per_kg').val('');
                    $('#layanan_min_price').val('');
                    $('#layanan_estimated').val('');
                    $('#form-layanan-title').html('<i class="fas fa-plus mr-1"></i> Tambah Layanan');
                    $('#btn-cancel-edit-layanan').addClass('d-none');

                    loadLayanan(courierId);
                    table.ajax.reload(); // update badge jumlah layanan
                    toastr.success(res.message);
                }
            },
            error: function () {
                btn.prop('disabled', false)
                   .html('<i class="fas fa-save mr-1"></i> Simpan Layanan');
                toastr.error('Terjadi kesalahan');
            }
        });
    });

    // ══════════════════════════════════════════════
    // EDIT LAYANAN — isi form
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-edit-layanan', function () {
        $('#layanan_id').val($(this).data('id'));
        $('#layanan_service').val($(this).data('service'));
        $('#layanan_price_per_kg').val($(this).data('price'));
        $('#layanan_min_price').val($(this).data('min'));
        $('#layanan_estimated').val($(this).data('est'));
        $('#form-layanan-title').html('<i class="fas fa-edit mr-1"></i> Edit Layanan');
        $('#btn-cancel-edit-layanan').removeClass('d-none');

        // Scroll ke form
        $('#layanan_service').focus();
    });

    // Batal edit layanan
    $('#btn-cancel-edit-layanan').on('click', function () {
        $('#layanan_id').val('');
        $('#layanan_service').val('');
        $('#layanan_price_per_kg').val('');
        $('#layanan_min_price').val('');
        $('#layanan_estimated').val('');
        $('#form-layanan-title').html('<i class="fas fa-plus mr-1"></i> Tambah Layanan');
        $(this).addClass('d-none');
    });

    // ══════════════════════════════════════════════
    // HAPUS LAYANAN
    // ══════════════════════════════════════════════
    $(document).on('click', '.btn-delete-layanan', function () {
        var id       = $(this).data('id');
        var service  = $(this).data('service');
        var courierId = $('#layanan_courier_id').val();

        if (!confirm('Yakin hapus layanan ' + service + '?')) return;

        $.ajax({
            url : '{{ url("Menu/setting/services/delete") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    loadLayanan(courierId);
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function () {
                toastr.error('Gagal menghapus layanan');
            }
        });
    });

    // Auto uppercase layanan
    $('#layanan_service').on('input', function () {
        $(this).val($(this).val().toUpperCase());
    });

    // Auto lowercase kode kurir
    $('#kurir_code').on('input', function () {
        $(this).val($(this).val().toLowerCase().replace(/\s/g, ''));
    });

});
</script>
@endpush
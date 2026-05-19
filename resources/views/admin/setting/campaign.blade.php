@extends('layout.default')

@section('content')

<div class="content-wrapper">

    {{-- HEADER --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-bullhorn mr-2"></i>Manajemen Campaign</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-primary" id="btn-add">
                        <i class="fas fa-plus mr-1"></i> Tambah Campaign
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTENT --}}
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i> Daftar Campaign
                    </h3>
                </div>

                <div class="card-body">
                <div class="table-responsive">
                    <table id="table-campaign" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Campaign</th>
                                <th width="12%">Tipe</th>
                                <th width="15%">Mulai</th>
                                <th width="15%">Selesai</th>
                                <th width="10%">Status</th>
                                <th width="8%">Aktif</th>
                                <th width="12%">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            </div>
        </div>
    </section>

</div>

{{-- MODAL ADD/EDIT --}}
<div class="modal fade" id="modalCampaign">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">
                    <i class="fas fa-bullhorn mr-1"></i> <span id="modal-title">Tambah Campaign</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="campaign_id">
                <input type="hidden" id="is_edit" value="0">

                <div class="form-group">
                    <label>Nama Campaign <span class="text-danger">*</span></label>
                    <input type="text" id="campaign_name" class="form-control" placeholder="Contoh: Flash Sale Lebaran">
                </div>

                <div class="form-group">
                    <label>Tipe <span class="text-danger">*</span></label>
                    <select id="campaign_type" class="form-control">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="flash_sale">Flash Sale</option>
                        <option value="popular">Popular</option>
                        <option value="terlaris">Terlaris</option>
                        <option value="promo">Promo</option>
                    </select>
                    <small class="text-muted">Tipe campaign yang akan ditampilkan di homepage</small>
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai <small class="text-muted">(Opsional)</small></label>
                    <input type="datetime-local" id="campaign_start" class="form-control">
                    <small class="text-muted">Kosongkan jika campaign bersifat permanen</small>
                </div>

                <div class="form-group">
                    <label>Tanggal Selesai <small class="text-muted">(Opsional)</small></label>
                    <input type="datetime-local" id="campaign_end" class="form-control">
                    <small class="text-muted">Kosongkan jika campaign bersifat permanen</small>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button class="btn btn-primary" id="btn-save">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // ── DATATABLE ──────────────────────────────────────────
    var table = $('#table-campaign').DataTable({
        ajax: {
            url: '{{ url("Menu/setting/campaign/data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'no' },
            { data: 'name' },
            { data: 'type' },
            { data: 'start_date' },
            { data: 'end_date' },
            { data: 'status', orderable: false, searchable: false },
            { data: 'is_active', orderable: false, searchable: false }, // ← TAMBAH
            { data: 'action', orderable: false, searchable: false },
        ],
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // ── TOGGLE ACTIVE/INACTIVE ─────────────────────────────
    $(document).on('change', '.toggle-active', function () {
        let id = $(this).data('id');
        let isChecked = $(this).is(':checked');
        let toggle = $(this);

        $.ajax({
            url: '{{ url("Menu/setting/campaign/toggle") }}/' + id,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                toastr.success(res.message);
            },
            error: function (xhr) {
                // Kembalikan toggle jika gagal
                toggle.prop('checked', !isChecked);
                toastr.error('Gagal mengubah status campaign');
            }
        });
    });

    // ── BUKA MODAL TAMBAH ──────────────────────────────────
    $('#btn-add').click(function () {
        $('#is_edit').val('0');
        $('#modal-title').text('Tambah Campaign');
        $('.modal-header').removeClass('bg-warning').addClass('bg-primary');
        $('#btn-save').removeClass('btn-warning').addClass('btn-primary');
        
        // Reset form
        $('#campaign_id').val('');
        $('#campaign_name').val('');
        $('#campaign_type').val('');
        $('#campaign_start').val('');
        $('#campaign_end').val('');

        $('#modalCampaign').modal('show');
    });

    // ── BUKA MODAL EDIT ────────────────────────────────────
    $(document).on('click', '.btn-edit', function () {
        let id    = $(this).data('id');
        let name  = $(this).data('name');
        let type  = $(this).data('type');
        let start = $(this).data('start');
        let end   = $(this).data('end');

        // Ubah format ke datetime-local (YYYY-MM-DDTHH:mm)
        let toLocal = (dt) => {
            if (!dt || dt === 'null') return '';
            return dt.replace(' ', 'T').substring(0, 16);
        };

        $('#is_edit').val('1');
        $('#modal-title').text('Edit Campaign');
        $('.modal-header').removeClass('bg-primary').addClass('bg-warning');
        $('#btn-save').removeClass('btn-primary').addClass('btn-warning');

        $('#campaign_id').val(id);
        $('#campaign_name').val(name);
        $('#campaign_type').val(type);
        $('#campaign_start').val(toLocal(start));
        $('#campaign_end').val(toLocal(end));

        $('#modalCampaign').modal('show');
    });

    // ── RESET MODAL ────────────────────────────────────────
    $('#modalCampaign').on('hidden.bs.modal', function () {
        $('#btn-save')
            .prop('disabled', false)
            .html('<i class="fas fa-save mr-1"></i> Simpan');
    });

    // ── SIMPAN (CREATE/UPDATE) ─────────────────────────────
    $('#btn-save').click(function () {
        let isEdit = $('#is_edit').val() === '1';
        let id     = $('#campaign_id').val();
        let name   = $('#campaign_name').val().trim();
        let type   = $('#campaign_type').val();
        let start  = $('#campaign_start').val();
        let end    = $('#campaign_end').val();

        // Validasi
        if (!name) {
            toastr.error('Nama campaign wajib diisi');
            return;
        }
        if (!type) {
            toastr.error('Tipe campaign wajib dipilih');
            return;
        }
        if ((start && end) && start >= end) {
            toastr.error('Tanggal selesai harus lebih dari tanggal mulai');
            return;
        }

        let btn = $(this);
        btn.prop('disabled', true)
           .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        let url = isEdit 
            ? '{{ url("Menu/setting/campaign/update") }}/' + id
            : '{{ url("Menu/setting/campaign/store") }}';

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token     : '{{ csrf_token() }}',
                name       : name,
                type       : type,
                start_date : start || null,
                end_date   : end || null,
            },
            success: function (res) {
                btn.prop('disabled', false)
                   .html('<i class="fas fa-save mr-1"></i> Simpan');

                table.ajax.reload();
                toastr.success(res.message);
                $('#modalCampaign').modal('hide');
            },
            error: function (xhr) {
                btn.prop('disabled', false)
                   .html('<i class="fas fa-save mr-1"></i> Simpan');

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = Object.values(errors).flat().join('<br>');
                    toastr.error(msg, 'Validasi Gagal', { escapeHtml: false });
                } else {
                    toastr.error('Terjadi kesalahan server');
                }
            }
        });
    });

    // ── DELETE ─────────────────────────────────────────────
    $(document).on('click', '.btn-delete', function () {
        let id   = $(this).data('id');
        let name = $(this).data('name');

        Swal.fire({
            title: 'Hapus Campaign?',
            html: `Campaign <strong>${name}</strong> akan dihapus permanen.<br>Pastikan tidak ada produk yang terhubung.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("Menu/setting/campaign/delete") }}/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (res) {
                        table.ajax.reload();
                        toastr.success(res.message);
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('Gagal menghapus campaign');
                        }
                    }
                });
            }
        });
    });

});
</script>
@endpush
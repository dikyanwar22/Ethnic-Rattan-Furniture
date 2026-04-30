@extends('layout.default')

@section('content')

<div class="content-wrapper">

    {{-- HEADER --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-bolt mr-2"></i>Flash Sale</h1>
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
                        <i class="fas fa-list mr-1"></i> Daftar Campaign Flash Sale
                    </h3>
                </div>

                <div class="card-body">
                <div class="table-responsive">
                    <table id="table-flashsale" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th width="18%">Mulai</th>
                                <th width="18%">Selesai</th>
                                <th width="10%">Status</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalFlashSale">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">
                    <i class="fas fa-edit mr-1"></i> Edit Flash Sale
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="fs_id">

                <div class="form-group">
                    <label>Nama Campaign <span class="text-danger">*</span></label>
                    <input type="text" id="fs_name" class="form-control" placeholder="Nama campaign...">
                </div>

                <div class="form-group" hidden>
                    <label>Tipe <span class="text-danger">*</span></label>
                    <select id="fs_type" class="form-control">
                        <option value="flash_sale">flash_sale</option>
                        <option value="discount">discount</option>
                        <option value="promo">promo</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="fs_start" class="form-control">
                </div>

                <div class="form-group">
                    <label>Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="datetime-local" id="fs_end" class="form-control">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button class="btn btn-warning text-white" id="btn-fs-save">
                    <i class="fas fa-save mr-1"></i> Update
                </button>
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

    // ── DATATABLE ──────────────────────────────────────────
    var table = $('#table-flashsale').DataTable({
        ajax: {
            url: '{{ url("Menu/setting/flash_sale/data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'no',         width: '5%' },
            { data: 'name' },
            { data: 'start_date', width: '18%' },
            { data: 'end_date',   width: '18%' },
            { data: 'status',     width: '10%', orderable: false, searchable: false },
            { data: 'action',     width: '10%', orderable: false, searchable: false },
        ],
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        }
    });

    // ── BUKA MODAL EDIT ────────────────────────────────────
    $(document).on('click', '.btn-edit', function () {
        let id    = $(this).data('id');
        let name  = $(this).data('name');
        let type  = $(this).data('type');
        let start = $(this).data('start'); // "2026-04-28 10:32:41"
        let end   = $(this).data('end');

        // Ubah format ke datetime-local (YYYY-MM-DDTHH:mm)
        let toLocal = (dt) => dt ? dt.replace(' ', 'T').substring(0, 16) : '';

        $('#fs_id').val(id);
        $('#fs_name').val(name);
        $('#fs_type').val(type);
        $('#fs_start').val(toLocal(start));
        $('#fs_end').val(toLocal(end));

        $('#modalFlashSale').modal('show');
    });

    // ── RESET MODAL ────────────────────────────────────────
    $('#modalFlashSale').on('hidden.bs.modal', function () {
        $('#btn-fs-save')
            .prop('disabled', false)
            .html('<i class="fas fa-save mr-1"></i> Update');
    });

    // ── SIMPAN UPDATE ──────────────────────────────────────
    $('#btn-fs-save').click(function () {
        let id    = $('#fs_id').val();
        let name  = $('#fs_name').val().trim();
        let type  = $('#fs_type').val();
        let start = $('#fs_start').val();
        let end   = $('#fs_end').val();

        // Validasi sederhana
        if (!name) {
            toastr.error('Nama campaign wajib diisi');
            return;
        }
        if (!start || !end) {
            toastr.error('Tanggal mulai & selesai wajib diisi');
            return;
        }
        if (start >= end) {
            toastr.error('Tanggal selesai harus lebih dari tanggal mulai');
            return;
        }

        let btn = $(this);
        btn.prop('disabled', true)
           .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ url("Menu/setting/flash_sale/update") }}/' + id,
            type: 'POST',
            data: {
                _token    : '{{ csrf_token() }}',
                name      : name,
                type      : type,
                start_date: start,
                end_date  : end,
            },
            success: function (res) {
                btn.prop('disabled', false)
                   .html('<i class="fas fa-save mr-1"></i> Update');

                table.ajax.reload();
                toastr.success(res.message || 'Berhasil diupdate');
                $('#modalFlashSale').modal('hide');
            },
            error: function (xhr) {
                btn.prop('disabled', false)
                   .html('<i class="fas fa-save mr-1"></i> Update');

                // Tampilkan pesan validasi Laravel jika ada
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = Object.values(errors).flat().join('<br>');
                    toastr.error(msg, 'Validasi Gagal', { allowHtml: true });
                } else {
                    toastr.error('Terjadi kesalahan server');
                }
            }
        });
    });

});
</script>
@endpush
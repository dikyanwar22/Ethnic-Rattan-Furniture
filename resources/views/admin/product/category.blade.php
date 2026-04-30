@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-tags mr-2"></i>Kategori Produk</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button class="btn btn-primary" id="btn-tambah-category">
                        <i class="fas fa-plus mr-1"></i> Tambah Kategori
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Daftar Kategori</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-category" class="table table-bordered table-striped table-hover" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Icon</th>
                                    <th>Slug</th>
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

{{-- Modal Tambah/Edit --}}
<div class="modal fade" id="modalCategory" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="modalCategoryTitle">Tambah Kategori</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="category_id">
                <div class="form-group">
                    <label>Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="category_name" placeholder="Masukkan nama kategori">
                    <small class="text-danger d-none" id="err_category_name">Nama kategori wajib diisi</small>
                </div>
                <div class="form-group">
                    <label>Icon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="icon" placeholder="Masukkan icon">
                    <small class="text-danger d-none" id="err_icon">Icon wajib diisi</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-save-category">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade" id="modalDeleteCategory" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Kategori</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-2"></i>
                <p>Yakin ingin menghapus kategori <strong id="delete_category_name"></strong>?</p>
                <input type="hidden" id="delete_category_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-delete-category">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- CSS - di dalam <head> -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<!-- JS - sebelum </body>, setelah jQuery -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function () {

    var table = $('#table-category').DataTable({
        ajax: {
            url: '{{ url("Menu/product/category/data") }}',
            type: 'GET',
        },
        columns: [
            { data: 'no',     width: '5%' },
            { data: 'name' },
            { data: 'icon' },
            { data: 'slug' },
            { data: 'action', orderable: false, searchable: false },
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        responsive: true,
    });

    // Buka modal tambah
    $('#btn-tambah-category').on('click', function () {
        $('#modalCategoryTitle').text('Tambah Kategori');
        $('#category_id').val('');
        $('#category_name').val('');
        $('#icon').val('');
        $('#err_category_name').addClass('d-none');
        $('#modalCategory').modal('show');
    });

    // Buka modal edit
    $(document).on('click', '.btn-edit-category', function () {
        $('#modalCategoryTitle').text('Edit Kategori');
        $('#category_id').val($(this).data('id'));
        $('#category_name').val($(this).data('name'));
        $('#err_category_name').addClass('d-none');
        $('#icon').val($(this).data('icon'));
        $('#err_icon').addClass('d-none');
        $('#modalCategory').modal('show');
    });

    // Simpan
$('#btn-save-category').on('click', function () {
    var name = $('#category_name').val().trim();
    var icon = $('#icon').val().trim();

    if (!name) {
        $('#err_category_name').removeClass('d-none');
        return;
    }
    $('#err_category_name').addClass('d-none');

    if (!icon) {
        $('#err_icon').removeClass('d-none');
        return;
    }
    $('#err_icon').addClass('d-none');

    var id  = $('#category_id').val();
    var url = id
        ? '{{ url("Menu/product/category/update") }}/' + id
        : '{{ url("Menu/product/category/store") }}';

    var btn = $(this);
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

    $.ajax({
        url: url,
        type: 'POST',
        data: { 
            _token: '{{ csrf_token() }}', 
            name: name,
            icon: icon
        },
        success: function (res) {
            console.log(res);
            if (res.success) {
                table.ajax.reload();
                toastr.success(res.message);

                // ── FIX: reset button SEBELUM hide modal ──────
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');

                // Reset form
                $('#category_id').val('');
                $('#category_name').val('');
                $('#icon').val('');

                $('#modalCategory').modal('hide');
            }
        },
        error: function () {
            toastr.error('Terjadi kesalahan, coba lagi.');
            // ── FIX: reset button di error juga ──────────────
            btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
        }
        // ── Hapus complete, sudah ditangani di success & error
    });
});

    // Buka modal hapus
    $(document).on('click', '.btn-delete-category', function () {
        $('#delete_category_id').val($(this).data('id'));
        $('#delete_category_name').text($(this).data('name') || '');
        $('#modalDeleteCategory').modal('show');
    });

    // Konfirmasi hapus
    $('#btn-confirm-delete-category').on('click', function () {
        var id  = $('#delete_category_id').val();
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');

        $.ajax({
            url: '{{ url("Menu/product/category/delete") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    $('#modalDeleteCategory').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function () {
                toastr.error('Terjadi kesalahan, coba lagi.');
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-trash mr-1"></i> Hapus');
            }
        });
    });

});
</script>
@endpush
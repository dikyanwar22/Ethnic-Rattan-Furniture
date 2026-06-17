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
                    <label>Icon (Gambar) <span class="text-danger" id="icon_required_mark">*</span></label>
                    <input type="file" class="form-control" id="icon" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <small class="text-muted">Format: JPG, PNG, WEBP. Maks 2MB.</small>
                    <small class="text-danger d-none" id="err_icon">Icon wajib diisi</small>
                    <div class="mt-2">
                        <img id="icon_preview" src="" alt="Preview" style="display:none; width:60px; height:60px; object-fit:cover; border-radius:50%; border:1px solid #ddd;">
                    </div>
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
        $('#icon_preview').hide().attr('src', '');
        $('#icon_required_mark').show();
        $('#err_category_name').addClass('d-none');
        $('#err_icon').addClass('d-none');
        $('#modalCategory').modal('show');
    });

    // Buka modal edit
    $(document).on('click', '.btn-edit-category', function () {
        $('#modalCategoryTitle').text('Edit Kategori');
        $('#category_id').val($(this).data('id'));
        $('#category_name').val($(this).data('name'));
        $('#icon').val('');
        $('#err_category_name').addClass('d-none');
        $('#err_icon').addClass('d-none');
        $('#icon_required_mark').hide();

        var existingIcon = $(this).data('icon');
        if (existingIcon) {
            $('#icon_preview').attr('src', '{{ url("/") }}/' + existingIcon).show();
        } else {
            $('#icon_preview').hide().attr('src', '');
        }

        $('#modalCategory').modal('show');
    });

    // Preview gambar saat pilih file baru
    $(document).on('change', '#icon', function () {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#icon_preview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Simpan (tambah / update)
    $('#btn-save-category').on('click', function () {
        var name     = $('#category_name').val().trim();
        var iconFile = $('#icon')[0].files[0];
        var id       = $('#category_id').val();

        if (!name) {
            $('#err_category_name').removeClass('d-none');
            return;
        }
        $('#err_category_name').addClass('d-none');

        // Icon wajib hanya saat tambah baru
        if (!id && !iconFile) {
            $('#err_icon').removeClass('d-none').text('Icon wajib diisi');
            return;
        }
        $('#err_icon').addClass('d-none');

        var formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('name', name);
        if (iconFile) {
            formData.append('icon', iconFile);
        }

        var url = id
            ? '{{ url("Menu/product/category/update") }}/' + id
            : '{{ url("Menu/product/category/store") }}';

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    table.ajax.reload();
                    toastr.success(res.message);

                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');

                    $('#category_id').val('');
                    $('#category_name').val('');
                    $('#icon').val('');
                    $('#icon_preview').hide().attr('src', '');

                    $('#modalCategory').modal('hide');
                } else {
                    btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                    toastr.error(res.message || 'Terjadi kesalahan, coba lagi.');
                }
            },
            error: function (xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;
                    var firstKey = Object.keys(errors)[0];
                    toastr.error(errors[firstKey][0]);
                } else {
                    toastr.error('Terjadi kesalahan, coba lagi.');
                }
            }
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
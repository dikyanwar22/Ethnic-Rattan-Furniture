@extends('layout.default')

@section('content')

<div class="content-wrapper">
<!-- HEADER -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-images mr-2"></i>Carousel</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button class="btn btn-primary" id="btn-tambah">
                    <i class="fas fa-plus mr-1"></i> Tambah Carousel
                </button>
            </div>
        </div>
    </div>
</section>

<!-- CONTENT -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list mr-1"></i> Daftar Carousel
                </h3>
            </div>

            <div class="card-body">
            <div class="table-responsive">
                <table id="table-carousel" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Image</th>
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

<!-- MODAL -->

<div class="modal fade" id="modalCarousel">
    <div class="modal-dialog">
        <div class="modal-content">

        <div class="modal-header bg-primary">
            <h5 class="modal-title text-white">Tambah Carousel</h5>
            <button type="button" class="close text-white" data-dismiss="modal">
                <span>&times;</span>
            </button>
        </div>

        <div class="modal-body">
            <input type="hidden" id="carousel_id">

            <div class="form-group">
                <label>Upload Gambar</label>
                <input type="file" id="image" class="form-control">
                <small class="text-muted">JPG, PNG, WEBP - max 2MB</small>
            </div>

            <div class="text-center">
                <img id="preview" 
                     src="" 
                     style="max-width:100%; display:none; border-radius:8px; margin-top:10px;">
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button class="btn btn-primary" id="btn-save">
                <i class="fas fa-save mr-1"></i> Simpan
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

    // =========================
    // DATATABLE
    // =========================
    var table = $('#table-carousel').DataTable({
        ajax: {
            url: '{{ url("Menu/setting/carousel/data") }}',
            type: 'GET'
        },
        columns: [
            { data: 'no', width: '5%' },
            { data: 'image' },
            { data: 'action', orderable: false, searchable: false }
        ],
        responsive: true
    });

    // =========================
    // TAMBAH
    // =========================
    $('#btn-tambah').click(function () {
        $('#carousel_id').val('');
        $('#image').val('');
        $('#preview').hide();
        $('.modal-title').text('Tambah Carousel');
        $('#modalCarousel').modal('show');
    });

    // =========================
    // EDIT
    // =========================
    $(document).on('click', '.btn-edit', function () {

        let id = $(this).data('id');
        let image = $(this).data('image');

        $('#carousel_id').val(id);
        $('#image').val('');

        if (image) {
            $('#preview').attr('src', image).show();
        }

        $('.modal-title').text('Edit Carousel');
        $('#modalCarousel').modal('show');
    });

    $('#modalCarousel').on('hidden.bs.modal', function () {
    $('#btn-save')
        .prop('disabled', false)
        .html('<i class="fas fa-save mr-1"></i> Simpan');
    $('#image').val('');
    $('#preview').hide();
});

    // =========================
    // PREVIEW IMAGE
    // =========================
    $('#image').on('change', function () {
        let file = this.files[0];

        if (file) {
            let reader = new FileReader();

            reader.onload = function(e) {
                $('#preview')
                    .attr('src', e.target.result)
                    .show();
            }

            reader.readAsDataURL(file);
        }
    });

    // =========================
    // SAVE
    // =========================
$('#btn-save').click(function () {

let id    = $('#carousel_id').val();
let image = $('#image')[0].files[0];

if (!image && !id) {
    toastr.error('Gambar wajib diupload');
    return;
}

let formData = new FormData();
formData.append('_token', '{{ csrf_token() }}');

if (image) {
    formData.append('image', image);
}

let url = id
    ? '{{ url("Menu/setting/carousel/update") }}/' + id
    : '{{ url("Menu/setting/carousel/store") }}';

let btn = $(this);
btn.prop('disabled', true)
   .html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

$.ajax({
    url: url,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,

    success: function (res) {
        // ── FIX: reset button SEBELUM hide modal ──────────
        btn.prop('disabled', false)
           .html('<i class="fas fa-save mr-1"></i> Simpan');

        $('#carousel_id').val('');
        $('#image').val('');
        $('#preview').hide();

        table.ajax.reload();
        toastr.success(res.message || 'Berhasil disimpan');
        $('#modalCarousel').modal('hide');
    },

    error: function () {
        toastr.error('Terjadi kesalahan');
        // ── FIX: reset button di error juga ───────────────
        btn.prop('disabled', false)
           .html('<i class="fas fa-save mr-1"></i> Simpan');
    }
    // ── Hapus complete ─────────────────────────────────────
});
});

    // =========================
    // DELETE
    // =========================
    $(document).on('click', '.btn-delete', function () {

        let id = $(this).data('id');

        if (confirm('Yakin hapus data?')) {

            $.ajax({
                url: '{{ url("Menu/setting/carousel/delete") }}/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },

                success: function () {
                    table.ajax.reload();
                    toastr.success('Berhasil dihapus');
                },

                error: function () {
                    toastr.error('Gagal hapus');
                }
            });
        }
    });

});
</script>

@endpush

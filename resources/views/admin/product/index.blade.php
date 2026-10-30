@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-box mr-2"></i>Produk</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('product.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Tambah Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Alert sukses/error --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-times-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Daftar Produk</h3>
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
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="button" id="btn-filter-product" class="btn btn-primary mr-2">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <button type="button" id="btn-reset-filter-product" class="btn btn-secondary">
                            <i class="fas fa-sync-alt mr-1"></i> Reset
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table-product" class="table table-bordered table-striped table-hover" width="100%">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="7%">Foto</th>
                                <th>Nama Produk</th>
                                <th>Campaign</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Diskon</th>
                                <th width="7%">Stok</th>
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

{{-- Modal Hapus --}}
<div class="modal fade" id="modalDeleteProduct" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Produk</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-2"></i>
                <p>Yakin hapus produk <strong id="delete_product_name"></strong>?</p>
                <p class="text-muted small">Foto produk juga akan ikut terhapus.</p>
                <input type="hidden" id="delete_product_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-delete-product">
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

    var table = $('#table-product').DataTable({
        ajax: {
            url: '{{ url("Menu/product/items/data") }}',
            type: 'GET',
            data: function (d) {
                d.date_from = $('#filter_date_from').val();
                d.date_to   = $('#filter_date_to').val();
            }
        },
        columns: [
            { data: 'no',        width: '5%' },
            { data: 'image',     orderable: false, searchable: false },
            { data: 'name' },
            { data: 'campaign' },
            { data: 'category' },
            { data: 'price' },
            { data: 'price_disc' },
            { data: 'stock' },
            { data: 'preorder',  orderable: false },
            { data: 'action',    orderable: false, searchable: false },
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        responsive: true,
    });

    // Filter tanggal
    $('#btn-filter-product').on('click', function () {
        table.ajax.reload();
    });

    // Reset filter ke hari ini
    $('#btn-reset-filter-product').on('click', function () {
        var today = '{{ date('Y-m-d') }}';
        $('#filter_date_from').val(today);
        $('#filter_date_to').val(today);
        table.ajax.reload();
    });

    // Buka modal hapus
    $(document).on('click', '.btn-delete-product', function () {
        $('#delete_product_id').val($(this).data('id'));
        $('#delete_product_name').text($(this).data('name'));
        $('#modalDeleteProduct').modal('show');
    });

    // Konfirmasi hapus
    $('#btn-confirm-delete-product').on('click', function () {
        var id = $('#delete_product_id').val();
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');

        $.ajax({
            url: '{{ url("Menu/product/items") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    $('#modalDeleteProduct').modal('hide');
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
@extends('layout.default')

@section('content')

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-envelope mr-2"></i>Inbox Pesan</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <span class="badge badge-primary px-3 py-2" style="font-size:13px;" id="badge-total">
                        <i class="fas fa-inbox mr-1"></i> Memuat...
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list mr-1"></i> Daftar Pesan Masuk
                    </h3>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-message" class="table table-bordered table-striped table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="4%"  class="text-center">No</th>
                                    <th width="15%">Nama</th>
                                    <th width="16%">Kontak</th>
                                    <th width="18%">Topik</th>
                                    <th>Pesan</th>
                                    <th width="14%" class="text-center">Waktu</th>
                                    <th width="9%"  class="text-center">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<!-- ══════════════════════════════════════
     MODAL DETAIL
══════════════════════════════════════ -->
<div class="modal fade" id="modalDetail">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">
                    <i class="fas fa-envelope-open mr-2"></i> Detail Pesan
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body p-0">

                <!-- Info pengirim -->
                <div class="bg-light px-4 py-3 border-bottom">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block mb-1"><i class="fas fa-user mr-1"></i> Nama</small>
                            <strong id="detail-nama" class="text-dark"></strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block mb-1"><i class="fas fa-phone mr-1"></i> Kontak</small>
                            <strong id="detail-kontak" class="text-dark"></strong>
                        </div>
                    </div>
                </div>

                <div class="bg-light px-4 py-3 border-bottom">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block mb-1"><i class="fas fa-tag mr-1"></i> Topik</small>
                            <span id="detail-topik"></span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block mb-1"><i class="fas fa-clock mr-1"></i> Waktu</small>
                            <span id="detail-waktu" class="text-dark" style="font-size:13px;"></span>
                        </div>
                    </div>
                </div>

                <!-- Isi pesan -->
                <div class="px-4 py-3">
                    <small class="text-muted d-block mb-2"><i class="fas fa-comment-alt mr-1"></i> Isi Pesan</small>
                    <div id="detail-pesan"
                         style="background:#f8f9fa; border-radius:8px; padding:14px 16px;
                                font-size:14px; color:#333; line-height:1.7; min-height:80px;
                                border:1px solid #e9ecef; white-space:pre-wrap;"></div>
                </div>

                <!-- IP -->
                <div class="px-4 pb-3">
                    <small class="text-muted"><i class="fas fa-globe mr-1"></i> IP Address: <code id="detail-ip"></code></small>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Tutup
                </button>
                <button class="btn btn-danger" id="btn-delete-modal">
                    <i class="fas fa-trash mr-1"></i> Hapus Pesan
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // ══════════════════════════════════════
    // DATATABLE
    // ══════════════════════════════════════
    var table = $('#table-message').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ url("Menu/setting/get_message") }}',
            type: 'GET'
        },
        columns: [
            { data: 'no',         className: 'text-center', orderable: false },
            { data: 'nama' },
            { data: 'kontak' },
            { data: 'topik' },
            { data: 'pesan' },
            { data: 'created_at', className: 'text-center text-nowrap' },
            { data: 'action',     className: 'text-center', orderable: false, searchable: false }
        ],
        language: {
            processing:  '<i class="fas fa-spinner fa-spin"></i> Memuat...',
            search:      'Cari:',
            lengthMenu:  'Tampilkan _MENU_ data',
            zeroRecords: '<div class="text-center py-3 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>Belum ada pesan masuk</div>',
            info:        'Menampilkan _START_ - _END_ dari _TOTAL_ pesan',
            paginate: { previous: '&laquo;', next: '&raquo;' }
        },
        order: [],
        responsive: true,
        drawCallback: function(settings) {
            var total = settings.fnRecordsTotal();
            $('#badge-total').html('<i class="fas fa-inbox mr-1"></i> Total: ' + total + ' Pesan');
        }
    });

    // ══════════════════════════════════════
    // DETAIL
    // ══════════════════════════════════════
    var currentId = null;

    $(document).on('click', '.btn-detail', function () {
        currentId = $(this).data('id');

        $('#detail-nama').text($(this).data('nama'));
        $('#detail-kontak').text($(this).data('kontak'));
        $('#detail-waktu').text($(this).data('waktu'));
        $('#detail-pesan').text($(this).data('pesan'));
        $('#detail-ip').text($(this).data('ip'));

        // Topik badge
        var topik = $(this).data('topik');
        var colorMap = {
            'Pesanan & Pengiriman' : 'primary',
            'Pembayaran & Tagihan' : 'warning',
            'Pengembalian Barang'  : 'danger',
            'Akun & Keamanan'      : 'dark',
            'Kemitraan Seller'     : 'success',
        };
        var color = colorMap[topik] || 'secondary';
        $('#detail-topik').html('<span class="badge badge-' + color + '">' + topik + '</span>');

        $('#modalDetail').modal('show');
    });

    // ══════════════════════════════════════
    // DELETE — dari tombol tabel
    // ══════════════════════════════════════
    $(document).on('click', '.btn-delete', function () {
        var id = $(this).data('id');
        hapusData(id);
    });

    // DELETE — dari tombol dalam modal
    $('#btn-delete-modal').click(function () {
        $('#modalDetail').modal('hide');
        hapusData(currentId);
    });

    function hapusData(id) {
        Swal.fire({
            title: 'Hapus Pesan?',
            text: 'Data yang dihapus tidak bisa dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e3342f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash mr-1"></i> Hapus',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("Menu/setting/delete_message") }}',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}', id: id },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        toastr.success(res.message || 'Pesan berhasil dihapus.');
                    },
                    error: function () {
                        toastr.error('Gagal menghapus pesan.');
                    }
                });
            }
        });
    }

});
</script>
@endpush
@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-undo mr-2"></i>{{ $title }}</h1>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik Cards --}}
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $stats['pending'] }}</h3>
                            <p>Menunggu</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $stats['approved'] }}</h3>
                            <p>Disetujui</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $stats['rejected'] }}</h3>
                            <p>Ditolak</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $stats['completed'] }}</h3>
                            <p>Selesai</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list mr-1"></i> Daftar Return Barang</h3>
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
                            <label class="mb-1">Status</label>
                            <select id="filter_status" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="pending">Menunggu</option>
                                <option value="diproses">Diproses</option>
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="btn-filter-return" class="btn btn-primary mr-2">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <button type="button" id="btn-reset-filter-return" class="btn btn-secondary">
                                <i class="fas fa-sync-alt mr-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <small id="filter-status-hint" class="text-muted d-block mb-2" style="display:none;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Filter tanggal hanya digunakan untuk status Selesai. Status lain menampilkan semua data.
                    </small>
                    <div class="table-responsive">
                        <table id="table-return" class="table table-bordered table-striped table-hover" width="100%">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kode Return</th>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetailReturn" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">Detail Return Barang</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Approve --}}
<div class="modal fade" id="modalApprove" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title text-white">Setujui Return</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="approve_return_id">
                
                <div class="alert alert-success">
                    <i class="fas fa-info-circle mr-1"></i>
                    Yakin ingin menyetujui return <strong id="approve_return_code"></strong>?
                </div>
                
                <p class="text-muted">Setelah disetujui, Anda dapat memproses pengembalian barang atau dana.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btn-confirm-approve">
                    <i class="fas fa-check mr-1"></i> Ya, Setujui
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Reject --}}
<div class="modal fade" id="modalReject" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Tolak Return</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="reject_return_id">
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Return: <strong id="reject_return_code"></strong>
                </div>

                <div class="form-group">
                    <label>Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="alasan_tolak" rows="4" 
                        placeholder="Masukkan alasan penolakan return ini"></textarea>
                    <small class="text-danger d-none" id="err_alasan_tolak">Alasan penolakan wajib diisi</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-reject">
                    <i class="fas fa-times mr-1"></i> Tolak Return
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Process --}}
<div class="modal fade" id="modalProcess" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Proses Return</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="process_return_id">
                <input type="hidden" id="process_jenis">
                
                <div class="alert alert-info">
                    <strong>Kode Return:</strong> <span id="process_return_code"></span>
                </div>

                {{-- Form untuk tukar barang --}}
                <div id="form_tukar_barang" class="d-none">
                    <div class="form-group">
                        <label>Nomor Resi Pengiriman</label>
                        <input type="text" class="form-control" id="nomor_resi" 
                            placeholder="Masukkan nomor resi barang pengganti">
                        <small class="text-muted">Isi jika barang pengganti sudah dikirim</small>
                    </div>
                </div>

                {{-- Form untuk uang kembali --}}
                <div id="form_uang_kembali" class="d-none">
                    <div class="form-group">
                        <label>Jumlah Dana Kembali</label>
                        <input type="number" class="form-control" id="dana_kembali" 
                            placeholder="Masukkan jumlah dana yang dikembalikan">
                        <small class="text-muted">Isi jumlah dana yang sudah ditransfer</small>
                    </div>
                </div>

                <div class="alert alert-warning mt-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    Setelah diproses, status return akan berubah menjadi <strong>Selesai</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-confirm-process">
                    <i class="fas fa-cog mr-1"></i> Proses & Selesaikan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    var table = $('#table-return').DataTable({
        ajax: {
            url: '{{ url("return_goods/data") }}',
            type: 'GET',
            data: function (d) {
                d.date_from = $('#filter_date_from').val();
                d.date_to   = $('#filter_date_to').val();
                d.status    = $('#filter_status').val();
            }
        },
        columns: [
            { data: 'no', width: '5%' },
            { data: 'return_code' },
            { data: 'order_id' },
            { data: 'customer_name' },
            { data: 'product_name' },
            { data: 'qty', className: 'text-center' },
            { data: 'total' },
            { data: 'jenis_badge', orderable: false },
            { data: 'status_badge', orderable: false },
            { data: 'date' },
            { data: 'action', orderable: false, searchable: false },
        ],
        order: [[9, 'desc']],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        responsive: true,
    });

    // Filter tanggal & status
    $('#btn-filter-return').on('click', function () {
        table.ajax.reload();
    });

    // Status selain "Selesai" tidak terikat filter tanggal
    function toggleDateFilterByStatus() {
        var status = $('#filter_status').val();
        var ignoreDate = status !== '' && status !== 'selesai';

        $('#filter_date_from, #filter_date_to').prop('disabled', ignoreDate);
        $('#filter-status-hint').toggle(ignoreDate);
    }

    $('#filter_status').on('change', function () {
        toggleDateFilterByStatus();
        table.ajax.reload();
    });

    // Reset filter ke hari ini
    $('#btn-reset-filter-return').on('click', function () {
        var today = '{{ date('Y-m-d') }}';
        $('#filter_date_from, #filter_date_to').val(today).prop('disabled', false);
        $('#filter_status').val('');
        $('#filter-status-hint').hide();
        table.ajax.reload();
    });

    // Detail return
    $(document).on('click', '.btn-detail-return', function () {
        var id = $(this).data('id');
        
        $('#detailContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
        $('#modalDetailReturn').modal('show');

        $.ajax({
            url: '{{ url("return_goods/detail") }}/' + id,
            type: 'GET',
            success: function (res) {
                if (res.success) {
                    var data = res.data;
                    
                    // Badge status
                    var statusColors = {
                        'pending': 'warning',
                        'approved': 'info',
                        'rejected': 'danger',
                        'processing': 'primary',
                        'completed': 'success'
                    };
                    
                    var statusText = {
                        'pending': 'Menunggu',
                        'approved': 'Disetujui',
                        'rejected': 'Ditolak',
                        'processing': 'Diproses',
                        'completed': 'Selesai'
                    };
                    
                    var statusBadge = '<span class="badge badge-' + (statusColors[data.status] || 'secondary') + '">' 
                        + (statusText[data.status] || data.status.toUpperCase()) + '</span>';
                    
                    // Jenis kembali
                    var jenisText = {
                        'tukar_barang': 'Tukar Barang',
                        'uang_kembali': 'Uang Kembali'
                    };
                    
                    // Images
                    var imagesHtml = '';

                    if (data.images && Array.isArray(data.images) && data.images.length > 0) {
                        const baseUrl = '{{ url("/") }}';

                        imagesHtml = `
                            <div class="row">
                                ${data.images.map(function (img) {
                                    const imageUrl = `${baseUrl}/${img}`;

                                    return `
                                        <div class="col-md-4 col-sm-6 mb-3">
                                            <a href="${imageUrl}" target="_blank" class="d-block">
                                                <img 
                                                    src="${imageUrl}" 
                                                    alt="Bukti Return"
                                                    class="img-fluid img-thumbnail w-100"
                                                    style="height: 220px; object-fit: cover;"
                                                >
                                            </a>
                                        </div>
                                    `;
                                }).join('')}
                            </div>
                        `;
                    } else {
                        imagesHtml = `
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-image fa-2x mb-2"></i>
                                <p class="mb-0">Tidak ada gambar</p>
                            </div>
                        `;
                    }
                    
                    var html = `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Kode Return</th>
                                        <td><strong>${data.return_code}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Order ID</th>
                                        <td>${data.order_id}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>${statusBadge}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal</th>
                                        <td>${new Date(data.created_at).toLocaleString('id-ID')}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <th width="40%">Customer</th>
                                        <td>${data.customer_name}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>${data.customer_email || '-'}</td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td>${data.customer_phone || '-'}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6><strong>Detail Produk</strong></h6>
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="30%">Nama Produk</th>
                                <td>${data.product_name}</td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td>${data.qty}</td>
                            </tr>
                            <tr>
                                <th>Harga Satuan</th>
                                <td>Rp ${parseFloat(data.price).toLocaleString('id-ID')}</td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td><strong>Rp ${(parseFloat(data.price) * parseInt(data.qty)).toLocaleString('id-ID')}</strong></td>
                            </tr>
                        </table>
                        
                        <hr>
                        
                        <h6><strong>Informasi Return</strong></h6>
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="30%">Jenis Pengembalian</th>
                                <td><span class="badge badge-info">${jenisText[data.jenis_kembali] || data.jenis_kembali}</span></td>
                            </tr>
                            <tr>
                                <th>Alasan</th>
                                <td>${data.alasan}</td>
                            </tr>
                            <tr>
                                <th>Keterangan</th>
                                <td>${data.keterangan || '-'}</td>
                            </tr>
                        </table>
                        
                        <h6 class="mt-3"><strong>Bukti Gambar</strong></h6>
                        ${imagesHtml}
                        
                        ${data.status === 'rejected' && data.alasan_tolak ? `
                            <hr>
                            <h6><strong>Alasan Penolakan</strong></h6>
                            <div class="alert alert-danger">${data.alasan_tolak}</div>
                        ` : ''}
                        
                        ${data.status === 'completed' ? `
                            <hr>
                            <h6><strong>Detail Penyelesaian</strong></h6>
                            <table class="table table-sm table-bordered">
                                ${data.nomor_resi ? `
                                    <tr>
                                        <th width="30%">Nomor Resi</th>
                                        <td>${data.nomor_resi}</td>
                                    </tr>
                                ` : ''}
                                ${data.dana_kembali ? `
                                    <tr>
                                        <th width="30%">Dana Kembali</th>
                                        <td>Rp ${parseFloat(data.dana_kembali).toLocaleString('id-ID')}</td>
                                    </tr>
                                ` : ''}
                            </table>
                        ` : ''}
                    `;
                    
                    $('#detailContent').html(html);
                }
            },
            error: function () {
                $('#detailContent').html('<div class="alert alert-danger">Gagal memuat detail</div>');
            }
        });
    });

    // Approve return
    $(document).on('click', '.btn-approve-return', function () {
        $('#approve_return_id').val($(this).data('id'));
        $('#approve_return_code').text($(this).data('code'));
        $('#modalApprove').modal('show');
    });

    // Confirm approve
    $('#btn-confirm-approve').on('click', function () {
        var id = $('#approve_return_id').val();
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Proses...');

        $.ajax({
            url: '{{ url("return_goods/approve") }}/' + id,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    $('#modalApprove').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function (xhr) {
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                toastr.error(msg);
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Ya, Setujui');
            }
        });
    });

    // Reject return
    $(document).on('click', '.btn-reject-return', function () {
        $('#reject_return_id').val($(this).data('id'));
        $('#reject_return_code').text($(this).data('code'));
        $('#alasan_tolak').val('');
        $('#err_alasan_tolak').addClass('d-none');
        $('#modalReject').modal('show');
    });

    // Confirm reject
    $('#btn-confirm-reject').on('click', function () {
        var id = $('#reject_return_id').val();
        var alasan = $('#alasan_tolak').val().trim();

        if (!alasan) {
            $('#err_alasan_tolak').removeClass('d-none');
            return;
        }
        $('#err_alasan_tolak').addClass('d-none');

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Proses...');

        $.ajax({
            url: '{{ url("return_goods/reject") }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                alasan_tolak: alasan
            },
            success: function (res) {
                if (res.success) {
                    $('#modalReject').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function (xhr) {
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                toastr.error(msg);
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-times mr-1"></i> Tolak Return');
            }
        });
    });

    // Process return
    $(document).on('click', '.btn-process-return', function () {
        var id = $(this).data('id');
        var code = $(this).data('code');
        var jenis = $(this).data('jenis');

        $('#process_return_id').val(id);
        $('#process_return_code').text(code);
        $('#process_jenis').val(jenis);
        $('#nomor_resi').val('');
        $('#dana_kembali').val('');

        // Tampilkan form sesuai jenis
        if (jenis === 'tukar_barang') {
            $('#form_tukar_barang').removeClass('d-none');
            $('#form_uang_kembali').addClass('d-none');
        } else if (jenis === 'uang_kembali') {
            $('#form_uang_kembali').removeClass('d-none');
            $('#form_tukar_barang').addClass('d-none');
        }

        $('#modalProcess').modal('show');
    });

    // Confirm process
    $('#btn-confirm-process').on('click', function () {
        var id = $('#process_return_id').val();
        var jenis = $('#process_jenis').val();
        var nomor_resi = $('#nomor_resi').val().trim();
        var dana_kembali = $('#dana_kembali').val().trim();

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Proses...');

        $.ajax({
            url: '{{ url("return_goods/process") }}/' + id,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nomor_resi: nomor_resi,
                dana_kembali: dana_kembali
            },
            success: function (res) {
                if (res.success) {
                    $('#modalProcess').modal('hide');
                    table.ajax.reload();
                    toastr.success(res.message);
                }
            },
            error: function (xhr) {
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                toastr.error(msg);
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-cog mr-1"></i> Proses & Selesaikan');
            }
        });
    });

});
</script>
@endpush
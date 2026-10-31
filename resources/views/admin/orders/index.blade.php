@extends('layout.default')

@section('content')
<div class="content-wrapper">

    {{-- ===== Header ===== --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1><i class="fas fa-shopping-bag mr-2 text-primary"></i>{{ $title }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <span class="text-muted small">
                        <i class="fas fa-sync-alt mr-1"></i>
                        Auto-refresh setiap 30 detik
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Konten Utama ===== --}}
    <section class="content">
        <div class="container-fluid">

            {{-- Alert --}}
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

            {{-- Statistik Cepat --}}
            <div class="row mb-3" id="stat-cards">
                <div class="col-6 col-md-3 mb-2">
                    <div class="small-box bg-warning mb-0">
                        <div class="inner">
                            <h3 id="stat-pending">-</h3>
                            <p>Menunggu</p>
                        </div>
                        <div class="icon"><i class="fas fa-clock"></i></div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2">
                    <div class="small-box bg-info mb-0">
                        <div class="inner">
                            <h3 id="stat-confirmed">-</h3>
                            <p>Dikonfirmasi</p>
                        </div>
                        <div class="icon"><i class="fas fa-check"></i></div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2">
                    <div class="small-box bg-primary mb-0">
                        <div class="inner">
                            <h3 id="stat-shipping">-</h3>
                            <p>Dikirim</p>
                        </div>
                        <div class="icon"><i class="fas fa-truck"></i></div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2">
                    <div class="small-box bg-success mb-0">
                        <div class="inner">
                            <h3 id="stat-delivered">-</h3>
                            <p>Selesai</p>
                        </div>
                        <div class="icon"><i class="fas fa-box-open"></i></div>
                    </div>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list-ul mr-1"></i> Daftar Pesanan</h3>
                    <div class="card-tools">
                        <button class="btn btn-sm btn-outline-primary" id="btn-refresh">
                            <i class="fas fa-sync-alt mr-1"></i> Refresh
                        </button>
                    </div>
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
                                <option value="pending">Menunggu Konfirmasi</option>
                                <option value="delivered">Diterima Pembeli</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" id="btn-filter-order" class="btn btn-primary mr-2">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <button type="button" id="btn-reset-filter-order" class="btn btn-secondary">
                                <i class="fas fa-sync-alt mr-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <small id="filter-status-hint" class="text-muted d-block mb-2" style="display:none;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Filter tanggal tidak digunakan untuk status Menunggu Konfirmasi.
                    </small>
                    <div class="table-responsive">
                        <table id="table-orders" class="table table-bordered table-striped table-hover" width="100%">
                            <thead class="thead-light">
                                <tr>
                                    <th width="4%">No</th>
                                    <th width="15%">Kode Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th width="13%">Total</th>
                                    <th width="14%">Status</th>
                                    <th width="13%">Tanggal</th>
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

{{-- ================================================================
     MODAL DETAIL PESANAN
================================================================ --}}
<div class="modal fade" id="modalOrderDetail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">
                    <i class="fas fa-receipt mr-2"></i>
                    Detail Pesanan &mdash; <span id="detail-code" class="font-weight-bold"></span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body" id="modal-detail-body">
                {{-- Skeleton loading --}}
                <div id="detail-loading" class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2 text-muted">Memuat data...</p>
                </div>

                {{-- Konten detail (disembunyikan saat loading) --}}
                <div id="detail-content" style="display:none;">

                    {{-- Info Pembeli --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card card-outline card-secondary h-100 mb-0">
                                <div class="card-header py-2">
                                    <h6 class="card-title mb-0"><i class="fas fa-user mr-1 text-secondary"></i> Info Pembeli</h6>
                                </div>
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-muted" width="35%">Nama</td>
                                            <td>: <span id="detail-customer-name" class="font-weight-bold"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Telepon</td>
                                            <td>: <span id="detail-customer-phone"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Alamat</td>
                                            <td>: <span id="detail-customer-address"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Catatan</td>
                                            <td>: <span id="detail-notes" class="font-italic"></span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-outline card-secondary h-100 mb-0">
                                <div class="card-header py-2">
                                    <h6 class="card-title mb-0"><i class="fas fa-info-circle mr-1 text-secondary"></i> Info Pesanan</h6>
                                </div>
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-muted" width="35%">Kode</td>
                                            <td>: <span id="detail-order-code" class="font-weight-bold text-primary"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Tanggal</td>
                                            <td>: <span id="detail-created-at"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Total</td>
                                            <td>: <strong class="text-success" id="detail-total"></strong></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Status</td>
                                            <td>: <span id="detail-status-badge"></span></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Item Produk --}}
                    <div class="card card-outline card-info mb-3">
                        <div class="card-header py-2">
                            <h6 class="card-title mb-0"><i class="fas fa-box mr-1 text-info"></i> Item Pesanan</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Produk</th>
                                            <th width="12%" class="text-center">Qty</th>
                                            <th width="20%" class="text-right">Harga Satuan</th>
                                            <th width="20%" class="text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detail-items">
                                    </tbody>
                                    <tfoot>
                                        <tr class="bg-light">
                                            <td colspan="3" class="text-right font-weight-bold">Ongkos Kirim</td>
                                            <td class="text-right font-weight-bold text-success" id="detail-total-ongkir"></td>
                                        </tr>
                                        <tr class="bg-light">
                                            <td colspan="3" class="text-right font-weight-bold">Total Pembayaran</td>
                                            <td class="text-right font-weight-bold text-success" id="detail-total-footer"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Tracking --}}
                    <div class="card card-outline card-success mb-0">
                        <div class="card-header py-2">
                            <h6 class="card-title mb-0"><i class="fas fa-route mr-1 text-success"></i> Tracking Pesanan</h6>
                        </div>
                        <div class="card-body py-3">
                            <div id="detail-tracking">
                                <p class="text-muted text-center"><i class="fas fa-inbox mr-1"></i> Belum ada tracking.</p>
                            </div>
                        </div>
                    </div>

                </div>{{-- end #detail-content --}}
            </div>

            <div class="modal-footer" id="modal-detail-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                {{-- Tombol aksi dinamis akan diinjeksi di sini --}}
            </div>

        </div>
    </div>
</div>

{{-- ================================================================
     MODAL UPDATE STATUS
================================================================ --}}
<div class="modal fade" id="modalUpdateStatus" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">
                    <i class="fas fa-exchange-alt mr-2"></i>Update Status
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="mb-1 text-muted">Pesanan: <strong id="update-order-code"></strong></p>
                <hr class="mt-1">
                <div class="form-group mb-2">
                    <label>Status Baru <span class="text-danger">*</span></label>
                    <div id="update-status-options"></div>
                </div>
                <div class="form-group mb-0">
                    <label>Keterangan <small class="text-muted">(opsional)</small></label>
                    <textarea id="update-description" class="form-control form-control-sm" rows="3"
                        placeholder="Contoh: Barang dikirim via JNE REG, resi 12345..."></textarea>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary" id="btn-confirm-update-status">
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

    // ================================================================
    // DATATABLE
    // ================================================================
    var table = $('#table-orders').DataTable({
        ajax: {
            url: '{{ route("orders.data") }}',
            type: 'GET',
            dataSrc: 'data',
            data: function (d) {
                d.date_from = $('#filter_date_from').val();
                d.date_to   = $('#filter_date_to').val();
                d.status    = $('#filter_status').val();
            }
        },
        columns: [
            { data: 'no',          width: '4%',  orderable: false },
            { data: 'order_code',  width: '15%' },
            {
                data: 'customer',
                render: function(data, type, row) {
                    var phone = data.toString().replace(/\D/g, '');
                    if (phone.startsWith('0')) {
                        phone = '62' + phone.substring(1);
                    }
                    var orderCode = row.order_code.replace(/<[^>]*>/g, '').trim();
                    var pesan = 'Halo, saya admin marketplace ingin konfirmasi tentang pesanan *' + orderCode + '*';
                    var waUrl = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(pesan);
                    return row.customer +
                        '<a href="' + waUrl + '" target="_blank" style="font-size:11px; color:#25D366; font-weight:600;">' +
                        '<i class="fab fa-whatsapp"></i> ' + phone + '</a>';
                }
            },
            { data: 'total_price', width: '13%' },
            { data: 'status',      width: '14%', orderable: false },
            { data: 'created_at',  width: '13%' },
            { data: 'action',      width: '10%', orderable: false, searchable: false },
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        responsive: true,
        order: [[5, 'desc']],
        drawCallback: function () {
            updateStatCards();
        }
    });

    // Refresh manual
    $('#btn-refresh').on('click', function () {
        table.ajax.reload();
    });

    // Filter tanggal & status
    $('#btn-filter-order').on('click', function () {
        table.ajax.reload();
    });

    // Status "Menunggu Konfirmasi" tidak terikat filter tanggal
    function toggleDateFilterByStatus() {
        var isPending = $('#filter_status').val() === 'pending';
        $('#filter_date_from, #filter_date_to').prop('disabled', isPending);
        $('#filter-status-hint').toggle(isPending);
    }

    $('#filter_status').on('change', function () {
        toggleDateFilterByStatus();
        table.ajax.reload();
    });

    // Reset filter ke hari ini
    $('#btn-reset-filter-order').on('click', function () {
        var today = '{{ date('Y-m-d') }}';
        $('#filter_date_from, #filter_date_to').val(today).prop('disabled', false);
        $('#filter_status').val('');
        $('#filter-status-hint').hide();
        table.ajax.reload();
    });

    // Auto-refresh 30 detik
    setInterval(function () {
        table.ajax.reload(null, false);
    }, 30000);

    // ================================================================
    // STATISTIK KARTU
    // ================================================================
    function updateStatCards() {
        var rows = table.rows().data();
        var counts = { pending: 0, confirmed: 0, shipping: 0, delivered: 0 };

        rows.each(function (row) {
            var badge = $(row.status).text().trim().toLowerCase();
            if (badge.includes('menunggu'))   counts.pending++;
            if (badge.includes('dikonfirmasi')) counts.confirmed++;
            if (badge.includes('dikirim'))    counts.shipping++;
            if (badge.includes('diterima'))   counts.delivered++;
        });

        $('#stat-pending').text(counts.pending);
        $('#stat-confirmed').text(counts.confirmed);
        $('#stat-shipping').text(counts.shipping);
        $('#stat-delivered').text(counts.delivered);
    }

    // ================================================================
    // MODAL DETAIL
    // ================================================================
    var currentOrderId = null;

    $(document).on('click', '.btn-detail', function () {
        currentOrderId = $(this).data('id');
        openDetailModal(currentOrderId);
    });

    function openDetailModal(id) {
        // Reset
        $('#detail-loading').show();
        $('#detail-content').hide();
        $('#modal-detail-footer').html(
            '<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>'
        );
        $('#modalOrderDetail').modal('show');

        $.ajax({
            url: '{{ url("orders") }}/' + id,
            type: 'GET',
            success: function (res) {
                if (!res.success) {
                    toastr.error(res.message);
                    $('#modalOrderDetail').modal('hide');
                    return;
                }
                renderDetail(res);
                $('#detail-loading').hide();
                $('#detail-content').show();
            },
            error: function () {
                toastr.error('Gagal memuat detail pesanan.');
                $('#modalOrderDetail').modal('hide');
            }
        });
    }

    function renderDetail(res) {
        var o = res.order;
        var statusLabel = res.status_label;

        // Warna badge status
        var badgeMap = {
            pending:   'warning',
            confirmed: 'info',
            shipping:   'primary',
            delivered: 'success',
            cancelled: 'danger',
        };
        var badge = badgeMap[o.status] || 'secondary';
        var label = statusLabel[o.status] || o.status;

        // Info pesanan
        $('#detail-code').text(o.order_code);
        $('#detail-order-code').text(o.order_code);
        $('#detail-customer-name').text(o.customer_name);
        $('#detail-customer-phone').text(o.customer_phone);
        $('#detail-customer-address').text(o.customer_address);
        $('#detail-notes').text(o.notes || '-');
        $('#detail-created-at').text(formatDate(o.created_at));
        $('#detail-total').text('Rp ' + formatNumber(o.total_price));
        
        var courierInfo = '';
        if (o.courier && o.courier.trim() !== '') {
            courierInfo = ' <small class="text-muted">(' + o.courier.toUpperCase();
            if (o.courier_service && o.courier_service.trim() !== '') {
                courierInfo += ' - ' + o.courier_service;
            }
            courierInfo += ')</small>';
        }
        $('#detail-total-ongkir').html('Rp ' + formatNumber(o.shipping_cost) + courierInfo);

        $('#detail-total-footer').text('Rp ' + formatNumber(o.total_price));
        $('#detail-status-badge').html('<span class="badge badge-' + badge + '">' + label + '</span>');

        // Items
        // Items
var itemsHtml = '';
$.each(res.items, function (i, item) {
    var subtotal = item.price * item.quantity;

    // ── Badge varian ──
    var varianParts = [];
    if (item.size  && item.size.trim()  !== '') varianParts.push('<i class="fas fa-ruler-horizontal" style="font-size:9px;"></i> ' + item.size);
    if (item.warna && item.warna.trim() !== '') varianParts.push('<i class="fas fa-palette" style="font-size:9px;"></i> ' + item.warna);
    if (item.style && item.style.trim() !== '') varianParts.push('<i class="fas fa-tag" style="font-size:9px;"></i> ' + item.style);

    var varianHtml = '';
    if (varianParts.length > 0) {
        var badges = varianParts.map(function(v) {
            return '<span style="' +
                'background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;' +
                'padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;' +
                'display:inline-flex; align-items:center; gap:3px; margin-right:3px;' +
            '">' + v + '</span>';
        }).join('');
        varianHtml = '<div style="margin-top:4px;">' + badges + '</div>';
    }

    itemsHtml += '<tr>' +
        '<td>' +
            '<div class="d-flex align-items-start">' +
                (item.product_cover
                    ? '<img src="' + item.product_cover + '" width="40" height="40" class="rounded mr-2" style="object-fit:cover; flex-shrink:0;">'
                    : '<div class="bg-light rounded mr-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;flex-shrink:0;"><i class="fas fa-image text-muted"></i></div>') +
                '<div>' +
                    '<div style="font-weight:600;">' + item.product_name + '</div>' +
                    varianHtml +
                '</div>' +
            '</div>' +
        '</td>' +
        '<td class="text-center">' + item.quantity + '</td>' +
        '<td class="text-right">Rp ' + formatNumber(item.price) + '</td>' +
        '<td class="text-right">Rp ' + formatNumber(subtotal) + '</td>' +
    '</tr>';
});
$('#detail-items').html(itemsHtml || '<tr><td colspan="4" class="text-center text-muted">Tidak ada item.</td></tr>');

        // Tracking timeline
        renderTracking(res.trackings, statusLabel, badgeMap);

        // Tombol aksi di footer modal
        renderModalActions(res.available_actions, o);
    }

    function renderTracking(trackings, statusLabel, badgeMap) {
        if (!trackings || trackings.length === 0) {
            $('#detail-tracking').html('<p class="text-muted text-center mb-0"><i class="fas fa-inbox mr-1"></i> Belum ada tracking.</p>');
            return;
        }

        var html = '<div class="timeline">';
        $.each(trackings, function (i, t) {
            var badge  = badgeMap[t.status] || 'secondary';
            var isLast = (i === trackings.length - 1);
            html += '<div>' +
                '<i class="fas ' + (isLast ? 'fa-map-marker-alt' : 'fa-circle') + ' bg-' + badge + '"></i>' +
                '<div class="timeline-item">' +
                    '<span class="time"><i class="fas fa-clock mr-1"></i>' + formatDate(t.created_at) + '</span>' +
                    '<h3 class="timeline-header">' +
                        '<span class="badge badge-' + badge + ' mr-1">' + (statusLabel[t.status] || t.status) + '</span>' +
                        t.title +
                    '</h3>' +
                    (t.description ? '<div class="timeline-body text-muted">' + t.description + '</div>' : '') +
                    '<div class="timeline-footer"><small class="text-muted"><i class="fas fa-user mr-1"></i>' + t.actor + '</small></div>' +
                '</div>' +
            '</div>';
        });
        html += '<div><i class="fas fa-clock bg-gray"></i></div></div>';
        $('#detail-tracking').html(html);
    }

    function renderModalActions(actions, order) {
        var footer = '<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>';

        footer += ' <a href="{{ url("orders") }}/' + order.id + '/resi" target="_blank" class="btn btn-dark">' +
              '<i class="fas fa-print mr-1"></i> Cetak Resi</a>';

        if (actions && actions.length > 0) {
            $.each(actions, function (i, action) {
                footer += ' <button type="button" class="btn btn-' + action.color + ' btn-action-from-detail" ' +
                    'data-id="' + order.id + '" ' +
                    'data-code="' + order.order_code + '" ' +
                    'data-status="' + order.status + '" ' +
                    'data-new-status="' + action.status + '" ' +
                    'data-label="' + action.label + '">' +
                    getStatusIcon(action.status) + ' ' + action.label +
                    '</button>';
            });
        }

        $('#modal-detail-footer').html(footer);
    }

    function getStatusIcon(status) {
        var icons = {
            confirmed: '<i class="fas fa-check mr-1"></i>',
            shipping:   '<i class="fas fa-truck mr-1"></i>',
            delivered: '<i class="fas fa-box-open mr-1"></i>',
            cancelled: '<i class="fas fa-times mr-1"></i>',
        };
        return icons[status] || '<i class="fas fa-circle mr-1"></i>';
    }

    // Klik aksi dari footer modal detail (langsung konfirmasi)
    $(document).on('click', '.btn-action-from-detail', function () {
        var id       = $(this).data('id');
        var code     = $(this).data('code');
        var newStatus= $(this).data('new-status');
        var label    = $(this).data('label');

        if (!confirm('Yakin ingin "' + label + '" untuk pesanan ' + code + '?')) return;

        doUpdateStatus(id, newStatus, '', function () {
            $('#modalOrderDetail').modal('hide');
            table.ajax.reload();
            toastr.success('Status pesanan berhasil diperbarui.');
        });
    });

    // ================================================================
    // MODAL UPDATE STATUS (dari tombol di tabel)
    // ================================================================
    $(document).on('click', '.btn-update-status', function () {
        var id     = $(this).data('id');
        var code   = $(this).data('code');
        var status = $(this).data('status');

        currentOrderId = id;
        $('#update-order-code').text(code);
        $('#update-description').val('');

        // Tampilkan pilihan status berdasarkan status saat ini
        var optionsMap = {
            'pending':   [
                { status: 'confirmed', label: 'Konfirmasi Pesanan',   color: 'success' },
                { status: 'cancelled', label: 'Batalkan Pesanan',      color: 'danger' },
            ],
            'confirmed': [
                { status: 'shipping',   label: 'Tandai Sudah Dikirim', color: 'primary' },
                { status: 'cancelled', label: 'Batalkan Pesanan',      color: 'danger' },
            ],
            'shipping': [
                { status: 'delivered', label: 'Tandai Sudah Diterima','color': 'success' },
                { status: 'cancelled', label: 'Batalkan Pesanan',      color: 'danger' },
            ],
        };

        var options = optionsMap[status] || [];
        var html = '';
        $.each(options, function (i, opt) {
            html += '<div class="form-check mb-1">' +
                '<input class="form-check-input" type="radio" name="new_status" id="status_opt_' + i + '" value="' + opt.status + '"' + (i === 0 ? ' checked' : '') + '>' +
                '<label class="form-check-label text-' + opt.color + ' font-weight-bold" for="status_opt_' + i + '">' +
                    getStatusIcon(opt.status) + opt.label +
                '</label>' +
            '</div>';
        });
        $('#update-status-options').html(html || '<p class="text-muted">Tidak ada aksi tersedia.</p>');

        $('#modalUpdateStatus').modal('show');
    });

    $('#btn-confirm-update-status').on('click', function () {
        var newStatus = $('input[name="new_status"]:checked').val();
        var desc      = $('#update-description').val().trim();

        if (!newStatus) {
            toastr.warning('Pilih status baru terlebih dahulu.');
            return;
        }

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>');

        doUpdateStatus(currentOrderId, newStatus, desc, function () {
            $('#modalUpdateStatus').modal('hide');
            table.ajax.reload();
            toastr.success('Status pesanan berhasil diperbarui.');
        }, function () {
            btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
        });
    });

    // ================================================================
    // FUNGSI AJAX UPDATE STATUS
    // ================================================================
    function doUpdateStatus(id, newStatus, description, onSuccess, onComplete) {
        $.ajax({
            url: '{{ url("orders") }}/' + id + '/status',
            type: 'PATCH',
            data: {
                _token:      '{{ csrf_token() }}',
                status:      newStatus,
                description: description,
            },
            success: function (res) {
                if (res.success) {
                    if (onSuccess) onSuccess();
                } else {
                    toastr.error(res.message || 'Gagal memperbarui status.');
                }
            },
            error: function (xhr) {
                var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.';
                toastr.error(msg);
            },
            complete: function () {
                if (onComplete) onComplete();
            }
        });
    }

    // ================================================================
    // HELPER FORMAT
    // ================================================================
    function formatNumber(n) {
        return parseInt(n).toLocaleString('id-ID');
    }

    function formatDate(str) {
        if (!str) return '-';
        var d = new Date(str);
        var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() +
            ' ' + String(d.getHours()).padStart(2,'0') + ':' + String(d.getMinutes()).padStart(2,'0');
    }

});
</script>
@endpush

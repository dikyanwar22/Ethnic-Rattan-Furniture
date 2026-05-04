<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; padding-bottom: 40px; }

        .top-navbar {
            background: #007bff;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }

        .wrapper { max-width: 480px; margin: 0 auto; padding: 16px; }

        /* Search Box */
        .search-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            margin-bottom: 16px;
        }
        .search-card .card-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .search-card .card-icon i { font-size: 24px; color: #fff; }
        .search-card h6 {
            text-align: center;
            font-weight: 700;
            color: #222;
            margin-bottom: 4px;
        }
        .search-card p {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-bottom: 16px;
        }
        .form-control {
            border-radius: 8px;
            font-size: 14px;
            border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        .btn-track {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 14px;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.25);
        }
        .btn-track:disabled { opacity: 0.6; }

        /* Section card */
        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        /* Order code box */
        .order-code-box {
            background: #f0f8ff;
            border: 1.5px dashed #007bff;
            border-radius: 10px;
            padding: 10px 16px;
            text-align: center;
            margin-bottom: 14px;
        }
        .order-code-label { font-size: 11px; color: #888; margin: 0 0 2px; }
        .order-code-value { font-size: 18px; font-weight: 800; color: #007bff; letter-spacing: 1px; }

        /* Info row */
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;
            color: #444;
        }
        .info-row .label { color: #888; }
        .info-row .value { font-weight: 600; text-align: right; max-width: 60%; }

        /* ── Timeline Status ── */
        .timeline { position: relative; padding: 8px 0; }
        .timeline-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 0;
            position: relative;
        }
        .timeline-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 19px;
            top: 40px;
            width: 2px;
            height: calc(100% - 10px);
            background: #e0e0e0;
            z-index: 0;
        }
        .timeline-item.done-step:not(:last-child)::after {
            background: #007bff;
        }
        .timeline-dot {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            position: relative;
            z-index: 1;
            border: 2px solid #e0e0e0;
            background: #f8f9fa;
            color: #ccc;
        }
        .timeline-dot.active {
            border-color: transparent;
            color: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        .timeline-dot.passed {
            border-color: #007bff;
            background: #e8f4ff;
            color: #007bff;
        }
        .timeline-content {
            padding: 8px 0 20px;
            flex: 1;
        }
        .timeline-content .tl-label {
            font-size: 14px;
            font-weight: 700;
            color: #222;
            margin: 0 0 2px;
        }
        .timeline-content .tl-label.inactive { color: #bbb; font-weight: 500; }
        .timeline-content .tl-desc {
            font-size: 12px;
            color: #888;
            margin: 0;
        }
        .timeline-content .tl-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 4px;
        }

        /* Order item */
        .order-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .order-item:last-child { border-bottom: none; }
        .order-item img {
            width: 50px; height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        .order-item .item-name {
            font-size: 13px; font-weight: 600;
            color: #222; margin: 0 0 2px;
        }
        .order-item .item-qty { font-size: 11px; color: #888; margin: 0; }
        .order-item .item-price {
            font-size: 13px; font-weight: 700;
            color: #007bff; margin-left: auto; white-space: nowrap;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 15px; font-weight: 700; color: #222;
            border-top: 1px solid #eee;
            padding-top: 10px; margin-top: 6px;
        }

        /* Result section hidden by default */
        #result-section { display: none; }

        /* Bottom Navbar */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0;
        }
        .nav-link-custom {
            color: white; text-align: center;
            padding: 0.5rem; text-decoration: none;
        }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex;
            justify-content: center; align-items: center;
            color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32;
            border-radius: 50%; transform: translate(-50%, -50%); z-index: -1;
        }

        .wrapper {
            max-width: 480px;
            margin: 0 auto;
            padding: 16px;
            padding-bottom: 70px;
        }
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <a href="#" onclick="window.history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <span class="title">Lacak Pesanan</span>
        <span style="width:24px;"></span>
    </div>

    <div class="wrapper">

        <!-- ── Search Box ── -->
        <div class="search-card">
            <div class="card-icon">
                <i class="fas fa-search"></i>
            </div>
            <h6>Lacak Pesanan Kamu</h6>
            <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout</p>

            <div class="form-group mb-3">
                <label>Kode Pesanan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="input_order_code"
                       placeholder="Contoh: ORD-20260504-ABC12"
                       style="text-transform:uppercase; letter-spacing:1px;">
            </div>

            <div class="form-group mb-3">
                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" style="border-radius:8px 0 0 8px;">
                            <i class="fas fa-phone"></i>
                        </span>
                    </div>
                    <input type="tel" class="form-control" id="input_phone"
                           placeholder="08xxxxxxxxxx"
                           style="border-radius: 0 8px 8px 0;">
                </div>
            </div>

            <button class="btn-track" id="btn-track">
                <i class="fas fa-search mr-1"></i> Lacak Pesanan
            </button>
        </div>

        <!-- ── Hasil Lacak ── -->
        <div id="result-section">

            <!-- Order Code -->
            <div class="section-card">
                <div class="order-code-box">
                    <p class="order-code-label">Kode Pesanan</p>
                    <div class="order-code-value" id="res-order-code"></div>
                </div>

                <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                <div class="info-row">
                    <span class="label">Nama</span>
                    <span class="value" id="res-name"></span>
                </div>
                <div class="info-row">
                    <span class="label">No. HP</span>
                    <span class="value" id="res-phone"></span>
                </div>
                <div class="info-row">
                    <span class="label">Alamat</span>
                    <span class="value" id="res-address"></span>
                </div>
                <div id="res-notes-row" class="info-row" style="display:none;">
                    <span class="label">Catatan</span>
                    <span class="value" id="res-notes"></span>
                </div>
                <div class="info-row">
                    <span class="label">Tanggal Order</span>
                    <span class="value" id="res-date"></span>
                </div>
            </div>

            <!-- Timeline Status -->
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shipping-fast mr-1"></i> Status Pengiriman</div>
                <div class="timeline" id="status-timeline"></div>
            </div>

            <!-- Order Items -->
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
                <div id="res-items"></div>
                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <span style="color:#007bff;" id="res-total"></span>
                </div>
            </div>

            <!-- Tombol -->
            <a href="{{ url('/') }}"
               class="d-block text-center text-decoration-none"
               style="background:linear-gradient(135deg,#007bff,#0056b3); color:#fff;
                      border-radius:12px; padding:13px; font-size:14px; font-weight:700;
                      box-shadow:0 4px 12px rgba(0,123,255,0.3); margin-bottom:8px;">
                <i class="fas fa-store mr-1"></i> Belanja Lagi
            </a>

        </div>

    </div>

    <!-- Bottom Navbar -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="{{ url('marketplace') }}">
                    <i class="fas fa-home fa-lg"></i><br><span>HOME</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom report-button" href="#">
                    <i class="fas fa-file-alt fa-2x"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-user fa-lg"></i><br><span>PROFILE</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span>
                </a>
            </li>
        </ul>
    </nav>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

function formatRupiah(angka) {
    if (!angka) return '0';
    return parseInt(angka).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

// ══════════════════════════════════════════════
// RENDER TIMELINE
// ══════════════════════════════════════════════
function renderTimeline(currentStatus, statusTimeline, statusOrder) {

    // Khusus cancelled
    if (currentStatus === 'cancelled') {
        $('#status-timeline').html(`
            <div class="timeline-item">
                <div class="timeline-dot active" style="background:#dc3545;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="timeline-content">
                    <p class="tl-label">Pesanan Dibatalkan</p>
                    <p class="tl-desc">Pesanan ini telah dibatalkan</p>
                    <span class="tl-badge" style="background:#fde8e8; color:#dc3545;">Dibatalkan</span>
                </div>
            </div>
        `);
        return;
    }

    const currentIdx = statusOrder.indexOf(currentStatus);
    const descriptions = {
        'pending'   : 'Pesanan kamu sedang menunggu konfirmasi dari penjual',
        'confirmed' : 'Penjual telah mengkonfirmasi pesanan kamu',
        'shipping'  : 'Pesanan sedang dalam perjalanan menuju alamat kamu',
        'done'      : 'Pesanan telah sampai dan transaksi selesai',
    };
    const colors = {
        'pending'   : '#ffc107',
        'confirmed' : '#17a2b8',
        'shipping'  : '#007bff',
        'done'      : '#28a745',
    };

    let html = '';
    statusOrder.forEach(function (status, idx) {
        const info      = statusTimeline[status];
        const isPassed  = idx < currentIdx;
        const isActive  = idx === currentIdx;
        const isInactive = idx > currentIdx;

        let dotClass  = '';
        let dotStyle  = '';
        let labelClass = '';

        if (isActive) {
            dotClass = 'active';
            dotStyle = `background:${colors[status]};`;
        } else if (isPassed) {
            dotClass = 'passed';
        }

        if (isInactive) labelClass = 'inactive';

        const itemClass = (isPassed || isActive) ? 'done-step' : '';

        let badge = '';
        if (isActive) {
            badge = `<span class="tl-badge" style="background:${colors[status]}22; color:${colors[status]};">
                        ● ${info.label}
                     </span>`;
        } else if (isPassed) {
            badge = `<span class="tl-badge" style="background:#e8f4ff; color:#007bff;">✓ Selesai</span>`;
        }

        html += `
        <div class="timeline-item ${itemClass}">
            <div class="timeline-dot ${dotClass}" style="${dotStyle}">
                <i class="${info.icon}"></i>
            </div>
            <div class="timeline-content">
                <p class="tl-label ${labelClass}">${info.label}</p>
                <p class="tl-desc">${isInactive ? 'Menunggu...' : descriptions[status]}</p>
                ${badge}
            </div>
        </div>
        `;
    });

    $('#status-timeline').html(html);
}

// ══════════════════════════════════════════════
// LACAK PESANAN
// ══════════════════════════════════════════════
$('#btn-track').on('click', function () {

    const orderCode = $('#input_order_code').val().trim();
    const phone     = $('#input_phone').val().trim();

    if (!orderCode || !phone) {
        Swal.fire({
            icon             : 'warning',
            title            : 'Lengkapi Data',
            text             : 'Kode pesanan dan nomor HP wajib diisi.',
            confirmButtonColor: '#007bff',
        });
        return;
    }

    const btn = $(this);
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Mencari...');

    $('#result-section').hide();

    $.ajax({
        url : "{{ url('endpoint/track-order') }}",
        type: 'GET',
        data: { order_code: orderCode, phone: phone },
        success: function (res) {

            if (!res.success) {
                Swal.fire({
                    icon             : 'error',
                    title            : 'Tidak Ditemukan',
                    text             : res.message,
                    confirmButtonColor: '#007bff',
                });
                return;
            }

            const order = res.order;
            const items = res.items;

            // Isi info
            $('#res-order-code').text(order.order_code);
            $('#res-name').text(order.customer_name);
            $('#res-phone').text(order.customer_phone);
            $('#res-address').text(order.customer_address);
            $('#res-date').text(formatDate(order.created_at));
            $('#res-total').text('Rp ' + formatRupiah(order.total_price));

            if (order.notes) {
                $('#res-notes').text(order.notes);
                $('#res-notes-row').show();
            } else {
                $('#res-notes-row').hide();
            }

            // Render timeline
            renderTimeline(res.current_status, res.status_timeline, res.status_order);

            // Render items
            let itemsHtml = '';
            items.forEach(function (item) {
                const cover = item.product_cover
                    ? item.product_cover
                    : 'https://placehold.co/50x50?text=No+Img';

                itemsHtml += `
                <div class="order-item">
                    <img src="${cover}" alt="${item.product_name}">
                    <div style="flex:1; min-width:0;">
                        <p class="item-name">${item.product_name}</p>
                        <p class="item-qty">${item.quantity} x Rp ${formatRupiah(item.price)}</p>
                    </div>
                    <span class="item-price">Rp ${formatRupiah(item.price * item.quantity)}</span>
                </div>
                `;
            });
            $('#res-items').html(itemsHtml);

            // Tampilkan result
            $('#result-section').show();

            // Scroll ke hasil
            $('html, body').animate({
                scrollTop: $('#result-section').offset().top - 80
            }, 400);
        },
        error: function (xhr) {
            let msg = 'Pesanan tidak ditemukan.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            Swal.fire({
                icon             : 'error',
                title            : 'Tidak Ditemukan',
                text             : msg,
                confirmButtonColor: '#007bff',
            });
        },
        complete: function () {
            btn.prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Lacak Pesanan');
        }
    });
});

// Enter key trigger
$('#input_order_code, #input_phone').on('keypress', function (e) {
    if (e.which === 13) $('#btn-track').click();
});

// Auto uppercase kode pesanan
$('#input_order_code').on('input', function () {
    $(this).val($(this).val().toUpperCase());
});

</script>
</body>
</html>
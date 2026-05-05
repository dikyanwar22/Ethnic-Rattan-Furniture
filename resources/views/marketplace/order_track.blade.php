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
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; padding-bottom: 80px; }

        /* ── Top Navbar ── */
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

        /* ── Mobile wrapper ── */
        .wrapper {
            max-width: 480px;
            margin: 0 auto;
            padding: 16px;
            padding-bottom: 70px;
        }

        /* ── Search Card ── */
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
        .search-card h6 { text-align: center; font-weight: 700; color: #222; margin-bottom: 4px; }
        .search-card p { text-align: center; font-size: 12px; color: #888; margin-bottom: 16px; }

        .form-control {
            border-radius: 8px; font-size: 14px; border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff; box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        label { font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; }

        .btn-track {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 10px; padding: 12px;
            font-size: 14px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.25);
        }
        .btn-track:disabled { opacity: 0.6; }

        /* ── Section card ── */
        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 12px; font-weight: 700; color: #888;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;
        }

        /* ── Order code box ── */
        .order-code-box {
            background: #f0f8ff;
            border: 1.5px dashed #007bff;
            border-radius: 10px;
            padding: 10px 16px; text-align: center; margin-bottom: 14px;
        }
        .order-code-label { font-size: 11px; color: #888; margin: 0 0 2px; }
        .order-code-value { font-size: 18px; font-weight: 800; color: #007bff; letter-spacing: 1px; }

        /* ── Info row ── */
        .info-row {
            display: flex; justify-content: space-between;
            font-size: 13px; margin-bottom: 8px; color: #444;
        }
        .info-row .label { color: #888; }
        .info-row .value { font-weight: 600; text-align: right; max-width: 60%; }

        /* ── Timeline ── */
        .timeline { position: relative; padding: 8px 0; }
        .timeline-item {
            display: flex; align-items: flex-start; gap: 14px;
            margin-bottom: 0; position: relative;
        }
        .timeline-item:not(:last-child)::after {
            content: ''; position: absolute; left: 19px; top: 40px;
            width: 2px; height: calc(100% - 10px);
            background: #e0e0e0; z-index: 0;
        }
        .timeline-item.done-step:not(:last-child)::after { background: #007bff; }
        .timeline-dot {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 15px; position: relative; z-index: 1;
            border: 2px solid #e0e0e0; background: #f8f9fa; color: #ccc;
        }
        .timeline-dot.active {
            border-color: transparent; color: #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }
        .timeline-dot.passed { border-color: #007bff; background: #e8f4ff; color: #007bff; }
        .timeline-content { padding: 8px 0 20px; flex: 1; }
        .timeline-content .tl-label { font-size: 14px; font-weight: 700; color: #222; margin: 0 0 2px; }
        .timeline-content .tl-label.inactive { color: #bbb; font-weight: 500; }
        .timeline-content .tl-desc { font-size: 12px; color: #888; margin: 0; }
        .timeline-content .tl-badge {
            display: inline-block; padding: 2px 10px; border-radius: 20px;
            font-size: 10px; font-weight: 700; margin-top: 4px;
        }

        /* ── Order item ── */
        .order-item {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 0; border-bottom: 1px solid #f0f0f0;
        }
        .order-item:last-child { border-bottom: none; }
        .order-item img {
            width: 50px; height: 50px; object-fit: cover;
            border-radius: 8px; border: 1px solid #eee;
        }
        .order-item .item-name { font-size: 13px; font-weight: 600; color: #222; margin: 0 0 2px; }
        .order-item .item-qty { font-size: 11px; color: #888; margin: 0; }
        .order-item .item-price {
            font-size: 13px; font-weight: 700; color: #007bff;
            margin-left: auto; white-space: nowrap;
        }
        .total-row {
            display: flex; justify-content: space-between;
            font-size: 15px; font-weight: 700; color: #222;
            border-top: 1px solid #eee; padding-top: 10px; margin-top: 6px;
        }

        #result-section { display: none; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 1000;
        }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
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

        /* ── Mobile spacer ── */
        @media (max-width: 991.98px) {
            .page-bottom-spacer { height: 70px; }
        }

        /* ── Desktop (≥992px) ── */
        @media (min-width: 992px) {

            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Layout */
            .desktop-layout {
                display: flex;
                min-height: calc(100vh - 50px);
            }

            /* Sidebar */
            .desktop-sidebar {
                width: 220px;
                flex-shrink: 0;
                background: #fff;
                border-right: 1px solid #e9ecef;
                padding: 20px 0;
                position: fixed;
                top: 50px;
                bottom: 0;
                overflow-y: auto;
            }
            .desktop-sidebar .sidebar-title {
                font-size: 11px; font-weight: 700; color: #aaa;
                text-transform: uppercase; letter-spacing: 1px; padding: 0 20px 8px;
            }
            .desktop-sidebar .sidebar-link {
                display: flex; align-items: center; gap: 12px;
                padding: 10px 20px; color: #444; font-size: 14px;
                text-decoration: none; transition: background .15s, color .15s;
            }
            .desktop-sidebar .sidebar-link:hover,
            .desktop-sidebar .sidebar-link.active {
                background: #e8f0fe; color: #007bff;
            }
            .desktop-sidebar .sidebar-link i { width: 20px; text-align: center; font-size: 15px; }

            /* Main */
            .desktop-main {
                margin-left: 220px;
                flex: 1;
                padding: 24px;
                box-sizing: border-box;
            }

            /* Sembunyikan mobile wrapper */
            .wrapper { display: none !important; }

            /* Search card desktop: lebih compact, centered */
            .desktop-search-card {
                max-width: 520px;
                margin: 0 auto 24px;
            }

            /* Grid dua kolom untuk hasil */
            .result-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                max-width: 900px;
                margin: 0 auto;
            }

            /* Info + timeline di kiri, produk di kanan */
            .result-grid .col-left { display: flex; flex-direction: column; gap: 12px; }
            .result-grid .col-right { display: flex; flex-direction: column; gap: 12px; }
            .result-grid .section-card { margin-bottom: 0; }

            /* Tombol belanja span full */
            .result-grid .full-col {
                grid-column: 1 / -1;
            }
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

    <!-- ══════════════════════════════
         MOBILE (< 992px)
    ══════════════════════════════ -->
    <div class="wrapper d-lg-none">

        <!-- Search Box -->
        <div class="search-card">
            <div class="card-icon"><i class="fas fa-search"></i></div>
            <h6>Lacak Pesanan Kamu</h6>
            <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout</p>
            <div class="form-group mb-3">
                <label>Kode Pesanan <span class="text-danger">*</span></label>
                <input type="text" class="form-control input-order-code"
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
                    <input type="tel" class="form-control input-phone"
                           placeholder="08xxxxxxxxxx" style="border-radius:0 8px 8px 0;">
                </div>
            </div>
            <button class="btn-track btn-track-mobile">
                <i class="fas fa-search mr-1"></i> Lacak Pesanan
            </button>
        </div>

        <!-- Hasil -->
        <div id="result-section">
            <div class="section-card">
                <div class="order-code-box">
                    <p class="order-code-label">Kode Pesanan</p>
                    <div class="order-code-value" id="res-order-code"></div>
                </div>
                <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                <div class="info-row"><span class="label">Nama</span><span class="value" id="res-name"></span></div>
                <div class="info-row"><span class="label">No. HP</span><span class="value" id="res-phone"></span></div>
                <div class="info-row"><span class="label">Alamat</span><span class="value" id="res-address"></span></div>
                <div id="res-notes-row" class="info-row" style="display:none;">
                    <span class="label">Catatan</span><span class="value" id="res-notes"></span>
                </div>
                <div class="info-row"><span class="label">Tanggal Order</span><span class="value" id="res-date"></span></div>
            </div>
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shipping-fast mr-1"></i> Status Pengiriman</div>
                <div class="timeline" id="status-timeline"></div>
            </div>
            <div class="section-card">
                <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
                <div id="res-items"></div>
                <div class="total-row">
                    <span>Total Pembayaran</span>
                    <span style="color:#007bff;" id="res-total"></span>
                </div>
            </div>
            <a href="{{ url('/') }}" class="d-block text-center text-decoration-none"
               style="background:linear-gradient(135deg,#007bff,#0056b3); color:#fff;
                      border-radius:12px; padding:13px; font-size:14px; font-weight:700;
                      box-shadow:0 4px 12px rgba(0,123,255,0.3); margin-bottom:8px;">
                <i class="fas fa-store mr-1"></i> Belanja Lagi
            </a>
        </div>

        <div class="page-bottom-spacer"></div>
    </div>

    <!-- ══════════════════════════════
         DESKTOP (≥ 992px)
    ══════════════════════════════ -->
    <div class="desktop-layout">

        <!-- Sidebar -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link" href="{{ url('marketplace') }}">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a class="sidebar-link active" href="#">
                <i class="fas fa-search"></i> Lacak Pesanan
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-tasks"></i> Aktivitas
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
            <a class="sidebar-link" href="#">
                <i class="fas fa-user"></i> Profil
            </a>
            <hr class="mx-3">
            <a class="sidebar-link text-danger" href="#">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </aside>

        <!-- Konten Utama Desktop -->
        <main class="desktop-main d-none d-lg-block w-100">

            <!-- Search Card desktop -->
            <div class="search-card desktop-search-card">
                <div class="card-icon"><i class="fas fa-search"></i></div>
                <h6>Lacak Pesanan Kamu</h6>
                <p>Masukkan kode pesanan dan nomor HP yang digunakan saat checkout</p>
                <div class="form-group mb-3">
                    <label>Kode Pesanan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control input-order-code"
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
                        <input type="tel" class="form-control input-phone"
                               placeholder="08xxxxxxxxxx" style="border-radius:0 8px 8px 0;">
                    </div>
                </div>
                <button class="btn-track btn-track-desktop">
                    <i class="fas fa-search mr-1"></i> Lacak Pesanan
                </button>
            </div>

            <!-- Hasil desktop: dua kolom -->
            <div id="result-section-desktop" style="display:none;">
                <div class="result-grid">

                    <!-- Kiri: info pengiriman + timeline -->
                    <div class="col-left">
                        <div class="section-card">
                            <div class="order-code-box">
                                <p class="order-code-label">Kode Pesanan</p>
                                <div class="order-code-value" id="res-order-code-d"></div>
                            </div>
                            <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                            <div class="info-row"><span class="label">Nama</span><span class="value" id="res-name-d"></span></div>
                            <div class="info-row"><span class="label">No. HP</span><span class="value" id="res-phone-d"></span></div>
                            <div class="info-row"><span class="label">Alamat</span><span class="value" id="res-address-d"></span></div>
                            <div id="res-notes-row-d" class="info-row" style="display:none;">
                                <span class="label">Catatan</span><span class="value" id="res-notes-d"></span>
                            </div>
                            <div class="info-row"><span class="label">Tanggal Order</span><span class="value" id="res-date-d"></span></div>
                        </div>

                        <div class="section-card">
                            <div class="section-title"><i class="fas fa-shipping-fast mr-1"></i> Status Pengiriman</div>
                            <div class="timeline" id="status-timeline-d"></div>
                        </div>
                    </div>

                    <!-- Kanan: produk dipesan -->
                    <div class="col-right">
                        <div class="section-card">
                            <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
                            <div id="res-items-d"></div>
                            <div class="total-row">
                                <span>Total Pembayaran</span>
                                <span style="color:#007bff;" id="res-total-d"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol full width -->
                    <div class="full-col">
                        <a href="{{ url('/') }}" class="d-block text-center text-decoration-none"
                           style="background:linear-gradient(135deg,#007bff,#0056b3); color:#fff;
                                  border-radius:12px; padding:13px; font-size:14px; font-weight:700;
                                  box-shadow:0 4px 12px rgba(0,123,255,0.3);">
                            <i class="fas fa-store mr-1"></i> Belanja Lagi
                        </a>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <!-- Bottom Navbar (mobile only) -->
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
// RENDER TIMELINE — dari data order_trackings
// ══════════════════════════════════════════════
function renderTimeline(order, trackings, allSteps, statusOrder, targetId) {

    const currentStatus = order.status;

    // Jika cancelled
    if (currentStatus === 'cancelled') {
        $('#' + targetId).html(`
            <div class="timeline-item">
                <div class="timeline-dot active" style="background:#dc3545;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="timeline-content">
                    <p class="tl-label">Pesanan Dibatalkan</p>
                    <p class="tl-desc">Pesanan ini telah dibatalkan oleh admin</p>
                    <span class="tl-badge" style="background:#fde8e8; color:#dc3545;">Dibatalkan</span>
                </div>
            </div>
        `);
        return;
    }

    // Map tracking by status untuk akses cepat
    const trackingMap = {};
    trackings.forEach(function (t) {
        trackingMap[t.status] = t;
    });

    const currentIdx = statusOrder.indexOf(currentStatus);
    let html = '';

    // ── Step 1: pending selalu ada (dari created_at order) ──
    statusOrder.forEach(function (status, idx) {
        const step      = allSteps[status];
        const tracked   = trackingMap[status] || null;
        const isPassed  = idx < currentIdx;
        const isActive  = idx === currentIdx;
        const isInactive = idx > currentIdx;

        let dotClass = '', dotStyle = '', labelClass = '';
        if (isActive) {
            dotClass = 'active';
            dotStyle = `background:${step.color};`;
        } else if (isPassed) {
            dotClass = 'passed';
        }
        if (isInactive) labelClass = 'inactive';

        const itemClass = (isPassed || isActive) ? 'done-step' : '';

        // Deskripsi: ambil dari DB tracking jika ada, fallback default
        let desc = 'Menunggu...';
        let dateStr = '';
        let actor = '';

        if (status === 'pending') {
            desc    = 'Pesanan masuk dan menunggu konfirmasi dari penjual';
            dateStr = formatDate(order.created_at);
            actor   = 'Sistem';
        } else if (tracked) {
            desc    = tracked.description;
            dateStr = formatDate(tracked.created_at);
            actor   = tracked.actor || 'Admin';
        }

        // Badge
        let badge = '';
        if (isActive) {
            badge = `<span class="tl-badge" style="background:${step.color}22; color:${step.color};">
                        ● ${step.label}
                     </span>`;
        } else if (isPassed) {
            badge = `<span class="tl-badge" style="background:#e8f4ff; color:#007bff;">✓ Selesai</span>`;
        }

        // Info tanggal & aktor
        let meta = '';
        if ((isActive || isPassed) && dateStr) {
            meta = `<small style="color:#aaa; font-size:11px; display:block; margin-top:3px;">
                        <i class="fas fa-clock" style="font-size:10px;"></i> ${dateStr}
                        &nbsp;·&nbsp;
                        <i class="fas fa-user" style="font-size:10px;"></i> ${actor}
                    </small>`;
        }

        html += `
        <div class="timeline-item ${itemClass}">
            <div class="timeline-dot ${dotClass}" style="${dotStyle}">
                <i class="${step.icon}"></i>
            </div>
            <div class="timeline-content">
                <p class="tl-label ${labelClass}">${step.label}</p>
                <p class="tl-desc">${desc}</p>
                ${badge}
                ${meta}
            </div>
        </div>
        `;
    });

    $('#' + targetId).html(html);
}

// ══════════════════════════════════════════════
// ISI HASIL KE DOM
// ══════════════════════════════════════════════
function fillResult(res, suffix) {
    const order  = res.order;
    const items  = res.items;

    // Info pengiriman
    $('#res-order-code' + suffix).text(order.order_code);
    $('#res-name' + suffix).text(order.customer_name);
    $('#res-phone' + suffix).text(order.customer_phone);
    $('#res-address' + suffix).text(order.customer_address);
    $('#res-date' + suffix).text(formatDate(order.created_at));
    $('#res-total' + suffix).text('Rp ' + formatRupiah(order.total_price));

    if (order.notes) {
        $('#res-notes' + suffix).text(order.notes);
        $('#res-notes-row' + suffix).show();
    } else {
        $('#res-notes-row' + suffix).hide();
    }

    // Timeline
    const timelineId = suffix === '-d' ? 'status-timeline-d' : 'status-timeline';
    renderTimeline(order, res.trackings, res.all_steps, res.status_order, timelineId);

    // Produk
    let itemsHtml = '';
    items.forEach(function (item) {
        const cover = item.product_cover || 'https://placehold.co/50x50?text=No+Img';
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
    $('#res-items' + suffix).html(itemsHtml);
}

// ══════════════════════════════════════════════
// LACAK PESANAN
// ══════════════════════════════════════════════
function doTrack(btn, isMobile) {

    const orderCodeVal = isMobile
        ? $('.wrapper .input-order-code').val().trim()
        : $('.desktop-main .input-order-code').val().trim();

    const phone = isMobile
        ? $('.wrapper .input-phone').val().trim()
        : $('.desktop-main .input-phone').val().trim();

    if (!orderCodeVal || !phone) {
        Swal.fire({
            icon: 'warning', title: 'Lengkapi Data',
            text: 'Kode pesanan dan nomor HP wajib diisi.',
            confirmButtonColor: '#007bff',
        });
        return;
    }

    btn.prop('disabled', true)
       .html('<i class="fas fa-spinner fa-spin mr-1"></i> Mencari...');

    $('#result-section').hide();
    $('#result-section-desktop').hide();

    $.ajax({
        url : "{{ url('endpoint/track-order') }}",
        type: 'GET',
        data: { order_code: orderCodeVal, phone: phone },
        success: function (res) {
            if (!res.success) {
                Swal.fire({
                    icon: 'error', title: 'Tidak Ditemukan',
                    text: res.message, confirmButtonColor: '#007bff',
                });
                return;
            }

            if (isMobile) {
                fillResult(res, '');
                $('#result-section').show();
                $('html, body').animate({
                    scrollTop: $('#result-section').offset().top - 80
                }, 400);
            } else {
                fillResult(res, '-d');
                $('#result-section-desktop').show();
                $('html, body').animate({
                    scrollTop: $('#result-section-desktop').offset().top - 100
                }, 400);
            }
        },
        error: function (xhr) {
            let msg = 'Pesanan tidak ditemukan.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            Swal.fire({
                icon: 'error', title: 'Tidak Ditemukan',
                text: msg, confirmButtonColor: '#007bff',
            });
        },
        complete: function () {
            btn.prop('disabled', false)
               .html('<i class="fas fa-search mr-1"></i> Lacak Pesanan');
        }
    });
}

$(document).ready(function () {

    // Tombol mobile
    $(document).on('click', '.btn-track-mobile', function () {
        doTrack($(this), true);
    });

    // Tombol desktop
    $(document).on('click', '.btn-track-desktop', function () {
        doTrack($(this), false);
    });

    // Enter key
    $(document).on('keypress', '.input-order-code, .input-phone', function (e) {
        if (e.which === 13) {
            const isMobile = $(this).closest('.wrapper').length > 0;
            const btn = isMobile ? $('.btn-track-mobile') : $('.btn-track-desktop');
            doTrack(btn, isMobile);
        }
    });

    // Auto uppercase
    $(document).on('input', '.input-order-code', function () {
        $(this).val($(this).val().toUpperCase());
    });

});
</script>
</body>
</html>
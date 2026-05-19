<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            padding-bottom: 80px;
            font-family: 'Segoe UI', sans-serif;
        }

        .icon-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ── Search Bar ── */
        .search-wrapper {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #007bff;
            padding: 12px 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .search-wrapper .input-group {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        .search-wrapper .form-control {
            border: none;
            border-radius: 0;
            padding: 10px 16px;
            font-size: 14px;
            background: #fff;
        }
        .search-wrapper .form-control:focus {
            box-shadow: none;
            outline: none;
        }
        .search-wrapper .btn-search {
            background: #fff;
            border: none;
            padding: 10px 18px;
            color: #007bff;
            font-size: 16px;
            border-left: 1px solid #e0e0e0;
            cursor: pointer;
        }
        .search-wrapper .btn-search:hover { background: #f0f4ff; }

        /* ── Filter chips ── */
        .filter-chips {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 10px 15px;
            scrollbar-width: none;
            background: #fff;
            border-bottom: 1px solid #eee;
        }
        .filter-chips::-webkit-scrollbar { display: none; }
        .chip {
            flex-shrink: 0;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            border: 1.5px solid #007bff;
            color: #007bff;
            background: #fff;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }
        .chip.active, .chip:hover {
            background: #007bff;
            color: #fff;
        }

        /* ── Result info ── */
        .result-info {
            padding: 10px 15px 4px;
            font-size: 13px;
            color: #888;
        }

        /* ── Product Grid ── */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 8px 12px 12px;
        }
        @media (min-width: 576px) {
            .product-grid { grid-template-columns: repeat(3, 1fr); }
        }

        /* ── Product Card ── */
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }
        .product-card .badge-sale {
            position: absolute;
            top: 8px; left: 8px;
            background: #ff3b3b;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 6px;
            z-index: 1;
        }
        .product-card .badge-new { background: #28a745; }
        .product-card .img-wrap {
            width: 100%;
            padding-top: 100%;
            position: relative;
            overflow: hidden;
            background: #f0f0f0;
        }
        .product-card .img-wrap img {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover .img-wrap img { transform: scale(1.05); }
        .product-card .card-info { padding: 9px 10px 11px; }
        .product-card .product-name {
            font-size: 13px;
            font-weight: 500;
            color: #222;
            margin: 0 0 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-card .product-price {
            font-size: 14px;
            font-weight: 700;
            color: #007bff;
            margin: 0;
        }
        .product-card .product-original-price {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0;
        }
        .product-card .product-rating {
            font-size: 11px;
            color: #f5a623;
            margin-top: 3px;
        }
        .product-card .product-rating span { color: #999; font-size: 10px; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #007bff;
            padding: 0.2rem 0;
            z-index: 999;
        }
        .nav-link-custom {
            color: white;
            text-align: center;
            padding: 0.5rem;
            text-decoration: none;
        }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative;
            transform: translateY(-50%);
            width: 50px; height: 50px;
            border-radius: 50%;
            background-color: #32CD32;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
        }
        .report-button::before {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            width: 70px; height: 70px;
            background-color: white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -2;
        }
        .report-button::after {
            content: '';
            position: absolute;
            top: 50%; left: 50%;
            width: 58px; height: 58px;
            background-color: #32CD32;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        /* ── Mobile spacer ── */
        @media (max-width: 991.98px) {
            .page-bottom-spacer { height: 70px; }
        }

        /* ── Desktop overrides (≥992px) ── */
        @media (min-width: 992px) {

            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Sembunyikan sidebar & search-wrapper lama */
            .desktop-sidebar { display: none !important; }
            .search-wrapper  { display: none !important; }

            /* Layout */
            .desktop-layout { display: block; }
            .desktop-main { margin-left: 0; box-sizing: border-box; min-width: 0; }

            /* Grid 4 kolom */
            .product-grid {
                grid-template-columns: repeat(4, 1fr);
                padding: 10px 24px;
                gap: 16px;
            }

            .filter-chips  { padding: 10px 24px; }
            .result-info   { padding: 10px 24px 4px; }

            /* ── Navbar horizontal ── */
            .navbar-desktop {
                display: flex; align-items: center;
                background: #007bff; padding: 0 24px; height: 56px;
                position: sticky; top: 0; z-index: 200; gap: 16px;
            }
            .navbar-desktop .nd-brand {
                color: #fff; font-weight: 700; font-size: 17px;
                white-space: nowrap; text-decoration: none !important;
                display: flex; align-items: center; gap: 8px; flex-shrink: 0;
            }
            .navbar-desktop .nd-menu {
                display: flex; align-items: center; gap: 4px; flex-shrink: 0;
            }
            .navbar-desktop .nd-link {
                color: rgba(255,255,255,0.82); font-size: 13px; font-weight: 500;
                padding: 6px 12px; border-radius: 6px;
                text-decoration: none !important;
                display: flex; align-items: center; gap: 6px;
                transition: background .15s, color .15s; white-space: nowrap; cursor: pointer;
            }
            .navbar-desktop .nd-link:hover { background: rgba(255,255,255,0.15); color: #fff; }
            .navbar-desktop .nd-link.active {
                background: rgba(255,255,255,0.22);
                color: #fff;
                font-weight: 700;
                border-radius: 6px;
            }
            .navbar-desktop .nd-search {
                flex: 1; position: relative; max-width: 480px;
            }
            .navbar-desktop .nd-search input {
                width: 100%; padding: 7px 14px 7px 36px; border-radius: 20px;
                border: none; font-size: 13px; outline: none;
                background: rgba(255,255,255,0.95);
            }
            .navbar-desktop .nd-search .fa-search {
                position: absolute; left: 12px; top: 50%;
                transform: translateY(-50%); color: #aaa; font-size: 13px;
            }
            .navbar-desktop .nd-cart {
                position: relative; color: #fff; flex-shrink: 0;
                text-decoration: none !important;
            }
            .navbar-desktop .nd-cart .notification-badge { position: absolute; top: -6px; right: -8px; }
            .navbar-desktop .nd-divider {
                width: 1px; height: 24px;
                background: rgba(255,255,255,0.3); flex-shrink: 0;
            }

            /* Dropdown */
            .nd-dropdown { position: relative; }
            .nd-dropdown-toggle { cursor: pointer; user-select: none; }
            .nd-dropdown-toggle .nd-caret {
                font-size: 10px; margin-left: 3px; opacity: .7; transition: transform .2s;
            }
            .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
            .nd-dropdown-menu {
                display: none; position: absolute;
                top: calc(100% + 8px); left: 0;
                background: #fff; border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 220px; z-index: 500; padding: 6px 0;
            }
            .nd-dropdown.open .nd-dropdown-menu { display: block; animation: dropFade .15s ease; }
            @keyframes dropFade {
                from { opacity:0; transform:translateY(-6px); }
                to   { opacity:1; transform:translateY(0); }
            }
            .nd-dropdown-menu .dd-item {
                display: flex; align-items: center; gap: 10px;
                padding: 9px 16px; font-size: 13px; color: #333;
                text-decoration: none !important;
                transition: background .12s, color .12s; position: relative; cursor: pointer;
            }
            .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
            .nd-dropdown-menu .dd-item i.dd-icon { width: 16px; text-align: center; color: #888; font-size: 13px; }
            .nd-dropdown-menu .dd-item:hover i.dd-icon { color: #007bff; }
            .nd-dropdown-menu .dd-label {
                font-size: 10px; font-weight: 700; color: #aaa;
                text-transform: uppercase; letter-spacing: .8px; padding: 10px 16px 4px; display: block;
            }
            .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
            .nd-dropdown-menu .dd-item.has-sub::after {
                content: '\f054'; font-family: 'Font Awesome 5 Free';
                font-weight: 900; font-size: 10px; color: #ccc; margin-left: auto;
            }
            .nd-dropdown-menu .dd-submenu {
                position: absolute; left: 100%; top: 0;
                background: #fff; border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 180px; display: none; padding: 6px 0; z-index: 600;
            }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu { display: block; animation: dropFade .15s ease; }

            /* Footer */
            .desktop-footer {
                width: 100%; background: #fff;
                padding: 32px 40px 0; border-top: 1px solid #e9ecef; margin-top: 40px;
            }
            .footer-grid {
                display: grid; grid-template-columns: repeat(4, 1fr);
                gap: 32px; max-width: 1200px; margin: 0 auto 28px;
            }
            .footer-heading { font-size: 11px; font-weight: 700; color: #444; letter-spacing: 1px; margin-bottom: 12px; }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a { font-size: 13px; color: #666 !important; text-decoration: none !important; transition: color .15s; }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px;
                background: #111; color: #fff !important; border-radius: 8px;
                padding: 8px 14px; font-size: 13px; text-decoration: none !important; transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a { font-size: 20px; color: #444 !important; text-decoration: none !important; transition: color .15s; }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef; text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 0 8px; margin: 0 -40px; padding-left: 40px; padding-right: 40px;
            }

            /* Chat float */
            .chat-float {
                position: fixed; bottom: 28px; right: 24px; z-index: 9999;
                display: flex; align-items: center; gap: 8px;
                background: #dc3545; color: #fff; border-radius: 50px;
                padding: 12px 20px; font-size: 14px; font-weight: 700;
                text-decoration: none !important; box-shadow: 0 4px 16px rgba(220,53,69,0.4);
                transition: opacity .2s, transform .2s;
            }
            .chat-float:hover { opacity: .9; transform: translateY(-2px); color: #fff; }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat { margin-left: 6px; font-size: 13px; opacity: .7; cursor: pointer; line-height: 1; }
            .chat-float .close-chat:hover { opacity: 1; }
        }
    </style>
</head>
<body>

    <!-- Navbar Desktop (hidden on mobile) -->
    <nav class="navbar-desktop d-none d-lg-flex">
        <a class="nd-brand" href="{{ url('marketplace') }}">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
        <div class="nd-divider"></div>
        <div class="nd-menu">
            <a class="nd-link" href="{{ url('marketplace') }}"><i class="fas fa-home"></i> Beranda</a>
            <a class="nd-link active" href="#"><i class="fas fa-search"></i> Pencarian</a>
            <a class="nd-link" href="#"><i class="fas fa-tasks"></i> Aktivitas</a>
            <div class="nd-dropdown" id="dd-laporan">
                <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-laporan')">
                    <i class="fas fa-file-alt"></i> Laporan
                    <i class="fas fa-chevron-down nd-caret"></i>
                </span>
                <div class="nd-dropdown-menu">
                    <span class="dd-label">Keuangan</span>
                    <a class="dd-item" href="#"><i class="fas fa-chart-bar dd-icon"></i> Laporan Penjualan</a>
                    <a class="dd-item" href="#"><i class="fas fa-wallet dd-icon"></i> Laporan Keuangan</a>
                    <div class="dd-divider"></div>
                    <span class="dd-label">Operasional</span>
                    <a class="dd-item" href="#"><i class="fas fa-boxes dd-icon"></i> Laporan Stok</a>
                    <div class="dd-item has-sub">
                        <i class="fas fa-shopping-bag dd-icon"></i> Laporan Pesanan
                        <div class="dd-submenu">
                            <a class="dd-item" href="#"><i class="fas fa-clock dd-icon"></i> Pesanan Pending</a>
                            <a class="dd-item" href="#"><i class="fas fa-check-circle dd-icon"></i> Pesanan Selesai</a>
                            <a class="dd-item" href="#"><i class="fas fa-times-circle dd-icon"></i> Pesanan Dibatalkan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div style="flex:0 0 10px;"></div>

        <div class="nd-search">
            <i class="fas fa-search"></i>
            <input id="searchInputDesktop" type="search" placeholder="Cari produk..." autocomplete="off">
        </div>
        <div class="nd-divider"></div>
        <div class="nd-dropdown" id="dd-profil">
            <span class="nd-link nd-dropdown-toggle" onclick="toggleDropdown('dd-profil')" style="gap:8px;">
                <span style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-user" style="font-size:13px;"></i>
                </span>
                <i class="fas fa-chevron-down nd-caret"></i>
            </span>
            <div class="nd-dropdown-menu" style="right:0;left:auto;min-width:180px;">
                <div style="padding:12px 16px 10px; border-bottom:1px solid #f0f0f0;">
                    <div style="font-weight:700;font-size:13px;color:#222;">Nama Pengguna</div>
                    <div style="font-size:11px;color:#aaa;">user@email.com</div>
                </div>
                <a class="dd-item" href="#"><i class="fas fa-id-card dd-icon"></i> Data Diri</a>
                <a class="dd-item" href="#"><i class="fas fa-lock dd-icon"></i> Ganti Password</a>
                <a class="dd-item" href="#"><i class="fas fa-bell dd-icon"></i> Notifikasi</a>
                <div class="dd-divider"></div>
                <a class="dd-item" href="#" style="color:#dc3545;">
                    <i class="fas fa-sign-out-alt dd-icon" style="color:#dc3545;"></i> Logout
                </a>
            </div>
        </div>
        <a class="nd-cart" href="{{ url('marketplace/cart') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="notification-badge">0</span>
        </a>
    </nav>

    <!-- Search Bar (mobile only) -->
    <div class="search-wrapper d-lg-none">
        <div class="d-flex align-items-center gap-2">
            <div class="input-group flex-grow-1">
                <input type="text" class="form-control" placeholder="Cari produk, merek, kategori..." id="searchInput" value="{{ $keyword ?? '' }}">
                <button class="btn-search" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div class="icon-container">
                <div style="position: relative; color: white;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="notification-badge">99</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

        <!-- Konten Utama -->
        <main class="desktop-main w-100">

            <!-- Filter Chips -->
            <div class="filter-chips">
                <div class="chip active">Semua</div>
                <div class="chip">Terlaris</div>
                <div class="chip">Termurah</div>
                <div class="chip">Terbaru</div>
                <div class="chip">Rating</div>
            </div>

            <!-- Result Info -->
            <div class="result-info">
                Menampilkan <strong>128</strong> produk
            </div>

            <!-- Product Grid -->
            <div class="product-grid"></div>

            <!-- Pagination -->
            <div id="pagination-wrapper" class="d-flex justify-content-center align-items-center gap-2 py-3 px-3 flex-wrap" style="margin-bottom: 20px;"></div>

            <!-- Spacer mobile -->
            <div class="page-bottom-spacer"></div>

        </main>
    </div>

    <!-- Bottom Navbar (mobile only) -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-home fa-lg"></i><br>
                    <span>HOME</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-tasks fa-lg"></i><br>
                    <span>ACTIVITY</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom report-button" href="#">
                    <i class="fas fa-file-alt fa-2x"></i>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-user fa-lg"></i><br>
                    <span>PROFILE</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link-custom" href="#">
                    <i class="fas fa-sign-out-alt fa-lg"></i><br>
                    <span>LOGOUT</span>
                </a>
            </li>
        </ul>
    </nav>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

    // ── State ────────────────────────────────────────────────────
    let currentPage    = 1;
    let currentKeyword = '';
    let currentFilter  = 'semua';
    let currentCategory = '';
    let isLoading      = false;

    // Jika category dari URL tidak ada di chip yang tersedia,
    // tampilkan label kategori aktif di atas result info
    if (currentCategory !== '') {
        $('.result-info').before(`
            <div style="padding: 6px 15px; background:#e8f0fe; font-size:12px; color:#1a56db;">
                <i class="fas fa-tag" style="font-size:11px;"></i>
                Filter kategori: <strong>${currentCategory}</strong>
                <a href="#" id="clear-category" style="margin-left:8px; color:#e53935; font-size:11px;">✕ Hapus filter</a>
            </div>
        `);
    }

    // Klik hapus filter kategori
    $(document).on('click', '#clear-category', function (e) {
        e.preventDefault();
        currentCategory = '';
        currentPage = 1;
        $('#clear-category').parent().remove();
        $('.chip').removeClass('active');
        $('.chip:first').addClass('active');
        fetchProducts(1);
    });

    // ── Ambil keyword dari URL jika ada ─────────────────────────
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('q')) {
        currentKeyword = urlParams.get('q');
        $('#searchInput').val(currentKeyword);
    }

    if (urlParams.get('category')) {
        currentCategory = urlParams.get('category');

        // Aktifkan chip yang sesuai jika ada
        $('.chip').each(function () {
            if ($(this).text().trim() === currentCategory) {
                $('.chip').removeClass('active');
                $(this).addClass('active');
            }
        });
    }

    // ── Fungsi format Rupiah ─────────────────────────────────────
    function formatRupiah(angka) {
        if (!angka) return '0';
        return parseInt(angka).toLocaleString('id-ID');
    }

    // ── Fungsi render bintang rating ────────────────────────────
    function renderStars(rating) {
        rating = parseFloat(rating) || 0;
        let starsHtml = '';
        
        for (let i = 1; i <= 5; i++) {
            if (rating >= i) {
                // Bintang penuh
                starsHtml += '<i class="fas fa-star"></i>';
            } else if (rating >= i - 0.5) {
                // Bintang setengah
                starsHtml += '<i class="fas fa-star-half-alt"></i>';
            } else {
                // Bintang kosong
                starsHtml += '<i class="far fa-star"></i>';
            }
        }
        
        return starsHtml;
    }

    // ── Fungsi utama: fetch & render produk ─────────────────────
    function fetchProducts(page = 1) {
        if (isLoading) return;
        isLoading = true;

        // Tampilkan skeleton loading
        showSkeleton();

        $.ajax({
            url: "{{ url('endpoint/search') }}",
            type: 'GET',
            data: {
                q        : currentKeyword,
                filter   : currentFilter,
                category : currentCategory,
                page     : page,
            },
            success: function (res) {
                currentPage = res.current_page;
                renderProducts(res);
                renderPagination(res);
                updateResultInfo(res);
            },
            error: function () {
                $('.product-grid').html(`
                    <div class="col-span-2 text-center py-5 text-danger">
                        <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                        <p>Terjadi kesalahan. Coba lagi nanti.</p>
                    </div>
                `);
            },
            complete: function () {
                isLoading = false;
            }
        });
    }

    // ── Render produk ────────────────────────────────────────────
    function renderProducts(res) {
        const grid = $('.product-grid');

        if (res.data.length === 0) {
            grid.html(`
                <div style="grid-column: 1 / -1; text-align:center; padding: 50px 20px;">
                    <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png"
                         style="width:100px; opacity:0.4; margin-bottom:16px;" alt="empty">
                    <p style="color:#aaa; font-size:14px; margin:0;">
                        Produk "<strong>${res.keyword}</strong>" tidak ditemukan
                    </p>
                    <p style="color:#ccc; font-size:12px;">Coba kata kunci lain atau ubah filter</p>
                </div>
            `);
            return;
        }

        let html = '';
        res.data.forEach(function (item) {

            const price         = formatRupiah(item.price_discount || item.price);
            const originalPrice = item.price_discount
                ? `<p class="product-original-price">Rp ${formatRupiah(item.price)}</p>`
                : '';
            
            // ← UBAH BAGIAN INI: ambil rating dari database
            const rating        = parseFloat(item.rating) || 0;
            const starsHtml     = renderStars(rating);
            const ratingText    = rating > 0 ? rating.toFixed(1) : '0.0';
            
            const cover         = item.cover || 'https://www.footstepfootwear.com/wp-content/uploads/2023/10/2-1.jpg';

            let badge = '';
            if (item.discount_percent >= 5) {
                badge = `<span class="badge-sale">-${item.discount_percent}%</span>`;
            }

            html += `
            <div class="product-card" onclick="window.location.href='{{ url('marketplace/detail') }}/${item.id}/${item.slug}'">
                ${badge}
                <div class="img-wrap">
                    <img src="${cover}" alt="${item.name}" loading="lazy">
                </div>
                <div class="card-info">
                    <p class="product-name">${item.name}</p>
                    <p class="product-price">Rp ${price}</p>
                    ${originalPrice}
                    <div class="product-rating" style="color:#ffc107;">
                        ${starsHtml} <span style="color:#999;">${ratingText}</span>
                    </div>
                </div>
            </div>
            `;
        });

        grid.html(html);

        // Scroll ke atas produk saat ganti halaman
        $('html, body').animate({ scrollTop: $('.product-grid').offset().top - 120 }, 300);
    }

    // ── Render pagination ────────────────────────────────────────
    function renderPagination(res) {
        const wrapper   = $('#pagination-wrapper');
        const lastPage  = res.last_page;
        const curPage   = res.current_page;

        if (lastPage <= 1) {
            wrapper.html('');
            return;
        }

        let html = '';

        // Tombol Prev
        html += `
            <button class="btn btn-sm ${curPage === 1 ? 'btn-secondary disabled' : 'btn-outline-primary'} page-btn"
                    data-page="${curPage - 1}" ${curPage === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>
        `;

        // Halaman: tampilkan max 5 nomor di sekitar halaman aktif
        const range  = 2;
        const start  = Math.max(1, curPage - range);
        const end    = Math.min(lastPage, curPage + range);

        if (start > 1) {
            html += `<button class="btn btn-sm btn-outline-primary page-btn" data-page="1">1</button>`;
            if (start > 2) html += `<span class="px-1 text-muted">…</span>`;
        }

        for (let i = start; i <= end; i++) {
            html += `
                <button class="btn btn-sm ${i === curPage ? 'btn-primary' : 'btn-outline-primary'} page-btn"
                        data-page="${i}">${i}</button>
            `;
        }

        if (end < lastPage) {
            if (end < lastPage - 1) html += `<span class="px-1 text-muted">…</span>`;
            html += `<button class="btn btn-sm btn-outline-primary page-btn" data-page="${lastPage}">${lastPage}</button>`;
        }

        // Tombol Next
        html += `
            <button class="btn btn-sm ${curPage === lastPage ? 'btn-secondary disabled' : 'btn-outline-primary'} page-btn"
                    data-page="${curPage + 1}" ${curPage === lastPage ? 'disabled' : ''}>
                <i class="fas fa-chevron-right"></i>
            </button>
        `;

        wrapper.html(html);
    }

    // ── Update info hasil pencarian ──────────────────────────────
    function updateResultInfo(res) {
        const start = res.total === 0 ? 0 : (res.current_page - 1) * res.per_page + 1;
        const end   = Math.min(res.current_page * res.per_page, res.total);
        let text    = `Menampilkan <strong>${start}–${end}</strong> dari <strong>${res.total}</strong> produk`;
        if (res.keyword) text += ` untuk "<strong>${res.keyword}</strong>"`;
        $('.result-info').html(text);
    }

    // ── Skeleton loading ─────────────────────────────────────────
    function showSkeleton() {
        let html = '';
        for (let i = 0; i < 6; i++) {
            html += `
            <div class="product-card" style="pointer-events:none;">
                <div class="img-wrap" style="background: linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);
                     background-size: 200% 100%; animation: shimmer 1.2s infinite;"></div>
                <div class="card-info">
                    <div style="height:12px; background:#eee; border-radius:4px; margin-bottom:6px; width:80%;"></div>
                    <div style="height:14px; background:#eee; border-radius:4px; width:50%;"></div>
                </div>
            </div>
            `;
        }
        $('.product-grid').html(html);
    }

    // ── Event: Klik tombol search ────────────────────────────────
    $('.btn-search').on('click', function () {
        doSearch();
    });

    // ── Event: Enter di input search ────────────────────────────
    $('#searchInput').on('keypress', function (e) {
        if (e.which === 13) doSearch();
    });

    // ── Event: Filter chip ───────────────────────────────────────
    $(document).on('click', '.chip', function () {
        $('.chip').removeClass('active');
        $(this).addClass('active');

        const val = $(this).text().trim().toLowerCase();

        // Cek apakah chip = kategori atau filter sort
        const sortFilters = ['semua', 'terlaris', 'termurah', 'terbaru', 'rating'];
        if (sortFilters.includes(val)) {
            currentFilter   = val;
            currentCategory = '';
        } else {
            currentCategory = $(this).text().trim();
            currentFilter   = 'semua';
        }

        currentPage = 1;
        fetchProducts(1);
    });

    // ── Event: Klik halaman pagination ──────────────────────────
    $(document).on('click', '.page-btn:not(.disabled)', function () {
        const page = parseInt($(this).data('page'));
        if (page !== currentPage) fetchProducts(page);
    });

    // ── Fungsi trigger pencarian ─────────────────────────────────
    function doSearch() {
        currentKeyword = $('#searchInput').val().trim();
        currentPage    = 1;
        fetchProducts(1);
    }

    // ── CSS shimmer untuk skeleton ───────────────────────────────
    $('<style>')
        .text(`@keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }`)
        .appendTo('head');

    // ── Load awal ────────────────────────────────────────────────
    fetchProducts(1);

});
</script>

    <!-- Footer (desktop only) -->
    <footer class="desktop-footer d-none d-lg-block">
        <div class="footer-grid">
            <div>
                <p class="footer-heading">APLIKASI</p>
                <a href="#" class="footer-store-btn">
                    <i class="fab fa-google-play"></i>
                    <span><small>Temukan di</small><br><strong>Google Play</strong></span>
                </a>
                <p class="footer-heading mt-4">LET'S GET SOCIAL</p>
                <div class="footer-socials">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div>
                <p class="footer-heading">MARKETPLACE</p>
                <ul class="footer-links">
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Berita</a></li>
                    <li><a href="#">Akun</a></li>
                    <li><a href="#">Hubungi Kami</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">INFORMASI LAYANAN</p>
                <ul class="footer-links">
                    <li><a href="#">Pengembalian Barang</a></li>
                    <li><a href="#">Syarat dan Ketentuan</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Lokasi Toko</a></li>
                </ul>
            </div>
            <div>
                <p class="footer-heading">CONTACT CENTER</p>
                <ul class="footer-links">
                    <li><i class="fas fa-phone-alt"></i> (021) 2929-2828</li>
                    <li><i class="fab fa-whatsapp"></i> 0821-1252-9122</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">&copy; 2026 Marketplace. All rights reserved.</div>
    </footer>

    <!-- Chat Kami floating (desktop only) -->
    <div class="chat-float d-none d-lg-flex" id="chatFloat">
        <i class="fab fa-whatsapp"></i>
        <span>Chat Kami</span>
        <span class="close-chat" onclick="document.getElementById('chatFloat').style.display='none'">✕</span>
    </div>

    <script>
    function toggleDropdown(id) {
        var el = document.getElementById(id);
        var isOpen = el.classList.contains('open');
        document.querySelectorAll('.nd-dropdown').forEach(function(d){ d.classList.remove('open'); });
        if (!isOpen) el.classList.add('open');
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nd-dropdown')) {
            document.querySelectorAll('.nd-dropdown').forEach(function(d){ d.classList.remove('open'); });
        }
    });
    // Search desktop sync
    var deskInput = document.getElementById('searchInputDesktop');
    if (deskInput) {
        deskInput.addEventListener('keypress', function(e) {
            if (e.which === 13 && this.value.trim()) {
                window.location.href = '{{ url("marketplace/search") }}?q=' + encodeURIComponent(this.value.trim());
            }
        });
    }
    </script>
</body>
</html>
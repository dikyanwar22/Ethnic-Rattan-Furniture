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

            /* Sembunyikan bottom navbar */
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Layout wrapper */
            .desktop-layout {
                display: flex;
                min-height: calc(100vh - 60px);
            }

            /* Sidebar */
            .desktop-sidebar {
                width: 220px;
                flex-shrink: 0;
                background: #fff;
                border-right: 1px solid #e9ecef;
                padding: 20px 0;
                position: fixed;
                top: 60px; /* tinggi search-wrapper */
                bottom: 0;
                overflow-y: auto;
            }
            .desktop-sidebar .sidebar-title {
                font-size: 11px;
                font-weight: 700;
                color: #aaa;
                text-transform: uppercase;
                letter-spacing: 1px;
                padding: 0 20px 8px;
            }
            .desktop-sidebar .sidebar-link {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 20px;
                color: #444;
                font-size: 14px;
                text-decoration: none;
                transition: background .15s, color .15s;
            }
            .desktop-sidebar .sidebar-link:hover,
            .desktop-sidebar .sidebar-link.active {
                background: #e8f0fe;
                color: #007bff;
            }
            .desktop-sidebar .sidebar-link i {
                width: 20px;
                text-align: center;
                font-size: 15px;
            }

            /* Main content */
            .desktop-main {
                margin-left: 220px;
                flex: 1;
                box-sizing: border-box;
                min-width: 0;
            }

            /* Grid 4 kolom di desktop */
            .product-grid {
                grid-template-columns: repeat(4, 1fr);
                padding: 10px 20px;
                gap: 16px;
            }

            /* Search bar lebih lebar tapi tetap rapi */
            .search-wrapper {
                padding: 12px 24px;
            }

            /* Filter chips padding sesuai */
            .filter-chips {
                padding: 10px 20px;
            }

            .result-info {
                padding: 10px 20px 4px;
            }
        }
    </style>
</head>
<body>

    <!-- Search Bar (sticky, full width) -->
    <div class="search-wrapper">
        <div class="d-flex align-items-center gap-2">
            <!-- Spacer sidebar di desktop -->
            <div class="d-none d-lg-block" style="width:220px; flex-shrink:0;"></div>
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

        <!-- Sidebar Desktop -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link" href="#">
                <i class="fas fa-home"></i> Beranda
            </a>
            <a class="sidebar-link active" href="#">
                <i class="fas fa-search"></i> Pencarian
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
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= Math.round(rating) ? '★' : '☆';
        }
        return stars;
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
            const stars         = renderStars(item.rating);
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
                    <div class="product-rating">${stars} <span>(${item.sold_count ?? 0})</span></div>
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
</body>
</html>
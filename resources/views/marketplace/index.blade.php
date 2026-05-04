<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style type="text/css">
        a {
            text-decoration: none !important;
            color: inherit;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .category-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .product-card img {
            border-radius: 10px;
        }
        @media (min-width: 768px) {
            .product-card img {
                height: 200px;
                object-fit: cover;
            }
        }
        .banner img {
            width: 100%;
            border-radius: 10px;
        }

        .category-scroll {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 10px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .category-scroll::-webkit-scrollbar {
            display: none;
        }

        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 85%;
        }
        .search-container input {
            padding-left: 40px;
            padding-right: 10px;
            width: 100%;
        }
        .search-container .fa-search {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .icon-container {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }
        .product-rating {
            font-size: 11px;
            color: #f5a623;
            margin: 2px 0 0;
        }
        .product-rating span {
            color: #999;
            font-size: 10px;
        }
        .product-original-price {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0;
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

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed;
            bottom: 0;
            width: 100%;
            background-color: #007bff;
            padding: 0.2rem 0;
            z-index: 1000;
        }
        .nav-link-custom {
            color: white;
            text-align: center;
            padding: 0.5rem;
            text-decoration: none;
        }
        .nav-link-custom span {
            display: block;
            font-size: 10px;
        }
        .report-button {
            position: relative;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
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
            top: 50%;
            left: 50%;
            width: 70px;
            height: 70px;
            background-color: white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -2;
        }
        .report-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 58px;
            height: 58px;
            background-color: #32CD32;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        /* ── Mobile: pastikan konten punya padding ── */
        .desktop-main {
            padding: 12px;
        }

        /* ── Desktop-specific overrides ── */
        @media (min-width: 992px) {

            /* Sembunyikan bottom navbar di desktop */
            .navbar-custom {
                display: none !important;
            }

            /* Tidak perlu padding bawah untuk bottom navbar */
            body {
                padding-bottom: 0 !important;
            }

            /* Tambah sidebar navigasi kiri di desktop */
            .desktop-layout {
                display: flex;
                min-height: 100vh;
            }

            .desktop-sidebar {
                width: 220px;
                flex-shrink: 0;
                background: #fff;
                border-right: 1px solid #e9ecef;
                padding: 20px 0;
                position: fixed;
                top: 56px; /* tinggi navbar atas */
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
                transition: background .15s, color .15s;
                border-radius: 0;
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

            .desktop-main {
                margin-left: 220px;
                flex: 1;
                padding: 24px;
                max-width: 1200px;
                box-sizing: border-box;
            }

            /* Search bar di desktop lebih besar */
            .search-container {
                max-width: 500px;
            }

            /* Kartu produk lebih rapi di desktop */
            .product-card {
                transition: box-shadow .2s, transform .2s;
                border: 1px solid #eee;
            }
            .product-card:hover {
                box-shadow: 0 6px 20px rgba(0,0,0,.12);
                transform: translateY(-3px);
            }

            /* Carousel lebih tinggi di desktop */
            #promoCarousel .carousel-inner img {
                max-height: 340px !important;
            }

            /* Kategori: tampilkan grid rapi di desktop (tidak scroll) */
            .category-scroll {
                flex-wrap: wrap;
                overflow-x: visible;
                gap: 20px;
            }
            .category-scroll .text-center {
                min-width: 70px;
            }

            /* Section heading desktop */
            h5.section-title {
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 16px;
                color: #222;
                border-left: 4px solid #007bff;
                padding-left: 10px;
            }
        }

        /* Spacing bawah agar konten tidak tertutup bottom nav (mobile) */
        @media (max-width: 991.98px) {
            .page-bottom-spacer {
                height: 70px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar Atas -->
    <nav class="navbar navbar-light bg-primary text-white sticky-top">
        <div class="container-fluid d-flex align-items-center justify-content-between px-3">
            <a class="navbar-brand text-white" href="#"><i class="fas fa-shopping-bag"></i> Marketplace</a>
            <div class="d-flex align-items-center flex-grow-1">
                <div class="search-container me-2 w-100">
                    <i class="fas fa-search"></i>
                    <input id="homeSearch" class="form-control" type="search" placeholder="Cari produk..." aria-label="Search" autocomplete="off">
                </div>
                <div class="icon-container">
                    <div style="position: relative;">
                        <a href="{{ url('marketplace/cart') }}">
                            <i class="fas fa-shopping-cart fa-lg text-white"></i>
                            <span class="notification-badge">0</span>
                        </a>                        
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

        <!-- Sidebar Desktop (tersembunyi di mobile otomatis lewat CSS) -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link active" href="#">
                <i class="fas fa-home"></i> Beranda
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

            <!-- Banner Promo -->
            <div class="mb-4">
                <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner" id="carousel-items">
                        <!-- diisi jQuery -->
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Categories -->
            <div class="mb-4">
                <h5 class="section-title">Kategori</h5>
                <div class="category-scroll" id="category-list">
                    <!-- diisi jQuery -->
                </div>
            </div>

            <!-- Produk Populer -->
            <div class="mb-4">
                <h5 class="section-title">Produk Populer</h5>
                <div class="row g-3" id="popular-products">
                    <!-- diisi jQuery — col-6 col-md-3 -->
                </div>
            </div>

            <!-- Flash Sale -->
            <div class="mb-5">
                <h5 class="section-title">Flash Sale <i class="fas fa-bolt text-warning"></i></h5>
                <div class="row g-3" id="flash-sale-products">
                    <!-- diisi jQuery — col-6 col-md-3 -->
                </div>
            </div>

            <!-- Spacer untuk bottom nav (mobile) -->
            <div class="page-bottom-spacer"></div>

        </main>
    </div>

    <!-- Bottom Navbar (mobile only — disembunyikan di desktop lewat CSS) -->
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
    updateCartBadge();
    // ── Format Rupiah ────────────────────────────────────────
    function formatRupiah(angka) {
        if (!angka) return '0';
        return parseInt(angka).toLocaleString('id-ID');
    }

    // ── Render kartu produk ──────────────────────────────────
    function renderProductCard(item, priceClass) {
        const discount = item.discount_percent >= 5
            ? `<span style="
                background:#e53935; color:#fff; font-size:10px; font-weight:700;
                padding:2px 8px; border-radius:4px; margin-left:4px;
               ">-${item.discount_percent}%</span>`
            : '';

        const originalPrice = item.discount_percent >= 5
            ? `<p class="product-original-price">Rp ${formatRupiah(item.price)}</p>`
            : '';

        return `
        <div class="col-6 col-md-3">
            <a href="{{ url('marketplace/detail') }}/${item.id}/${item.slug}">
                <div class="card product-card h-100">
                    <div style="position:relative;">
                        <img src="${item.cover}" class="card-img-top">
                        ${item.discount_percent >= 5 ? `
                        <div style="
                            position:absolute; top:10px; left:-4px;
                            background:#e53935; color:#fff;
                            font-size:11px; font-weight:700;
                            padding:4px 10px 4px 8px;
                            border-radius:0 4px 4px 0;
                            box-shadow:2px 2px 4px rgba(229,57,53,0.4);
                            line-height:1.2;
                        ">
                            DISKON<br>${item.discount_percent}%
                            <span style="
                                position:absolute; left:0; bottom:-4px;
                                border-width:4px 4px 0 0;
                                border-style:solid;
                                border-color:#b71c1c transparent transparent transparent;
                            "></span>
                        </div>` : ''}
                    </div>
                    <div class="card-body">
                        <p class="card-text mb-0">${item.name}</p>
                        ${originalPrice}
                        <p class="${priceClass} fw-bold mb-0">Rp ${formatRupiah(item.price_discount || item.price)}</p>
                        <div class="product-rating">★★★★★ <span>(0)</span></div>
                    </div>
                </div>
            </a>
        </div>
        `;
    }

    // ── AJAX load semua data ─────────────────────────────────
    $.ajax({
        url: "{{ url('endpoint') }}",
        type: 'GET',
        success: function (res) {

            // ── Carousel ─────────────────────────────────────
            let carouselHtml = '';
            if (res.carousel.length > 0) {
                res.carousel.forEach(function (item, index) {
                    carouselHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${item.image_url}" class="d-block w-100" alt="Promo ${index + 1}"
                             style="border-radius:10px; max-height:200px; object-fit:cover;">
                    </div>`;
                });
            } else {
                carouselHtml = `<div class="carousel-item active">
                    <div style="height:150px;background:#e9ecef;border-radius:10px;
                                display:flex;align-items:center;justify-content:center;color:#aaa;">
                        Belum ada banner
                    </div>
                </div>`;
            }
            $('#carousel-items').html(carouselHtml);
            var myCarousel = document.querySelector('#promoCarousel');
            var carousel = new bootstrap.Carousel(myCarousel, {
                interval: 4000,   // 4 detik
                ride: 'carousel',
                pause: false      // biar tidak berhenti saat di-hover
            });

            // ── Kategori ──────────────────────────────────────
            let catHtml = '';
            res.categories.forEach(function (cat) {
                catHtml += `
                <a href="{{ url('marketplace/search') }}?category=${encodeURIComponent(cat.name)}"
                   style="text-decoration:none; color:inherit;">
                    <div class="text-center">
                        <div class="category-icon">
                            <i class="${cat.icon} fa-2x"></i>
                        </div>
                        <small>${cat.name}</small>
                    </div>
                </a>`;
            });
            $('#category-list').html(catHtml);

            // ── Popular ───────────────────────────────────────
            let popularHtml = '';
            if (res.popular.length > 0) {
                res.popular.forEach(function (item) {
                    popularHtml += renderProductCard(item, 'text-primary');
                });
            } else {
                popularHtml = `<div class="col-12 text-center text-muted py-3">Belum ada produk populer</div>`;
            }
            $('#popular-products').html(popularHtml);

            // ── Flash Sale ────────────────────────────────────
            let flashHtml = '';
            if (res.flash_sale.length > 0) {
                res.flash_sale.forEach(function (item) {
                    flashHtml += renderProductCard(item, 'text-danger');
                });
            } else {
                flashHtml = `<div class="col-12 text-center text-muted py-3">Belum ada flash sale</div>`;
            }
            $('#flash-sale-products').html(flashHtml);
        },

        error: function () {
            $('#popular-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
            $('#flash-sale-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
        }
    });

    // ── Search dari home ke halaman search ───────────────────
    $('#homeSearch').on('keypress', function (e) {
        if (e.which === 13) {
            const keyword = $(this).val().trim();
            if (keyword !== '') {
                window.location.href = "{{ url('marketplace/search') }}?q=" + encodeURIComponent(keyword);
            }
        }
    });

});

function getGuestToken() {
    let token = localStorage.getItem('guest_token');
    if (!token) {
        token = 'guest_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('guest_token', token);
    }
    return token;
}

function updateCartBadge() {
    $.ajax({
        url: "{{ url('endpoint/cart/count') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {
            if (res.count > 0) {
                $('.notification-badge').text(res.count).show();
            } else {
                $('.notification-badge').text('0');
            }
        }
    });
}
</script>
</body>
</html>
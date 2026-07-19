<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ mystore()->nama_toko }}</title>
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
        overflow: hidden;
    }

    .category-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 50%;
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
            background: #f0f2f5 !important;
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
            top: 56px;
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

    .flash-sale-timer {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
        box-shadow: 0 3px 10px rgba(238, 90, 111, 0.3);
    }
    .flash-sale-timer i {
        font-size: 16px;
        animation: pulse 1.5s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    .timer-box {
        background: rgba(255,255,255,0.2);
        padding: 4px 8px;
        border-radius: 4px;
        min-width: 35px;
        text-align: center;
        font-weight: 700;
        font-size: 14px;
    }
    .timer-label {
        font-size: 9px;
        opacity: 0.9;
        font-weight: 500;
        display: block;
        margin-top: 2px;
    }

    .campaign-section.flash-sale-card {
    background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 40%, #ffe082 100%);
    border: 1.5px solid #ffca28;
    box-shadow: 0 4px 16px rgba(255, 160, 0, 0.20);
}

.campaign-header {
    background: #f5f5f5;
    border-radius: 8px;
    padding: 10px 14px;
    margin-bottom: 14px;
}

    /* ── Kategori Desktop: chip/pill style ── */
    @media (min-width: 992px) {
        .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 50px;
            border: 1.5px solid #e0e0e0;
            background: #fff;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            cursor: pointer;
            transition: border-color .15s, background .15s, color .15s;
            text-decoration: none !important;
            flex-shrink: 0;
        }

        .category-chip img {
            width: 24px;
            height: 24px;
            object-fit: cover;
            border-radius: 50%;
            flex-shrink: 0;
            display: block;
        }
        .category-chip:hover {
            border-color: #007bff;
            color: #007bff;
            background: #f0f5ff;
        }
        .category-chip i {
            font-size: 16px;
        }
        .category-scroll .category-circle {
            display: none;
        }
    }

    /* ── Kategori Mobile: tetap lingkaran seperti semula ── */
    @media (max-width: 991.98px) {
        .category-chip {
            display: none;
        }
        .category-scroll .category-circle {
            display: block;
        }
    }

    /* ── Prevent horizontal scroll di mobile ── */
    @media (max-width: 991.98px) {
        html, body {
            background: #f0f2f5 !important;
            overflow-x: hidden !important;
            max-width: 100%;
        }
        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .product-card {
            overflow: hidden;
        }
    }

    /* ════════════════════════════════════════
       CAMPAIGN SECTION
    ════════════════════════════════════════ */
    .campaign-section {
        background: #fff;
        border-radius: 14px;
        padding: 16px 20px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    }
    .campaign-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .campaign-header .section-title {
        padding-left: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #222;
        margin-bottom: 0 !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .lihat-semua-desktop {
        font-size: 13px;
        color: #007bff;
        font-weight: 500;
        text-decoration: none !important;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .lihat-semua-desktop:hover {
        text-decoration: underline !important;
    }
    .lihat-semua-mobile {
        display: none;
        text-align: center;
        margin-top: 14px;
    }
    .lihat-semua-mobile a {
        display: inline-block;
        padding: 8px 28px;
        border: 1.5px solid #007bff;
        border-radius: 50px;
        font-size: 13px;
        color: #007bff !important;
        font-weight: 500;
        text-decoration: none !important;
        transition: background .15s, color .15s;
    }
    .lihat-semua-mobile a:hover {
        background: #007bff;
        color: #fff !important;
    }

    /* ── Product Horizontal Scroll ── */
    .product-scroll-row {
        display: flex;
        gap: 14px;
        overflow-x: auto;
        padding-bottom: 6px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .product-scroll-row::-webkit-scrollbar {
        display: none;
    }

    /* ── Campaign product row wrapper + arrow (geser kiri/kanan) ── */
    .pscroll-wrapper {
        position: relative;
    }
    .pscroll-arrow {
        display: none;
    }
    @media (min-width: 992px) {
        .pscroll-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pscroll-wrapper .product-scroll-row {
            flex: 1 1 0;
            min-width: 0;
        }
        .pscroll-arrow {
            display: flex;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            outline: none;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(0,0,0,0.10);
            transition: box-shadow .2s, background .2s, border-color .2s, color .2s;
            color: #555;
            font-size: 13px;
        }
        .pscroll-arrow:hover {
            background: #f0f5ff;
            border-color: #007bff;
            color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }
    }

    /* ── Product Card scroll style ── */
    .pcard-scroll {
        min-width: 150px;
        max-width: 150px;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eee;
        flex-shrink: 0;
        transition: box-shadow .2s, transform .2s;
        text-decoration: none !important;
        color: inherit;
        display: block;
    }
    .pcard-scroll:hover {
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        transform: translateY(-3px);
    }
    .pcard-scroll img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        display: block;
    }
    .pcard-body {
        padding: 8px 10px 10px;
    }
    .pcard-name {
        font-size: 12px;
        color: #333;
        margin-bottom: 3px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.4;
        min-height: 33px;
    }
    .pcard-orig {
        font-size: 11px;
        color: #aaa;
        text-decoration: line-through;
        margin: 0;
    }
    .pcard-price {
        font-size: 13px;
        font-weight: 700;
        margin: 2px 0 3px;
    }
    .pcard-rating {
        font-size: 10px;
        color: #ffc107;
    }
    .pcard-rating span {
        color: #999;
        font-size: 10px;
    }
    .disc-ribbon {
        position: absolute;
        top: 8px;
        left: 0;
        background: #e53935;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 8px 3px 6px;
        border-radius: 0 4px 4px 0;
        line-height: 1.3;
        box-shadow: 1px 1px 3px rgba(229,57,53,0.35);
    }
    .disc-ribbon::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -4px;
        border-width: 4px 4px 0 0;
        border-style: solid;
        border-color: #b71c1c transparent transparent transparent;
    }

    /* ── Flash sale timer chip ── */
    .flash-timer-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fff3cd;
        color: #c57900;
        border: 1px solid #ffd966;
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
    }
    .flash-timer-chip .tbox {
        background: #e53935;
        color: #fff;
        padding: 2px 5px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 700;
        min-width: 24px;
        text-align: center;
    }

    /* ── Responsive campaign ── */
    @media (max-width: 991.98px) {
        .lihat-semua-desktop { display: none !important; }
        .lihat-semua-mobile { display: block; }
        .campaign-section { padding: 14px 14px 16px; border-radius: 12px; }
        .pcard-scroll { min-width: 135px; max-width: 135px; }
        .pcard-scroll img { height: 135px; }
    }

    /* ── Category wrapper & arrow ── */
    .category-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        overflow: visible;
    }
    .category-arrow {
        display: none;
    }
    @media (min-width: 992px) {
        .category-arrow {
            display: flex;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            outline: none;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(0,0,0,0.10);
            transition: box-shadow .2s, background .2s, border-color .2s, color .2s;
            color: #555;
            font-size: 13px;
            position: static;
            transform: none;
        }
        .category-arrow:hover {
            background: #f0f5ff;
            border-color: #007bff;
            color: #007bff;
            box-shadow: 0 2px 8px rgba(0,123,255,0.15);
        }
    }

    /* ── PAKSA category scroll bisa geser di desktop ── */
    #category-list {
        display: flex !important;
        flex-wrap: nowrap !important;
        overflow-x: scroll !important;
        overflow-y: visible !important;
        -webkit-overflow-scrolling: touch !important;
        gap: 10px !important;
        min-width: 0 !important;
        flex: 1 1 0 !important;
        padding-bottom: 4px !important;
        scrollbar-width: none !important;
        -ms-overflow-style: none !important;
    }
    #category-list::-webkit-scrollbar {
        display: none !important;
    }

    /* ── FIX FINAL: paksa chip tidak shrink ── */
@media (min-width: 992px) {
    #category-list {
        width: 0 !important;
        min-width: 0 !important;
        flex: 1 1 0px !important;
    }
    #category-list .category-chip {
        flex-shrink: 0 !important;
        flex-grow: 0 !important;
        width: auto !important;
        min-width: max-content !important;
    }
}

/* ── Category Card Section ── */
.category-section {
    background: #fff;
    border-radius: 14px;
    padding: 16px 20px 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
}

@media (max-width: 991.98px) {
    .category-section .section-title {
        display: none !important;
    }
}

.campaign-header .section-title {
    border-left: none;
    padding-left: 0;
}

.category-section .section-title,
.section-title {
    border-left: none;
    padding-left: 0;
}
.category-section .section-title {
    padding-left: 10px;
    font-size: 16px;
    font-weight: 700;
    color: #222;
    margin-bottom: 14px !important;
    display: flex;
    align-items: center;
    gap: 8px;
}
@media (max-width: 991.98px) {
    .category-section {
        padding: 14px 14px 16px;
        border-radius: 12px;
    }
}

.category-section {
    overflow: visible !important;
}
.category-wrapper {
    overflow: hidden;
}
</style>

</head>
<body>

    @include('marketplace.navbar2')

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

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
            <div class="category-section mb-4">
                <h5 class="section-title">
                    <i class="fas fa-th-large text-primary"></i> Kategori
                </h5>
                <div class="category-wrapper">
                    
                <button class="category-arrow category-arrow-left" id="catPrev">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="category-scroll" id="category-list"></div>
                <button class="category-arrow category-arrow-right" id="catNext">
                    <i class="fas fa-chevron-right"></i>
                </button>

                </div>
            </div>

            <!-- Campaigns (dirender dinamis dari database) -->
            <div id="campaign-sections"></div>

            <!-- ── Keunggulan Toko ── -->
            <div class="mb-4 mt-2 d-none d-lg-block">
                <h5 class="section-title mb-4">Keunggulan Toko Kami</h5>
                <div style="
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 16px;
                ">
                    <!-- Kartu 1 -->
                    <div style="
                        background: linear-gradient(135deg, #e7f3ff 0%, #f0f8ff 100%);
                        border: 1.5px solid #cce0ff;
                        border-radius: 14px;
                        padding: 22px 18px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                        transition: transform .2s, box-shadow .2s;
                    " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,123,255,0.12)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <div style="
                            width: 54px; height: 54px;
                            background: #007bff;
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            margin-bottom: 14px;
                            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
                        ">
                            <i class="fas fa-shipping-fast" style="font-size:22px; color:#fff;"></i>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:#222; margin-bottom:6px;">Pengiriman Cepat</div>
                        <div style="font-size:12px; color:#666; line-height:1.6;">Produk sampai dengan aman dan tepat waktu ke seluruh Indonesia</div>
                    </div>

                    <!-- Kartu 2 -->
                    <div style="
                        background: linear-gradient(135deg, #d4edda 0%, #f0fff5 100%);
                        border: 1.5px solid #b2dfcc;
                        border-radius: 14px;
                        padding: 22px 18px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                        transition: transform .2s, box-shadow .2s;
                    " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(40,167,69,0.12)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <div style="
                            width: 54px; height: 54px;
                            background: #28a745;
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            margin-bottom: 14px;
                            box-shadow: 0 4px 12px rgba(40,167,69,0.3);
                        ">
                            <i class="fas fa-shield-alt" style="font-size:22px; color:#fff;"></i>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:#222; margin-bottom:6px;">Produk Original</div>
                        <div style="font-size:12px; color:#666; line-height:1.6;">Semua produk 100% original dan bergaransi resmi dari produsen</div>
                    </div>

                    <!-- Kartu 3 -->
                    <div style="
                        background: linear-gradient(135deg, #fff3cd 0%, #fffdf0 100%);
                        border: 1.5px solid #fde68a;
                        border-radius: 14px;
                        padding: 22px 18px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                        transition: transform .2s, box-shadow .2s;
                    " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(255,193,7,0.15)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <div style="
                            width: 54px; height: 54px;
                            background: #ffc107;
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            margin-bottom: 14px;
                            box-shadow: 0 4px 12px rgba(255,193,7,0.35);
                        ">
                            <i class="fas fa-undo-alt" style="font-size:22px; color:#fff;"></i>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:#222; margin-bottom:6px;">Garansi Return Barang</div>
                        <div style="font-size:12px; color:#666; line-height:1.6;">Barang rusak atau tidak sesuai? Kami terima return dan proses penggantian segera</div>
                    </div>

                    <!-- Kartu 4 -->
                    <div style="
                        background: linear-gradient(135deg, #f8d7da 0%, #fff5f5 100%);
                        border: 1.5px solid #f5c2c7;
                        border-radius: 14px;
                        padding: 22px 18px;
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        text-align: center;
                        transition: transform .2s, box-shadow .2s;
                    " onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(220,53,69,0.1)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <div style="
                            width: 54px; height: 54px;
                            background: #dc3545;
                            border-radius: 50%;
                            display: flex; align-items: center; justify-content: center;
                            margin-bottom: 14px;
                            box-shadow: 0 4px 12px rgba(220,53,69,0.3);
                        ">
                            <i class="fas fa-headset" style="font-size:22px; color:#fff;"></i>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:#222; margin-bottom:6px;">Admin Siap 24 Jam</div>
                        <div style="font-size:12px; color:#666; line-height:1.6;">Tim customer service kami siap membantu Anda kapan saja via chat atau telepon</div>
                    </div>
                </div>
            </div>

            <!-- Spacer untuk bottom nav (mobile) -->
            <div class="page-bottom-spacer"></div>

        </main>
    </div>
    <!-- Footer (desktop only) -->

@include('marketplace.footer2')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    updateCartBadge();
    // ── Format Rupiah ────────────────────────────────────────
    function formatRupiah(angka) {
        if (!angka) return '0';
        return parseInt(angka).toLocaleString('id-ID');
    }

    function renderProductCard(item, priceClass) {
    const hasDisc = item.discount_percent >= 5;
    const ribbon = hasDisc
        ? `<div class="disc-ribbon">DISKON<br>${item.discount_percent}%</div>`
        : '';
    const origPrice = hasDisc
        ? `<p class="pcard-orig">Rp ${formatRupiah(item.price)}</p>`
        : '';
    const rating = parseFloat(item.rating) || 0;
    const starsHtml = renderStars(rating);
    const ratingText = rating > 0 ? rating.toFixed(1) : '0.0';
    const imgSrc = getImgOrPlaceholder(item.cover);

    return `
    <a href="{{ url('marketplace/detail') }}/${item.id}/${item.slug}" class="pcard-scroll">
        <div style="position:relative;">
            <img src="${imgSrc}" alt="${item.name}" onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
            ${ribbon}
        </div>
        <div class="pcard-body">
            <p class="pcard-name">${item.name}</p>
            ${origPrice}
            <p class="pcard-price ${priceClass}">Rp ${formatRupiah(item.price_discount || item.price)}</p>
            <div class="pcard-rating">${starsHtml} <span>${ratingText}</span></div>
        </div>
    </a>`;
}

document.getElementById('catPrev').addEventListener('click', function() {
    var el = document.getElementById('category-list');
    if (el) el.scrollBy({ left: -250, behavior: 'smooth' });
});

document.getElementById('catNext').addEventListener('click', function() {
    var el = document.getElementById('category-list');
    if (el) el.scrollBy({ left: 250, behavior: 'smooth' });
});

function scrollCategory(direction) {
    var el = document.getElementById('category-list');
    if (el) {
        el.scrollBy({ left: direction * 250, behavior: 'smooth' });
    }
}

// ── Geser produk campaign kiri/kanan (event delegation, karena di-render dinamis) ──
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.pscroll-arrow');
    if (!btn) return;
    const wrapper = btn.closest('.pscroll-wrapper');
    if (!wrapper) return;
    const row = wrapper.querySelector('.product-scroll-row');
    if (!row) return;
    const dir = btn.classList.contains('pscroll-arrow-right') ? 1 : -1;
    row.scrollBy({ left: dir * 300, behavior: 'smooth' });
});

    // ── AJAX load semua data ─────────────────────────────────
    $.ajax({
        url: "{{ url('endpoint') }}",
        type: 'GET',
        success: function (res) {

            // ── Carousel ─────────────────────────────────────
            let carouselHtml = '';
            if (res.carousel.length > 0) {
                res.carousel.forEach(function (item, index) {
                    const bannerSrc = getImgOrPlaceholder(item.image_url);
                    carouselHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                        <img src="${bannerSrc}" class="d-block w-100" alt="Promo ${index + 1}"
                             style="border-radius:10px; max-height:200px; object-fit:cover;"
                             onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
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

            // ── Kategori ──────────────────────────────────────
            let catHtml = '';
            res.categories.forEach(function (cat) {
                const url = "{{ url('marketplace/search') }}?category=" + encodeURIComponent(cat.name);
                const catIconSrc = getImgOrPlaceholder(cat.icon);

                // Desktop: chip/pill
                catHtml += `
                <a href="${url}" class="category-chip">
                    <img src="${catIconSrc}" onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
                    <span>${cat.name}</span>
                </a>`;

                // Mobile: lingkaran
                catHtml += `
                <a href="${url}" class="category-circle" style="text-decoration:none; color:inherit;">
                    <div class="text-center">
                        <div class="category-icon">
                            <img src="${catIconSrc}" onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
                        </div>
                        <small>${cat.name}</small>
                    </div>
                </a>`;

            });

$('#category-list').html(catHtml);

// Init drag scroll setelah HTML di-render
var catEl = document.getElementById('category-list');
if (catEl) {
    var isDown = false, startX, scrollLeft;
    catEl.style.cursor = 'grab';
    catEl.addEventListener('mousedown', function(e) {
        isDown = true;
        catEl.style.cursor = 'grabbing';
        startX = e.pageX - catEl.offsetLeft;
        scrollLeft = catEl.scrollLeft;
    });
    catEl.addEventListener('mouseleave', function() { isDown = false; catEl.style.cursor = 'grab'; });
    catEl.addEventListener('mouseup', function() { isDown = false; catEl.style.cursor = 'grab'; });
    catEl.addEventListener('mousemove', function(e) {
        if (!isDown) return;
        e.preventDefault();
        var x = e.pageX - catEl.offsetLeft;
        catEl.scrollLeft = scrollLeft - (x - startX) * 1.5;
    });
}

let sectionsHtml = '';
res.campaigns.forEach(function (campaign) {
        let products = [];
        let priceClass = 'text-primary';
        let icon = '';
        let extraHeader = '';
        let seeAllUrl = "{{ url('marketplace/search') }}";

        if (campaign.type === 'flash_sale') {
            products = res.flash_sale;
            priceClass = 'text-danger';
            icon = '<i class="fas fa-bolt text-warning"></i>';
            seeAllUrl = "{{ url('marketplace/search') }}?campaign=flash_sale";
            extraHeader = `
                <div class="flash-timer-chip" id="flashSaleTimer" style="display:none;">
                    <i class="fas fa-clock"></i>
                    <span class="tbox" id="timerDays">00</span>:
                    <span class="tbox" id="timerHours">00</span>:
                    <span class="tbox" id="timerMinutes">00</span>:
                    <span class="tbox" id="timerSeconds">00</span>
                </div>`;
        } else if (campaign.type === 'popular') {
            products = res.popular;
            priceClass = 'text-primary';
            icon = '<i class="fas fa-fire" style="color:#ff6b35;"></i>';
            seeAllUrl = "{{ url('marketplace/search') }}?campaign=popular";
        } else if (campaign.type === 'terlaris') {
            products = res.terlaris;
            priceClass = 'text-success';
            icon = '<i class="fas fa-trophy text-warning"></i>';
            seeAllUrl = "{{ url('marketplace/search') }}?campaign=terlaris";
        }

        if (!products || products.length === 0) return;

        let productCards = '';
        products.forEach(function (item) {
            productCards += renderProductCard(item, priceClass);
        });

        const cardClass = campaign.type === 'flash_sale' ? 'flash-sale-card' : '';
        sectionsHtml += `
        <div class="campaign-section ${cardClass}">
            <div class="campaign-header">
                <h5 class="section-title">${icon} ${campaign.name} ${extraHeader}</h5>
                <a href="${seeAllUrl}" class="lihat-semua-desktop">Lihat Semua →</a>
            </div>
            <div class="pscroll-wrapper">
                <button class="pscroll-arrow pscroll-arrow-left" aria-label="Geser kiri">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="product-scroll-row">
                    ${productCards}
                </div>
                <button class="pscroll-arrow pscroll-arrow-right" aria-label="Geser kanan">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            <div class="lihat-semua-mobile">
                <a href="${seeAllUrl}">Lihat Semua →</a>
            </div>
        </div>`;
    });

    $('#campaign-sections').html(sectionsHtml);

        // Start timer flash sale jika ada
        if (res.flash_sale && res.flash_sale.length > 0) {
            startCountdown(res.flash_sale_end);
        } else {
            $('#flashSaleTimer').hide();
        }

        },

        error: function () {
            $('#popular-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
            $('#flash-sale-products').html(`<div class="col-12 text-center text-danger py-3">Gagal memuat produk</div>`);
        }
    });

    // ── Render bintang rating ────────────────────────────────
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

    // ── Search dari home ke halaman search ───────────────────
    $(document).on('keypress', '#homeSearch, #homeSearchDesktop', function (e) {
        if (e.which === 13) {
            const keyword = $(this).val().trim();
            if (keyword !== '') {
                window.location.href = "{{ url('marketplace/search') }}?q=" + encodeURIComponent(keyword);
            }
        }
    });

});

// ── URL gambar placeholder jika produk/kategori/banner tidak punya gambar ──
const NO_IMAGE_URL = '{{ asset('assets/icon/no_image.jpg') }}';

// ── Kembalikan URL gambar, atau placeholder jika kosong/null/undefined ──
function getImgOrPlaceholder(url) {
    if (!url || String(url).trim() === '') {
        return NO_IMAGE_URL;
    }
    return url;
}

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


let countdownInterval;
function startCountdown(endDate) {
    if (!endDate) {
        $('#flashSaleTimer').hide();
        return;
    }

    const endTime = new Date(endDate).getTime();
    
    function updateTimer() {
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            $('#flashSaleTimer').html('<span style="color:#ffc107;"><i class="fas fa-info-circle"></i> Flash Sale telah berakhir</span>');
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        $('#timerDays').text(String(days).padStart(2, '0'));
        $('#timerHours').text(String(hours).padStart(2, '0'));
        $('#timerMinutes').text(String(minutes).padStart(2, '0'));
        $('#timerSeconds').text(String(seconds).padStart(2, '0'));
        
        $('#flashSaleTimer').show();
    }

    updateTimer();
    countdownInterval = setInterval(updateTimer, 1000);
}
</script>

<script>
function toggleDropdown(id) {
    var el = document.getElementById(id);
    var isOpen = el.classList.contains('open');
    document.querySelectorAll('.nd-dropdown').forEach(function(d) {
        d.classList.remove('open');
    });
    if (!isOpen) el.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.nd-dropdown')) {
        document.querySelectorAll('.nd-dropdown').forEach(function(d) {
            d.classList.remove('open');
        });
    }
});
</script>
</body>
</html>

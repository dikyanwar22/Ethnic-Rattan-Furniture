<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ mystore()->nama_toko ?? 'Profile Toko' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #f4f6f9;
            padding-bottom: 80px;
            font-family: 'Segoe UI', sans-serif;
        }

        .icon-container { display: flex; align-items: center; gap: 10px; }
        .notification-badge {
            position: absolute; top: -5px; right: -5px;
            background: red; color: white; font-size: 12px;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }

        /* ── Top Navbar (mobile) ── */
        .top-navbar {
            background: #007bff;
            padding: 10px 15px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .top-navbar .back-btn { color: white; font-size: 18px; text-decoration: none; }
        .top-navbar .title { color: white; font-weight: bold; font-size: 16px; }

        /* ══════════════════════════════════════
           BANNER TOKO
        ══════════════════════════════════════ */
        .store-banner-wrapper {
            position: relative;
            width: 100%;
            height: 160px;
            overflow: hidden;
            background: linear-gradient(135deg, #007bff, #00c6ff);
        }
        .store-banner-wrapper img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .store-banner-wrapper::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.05), rgba(0,0,0,0.35));
        }

        /* ══════════════════════════════════════
           PROFILE CARD (overlap banner)
        ══════════════════════════════════════ */
        .store-profile-wrapper { padding: 0 15px; }
        .store-profile-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            padding: 0 16px 16px;
            margin-top: -46px;
            position: relative;
            z-index: 5;
        }
        .store-avatar-wrapper {
            position: relative;
            width: 84px; height: 84px;
            margin-top: -6px;
        }
        .store-avatar {
            width: 84px; height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
            background: #fff;
            display: block;
        }
        .store-online-dot {
            position: absolute;
            bottom: 4px; right: 4px;
            width: 16px; height: 16px;
            background: #28a745;
            border: 3px solid #fff;
            border-radius: 50%;
        }

        .store-name-row { display: flex; align-items: center; gap: 6px; margin-top: 10px; flex-wrap: wrap; }
        .store-name { font-size: 19px; font-weight: 800; color: #1a1a1a; }
        .store-verified { color: #007bff; font-size: 16px; }

        .store-meta-row {
            display: flex; align-items: center; gap: 12px;
            margin-top: 4px; font-size: 12.5px; color: #777; flex-wrap: wrap;
        }
        .store-online-badge {
            display: inline-flex; align-items: center; gap: 5px;
            color: #28a745; font-weight: 600;
        }
        .dot-inline { width: 7px; height: 7px; border-radius: 50%; background: #28a745; display: inline-block; }
        .store-location { display: inline-flex; align-items: center; gap: 4px; color: #888; }

        .store-stats-row {
            display: flex; align-items: center;
            margin-top: 16px; padding-top: 14px;
            border-top: 1px dashed #e9ecef;
        }
        .store-stat { text-align: center; flex: 1; cursor: default; }
        .store-stat-value { font-size: 15px; font-weight: 800; color: #222; }
        .store-stat-value i.fa-star { color: #ffc107; }
        .store-stat-label { font-size: 11px; color: #999; margin-top: 2px; }
        .store-stat-divider { width: 1px; height: 30px; background: #eee; }
        .store-stat.clickable { cursor: pointer; transition: opacity .15s; }
        .store-stat.clickable:hover { opacity: .65; }

        .store-actions-row { display: flex; gap: 10px; margin-top: 14px; }
        .store-chat-btn, .store-follow-btn {
            flex: 1; padding: 10px; border-radius: 10px;
            font-size: 13.5px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            cursor: pointer; transition: all .15s;
            border: 1.5px solid #dee2e6; background: #fff; color: #333;
            text-decoration: none !important;
        }
        .store-chat-btn { background: #007bff; border-color: #007bff; color: #fff; }
        .store-chat-btn:hover { opacity: .9; text-decoration: none !important; }
        .store-follow-btn:hover { border-color: #dc3545; color: #dc3545; text-decoration: none !important; }
        .store-follow-btn.following {
            background: #e8f5e9; border-color: #28a745; color: #28a745;
        }

        /* ── Deskripsi Toko ── */
        .store-desc-wrapper { padding: 0 15px; margin-top: 14px; }
        .store-desc-card {
            background: #fff;
            border-radius: 14px;
            padding: 14px 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .store-desc-header {
            display: flex; justify-content: space-between; align-items: center;
            cursor: pointer;
        }
        .store-desc-header strong { font-size: 14px; color: #222; }
        .store-desc-text {
            font-size: 13px; color: #555; line-height: 1.6;
            margin-top: 10px;
        }

        /* ══════════════════════════════════════
           ETALASE / FILTER KATEGORI
        ══════════════════════════════════════ */
        .etalase-wrapper { padding: 18px 15px 0; }
        .etalase-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 10px;
        }
        .etalase-title {
            font-size: 16px; font-weight: 800; color: #222;
            display: flex; align-items: center; gap: 8px;
        }
        .etalase-title i { color: #007bff; }

        .etalase-view-toggle {
            display: flex; gap: 4px;
            background: #eef1f5; border-radius: 8px; padding: 3px;
        }
        .etalase-view-toggle button {
            border: none; background: transparent;
            padding: 5px 10px; border-radius: 6px;
            font-size: 12px; color: #888; cursor: pointer;
            transition: all .15s;
        }
        .etalase-view-toggle button.active {
            background: #fff; color: #007bff; font-weight: 700;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
        }

        .filter-chips {
            display: flex; gap: 8px;
            overflow-x: auto;
            padding: 4px 0 12px;
            scrollbar-width: none;
        }

        .filter-chips-wrapper {
    position: relative;
}

.chips-nav-btn {
    display: none; /* default: sembunyi (mobile pakai swipe) */
}

/* Tampilkan panah hanya di desktop */
@media (min-width: 992px) {
    .filter-chips-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .filter-chips {
        flex: 1;
    }
    .chips-nav-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1.5px solid #e0e4ea;
        background: #fff;
        color: #555;
        cursor: pointer;
        transition: all .15s;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .chips-nav-btn:hover {
        background: #007bff;
        border-color: #007bff;
        color: #fff;
    }
    .chips-nav-btn:disabled {
        opacity: .35;
        cursor: default;
        pointer-events: none;
    }
}

        .filter-chips::-webkit-scrollbar { display: none; }
        .chip {
            flex-shrink: 0;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12.5px; font-weight: 500;
            border: 1.5px solid #007bff;
            color: #007bff; background: #fff;
            cursor: pointer; white-space: nowrap;
            transition: all 0.2s;
        }
        .chip.active, .chip:hover { background: #007bff; color: #fff; }

        .search-in-store {
            position: relative;
            margin-bottom: 10px;
        }
        .search-in-store input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: 10px;
            border: 1.5px solid #e0e4ea;
            font-size: 13px;
            outline: none;
            background: #fff;
        }
        .search-in-store input:focus { border-color: #007bff; }
        .search-in-store i {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%); color: #aaa; font-size: 13px;
        }

        .result-info { font-size: 12.5px; color: #888; padding: 2px 0 10px; }

        /* ── Product Grid (referensi) ── */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 0 15px 12px;
        }
        @media (min-width: 576px) {
            .product-grid { grid-template-columns: repeat(3, 1fr); }
        }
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
            position: absolute; top: 8px; left: 8px;
            background: #ff3b3b; color: #fff;
            font-size: 10px; font-weight: 700;
            padding: 3px 7px; border-radius: 6px; z-index: 1;
        }
        .product-card .img-wrap {
            width: 100%; padding-top: 100%;
            position: relative; overflow: hidden; background: #f0f0f0;
        }
        .product-card .img-wrap img {
            position: absolute; top: 0; left: 0;
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover .img-wrap img { transform: scale(1.05); }
        .product-card .card-info { padding: 9px 10px 11px; }
        .product-card .product-name {
            font-size: 13px; font-weight: 500; color: #222; margin: 0 0 4px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .product-card .product-price { font-size: 14px; font-weight: 700; color: #007bff; margin: 0; }
        .product-card .product-original-price {
            font-size: 11px; color: #aaa; text-decoration: line-through; margin: 0;
        }
        .product-card .product-rating { font-size: 11px; color: #f5a623; margin-top: 3px; }
        .product-card .product-rating span { color: #999; font-size: 10px; }

        /* ── List view (per produk, bukan grid) ── */
        .product-list { display: none; flex-direction: column; gap: 10px; padding: 0 15px 12px; }
        .product-list.active { display: flex; }
        .product-grid.hidden { display: none; }
        .product-list-item {
            display: flex; gap: 12px;
            background: #fff; border-radius: 12px;
            padding: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            cursor: pointer; transition: transform .15s;
        }
        .product-list-item:hover { transform: translateX(2px); }
        .product-list-item .img-wrap {
            width: 84px; height: 84px; flex-shrink: 0;
            border-radius: 10px; overflow: hidden; background: #f0f0f0; position: relative;
        }
        .product-list-item .img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .product-list-item .list-info { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center; }
        .product-list-item .product-name {
            font-size: 13.5px; font-weight: 600; color: #222; margin: 0 0 4px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .product-list-item .badge-sale {
            position: absolute; top: 4px; left: 4px;
            background: #ff3b3b; color: #fff; font-size: 9px; font-weight: 700;
            padding: 2px 6px; border-radius: 5px;
        }
        .product-list-item .product-price { font-size: 14px; font-weight: 700; color: #007bff; }
        .product-list-item .product-original-price {
            font-size: 11px; color: #aaa; text-decoration: line-through; margin: 0;
        }

        /* ── Category grid (etalase kategori) ── */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            padding: 0 15px 16px;
        }
        .category-card {
            background: #fff;
            border-radius: 12px;
            padding: 14px 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
        }
        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        }
        .category-card i {
            font-size: 22px; color: #007bff; margin-bottom: 6px; display: block;
        }
        .category-card span { font-size: 12px; font-weight: 600; color: #333; }
        .category-card .cat-count { font-size: 10.5px; color: #999; display: block; margin-top: 2px; }

        .category-card.active {
            background: #32CD32;
            box-shadow: 0 4px 14px rgba(50,205,50,0.35);
        }
        .category-card.active i,
        .category-card.active span {
            color: #fff !important;
        }

        /* ── Bottom Navbar mobile ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0; z-index: 999;
        }
        .nav-link-custom { color: white; text-align: center; padding: 0.5rem; text-decoration: none; }
        .nav-link-custom span { display: block; font-size: 10px; }
        .report-button {
            position: relative; transform: translateY(-50%);
            width: 50px; height: 50px; border-radius: 50%;
            background-color: #32CD32; display: flex;
            justify-content: center; align-items: center; color: white; font-size: 18px;
        }
        .report-button::before {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 70px; height: 70px; background-color: white; border-radius: 50%;
            transform: translate(-50%, -50%); z-index: -2;
        }
        .report-button::after {
            content: ''; position: absolute; top: 50%; left: 50%;
            width: 58px; height: 58px; background-color: #32CD32; border-radius: 50%;
            transform: translate(-50%, -50%); z-index: -1;
        }

        @media (max-width: 991.98px) { .page-bottom-spacer { height: 70px; } }

        /* ══════════════════════════════════════
           DESKTOP (≥992px)
        ══════════════════════════════════════ */
        @media (min-width: 992px) {
            .top-navbar { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            .store-banner-wrapper { height: 260px; border-radius: 0 0 20px 20px; overflow: hidden; }

            .desktop-layout { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
            .store-profile-wrapper { padding: 0; }
            .store-profile-card {
                margin-top: -70px;
                padding: 24px 28px 24px;
                display: flex;
                align-items: flex-start;
                gap: 24px;
            }
            .store-avatar-wrapper { width: 110px; height: 110px; margin-top: -14px; flex-shrink: 0; }
            .store-avatar { width: 110px; height: 110px; border-width: 5px; }
            .store-online-dot { width: 20px; height: 20px; }

            .store-profile-main { flex: 1; }
            .store-name { font-size: 24px; }
            .store-stats-row { max-width: 460px; margin-top: 14px; padding-top: 14px; }

            .store-profile-side {
                display: flex; flex-direction: column; gap: 10px;
                min-width: 200px; margin-top: 8px;
            }
            .store-actions-row { margin-top: 0; flex-direction: column; }

            .store-desc-wrapper { padding: 0; margin-top: 20px; }
            .etalase-wrapper { padding: 24px 0 0; }

            .product-grid { grid-template-columns: repeat(5, 1fr); padding: 0 0 12px; gap: 16px; }
            .product-list { padding: 0 0 12px; }
            .category-grid { grid-template-columns: repeat(6, 1fr); padding: 0 0 16px; }

            /* Navbar horizontal (sama seperti halaman lain) */
            .navbar-desktop {
                display: flex; align-items: center; background: #007bff;
                padding: 0 24px; height: 56px; position: sticky; top: 0; z-index: 200; gap: 16px;
            }
            .navbar-desktop .nd-brand {
                color: #fff; font-weight: 700; font-size: 17px; white-space: nowrap;
                text-decoration: none !important; display: flex; align-items: center; gap: 8px; flex-shrink: 0;
            }
            .navbar-desktop .nd-search { flex: 1; position: relative; max-width: 480px; }
            .navbar-desktop .nd-search input {
                width: 100%; padding: 7px 14px 7px 36px; border-radius: 20px;
                border: none; font-size: 13px; outline: none; background: rgba(255,255,255,0.95);
            }
            .navbar-desktop .nd-search .fa-search {
                position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 13px;
            }
            .navbar-desktop .nd-cart { position: relative; color: #fff; flex-shrink: 0; text-decoration: none !important; }
            .navbar-desktop .nd-cart .notification-badge { position: absolute; top: -6px; right: -8px; }

            .desktop-footer {
                width: 100%; background: #fff; padding: 32px 40px 0;
                border-top: 1px solid #e9ecef; margin-top: 40px;
            }
        }

        /* Skeleton */
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .skeleton-box {
            background: linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);
            background-size: 200% 100%; animation: shimmer 1.2s infinite;
        }
    </style>
</head>
<body>

    <!-- Top Navbar (mobile) -->
    <div class="top-navbar">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Profile Toko</span>
        <div class="icon-container">
            <a href="{{ url('buyer_account/cart') }}">
                <div style="position: relative; color: white;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    @php $cartCount = cart_count(); @endphp
                    <span class="notification-badge" style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                        {{ $cartCount }}
                    </span>
                </div>
            </a>
        </div>
    </div>

    @include('marketplace.navbar')

    <div class="desktop-layout">

        <!-- Banner Toko -->
        <div class="store-banner-wrapper">
            <img id="storeBanner" src="{{ asset('uploads/banner/'.mystore()->banner) }}" alt="Banner Toko">
        </div>

        <!-- Profile Card -->
        <div class="store-profile-wrapper">
            <div class="store-profile-card">

                <div class="store-avatar-wrapper">
                    <img id="storeAvatar" src="{{ asset('uploads/shop/'.mystore()->logo) }}" class="store-avatar" alt="Logo Toko">
                    <span class="store-online-dot" title="Online"></span>
                </div>

                <div class="store-profile-main">
                    <div class="store-name-row">
                        <span class="store-name" id="storeName">{{ mystore()->nama_toko }}</span>
                        <i class="fas fa-check-circle store-verified" title="Toko Terverifikasi"></i>
                    </div>
                    <div class="store-meta-row">
                        <span class="store-online-badge"><span class="dot-inline"></span> Online</span>
                        <span class="store-location"><i class="fas fa-map-marker-alt"></i> <span id="storeCity">Cirebon</span></span>
                        <span class="store-joined"><i class="far fa-clock"></i> Bergabung <span id="storeJoined">2020</span></span>
                    </div>

                    <div class="store-stats-row">
                        <div class="store-stat">
                            <div class="store-stat-value"><i class="fas fa-star"></i> <span id="storeRating">4.8</span></div>
                            <div class="store-stat-label">Penilaian</div>
                        </div>
                        <div class="store-stat-divider"></div>
                        <div class="store-stat clickable" id="statFollowers">
                            <div class="store-stat-value"><span id="storeFollowers">0</span></div>
                            <div class="store-stat-label">Pengikut</div>
                        </div>
                        <div class="store-stat-divider"></div>
                        <div class="store-stat clickable" id="statProducts">
                            <div class="store-stat-value"><span id="storeProductCount">{{ totalProduct() }}</span></div>
                            <div class="store-stat-label">Produk</div>
                        </div>
                        <!-- <div class="store-stat-divider"></div>
                        <div class="store-stat">
                            <div class="store-stat-value"><span id="storeChatResponse">95%</span></div>
                            <div class="store-stat-label">Chat Dibalas</div>
                        </div> -->
                    </div>
                </div>

                <div class="store-profile-side">
                    <div class="store-actions-row">
                        <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" id="btnChatStore" class="store-chat-btn" target="_blank">
                            <i class="far fa-comment-dots"></i> Chat Toko
                        </a>
                        <button class="store-follow-btn" id="btnFollowStore">
                            <i class="far fa-heart"></i> <span id="followBtnLabel">Ikuti</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <!-- Deskripsi Toko -->
        <div class="store-desc-wrapper">
            <div class="store-desc-card">
                <div class="store-desc-header" data-bs-toggle="collapse" data-bs-target="#storeDescCollapse">
                    <strong><i class="fas fa-store me-1" style="color:#007bff;"></i> Tentang Toko</strong>
                    <i class="fas fa-chevron-down" id="descIcon" style="transition: transform .3s; color:#888;"></i>
                </div>
                <div class="collapse show" id="storeDescCollapse">
                    <p class="store-desc-text" id="storeDescription">
                    <b>{{ mystore()->nama_toko }}</b> adalah platform e-commerce terdepan di Indonesia yang didirikan pada tahun 2020. Kami berkomitmen untuk menyediakan pengalaman berbelanja online yang aman, nyaman, dan terpercaya bagi seluruh masyarakat Indonesia.
                    </p>
                </div>
            </div>
        </div>

        <!-- Etalase -->
        <div class="etalase-wrapper">
            <div class="etalase-header">
                <div class="etalase-title"><i class="fas fa-th-large"></i> Etalase Produk</div>
                <div class="etalase-view-toggle">
                    <button type="button" class="active" data-view="grid" title="Tampilan Grid"><i class="fas fa-th"></i></button>
                    <button type="button" data-view="list" title="Tampilan List"><i class="fas fa-list"></i></button>
                </div>
            </div>

            <!-- Search dalam toko -->
            <div class="search-in-store">
                <i class="fas fa-search"></i>
                <input type="text" id="storeSearchInput" placeholder="Cari produk di toko ini...">
            </div>

            <!-- Filter kategori (chip) -->
            <div class="filter-chips-wrapper">
                <button type="button" class="chips-nav-btn chips-nav-left" id="chipsNavLeft" title="Geser ke kiri">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="filter-chips" id="categoryChips">
                    <div class="chip active" data-cat="">Semua Produk</div>
                    <!-- kategori lain dimuat via JS -->
                </div>
                <button type="button" class="chips-nav-btn chips-nav-right" id="chipsNavRight" title="Geser ke kanan">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <!-- Kategori grid (opsional shortcut visual) -->
            <div class="category-grid" id="categoryGridWrapper"></div>

            <div class="result-info" id="resultInfo">Memuat produk...</div>

            <!-- Grid -->
            <div class="product-grid" id="productGrid"></div>

            <!-- List -->
            <div class="product-list" id="productListView"></div>

            <!-- Pagination -->
            <div id="pagination-wrapper" class="d-flex justify-content-center align-items-center gap-2 py-3 px-3 flex-wrap"></div>
        </div>

        <div class="page-bottom-spacer"></div>
    </div>

    <!-- Bottom Navbar (mobile) -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-home fa-lg"></i><br><span>HOME</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-tasks fa-lg"></i><br><span>ACTIVITY</span></a></li>
            <li class="nav-item"><a class="nav-link-custom report-button" href="#"><i class="fas fa-file-alt fa-2x"></i></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-user fa-lg"></i><br><span>PROFILE</span></a></li>
            <li class="nav-item"><a class="nav-link-custom" href="#"><i class="fas fa-sign-out-alt fa-lg"></i><br><span>LOGOUT</span></a></li>
        </ul>
    </nav>

    @include('marketplace.footer')

<script>
const userId   = <?= auth()->check() ? auth()->user()->id : "''"; ?>;
const loginUrl = "{{ url('sign') }}";
var baseUrl    = '{{ asset("") }}';

// Ambil store_id dari URL: /marketplace/store/{id}/{slug}
const pathParts = window.location.pathname.split('/');
const storeId   = pathParts[3]; // sesuaikan index dengan route kamu

function checkLogin() {
    if (!userId) {
        Swal.fire({
            icon: 'warning', title: 'Silakan Login',
            text: 'Anda harus login terlebih dahulu.',
            confirmButtonText: 'Login', confirmButtonColor: '#007bff'
        }).then(() => { window.location.href = loginUrl; });
        return false;
    }
    return true;
}

function formatRupiah(angka) {
    if (!angka) return '0';
    return parseInt(angka).toLocaleString('id-ID');
}

function renderStars(rating) {
    rating = parseFloat(rating) || 0;
    let starsHtml = '';
    for (let i = 1; i <= 5; i++) {
        if (rating >= i) starsHtml += '<i class="fas fa-star"></i>';
        else if (rating >= i - 0.5) starsHtml += '<i class="fas fa-star-half-alt"></i>';
        else starsHtml += '<i class="far fa-star"></i>';
    }
    return starsHtml;
}

let currentPage     = 1;
let currentKeyword  = '';
let currentCategory = '';
let currentView     = 'grid';
let isFollowing     = false;
let isLoading       = false;

$(document).ready(function () {

    // ══════════════════════════════════════
    // LOAD DATA TOKO
    // ══════════════════════════════════════
    $.ajax({
        url: "{{ url('endpoint/store_detail') }}",
        type: 'GET',
        data: { store_id: storeId },
        success: function (res) {
            const store = res.store;

            $('#storeBanner').attr('src', baseUrl + (store.banner || 'uploads/shop/default-banner.jpg'));
            $('#storeAvatar').attr('src', baseUrl + (store.logo || 'uploads/shop/default-logo.jpg'));
            $('#storeName').text(store.nama_toko);
            $('#storeCity').text(store.kota || 'Cirebon');
            $('#storeJoined').text(store.tahun_gabung || '-');
            $('#storeRating').text(parseFloat(store.rating || 0).toFixed(1));
            $('#storeFollowers').text(store.followers_count || 0);
            $('#storeProductCount').text(store.total_produk || 0);
            $('#storeChatResponse').text((store.chat_response_rate || 95) + '%');
            $('#storeDescription').text(store.deskripsi || 'Toko ini belum menambahkan deskripsi.');

            isFollowing = !!store.is_following;
            updateFollowButton();

            $('#btnChatStore').attr('href',
                'https://wa.me/62' + String(store.hp_toko || '').replace(/^0/, '') +
                '?text=' + encodeURIComponent('Hay kak saya mau tanya produk di toko ' + store.nama_toko)
            );

            // Render kategori chips
            let catHtml = '<div class="chip active" data-cat="">Semua Produk</div>';
            let catGridHtml = '';
            (res.categories || []).forEach(function (cat) {
                catHtml += `<div class="chip" data-cat="${cat.id}">${cat.name}</div>`;
                catGridHtml += `
                    <div class="category-card" data-cat="${cat.id}">
                        <i class="${cat.icon || 'fas fa-box'}"></i>
                        <span>${cat.name}</span>
                        <span class="cat-count">${cat.product_count || 0} produk</span>
                    </div>
                `;
            });
            $('#categoryChips').html(catHtml);
            $('#categoryGridWrapper').html(catGridHtml);
            updateChipsNavState();
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data toko.', confirmButtonColor: '#007bff' });
        }
    });

    function updateFollowButton() {
        if (isFollowing) {
            $('#btnFollowStore').addClass('following');
            $('#followBtnLabel').text('Mengikuti');
            $('#btnFollowStore i').removeClass('far').addClass('fas');
        } else {
            $('#btnFollowStore').removeClass('following');
            $('#followBtnLabel').text('Ikuti');
            $('#btnFollowStore i').removeClass('fas').addClass('far');
        }
    }

    $('#btnFollowStore').on('click', function () {
        if (!checkLogin()) return;
        $.ajax({
            url: "{{ url('endpoint/store/follow') }}",
            type: 'POST',
            data: { store_id: storeId, csrf_token: '{{ csrf_token() }}' },
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function (res) {
                isFollowing = res.is_following;
                updateFollowButton();
                $('#storeFollowers').text(res.followers_count);
            }
        });
    });

    // ══════════════════════════════════════
    // TOGGLE VIEW GRID / LIST
    // ══════════════════════════════════════
    $('.etalase-view-toggle button').on('click', function () {
        $('.etalase-view-toggle button').removeClass('active');
        $(this).addClass('active');
        currentView = $(this).data('view');

        if (currentView === 'grid') {
            $('#productGrid').removeClass('hidden');
            $('#productListView').removeClass('active');
        } else {
            $('#productGrid').addClass('hidden');
            $('#productListView').addClass('active');
        }
    });

    // ══════════════════════════════════════
// SCROLL FILTER CHIPS (desktop, tombol panah)
// ══════════════════════════════════════
const chipsContainer = document.getElementById('categoryChips');
const btnChipsLeft    = document.getElementById('chipsNavLeft');
const btnChipsRight   = document.getElementById('chipsNavRight');

function updateChipsNavState() {
    if (!chipsContainer) return;
    const maxScroll = chipsContainer.scrollWidth - chipsContainer.clientWidth;
    btnChipsLeft.disabled  = chipsContainer.scrollLeft <= 0;
    btnChipsRight.disabled = chipsContainer.scrollLeft >= maxScroll - 1;
}

btnChipsLeft.addEventListener('click', function () {
    chipsContainer.scrollBy({ left: -200, behavior: 'smooth' });
});

btnChipsRight.addEventListener('click', function () {
    chipsContainer.scrollBy({ left: 200, behavior: 'smooth' });
});

chipsContainer.addEventListener('scroll', updateChipsNavState);
window.addEventListener('resize', updateChipsNavState);

// Panggil sekali saat load, dan lagi setelah chip kategori di-render dari AJAX
updateChipsNavState();

    // ══════════════════════════════════════
    // FILTER KATEGORI (chip & category card sama-sama trigger)
    // ══════════════════════════════════════
    $(document).on('click', '.chip, .category-card', function () {
        $('.chip').removeClass('active');
        $(`.chip[data-cat="${$(this).data('cat')}"]`).addClass('active');

        // toggle warna hijau untuk category-card yang diklik
        $('.category-card').removeClass('active');
        $(`.category-card[data-cat="${$(this).data('cat')}"]`).addClass('active');

        currentCategory = $(this).data('cat') || '';
        currentPage = 1;
        fetchProducts(1);

        $('html, body').animate({ scrollTop: $('.etalase-wrapper').offset().top - 80 }, 300);
    });

    // ══════════════════════════════════════
    // SEARCH DALAM TOKO
    // ══════════════════════════════════════
    let searchTimeout;
    $('#storeSearchInput').on('keyup', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function () {
            currentKeyword = $('#storeSearchInput').val().trim();
            currentPage = 1;
            fetchProducts(1);
        }, 400);
    });

    // ══════════════════════════════════════
    // FETCH PRODUK TOKO
    // ══════════════════════════════════════
    function fetchProducts(page = 1) {
        if (isLoading) return;
        isLoading = true;
        showSkeleton();

        $.ajax({
            url: "{{ url('endpoint/store_products') }}",
            type: 'GET',
            data: {
                store_id : storeId,
                q        : currentKeyword,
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
                $('#productGrid, #productListView').html(`
                    <div style="grid-column:1/-1; text-align:center; padding:40px; color:#dc3545;">
                        <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                        <p>Terjadi kesalahan. Coba lagi nanti.</p>
                    </div>
                `);
            },
            complete: function () { isLoading = false; }
        });
    }

    function renderProducts(res) {
        if (res.data.length === 0) {
            const emptyHtml = `
                <div style="grid-column: 1 / -1; text-align:center; padding: 50px 20px;">
                    <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png"
                         style="width:90px; opacity:0.4; margin-bottom:14px;" alt="empty">
                    <p style="color:#aaa; font-size:14px; margin:0;">Belum ada produk ditemukan</p>
                </div>
            `;
            $('#productGrid').html(emptyHtml);
            $('#productListView').html(emptyHtml);
            return;
        }

        let gridHtml = '';
        let listHtml = '';

        res.data.forEach(function (item) {
            const price         = formatRupiah(item.price_discount || item.price);
            const originalPrice = item.price_discount
                ? `<p class="product-original-price">Rp ${formatRupiah(item.price)}</p>` : '';
            const rating      = parseFloat(item.rating) || 0;
            const starsHtml   = renderStars(rating);
            const ratingText  = rating > 0 ? rating.toFixed(1) : '0.0';
            const cover = (!item.cover || item.cover.includes('no-image.png'))
            ? (baseUrl + 'assets/icon/no_image.jpg')
            : item.cover;
            const badge       = item.discount_percent >= 5
                ? `<span class="badge-sale">-${item.discount_percent}%</span>` : '';
            const detailUrl   = `{{ url('marketplace/detail') }}/${item.id}/${item.slug}`;

            gridHtml += `
            <div class="product-card" onclick="window.location.href='${detailUrl}'">
                ${badge}
                <div class="img-wrap"><img src="${cover}" alt="${item.name}" loading="lazy"></div>
                <div class="card-info">
                    <p class="product-name">${item.name}</p>
                    <p class="product-price">Rp ${price}</p>
                    ${originalPrice}
                    <div class="product-rating" style="color:#ffc107;">
                        ${starsHtml} <span style="color:#999;">${ratingText}</span>
                    </div>
                </div>
            </div>`;

            listHtml += `
            <div class="product-list-item" onclick="window.location.href='${detailUrl}'">
                <div class="img-wrap">
                    ${badge}
                    <img src="${cover}" alt="${item.name}" loading="lazy">
                </div>
                <div class="list-info">
                    <p class="product-name">${item.name}</p>
                    <p class="product-price" style="margin:0;">Rp ${price}</p>
                    ${originalPrice}
                    <div class="product-rating" style="color:#ffc107; margin-top:4px;">
                        ${starsHtml} <span style="color:#999;">${ratingText}</span>
                    </div>
                </div>
            </div>`;
        });

        $('#productGrid').html(gridHtml);
        $('#productListView').html(listHtml);
    }

    function renderPagination(res) {
        const wrapper  = $('#pagination-wrapper');
        const lastPage = res.last_page;
        const curPage  = res.current_page;

        if (lastPage <= 1) { wrapper.html(''); return; }

        let html = `
            <button class="btn btn-sm ${curPage === 1 ? 'btn-secondary disabled' : 'btn-outline-primary'} page-btn"
                    data-page="${curPage - 1}" ${curPage === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>
        `;

        const range = 2;
        const start = Math.max(1, curPage - range);
        const end   = Math.min(lastPage, curPage + range);

        if (start > 1) {
            html += `<button class="btn btn-sm btn-outline-primary page-btn" data-page="1">1</button>`;
            if (start > 2) html += `<span class="px-1 text-muted">…</span>`;
        }
        for (let i = start; i <= end; i++) {
            html += `<button class="btn btn-sm ${i === curPage ? 'btn-primary' : 'btn-outline-primary'} page-btn" data-page="${i}">${i}</button>`;
        }
        if (end < lastPage) {
            if (end < lastPage - 1) html += `<span class="px-1 text-muted">…</span>`;
            html += `<button class="btn btn-sm btn-outline-primary page-btn" data-page="${lastPage}">${lastPage}</button>`;
        }

        html += `
            <button class="btn btn-sm ${curPage === lastPage ? 'btn-secondary disabled' : 'btn-outline-primary'} page-btn"
                    data-page="${curPage + 1}" ${curPage === lastPage ? 'disabled' : ''}>
                <i class="fas fa-chevron-right"></i>
            </button>
        `;
        wrapper.html(html);
    }

    function updateResultInfo(res) {
        const start = res.total === 0 ? 0 : (res.current_page - 1) * res.per_page + 1;
        const end   = Math.min(res.current_page * res.per_page, res.total);
        $('#resultInfo').html(`Menampilkan <strong>${start}–${end}</strong> dari <strong>${res.total}</strong> produk`);
    }

    function showSkeleton() {
        let html = '';
        for (let i = 0; i < 6; i++) {
            html += `
            <div class="product-card" style="pointer-events:none;">
                <div class="img-wrap skeleton-box"></div>
                <div class="card-info">
                    <div class="skeleton-box" style="height:12px; border-radius:4px; margin-bottom:6px; width:80%;"></div>
                    <div class="skeleton-box" style="height:14px; border-radius:4px; width:50%;"></div>
                </div>
            </div>`;
        }
        $('#productGrid').html(html);
        $('#productListView').html('');
    }

    $(document).on('click', '.page-btn:not(.disabled)', function () {
        const page = parseInt($(this).data('page'));
        if (page !== currentPage) {
            fetchProducts(page);
            $('html, body').animate({ scrollTop: $('.etalase-wrapper').offset().top - 80 }, 300);
        }
    });

    // ══════════════════════════════════════
    // Collapse icon rotate (deskripsi toko)
    // ══════════════════════════════════════
    const storeDescCollapse = document.getElementById('storeDescCollapse');
    const descIcon = document.getElementById('descIcon');
    storeDescCollapse.addEventListener('show.bs.collapse', () => descIcon.style.transform = 'rotate(180deg)');
    storeDescCollapse.addEventListener('hide.bs.collapse', () => descIcon.style.transform = 'rotate(0deg)');

    // ══════════════════════════════════════
    // Klik stat "Produk" scroll ke etalase
    // ══════════════════════════════════════
    $('#statProducts').on('click', function () {
        $('html, body').animate({ scrollTop: $('.etalase-wrapper').offset().top - 80 }, 300);
    });

    // Load awal
    fetchProducts(1);
});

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
</script>
</body>
</html>
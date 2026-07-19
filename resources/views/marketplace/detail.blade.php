<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style type="text/css">
        /* ── Image frame ── */
        .pimg-wrapper {
            position: relative;
            max-width: 420px;
            margin: 16px auto 0;
            padding: 0 15px;
        }
        .pimg-frame {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            border: 1.5px solid #d0d8e8;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .product-image {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            display: block;
            cursor: zoom-in;
            transition: transform 0.4s ease;
        }
        .pimg-frame:hover .product-image { transform: scale(1.03); }
        .pimg-ribbon {
            position: absolute;
            top: 18px;
            left: -4px;
            background: #e53935;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px 6px 12px;
            border-radius: 0 4px 4px 0;
            z-index: 10;
            line-height: 1.2;
            box-shadow: 2px 2px 6px rgba(229,57,53,0.35);
        }
        .pimg-ribbon::after {
            content: '';
            position: absolute;
            left: 0; bottom: -5px;
            border-width: 5px 4px 0 0;
            border-style: solid;
            border-color: #b71c1c transparent transparent transparent;
        }

        /* ── Wishlist / Love icon button (di samping judul produk) ── */
        .product-title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .product-title-row .product-title {
            flex: 1;
            min-width: 0;
            word-break: break-word;
        }
        .wishlist-btn {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #888;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.15s, color 0.15s, background 0.15s, border-color 0.15s;
        }
        .wishlist-btn:hover {
            transform: scale(1.08);
            color: #e53935;
            border-color: #f5c6c6;
        }
        .wishlist-btn:active { transform: scale(0.92); }
        .wishlist-btn.active {
            color: #fff;
            background: #e53935;
            border-color: #e53935;
        }
        .wishlist-btn.active i {
            font-weight: 900; /* pastikan solid heart terlihat penuh */
        }
        .wishlist-btn i {
            pointer-events: none;
        }
        @keyframes wishlistPop {
            0%   { transform: scale(1); }
            35%  { transform: scale(1.3); }
            60%  { transform: scale(0.9); }
            100% { transform: scale(1); }
        }
        .wishlist-btn.pop { animation: wishlistPop 0.35s ease; }

        /* Responsive: sedikit lebih kecil di layar mobile sempit */
        @media (max-width: 575.98px) {
            .wishlist-btn {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }
        }

        /* ── Icon & badge ── */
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
        .top-navbar .back-btn {
            color: white;
            font-size: 18px;
            text-decoration: none;
        }
        .top-navbar .title {
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        /* ── Product info ── */
        .product-info {
            padding: 15px;
        }
        .product-title {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .product-price {
            font-size: 1.25rem;
            color: #007bff;
        }
        .product-description {
            margin-top: 15px;
        }
        .buy-now-btn, .add-to-cart-btn, .buy-btn {
            width: 100%;
        }

        /* ── Thumbnail carousel ── */
        .thumbnail {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .thumbnail:hover { transform: scale(1.05); }
        .modal-img {
            max-width: 100%;
            height: auto;
        }
        .carousel-container {
            position: relative;
            overflow: hidden;
            width: 100%;
        }
        .carousel-images {
            display: flex;
            transition: transform 0.5s ease;
        }
        .carousel-images img {
            width: 100px;
            margin: 0 5px;
        }
        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            z-index: 1;
        }
        .carousel-arrow-left { left: 0; }
        .carousel-arrow-right { right: 0; }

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
                min-height: calc(100vh - 56px);
            }

            /* Sidebar */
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
                padding: 24px;
                max-width: 1200px;
                box-sizing: border-box;
            }

            /* Two-column layout: image kiri, info kanan */
            .detail-grid {
                display: grid;
                grid-template-columns: 420px 1fr;
                gap: 32px;
                align-items: start;
            }

            /* Image wrapper di desktop tidak perlu margin auto */
            .pimg-wrapper {
                margin: 0;
                padding: 0;
                max-width: 100%;
            }

            /* Section title style */
            h5.section-title {
                font-size: 18px;
                font-weight: 700;
                margin-bottom: 16px;
                color: #222;
                border-left: 4px solid #007bff;
                padding-left: 10px;
            }

            /* Hover card effect tombol */
            .add-to-cart-btn, .buy-btn {
                transition: transform .15s, box-shadow .15s;
            }
            .add-to-cart-btn:hover, .buy-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,.15);
            }
        }

        /* ══════════════════════════════════════
           DESKTOP NAVBAR HORIZONTAL
        ══════════════════════════════════════ */
        @media (min-width: 992px) {

            /* Sembunyikan top-navbar mobile & bottom navbar */
            .top-navbar   { display: none !important; }
            .navbar-custom { display: none !important; }
            body { padding-bottom: 0 !important; }

            /* Sembunyikan sidebar */
            .desktop-sidebar { display: none !important; }

            /* Main tidak perlu margin sidebar */
            .desktop-main {
                margin-left: 0 !important;
                padding: 24px !important;
                max-width: 100% !important;
                box-sizing: border-box;
            }



            /* ── Chat Kami floating button (desktop only) ── */
            .chat-float {
                position: fixed;
                bottom: 28px;
                right: 24px;
                z-index: 9999;
                display: flex;
                align-items: center;
                gap: 8px;
                background: #dc3545;
                color: #fff;
                border-radius: 50px;
                padding: 12px 20px;
                font-size: 14px;
                font-weight: 700;
                text-decoration: none !important;
                box-shadow: 0 4px 16px rgba(220,53,69,0.4);
                transition: opacity .2s, transform .2s;
            }
            .chat-float:hover {
                opacity: .9;
                transform: translateY(-2px);
                color: #fff;
            }
            .chat-float i { font-size: 20px; }
            .chat-float .close-chat {
                margin-left: 6px;
                font-size: 13px;
                opacity: .7;
                cursor: pointer;
                line-height: 1;
            }
            .chat-float .close-chat:hover { opacity: 1; }

            /* ── Footer full width ── */
            .desktop-footer {
                width: 100%;
                background: #fff;
                padding: 32px 40px 0;
                border-top: 1px solid #e9ecef;
                margin-top: 40px;
            }
            .footer-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 32px;
                max-width: 1200px;
                margin: 0 auto 28px;
            }
            .footer-heading {
                font-size: 11px; font-weight: 700; color: #444;
                letter-spacing: 1px; margin-bottom: 12px;
            }
            .footer-links { list-style: none; padding: 0; margin: 0; }
            .footer-links li { font-size: 13px; color: #666; margin-bottom: 8px; }
            .footer-links a {
                font-size: 13px; color: #666 !important;
                text-decoration: none !important; transition: color .15s;
            }
            .footer-links a:hover { color: #007bff !important; }
            .footer-store-btn {
                display: inline-flex; align-items: center; gap: 10px;
                background: #111; color: #fff !important;
                border-radius: 8px; padding: 8px 14px;
                font-size: 13px; text-decoration: none !important;
                transition: opacity .2s;
            }
            .footer-store-btn:hover { opacity: .85; }
            .footer-store-btn i { font-size: 22px; color: #fff; }
            .footer-socials { display: flex; gap: 14px; margin-top: 4px; }
            .footer-socials a {
                font-size: 20px; color: #444 !important;
                text-decoration: none !important; transition: color .15s;
            }
            .footer-socials a:hover { color: #007bff !important; }
            .footer-bottom {
                border-top: 1px solid #e9ecef;
                text-align: center; font-size: 12px; color: #aaa;
                padding: 16px 0 8px;
                margin: 0 -40px;
                padding-left: 40px; padding-right: 40px;
            }

            /* ── Top navbar horizontal ── */
            .navbar-desktop {
                display: flex;
                align-items: center;
                background: #007bff;
                padding: 0 24px;
                height: 56px;
                position: sticky;
                top: 0;
                z-index: 200;
                gap: 16px;
            }
            .navbar-desktop .nd-brand {
                color: #fff;
                font-weight: 700;
                font-size: 17px;
                white-space: nowrap;
                text-decoration: none !important;
                display: flex;
                align-items: center;
                gap: 8px;
                flex-shrink: 0;
            }
            .navbar-desktop .nd-menu {
                display: flex;
                align-items: center;
                gap: 4px;
                flex-shrink: 0;
            }
            .navbar-desktop .nd-link {
                color: rgba(255,255,255,0.82);
                font-size: 13px;
                font-weight: 500;
                padding: 6px 12px;
                border-radius: 6px;
                text-decoration: none !important;
                display: flex;
                align-items: center;
                gap: 6px;
                transition: background .15s, color .15s;
                white-space: nowrap;
                cursor: pointer;
            }
            .navbar-desktop .nd-link:hover {
                background: rgba(255,255,255,0.15);
                color: #fff;
            }
            .navbar-desktop .nd-link.active {
                background: rgba(255,255,255,0.22);
                color: #fff;
                font-weight: 700;
                border-radius: 6px;
            }
            .navbar-desktop .nd-search {
                flex: 1;
                position: relative;
                max-width: 480px;
            }
            .navbar-desktop .nd-search input {
                width: 100%;
                padding: 7px 14px 7px 36px;
                border-radius: 20px;
                border: none;
                font-size: 13px;
                outline: none;
                background: rgba(255,255,255,0.95);
            }
            .navbar-desktop .nd-search .fa-search {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #aaa;
                font-size: 13px;
            }
            .navbar-desktop .nd-cart {
                position: relative;
                color: #fff;
                flex-shrink: 0;
                text-decoration: none !important;
            }
            .navbar-desktop .nd-cart .notification-badge {
                position: absolute;
                top: -6px;
                right: -8px;
            }
            .navbar-desktop .nd-divider {
                width: 1px;
                height: 24px;
                background: rgba(255,255,255,0.3);
                flex-shrink: 0;
            }

            /* ── Dropdown ── */
            .nd-dropdown { position: relative; }
            .nd-dropdown-toggle { cursor: pointer; user-select: none; }
            .nd-dropdown-toggle .nd-caret {
                font-size: 10px;
                margin-left: 3px;
                opacity: .7;
                transition: transform .2s;
            }
            .nd-dropdown.open .nd-caret { transform: rotate(180deg); }
            .nd-dropdown-menu {
                display: none;
                position: absolute;
                top: calc(100% + 8px);
                left: 0;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 220px;
                z-index: 500;
                padding: 6px 0;
            }
            .nd-dropdown.open .nd-dropdown-menu {
                display: block;
                animation: dropFade .15s ease;
            }
            @keyframes dropFade {
                from { opacity:0; transform:translateY(-6px); }
                to   { opacity:1; transform:translateY(0); }
            }
            .nd-dropdown-menu .dd-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 9px 16px;
                font-size: 13px;
                color: #333;
                text-decoration: none !important;
                transition: background .12s, color .12s;
                position: relative;
                cursor: pointer;
            }
            .nd-dropdown-menu .dd-item:hover { background: #f0f5ff; color: #007bff; }
            .nd-dropdown-menu .dd-item i.dd-icon {
                width: 16px; text-align: center; color: #888; font-size: 13px;
            }
            .nd-dropdown-menu .dd-item:hover i.dd-icon { color: #007bff; }
            .nd-dropdown-menu .dd-label {
                font-size: 10px; font-weight: 700; color: #aaa;
                text-transform: uppercase; letter-spacing: .8px;
                padding: 10px 16px 4px; display: block;
            }
            .nd-dropdown-menu .dd-divider { border-top: 1px solid #f0f0f0; margin: 4px 0; }
            .nd-dropdown-menu .dd-item.has-sub::after {
                content: '\f054';
                font-family: 'Font Awesome 5 Free';
                font-weight: 900;
                font-size: 10px;
                color: #ccc;
                margin-left: auto;
            }
            .nd-dropdown-menu .dd-submenu {
                position: absolute;
                left: 100%; top: 0;
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 28px rgba(0,0,0,0.14);
                min-width: 180px;
                display: none;
                padding: 6px 0;
                z-index: 600;
            }
            .nd-dropdown-menu .dd-item.has-sub:hover .dd-submenu {
                display: block;
                animation: dropFade .15s ease;
            }
        }

       
        /* ══════════════════════════════════════
           SECTION: MUNGKIN KAMU SUKA
        ══════════════════════════════════════ */
        .you-may-like-section {
            margin-top: 40px;
            padding: 20px 15px; /* ← tambah padding kanan kiri */
        }
        .you-may-like-section .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #222;
            border-left: 4px solid #dc3545;
            padding-left: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .you-may-like-section .section-title i {
            color: #dc3545;
        }

        /* Product Card */
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e9ecef;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        .product-card-img-wrapper {
            position: relative;
            width: 100%;
            padding-top: 100%; /* aspect ratio 1:1 */
            overflow: hidden;
            background: #f8f9fa;
        }
        .product-card-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-card-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #e53935;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            z-index: 10;
        }
        .product-card-body {
            padding: 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .product-card-title {
            font-size: 13px;
            font-weight: 600;
            color: #222;
            margin-bottom: 6px; /* ← kurangi margin */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.4;
            min-height: 36px;
        }
        
        /* ── Rating Stars ── */
        .product-card-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
            font-size: 12px;
        }
        .product-card-stars {
            display: flex;
            gap: 2px;
            color: #ffc107;
        }
        .product-card-stars i {
            font-size: 12px;
        }
        .product-card-stars .star-empty {
            color: #ddd;
        }
        .product-card-rating-text {
            font-size: 11px;
            color: #666;
            margin-left: 2px;
        }

        .product-card-price {
            margin-top: auto;
        }
        .product-card-price-discount {
            font-size: 15px;
            font-weight: 700;
            color: #007bff;
        }
        .product-card-price-original {
            font-size: 12px;
            color: #aaa;
            text-decoration: line-through;
            margin-left: 4px;
        }

        /* Responsive adjustments */
        @media (max-width: 575.98px) {
            .you-may-like-section {
                padding: 20px 12px;
            }
            .product-card-title {
                font-size: 12px;
                min-height: 32px;
            }
            .product-card-price-discount {
                font-size: 13px;
            }
            .product-card-rating {
                font-size: 11px;
            }
            .product-card-stars i {
                font-size: 11px;
            }

            /* ── Fix jarak antar card di mobile ── */
            #youMayLikeContainer {
                row-gap: 16px !important;
                column-gap: 0;
            }
            #youMayLikeContainer .col-6 {
                padding-left: 6px !important;
                padding-right: 6px !important;
            }
            .product-card-body {
                padding: 10px 8px 12px;
            }
        }

        /* Desktop: tambah padding lebih besar */
        @media (min-width: 992px) {
            .you-may-like-section {
                padding: 20px 0;
            }
        }

        /* Rating dengan value 0 */
        #product-rating-container.no-rating {
            opacity: 0.5;
        }
        #product-rating-container.no-rating .product-rating-stars {
            color: #ddd !important;
        }

        /* ══════════════════════════════════════════════════════════════
        MOBILE: Beri jarak antar tombol Add to Cart & Buy
        ══════════════════════════════════════════════════════════════ */
        @media (max-width: 991px) {
            /* Override Bootstrap col-6 di section tombol */
            .product-info > .row.mt-4 {
                margin-left: -4px !important;
                margin-right: -4px !important;
            }
            
            .product-info > .row.mt-4 > .col-6 {
                padding-left: 4px !important;
                padding-right: 4px !important;
            }
        }

        /* ══════════════════════════════════════════════════════════════
   FIX: Deskripsi Produk - Rata Kiri & Rapi
   ══════════════════════════════════════════════════════════════ */

/* Header deskripsi */
.product-info .mt-3 .d-flex {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Konten deskripsi di dalam collapse */
#descCollapse > div {
    padding: 15px !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
}

/* Text deskripsi */
.product-description {
    margin: 0 !important;
    padding: 0 !important;
    text-align: left !important;
    line-height: 1.6;
    color: #333;
}

/* List group (Qty & Category) - rata kiri juga */
.product-info .list-group {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

.product-info .list-group-item {
    padding-left: 0 !important;
    border-left: 0 !important;
    border-right: 0 !important;
}

/* Mobile: hapus padding samping di product-info */
@media (max-width: 991px) {
    .product-info {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
    
    /* Pastikan semua konten di dalam product-info rata kiri */
    .product-info > * {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    /* Title produk */
    .product-title {
        padding-left: 0 !important;
        margin-left: 0 !important;
    }
    
    /* Harga */
    .product-info > .mb-1 {
        padding-left: 0 !important;
    }
    
    /* Rating */
    #product-rating-container {
        padding-left: 0 !important;
    }
}

/* ── Variant option button ── */
.variant-btn {
    padding: 7px 16px;
    border-radius: 8px;
    border: 1.5px solid #dee2e6;
    background: #fff;
    font-size: 13px;
    font-weight: 500;
    color: #333;
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}
.variant-btn:hover {
    border-color: #007bff;
    color: #007bff;
}
.variant-btn.active {
    background: #007bff;
    border-color: #007bff;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,123,255,0.3);
}

/* untuk nama toko */
/* ══════════════════════════════════════════════
   SECTION: INFO TOKO (STORE INFO CARD)
══════════════════════════════════════════════ */
.store-info-section { padding: 0 15px; }
.store-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.store-card-main {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}
.store-avatar-wrapper { position: relative; flex-shrink: 0; }
.store-avatar {
    width: 60px; height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #f0f0f0;
}
.store-online-dot {
    position: absolute;
    bottom: 2px; right: 2px;
    width: 14px; height: 14px;
    background: #28a745;
    border: 2.5px solid #fff;
    border-radius: 50%;
}
.store-main-info { flex: 1; min-width: 150px; }
.store-name-row { display: flex; align-items: center; gap: 6px; }
.store-name { font-size: 16px; font-weight: 700; color: #222; }
.store-verified { color: #007bff; font-size: 14px; }
.store-status-row {
    display: flex; align-items: center; gap: 10px;
    margin-top: 4px; font-size: 12px; color: #666; flex-wrap: wrap;
}
.store-online-badge {
    display: inline-flex; align-items: center; gap: 5px;
    color: #28a745; font-weight: 600;
}
.dot-inline {
    width: 7px; height: 7px; border-radius: 50%;
    background: #28a745; display: inline-block;
}
.store-location { display: inline-flex; align-items: center; gap: 4px; color: #888; }
.store-visit-btn {
    font-size: 12.5px; font-weight: 600; color: #007bff;
    text-decoration: none !important; white-space: nowrap;
    padding: 6px 12px; border: 1.5px solid #007bff;
    border-radius: 20px; transition: all .15s;
}
.store-visit-btn:hover { background: #007bff; color: #fff !important; }

.store-stats-row {
    display: flex; align-items: center; justify-content: space-between;
    margin-top: 16px; padding-top: 14px;
    border-top: 1px dashed #e9ecef;
}
.store-stat { text-align: center; flex: 1; }
.store-stat-value { font-size: 14px; font-weight: 700; color: #222; }
.store-stat-value i.fa-star { color: #ffc107; }
.store-stat-label { font-size: 11px; color: #999; margin-top: 2px; }
.store-stat-divider { width: 1px; height: 28px; background: #eee; }

.store-actions-row { display: flex; gap: 10px; margin-top: 14px; }
.store-chat-btn, .store-follow-btn {
    flex: 1; padding: 9px; border-radius: 10px;
    font-size: 13px; font-weight: 600;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    cursor: pointer; transition: all .15s;
    border: 1.5px solid #dee2e6; background: #fff; color: #333;
    text-decoration: none !important;
}
.store-chat-btn { background: #007bff; border-color: #007bff; color: #fff; }
.store-chat-btn:hover { opacity: .9; }
.store-follow-btn:hover { border-color: #dc3545; color: #dc3545; text-decoration: none !important; }

@media (min-width: 992px) {
    .store-info-section { padding: 0; margin-top: 24px; }
    .store-card { padding: 22px 26px; }
    .store-avatar { width: 70px; height: 70px; }
}
@media (max-width: 575.98px) {
    .store-card-main { gap: 10px; }
    .store-visit-btn { order: 3; width: 100%; text-align: center; margin-top: 8px; }
}
    </style>
</head>

<body style="padding-bottom: 70px;">

    <!-- Top Navbar -->
    <div class="top-navbar">
        <a href="#" onclick="window.history.back()" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <span class="title">Detail Produk</span>
        <div class="icon-container">
            <a href="{{ url('buyer_account/cart') }}">
                <div style="position: relative; color: white;">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    @php
                    $cartCount = cart_count();
                    @endphp
                    <span class="notification-badge" id="cart-count-badge" 
                        style="{{ $cartCount > 0 ? '' : 'display:none;' }}">
                        {{ $cartCount }}
                    </span>
                </div>
            </a>
        </div>
    </div>

    @include('marketplace.navbar')

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

        <!-- Sidebar Desktop -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link" href="#">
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
            <div class="container-fluid px-0">

                <!-- Grid dua kolom di desktop, satu kolom di mobile -->
                <div class="detail-grid">

                    <!-- Kolom kiri: gambar + thumbnail -->
                    <div>
                        <!-- Product Image -->
                        <div class="pimg-wrapper mt-2">
                            <div class="pimg-frame">
                                <div class="pimg-ribbon" id="badge-ribbon" style="display:none;">
                                    DISKON<br><span id="badge-discount-pct">0</span>%
                                </div>
                                <img class="product-image"
                                     data-bs-toggle="modal"
                                     data-bs-target="#imageModal">
                            </div>
                        </div>

                        <!-- Thumbnail Carousel -->
                        <div class="text-center mt-3">
                            <div class="carousel-container">
                                <button class="carousel-arrow carousel-arrow-left" id="prevBtn">&#10094;</button>
                                <div class="carousel-images"></div>
                                <button class="carousel-arrow carousel-arrow-right" id="nextBtn">&#10095;</button>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom kanan: info produk -->
                    <div class="product-info">
                        <div class="product-title-row">
                            <h1 class="product-title">Product Name</h1>
                            <!-- <button type="button" class="wishlist-btn" id="wishlistBtn" title="Tambah ke Wishlist">
                                <i class="far fa-heart" id="wishlistIcon"></i>
                            </button> -->
                            <button type="button" class="wishlist-btn" title="Tambah ke Wishlist">
                                <i class="far fa-heart" id="wishlistIcon"></i>
                            </button>
                        </div>

                        <!-- Harga -->
                        <div class="mb-1">
                            <span class="product-price-discount" style="font-size:1.25rem; color:#007bff; font-weight:bold;"></span>
                            <span class="product-price-original" style="font-size:0.95rem; color:#aaa; text-decoration:line-through; margin-left:8px;"></span>
                        </div>

                        <!-- Rating (akan diisi via JavaScript) -->
                        <div class="mb-2" id="product-rating-container">
                            <span class="product-rating-stars" style="color:#ffc107; font-size:1.1rem;">
                                <!-- Stars akan dirender via JS -->
                            </span>
                            <span class="product-rating-text" style="font-size:0.85rem; color:#888; margin-left:4px;">
                                <!-- Rating text akan diisi via JS -->
                            </span>
                        </div>

                        <!-- Detail -->
                        <ul class="list-group list-group-flush mt-3">
                            <li class="list-group-item"><strong>Qty:</strong></li>
                            <li class="list-group-item"><strong>Category:</strong></li>
                        </ul>

                        <!-- Deskripsi collapsible -->
                        <div class="mt-3">
                            <div class="d-flex justify-content-between align-items-center"
                                 data-bs-toggle="collapse" data-bs-target="#descCollapse"
                                 style="cursor:pointer; background:#f8f9fa; padding:10px 12px; border-radius:8px; border:1px solid #dee2e6;">
                                <strong>Deskripsi Produk</strong>
                                <i class="fas fa-chevron-down" id="descIcon" style="transition: transform 0.3s;"></i>
                            </div>
                            <div class="collapse" id="descCollapse">
                                <div style="padding:15px 0; border:1px solid #dee2e6; border-top:none; border-radius:0 0 8px 8px; background:#fff;">
                                    <p class="product-description" style="margin:0; padding:0; line-height:1.6;"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol -->
                        <div class="row mt-4">
    <div class="col-6">
        <button class="btn btn-warning add-to-cart-btn" id="btnOpenCart">
            <i class="bi bi-cart-plus"></i> Add to Cart
        </button>
    </div>
    <div class="col-6">
        <button class="btn btn-success buy-btn" id="btnOpenBuy">
            <i class="bi bi-bag-check"></i> Buy
        </button>
    </div>
</div>

                    </div>

                </div><!-- /detail-grid -->

<!-- ══════════════════════════════════════════════ -->
<!-- SECTION: INFO TOKO -->
<!-- ══════════════════════════════════════════════ -->
<section class="store-info-section mt-4">
    <div class="store-card">
        <div class="store-card-main">
            <div class="store-avatar-wrapper">
                <img src="{{ mystore()->logo ? asset('uploads/shop/'.mystore()->logo) : asset('assets/icon/no_image.jpg') }}" class="store-avatar" id="storeAvatar" onerror="this.onerror=null;this.src='{{ asset('assets/icon/no_image.jpg') }}';">
                <span class="store-online-dot" title="Online"></span>
            </div>
            <div class="store-main-info">
                <div class="store-name-row">
                    <span class="store-name" id="storeName">{{ mystore()->nama_toko }}</span>
                    <i class="fas fa-check-circle store-verified" title="Toko Terverifikasi"></i>
                </div>
                <div class="store-status-row">
                    <span class="store-online-badge"><span class="dot-inline"></span> Online</span>
                    <span class="store-location"><i class="fas fa-map-marker-alt"></i> Cirebon</span>
                </div>
            </div>
            <a href="{{ url('marketplace/store') }}" class="store-visit-btn">
                Kunjungi Toko <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <div class="store-stats-row">
            <div class="store-stat">
                <div class="store-stat-value"><i class="fas fa-star"></i> 4.8</div>
                <div class="store-stat-label">Penilaian</div>
            </div>
            <div class="store-stat-divider"></div>
            <div class="store-stat">
                <div class="store-stat-value">{{ totalProduct() }}</div>
                <div class="store-stat-label">Produk</div>
            </div>
            <div class="store-stat-divider"></div>
            <div class="store-stat">
                <div class="store-stat-value">95%</div>
                <div class="store-stat-label">Chat Dibalas</div>
            </div>
        </div>

        <div class="store-actions-row">
            <a href="https://wa.me/{{ '62' . ltrim(mystore()->hp_toko, '0') }}?text=Hay%20kak%20saya%20mau%20order%20sesuatu" class="store-chat-btn"><i class="far fa-comment-dots"></i> Chat Toko</a>
            <button class="store-follow-btn"><i class="far fa-heart"></i> Ikuti</button>
        </div>
    </div>
</section>

                <!-- ══════════════════════════════════════════════ -->
                <!-- SECTION: MUNGKIN KAMU SUKA -->
                <!-- ══════════════════════════════════════════════ -->
                <section class="you-may-like-section mt-5">
                    <h5 class="section-title">
                        <i class="fas fa-heart"></i> Mungkin Kamu Suka
                    </h5>
                    <div class="row g-3" id="youMayLikeContainer">
                        <!-- Produk akan dimuat via AJAX -->
                    </div>
                </section>

                <!-- Spacer mobile -->
                <div class="page-bottom-spacer"></div>

            </div>
        </main>
    </div>

    <!-- Modal Zoom -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Zoom</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" alt="Zoomed Image" class="modal-img" id="modalImage">
                </div>
            </div>
        </div>
    </div>

<!-- ══════════════════════════════════════════════ -->
<!-- MODAL: Pilih Varian (Size, Warna, Style)       -->
<!-- ══════════════════════════════════════════════ -->
<div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">

            <div class="modal-header" style="background: #007bff; color: white; border: none; padding: 14px 20px;">
                <h5 class="modal-title fw-bold" id="variantModalTitle">
                    <i class="fas fa-tshirt me-2"></i> Pilih Varian
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" style="padding: 20px;">

                <!-- Preview produk -->
                <div class="d-flex align-items-center gap-3 mb-4 p-3"
                     style="background: #f8f9fa; border-radius: 12px; border: 1px solid #e9ecef;">
                    <img id="variantProductImg" src="" alt=""
                         style="width: 70px; height: 70px; object-fit: cover; border-radius: 10px; border: 1px solid #dee2e6;">
                    <div>
                        <div id="variantProductName" style="font-weight: 600; font-size: 14px; color: #222;"></div>
                        <div id="variantProductPrice" style="font-size: 15px; font-weight: 700; color: #007bff; margin-top: 4px;"></div>
                    </div>
                </div>

                <!-- SIZE -->
                <div id="sizeSection" class="mb-4" style="display:none;">
                    <div style="font-size: 13px; font-weight: 700; color: #444; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Ukuran <span id="selectedSizeLabel" style="color: #007bff; font-weight: 400; text-transform: none;"></span>
                    </div>
                    <div id="sizeOptions" class="d-flex flex-wrap gap-2"></div>
                </div>

                <!-- WARNA -->
                <div id="warnaSection" class="mb-4" style="display:none;">
                    <div style="font-size: 13px; font-weight: 700; color: #444; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Warna <span id="selectedWarnaLabel" style="color: #007bff; font-weight: 400; text-transform: none;"></span>
                    </div>
                    <div id="warnaOptions" class="d-flex flex-wrap gap-2"></div>
                </div>

                <!-- STYLE -->
                <div id="styleSection" class="mb-4" style="display:none;">
                    <div style="font-size: 13px; font-weight: 700; color: #444; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Style <span id="selectedStyleLabel" style="color: #007bff; font-weight: 400; text-transform: none;"></span>
                    </div>
                    <div id="styleOptions" class="d-flex flex-wrap gap-2"></div>
                </div>

                <!-- QUANTITY -->
                <div class="mb-3">
                    <div style="font-size: 13px; font-weight: 700; color: #444; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">
                        Jumlah
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" id="qtyMinus"
                                style="width:36px; height:36px; border-radius:50%; border:1.5px solid #007bff; background:#fff; color:#007bff; font-size:18px; font-weight:700; display:flex; align-items:center; justify-content:center; cursor:pointer; transition: all .15s;">-</button>
                        <span id="qtyValue" style="font-size: 16px; font-weight: 700; min-width: 24px; text-align:center;">1</span>
                        <button type="button" id="qtyPlus"
                                style="width:36px; height:36px; border-radius:50%; border:1.5px solid #007bff; background:#007bff; color:#fff; font-size:18px; font-weight:700; display:flex; align-items:center; justify-content:center; cursor:pointer; transition: all .15s;">+</button>
                        <span id="stockInfo" style="font-size: 12px; color: #888; margin-left: 4px;"></span>
                    </div>
                </div>

            </div>

            <div class="modal-footer" style="border: none; padding: 12px 20px 20px; gap: 10px;">
                <button type="button" id="variantConfirmBtn" class="btn btn-primary w-100"
                        style="border-radius: 10px; padding: 12px; font-weight: 700; font-size: 15px;">
                    <i class="fas fa-shopping-cart me-2"></i>
                    <span id="variantConfirmLabel">Tambah ke Keranjang</span>
                </button>
            </div>

        </div>
    </div>
</div>

@include('marketplace.footer')

<script>
const userId = <?= auth()->check() ? auth()->user()->id : "''"; ?>;
const loginUrl = "{{ url('sign') }}";

function checkLogin() {
    if (!userId) {
        Swal.fire({
            icon: 'warning',
            title: 'Silakan Login',
            text: 'Anda harus login terlebih dahulu.',
            confirmButtonText: 'Login',
            confirmButtonColor: '#007bff'
        }).then(() => {
            window.location.href = loginUrl;
        });

        return false;
    }

    return true;
}

// ══════════════════════════════════════════════
// CAROUSEL THUMBNAIL
// ══════════════════════════════════════════════
document.querySelectorAll('.thumbnail, .product-image').forEach(item => {
    item.addEventListener('click', function() {
        const imageUrl = this.getAttribute('data-bs-image');
        document.getElementById('modalImage').src = imageUrl;
    });
});

const carouselImages = document.querySelector('.carousel-images');
let currentIndex = 0;

document.getElementById('nextBtn').addEventListener('click', () => {
    const images = carouselImages.querySelectorAll('img');
    if (currentIndex < images.length - 1) {
        currentIndex++;
        const offset = -currentIndex * (images[0].offsetWidth + 10);
        carouselImages.style.transform = `translateX(${offset}px)`;
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    const images = carouselImages.querySelectorAll('img');
    if (currentIndex > 0) {
        currentIndex--;
        const offset = -currentIndex * (images[0].offsetWidth + 10);
        carouselImages.style.transform = `translateX(${offset}px)`;
    }
});

const descCollapse = document.getElementById('descCollapse');
const descIcon     = document.getElementById('descIcon');
descCollapse.addEventListener('show.bs.collapse', () => {
    descIcon.style.transform = 'rotate(180deg)';
});
descCollapse.addEventListener('hide.bs.collapse', () => {
    descIcon.style.transform = 'rotate(0deg)';
});
</script>

<script>
var baseUrl = '{{ asset("") }}';

// ── URL gambar placeholder jika produk/toko tidak punya gambar ──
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

function formatRupiah(angka) {
    if (!angka) return 0;
    return parseInt(angka).toLocaleString('id-ID');
}

function renderStars(rating) {
    let starsHtml = '';
    rating = parseFloat(rating) || 0;
    for (let i = 1; i <= 5; i++) {
        if (rating >= i) {
            starsHtml += '<i class="fas fa-star"></i>';
        } else if (rating >= i - 0.5) {
            starsHtml += '<i class="fas fa-star-half-alt"></i>';
        } else {
            starsHtml += '<i class="far fa-star star-empty"></i>';
        }
    }
    return starsHtml;
}

function setWishlistState(isActive) {
    const $btn  = $('#wishlistBtn');
    const $icon = $('#wishlistIcon');
    if (isActive) {
        $btn.addClass('active').attr('title', 'Hapus dari Wishlist');
        $icon.removeClass('far').addClass('fas');
    } else {
        $btn.removeClass('active').attr('title', 'Tambah ke Wishlist');
        $icon.removeClass('fas').addClass('far');
    }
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

let variantAction  = 'cart';
let currentProductSizes = [];
let currentProduct = null;
let selectedSize   = null;
let selectedWarna  = null;
let selectedStyle  = null;
let variantQty     = 1;

function openVariantModal(action) {
    if (!checkLogin()) return;
    if (!currentProduct) {
        Swal.fire({ icon: 'warning', title: 'Tunggu sebentar', text: 'Data produk sedang dimuat.', confirmButtonColor: '#007bff' });
        return;
    }

    variantAction = action;
    selectedSize  = null;
    selectedWarna = null;
    selectedStyle = null;
    variantQty    = 1;

    $('#selectedSizeLabel').text('');
    $('#selectedWarnaLabel').text('');
    $('#selectedStyleLabel').text('');
    $('#qtyValue').text(1);
    $('#stockInfo').text('Stok: ' + (currentProduct.stock || 0));

    $('#variantProductImg').attr('src', $('.product-image').attr('src') || NO_IMAGE_URL);
    $('#variantProductName').text(currentProduct.name);
    let price = (currentProduct.price_discount && currentProduct.price_discount < currentProduct.price)
        ? currentProduct.price_discount : currentProduct.price;
    $('#variantProductPrice').text('Rp ' + formatRupiah(price));

    if (action === 'buy') {
        $('#variantModalTitle').html('<i class="fas fa-shopping-bag me-2"></i> Beli Sekarang');
        $('#variantConfirmLabel').text('Beli Sekarang');
        $('#variantConfirmBtn').removeClass('btn-primary').addClass('btn-success');
    } else {
        $('#variantModalTitle').html('<i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang');
        $('#variantConfirmLabel').text('Tambah ke Keranjang');
        $('#variantConfirmBtn').removeClass('btn-success').addClass('btn-primary');
    }

        if (currentProductSizes.length > 0) {

        let sizeHtml = '';

        currentProductSizes.forEach(function(item){

            sizeHtml += `
                <button
                    type="button"
                    class="variant-btn"
                    data-type="size"
                    data-value="${item.size}"
                    data-price="${item.price}">
                    ${item.size}
                </button>
            `;
        });

        $('#sizeOptions').html(sizeHtml);
        $('#sizeSection').show();

        } else {

        $('#sizeSection').hide();
        }

    if (currentProduct.warna && currentProduct.warna.trim() !== '') {
        let warnas = currentProduct.warna.split(',').map(w => w.trim()).filter(Boolean);
        $('#warnaOptions').html(warnas.map(w =>
            `<button class="variant-btn" data-type="warna" data-value="${w}">${w}</button>`
        ).join(''));
        $('#warnaSection').show();
    } else {
        $('#warnaSection').hide();
    }

    if (currentProduct.style && currentProduct.style.trim() !== '') {
        let styles = currentProduct.style.split(',').map(s => s.trim()).filter(Boolean);
        $('#styleOptions').html(styles.map(s =>
            `<button class="variant-btn" data-type="style" data-value="${s}">${s}</button>`
        ).join(''));
        $('#styleSection').show();
    } else {
        $('#styleSection').hide();
    }

    new bootstrap.Modal(document.getElementById('variantModal')).show();
}


$(document).ready(function () {

    const path = window.location.pathname.split('/');
    const id   = path[3];

    $.ajax({
        url: "{{ url('endpoint/detail_product') }}",
        type: 'GET',
        data: { id: id },
        success: function (res) {

            let product = res.product;
            currentProduct = product; 
            let images = res.images || [];
            currentProductSizes = res.product_sizes || [];

            if (product.price_discount && product.price_discount < product.price) {
                let pct = Math.round((1 - product.price_discount / product.price) * 100);
                $('#badge-discount-pct').text(pct);
                $('#badge-ribbon').show();
            }

            $('.product-title').text(product.name);
            $('.product-price-discount').text('Rp ' + formatRupiah(product.price_discount || product.price));
            if (product.price_discount && product.price_discount < product.price) {
                $('.product-price-original').text('Rp ' + formatRupiah(product.price));
            } else {
                $('.product-price-original').text('');
            }
            $('.product-description').html(product.description);

            let Qty = product.is_preorder ? 'Pre Order' : product.stock;
            $('li:contains("Category")').html('<strong>Category:</strong> ' + (product.category_name || '-'));
            $('li:contains("Qty")').html('<strong>Qty:</strong> ' + Qty);

            let rating = parseFloat(product.rating) || 0;
            $('.product-rating-stars').html(renderStars(rating));
            $('.product-rating-text').text((rating > 0 ? rating.toFixed(1) : '0.0') + ' / 5');
            if (rating === 0) $('#product-rating-container').addClass('no-rating');

            // Set status awal wishlist (heart icon) berdasarkan data dari backend
            setWishlistState(!!product.is_wishlisted);

            let primary = images.find(img => img.is_primary == 1);
            if (primary) {
                let src = getImgOrPlaceholder(baseUrl + primary.image_url);
                $('.product-image').attr('src', src).attr('data-bs-image', src);
            } else {
                $('.product-image').attr('src', NO_IMAGE_URL).attr('data-bs-image', NO_IMAGE_URL);
            }
            $('.product-image').attr('onerror', "this.onerror=null;this.src='" + NO_IMAGE_URL + "';");

            let thumbHtml = '';
            images.forEach(function (img) {
                let src = getImgOrPlaceholder(baseUrl + img.image_url);
                thumbHtml += `
                    <img src="${src}"
                         class="thumbnail"
                         data-bs-toggle="modal"
                         data-bs-target="#imageModal"
                         data-bs-image="${src}"
                         onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
                `;
            });
            $('.carousel-images').html(thumbHtml);

            let youMayLike = res.you_may_like || [];
            let ymlHtml = '';
            youMayLike.forEach(function (item) {
                let discountBadge = item.discount_percent > 0
                    ? `<span class="product-card-badge">${item.discount_percent}% OFF</span>` : '';
                let priceOriginal = (item.price_discount && item.price_discount < item.price)
                    ? `<span class="product-card-price-original">Rp ${formatRupiah(item.price)}</span>` : '';
                let itemRating = parseFloat(item.rating) || 0;
                let src_img = getImgOrPlaceholder(baseUrl + item.image_url);
                ymlHtml += `
                    <div class="col-6 col-lg-2">
                        <div class="product-card" onclick="window.location.href='{{ url('marketplace/detail') }}/${item.id}/${item.slug}'">
                            <div class="product-card-img-wrapper">
                                ${discountBadge}
                                <img src="${src_img}" alt="${item.name}" class="product-card-img" onerror="this.onerror=null;this.src='${NO_IMAGE_URL}';">
                            </div>
                            <div class="product-card-body">
                                <div class="product-card-title">${item.name}</div>
                                <div class="product-card-rating">
                                    <div class="product-card-stars">${renderStars(itemRating)}</div>
                                    <span class="product-card-rating-text">${itemRating > 0 ? itemRating.toFixed(1) : '0.0'}</span>
                                </div>
                                <div class="product-card-price">
                                    <span class="product-card-price-discount">Rp ${formatRupiah(item.price_discount || item.price)}</span>
                                    ${priceOriginal}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            $('#youMayLikeContainer').html(ymlHtml);
        },
        error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data produk.', confirmButtonColor: '#007bff' });
        }
    });

    updateCartBadge();

    $(document).on('click', '.thumbnail, .product-image', function () {
        $('#modalImage').attr('src', $(this).data('bs-image'));
    });

    $(document).on('keypress', '#homeSearch, #homeSearchDesktop', function (e) {
        if (e.which === 13) {
            const keyword = $(this).val().trim();
            if (keyword !== '') {
                window.location.href = "{{ url('marketplace/search') }}?q=" + encodeURIComponent(keyword);
            }
        }
    });

    $('#wishlistBtn').on('click', function () {
        if (!checkLogin()) return;
        if (!currentProduct) return;

        const $btn = $(this);
        const wasActive = $btn.hasClass('active');

        // Optimistic UI: toggle tampilan dulu + animasi pop
        setWishlistState(!wasActive);
        $btn.addClass('pop');
        setTimeout(() => $btn.removeClass('pop'), 350);

        $.ajax({
            // url: "{{ url('endpoint/wishlist/toggle') }}",
            url: "",
            type: 'POST',
            headers: {
                'X-Guest-Token': getGuestToken(),
                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
            },
            data: { product_id: currentProduct.id },
            success: function (res) {
                if (res.success) {
                    // Pakai status dari server jika tersedia, kalau tidak tetap pakai hasil toggle lokal
                    setWishlistState(typeof res.is_wishlisted !== 'undefined' ? !!res.is_wishlisted : !wasActive);

                    Swal.fire({
                        icon: 'success',
                        title: !wasActive ? 'Ditambahkan ke Wishlist' : 'Dihapus dari Wishlist',
                        showConfirmButton: false,
                        timer: 1200,
                        timerProgressBar: true,
                        toast: true,
                        position: 'top-end',
                    });
                } else {
                    // Rollback jika gagal
                    setWishlistState(wasActive);
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message || 'Terjadi kesalahan.', confirmButtonColor: '#007bff' });
                }
            },
            error: function (xhr) {
                // Rollback jika request gagal
                setWishlistState(wasActive);
                let msg = 'Terjadi kesalahan, coba lagi.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({ icon: 'error', title: 'Gagal!', text: msg, confirmButtonColor: '#007bff' });
            }
        });
    });

    $('#btnOpenCart').on('click', function () {
        openVariantModal('cart');
    });

    $('#btnOpenBuy').on('click', function () {
        openVariantModal('buy');
    });


    $(document).on('click', '.variant-btn', function () {

        let type  = $(this).data('type');
        let value = $(this).data('value');

        $(`.variant-btn[data-type="${type}"]`).removeClass('active');
        $(this).addClass('active');

        if (type === 'size') {

            selectedSize = value;
            $('#selectedSizeLabel').text(': ' + value);

            let selectedSizeData = currentProductSizes.find(function(item){
                return item.size == value;
            });

            if (selectedSizeData) {
            let discountPrice = parseFloat(selectedSizeData.price_discount || 0);
            let normalPrice   = parseFloat(selectedSizeData.price || 0);

            let finalPrice = discountPrice > 0
                ? discountPrice
                : normalPrice;

            $('#variantProductPrice').text(
                'Rp ' + finalPrice.toLocaleString('id-ID')
            );

            $('.product-price-discount').text(
                'Rp ' + finalPrice.toLocaleString('id-ID')
            );

            if (discountPrice > 0 && discountPrice < normalPrice) {
                $('.product-price-original').text(
                    'Rp ' + normalPrice.toLocaleString('id-ID')
                );
            } else {
                $('.product-price-original').text('');
            }
            }

        }

        if (type === 'warna') {
            selectedWarna = value;
            $('#selectedWarnaLabel').text(': ' + value);
        }

        if (type === 'style') {
            selectedStyle = value;
            $('#selectedStyleLabel').text(': ' + value);
        }
        });

    $('#qtyMinus').on('click', function () {
        if (variantQty > 1) {
            variantQty--;
            $('#qtyValue').text(variantQty);
        }
    });

    $('#qtyPlus').on('click', function () {
        let maxStock = parseInt(currentProduct?.stock) || 99;
        if (variantQty < maxStock) {
            variantQty++;
            $('#qtyValue').text(variantQty);
        }
    });

    $('#variantConfirmBtn').on('click', function () {

        if (currentProduct.warna && currentProduct.warna.trim() !== '' && !selectedWarna) {
            Swal.fire({ icon: 'warning', title: 'Pilih Warna', text: 'Silakan pilih warna terlebih dahulu.', confirmButtonColor: '#007bff' });
            return;
        }
        if (currentProduct.style && currentProduct.style.trim() !== '' && !selectedStyle) {
            Swal.fire({ icon: 'warning', title: 'Pilih Style', text: 'Silakan pilih style terlebih dahulu.', confirmButtonColor: '#007bff' });
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Memproses...');

        $.ajax({
            url: "{{ url('endpoint/cart/add') }}",
            type: 'POST',
            headers: {
                'X-Guest-Token': getGuestToken(),
                'X-CSRF-TOKEN' : '{{ csrf_token() }}'
            },
            data: {
                product_id : currentProduct.id,
                quantity   : variantQty,
                size       : selectedSize  || '',
                warna      : selectedWarna || '',
                style      : selectedStyle || '',
            },
            success: function (res) {

                btn.prop('disabled', false).html(
                    variantAction === 'buy'
                        ? '<i class="fas fa-shopping-bag me-2"></i> <span id="variantConfirmLabel">Beli Sekarang</span>'
                        : '<i class="fas fa-shopping-cart me-2"></i> <span id="variantConfirmLabel">Tambah ke Keranjang</span>'
                );

                if (res.success) {
                    $('.notification-badge').text(res.count);
                    updateCartBadge(res.count);

                    bootstrap.Modal.getInstance(document.getElementById('variantModal')).hide();

                    if (variantAction === 'buy') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Siap!',
                            text: 'Mengarahkan ke halaman checkout...',
                            showConfirmButton: false,
                            timer: 1200,
                            timerProgressBar: true,
                        }).then(() => {
                            window.location.href = "{{ url('marketplace/checkout') }}";
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Produk ditambahkan ke keranjang',
                            showConfirmButton: false,
                            timer: 1500,
                            timerProgressBar: true,
                            toast: true,
                            position: 'top-end',
                        });
                    }
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message || 'Terjadi kesalahan.', confirmButtonColor: '#007bff' });
                }
            },
            error: function (xhr) {
                btn.prop('disabled', false).html(
                    variantAction === 'buy'
                        ? '<i class="fas fa-shopping-bag me-2"></i> <span id="variantConfirmLabel">Beli Sekarang</span>'
                        : '<i class="fas fa-shopping-cart me-2"></i> <span id="variantConfirmLabel">Tambah ke Keranjang</span>'
                );

                let msg = 'Terjadi kesalahan, coba lagi.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({ icon: 'error', title: 'Gagal!', text: msg, confirmButtonColor: '#007bff' });
            }
        });
    });

});
</script>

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
</script>
</body>
</html>

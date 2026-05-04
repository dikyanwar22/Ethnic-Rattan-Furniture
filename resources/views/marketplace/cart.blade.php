<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Saya</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; padding-bottom: 80px; }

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

        /* ── Cart Item ── */
        .cart-item {
            background: #fff;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .cart-item img {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        .cart-item .item-name {
            font-size: 14px;
            font-weight: 600;
            color: #222;
            margin: 0 0 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 180px;
        }
        .cart-item .item-price {
            font-size: 14px;
            font-weight: 700;
            color: #007bff;
            margin: 0 0 6px;
        }
        .cart-item .item-original {
            font-size: 11px;
            color: #aaa;
            text-decoration: line-through;
            margin: 0 0 4px;
        }

        /* ── Quantity control ── */
        .qty-control {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .qty-control button {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1.5px solid #007bff;
            background: #fff;
            color: #007bff;
            font-size: 16px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
        }
        .qty-control button:hover { background: #007bff; color: #fff; }
        .qty-control .qty-value {
            font-size: 14px;
            font-weight: 700;
            min-width: 24px;
            text-align: center;
        }

        /* ── Empty state ── */
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-cart img { width: 120px; opacity: 0.35; margin-bottom: 16px; }
        .empty-cart p { color: #aaa; font-size: 14px; }

        /* ── Summary ── */
        .summary-box {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-top: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 6px;
            color: #555;
        }
        .summary-row.total {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 6px;
        }

        /* ── Skeleton ── */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.2s infinite;
            border-radius: 8px;
        }
        @keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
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
                box-sizing: border-box;
            }

            /* Dua kolom: cart kiri, summary kanan */
            .cart-grid {
                display: grid;
                grid-template-columns: 1fr 320px;
                gap: 24px;
                align-items: start;
            }

            /* Item name tidak terpotong di desktop */
            .cart-item .item-name {
                max-width: 100%;
                white-space: normal;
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
        <span class="title">Keranjang Saya</span>
        <span style="width:24px;"></span>
    </div>

    <!-- Desktop Layout Wrapper -->
    <div class="desktop-layout">

        <!-- Sidebar Desktop -->
        <aside class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-title">Menu</div>
            <a class="sidebar-link" href="{{ url('marketplace') }}">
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

                <div class="cart-grid">

                    <!-- Kolom kiri: daftar item -->
                    <div>
                        <div id="cart-list">
                            <!-- Skeleton loading -->
                            <div class="cart-item skeleton" style="height:100px;"></div>
                            <div class="cart-item skeleton" style="height:100px; opacity:0.6;"></div>
                        </div>

                        <!-- Tombol aksi (mobile: di bawah list, desktop: ikut kolom kiri) -->
                        <div id="action-buttons" style="display:none;" class="mt-3 mb-4 d-lg-none">
                            <div class="row">
                                <div class="col-5">
                                    <button class="btn btn-outline-danger btn-block" id="btn-clear-cart-mobile">
                                        <i class="fas fa-trash"></i> Kosongkan
                                    </button>
                                </div>
                                <div class="col-7">
                                    <button class="btn btn-success btn-block" id="btn-checkout-mobile">
                                        <i class="fas fa-shopping-cart"></i> Checkout
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom kanan: summary (desktop) / bawah list (mobile diatur JS) -->
                    <div id="sidebar-summary">
                        <div class="summary-box" id="summary-box" style="display:none;">
                            <h6 class="font-weight-bold mb-3">Ringkasan Belanja</h6>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Ongkos Kirim</span>
                                <span style="color:#28a745;">Gratis</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span id="summary-total">Rp 0</span>
                            </div>

                            <!-- Tombol aksi desktop -->
                            <div id="action-buttons-desktop" style="display:none;" class="mt-3 d-none d-lg-block">
                                <button class="btn btn-outline-danger btn-block mb-2" id="btn-clear-cart-desktop">
                                    <i class="fas fa-trash"></i> Kosongkan Keranjang
                                </button>
                                <button class="btn btn-success btn-block" id="btn-checkout-desktop">
                                    <i class="fas fa-shopping-cart"></i> Checkout
                                </button>
                            </div>
                        </div>
                    </div>

                </div><!-- /cart-grid -->

                <!-- Spacer mobile -->
                <div class="page-bottom-spacer"></div>

            </div>
        </main>
    </div>

    <!-- Bottom Navbar (mobile only) -->
    <nav class="navbar-custom navbar-expand bg-primary">
        <ul class="navbar-nav w-100 d-flex justify-content-around align-items-center">
            <li class="nav-item">
                <a class="nav-link-custom" href="{{ url('marketplace') }}">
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
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>

// ══════════════════════════════════════════════
// GUEST TOKEN
// ══════════════════════════════════════════════
function getGuestToken() {
    let token = localStorage.getItem('guest_token');
    if (!token) {
        token = 'guest_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        localStorage.setItem('guest_token', token);
    }
    return token;
}

function formatRupiah(angka) {
    if (!angka) return '0';
    return parseInt(angka).toLocaleString('id-ID');
}

// ══════════════════════════════════════════════
// LOAD CART
// ══════════════════════════════════════════════
function loadCart() {
    $.ajax({
        url: "{{ url('endpoint/cart/list') }}",
        type: 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {
            renderCart(res);
        },
        error: function () {
            $('#cart-list').html(`
                <div class="empty-cart">
                    <p class="text-danger">Gagal memuat keranjang. Coba refresh halaman.</p>
                </div>
            `);
        }
    });
}

// ══════════════════════════════════════════════
// RENDER CART
// ══════════════════════════════════════════════
function renderCart(res) {
    const items = res.data;

    if (!items || items.length === 0) {
        $('#cart-list').html(`
            <div class="empty-cart">
                <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="empty">
                <p>Keranjang kamu masih kosong</p>
                <a href="{{ url('/') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-store"></i> Mulai Belanja
                </a>
            </div>
        `);
        $('#summary-box').hide();
        $('#action-buttons').hide();
        $('#action-buttons-desktop').hide();
        return;
    }

    let html = '';
    items.forEach(function (item) {

        const originalPrice = (item.price_discount && item.price_discount < item.price)
            ? `<p class="item-original">Rp ${formatRupiah(item.price)}</p>`
            : '';

        html += `
        <div class="cart-item" data-id="${item.cart_id}">
            <div class="d-flex align-items-center">
                <img src="${item.cover}" alt="${item.name}">
                <div class="item-info ml-3 flex-grow-1" style="min-width:0;">
                    <p class="item-name">${item.name}</p>
                    ${originalPrice}
                    <p class="item-price">Rp ${formatRupiah(item.final_price)}</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="qty-control">
                            <button class="btn-qty-minus" data-id="${item.cart_id}">−</button>
                            <span class="qty-value" id="qty-${item.cart_id}">${item.quantity}</span>
                            <button class="btn-qty-plus" data-id="${item.cart_id}">+</button>
                        </div>
                        <div>
                            <span style="font-size:12px; color:#888;">Subtotal: </span>
                            <span class="item-subtotal font-weight-bold" 
                                  id="subtotal-${item.cart_id}" 
                                  style="font-size:13px; color:#007bff;">
                                Rp ${formatRupiah(item.subtotal)}
                            </span>
                        </div>
                    </div>
                </div>
                <button class="btn btn-outline-danger btn-sm btn-remove ml-2" 
                        data-id="${item.cart_id}"
                        style="border-radius:8px; padding:6px 10px;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        `;
    });

    $('#cart-list').html(html);

    // Update summary
    $('#summary-subtotal').text('Rp ' + formatRupiah(res.total));
    $('#summary-total').text('Rp ' + formatRupiah(res.total));
    $('#summary-box').show();
    $('#action-buttons').show();
    $('#action-buttons-desktop').show();
}

// ══════════════════════════════════════════════
// UPDATE QUANTITY
// ══════════════════════════════════════════════
function updateQty(cartId, qty) {
    $.ajax({
        url: "{{ url('endpoint/cart/update') }}",
        type: 'POST',
        headers: {
            'X-Guest-Token': getGuestToken(),
            'X-CSRF-TOKEN' : '{{ csrf_token() }}'
        },
        data: { cart_id: cartId, quantity: qty },
        success: function () {
            loadCart();
        }
    });
}

// ══════════════════════════════════════════════
// HAPUS ITEM
// ══════════════════════════════════════════════
function removeItem(cartId) {
    $.ajax({
        url    : "{{ url('endpoint/cart/remove') }}/" + cartId,
        type   : 'DELETE',
        headers: {
            'X-Guest-Token': getGuestToken(),
            'X-CSRF-TOKEN' : '{{ csrf_token() }}'
        },
        success: function () {
            Swal.fire({
                icon             : 'success',
                title            : 'Dihapus!',
                text             : 'Produk dihapus dari keranjang',
                showConfirmButton : false,
                timer            : 1000,
                timerProgressBar : true,
                toast            : true,
                position         : 'top-end',
            }).then(function () {
                loadCart();
            });
        },
        error: function () {
            Swal.fire({
                icon : 'error',
                title: 'Gagal!',
                text : 'Gagal menghapus produk, coba lagi.',
            });
        }
    });
}

// ══════════════════════════════════════════════
// KOSONGKAN SEMUA
// ══════════════════════════════════════════════
function clearCart() {
    Swal.fire({
        icon             : 'warning',
        title            : 'Kosongkan keranjang?',
        text             : 'Semua produk akan dihapus dari keranjang.',
        showCancelButton : true,
        confirmButtonText: 'Ya, kosongkan',
        cancelButtonText : 'Batal',
        confirmButtonColor: '#dc3545',
    }).then(function (result) {
        if (result.isConfirmed) {
            const cartIds = [];
            $('.cart-item').each(function () {
                cartIds.push($(this).data('id'));
            });

            let promises = cartIds.map(function (id) {
                return $.ajax({
                    url    : "{{ url('endpoint/cart/remove') }}/" + id,
                    type   : 'DELETE',
                    headers: {
                        'X-Guest-Token': getGuestToken(),
                        'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                    }
                });
            });

            $.when(...promises).then(function () {
                Swal.fire({
                    icon             : 'success',
                    title            : 'Keranjang dikosongkan',
                    showConfirmButton : false,
                    timer            : 1200,
                    timerProgressBar : true,
                }).then(function () {
                    loadCart();
                });
            });
        }
    });
}

$(document).ready(function () {

    loadCart();

    // ── Tombol + ────────────────────────────────────────────
    $(document).on('click', '.btn-qty-plus', function () {
        const cartId = $(this).data('id');
        const qty    = parseInt($('#qty-' + cartId).text()) + 1;
        updateQty(cartId, qty);
    });

    // ── Tombol - ────────────────────────────────────────────
    $(document).on('click', '.btn-qty-minus', function () {
        const cartId = $(this).data('id');
        const qty    = parseInt($('#qty-' + cartId).text()) - 1;

        if (qty < 1) {
            Swal.fire({
                icon             : 'warning',
                title            : 'Hapus produk?',
                text             : 'Quantity sudah minimum, hapus produk ini dari keranjang?',
                showCancelButton : true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText : 'Batal',
                confirmButtonColor: '#dc3545',
            }).then(function (result) {
                if (result.isConfirmed) removeItem(cartId);
            });
            return;
        }

        updateQty(cartId, qty);
    });

    // ── Tombol hapus item ────────────────────────────────────
    $(document).on('click', '.btn-remove', function () {
        const cartId = $(this).data('id');
        Swal.fire({
            icon             : 'warning',
            title            : 'Hapus produk?',
            text             : 'Produk ini akan dihapus dari keranjang.',
            showCancelButton : true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText : 'Batal',
            confirmButtonColor: '#dc3545',
        }).then(function (result) {
            if (result.isConfirmed) removeItem(cartId);
        });
    });

    // ── Kosongkan (mobile & desktop) ─────────────────────────
    $('#btn-clear-cart-mobile, #btn-clear-cart-desktop').on('click', function () {
        clearCart();
    });

    // ── Checkout (mobile & desktop) ──────────────────────────
    $('#btn-checkout-mobile, #btn-checkout-desktop').on('click', function () {
        window.location.href = "{{ url('marketplace/checkout') }}";
    });

});
</script>
</body>
</html>
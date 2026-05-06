<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f4f6f9; padding-bottom: 80px; font-family: 'Segoe UI', sans-serif; }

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

        /* ── Section card ── */
        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        /* ── Form ── */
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

        /* ── Order item ── */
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
            font-size: 13px;
            font-weight: 600;
            color: #222;
            margin: 0 0 2px;
        }
        .order-item .item-qty { font-size: 11px; color: #888; margin: 0; }
        .order-item .item-price {
            font-size: 13px;
            font-weight: 700;
            color: #007bff;
            margin-left: auto;
            white-space: nowrap;
        }

        /* ── Summary ── */
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
        }
        .summary-row.total {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 4px;
        }

        /* ── Button checkout ── */
        .btn-checkout-final {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            transition: opacity 0.2s;
        }
        .btn-checkout-final:hover { opacity: 0.9; color: #fff; }
        .btn-checkout-final:disabled { opacity: 0.6; }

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

        /* ── Empty ── */
        .empty-box {
            text-align: center;
            padding: 40px 20px;
        }
        .empty-box img { width: 100px; opacity: 0.35; margin-bottom: 12px; }
        .empty-box p { color: #aaa; font-size: 14px; }

        /* ── Bottom Navbar (mobile only) ── */
        .navbar-custom {
            position: fixed; bottom: 0; width: 100%;
            background-color: #007bff; padding: 0.2rem 0;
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

            /* Dua kolom: form kiri, summary kanan */
            .checkout-grid {
                display: grid;
                grid-template-columns: 1fr 340px;
                gap: 24px;
                align-items: start;
            }

            /* Item name tidak terpotong */
            .order-item .item-name {
                white-space: normal;
                max-width: 100%;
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
        <span class="title">Checkout</span>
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

                <div class="checkout-grid">

                    <!-- Kolom kiri: form data pembeli -->
                    <div>
                        <!-- Form Data Pembeli -->
                        <div class="section-card" id="form-section">
                            <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Data Pengiriman</div>

                            <div class="form-group mb-3">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="customer_name"
                                       placeholder="Masukkan nama lengkap">
                                <small class="text-danger d-none" id="err_name">Nama wajib diisi</small>
                            </div>

                            <div class="form-group mb-3">
                                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" style="border-radius:8px 0 0 8px;">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                    </div>
                                    <input type="tel" class="form-control" id="customer_phone"
                                           placeholder="08xxxxxxxxxx" style="border-radius:0 8px 8px 0;">
                                </div>
                                <small class="text-danger d-none" id="err_phone">Nomor HP wajib diisi</small>
                            </div>



                            <div class="row">

                            <!-- Provinsi -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label>Provinsi <span class="text-danger">*</span></label>
                                    <select class="form-control" id="province">
                                        <option value="">Pilih Provinsi</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kota -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label>Kota / Kabupaten <span class="text-danger">*</span></label>
                                    <select class="form-control" id="city">
                                        <option value="">Pilih Kota</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kecamatan -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label>Kecamatan <span class="text-danger">*</span></label>
                                    <select class="form-control" id="district">
                                        <option value="">Pilih Kecamatan</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kelurahan -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label>Kelurahan / Desa <span class="text-danger">*</span></label>
                                    <select class="form-control" id="village">
                                        <option value="">Pilih Kelurahan/Desa</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kode Pos -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                    <label>Kode Pos <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="postal_code" placeholder="40123">
                                </div>
                            </div>

                            <!-- Kurir -->
                            <div class="col-12 col-md-4">
                                <div class="form-group mb-3">
                                <label>Pilih Kurir <span class="text-danger">*</span></label>
                                <select class="form-control" id="courier">
                                    <option value="">Pilih Kurir</option>
                                </select>
                                </div>
                            </div>

                            </div>

                            <!-- Alamat lengkap -->
                            <div class="form-group mb-2">
                            <label>Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="customer_address" rows="3"
                                        placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota..."></textarea>
                            <small class="text-danger d-none" id="err_address">Alamat wajib diisi</small>
                            </div>

                            <!-- Catatan -->
                            <div class="form-group mb-0">
                                <label>Catatan <span class="text-muted" style="font-weight:400;">(opsional)</span></label>
                                <input type="text" class="form-control" id="notes"
                                        placeholder="Contoh: Warna merah, ukuran L">
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="form-group mb-3 mt-2">
                                <label>Metode Pembayaran <span class="text-danger">*</span></label>

                                <div class="custom-control custom-radio">
                                    <input type="radio" id="cod" name="payment_method" class="custom-control-input" value="cod" checked>
                                    <label class="custom-control-label" for="cod">
                                        COD (Bayar di Tempat)
                                    </label>
                                </div>

                                <div class="custom-control custom-radio">
                                    <input type="radio" id="transfer" name="payment_method" class="custom-control-input" value="transfer">
                                    <label class="custom-control-label" for="transfer">
                                        Transfer Bank
                                    </label>
                                </div>
                            </div>

                            

                            
                        </div>
                    </div>

                    <!-- Kolom kanan: ringkasan pesanan + harga + tombol -->
                    <div>
                        <!-- Ringkasan Pesanan -->
                        <div class="section-card">
                            <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Ringkasan Pesanan</div>
                            <div id="order-items">
                                <!-- Skeleton -->
                                <div class="skeleton mb-2" style="height:50px;"></div>
                                <div class="skeleton mb-2" style="height:50px; opacity:0.6;"></div>
                            </div>
                        </div>

                        <!-- Rincian Harga -->
                        <div class="section-card" id="summary-section" style="display:none;">
                            <div class="section-title"><i class="fas fa-receipt mr-1"></i> Rincian Harga</div>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Ongkos Kirim</span>
                                <span id="shipping-cost">Rp 0</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Pembayaran</span>
                                <span id="summary-total">Rp 0</span>
                            </div>
                        </div>

                        <!-- Tombol Checkout -->
                        <div id="checkout-btn-wrapper" style="display:none;" class="mb-4">
                            <button class="btn-checkout-final" id="btn-complete">
                                <i class="fas fa-lock mr-1"></i> Buat Pesanan
                            </button>
                        </div>
                    </div>

                </div><!-- /checkout-grid -->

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
<script type="text/javascript">

// LOAD PROVINSI
function loadProvinces() {
    $.get('/api/provinces', function(data){
        let html = '<option value="">Pilih Provinsi</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#province').html(html);
    }).fail(function(){
        alert('Gagal load provinsi');
    });
}

// LOAD KOTA
$('#province').on('change', function(){
    let id = $(this).val();

    $.get('/api/cities/' + id, function(data){
        let html = '<option value="">Pilih Kota</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#city').html(html);
    });
});

// LOAD KECAMATAN
$('#city').on('change', function(){
    let id = $(this).val();

    $.get('/api/districts/' + id, function(data){
        let html = '<option value="">Pilih Kecamatan</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#district').html(html);
    });
});

// LOAD KELURAHAN
$('#district').on('change', function(){
    let id = $(this).val();

    $.get('/api/villages/' + id, function(data){
        let html = '<option value="">Pilih Kelurahan</option>';
        data.forEach(item => {
            html += `<option value="${item.id}">${item.name}</option>`;
        });
        $('#village').html(html);
    });
});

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
// LOAD CART UNTUK DITAMPILKAN DI CHECKOUT
// ══════════════════════════════════════════════
function loadOrderSummary() {
    $.ajax({
        url    : "{{ url('endpoint/cart/list') }}",
        type   : 'GET',
        headers: { 'X-Guest-Token': getGuestToken() },
        success: function (res) {

            if (!res.data || res.data.length === 0) {
                $('#order-items').html(`
                    <div class="empty-box">
                        <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="empty">
                        <p>Keranjang kosong, tambahkan produk dulu</p>
                        <a href="{{ url('marketplace') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-store"></i> Belanja Sekarang
                        </a>
                    </div>
                `);
                return;
            }

            // Render item
            let html = '';
            res.data.forEach(function (item) {
                html += `
                <div class="order-item">
                    <img src="${item.cover}" alt="${item.name}">
                    <div style="flex:1; min-width:0;">
                        <p class="item-name">${item.name}</p>
                        <p class="item-qty">${item.quantity} x Rp ${formatRupiah(item.final_price)}</p>
                    </div>
                    <span class="item-price">Rp ${formatRupiah(item.subtotal)}</span>
                </div>
                `;
            });
            $('#order-items').html(html);

            // Update summary
            $('#summary-subtotal').text('Rp ' + formatRupiah(res.total));
            $('#summary-total').text('Rp ' + formatRupiah(res.total));
            
            let ongkir = 15000;
            $('#shipping-cost').text('Rp ' + formatRupiah(ongkir));
            $('#summary-total').text('Rp ' + formatRupiah(res.total + ongkir));

            // Tampilkan semua section
            $('#summary-section').show();
            $('#checkout-btn-wrapper').show();
        },
        error: function () {
            $('#order-items').html(`
                <p class="text-danger text-center">Gagal memuat data. Coba refresh halaman.</p>
            `);
        }
    });
}

$(document).ready(function () {
    
    loadOrderSummary();
    loadProvinces();
    // ══════════════════════════════════════════════
    // TOMBOL BUAT PESANAN
    // ══════════════════════════════════════════════
    $('#btn-complete').on('click', function () {

        const name    = $('#customer_name').val().trim();
        const phone   = $('#customer_phone').val().trim();
        const address = $('#customer_address').val().trim();
        const notes   = $('#notes').val().trim();
        let valid     = true;

        // Validasi
        if (!name) {
            $('#err_name').removeClass('d-none'); valid = false;
        } else {
            $('#err_name').addClass('d-none');
        }

        if (!phone) {
            $('#err_phone').removeClass('d-none'); valid = false;
        } else {
            $('#err_phone').addClass('d-none');
        }

        if (!address) {
            $('#err_address').removeClass('d-none'); valid = false;
        } else {
            $('#err_address').addClass('d-none');
        }

        if (!valid) {
            Swal.fire({
                icon             : 'warning',
                title            : 'Lengkapi Data',
                text             : 'Mohon isi semua field yang wajib diisi.',
                confirmButtonColor: '#007bff',
            });
            return;
        }

        // Konfirmasi sebelum order
        Swal.fire({
            icon             : 'question',
            title            : 'Konfirmasi Pesanan',
            html             : `Pesanan akan dikirim ke:<br><strong>${address}</strong><br><br>Lanjutkan?`,
            showCancelButton : true,
            confirmButtonText: 'Ya, Pesan Sekarang',
            cancelButtonText : 'Cek Lagi',
            confirmButtonColor: '#007bff',
        }).then(function (result) {
            if (!result.isConfirmed) return;

            const btn = $('#btn-complete');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

            $.ajax({
                url    : "{{ url('endpoint/checkout/process') }}",
                type   : 'POST',
                headers: {
                    'X-Guest-Token': getGuestToken(),
                    'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                },
                data: {
                    customer_name    : name,
                    customer_phone   : phone,
                    customer_address : address,
                    notes            : notes,
                    province   : $('#province').val(),
                    city       : $('#city').val(),
                    district   : $('#district').val(),
                    village    : $('#village').val(),
                    postal_code: $('#postal_code').val(),
                    courier    : $('#courier').val(),
                },
                success: function (res) {
                    if (res.success) {
                        Swal.fire({
                            icon             : 'success',
                            title            : 'Pesanan Berhasil! 🎉',
                            html             : `
                                Kode pesanan Anda:<br>
                                <strong style="font-size:1.4rem; color:#007bff; letter-spacing:1px;">
                                    ${res.order_code}
                                </strong><br>
                                <small style="color:#888;">Simpan kode ini untuk melacak pesanan</small>
                            `,
                            confirmButtonText : 'Lihat Detail Pesanan',
                            confirmButtonColor: '#007bff',
                            allowOutsideClick : false,
                        }).then(function () {
                            window.location.href = "{{ url('marketplace/order-success') }}/" + res.order_code;
                        });
                    }
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-lock mr-1"></i> Buat Pesanan');

                    let msg = 'Terjadi kesalahan, coba lagi.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon             : 'error',
                        title            : 'Gagal!',
                        text             : msg,
                        confirmButtonColor: '#007bff',
                    });
                }
            });
        });
    });

});
</script>
</body>
</html>
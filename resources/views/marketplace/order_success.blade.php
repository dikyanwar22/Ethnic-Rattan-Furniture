<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; padding-bottom: 30px; }

        /* ── Mobile: wrapper terpusat ── */
        .success-wrapper {
            max-width: 480px;
            margin: 30px auto;
            padding: 0 16px;
        }

        /* ── Header sukses ── */
        .success-header {
            text-align: center;
            padding: 30px 20px 20px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            margin-bottom: 12px;
        }
        .success-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 16px rgba(40,167,69,0.3);
        }
        .success-icon i { font-size: 36px; color: #fff; }
        .success-title { font-size: 20px; font-weight: 700; color: #222; margin-bottom: 6px; }
        .success-subtitle { font-size: 13px; color: #888; margin: 0; }

        /* ── Order code ── */
        .order-code-box {
            background: #f0f8ff;
            border: 1.5px dashed #007bff;
            border-radius: 10px;
            padding: 12px 16px;
            text-align: center;
            margin-top: 16px;
        }
        .order-code-label { font-size: 11px; color: #888; margin: 0 0 4px; }
        .order-code-value { font-size: 20px; font-weight: 800; color: #007bff; letter-spacing: 1.5px; }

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

        /* ── Info row ── */
        .info-row {
            display: flex; justify-content: space-between;
            font-size: 13px; margin-bottom: 8px; color: #444;
        }
        .info-row .label { color: #888; }
        .info-row .value { font-weight: 600; text-align: right; max-width: 60%; }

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

        /* ── Total ── */
        .total-row {
            display: flex; justify-content: space-between;
            font-size: 15px; font-weight: 700; color: #222;
            border-top: 1px solid #eee; padding-top: 10px; margin-top: 6px;
        }

        /* ── Status badge ── */
        .status-badge {
            display: inline-block; padding: 4px 12px; border-radius: 20px;
            font-size: 12px; font-weight: 700; background: #fff3cd; color: #856404;
        }

        /* ── Buttons ── */
        .btn-home {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff; border: none; border-radius: 12px; padding: 13px;
            font-size: 14px; font-weight: 700; width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
            display: block; text-align: center; text-decoration: none;
        }
        .btn-home:hover { opacity: 0.9; color: #fff; text-decoration: none; }
        .btn-belanja {
            border: 1.5px solid #007bff; color: #007bff; border-radius: 12px;
            padding: 12px; font-size: 14px; font-weight: 600;
            width: 100%; background: #fff; margin-top: 8px;
            display: block; text-align: center; text-decoration: none;
        }
        .btn-belanja:hover { background: #f0f8ff; text-decoration: none; }

        /* ══════════════════════════════════
           DESKTOP (≥992px) — tanpa sidebar
        ══════════════════════════════════ */
        @media (min-width: 992px) {
            body { padding-bottom: 0; }

            /* Top bar biru */
            .desktop-topbar {
                background: #007bff;
                padding: 14px 24px;
                display: flex;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 100;
                box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            }
            .desktop-topbar .brand {
                color: #fff; font-size: 18px; font-weight: 700; text-decoration: none;
            }
            .desktop-topbar .brand i { margin-right: 8px; }

            /* Wrapper konten di tengah */
            .desktop-center {
                padding: 40px 24px;
                display: flex;
                justify-content: center;
            }

            /* Grid utama max 860px */
            .success-grid {
                width: 100%;
                max-width: 860px;
            }

            /* Dua kartu sejajar */
            .cards-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                margin-bottom: 20px;
            }
            .cards-row .section-card { margin-bottom: 0; }

            /* Tombol berdampingan */
            .action-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .action-row .btn-belanja { margin-top: 0; }
        }
    </style>
</head>
<body>

    <!-- Top Bar (desktop only) -->
    <div class="desktop-topbar d-none d-lg-flex">
        <a href="{{ url('/') }}" class="brand">
            <i class="fas fa-shopping-bag"></i> Marketplace
        </a>
    </div>

    <!-- ══════════════════
         MOBILE (< 992px)
    ══════════════════ -->
    <div class="success-wrapper d-lg-none">

        <div class="success-header">
            <div class="success-icon"><i class="fas fa-check"></i></div>
            <p class="success-title">Pesanan Berhasil! 🎉</p>
            <p class="success-subtitle">Terima kasih, pesanan kamu sedang kami proses</p>
            <div class="order-code-box">
                <p class="order-code-label">Kode Pesanan</p>
                <div class="order-code-value">{{ $order_code }}</div>
                <small style="color:#888; font-size:11px;">Simpan kode ini untuk melacak pesanan</small>
            </div>
        </div>

        @if($order)
        <div class="section-card">
            <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
            <div class="info-row"><span class="label">Nama</span><span class="value">{{ $order->customer_name }}</span></div>
            <div class="info-row"><span class="label">No. HP</span><span class="value">{{ $order->customer_phone }}</span></div>
            <div class="info-row"><span class="label">Alamat</span><span class="value">{{ $order->customer_address }}</span></div>
            @if($order->notes)
            <div class="info-row"><span class="label">Catatan</span><span class="value">{{ $order->notes }}</span></div>
            @endif
            <div class="info-row">
                <span class="label">Status</span>
                <span class="value"><span class="status-badge">⏳ Menunggu Konfirmasi</span></span>
            </div>
        </div>
        @endif

        @if($items && count($items) > 0)
        <div class="section-card">
            <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>
            
            @foreach($items as $item)
<div class="order-item">
    <img src="{{ $item->product_cover ?: 'https://placehold.co/50x50?text=No+Img' }}" alt="{{ $item->product_name }}">
    <div style="flex:1; min-width:0;">
        <p class="item-name">{{ $item->product_name }}</p>

        {{-- ── Badge Varian ── --}}
        @if($item->size || $item->warna || $item->style)
        <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 3px 0 4px;">
            @if($item->size)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-ruler-horizontal" style="font-size:9px;"></i> {{ $item->size }}
            </span>
            @endif
            @if($item->warna)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-palette" style="font-size:9px;"></i> {{ $item->warna }}
            </span>
            @endif
            @if($item->style)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-tag" style="font-size:9px;"></i> {{ $item->style }}
            </span>
            @endif
        </div>
        @endif

        <p class="item-qty">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
    </div>
    <span class="item-price">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
</div>
@endforeach

@if($order)
<div style="margin-top:10px; border-top:1px solid #eee; padding-top:10px;">
    <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:6px;">
        <span>Subtotal Produk</span>
        <span>Rp {{ number_format($order->total_price - $order->shipping_cost, 0, ',', '.') }}</span>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:6px;">
        <span>Ongkos Kirim <small style="color:#aaa;">({{ $order->courier }} - {{ $order->courier_service }})</small></span>
        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
    </div>
    <div class="total-row">
        <span>Total Pembayaran</span>
        <span style="color:#007bff;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>
</div>
@endif

        </div>
        @endif

        <a href="{{ url('/') }}" class="btn-home"><i class="fas fa-home mr-1"></i> Kembali ke Beranda</a>
        <a href="{{ url('/') }}" class="btn-belanja mt-2"><i class="fas fa-store mr-1"></i> Belanja Lagi</a>

    </div>

    <!-- ══════════════════
         DESKTOP (≥ 992px)
    ══════════════════ -->
    <div class="desktop-center d-none d-lg-flex">
        <div class="success-grid">

            <!-- Header sukses (full width) -->
            <div class="success-header mb-4">
                <div class="success-icon"><i class="fas fa-check"></i></div>
                <p class="success-title">Pesanan Berhasil! 🎉</p>
                <p class="success-subtitle">Terima kasih, pesanan kamu sedang kami proses</p>
                <div class="order-code-box">
                    <p class="order-code-label">Kode Pesanan</p>
                    <div class="order-code-value">{{ $order_code }}</div>
                    <small style="color:#888; font-size:11px;">Simpan kode ini untuk melacak pesanan</small>
                </div>
            </div>

            <!-- Dua kartu sejajar -->
            <div class="cards-row">

                @if($order)
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>
                    <div class="info-row"><span class="label">Nama</span><span class="value">{{ $order->customer_name }}</span></div>
                    <div class="info-row"><span class="label">No. HP</span><span class="value">{{ $order->customer_phone }}</span></div>
                    <div class="info-row"><span class="label">Alamat</span><span class="value">{{ $order->customer_address }}</span></div>
                    @if($order->notes)
                    <div class="info-row"><span class="label">Catatan</span><span class="value">{{ $order->notes }}</span></div>
                    @endif
                    <div class="info-row">
                        <span class="label">Status</span>
                        <span class="value"><span class="status-badge">⏳ Menunggu Konfirmasi</span></span>
                    </div>
                </div>
                @endif

                @if($items && count($items) > 0)
                <div class="section-card">
                    <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>

                    @foreach($items as $item)
<div class="order-item">
    <img src="{{ $item->product_cover ?: 'https://placehold.co/50x50?text=No+Img' }}" alt="{{ $item->product_name }}">
    <div style="flex:1; min-width:0;">
        <p class="item-name">{{ $item->product_name }}</p>

        {{-- ── Badge Varian ── --}}
        @if($item->size || $item->warna || $item->style)
        <div style="display:flex; flex-wrap:wrap; gap:4px; margin: 3px 0 4px;">
            @if($item->size)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-ruler-horizontal" style="font-size:9px;"></i> {{ $item->size }}
            </span>
            @endif
            @if($item->warna)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-palette" style="font-size:9px;"></i> {{ $item->warna }}
            </span>
            @endif
            @if($item->style)
            <span style="background:#f0f5ff; color:#007bff; font-size:10px; font-weight:600;
                         padding:2px 7px; border-radius:20px; border:1px solid #d0e3ff;
                         display:inline-flex; align-items:center; gap:3px;">
                <i class="fas fa-tag" style="font-size:9px;"></i> {{ $item->style }}
            </span>
            @endif
        </div>
        @endif

        <p class="item-qty">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
    </div>
    <span class="item-price">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
</div>
@endforeach

@if($order)
<div style="margin-top:10px; border-top:1px solid #eee; padding-top:10px;">
    <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:6px;">
        <span>Subtotal Produk</span>
        <span>Rp {{ number_format($order->total_price - $order->shipping_cost, 0, ',', '.') }}</span>
    </div>
    <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:6px;">
        <span>Ongkos Kirim <small style="color:#aaa;">({{ $order->courier }} - {{ $order->courier_service }})</small></span>
        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
    </div>
    <div class="total-row">
        <span>Total Pembayaran</span>
        <span style="color:#007bff;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>
</div>
@endif

                </div>
                @endif

            </div><!-- /cards-row -->

            <!-- Tombol berdampingan -->
            <div class="action-row">
                <a href="{{ url('/') }}" class="btn-home"><i class="fas fa-home mr-1"></i> Kembali ke Beranda</a>
                <a href="{{ url('/') }}" class="btn-belanja"><i class="fas fa-store mr-1"></i> Belanja Lagi</a>
            </div>

        </div>
    </div>

</body>
</html>
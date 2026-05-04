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

        .success-wrapper {
            max-width: 480px;
            margin: 30px auto;
            padding: 0 16px;
        }

        /* Header sukses */
        .success-header {
            text-align: center;
            padding: 30px 20px 20px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            margin-bottom: 12px;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 16px rgba(40,167,69,0.3);
        }
        .success-icon i { font-size: 36px; color: #fff; }
        .success-title { font-size: 20px; font-weight: 700; color: #222; margin-bottom: 6px; }
        .success-subtitle { font-size: 13px; color: #888; margin: 0; }

        /* Order code */
        .order-code-box {
            background: #f0f8ff;
            border: 1.5px dashed #007bff;
            border-radius: 10px;
            padding: 12px 16px;
            text-align: center;
            margin-top: 16px;
        }
        .order-code-label { font-size: 11px; color: #888; margin: 0 0 4px; }
        .order-code-value {
            font-size: 20px;
            font-weight: 800;
            color: #007bff;
            letter-spacing: 1.5px;
        }

        /* Section card */
        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        /* Info row */
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 8px;
            color: #444;
        }
        .info-row .label { color: #888; }
        .info-row .value { font-weight: 600; text-align: right; max-width: 60%; }

        /* Order item */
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

        /* Total */
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            font-weight: 700;
            color: #222;
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 6px;
        }

        /* Status badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            background: #fff3cd;
            color: #856404;
        }

        /* Buttons */
        .btn-home {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        .btn-home:hover { opacity: 0.9; color: #fff; }
        .btn-belanja {
            border: 1.5px solid #007bff;
            color: #007bff;
            border-radius: 12px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
            background: #fff;
            margin-top: 8px;
        }
        .btn-belanja:hover { background: #f0f8ff; }
    </style>
</head>
<body>

<div class="success-wrapper">

    {{-- ── Header Sukses ── --}}
    <div class="success-header">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <p class="success-title">Pesanan Berhasil! 🎉</p>
        <p class="success-subtitle">Terima kasih, pesanan kamu sedang kami proses</p>

        <div class="order-code-box">
            <p class="order-code-label">Kode Pesanan</p>
            <div class="order-code-value">{{ $order_code }}</div>
            <small style="color:#888; font-size:11px;">Simpan kode ini untuk melacak pesanan</small>
        </div>
    </div>

    {{-- ── Info Pengiriman ── --}}
    @if($order)
    <div class="section-card">
        <div class="section-title"><i class="fas fa-map-marker-alt mr-1"></i> Info Pengiriman</div>

        <div class="info-row">
            <span class="label">Nama</span>
            <span class="value">{{ $order->customer_name }}</span>
        </div>
        <div class="info-row">
            <span class="label">No. HP</span>
            <span class="value">{{ $order->customer_phone }}</span>
        </div>
        <div class="info-row">
            <span class="label">Alamat</span>
            <span class="value">{{ $order->customer_address }}</span>
        </div>
        @if($order->notes)
        <div class="info-row">
            <span class="label">Catatan</span>
            <span class="value">{{ $order->notes }}</span>
        </div>
        @endif
        <div class="info-row">
            <span class="label">Status</span>
            <span class="value">
                <span class="status-badge">⏳ Menunggu Konfirmasi</span>
            </span>
        </div>
    </div>
    @endif

    {{-- ── Daftar Item ── --}}
    @if($items && count($items) > 0)
    <div class="section-card">
        <div class="section-title"><i class="fas fa-shopping-bag mr-1"></i> Produk Dipesan</div>

        @foreach($items as $item)
        <div class="order-item">
            @if($item->product_cover)
                <img src="{{ $item->product_cover }}" alt="{{ $item->product_name }}">
            @else
                <img src="https://placehold.co/50x50?text=No+Img" alt="no image">
            @endif
            <div style="flex:1; min-width:0;">
                <p class="item-name">{{ $item->product_name }}</p>
                <p class="item-qty">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
            </div>
            <span class="item-price">
                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
            </span>
        </div>
        @endforeach

        @if($order)
        <div class="total-row">
            <span>Total Pembayaran</span>
            <span style="color:#007bff;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
        @endif
    </div>
    @endif

    {{-- ── Tombol Aksi ── --}}
    <a href="{{ url('/') }}" class="btn-home d-block text-center text-decoration-none">
        <i class="fas fa-home mr-1"></i> Kembali ke Beranda
    </a>
    <a href="{{ url('/') }}" class="btn-belanja d-block text-center text-decoration-none mt-2">
        <i class="fas fa-store mr-1"></i> Belanja Lagi
    </a>

</div>

</body>
</html>
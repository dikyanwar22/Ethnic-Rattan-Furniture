<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Resi {{ $order->order_code }}</title>
    <style>
        /*
         * ── DomPDF page setup ──
         * Ukuran kertas disesuaikan dengan lebar struk (80mm ≈ 226px).
         * Tinggi 'auto' tidak didukung DomPDF; gunakan ukuran besar lalu
         * konten akan berhenti sendiri. Margin 0 agar tidak ada whitespace.
         * Untuk center: wrapper pakai margin: auto dengan lebar tetap.
         */
        @page {
            /* 80mm x 200mm — cukup untuk 1 struk, tidak meluber ke hal.2 */
            size: 80mm 200mm;
            margin: 0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #000;
            background: #fff;
            width: 80mm;          /* sama dengan @page size width */
        }

        /* Wrapper utama di-center dalam page */
        .page-center {
            width: 72mm;          /* 80mm dikurangi margin kiri-kanan 4mm */
            margin: 0 auto;
        }

        /* ══ HEADER ══ */
        .header {
            background: #e8360a;
            color: #fff;
            text-align: center;
            padding: 7px 0;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* ══ WRAPPER UTAMA ══ */
        .body-wrap {
            border: 1px solid #ccc;
            border-radius: 3px;
            overflow: hidden;
        }

        /* ══ ROW TOKO ══ */
        .shop-row {
            padding: 5px 7px;
            border-bottom: 1px dashed #ccc;
            overflow: hidden;
        }
        .shop-label {
            float: left;
            background: #e8360a;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .shop-name {
            float: left;
            margin-left: 5px;
            font-size: 12px;
            font-weight: bold;
            color: #e8360a;
            line-height: 18px;
        }
        .shop-sub {
            float: right;
            font-size: 8px;
            color: #888;
            line-height: 18px;
        }

        /* ══ KODE PESANAN ══ */
        .order-code-box {
            text-align: center;
            padding: 5px 4px;
            border-bottom: 1px dashed #ccc;
            font-weight: bold;
            font-size: 11px;
        }

        /* ══ BARCODE ══ */
        .barcode-wrap {
            text-align: center;
            padding: 7px 6px 4px;
            border-bottom: 1px dashed #ccc;
            background: #fff;
        }
        .bar-container {
            display: block;
            text-align: center;
            height: 44px;
            overflow: hidden;
            margin-bottom: 3px;
        }
        .bar {
            display: inline-block;
            background: #000;
            vertical-align: bottom;
            margin-right: 1px;
        }
        .barcode-text {
            font-size: 8px;
            color: #444;
            letter-spacing: 1px;
        }

        /* ══ INFO PENERIMA / PENGIRIM ══
           Pakai width% + float agar DomPDF tidak overlap
        ══ */
        .info-section {
            padding: 6px 7px;
            border-bottom: 1px dashed #ccc;
            overflow: hidden;
        }
        .info-col-left {
            float: left;
            width: 50%;
            padding-right: 5px;
        }
        .info-col-right {
            float: left;
            width: 50%;
            padding-left: 5px;
            border-left: 1px solid #ddd;
        }
        .info-label {
            font-size: 7px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .info-name {
            font-size: 10px;
            font-weight: bold;
            word-break: break-word;
        }
        .info-sub {
            font-size: 8px;
            color: #444;
            margin-top: 2px;
            word-break: break-word;
        }
        /* ══ TAG PENANDA LOKASI ══ */
        .location-tag {
            display: inline-block;
            background: #fff;
            border: 1.5px solid #e8360a;
            color: #e8360a;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 3px;
        }
        .clearfix { clear: both; }

        /* ══ KOTA ══ */
        .city-wrap {
            margin: 5px 6px;
            border: 1px solid #ccc;
            border-radius: 2px;
            overflow: hidden;
        }
        .city-left {
            float: left;
            width: 50%;
            text-align: center;
            padding: 5px 3px;
            font-size: 9px;
            font-weight: bold;
            border-right: 1px solid #ccc;
        }
        .city-right {
            float: left;
            width: 50%;
            text-align: center;
            padding: 5px 3px;
            font-size: 9px;
            font-weight: bold;
        }

        /* ══ DETAIL SECTION ══ */
        .detail-section {
            padding: 6px 7px;
            border-top: 1px dashed #ccc;
        }
        .detail-row {
            margin-bottom: 3px;
            font-size: 9px;
            overflow: hidden;
        }
        .detail-row .dlabel {
            float: left;
            width: 38%;
            font-weight: bold;
            color: #333;
        }
        .detail-row .dvalue {
            float: left;
            width: 62%;
            word-break: break-word;
        }

        /* ══ TABEL PRODUK ══ */
        .products-section {
            margin: 4px 4px 0;
            border: 1px solid #ccc;
            border-radius: 2px;
        }
        .products-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        .products-section thead tr {
            background: #f2f2f2;
            border-bottom: 1px solid #ccc;
        }
        .products-section thead th {
            padding: 3px 4px;
            text-align: left;
        }
        .products-section tbody td {
            padding: 3px 4px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }
        .products-section tbody tr:last-child td {
            border-bottom: none;
        }

        /* ══ TOTAL ══ */
        .total-box {
            margin: 4px 4px;
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: 2px;
            padding: 5px 6px;
        }
        .total-row {
            overflow: hidden;
            margin-bottom: 2px;
            font-size: 9px;
        }
        .total-row .tl { float: left;  color: #555; }
        .total-row .tv { float: right; font-weight: bold; }
        .total-row.grand {
            border-top: 1px solid #ccc;
            padding-top: 3px;
            margin-top: 3px;
        }
        .total-row.grand .tl { font-weight: bold; color: #000; }
        .total-row.grand .tv { color: #e8360a; }

        /* ══ BARCODE BAWAH ══ */
        .barcode-bottom-wrap {
            border-top: 1px dashed #ccc;
            padding: 4px 6px;
            overflow: hidden;
        }
        .barcode-bottom-left {
            float: left;
            width: 55%;
        }
        .barcode-bottom-right {
            float: right;
            width: 42%;
            text-align: right;
            padding-top: 3px;
        }
        .bar-sm {
            display: inline-block;
            background: #000;
            vertical-align: bottom;
            margin-right: 1px;
        }

        /* ══ FOOTER ══ */
        .footer-note {
            padding: 4px 7px;
            font-size: 7.5px;
            color: #777;
            border-top: 1px dashed #ccc;
        }
    </style>
</head>
<body>

{{-- ── Wrapper Center ── --}}
<div class="page-center">

{{-- ── Header ── --}}
<div class="header">RESI PENGIRIMAN</div>

<div class="body-wrap">

    {{-- ── Nama Toko ── --}}
    <div class="shop-row">
        <span class="shop-label">Toko</span>
        <span class="shop-name">{{ $myshop->nama_toko }}</span>
        <span class="shop-sub">Marketplace</span>
        <div class="clearfix"></div>
    </div>

    {{-- ── Kode Pesanan ── --}}
    <div class="order-code-box">
        No. Pesanan: {{ $order->order_code }}
    </div>

    {{-- ── Barcode ── --}}
    <div class="barcode-wrap">
        @php
            $bars = [];
            $seed = crc32($order->order_code);
            srand($seed);
            for ($i = 0; $i < 55; $i++) {
                $bars[] = [
                    'w' => rand(1, 3),
                    'h' => rand(24, 42),
                ];
            }
        @endphp
        <div class="bar-container">
            @foreach($bars as $bar)
                <span class="bar" style="width:{{ $bar['w'] }}px; height:{{ $bar['h'] }}px;"></span>
            @endforeach
        </div>
        <div class="barcode-text">{{ $order->order_code }}</div>
    </div>

    {{-- ── Info Penerima & Pengirim ── --}}
    <div class="info-section">
        <div class="info-col-left">
            <div class="info-label">Penerima : {{ $order->customer_name }}</div>
            @if(isset($order->location_type) && $order->location_type)
                <div class="location-tag">{{ $order->location_type }}</div>
            @endif
            <div class="info-sub">No HP : {{ $order->customer_phone }}</div>
            <div class="info-sub">{{ $order->customer_address }}</div>
        </div>
        <div class="info-col-right">
            <div class="info-label">Pengirim</div>
            <div class="info-name">{{ $myshop->nama_toko }}</div>
            <div class="info-sub">{{ $myshop->alamat }}</div>
        </div>
        <div class="clearfix"></div>
    </div>

    {{-- ── Kota ── --}}
    <div class="city-wrap">
        <div class="city-left">TUJUAN</div>
        <div class="city-right">PENGIRIM</div>
        <div class="clearfix"></div>
    </div>

    {{-- ── Detail Paket ── --}}
    <div class="detail-section">
        <div class="detail-row">
            <span class="dlabel">Pembayaran :</span>
            <span class="dvalue"><b>Lunas</b></span>
            <div class="clearfix"></div>
        </div>
        <div class="detail-row">
            <span class="dlabel">Tgl. Order :</span>
            <span class="dvalue">{{ date('d-m-Y', strtotime($order->created_at)) }}</span>
            <div class="clearfix"></div>
        </div>
        @if($order->notes)
        <div class="detail-row">
            <span class="dlabel">Catatan :</span>
            <span class="dvalue">{{ $order->notes }}</span>
            <div class="clearfix"></div>
        </div>
        @endif
    </div>

    {{-- ── Produk ── --}}
    <div class="products-section">
        <table>
            <thead>
                <tr>
                    <th width="7%">#</th>
                    <th>Nama Produk</th>
                    <th width="16%" style="text-align:center;">Qty</th>
                    <th width="30%" style="text-align:right;">Harga</th>
                </tr>
            </thead>
            <tbody>
            @foreach($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        {{ $item->product_name }}
                        @if($item->size || $item->warna || $item->style)
                        <br>
                        @if($item->size)
                        <span style="font-size:7px; color:#007bff; background:#f0f5ff; border:1px solid #d0e3ff; border-radius:3px; padding:1px 4px;">
                            {{ $item->size }}
                        </span>
                        @endif
                        @if($item->warna)
                        <span style="font-size:7px; color:#007bff; background:#f0f5ff; border:1px solid #d0e3ff; border-radius:3px; padding:1px 4px;">
                            {{ $item->warna }}
                        </span>
                        @endif
                        @if($item->style)
                        <span style="font-size:7px; color:#007bff; background:#f0f5ff; border:1px solid #d0e3ff; border-radius:3px; padding:1px 4px;">
                            {{ $item->style }}
                        </span>
                        @endif
                        @endif
                    </td>
                    <td style="text-align:center;">{{ $item->quantity }}</td>
                    <td style="text-align:right;">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ── Total ── --}}
    @php
        $subtotal = $items->sum(fn($i) => $i->price * $i->quantity);
        $ongkir   = $order->shipping_cost ?? 0;
        $total    = $order->total_price;
    @endphp
    <div class="total-box">
        <div class="total-row">
            <span class="tl">Subtotal Produk</span>
            <span class="tv">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            <div class="clearfix"></div>
        </div>
        <div class="total-row">
            <span class="tl">Ongkos Kirim</span>
            <span class="tv">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
            <div class="clearfix"></div>
        </div>
        <div class="total-row grand">
            <span class="tl">Total Bayar</span>
            <span class="tv">Rp {{ number_format($total, 0, ',', '.') }}</span>
            <div class="clearfix"></div>
        </div>
    </div>

    {{-- ── Barcode Bawah ── --}}
    <div class="barcode-bottom-wrap">
        <div class="barcode-bottom-left">
            <div style="height:22px; overflow:hidden;">
                @foreach(array_slice($bars, 0, 30) as $bar)
                    <span class="bar-sm" style="width:{{ $bar['w'] }}px; height:{{ round($bar['h'] * 0.5) }}px;"></span>
                @endforeach
            </div>
        </div>
        <div class="barcode-bottom-right">
            <div style="font-size:7px; color:#777;">No. Pesanan:</div>
            <div style="font-size:7px; font-weight:bold;">{{ $order->order_code }}</div>
        </div>
        <div class="clearfix"></div>
    </div>

    {{-- ── Footer ── --}}
    <div class="footer-note">
        ID: {{ $order->order_code }} &nbsp;&mdash;&nbsp; Dicetak: {{ date('d/m/Y H:i') }}
    </div>

</div>{{-- end body-wrap --}}

</div>{{-- end page-center --}}

</body>
</html>
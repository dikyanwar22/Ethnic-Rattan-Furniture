<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Resi {{ $order->order_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #000;
            background: #fff;
            width: 226px;
        }

        /* ── Header ── */
        .header {
            background: #e8360a;
            color: #fff;
            text-align: center;
            padding: 6px 0;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .sub-header {
            border: 1px solid #ccc;
            margin: 4px;
            border-radius: 4px;
            overflow: hidden;
        }

        .shop-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 6px;
            border-bottom: 1px dashed #ccc;
        }

        .shop-name {
            font-size: 12px;
            font-weight: bold;
            color: #e8360a;
        }

        /* ── Order Code ── */
        .order-code-box {
            text-align: center;
            padding: 4px;
            border-bottom: 1px dashed #ccc;
            font-weight: bold;
            font-size: 11px;
        }

        /* ── Barcode simulasi ── */
        .barcode-wrap {
            text-align: center;
            padding: 6px 4px 2px;
            border-bottom: 1px dashed #ccc;
        }

        .barcode {
            font-family: 'Libre Barcode 128', monospace;
            font-size: 36px;
            letter-spacing: 0;
            line-height: 1;
            display: block;
        }

        .barcode-text {
            font-size: 8px;
            color: #555;
            margin-top: 1px;
        }

        /* ── Info Pengirim & Penerima ── */
        .info-section {
            padding: 5px 6px;
            border-bottom: 1px dashed #ccc;
        }

        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 4px;
        }

        .info-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 4px;
        }

        .info-col:last-child {
            padding-right: 0;
            padding-left: 4px;
            border-left: 1px solid #eee;
        }

        .info-label {
            font-size: 8px;
            color: #666;
            margin-bottom: 1px;
        }

        .info-value {
            font-size: 9px;
            font-weight: bold;
            word-break: break-word;
        }

        .info-sub {
            font-size: 8px;
            color: #444;
            margin-top: 1px;
        }

        /* ── Kota ── */
        .city-row {
            display: table;
            width: 100%;
        }

        .city-cell {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 4px;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #ccc;
        }

        .city-cell:first-child {
            border-right: none;
        }

        .city-wrapper {
            margin: 4px;
        }

        /* ── Detail paket ── */
        .detail-section {
            padding: 5px 6px;
            border-top: 1px dashed #ccc;
        }

        .detail-row {
            margin-bottom: 3px;
            font-size: 9px;
        }

        .detail-row b {
            display: inline-block;
            width: 70px;
        }

        /* ── Barcode bawah ── */
        .barcode-bottom {
            display: table;
            width: 100%;
            padding: 4px 6px;
            border-top: 1px dashed #ccc;
        }

        .barcode-bottom-left {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
        }

        .barcode-bottom-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 40%;
        }

        .barcode-sm {
            font-size: 9px;
            color: #555;
        }

        /* ── Produk ── */
        .products-section {
            margin: 4px;
            border: 1px solid #ccc;
            border-radius: 2px;
        }

        .products-section table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        .products-section thead tr {
            background: #f0f0f0;
            border-bottom: 1px solid #ccc;
        }

        .products-section thead th {
            padding: 3px 4px;
            text-align: left;
        }

        .products-section tbody td {
            padding: 2px 4px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .products-section tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Footer ── */
        .footer-note {
            padding: 3px 6px;
            font-size: 8px;
            color: #555;
            border-top: 1px dashed #ccc;
        }

        /* ── Total ── */
        .total-box {
            margin: 0 4px 4px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 2px;
            padding: 4px 6px;
        }

        .total-row-item {
            display: table;
            width: 100%;
            font-size: 9px;
            margin-bottom: 1px;
        }

        .total-row-item .tlabel {
            display: table-cell;
            width: 60%;
            color: #555;
        }

        .total-row-item .tvalue {
            display: table-cell;
            text-align: right;
            font-weight: bold;
        }

        .total-row-item.grand {
            border-top: 1px solid #ccc;
            padding-top: 3px;
            margin-top: 3px;
            font-weight: bold;
            color: #000;
        }

        /* ── Divider ── */
        .divider {
            border: none;
            border-top: 1px dashed #ccc;
            margin: 0 4px;
        }

        /* ── Simulasi barcode dengan CSS ── */
        .bar-container {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            height: 40px;
            gap: 1px;
            padding: 0 6px;
        }

        .bar {
            background: #000;
            display: inline-block;
        }
    </style>
</head>
<body>

    {{-- ── Header ── --}}
    <div class="header">RESI PENGIRIMAN</div>

    {{-- ── Sub Header ── --}}
    <div class="sub-header">

        {{-- Logo & Nama Toko --}}
        <div class="shop-row">
            <div>
                <span style="background:#e8360a; color:#fff; padding:2px 6px; border-radius:3px; font-size:10px; font-weight:bold;">
                    🛍 Toko
                </span>
                <span class="shop-name" style="margin-left:4px;">Online Shop</span>
            </div>
            <div style="font-size:8px; color:#888;">Marketplace</div>
        </div>

        {{-- Kode Pesanan ── --}}
        <div class="order-code-box">
            No. Pesanan: {{ $order->order_code }}
        </div>

        {{-- Simulasi Barcode CSS ── --}}
        <div class="barcode-wrap">
            @php
                // Generate pola bar acak tapi konsisten dari order_code
                $bars = [];
                $seed = crc32($order->order_code);
                srand($seed);
                for ($i = 0; $i < 60; $i++) {
                    $width = rand(1, 3);
                    $height = rand(25, 40);
                    $gap = rand(0, 1);
                    $bars[] = ['w' => $width, 'h' => $height, 'g' => $gap];
                }
            @endphp
            <div class="bar-container">
                @foreach($bars as $bar)
                    <span class="bar" style="width:{{ $bar['w'] }}px; height:{{ $bar['h'] }}px; margin-right:{{ $bar['g'] }}px;"></span>
                @endforeach
            </div>
            <div class="barcode-text">{{ $order->order_code }}</div>
        </div>

        {{-- Info Penerima & Pengirim ── --}}
        <div class="info-section">
            <div class="info-row">
                <div class="info-col">
                    <div class="info-label">Penerima:</div>
                    <div class="info-value">{{ $order->customer_name }}</div>
                    <div class="info-sub">{{ $order->customer_phone }}</div>
                    <div class="info-sub" style="margin-top:3px;">{{ $order->customer_address }}</div>
                </div>
                <div class="info-col">
                    <div class="info-label">Pengirim:</div>
                    <div class="info-value">Online Shop</div>
                    <div class="info-sub">Marketplace</div>
                </div>
            </div>
        </div>

        {{-- Kota ── --}}
        <div class="city-wrapper">
            <div class="city-row">
                <div class="city-cell">TUJUAN</div>
                <div class="city-cell">PENGIRIM</div>
            </div>
        </div>

    </div>

    {{-- Detail Paket ── --}}
    <div class="detail-section">
        <div class="detail-row">
            <b>Tgl. Order :</b>
            {{ date('d-m-Y', strtotime($order->created_at)) }}
        </div>
        <div class="detail-row">
            <b>Status :</b>
            {{ ucfirst($order->status) }}
        </div>
        @if($order->notes)
        <div class="detail-row">
            <b>Catatan :</b>
            {{ $order->notes }}
        </div>
        @endif
    </div>

    {{-- Produk ── --}}
    <div class="products-section">
        <table>
            <thead>
                <tr>
                    <th width="6%">#</th>
                    <th>Nama Produk</th>
                    <th width="18%" style="text-align:center;">Qty</th>
                    <th width="28%" style="text-align:right;">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td style="text-align:center;">{{ $item->quantity }}</td>
                    <td style="text-align:right;">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Total ── --}}
    <div class="total-box">
        @php
            $subtotal = $items->sum(fn($i) => $i->price * $i->quantity);
            $ongkir   = $order->shipping_cost ?? 0;
            $total    = $order->total_price;
        @endphp
        <div class="total-row-item">
            <span class="tlabel">Subtotal Produk</span>
            <span class="tvalue">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="total-row-item">
            <span class="tlabel">Ongkos Kirim</span>
            <span class="tvalue">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
        </div>
        <div class="total-row-item grand">
            <span class="tlabel">Total Bayar</span>
            <span class="tvalue" style="color:#e8360a;">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Barcode bawah ── --}}
    <div class="barcode-bottom">
        <div class="barcode-bottom-left">
            <div class="bar-container" style="height:25px; justify-content:flex-start; padding:0;">
                @foreach(array_slice($bars, 0, 30) as $bar)
                    <span class="bar" style="width:{{ $bar['w'] }}px; height:{{ $bar['h'] * 0.6 }}px;"></span>
                @endforeach
            </div>
        </div>
        <div class="barcode-bottom-right">
            <div class="barcode-sm">No. Pesanan:</div>
            <div style="font-size:7px; font-weight:bold;">{{ $order->order_code }}</div>
        </div>
    </div>

    {{-- Footer ── --}}
    <div class="footer-note">
        Pesan: ({{ $order->order_code }}) &mdash;
        Dicetak: {{ date('d/m/Y H:i') }}
    </div>

</body>
</html>
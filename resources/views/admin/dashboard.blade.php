@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <small class="text-muted">Selamat datang kembali</small>

                    {{-- ← Tambahkan di sini --}}
                    <div class="mt-2">
                        <span style="font-size:18px; font-weight:700; color:#007bff; letter-spacing:0.5px;">
                            <i class="fas fa-store mr-1"></i> Marketplace
                        </span>
                        <span style="font-size:13px; color:#888; margin-left:6px;">
                            Online Shop
                        </span>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Statistik --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3 id="category">-</h3>
                            <p>Total Kategori</p>
                        </div>
                        <div class="icon"><i class="fas fa-folder"></i></div>
                        <a href="{{ url('Navigation/task/my_task') }}" class="small-box-footer text-white">
                            Lihat Semua <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3 id="product">-</h3>
                            <p>Total Produk</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                        <a href="{{ url('Navigation/task/my_task') }}" class="small-box-footer text-white">
                            Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3 id="waiting">-</h3>
                            <p>Total Menunggu</p>
                        </div>
                        <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                        <div class="small-box-footer">Sedang berjalan</div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3 id="confirmed">-</h3>
                            <p>Total Dikonfirmasi</p>
                        </div>
                        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="small-box-footer">Perlu perhatian</div>
                    </div>
                </div>
            </div>

            {{-- Grafik Penjualan --}}
<div class="row mt-3">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-1"></i>
                    Grafik Penjualan 30 Hari Terakhir
                </h3>
                <div class="card-tools">
                    <div class="btn-group btn-group-sm" id="toggle-chart">
                        <button type="button" class="btn btn-primary active" data-type="total">
                            Omzet
                        </button>
                        <button type="button" class="btn btn-outline-primary" data-type="count">
                            Jumlah Order
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div id="chart-empty" style="display:none; text-align:center; padding:40px 0; color:#aaa;">
                    <i class="fas fa-chart-line fa-3x mb-3" style="opacity:0.3;"></i>
                    <p>Belum ada data penjualan 30 hari terakhir</p>
                </div>
                <canvas id="grafikPenjualan" style="max-height: 320px;"></canvas>
            </div>
            <div class="card-footer">
                <div class="row text-center">
                    <div class="col-4">
                        <span class="text-muted" style="font-size:12px;">Total Omzet</span><br>
                        <strong style="color:#007bff;" id="footer-omzet">Rp 0</strong>
                    </div>
                    <div class="col-4">
                        <span class="text-muted" style="font-size:12px;">Total Order</span><br>
                        <strong style="color:#28a745;" id="footer-order">0 order</strong>
                    </div>
                    <div class="col-4">
                        <span class="text-muted" style="font-size:12px;">Rata-rata/Hari</span><br>
                        <strong style="color:#ffc107;" id="footer-avg">Rp 0</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script type="text/javascript">
$(document).ready(function () {

    var grafikChart  = null;
    var grafikLabels = [];
    var grafikTotals = [];
    var grafikCounts = [];
    var activeType   = 'total';

    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    // ── Render / update chart ────────────────────────────
    function renderChart(type) {
        activeType = type;

        const isTotal  = type === 'total';
        const data     = isTotal ? grafikTotals : grafikCounts;
        const label    = isTotal ? 'Omzet (Rp)' : 'Jumlah Order';
        const color    = isTotal ? 'rgba(0, 123, 255, 0.85)' : 'rgba(40, 167, 69, 0.85)';
        const colorBg  = isTotal ? 'rgba(0, 123, 255, 0.1)'  : 'rgba(40, 167, 69, 0.1)';

        if (grafikChart) {
            grafikChart.data.datasets[0].data          = data;
            grafikChart.data.datasets[0].label         = label;
            grafikChart.data.datasets[0].borderColor   = color;
            grafikChart.data.datasets[0].backgroundColor = colorBg;
            grafikChart.update();
            return;
        }

        const ctx = document.getElementById('grafikPenjualan').getContext('2d');
        grafikChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels  : grafikLabels,
                datasets: [{
                    label          : label,
                    data           : data,
                    borderColor    : color,
                    backgroundColor: colorBg,
                    borderWidth    : 2.5,
                    pointRadius    : 3,
                    pointHoverRadius: 6,
                    fill           : true,
                    tension        : 0.4,
                }]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                if (activeType === 'total') {
                                    return ' ' + formatRupiah(ctx.raw);
                                }
                                return ' ' + ctx.raw + ' order';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            maxTicksLimit: 10,
                            font: { size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            font: { size: 11 },
                            callback: function (val) {
                                if (activeType === 'total') {
                                    return 'Rp ' + val.toLocaleString('id-ID');
                                }
                                return val + ' order';
                            }
                        }
                    }
                }
            }
        });
    }

    // ── Load data ────────────────────────────────────────
    $.ajax({
        url   : '{{ url("dashboard/get") }}',
        method: 'GET',
        success: function (res) {
            if (res.status !== 'success') return;

            // Statistik
            $('#category').text(res.statistik.category);
            $('#product').text(res.statistik.product);
            $('#waiting').text(res.statistik.waiting);
            $('#confirmed').text(res.statistik.confirmed);

            // Grafik
            grafikLabels = res.grafik.labels;
            grafikTotals = res.grafik.totals;
            grafikCounts = res.grafik.counts;

            const totalOmzet = grafikTotals.reduce((a, b) => a + b, 0);
            const totalOrder = grafikCounts.reduce((a, b) => a + b, 0);
            const avgPerHari = totalOrder > 0 ? Math.round(totalOmzet / 30) : 0;

            // Footer summary
            $('#footer-omzet').text(formatRupiah(totalOmzet));
            $('#footer-order').text(totalOrder + ' order');
            $('#footer-avg').text(formatRupiah(avgPerHari));

            // Cek apakah ada data
            if (totalOmzet === 0 && totalOrder === 0) {
                $('#chart-empty').show();
                $('#grafikPenjualan').hide();
            } else {
                $('#chart-empty').hide();
                $('#grafikPenjualan').show();
                renderChart('total');
            }
        }
    });

    // ── Toggle omzet / jumlah order ─────────────────────
    $(document).on('click', '#toggle-chart button', function () {
        $('#toggle-chart button').removeClass('active btn-primary').addClass('btn-outline-primary');
        $(this).removeClass('btn-outline-primary').addClass('btn-primary active');
        renderChart($(this).data('type'));
    });

});
</script>
@endpush
@extends('layout.default')

@section('content')
<div class="content-wrapper">

    {{-- Header --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <small class="text-muted">
                        Selamat datang kembali! Berikut ringkasan proyek Anda hari ini.
                    </small>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="content">
        <div class="container-fluid">

            {{-- Statistik --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>24</h3>
                            <p>Total Proyek</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="small-box-footer text-success">
                            <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>156</h3>
                            <p>Tugas Selesai</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="small-box-footer text-white">
                            <i class="fas fa-arrow-up"></i> 8% dari minggu lalu
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>43</h3>
                            <p>Dalam Progress</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="small-box-footer">
                            15 menunggu review
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>8</h3>
                            <p>Terlambat</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="small-box-footer">
                            Perlu perhatian
                        </div>
                    </div>
                </div>
            </div>

            {{-- Proyek & Tugas --}}
            <div class="row">

                {{-- Proyek Aktif --}}
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Proyek Aktif</h3>
                            <div class="card-tools">
                                <a href="#" class="btn btn-tool">Lihat Semua</a>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                {{-- Project Item --}}
                                <div class="col-md-6">
                                    <div class="card card-outline card-success">
                                        <div class="card-body">
                                            <h6>Website Redesign <span class="badge badge-success float-right">Aktif</span></h6>
                                            <p class="text-muted">Redesign landing page dan dashboard</p>

                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-success" style="width:75%"></div>
                                            </div>
                                            <small>Progress 75%</small>

                                            <div class="mt-2 text-muted">
                                                <i class="far fa-calendar"></i> 15 Jan 2026
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="card card-outline card-warning">
                                        <div class="card-body">
                                            <h6>Mobile App Development <span class="badge badge-warning float-right">Review</span></h6>
                                            <p class="text-muted">Pengembangan aplikasi iOS & Android</p>

                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-warning" style="width:45%"></div>
                                            </div>
                                            <small>Progress 45%</small>

                                            <div class="mt-2 text-muted">
                                                <i class="far fa-calendar"></i> 28 Jan 2026
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tugas Saya --}}
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Tugas Saya Hari Ini</h3>
                        </div>

                        <div class="card-body">

                            <div class="custom-control custom-checkbox mb-3">
                                <input class="custom-control-input" type="checkbox" id="task1">
                                <label for="task1" class="custom-control-label">
                                    <strong>Review UI Design</strong>
                                </label>
                                <div class="text-muted small">
                                    Website Redesign • <span class="badge badge-danger">High</span>
                                </div>
                            </div>

                            <div class="custom-control custom-checkbox mb-3">
                                <input class="custom-control-input" type="checkbox" id="task2">
                                <label for="task2" class="custom-control-label">
                                    <strong>Update API Documentation</strong>
                                </label>
                                <div class="text-muted small">
                                    API Integration • <span class="badge badge-warning">Medium</span>
                                </div>
                            </div>

                            <div class="custom-control custom-checkbox mb-3">
                                <input class="custom-control-input" type="checkbox" id="task3" checked>
                                <label for="task3" class="custom-control-label text-muted">
                                    <s>Team Meeting</s>
                                </label>
                                <div class="text-success small">
                                    <i class="fas fa-check-circle"></i> Selesai
                                </div>
                            </div>

                            <button class="btn btn-primary btn-block mt-3">
                                <i class="fas fa-plus"></i> Tambah Tugas
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Aktivitas Terbaru</h3>
                        </div>

                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <strong>John Doe</strong> menyelesaikan tugas
                                    <a href="#">Design Homepage</a><br>
                                    <small class="text-muted">30 menit yang lalu</small>
                                </li>
                                <li class="mb-3">
                                    <strong>Sarah Anderson</strong> komentar di
                                    <a href="#">API Integration</a><br>
                                    <small class="text-muted">1 jam yang lalu</small>
                                </li>
                                <li>
                                    <strong>Mike Kim</strong> membuat proyek baru
                                    <a href="#">Security Audit</a><br>
                                    <small class="text-muted">2 jam yang lalu</small>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

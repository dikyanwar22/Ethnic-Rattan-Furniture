@extends('layout.default')

@section('content')
<div class="content-wrapper">
@include('layout.breadcrumb')

<section class="content">
<div class="container-fluid">

{{-- HEADER --}}
<div class="mb-4">
    <h2>Dashboard</h2>
    <p class="text-muted">
        Selamat datang kembali! Berikut ringkasan proyek Anda hari ini.
    </p>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Proyek</h4>

    <a href="" class="btn btn-primary">
        <i class="fas fa-plus"></i> Proyek Baru
    </a>
</div>


{{-- STATISTIC --}}
<div class="row mb-4">

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-primary shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Total Proyek</small>
                    <h3>24</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
                    </small>
                </div>
                <i class="fas fa-folder fa-2x text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-success shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Tugas Selesai</small>
                    <h3>156</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> 8% dari minggu lalu
                    </small>
                </div>
                <i class="fas fa-check-circle fa-2x text-success"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-warning shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Dalam Progress</small>
                    <h3>43</h3>
                    <small class="text-muted">15 menunggu review</small>
                </div>
                <i class="fas fa-hourglass-half fa-2x text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-left-danger shadow-sm">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <small class="text-muted">Terlambat</small>
                    <h3>8</h3>
                    <small class="text-danger">
                        <i class="fas fa-arrow-down"></i> Perlu perhatian
                    </small>
                </div>
                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
            </div>
        </div>
    </div>

</div>

{{-- FILTER & ACTION BAR --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">

            {{-- SEARCH PROJECT --}}
            <div class="col-md-4">
                <div class="form-group mb-2 mb-md-0">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari proyek...">
                </div>
            </div>

            {{-- STATUS --}}
            <div class="col-md-3">
                <div class="form-group mb-2 mb-md-0">
                    <select class="form-control">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="planning">Planning</option>
                        <option value="review">Review</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>

            {{-- TEAM --}}
            <div class="col-md-3">
                <div class="form-group mb-2 mb-md-0">
                    <select class="form-control">
                        <option value="">Semua Tim</option>
                        <option value="dev">Development</option>
                        <option value="design">Design</option>
                        <option value="marketing">Marketing</option>
                        <option value="product">Product</option>
                    </select>
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="col-md-2 text-right">
                <button class="btn btn-primary btn-block">
                    <i class="fa fa-search"></i> Cari Proyek
                </button>
            </div>

        </div>
    </div>
</div>

{{-- PROJECT + TASK --}}
<div class="row">

{{-- PROJECT --}}
<div class="col-lg-8">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Proyek Aktif</h5>
            <a href="#">Lihat Semua</a>
        </div>

        <div class="card-body">
            <div class="row">

@php
$projects = [
['Website Redesign','success',75,'15 Jan 2026'],
['Mobile App Development','warning',45,'28 Jan 2026'],
['API Integration','info',20,'10 Feb 2026'],
['Database Migration','primary',60,'20 Jan 2026'],
];
@endphp

@foreach($projects as $p)
<div class="col-md-6 mb-3">
    <div class="card border">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <strong>{{ $p[0] }}</strong>
                <span class="badge badge-{{ $p[1] }}">Aktif</span>
            </div>

            <p class="text-muted small">
                Deskripsi proyek
            </p>

            <small class="text-muted">Progress</small>
            <div class="progress mb-2" style="height:6px">
                <div class="progress-bar bg-{{ $p[1] }}"
                     style="width: {{ $p[2] }}%"></div>
            </div>

            <div class="d-flex justify-content-between">
                <small>{{ $p[2] }}%</small>
                <small class="text-muted">
                    <i class="far fa-calendar"></i> {{ $p[3] }}
                </small>
            </div>
        </div>
    </div>
</div>
@endforeach

            </div>



        </div>

        <!-- pagination -->
        <div class="card-footer clearfix bg-white border-0">
            <div class="row align-items-center">

                <div class="col-md-12 col-12">
                    <ul class="pagination pagination-sm m-0 float-md-right justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#">«</a>
                        </li>

                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>

                        <li class="page-item">
                            <a class="page-link" href="#">»</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- pagination -->

    </div>
</div>

{{-- TASK --}}
<div class="col-lg-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Tugas Saya Hari Ini</h5>
        </div>

        <div class="card-body" style="max-height:500px;overflow:auto">

@php
$tasks = [
['Review UI Design','danger','High','2 jam lagi'],
['Update API Documentation','warning','Medium','5 jam lagi'],
['Team Meeting','info','Low','Selesai'],
];
@endphp

@foreach($tasks as $t)
<div class="card mb-2 border-left-{{ $t[1] }}">
    <div class="card-body p-3">
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input">
            <label class="custom-control-label">
                <strong>{{ $t[0] }}</strong>
            </label>
        </div>

        <div class="d-flex justify-content-between mt-2">
            <span class="badge badge-{{ $t[1] }}">
                {{ $t[2] }}
            </span>
            <small class="text-muted">
                <i class="far fa-clock"></i> {{ $t[3] }}
            </small>
        </div>
    </div>
</div>
@endforeach

        </div>
    </div>
</div>

</div>


</div>
</section>
</div>
@endsection

@extends('layout.default')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                    <small class="text-muted">Selamat datang kembali, {{ auth()->user()->name }}</small>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $totalProducts }}</h3>
                            <p>Total Produk</p>
                        </div>
                        <div class="icon"><i class="fas fa-couch"></i></div>
                        <a href="{{ route('admin.products.index') }}" class="small-box-footer">
                            Kelola Produk <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalCategories }}</h3>
                            <p>Total Kategori</p>
                        </div>
                        <div class="icon"><i class="fas fa-tags"></i></div>
                        <a href="{{ route('admin.categories.index') }}" class="small-box-footer">
                            Kelola Kategori <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $totalFeatured }}</h3>
                            <p>Produk Unggulan</p>
                        </div>
                        <div class="icon"><i class="fas fa-star"></i></div>
                        <a href="{{ route('admin.products.index') }}" class="small-box-footer">
                            Lihat Produk <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3>{{ $totalAdmins }}</h3>
                            <p>Total Pengguna</p>
                        </div>
                        <div class="icon"><i class="fas fa-users"></i></div>
                        <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                            Kelola Pengguna <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Produk Terbaru</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latestProducts as $product)
                                        <tr>
                                            <td>{{ $product->nama }}</td>
                                            <td>{{ $product->category->nama ?? '-' }}</td>
                                            <td>
                                                @if($product->unggulan)
                                                    <span class="badge badge-warning">Unggulan</span>
                                                @else
                                                    <span class="badge badge-secondary">Reguler</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">Belum ada produk.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Aksi Cepat</h3>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-plus mr-1"></i> Tambah Produk
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-info btn-block mb-2">
                                <i class="fas fa-tags mr-1"></i> Kelola Kategori
                            </a>
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-warning btn-block mb-2">
                                <i class="fas fa-sliders-h mr-1"></i> Pengaturan Website
                            </a>
                            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-globe mr-1"></i> Lihat Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

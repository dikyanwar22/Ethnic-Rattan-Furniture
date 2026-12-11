@extends('layout.default')

@php
    $isEdit = $product->exists;
    $action = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
    $currentImage = $product->gambar ? $product->image_url : null;
@endphp

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $title }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Informasi Produk</h3></div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $product->nama) }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Kategori</label>
                                            <select name="category_id" class="form-control">
                                                <option value="">- Pilih Kategori -</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                                        {{ $category->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Urutan</label>
                                            <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $product->urutan ?? 0) }}" min="0">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Ukuran</label>
                                            <input type="text" name="ukuran" class="form-control" value="{{ old('ukuran', $product->ukuran) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Bahan</label>
                                            <input type="text" name="bahan" class="form-control" value="{{ old('bahan', $product->bahan) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Finishing</label>
                                            <input type="text" name="finishing" class="form-control" value="{{ old('finishing', $product->finishing) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Lama Pengerjaan</label>
                                            <input type="text" name="pengerjaan" class="form-control" value="{{ old('pengerjaan', $product->pengerjaan) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Gambar & Publikasi</h3></div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Gambar Produk</label>
                                    <div class="mb-2">
                                        <img src="{{ $currentImage ?: asset('template/assets/img/hero.jpg') }}" alt="Preview" style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                                    </div>
                                    <input type="file" name="gambar" class="form-control-file" accept="image/*">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                                </div>

                                <div class="form-group">
                                    <label>Alt Text Gambar</label>
                                    <input type="text" name="alt" class="form-control" value="{{ old('alt', $product->alt) }}">
                                </div>

                                <div class="form-group">
                                    <label>Kata Kunci Pencarian</label>
                                    <textarea name="kata_kunci" rows="2" class="form-control">{{ old('kata_kunci', $product->kata_kunci) }}</textarea>
                                    <small class="text-muted">Pisahkan dengan spasi. Membantu fitur pencarian katalog.</small>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="unggulan" name="unggulan" value="1" @checked(old('unggulan', $product->unggulan))>
                                        <label class="custom-control-label" for="unggulan">Tampilkan sebagai unggulan</label>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

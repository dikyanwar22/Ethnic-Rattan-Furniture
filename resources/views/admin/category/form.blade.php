@extends('layout.default')

@php
    $isEdit = $category->exists;
    $action = $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store');
    $currentImage = $category->gambar ? $category->image_url : null;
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
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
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
                            <div class="card-header"><h3 class="card-title">Informasi Kategori</h3></div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Nama Kategori <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $category->nama) }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi Singkat</label>
                                    <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $category->deskripsi) }}">
                                </div>

                                <div class="form-group">
                                    <label>Urutan</label>
                                    <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $category->urutan ?? 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Gambar</h3></div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <img src="{{ $currentImage ?: asset('template/assets/img/hero.jpg') }}" alt="Preview" style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                                </div>
                                <input type="file" name="gambar" class="form-control-file" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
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

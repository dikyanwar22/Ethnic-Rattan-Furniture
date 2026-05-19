@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-plus mr-2"></i>Tambah Produk</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('product.items') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">

                    {{-- Kolom Kiri --}}
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informasi Produk</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" placeholder="Masukkan nama produk">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            <div class="row">
                                {{-- Kategori --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Kategori <span class="text-danger">*</span></label>
                                        <select name="category_id"
                                                class="form-control @error('category_id') is-invalid @enderror">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Campaign --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Campaign <small class="text-muted">(opsional)</small></label>
                                        <select name="campaign_id" class="form-control">
                                            <option value="">-- Silakan Pilih --</option>
                                            @foreach($campaigns as $campaign)
                                                <option value="{{ $campaign->id }}"
                                                    {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}>
                                                    {{ $campaign->name }}
                                                    ({{ ucfirst(str_replace('_', ' ', $campaign->type)) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Rating --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Rating <small class="text-muted">(Star)</small></label>
                                        <select name="rating" class="form-control">
                                            <option value="">-- Silakan Pilih --</option>

                                            @foreach([1, 1.5, 2, 2.5, 3, 3.5, 4, 4.5, 5] as $rating)
                                                <option value="{{ $rating }}"
                                                    {{ old('rating') == $rating ? 'selected' : '' }}>
                                                    {{ $rating }} Star
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div> 

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Harga <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="price" min="0"
                                                    class="form-control @error('price') is-invalid @enderror"
                                                    value="{{ old('price') }}" placeholder="0">
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Harga Diskon <small class="text-muted">(opsional)</small></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="price_discount" min="0"
                                                    class="form-control"
                                                    value="{{ old('price_discount') }}" placeholder="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Stok <span class="text-danger">*</span></label>
                                            <input type="number" name="stock" min="0"
                                                class="form-control @error('stock') is-invalid @enderror"
                                                value="{{ old('stock') }}" placeholder="0">
                                            @error('stock')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Berat (Gram) <span class="text-danger">*</span></label>
                                            <input type="number" name="weight" min="0"
                                                class="form-control @error('weight') is-invalid @enderror"
                                                value="{{ old('weight') }}" placeholder="0">
                                            @error('weight')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Status</label><br>
                                            <div class="custom-control custom-switch mt-2">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="is_preorder" name="is_preorder"
                                                    {{ old('is_preorder') ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_preorder">Pre-order</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea id="description" name="description" class="form-control" rows="4"
                                        placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-images mr-1"></i> Foto Produk</h3>
                            </div>
                            <div class="card-body">
                                <div class="custom-file mb-2">
                                    <input type="file" class="custom-file-input" id="product_images"
                                        name="images[]" accept="image/*" multiple>
                                    <label class="custom-file-label" for="product_images">Pilih foto (bisa lebih dari 1)...</label>
                                </div>
                                <small class="text-muted d-block mb-2">JPG, PNG, WEBP — maks 2MB/file. Foto pertama otomatis jadi primary.</small>
                                @error('images.*')
                                    <div class="text-danger small mb-2">{{ $message }}</div>
                                @enderror

                                {{-- Preview --}}
                                <div id="preview_container" class="d-flex flex-wrap" style="gap:8px;"></div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-save mr-1"></i> Simpan Produk
                                </button>
                                <a href="{{ route('product.items') }}" class="btn btn-secondary btn-block mt-2">
                                    <i class="fas fa-times mr-1"></i> Batal
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.7/tinymce.min.js"></script>
<script>
tinymce.init({
    selector: '#description',
    height: 300,
    menubar: false,
    plugins: 'lists link image code',
    toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code'
});

$(document).ready(function () {
    $('#product_images').on('change', function () {
        var files = this.files;
        $('#preview_container').empty();

        if (files.length === 0) {
            $(this).next('.custom-file-label').text('Pilih foto (bisa lebih dari 1)...');
            return;
        }

        $(this).next('.custom-file-label').text(files.length + ' file dipilih');

        Array.from(files).forEach(function (file, index) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var badge = index === 0
                    ? '<span class="badge badge-primary" style="position:absolute;top:4px;left:4px;font-size:9px;">PRIMARY</span>'
                    : '';
                var html = '<div style="position:relative;display:inline-block;">'
                    + badge
                    + '<img src="' + e.target.result + '" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:2px solid ' + (index === 0 ? '#007bff' : '#ddd') + '">'
                    + '</div>';
                $('#preview_container').append(html);
            };
            reader.readAsDataURL(file);
        });
    });
});
</script>
@endpush
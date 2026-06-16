@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-edit mr-2"></i>Edit Produk</h1>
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

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    {{-- ===== KOLOM KIRI ===== --}}
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informasi Produk</h3>
                            </div>
                            <div class="card-body">

                                {{-- Nama Produk --}}
                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $product->name) }}"
                                        placeholder="Masukkan nama produk">
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                {{-- Kategori, Campaign, Rating --}}
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Kategori <span class="text-danger">*</span></label>
                                            <select name="category_id"
                                                class="form-control @error('category_id') is-invalid @enderror">
                                                <option value="">-- Pilih Kategori --</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Campaign <small class="text-muted">(opsional)</small></label>
                                            <select name="campaign_id" class="form-control">
                                                <option value="">-- Silakan Pilih --</option>
                                                @foreach($campaigns as $campaign)
                                                    <option value="{{ $campaign->id }}"
                                                        {{ old('campaign_id', $active_campaign) == $campaign->id ? 'selected' : '' }}>
                                                        {{ $campaign->name }}
                                                        ({{ ucfirst(str_replace('_', ' ', $campaign->type)) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Rating <small class="text-muted">(Star)</small></label>
                                            <select name="rating" class="form-control">
                                                <option value="">-- Silakan Pilih --</option>
                                                @foreach([1, 1.5, 2, 2.5, 3, 3.5, 4, 4.5, 5] as $r)
                                                    <option value="{{ $r }}"
                                                        {{ old('rating', $product->rating) == $r ? 'selected' : '' }}>
                                                        {{ $r }} Star
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- Harga & Stok --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Harga Default <span class="text-danger">*</span>
                                                <small class="text-muted">(dipakai jika tanpa variasi size)</small>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="price" min="0"
                                                    class="form-control @error('price') is-invalid @enderror"
                                                    value="{{ old('price', $product->price) }}" placeholder="0">
                                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Harga Diskon Default <small class="text-muted">(opsional)</small></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="price_discount" min="0"
                                                    class="form-control"
                                                    value="{{ old('price_discount', $product->price_discount) }}"
                                                    placeholder="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Stok Default <span class="text-danger">*</span></label>
                                            <input type="number" name="stock" min="0"
                                                class="form-control @error('stock') is-invalid @enderror"
                                                value="{{ old('stock', $product->stock) }}" placeholder="0">
                                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Berat (Gram) <span class="text-danger">*</span></label>
                                            <input type="number" name="weight" min="0"
                                                class="form-control @error('weight') is-invalid @enderror"
                                                value="{{ old('weight', $product->weight) }}" placeholder="0">
                                            @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Status</label><br>
                                            <div class="custom-control custom-switch mt-2">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="is_preorder" name="is_preorder"
                                                    {{ old('is_preorder', $product->is_preorder) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_preorder">Pre-order</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ===== VARIASI SIZE ===== --}}
                                <div class="card card-outline card-primary mt-3">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-ruler mr-1"></i> Variasi Ukuran (Size) & Harga
                                        </h3>
                                        <div class="card-tools">
                                            <small class="text-muted">Opsional — isi jika harga beda per size</small>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-bordered table-sm mb-0" id="size_table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th style="width:15%">Size</th>
                                                    <th style="width:25%">Harga (Rp)</th>
                                                    <th style="width:25%">Harga Diskon (Rp)</th>
                                                    <th style="width:20%">Stok</th>
                                                    <th style="width:15%" class="text-center">
                                                        <button type="button" class="btn btn-xs btn-success" id="btn_add_size">
                                                            <i class="fas fa-plus"></i> Tambah
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="size_body">
                                                <tr id="size_empty_row" {{ count($sizes) > 0 ? 'style=display:none' : '' }}>
                                                    <td colspan="5" class="text-center text-muted py-3">
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                        Belum ada variasi size. Klik "+ Tambah" untuk menambahkan.
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- WARNA & STYLE --}}
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Warna <small class="text-muted">(opsional)</small></label>
                                            <div class="tag-input-wrapper border rounded p-2" id="wrapper_warna"
                                                style="min-height:42px;cursor:text;display:flex;flex-wrap:wrap;gap:5px;align-items:center;">
                                                <input type="text" id="input_warna" placeholder="Ketik lalu Enter..."
                                                    style="border:none;outline:none;flex:1;min-width:100px;font-size:13px;">
                                            </div>
                                            <input type="hidden" name="warna" id="hidden_warna"
                                                value="{{ old('warna', $product->warna) }}">
                                            <small class="text-muted">Contoh: Hitam, Putih, Coklat</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Style <small class="text-muted">(opsional)</small></label>
                                            <div class="tag-input-wrapper border rounded p-2" id="wrapper_style"
                                                style="min-height:42px;cursor:text;display:flex;flex-wrap:wrap;gap:5px;align-items:center;">
                                                <input type="text" id="input_style" placeholder="Ketik lalu Enter..."
                                                    style="border:none;outline:none;flex:1;min-width:100px;font-size:13px;">
                                            </div>
                                            <input type="hidden" name="style" id="hidden_style"
                                                value="{{ old('style', $product->style) }}">
                                            <small class="text-muted">Contoh: Outer, Slit, Peplum</small>
                                        </div>
                                    </div>
                                </div>

                                {{-- Deskripsi --}}
                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea id="description" name="description" class="form-control" rows="4"
                                        placeholder="Deskripsi produk...">{{ old('description', $product->description) }}</textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- ===== KOLOM KANAN ===== --}}
                    <div class="col-md-4">

                        {{-- FOTO PRODUK --}}
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-images mr-1"></i> Foto Produk</h3>
                            </div>
                            <div class="card-body">

                                {{-- Foto Existing --}}
                                @if($images->count() > 0)
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Foto saat ini — <span class="text-primary">★ = jadikan utama</span>,
                                        <span class="text-danger">✕ = hapus</span>
                                    </p>
                                    <div class="d-flex flex-wrap mb-3" style="gap:8px;" id="existing_images">
                                        @foreach($images as $img)
                                        <div class="img-thumb-wrapper" id="img_wrapper_{{ $img->id }}"
                                            style="position:relative;display:inline-block;">
                                            @if($img->is_primary)
                                                <span class="badge badge-primary img-primary-badge"
                                                    style="position:absolute;top:3px;left:3px;font-size:9px;z-index:2;">
                                                    UTAMA
                                                </span>
                                            @endif
                                            <img src="{{ asset($img->image_url) }}"
                                                style="width:80px;height:80px;object-fit:cover;border-radius:6px;
                                                border:2px solid {{ $img->is_primary ? '#007bff' : '#dee2e6' }};"
                                                id="img_el_{{ $img->id }}">
                                            <div style="position:absolute;bottom:3px;right:3px;display:flex;gap:2px;">
                                                @if(!$img->is_primary)
                                                <button type="button"
                                                    class="btn btn-xs btn-primary btn-set-primary"
                                                    data-id="{{ $img->id }}"
                                                    title="Jadikan foto utama">
                                                    <i class="fas fa-star" style="font-size:9px;"></i>
                                                </button>
                                                @endif
                                                <button type="button"
                                                    class="btn btn-xs btn-danger btn-delete-image"
                                                    data-id="{{ $img->id }}"
                                                    title="Hapus foto">
                                                    <i class="fas fa-times" style="font-size:9px;"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <hr class="mt-0">
                                @else
                                    <div class="alert alert-warning py-2 px-3 mb-3">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Produk ini belum memiliki foto.
                                    </div>
                                @endif

                                {{-- Upload Foto Baru --}}
                                <p class="text-muted small mb-1 font-weight-bold">Tambah foto baru:</p>

                                {{-- Drop Zone --}}
                                <div id="drop_zone"
                                    style="border:2px dashed #ced4da;border-radius:8px;padding:20px;
                                    text-align:center;cursor:pointer;transition:border-color .2s;
                                    background:#f8f9fa;margin-bottom:8px;">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                                    <span class="text-muted" style="font-size:13px;">
                                        Drag & drop foto di sini, atau
                                        <span class="text-primary" style="cursor:pointer;" id="btn_browse">klik untuk pilih</span>
                                    </span>
                                    <input type="file" id="product_images" name="images[]"
                                        accept="image/jpg,image/jpeg,image/png,image/webp"
                                        multiple style="display:none;">
                                </div>
                                <small class="text-muted d-block mb-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Format: JPG, PNG, WEBP. Maks 2MB per file. Bisa pilih banyak sekaligus.
                                </small>

                                {{-- Preview foto baru --}}
                                <div id="preview_container" class="d-flex flex-wrap mt-2" style="gap:8px;"></div>
                                <div id="new_images_info" class="text-muted small mt-1" style="display:none;">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <span id="new_images_count">0</span> foto baru siap diupload
                                    <a href="#" id="btn_clear_new" class="text-danger ml-2">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                </div>

                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="card">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-save mr-1"></i> Update Produk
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

    // ============================================================
    // DRAG & DROP / BROWSE — FOTO BARU
    // ============================================================
    var selectedFiles = []; // DataTransfer / file list simulasi

    var dropZone   = document.getElementById('drop_zone');
    var fileInput  = document.getElementById('product_images');
    var previewBox = document.getElementById('preview_container');

    // Klik area drop buka file dialog
    dropZone.addEventListener('click', function () { fileInput.click(); });
    document.getElementById('btn_browse').addEventListener('click', function (e) {
        e.stopPropagation();
        fileInput.click();
    });

    // Drag events
    dropZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        dropZone.style.borderColor = '#007bff';
        dropZone.style.background  = '#e8f0fe';
    });
    ['dragleave', 'dragend'].forEach(function (ev) {
        dropZone.addEventListener(ev, function () {
            dropZone.style.borderColor = '#ced4da';
            dropZone.style.background  = '#f8f9fa';
        });
    });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        dropZone.style.borderColor = '#ced4da';
        dropZone.style.background  = '#f8f9fa';
        handleFiles(e.dataTransfer.files);
    });

    // Input change
    fileInput.addEventListener('change', function () {
        handleFiles(this.files);
    });

    function handleFiles(files) {
        Array.from(files).forEach(function (file) {
            // Validasi tipe
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                toastr.warning('File "' + file.name + '" bukan format gambar yang didukung.');
                return;
            }
            // Validasi ukuran (2MB)
            if (file.size > 2 * 1024 * 1024) {
                toastr.warning('File "' + file.name + '" melebihi batas 2MB.');
                return;
            }
            selectedFiles.push(file);
        });
        syncInputFiles();
        renderNewPreviews();
    }

    function syncInputFiles() {
        // Buat DataTransfer baru lalu assign ke input supaya FormData ikut
        var dt = new DataTransfer();
        selectedFiles.forEach(function (f) { dt.items.add(f); });
        fileInput.files = dt.files;

        var info = document.getElementById('new_images_info');
        var cnt  = document.getElementById('new_images_count');
        if (selectedFiles.length > 0) {
            info.style.display = '';
            cnt.textContent = selectedFiles.length;
        } else {
            info.style.display = 'none';
        }
    }

    function renderNewPreviews() {
        previewBox.innerHTML = '';
        selectedFiles.forEach(function (file, idx) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var wrap = document.createElement('div');
                wrap.style.cssText = 'position:relative;display:inline-block;';
                wrap.innerHTML =
                    '<img src="' + e.target.result + '" style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:2px solid #28a745;">'
                    + '<button type="button" class="btn btn-xs btn-danger btn-remove-new-img" data-idx="' + idx + '" '
                    + 'style="position:absolute;top:2px;right:2px;" title="Hapus">'
                    + '<i class="fas fa-times" style="font-size:9px;"></i></button>';
                previewBox.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    }

    // Hapus foto dari daftar baru
    $(document).on('click', '.btn-remove-new-img', function () {
        var idx = parseInt($(this).data('idx'));
        selectedFiles.splice(idx, 1);
        syncInputFiles();
        renderNewPreviews();
    });

    // Batal semua foto baru
    document.getElementById('btn_clear_new').addEventListener('click', function (e) {
        e.preventDefault();
        selectedFiles = [];
        syncInputFiles();
        renderNewPreviews();
    });


    // ============================================================
    // SET PRIMARY FOTO EXISTING
    // ============================================================
    $(document).on('click', '.btn-set-primary', function () {
        var id  = $(this).data('id');
        var btn = $(this);
        btn.prop('disabled', true);

        $.post('{{ route("product.image.primary", "") }}/' + id, { _token: '{{ csrf_token() }}' })
            .done(function (res) {
                if (res.success) {
                    toastr.success(res.message);
                    // Update tampilan tanpa reload halaman
                    // Reset semua border & hapus badge UTAMA
                    $('#existing_images img').css('border', '2px solid #dee2e6');
                    $('#existing_images .img-primary-badge').remove();
                    // Tambah tombol star kembali ke yang sebelumnya primary (jika ada)
                    $('#existing_images .btn-set-primary').each(function () {
                        // tombol star sudah ada, skip
                    });
                    // Terapkan style primary ke foto ini
                    $('#img_el_' + id).css('border', '2px solid #007bff');
                    var wrapper = $('#img_wrapper_' + id);
                    wrapper.prepend('<span class="badge badge-primary img-primary-badge" '
                        + 'style="position:absolute;top:3px;left:3px;font-size:9px;z-index:2;">UTAMA</span>');
                    // Hilangkan tombol star dari foto ini, tambahkan ke yang lain
                    btn.remove();
                    // Tambah tombol star ke foto yang sebelumnya primary (tidak punya tombol star)
                    $('#existing_images .img-thumb-wrapper').not('#img_wrapper_' + id).each(function () {
                        var wId = $(this).attr('id').replace('img_wrapper_', '');
                        var btnArea = $(this).find('div:last');
                        if (btnArea.find('.btn-set-primary').length === 0) {
                            btnArea.prepend(
                                '<button type="button" class="btn btn-xs btn-primary btn-set-primary" '
                                + 'data-id="' + wId + '" title="Jadikan foto utama">'
                                + '<i class="fas fa-star" style="font-size:9px;"></i></button>'
                            );
                        }
                    });
                } else {
                    toastr.error('Gagal mengubah foto utama.');
                    btn.prop('disabled', false);
                }
            })
            .fail(function () {
                toastr.error('Terjadi kesalahan server.');
                btn.prop('disabled', false);
            });
    });


    // ============================================================
    // HAPUS FOTO EXISTING
    // ============================================================
    $(document).on('click', '.btn-delete-image', function () {
        var id   = $(this).data('id');
        var self = $(this);
        if (!confirm('Yakin ingin menghapus foto ini?')) return;

        self.prop('disabled', true);

        $.ajax({
            url : '{{ route("product.image.delete", "") }}/' + id,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    $('#img_wrapper_' + id).fadeOut(300, function () {
                        $(this).remove();
                        // Jika tidak ada foto tersisa, tampilkan pesan
                        if ($('#existing_images .img-thumb-wrapper').length === 0) {
                            $('#existing_images').html(
                                '<div class="alert alert-warning py-2 px-3 w-100">'
                                + '<i class="fas fa-exclamation-triangle mr-1"></i> Semua foto telah dihapus.</div>'
                            );
                        }
                    });
                    toastr.success(res.message);
                } else {
                    toastr.error(res.message);
                    self.prop('disabled', false);
                }
            },
            error: function () {
                toastr.error('Terjadi kesalahan server.');
                self.prop('disabled', false);
            }
        });
    });


    // ============================================================
    // VARIASI SIZE DINAMIS
    // ============================================================
    var sizeIndex = 0;

    function addSizeRow(data) {
        data = data || {};
        $('#size_empty_row').hide();

        var sizeVal     = data.size           || '';
        var priceVal    = data.price          || '';
        var discVal     = data.price_discount || '';
        var stockVal    = data.stock          || '';
        var idVal       = data.id             || ''; // ID existing (untuk tracking edit)

        var row = '<tr id="size_row_' + sizeIndex + '">'
            // Hidden id size (kalau ada existing)
            + '<td>'
            + (idVal ? '<input type="hidden" name="sizes[' + sizeIndex + '][id]" value="' + idVal + '">' : '')
            + '<input type="text" name="sizes[' + sizeIndex + '][size]" '
            + 'class="form-control form-control-sm" placeholder="S / M / L / XL" '
            + 'value="' + $('<div>').text(sizeVal).html() + '" required>'
            + '</td>'
            // Harga
            + '<td><div class="input-group input-group-sm">'
            + '<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>'
            + '<input type="number" name="sizes[' + sizeIndex + '][price]" class="form-control" '
            + 'min="0" placeholder="0" value="' + priceVal + '" required>'
            + '</div></td>'
            // Diskon
            + '<td><div class="input-group input-group-sm">'
            + '<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>'
            + '<input type="number" name="sizes[' + sizeIndex + '][price_discount]" class="form-control" '
            + 'min="0" placeholder="0 (opsional)" value="' + discVal + '">'
            + '</div></td>'
            // Stok
            + '<td><input type="number" name="sizes[' + sizeIndex + '][stock]" '
            + 'class="form-control form-control-sm" min="0" placeholder="0" value="' + stockVal + '" required></td>'
            // Hapus
            + '<td class="text-center">'
            + '<button type="button" class="btn btn-xs btn-danger btn-remove-size" data-row="' + sizeIndex + '">'
            + '<i class="fas fa-trash"></i>'
            + '</button>'
            + '</td>'
            + '</tr>';

        $('#size_body').append(row);
        sizeIndex++;
    }

    // Load data sizes existing dari server
    var existingSizes = @json($sizes);
    existingSizes.forEach(function (s) {
        addSizeRow({
            id            : s.id,
            size          : s.size,
            price         : s.price,
            price_discount: s.price_discount || '',
            stock         : s.stock
        });
    });

    $('#btn_add_size').on('click', function () {
        addSizeRow();
    });

    $(document).on('click', '.btn-remove-size', function () {
        var rowId = $(this).data('row');
        $('#size_row_' + rowId).remove();
        if ($('#size_body tr:visible').length === 0) {
            $('#size_empty_row').show();
        }
    });


    // ============================================================
    // TAG CHIPS — WARNA & STYLE
    // ============================================================
    function initTagInput(wrapperId, inputId, hiddenId, initialValue) {
        var wrapper = document.getElementById(wrapperId);
        var input   = document.getElementById(inputId);
        var hidden  = document.getElementById(hiddenId);
        var tags = initialValue
            ? initialValue.split(',').map(function (t) { return t.trim(); }).filter(function (t) { return t; })
            : [];

        wrapper.addEventListener('click', function () { input.focus(); });

        function renderTags() {
            wrapper.querySelectorAll('.chip').forEach(function (c) { c.remove(); });
            tags.forEach(function (tag, i) {
                var chip = document.createElement('span');
                chip.className = 'chip badge badge-primary';
                chip.style.cssText = 'font-size:12px;padding:5px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;';
                chip.innerHTML = tag + ' <span data-i="' + i + '" style="cursor:pointer;font-weight:bold;margin-left:2px;">&times;</span>';
                chip.querySelector('span').addEventListener('click', function () {
                    tags.splice(i, 1);
                    renderTags();
                    syncHidden();
                });
                wrapper.insertBefore(chip, input);
            });
        }

        function syncHidden() {
            hidden.value = tags.join(',');
        }

        function addTag(val) {
            var trimmed = val.trim();
            if (trimmed && tags.indexOf(trimmed) === -1) {
                tags.push(trimmed);
                renderTags();
                syncHidden();
            }
            input.value = '';
        }

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(this.value.replace(',', ''));
            }
            if (e.key === 'Backspace' && this.value === '' && tags.length) {
                tags.pop();
                renderTags();
                syncHidden();
            }
        });

        input.addEventListener('blur', function () {
            if (this.value.trim()) addTag(this.value);
        });

        renderTags();
    }

    initTagInput('wrapper_warna', 'input_warna', 'hidden_warna', '{{ old("warna", $product->warna) }}');
    initTagInput('wrapper_style', 'input_style', 'hidden_style', '{{ old("style", $product->style) }}');

});
</script>
@endpush
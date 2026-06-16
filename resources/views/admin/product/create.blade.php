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

                    {{-- ===== KOLOM KIRI ===== --}}
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informasi Produk</h3>
                            </div>
                            <div class="card-body">

                                {{-- Nama --}}
                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" placeholder="Masukkan nama produk">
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
                                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                                                        {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}>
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
                                                        {{ old('rating') == $r ? 'selected' : '' }}>
                                                        {{ $r }} Star
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- Harga --}}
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
                                                    value="{{ old('price') }}" placeholder="0">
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
                                                    value="{{ old('price_discount') }}" placeholder="0">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Stok, Berat, Status --}}
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Stok Default <span class="text-danger">*</span></label>
                                            <input type="number" name="stock" min="0"
                                                class="form-control @error('stock') is-invalid @enderror"
                                                value="{{ old('stock') }}" placeholder="0">
                                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Berat (Gram) <span class="text-danger">*</span></label>
                                            <input type="number" name="weight" min="0"
                                                class="form-control @error('weight') is-invalid @enderror"
                                                value="{{ old('weight') }}" placeholder="0">
                                            @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                                                <tr id="size_empty_row">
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
                                            <input type="hidden" name="warna" id="hidden_warna">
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
                                            <input type="hidden" name="style" id="hidden_style">
                                            <small class="text-muted">Contoh: Outer, Slit, Peplum</small>
                                        </div>
                                    </div>
                                </div>

                                {{-- Deskripsi --}}
                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea id="description" name="description" class="form-control" rows="4"
                                        placeholder="Deskripsi produk...">{{ old('description') }}</textarea>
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

                                {{-- Drop Zone --}}
                                <div id="drop_zone"
                                    style="border:2px dashed #ced4da;border-radius:8px;padding:20px;
                                    text-align:center;cursor:pointer;transition:border-color .2s,background .2s;
                                    background:#f8f9fa;margin-bottom:8px;">
                                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                                    <span class="text-muted" style="font-size:13px;">
                                        Drag & drop foto di sini, atau
                                        <span class="text-primary font-weight-bold" id="btn_browse" style="cursor:pointer;">
                                            klik untuk pilih
                                        </span>
                                    </span>
                                    <input type="file" id="product_images" name="images[]"
                                        accept="image/jpeg,image/jpg,image/png,image/webp"
                                        multiple style="display:none;">
                                </div>

                                <small class="text-muted d-block mb-3">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Format: JPG, PNG, WEBP. Maks 2MB per file.
                                    Foto <strong>pertama</strong> otomatis jadi foto utama.
                                </small>

                                {{-- Preview --}}
                                <div id="preview_container" class="d-flex flex-wrap" style="gap:8px;"></div>

                                <div id="upload_info" class="text-muted small mt-2" style="display:none;">
                                    <i class="fas fa-check-circle text-success mr-1"></i>
                                    <span id="upload_count">0</span> foto siap diupload
                                    <a href="#" id="btn_clear_all" class="text-danger ml-2">
                                        <i class="fas fa-times"></i> Batal semua
                                    </a>
                                </div>

                            </div>
                        </div>

                        {{-- Tombol Simpan --}}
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

    // ============================================================
    // UPLOAD FOTO
    // ============================================================
    var selectedFiles = [];
    var dropZone  = document.getElementById('drop_zone');
    var fileInput = document.getElementById('product_images');

    dropZone.addEventListener('click', function () { fileInput.click(); });

    document.getElementById('btn_browse').addEventListener('click', function (e) {
        e.stopPropagation();
        fileInput.click();
    });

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
        addFiles(e.dataTransfer.files);
    });

    fileInput.addEventListener('change', function () {
        addFiles(this.files);
        this.value = '';
    });

    function addFiles(files) {
        Array.from(files).forEach(function (file) {
            if (!['image/jpeg', 'image/jpg', 'image/png', 'image/webp'].includes(file.type)) {
                toastr.warning('Format tidak didukung: ' + file.name);
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                toastr.warning('File terlalu besar (maks 2MB): ' + file.name);
                return;
            }
            selectedFiles.push(file);
        });
        renderPreviews();
        updateInfo();
    }

    function renderPreviews() {
        var container = document.getElementById('preview_container');
        container.innerHTML = '';
        selectedFiles.forEach(function (file, idx) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var isPrimary = idx === 0;
                var wrap = document.createElement('div');
                wrap.style.cssText = 'position:relative;display:inline-block;';
                wrap.innerHTML =
                    (isPrimary
                        ? '<span class="badge badge-primary" style="position:absolute;top:3px;left:3px;font-size:9px;z-index:2;">UTAMA</span>'
                        : '')
                    + '<img src="' + e.target.result + '" style="width:80px;height:80px;object-fit:cover;border-radius:6px;'
                    + 'border:2px solid ' + (isPrimary ? '#007bff' : '#28a745') + ';">'
                    + '<button type="button" class="btn btn-xs btn-danger btn-remove-preview" data-idx="' + idx + '"'
                    + ' style="position:absolute;top:2px;right:2px;" title="Hapus">'
                    + '<i class="fas fa-times" style="font-size:9px;"></i></button>';
                container.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    }

    function updateInfo() {
        var info = document.getElementById('upload_info');
        document.getElementById('upload_count').textContent = selectedFiles.length;
        info.style.display = selectedFiles.length > 0 ? '' : 'none';
    }

    $(document).on('click', '.btn-remove-preview', function () {
        selectedFiles.splice(parseInt($(this).data('idx')), 1);
        renderPreviews();
        updateInfo();
    });

    document.getElementById('btn_clear_all').addEventListener('click', function (e) {
        e.preventDefault();
        selectedFiles = [];
        renderPreviews();
        updateInfo();
    });


    // ============================================================
    // SUBMIT FORM PAKAI FORMDATA (agar file pasti ikut terkirim)
    // ============================================================
    $('form').on('submit', function (e) {
        e.preventDefault();

        // Simpan konten TinyMCE ke textarea dulu
        if (typeof tinymce !== 'undefined') {
            tinymce.triggerSave();
        }

        var form     = this;
        var formData = new FormData(form);

        // Hapus images[] bawaan form (input file kosong), ganti dengan selectedFiles
        formData.delete('images[]');
        selectedFiles.forEach(function (file) {
            formData.append('images[]', file);
        });

        // Disable tombol submit supaya tidak double submit
        var btnSubmit = $(form).find('[type=submit]');
        btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url        : $(form).attr('action'),
            type       : 'POST',
            data       : formData,
            processData: false,
            contentType: false,
            success: function () {
                toastr.success('Produk berhasil ditambahkan!');
                setTimeout(function () {
                    window.location.href = '{{ route("product.items") }}';
                }, 800);
            },
            error: function (xhr) {
                btnSubmit.prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan Produk');

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                    var messages = [];
                    $.each(errors, function (field, msgs) {
                        messages.push(msgs[0]);
                    });
                    if (messages.length > 0) {
                        toastr.error(messages.join('<br>'), 'Validasi gagal', { allowHtml: true });
                    } else {
                        toastr.error('Data tidak valid, periksa kembali form.');
                    }
                } else {
                    toastr.error('Terjadi kesalahan server (HTTP ' + xhr.status + '). Coba lagi.');
                }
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

        var row = '<tr id="size_row_' + sizeIndex + '">'
            + '<td><input type="text" name="sizes[' + sizeIndex + '][size]" '
            + 'class="form-control form-control-sm" placeholder="S / M / L / XL" '
            + 'value="' + (data.size || '') + '" required></td>'
            + '<td><div class="input-group input-group-sm">'
            + '<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>'
            + '<input type="number" name="sizes[' + sizeIndex + '][price]" class="form-control" '
            + 'min="0" placeholder="0" value="' + (data.price || '') + '" required>'
            + '</div></td>'
            + '<td><div class="input-group input-group-sm">'
            + '<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>'
            + '<input type="number" name="sizes[' + sizeIndex + '][price_discount]" class="form-control" '
            + 'min="0" placeholder="0 (opsional)" value="' + (data.price_discount || '') + '">'
            + '</div></td>'
            + '<td><input type="number" name="sizes[' + sizeIndex + '][stock]" '
            + 'class="form-control form-control-sm" min="0" placeholder="0" '
            + 'value="' + (data.stock || '') + '" required></td>'
            + '<td class="text-center">'
            + '<button type="button" class="btn btn-xs btn-danger btn-remove-size" data-row="' + sizeIndex + '">'
            + '<i class="fas fa-trash"></i></button>'
            + '</td></tr>';

        $('#size_body').append(row);
        sizeIndex++;
    }

    $('#btn_add_size').on('click', function () { addSizeRow(); });

    $(document).on('click', '.btn-remove-size', function () {
        $('#size_row_' + $(this).data('row')).remove();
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
            ? initialValue.split(',').map(function (t) { return t.trim(); }).filter(Boolean)
            : [];

        wrapper.addEventListener('click', function () { input.focus(); });

        function renderTags() {
            wrapper.querySelectorAll('.chip').forEach(function (c) { c.remove(); });
            tags.forEach(function (tag, i) {
                var chip = document.createElement('span');
                chip.className = 'chip badge badge-primary';
                chip.style.cssText = 'font-size:12px;padding:5px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;';
                chip.innerHTML = tag + ' <span data-i="' + i + '" style="cursor:pointer;font-weight:bold;">&times;</span>';
                chip.querySelector('span').addEventListener('click', function () {
                    tags.splice(i, 1);
                    renderTags();
                    syncHidden();
                });
                wrapper.insertBefore(chip, input);
            });
        }

        function syncHidden() { hidden.value = tags.join(','); }

        function addTag(val) {
            var v = val.trim();
            if (v && tags.indexOf(v) === -1) { tags.push(v); renderTags(); syncHidden(); }
            input.value = '';
        }

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); addTag(this.value.replace(',', '')); }
            if (e.key === 'Backspace' && !this.value && tags.length) { tags.pop(); renderTags(); syncHidden(); }
        });
        input.addEventListener('blur', function () { if (this.value.trim()) addTag(this.value); });

        renderTags();
    }

    initTagInput('wrapper_warna', 'input_warna', 'hidden_warna', '{{ old("warna") }}');
    initTagInput('wrapper_style', 'input_style', 'hidden_style', '{{ old("style") }}');

});
</script>
@endpush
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

                    {{-- Kolom Kiri --}}
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informasi Produk</h3>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $product->name) }}"
                                        placeholder="Masukkan nama produk">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                        <div class="row">
                            <div class="col-md-4">                            
                                <div class="form-group">
                                    <label>Kategori <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">  
                                <div class="form-group">
                                    <label>Campaign <small class="text-muted">(opsional)</small></label>
                                    <select name="campaign_id" class="form-control">
                                    <option value="" disabled selected>-- Silakan Pilih --</option>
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
                                    <label>Rating <small class="text-muted">(Star)</small> <span class="text-danger">*</span></label>
                                    <select name="rating" class="form-control @error('rating') is-invalid @enderror">
                                        <option value="">-- Silakan Pilih --</option>
                                        @foreach([1, 1.5, 2, 2.5, 3, 3.5, 4, 4.5, 5] as $rating)
                                            <option value="{{ $rating }}"
                                                {{ old('rating', $product->rating) == $rating ? 'selected' : '' }}>
                                                {{ $rating }} Star
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                                    value="{{ old('price', $product->price) }}" placeholder="0">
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
                                                    value="{{ old('price_discount', $product->price_discount) }}"
                                                    placeholder="0">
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
                                                value="{{ old('stock', $product->stock) }}" placeholder="0">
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
                                                value="{{ old('weight', $product->weight) }}" placeholder="0">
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
                                                    {{ old('is_preorder', $product->is_preorder) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_preorder">Pre-order</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

{{-- ===== SIZE / WARNA / STYLE (Tag Chips) ===== --}}
<div class="row mt-3">

    {{-- SIZE --}}
    <div class="col-md-4">
        <div class="form-group">
            <label>Ukuran (Size) <small class="text-muted">(opsional)</small></label>
            <div class="tag-input-wrapper border rounded p-2" id="wrapper_size"
                 style="min-height:42px;cursor:text;display:flex;flex-wrap:wrap;gap:5px;align-items:center;">
                <input type="text" id="input_size" placeholder="Ketik lalu Enter..."
                       style="border:none;outline:none;flex:1;min-width:100px;font-size:13px;">
            </div>
            <input type="hidden" name="size" id="hidden_size"
                   value="{{ old('size', $product->size) }}">
            <small class="text-muted">Contoh: S, M, L, XL</small>
        </div>
    </div>

    {{-- WARNA --}}
    <div class="col-md-4">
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

    {{-- STYLE --}}
    <div class="col-md-4">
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

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea id="description" name="description" class="form-control" rows="4"
                                        placeholder="Deskripsi produk...">{{ old('description', $product->description) }}</textarea>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0"><i class="fas fa-images mr-1"></i> Foto Produk</h3>
                            </div>
                            <div class="card-body">

                                {{-- Foto yang sudah ada --}}
                                @php $allImages = DB::table('product_images')->where('product_id', $product->id)->get(); @endphp
                                @if($allImages->count() > 0)
                                    <p class="text-muted small mb-2">Foto saat ini (klik <i class="fas fa-star"></i> untuk set primary, <i class="fas fa-trash"></i> untuk hapus):</p>
                                    <div id="existing_images" class="d-flex flex-wrap mb-3" style="gap:8px;">
                                        @foreach($allImages as $img)
                                        <div class="img-item text-center" id="img_{{ $img->id }}" style="position:relative;">
                                            <img src="{{ asset($img->image_url) }}"
                                                 style="width:75px;height:75px;object-fit:cover;border-radius:6px;border:2px solid {{ $img->is_primary ? '#007bff' : '#ddd' }};">
                                            @if($img->is_primary)
                                                <span class="badge badge-primary" style="position:absolute;top:2px;left:2px;font-size:9px;">PRIMARY</span>
                                            @endif
                                            <div class="mt-1 d-flex justify-content-center" style="gap:4px;">
                                                @if(!$img->is_primary)
                                                <button type="button" class="btn btn-xs btn-outline-primary btn-set-primary"
                                                    data-id="{{ $img->id }}" data-product="{{ $product->id }}"
                                                    title="Set Primary" style="padding:1px 5px;font-size:11px;">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                                @endif
                                                <button type="button" class="btn btn-xs btn-outline-danger btn-delete-image"
                                                    data-id="{{ $img->id }}"
                                                    title="Hapus" style="padding:1px 5px;font-size:11px;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted small">Belum ada foto.</p>
                                @endif

                                {{-- Upload foto baru --}}
                                <div class="custom-file mb-2">
                                    <input type="file" class="custom-file-input" id="product_images"
                                        name="images[]" accept="image/*" multiple>
                                    <label class="custom-file-label" for="product_images">Tambah foto baru...</label>
                                </div>
                                <small class="text-muted d-block mb-2">JPG, PNG, WEBP — maks 2MB/file.</small>

                                {{-- Preview foto baru --}}
                                <div id="preview_container" class="d-flex flex-wrap" style="gap:8px;"></div>
                            </div>
                        </div>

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

    // Preview foto baru
    $('#product_images').on('change', function () {
        var files = this.files;
        $('#preview_container').empty();
        if (files.length === 0) {
            $(this).next('.custom-file-label').text('Tambah foto baru...');
            return;
        }
        $(this).next('.custom-file-label').text(files.length + ' file dipilih');
        Array.from(files).forEach(function (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#preview_container').append(
                    '<img src="' + e.target.result + '" style="width:75px;height:75px;object-fit:cover;border-radius:6px;border:2px solid #28a745;" title="Foto baru">'
                );
            };
            reader.readAsDataURL(file);
        });
    });

    // Set primary
    $(document).on('click', '.btn-set-primary', function () {
        var imgId     = $(this).data('id');
        var productId = $(this).data('product');
        $.ajax({
            url: '{{ url("Menu/product/image/set-primary") }}/' + imgId,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', product_id: productId },
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message);
                    location.reload();
                }
            },
            error: function () { toastr.error('Gagal mengubah primary.'); }
        });
    });

    // Hapus gambar
    $(document).on('click', '.btn-delete-image', function () {
        var imgId = $(this).data('id');
        var item  = $(this).closest('.img-item');
        if (!confirm('Yakin hapus foto ini?')) return;
        $.ajax({
            url: '{{ url("Menu/product/image/delete") }}/' + imgId,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                if (res.success) {
                    item.remove();
                    toastr.success(res.message);
                }
            },
            error: function () { toastr.error('Gagal menghapus foto.'); }
        });
    });

});

// ===== TAG CHIPS =====
function initTagInput(wrapperId, inputId, hiddenId) {
    const wrapper = document.getElementById(wrapperId);
    const input   = document.getElementById(inputId);
    const hidden  = document.getElementById(hiddenId);

    // Load nilai existing dari hidden input
    let tags = hidden.value
        ? hidden.value.split(',').map(t => t.trim()).filter(t => t !== '')
        : [];

    wrapper.addEventListener('click', () => input.focus());

    function renderTags() {
        wrapper.querySelectorAll('.chip').forEach(c => c.remove());
        tags.forEach((tag, i) => {
            const chip = document.createElement('span');
            chip.className = 'chip badge badge-primary';
            chip.style.cssText = 'font-size:12px;padding:5px 8px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;';
            chip.innerHTML = `${tag} <span data-i="${i}" style="cursor:pointer;font-weight:bold;margin-left:2px;">&times;</span>`;
            chip.querySelector('span').addEventListener('click', () => {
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
        const trimmed = val.trim();
        if (trimmed && !tags.includes(trimmed)) {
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

    // Render chip dari data existing saat halaman pertama load
    renderTags();
}

initTagInput('wrapper_size',  'input_size',  'hidden_size');
initTagInput('wrapper_warna', 'input_warna', 'hidden_warna');
initTagInput('wrapper_style', 'input_style', 'hidden_style');
</script>
@endpush
@extends('layout.default')
@section('content')
<div class="content-wrapper">

    {{-- Page Header --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-store mr-2"></i>My Shop</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item">Setting</li>
                        <li class="breadcrumb-item active">My Shop</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            @endif

            <div class="row">
                {{-- Kolom Kiri: Preview Logo --}}
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body text-center">
        
                            <div class="mb-4">
                                <p class="font-weight-bold mb-1"><i class="fas fa-images text-primary mr-1"></i>Banner</p>
                                <img
                                    id="preview-banner"
                                    src="{{ isset($shop->banner) && $shop->banner ? asset('uploads/banner/'.$shop->banner) : asset('adminlte/dist/img/noimage.png') }}"
                                    class="img-fluid rounded shadow"
                                    style="width:100%;height:220px;object-fit:cover;"
                                >
                            </div>

                            <div class="mb-3">
                                <p class="font-weight-bold mb-1"><i class="fas fa-image text-primary mr-1"></i>Logo</p>
                                <img id="preview-logo"
                                    src="{{ isset($shop->logo) && $shop->logo ? asset('uploads/shop/' . $shop->logo) : asset('adminlte/dist/img/noimage.png') }}"
                                    alt="Logo Toko"
                                    class="img-fluid rounded shadow"
                                    style="max-height: 200px; object-fit: contain;">
                            </div>

                            <h5 class="font-weight-bold text-dark">
                                {{ $shop->nama_toko ?? 'Nama Toko' }}
                            </h5>
                            <p class="text-muted mb-0">
                                <i class="fas fa-phone-alt mr-1"></i>
                                {{ $shop->hp_toko ?? '-' }}
                            </p>
                            <p class="text-muted mt-1" id="preview-telp">
                                <i class="fas fa-phone-square mr-1"></i>
                                {{ $shop->telp_toko ?? '-' }}
                            </p>
                            <p class="text-muted mt-1" id="preview-email">
                                <i class="fas fa-envelope mr-1"></i>
                                {{ $shop->email ?? '-' }}
                            </p>
                            <p class="text-muted mt-1">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                {{ $shop->alamat ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Form Update --}}
                <div class="col-md-8">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit mr-1"></i> Update Data Toko
                            </h3>
                        </div>

                        <form action="{{ route('myshop.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $shop->id ?? '' }}">

                            <div class="card-body">

                               
                            <div class="row">

{{-- Banner --}}
<div class="col-md-6">
    <div class="form-group">
        <label for="banner">
            <i class="fas fa-images mr-1 text-primary"></i> Banner Toko
        </label>

        <div class="custom-file">
            <input
                type="file"
                class="custom-file-input @error('banner') is-invalid @enderror"
                id="banner"
                name="banner"
                accept="image/*">

            <label class="custom-file-label" for="banner">
                Pilih Banner...
            </label>
        </div>

        @error('banner')
            <small class="text-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $message }}
            </small>
        @enderror

        <small class="text-muted">
            JPG, JPEG, PNG (Max. 4 MB)
        </small>
    </div>
</div>

{{-- Logo --}}
<div class="col-md-6">
    <div class="form-group">
        <label for="logo">
            <i class="fas fa-image mr-1 text-primary"></i> Logo Toko
        </label>

        <div class="custom-file">
            <input
                type="file"
                class="custom-file-input @error('logo') is-invalid @enderror"
                id="logo"
                name="logo"
                accept="image/*">

            <label class="custom-file-label" for="logo">
                Pilih Logo...
            </label>
        </div>

        @error('logo')
            <small class="text-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $message }}
            </small>
        @enderror

        <small class="text-muted">
            JPG, JPEG, PNG (Max. 2 MB)
        </small>
    </div>
</div>

</div>





                                <div class="row">
    {{-- Nama Toko --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="nama_toko">
                <i class="fas fa-store mr-1 text-primary"></i> Nama Toko
            </label>
            <input type="text"
                class="form-control @error('nama_toko') is-invalid @enderror"
                id="nama_toko" name="nama_toko"
                value="{{ old('nama_toko', $shop->nama_toko ?? '') }}"
                placeholder="Masukkan nama toko">
            @error('nama_toko')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Email Toko --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="email">
                <i class="fas fa-envelope mr-1 text-primary"></i> Email Toko
            </label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-at"></i>
                    </span>
                </div>
                <input type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email" name="email"
                    value="{{ old('email', $shop->email ?? '') }}"
                    placeholder="Contoh: toko@email.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <small class="text-muted">Email resmi toko (opsional)</small>
        </div>
    </div>
</div>
                                

<div class="row">
    {{-- HP Toko --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="hp_toko">
                <i class="fas fa-phone-alt mr-1 text-primary"></i> Nomor HP Toko
            </label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-phone"></i>
                    </span>
                </div>
                <input type="text"
                    class="form-control @error('hp_toko') is-invalid @enderror"
                    id="hp_toko" name="hp_toko"
                    value="{{ old('hp_toko', $shop->hp_toko ?? '') }}"
                    placeholder="Contoh: 08123456789">
                @error('hp_toko')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- Telp Toko --}}
    <div class="col-md-6">
        <div class="form-group">
            <label for="telp_toko">
                <i class="fas fa-phone mr-1 text-primary"></i> Nomor Telepon Toko
            </label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-phone-square"></i>
                    </span>
                </div>
                <input type="text"
                    class="form-control @error('telp_toko') is-invalid @enderror"
                    id="telp_toko" name="telp_toko"
                    value="{{ old('telp_toko', $shop->telp_toko ?? '') }}"
                    placeholder="Contoh: 02112345678">
                @error('telp_toko')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <small class="text-muted">Nomor telepon kantor/toko (opsional)</small>
        </div>
    </div>
</div>

                                {{-- Wilayah --}}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><i class="fas fa-map mr-1 text-primary"></i> Provinsi</label>
                                            <select class="form-control" id="province" name="province">
                                                <option value="">Pilih Provinsi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><i class="fas fa-city mr-1 text-primary"></i> Kota / Kabupaten</label>
                                            <select class="form-control" id="city" name="city">
                                                <option value="">Pilih Kota</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><i class="fas fa-map-pin mr-1 text-primary"></i> Kecamatan</label>
                                            <select class="form-control" id="district" name="district">
                                                <option value="">Pilih Kecamatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><i class="fas fa-home mr-1 text-primary"></i> Kelurahan / Desa</label>
                                            <select class="form-control" id="village" name="village">
                                                <option value="">Pilih Kelurahan/Desa</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label><i class="fas fa-mail-bulk mr-1 text-primary"></i> Kode Pos</label>
                                            <input type="text" class="form-control" id="postal_code" name="postal_code"
                                                value="{{ old('postal_code', $shop->postal_code ?? '') }}"
                                                placeholder="00000">
                                        </div>
                                    </div>
                                </div>

                                {{-- Alamat Lengkap --}}
                                <div class="form-group">
                                    <label for="alamat">
                                        <i class="fas fa-map-marker-alt mr-1 text-primary"></i> Alamat Lengkap
                                    </label>
                                    <textarea
                                        class="form-control @error('alamat') is-invalid @enderror"
                                        id="alamat" name="alamat"
                                        rows="4"
                                        placeholder="Masukkan alamat lengkap toko">{{ old('alamat', $shop->alamat ?? '') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>{{-- end card-body --}}

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                                </button>
                                <button type="reset" class="btn btn-secondary ml-2">
                                    <i class="fas fa-undo mr-1"></i> Reset
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>{{-- end row --}}

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
// ── Load wilayah ──────────────────────────────────────
const savedProvince = "{{ $shop->province ?? '' }}";
const savedCity     = "{{ $shop->city ?? '' }}";
const savedDistrict = "{{ $shop->district ?? '' }}";
const savedVillage  = "{{ $shop->village ?? '' }}";

function loadProvinces() {
    $.get('/api/provinces', function(data) {
        let html = '<option value="">Pilih Provinsi</option>';
        data.forEach(item => {
            html += `<option value="${item.id}" ${item.id == savedProvince ? 'selected' : ''}>${item.name}</option>`;
        });
        $('#province').html(html);
        if (savedProvince) loadCities(savedProvince);
    });
}

function loadCities(provinceId) {
    $.get('/api/cities/' + provinceId, function(data) {
        let html = '<option value="">Pilih Kota</option>';
        data.forEach(item => {
            html += `<option value="${item.id}" ${item.id == savedCity ? 'selected' : ''}>${item.name}</option>`;
        });
        $('#city').html(html);
        if (savedCity) loadDistricts(savedCity);
    });
}

function loadDistricts(cityId) {
    $.get('/api/districts/' + cityId, function(data) {
        let html = '<option value="">Pilih Kecamatan</option>';
        data.forEach(item => {
            html += `<option value="${item.id}" ${item.id == savedDistrict ? 'selected' : ''}>${item.name}</option>`;
        });
        $('#district').html(html);
        if (savedDistrict) loadVillages(savedDistrict);
    });
}

function loadVillages(districtId) {
    $.get('/api/villages/' + districtId, function(data) {
        let html = '<option value="">Pilih Kelurahan/Desa</option>';
        data.forEach(item => {
            html += `<option value="${item.id}" ${item.id == savedVillage ? 'selected' : ''}>${item.name}</option>`;
        });
        $('#village').html(html);
    });
}

// ── Event change ──────────────────────────────────────
$('#province').on('change', function() {
    $('#city').html('<option value="">Pilih Kota</option>');
    $('#district').html('<option value="">Pilih Kecamatan</option>');
    $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
    if ($(this).val()) loadCities($(this).val());
});

$('#city').on('change', function() {
    $('#district').html('<option value="">Pilih Kecamatan</option>');
    $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
    if ($(this).val()) loadDistricts($(this).val());
});

$('#district').on('change', function() {
    $('#village').html('<option value="">Pilih Kelurahan/Desa</option>');
    if ($(this).val()) loadVillages($(this).val());
});

// ── Init ──────────────────────────────────────────────
$(document).ready(function() {
    loadProvinces();
});


document.getElementById('banner').addEventListener('change', function () {
const file = this.files[0];
if (file) {
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('preview-banner').src = e.target.result;
    };
    reader.readAsDataURL(file);
    this.nextElementSibling.innerHTML = file.name;
}
});

document.getElementById('logo').addEventListener('change', function () {
const file = this.files[0];
if (file) {
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('preview-logo').src = e.target.result;
    };
    reader.readAsDataURL(file);
    this.nextElementSibling.innerHTML = file.name;
}
});

    // Live preview nama toko di kartu kiri
    document.getElementById('nama_toko').addEventListener('input', function () {
        document.querySelector('.font-weight-bold.text-dark').textContent = this.value || 'Nama Toko';
    });

    // Live preview HP di kartu kiri
    document.getElementById('hp_toko').addEventListener('input', function () {
        const el = document.querySelector('.text-muted.mb-0');
        el.innerHTML = '<i class="fas fa-phone-alt mr-1"></i>' + (this.value || '-');
    });

    // Live preview Telp di kartu kiri
    document.getElementById('telp_toko').addEventListener('input', function () {
        const el = document.getElementById('preview-telp');
        el.innerHTML = '<i class="fas fa-phone-square mr-1"></i>' + (this.value || '-');
    });

    // Live preview Email di kartu kiri
    document.getElementById('email').addEventListener('input', function () {
        const el = document.getElementById('preview-email');
        el.innerHTML = '<i class="fas fa-envelope mr-1"></i>' + (this.value || '-');
    });

    // Live preview alamat di kartu kiri
    document.getElementById('alamat').addEventListener('input', function () {
        const el = document.querySelector('.text-muted.mt-1');
        el.innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i>' + (this.value || '-');
    });
</script>
@endpush
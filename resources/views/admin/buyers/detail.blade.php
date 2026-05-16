@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user mr-2"></i>Detail User</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('users') }}">User</a></li>
                        <li class="breadcrumb-item active">Detail</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            
            <div class="row">
                <!-- Profile Card -->
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                @php
                                    $avatar = ($user->avatar && file_exists(public_path('uploads/avatars/' . $user->avatar)))
                                        ? asset('uploads/avatars/' . $user->avatar)
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=007bff&color=fff&size=128';
                                @endphp
                                <img class="profile-user-img img-fluid img-circle"
                                     src="{{ $avatar }}"
                                     alt="User profile picture"
                                     style="width: 128px; height: 128px; object-fit: cover;">
                            </div>

                            <h3 class="profile-username text-center">{{ $user->name }}</h3>

                            <p class="text-muted text-center">
                                @if($user->level_name)
                                    <span class="badge badge-info">{{ $user->level_name }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </p>

                            <p class="text-center">
                                @if($user->is_active)
                                    <span class="badge badge-success badge-lg">
                                        <i class="fas fa-check-circle mr-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge badge-secondary badge-lg">
                                        <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                    </span>
                                @endif
                            </p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b><i class="fas fa-envelope mr-2"></i>Email</b>
                                    <a class="float-right">{{ $user->email }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b><i class="fas fa-phone mr-2"></i>Telepon</b>
                                    <a class="float-right">{{ $user->phone ?? '-' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b><i class="fas fa-calendar mr-2"></i>Bergabung</b>
                                    <a class="float-right">{{ date('d M Y', strtotime($user->created_at)) }}</a>
                                </li>
                            </ul>

                            <a href="{{ url('users') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Detail Information -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-info-circle mr-1"></i> Informasi Lengkap
                            </h3>
                        </div>
                        <div class="card-body">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-user mr-2"></i>Nama Lengkap</label>
                                        <p class="form-control-static">{{ $user->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-venus-mars mr-2"></i>Jenis Kelamin</label>
                                        <p class="form-control-static">
                                            @if($user->gender == '1')
                                                Laki-laki
                                            @elseif($user->gender == '2')
                                                Perempuan
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-envelope mr-2"></i>Email</label>
                                        <p class="form-control-static">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-phone mr-2"></i>Nomor Telepon</label>
                                        <p class="form-control-static">{{ $user->phone ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5><i class="fas fa-map-marker-alt mr-2"></i>Alamat</h5>
                            
                            <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <p class="form-control-static">{{ $user->address ?? '-' }}</p>
                            </div>

                            <div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Provinsi</label>
            <p class="form-control-static" id="province-name">
                <i class="fas fa-spinner fa-spin"></i> Memuat...
            </p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Kota/Kabupaten</label>
            <p class="form-control-static" id="city-name">
                @if($user->city)
                    <i class="fas fa-spinner fa-spin"></i> Memuat...
                @else
                    -
                @endif
            </p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Kecamatan</label>
            <p class="form-control-static" id="district-name">
                @if($user->district)
                    <i class="fas fa-spinner fa-spin"></i> Memuat...
                @else
                    -
                @endif
            </p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Kelurahan/Desa</label>
            <p class="form-control-static" id="village-name">
                @if($user->village)
                    <i class="fas fa-spinner fa-spin"></i> Memuat...
                @else
                    -
                @endif
            </p>
        </div>
    </div>
</div>

                            <div class="form-group">
                                <label>Kode Pos</label>
                                <p class="form-control-static">{{ $user->postal_code ?? '-' }}</p>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-calendar-plus mr-2"></i>Tanggal Dibuat</label>
                                        <p class="form-control-static">{{ date('d F Y H:i', strtotime($user->created_at)) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-calendar-check mr-2"></i>Terakhir Diupdate</label>
                                        <p class="form-control-static">{{ date('d F Y H:i', strtotime($user->updated_at)) }}</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<style>
.form-control-static {
    padding-top: 7px;
    padding-bottom: 7px;
    margin-bottom: 0;
    min-height: 34px;
    font-weight: 500;
}
.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load nama wilayah dari API
    @if($user->province)
        loadLocationNames();
    @endif
});

function loadLocationNames() {
    const provinceId = '{{ $user->province }}';
    const cityId = '{{ $user->city }}';
    const districtId = '{{ $user->district }}';
    const villageId = '{{ $user->village }}';

    // Load Province Name
    if (provinceId) {
        $.get('/api/provinces', function(data) {
            const province = data.find(item => item.id == provinceId);
            if (province) {
                $('#province-name').text(province.name);
            }
        });
    }

    // Load City Name
    if (cityId && provinceId) {
        $.get('/api/cities/' + provinceId, function(data) {
            const city = data.find(item => item.id == cityId);
            if (city) {
                $('#city-name').text(city.name);
            }
        });
    }

    // Load District Name
    if (districtId && cityId) {
        $.get('/api/districts/' + cityId, function(data) {
            const district = data.find(item => item.id == districtId);
            if (district) {
                $('#district-name').text(district.name);
            }
        });
    }

    // Load Village Name
    if (villageId && districtId) {
        $.get('/api/villages/' + districtId, function(data) {
            const village = data.find(item => item.id == villageId);
            if (village) {
                $('#village-name').text(village.name);
            }
        });
    }
}
</script>
@endpush
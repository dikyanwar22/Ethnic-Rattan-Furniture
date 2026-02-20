@extends('layout.default')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user-edit mr-2"></i>Edit Employee</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ url('Menu/team/employee') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card card-warning card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Edit: {{ $employee->name }}</h3>
                        </div>
                        <div class="card-body">

                            @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $err)
                                <div><i class="fas fa-times-circle mr-1"></i>{{ $err }}</div>
                                @endforeach
                            </div>
                            @endif

                            <form action="{{ url('Menu/team/update/' . $employee->id) }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Preview Avatar --}}
                                <div class="form-group text-center">
                                  <img id="previewAvatar"
                                     loading="lazy"
                                     src="{{ $employee->avatar && file_exists(public_path('uploads/avatars/' . $employee->avatar))
                                         ? asset('uploads/avatars/' . $employee->avatar)
                                         : asset('dist/img/avatar5.png') }}"
                                     class="img-circle elevation-2 mb-2"
                                     style="width:90px;height:90px;object-fit:cover;"
                                     onerror="this.onerror=null;this.src='{{ asset('dist/img/avatar5.png') }}'">
                                    <div>
                                        <label class="btn btn-sm btn-outline-secondary cursor-pointer">
                                            <i class="fas fa-camera mr-1"></i>Ganti Foto
                                            <input type="file" name="avatar" id="avatarInput"
                                                   accept="image/jpg,image/jpeg,image/png" hidden>
                                        </label>
                                    </div>
                                    <small class="text-muted">Kosongkan jika tidak ingin ganti foto</small>
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name', $employee->name) }}">
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $employee->email) }}">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label>Level <span class="text-danger">*</span></label>
                                    <select name="level_id"
                                            class="form-control @error('level_id') is-invalid @enderror">
                                        <option value="">-- Pilih Level --</option>
                                        @foreach($levels as $level)
                                        <option value="{{ $level->id }}"
                                            {{ old('level_id', $employee->level_id) == $level->id ? 'selected' : '' }}>
                                            {{ $level->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('level_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label>Password
                                        <small class="text-muted">(Kosongkan jika tidak diubah)</small>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="passInput"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Minimal 6 karakter">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" id="togglePass">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="form-group mb-0 text-right">
                                    <a href="{{ url('Menu/team/employee') }}" class="btn btn-secondary mr-2">Batal</a>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save mr-1"></i>Update
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#avatarInput').on('change', function () {
        var file = this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) { $('#previewAvatar').attr('src', e.target.result); };
        reader.readAsDataURL(file);
    });

    $('#togglePass').on('click', function () {
        var inp = $('#passInput');
        var show = inp.attr('type') === 'password';
        inp.attr('type', show ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });
});
</script>
@endpush

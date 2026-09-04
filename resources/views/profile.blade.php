@extends('layout.default')

@section('content')
<div class="content-wrapper">
@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

{{-- PROFILE HEADER --}}
<div class="card bg-primary" id="profile_header">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <img id="avatarPreview"
                     src="{{ $user->avatar ? asset('uploads/avatars/' . $user->avatar) : asset('adminlte/dist/img/user1-128x128.jpg') }}"
                     class="img-circle elevation-2"
                     alt="User Avatar"
                     style="width: 120px; height: 120px; object-fit: cover;">
            </div>
            <div class="col-md-7">
                <h3 class="mb-1">{{ $user->name }}</h3>
                <p class="mb-1"><i class="fas fa-envelope mr-2"></i>{{ $user->email }}</p>
                <p class="mb-0"><i class="fas fa-calendar mr-2"></i>Bergabung sejak {{ date('d F Y', strtotime($user->created_at)) }}</p>
            </div>
            <div class="col-md-3 text-center">
                <h5 class="mb-0">Level User</h5>
                <span class="badge badge-warning p-2" style="font-size: 14px;">
                    {{ $user->level_id == 1 ? 'Administrator' : 'User' }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- TABS --}}
<div class="card">
    <div class="card-header p-2">
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#info">Informasi Profile</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#password">Ubah Password</a></li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">

            {{-- INFORMASI PROFILE --}}
            <div class="tab-pane active" id="info">
                <div class="row">
                    <div class="col-md-8">
                        <form id="profileForm" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="avatar">Foto Profile</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*">
                                    <label class="custom-file-label" for="avatar">Pilih file</label>
                                </div>
                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF. Max: 2MB</small>
                            </div>

                            <div class="form-group">
                                <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" value="{{ $user->email }}" disabled>
                                <small class="form-text text-muted">Email tidak dapat diubah</small>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Bergabung</label>
                                <input type="text" class="form-control" value="{{ date('d F Y H:i', strtotime($user->created_at)) }}" disabled>
                            </div>

                            <div class="form-group">
                                <label>Terakhir Diupdate</label>
                                <input type="text" class="form-control" value="{{ date('d F Y H:i', strtotime($user->updated_at)) }}" disabled>
                            </div>

                            <button type="submit" class="btn btn-primary mb-3 mb-md-0" id="btnUpdateProfile">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-info-circle"></i> Informasi</h3>
                            </div>
                            <div class="card-body">
                                <dl class="row mb-0">
                                    <dt class="col-sm-5">User ID:</dt>
                                    <dd class="col-sm-7">{{ $user->id }}</dd>

                                    <dt class="col-sm-5">Status Email:</dt>
                                    <dd class="col-sm-7">
                                        @if($user->email_verified_at)
                                            <span class="badge badge-success">Terverifikasi</span>
                                        @else
                                            <span class="badge badge-warning">Belum Verifikasi</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-5">Level:</dt>
                                    <dd class="col-sm-7">
                                        <span class="badge badge-info">Level {{ $user->level_id }}</span>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- UBAH PASSWORD --}}
            <div class="tab-pane" id="password">
                <div class="row">
                    <div class="col-md-6">
                        <form id="passwordForm">
                            @csrf

                            <div class="form-group">
                                <label for="current_password">Password Saat Ini <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                            <i class="fas fa-eye" id="icon-current_password"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="new_password">Password Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password" name="new_password" required minlength="3">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                            <i class="fas fa-eye" id="icon-new_password"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Minimal 8 karakter</small>
                            </div>

                            <div class="form-group">
                                <label for="new_password_confirmation">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required minlength="3">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password_confirmation')">
                                            <i class="fas fa-eye" id="icon-new_password_confirmation"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning mb-3 mb-md-0" id="btnUpdatePassword">
                                <i class="fas fa-key"></i> Update Password
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <div class="callout callout-info">
                            <h5><i class="fas fa-shield-alt"></i> Tips Keamanan Password</h5>
                            <ul class="mb-0">
                                <li>Gunakan kombinasi huruf besar, kecil, angka dan simbol</li>
                                <li>Minimal 8 karakter</li>
                                <li>Jangan gunakan password yang mudah ditebak</li>
                                <li>Ubah password secara berkala</li>
                                <li>Jangan gunakan password yang sama di aplikasi lain</li>
                            </ul>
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {

    // Custom file input label
    $('#avatar').on('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Pilih file';
        $(this).next('.custom-file-label').html(fileName);

        const file = e.target.files[0];
        if (file) {
            // Validate file size (2MB)
            if (file.size > 2048000) {
                Swal.fire('Peringatan', 'Ukuran file terlalu besar. Maksimal 2MB', 'warning');
                $(this).val('');
                $(this).next('.custom-file-label').html('Pilih file');
                return;
            }

            // Validate file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                Swal.fire('Peringatan', 'Format file tidak valid. Gunakan JPG, JPEG, PNG, atau GIF', 'warning');
                $(this).val('');
                $(this).next('.custom-file-label').html('Pilih file');
                return;
            }

            // Preview image
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#avatarPreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Update Profile Form
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const btnSubmit = $('#btnUpdateProfile');
        const originalText = btnSubmit.html();

        btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: '{{ url("Profile/update") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Gagal', response.message, 'error');
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat mengupdate profile';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire('Error', message, 'error');
            },
            complete: function() {
                btnSubmit.prop('disabled', false).html(originalText);
            }
        });
    });

    // Update Password Form
    $('#passwordForm').on('submit', function(e) {
        e.preventDefault();

        const newPassword = $('#new_password').val();
        const confirmPassword = $('#new_password_confirmation').val();

        if (newPassword !== confirmPassword) {
            Swal.fire('Peringatan', 'Password baru dan konfirmasi password tidak cocok', 'warning');
            return;
        }

        const formData = $(this).serialize();
        const btnSubmit = $('#btnUpdatePassword');
        const originalText = btnSubmit.html();

        btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: '{{ url("Profile/update-password") }}',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        $('#passwordForm')[0].reset();
                    });
                } else {
                    Swal.fire('Gagal', response.message, 'error');
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat mengupdate password';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire('Error', message, 'error');
            },
            complete: function() {
                btnSubmit.prop('disabled', false).html(originalText);
            }
        });
    });
});

function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById('icon-' + fieldId);

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endpush

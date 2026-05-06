<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .top-navbar {
            background: #007bff;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .top-navbar .title {
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .login-wrapper {
            min-height: calc(100vh - 50px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .form-control {
            border-radius: 8px;
            border: 1.5px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }

        .btn-login {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .login-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-box">

        <div class="section-card">
            <h5 class="text-center mb-3">
                <i class="fas fa-user-plus"></i> Register
            </h5>

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" id="name" class="form-control" placeholder="Masukkan nama lengkap">
                <small class="text-danger d-none" id="err_name">Wajib diisi</small>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" class="form-control" placeholder="Masukkan email">
                <small class="text-danger d-none" id="err_email">Wajib diisi</small>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label>Nomor HP</label>
                <input type="tel" id="phone" class="form-control" placeholder="08xxxxxxxxxx">
                <small class="text-danger d-none" id="err_phone">Wajib diisi</small>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" id="password" class="form-control" placeholder="Masukkan password">
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('password', this)" style="cursor:pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <small class="text-danger d-none" id="err_password">Minimal 6 karakter</small>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <div class="input-group">
                    <input type="password" id="confirm_password" class="form-control" placeholder="Ulangi password">
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('confirm_password', this)" style="cursor:pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <small class="text-danger d-none" id="err_confirm">Password tidak sama</small>
            </div>

            <button class="btn-login" id="btn-register">
                <i class="fas fa-user-plus"></i> Daftar
            </button>

            <div class="login-footer">
                Sudah punya akun?
                <a href="{{ url('login') }}">Login</a>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function togglePassword(id, el) {
    let input = $('#' + id);
    let icon  = $(el).find('i');

    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        input.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}

$('#btn-register').click(function() {

    let name     = $('#name').val().trim();
    let email    = $('#email').val().trim();
    let phone    = $('#phone').val().trim();
    let password = $('#password').val();
    let confirm  = $('#confirm_password').val();

    let valid = true;

    if (!name) { $('#err_name').removeClass('d-none'); valid=false; }
    else $('#err_name').addClass('d-none');

    if (!email) { $('#err_email').removeClass('d-none'); valid=false; }
    else $('#err_email').addClass('d-none');

    if (!phone) { $('#err_phone').removeClass('d-none'); valid=false; }
    else $('#err_phone').addClass('d-none');

    if (!password || password.length < 6) {
        $('#err_password').removeClass('d-none'); valid=false;
    } else $('#err_password').addClass('d-none');

    if (password !== confirm) {
        $('#err_confirm').removeClass('d-none'); valid=false;
    } else $('#err_confirm').addClass('d-none');

    if (!valid) {
        Swal.fire({
            icon: 'warning',
            title: 'Lengkapi Data',
            text: 'Periksa kembali form kamu'
        });
        return;
    }

    let btn = $('#btn-register');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');

    $.ajax({
        url: "{{ url('endpoint/register') }}",
        type: "POST",
        data: {
            name: name,
            email: email,
            phone: phone,
            password: password,
            password_confirmation: confirm,
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Daftar 🎉',
                    text: 'Silakan login',
                    confirmButtonText: 'Login'
                }).then(() => {
                    window.location.href = "{{ url('login') }}";
                });
            }
        },
        error: function(xhr) {
            btn.prop('disabled', false).html('<i class="fas fa-user-plus"></i> Daftar');

            let msg = 'Gagal register';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: msg
            });
        }
    });
});
</script>

</body>
</html>
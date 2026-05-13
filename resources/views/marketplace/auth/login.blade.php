<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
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

        /* Card */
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
            max-width: 400px;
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

        /* Button */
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
<!-- Wrapper -->
<div class="login-wrapper">
    <div class="login-box">

        <div class="section-card">
            <h5 class="text-center mb-3"><i class="fas fa-user-circle"></i> Login</h5>

            <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" class="form-control" placeholder="Masukkan email">
                <small class="text-danger d-none" id="err_email">Wajib diisi</small>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <input type="password" id="password" class="form-control" placeholder="Masukkan password">
                    <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>
                <small class="text-danger d-none" id="err_password">Wajib diisi</small>
            </div>

            <button class="btn-login" id="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>

            <div class="login-footer">
                Belum punya akun?
                <a href="{{ url('sign/register') }}">Daftar</a>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
function togglePassword() {
    let input = $('#password');
    let icon  = $('.input-group-text i');

    if (input.attr('type') === 'password') {
        input.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
    } else {
        input.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
    }
}

$('#btn-login').click(function() {

    let email    = $('#email').val().trim();
    let password = $('#password').val().trim();
    let valid    = true;

    if (!email) {
        $('#err_email').removeClass('d-none'); valid = false;
    } else {
        $('#err_email').addClass('d-none');
    }

    if (!password) {
        $('#err_password').removeClass('d-none'); valid = false;
    } else {
        $('#err_password').addClass('d-none');
    }

    if (!valid) {
        Swal.fire({
            icon: 'warning',
            title: 'Lengkapi Data',
            text: 'Semua field wajib diisi',
        });
        return;
    }

    let btn = $('#btn-login');
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');

    $.ajax({
        url: "{{ url('endpoint/login') }}",
        type: "POST",
        data: {
            email: email,
            password: password,
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil',
                    timer: 1200,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = "{{ url('marketplace') }}";
                });
            }
        },
        error: function(xhr) {
            btn.prop('disabled', false).html('<i class="fas fa-sign-in-alt"></i> Login');

            let msg = 'Login gagal';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }

            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: msg
            });
        }
    });
});
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h4 class="text-center">Form Login</h4>

            @if(session()->has('success'))
                               <div class="alert alert-success alert-dismissible show fade">
                                   <strong>{!!session('success')!!}</strong>
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                               @endif
                               <!-- pesan gagal -->
                               @if(session()->has('failed'))
                               <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                   <strong>{!!session('failed')!!}</strong>
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                               @endif
                               <!-- pesan error -->
                               @if(session()->has('error'))
                               <div class="alert alert-danger alert-dismissible show fade">
                                   <strong>{!!session('error')!!}</strong>
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                               @endif

          </div>
          <div class="card-body">
            <form action="{{ url('login_action') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control"placeholder="Masukkan email">
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password">
              </div>
              <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

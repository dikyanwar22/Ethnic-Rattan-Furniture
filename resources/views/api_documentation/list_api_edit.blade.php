<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $title)</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
        }

        body {
            background-color: #f8f9fa;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
        }

        .content-wrapper {
            padding: 2rem 0;
        }

        .page-header {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 0;
        }

        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            border-radius: 0.5rem;
        }

        .card-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            border-bottom: none;
            padding: 1.25rem;
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.625rem 0.875rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .btn {
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            border-radius: 0.375rem;
        }

        .btn i {
            margin-right: 0.25rem;
        }

        .card-footer {
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 1.25rem;
        }

        footer {
            background: white;
            border-top: 1px solid #e9ecef;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }

        .alert {
            border-radius: 0.5rem;
            border: none;
        }

        .form-check {
            padding-left: 1.5rem;
        }

        .form-check-input {
            width: 1.25rem;
            height: 1.25rem;
            margin-top: 0.125rem;
        }

        .form-check-label {
            margin-left: 0.5rem;
            color: #495057;
        }

        textarea.form-control {
            resize: vertical;
        }

        .badge-method {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .breadcrumb a {
            text-decoration: none !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= url('api/Documentation'); ?>">
                <i class="bi bi-house-door me-2"></i>HOME
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1><?= $v->nama; ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="bi bi-house-door me-1"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Menu</a></li>
                        <li class="breadcrumb-item active"><?= $title; ?></li>
                    </ol>
                </nav>
            </div>

            <?php
            $par_id = base64_encode($v->id);
            $id_API = rawurlencode($par_id);
            ?>

            <!-- Notifikasi -->
            @if(session('msg'))
                {!! session('msg') !!}
            @endif

            <!-- Form Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Form <?= $title; ?>
                    </h5>
                </div>
                <form action="<?= url('api/Documentation/action_edit_list_api/'.$edit->id); ?>" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- ID API (Hidden) -->
                            <input type="hidden" name="api_id" value="<?= $v->id; ?>">

                            <!-- Nama API -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama API <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                       value="<?= $edit->nama; ?>"
                                       placeholder="Ex: API upload bukti transaksi" required>
                            </div>

                            <!-- Kegunaan API -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kegunaan API <span class="text-danger">*</span></label>
                                <input type="text" name="ket_nama" class="form-control"
                                       value="<?= $edit->ket_nama; ?>"
                                       placeholder="Ex: API ini digunakan untuk" required>
                            </div>

                            <!-- Method API -->
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Method API <span class="text-danger">*</span></label>
                                <select name="method" id="method" class="form-select" required>
                                    <option value="">- Pilih -</option>
                                    <?php
                                    $method = ['GET', 'POST', 'PUT', 'DELETE'];
                                    foreach($method as $row) : ?>
                                    <option value="<?= $row; ?>" <?= ($edit->method == $row) ? 'SELECTED' : ''; ?>>
                                        <?= $row; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- URL API -->
                            <div class="col-md-10 mb-3">
                                <label class="form-label">URL API <span class="text-danger">*</span></label>
                                <input type="text" name="url" class="form-control"
                                       value="<?= $edit->url; ?>"
                                       placeholder="https://api.example.com/endpoint" required>
                            </div>

                            <!-- Struktural -->
                            <div class="col-md-6 mb-3" id="struktural_form">
                                <label class="form-label">Struktural</label>
                                <select name="struktural" id="struktural" class="form-select">
                                    <option value="">- Pilih -</option>
                                    <?php
                                    $struktural = ['Params', 'Body'];
                                    foreach($struktural as $row) : ?>
                                    <option value="<?= $row; ?>" <?= ($edit->struktural == $row) ? 'SELECTED' : ''; ?>>
                                        <?= $row; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Permintaan -->
                            <div class="col-md-6 mb-3" id="permintaan">
                                <label class="form-label">Permintaan</label>
                                <select name="permintaan" class="form-select">
                                    <option value="">- Pilih -</option>
                                    <?php
                                    $permintaan = ['form-data', 'x-www-form-urlencoded', 'raw'];
                                    foreach($permintaan as $row) : ?>
                                    <option value="<?= $row; ?>" <?= ($edit->permintaan == $row) ? 'SELECTED' : ''; ?>>
                                        <?= $row; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Inputan Body -->
                            <div class="col-md-12 mb-3" id="inputan_body">
                                <label class="form-label">Inputan Body</label>
                                <textarea name="inputan" class="form-control" rows="4"
                                          placeholder="Masukkan struktur body request dalam format JSON atau sesuai kebutuhan"><?= trim($edit->inputan); ?></textarea>
                                <small class="text-muted">Contoh: {"name": "John", "email": "john@example.com"}</small>
                            </div>

                            <!-- Hasil API -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Hasil API <span class="text-danger">*</span></label>
                                <textarea name="hasil" class="form-control" rows="4"
                                          placeholder="Masukkan contoh response dari API" required><?= trim($edit->hasil); ?></textarea>
                                <small class="text-muted">Contoh response dalam format JSON atau sesuai kebutuhan</small>
                            </div>

                            <!-- Agreement Checkbox -->
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="agreement" required>
                                    <label class="form-check-label" for="agreement">
                                        Saya bersedia bertanggung jawab atas data yang telah diinputkan.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center">
                        <a href="<?= url('api/Documentation/list_api/'.$id_API); ?>" class="btn btn-danger">
                            <i class="bi bi-arrow-left"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-pencil"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <strong>Copyright &copy; 2014-2015 <a href="http://almsaeedstudio.com">Almsaeed Studio</a>.</strong> All rights reserved.
                </div>
                <div class="col-md-6 text-end">
                    <b>Version</b> 2.3.0
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            // Initial values from edit data
            var initialMethod = '<?= $edit->method; ?>';
            var initialStruktural = '<?= $edit->struktural; ?>';

            // Set initial visibility
            updateVisibility(initialMethod, initialStruktural);

            // Handle method dropdown change
            $('#method').change(function() {
                var method = $(this).val();
                var struktural = $('#struktural').val();
                updateVisibility(method, struktural);

                // Clear dependent fields if method is GET or DELETE
                if(method == 'GET' || method == 'DELETE') {
                    $('#struktural').val('');
                    $('select[name="permintaan"]').val('');
                    $('textarea[name="inputan"]').val('');
                }
            });

            // Handle struktural dropdown change
            $('#struktural').change(function() {
                var method = $('#method').val();
                var struktural = $(this).val();
                updateVisibility(method, struktural);

                // Clear dependent fields if struktural is not Body
                if(struktural != 'Body') {
                    $('select[name="permintaan"]').val('');
                    $('textarea[name="inputan"]').val('');
                }
            });

            // Function to update field visibility based on method and struktural
            function updateVisibility(method, struktural) {
                // Show struktural only for POST and PUT methods
                if(method === 'POST' || method === 'PUT') {
                    $('#struktural_form').show();

                    // Show permintaan and inputan_body only if struktural is Body
                    if(struktural === 'Body') {
                        $('#permintaan').show();
                        $('#inputan_body').show();
                    } else {
                        $('#permintaan').hide();
                        $('#inputan_body').hide();
                    }
                } else {
                    // Hide all for GET and DELETE
                    $('#struktural_form').hide();
                    $('#permintaan').hide();
                    $('#inputan_body').hide();
                }
            }
        });
    </script>
</body>
</html>

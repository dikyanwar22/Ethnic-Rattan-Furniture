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
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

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
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1.25rem;
        }

        .table-responsive {
            border-radius: 0.5rem;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #dee2e6;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .badge-method {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0.375rem;
            min-width: 70px;
            display: inline-block;
            text-align: center;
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

        /* Method badge colors */
        .bg-method-get {
            background-color: #0d6efd;
            color: white;
        }

        .bg-method-post {
            background-color: #198754;
            color: white;
        }

        .bg-method-put {
            background-color: #ffc107;
            color: #000;
        }

        .bg-method-delete {
            background-color: #dc3545;
            color: white;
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
                <h1><?= $name_api->nama; ?></h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="bi bi-house-door me-1"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Menu</a></li>
                        <li class="breadcrumb-item active"><?= $title; ?></li>
                    </ol>
                </nav>
            </div>

            <!-- Notifikasi -->
            @if(session('msg'))
                {!! session('msg') !!}
            @endif

            <!-- Main Card -->
            <div class="card">
                <div class="card-header">
                    <?php
                    $variable = isset($name_api->id) ? $name_api->id : '';
                    $par_id = base64_encode($variable);
                    $id_API = rawurlencode($par_id);
                    ?>
                    <a href="<?= url('api/Documentation/add_list_api/'.$id_API); ?>" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Data
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="10%">Method</th>
                                    <th width="8%">ID</th>
                                    <th width="30%">Judul</th>
                                    <th width="32%">URL</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($list_api->get() as $key => $row) :
                                    $params_id = base64_encode($row->id);
                                    $id = rawurlencode($params_id);

                                    // Determine badge color based on method
                                    $badgeClass = 'bg-secondary';
                                    if(isset($row->method)) {
                                        switch ($row->method) {
                                            case 'GET':
                                                $badgeClass = 'bg-method-get';
                                                break;
                                            case 'POST':
                                                $badgeClass = 'bg-method-post';
                                                break;
                                            case 'PUT':
                                                $badgeClass = 'bg-method-put';
                                                break;
                                            case 'DELETE':
                                                $badgeClass = 'bg-method-delete';
                                                break;
                                        }
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <span class="badge-method <?= $badgeClass; ?>">
                                            <?= $row->method; ?>
                                        </span>
                                    </td>
                                    <td><?= $row->id; ?></td>
                                    <td><?= $row->nama; ?></td>
                                    <td>
                                        <code class="text-muted"><?= $row->url; ?></code>
                                    </td>
                                    <td>
                                        <a href="<?= url('api/Documentation/edit_list_api/'.$id.'/'.$id_API); ?>"
                                           class="btn btn-primary btn-sm btn-action"
                                           data-bs-toggle="tooltip"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= url('api/Documentation/deleted_list_api/'.$row->id); ?>"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                                           class="btn btn-danger btn-sm btn-action"
                                           data-bs-toggle="tooltip"
                                           title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <a href="<?= url('api/Documentation/result/'.$id); ?>"
                                           class="btn btn-warning btn-sm btn-action"
                                           data-bs-toggle="tooltip"
                                           title="Lihat Detail">
                                            <i class="bi bi-search"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#example1').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
                },
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                order: [[1, 'asc']] // Sort by ID column
            });

            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>

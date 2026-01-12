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

    <meta name="csrf-token" content="{{ csrf_token() }}">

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

        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-title {
            font-weight: 600;
            color: #212529;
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

        .breadcrumb a {
            text-decoration: none !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('api/Documentation') }}">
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
                <h1><?= $title; ?></h1>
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
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal-insert">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Data
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="80%">Nama API</th>
                                    <th width="20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($api_data as $key => $row) :
                                    $params_id = base64_encode($row->id);
                                    $id = rawurlencode($params_id);
                                ?>
                                <tr>
                                    <td><?= $row->nama ?></td>
                                    <td>
                                        <button onclick="editModal('<?= $row->id; ?>')" class="btn btn-primary btn-sm btn-action">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="{{ url('api/Documentation/deleted_api/'.$row->id) }}"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                                           class="btn btn-danger btn-sm btn-action">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <a href="{{ url('api/Documentation/list_api/'.$id) }}"
                                           class="btn btn-warning btn-sm btn-action">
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

    <!-- Modal Insert -->
    <div class="modal fade" id="modal-insert" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('api/Documentation/api_add') }}" method="POST">
                    @csrf
                    @method('POST')
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama API</label>
                            <input name="nama" class="form-control" placeholder="Masukkan nama API" type="text" required>
                        </div>
                        <div class="form-check ms-2">
                            <input class="form-check-input" type="checkbox" value="1" name="agreement" id="agreement-add" required>
                            <label class="form-check-label" for="agreement-add">
                                Saya bersedia bertanggung jawab atas data yang telah diinputkan.
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="ViewEditModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('api/Documentation/api_edit') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Ubah Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input name="id" id="id-edit" type="hidden" required>
                        <div class="mb-3">
                            <label class="form-label">Nama API</label>
                            <input name="nama" id="nama-edit" class="form-control" placeholder="Masukkan nama API" type="text" required>
                        </div>
                        <div class="form-check ms-2">
                            <input class="form-check-input" type="checkbox" value="1" name="agreement" id="agreement-edit" required>
                            <label class="form-check-label" for="agreement-edit">
                                Saya bersedia bertanggung jawab atas data yang telah diinputkan.
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Submit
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
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        function editModal(id) {
            $.ajax({
                url: `/api/Documentation/editModal/${id}`,
                type: "GET",
                dataType: 'json',
                cache: false,
                success: function(response) {
                    $('#id-edit').val(response.id);
                    $('#nama-edit').val(response.nama);
                    var modal = new bootstrap.Modal(document.getElementById('ViewEditModal'));
                    modal.show();
                }
            });
        }

        $(document).ready(function() {
            $('#example1').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
                },
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]]
            });
        });
    </script>
</body>
</html>

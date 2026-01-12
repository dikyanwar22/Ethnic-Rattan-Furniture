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
<!-- Prism.js for Code Highlighting -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet">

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

        .breadcrumb a {
            text-decoration: none !important;
        }

        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1.25rem;
            font-weight: 600;
        }

        .method-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
        }

        .info-row {
            display: flex;
            margin-bottom: 0.75rem;
        }

        .info-label {
            width: 120px;
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            flex: 1;
            color: #212529;
        }

        pre {
            background: #2d2d2d;
            color: #ccc;
            border-radius: 0.5rem;
            padding: 1.25rem;
            overflow-x: auto;
            margin: 0;
        }

        pre code {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .url-display {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            font-family: monospace;
            color: #212529;
            word-break: break-all;
        }

        footer {
            background: white;
            border-top: 1px solid #e9ecef;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }

        section {
            margin-bottom: 2rem;
        }

        section h4 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 1rem;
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

            <!-- Main Content -->
<div class="card">
<div class="card-body">
<!-- Introduction Section -->
<section id="introduction">
<h2 class="mb-3"><?= $v->nama; ?></h2>
<p class="text-muted"><?= $v->ket_nama; ?></p>
</section>

                    <!-- Method and URL Section -->
<?php
                    if(isset($v->method)) {
                        $color = '';
                        $bgColor = '';
                        switch ($v->method) {
                            case 'GET':
                                $color = 'primary';
                                $bgColor = 'bg-primary';
                                break;
                            case 'DELETE':
                                $color = 'danger';
                                $bgColor = 'bg-danger';
                                break;
                            case 'PUT':
                                $color = 'warning';
                                $bgColor = 'bg-warning';
                                break;
                            default:
                                $color = 'success';
                                $bgColor = 'bg-success';
                                break;
                        }
                    }
                    ?>
<section id="endpoint">
<span class="method-badge <?= $bgColor; ?> text-white"><?= $v->method; ?></span>
<div class="mt-3">
<div class="url-display"><?= $v->url; ?></div>
</div>
</section>

                    <!-- Details Section -->
<section id="details">
<div class="info-row">
<div class="info-label">Struktural</div>
<div class="info-value">: <?= $v->struktural; ?></div>
</div>

                        <?php if (in_array($v->method, ['POST', 'PUT'])) : ?>
<div class="info-row">
<div class="info-label">Permintaan</div>
<div class="info-value">: <?= $v->permintaan; ?></div>
</div>
<?php endif; ?>
</section>

                    <!-- Request Body Section -->
<?php if (in_array($v->method, ['POST', 'PUT'])) : ?>
<section id="request-body">
<h4><i class="bi bi-arrow-up-circle me-2"></i>Inputan</h4>
<div class="card">
<div class="card-body p-0">
<pre><code class="language-json"><?= htmlspecialchars($v->inputan); ?></code></pre>
</div>
</div>
</section>
<?php endif; ?>

                    <!-- Response Section -->
<section id="response">
<h4><i class="bi bi-arrow-down-circle me-2"></i>Hasil</h4>
<div class="card">
<div class="card-body p-0">
<pre><code class="language-json"><?= htmlspecialchars($v->hasil); ?></code></pre>
</div>
</div>
</section>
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
<!-- Prism.js for Code Highlighting -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-json.min.js"></script>
</body>
</html>

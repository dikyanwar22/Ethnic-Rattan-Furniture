<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Ubah Menu' }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74a3b;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.25rem 1.5rem;
            border-bottom: none;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #d1d3e2;
            padding: 0.625rem 0.875rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #224abe 100%);
            border: none;
            border-radius: 8px;
            padding: 0.625rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #60616f 100%);
            border: none;
            border-radius: 8px;
            padding: 0.625rem 1.5rem;
            font-weight: 500;
        }

        .checkbox-group {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 1.25rem;
            border: 1px solid #e3e6f0;
        }

        .form-check {
            padding: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .form-check-input {
            width: 1.25rem;
            height: 1.25rem;
            margin-top: 0.125rem;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            margin-left: 0.5rem;
            cursor: pointer;
            font-weight: 500;
        }

        .required {
            color: var(--danger-color);
        }

        .form-text {
            font-size: 0.875rem;
            color: #858796;
        }

        .status-section {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            border-radius: 8px;
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-layer-group me-2"></i>Module Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('menu') }}">
                            <i class="fas fa-bars me-1"></i>Menu
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>{{ $title ?? 'Ubah Menu' }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('menu_update') }}" method="POST" id="menuForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="menu_id" name="menu_id" value="{{ $e->id }}">

                            <!-- Nama Menu -->
                            <div class="mb-4">
                                <label for="menu" class="form-label">
                                    Nama Menu <span class="required">*</span>
                                </label>
                                <input type="text"
                                       class="form-control"
                                       id="menu"
                                       name="menu"
                                       value="{{ $e->nama }}"
                                       placeholder="Masukkan nama menu"
                                       required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Nama menu yang akan ditampilkan
                                </div>
                            </div>

                            <!-- URI -->
                            <div class="mb-4">
                                <label for="uri" class="form-label">
                                    URI <span class="required">*</span>
                                </label>
                                <input type="text"
                                       class="form-control"
                                       id="uri"
                                       name="uri"
                                       value="{{ $e->uri }}"
                                       placeholder="Contoh: /dashboard"
                                       required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>URL path untuk menu ini
                                </div>
                            </div>

                            <!-- Icon -->
                            <div class="mb-4">
                                <label for="icon" class="form-label">
                                    Icon <span class="required">*</span>
                                </label>
                                <input type="text"
                                       class="form-control"
                                       id="icon"
                                       name="icon"
                                       value="{{ $e->icon }}"
                                       placeholder="Contoh: fas fa-home"
                                       required>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Gunakan Font Awesome class (cek di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a>)
                                </div>
                            </div>

                            <!-- Tipe Menu -->
                            <div class="mb-4">
                                <label for="tipe" class="form-label">
                                    Tipe Menu <span class="required">*</span>
                                </label>
                                <select class="form-select" id="tipe" name="tipe" required>
                                    <option value="">-- Pilih Tipe Menu --</option>
                                    <option value="dropdown" {{ $e->tipe == 'dropdown' ? 'selected' : '' }}>
                                        Dropdown (Memiliki Sub Menu)
                                    </option>
                                    <option value="menu" {{ $e->tipe == 'menu' ? 'selected' : '' }}>
                                        Link (Tanpa Sub Menu)
                                    </option>
                                </select>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Pilih "Dropdown" jika menu ini memiliki sub menu
                                </div>
                            </div>

                            <!-- Hak Akses (Level) -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Hak Akses Level <span class="required">*</span>
                                </label>
                                <div class="checkbox-group">
                                    @php
                                        $selectedLevels = explode(',', $e->level_id);
                                    @endphp
                                    @foreach($level as $l)
                                    <div class="form-check">
                                        <input class="form-check-input hak-akses-checkbox"
                                               type="checkbox"
                                               name="hak_akses[]"
                                               value="{{ $l->id }}"
                                               id="level{{ $l->id }}"
                                               {{ in_array($l->id, $selectedLevels) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="level{{ $l->id }}">
                                            {{ $l->nama }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="error-message" id="hakAksesError">
                                    <i class="fas fa-exclamation-circle me-1"></i>Silakan pilih minimal 1 hak akses level!
                                </div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>Pilih level yang memiliki akses ke menu ini (minimal 1)
                                </div>
                            </div>

                            <!-- Status Delete (Show/Hide) -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Status Menu <span class="required">*</span>
                                </label>
                                <div class="status-section">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               id="statusSwitch"
                                               {{ $e->deleted == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="statusSwitch" id="statusLabel">
                                            <i class="fas fa-eye me-1"></i>
                                            <span id="statusText">{{ $e->deleted == '0' ? 'Menu Ditampilkan (Active)' : 'Menu Disembunyikan (Hidden)' }}</span>
                                        </label>
                                    </div>
                                    <input type="hidden" name="deleted" id="deletedInput" value="{{ $e->deleted }}">
                                    <small class="text-muted d-block mt-2">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Toggle untuk menampilkan/menyembunyikan menu di sistem
                                    </small>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex gap-2 justify-content-end mt-4">
                                <a href="{{ route('menu') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Status Switch Handler
        document.getElementById('statusSwitch').addEventListener('change', function() {
            const deletedInput = document.getElementById('deletedInput');
            const statusText = document.getElementById('statusText');
            const icon = this.parentElement.querySelector('i');

            if (this.checked) {
                deletedInput.value = '0';
                statusText.textContent = 'Menu Ditampilkan (Active)';
                icon.className = 'fas fa-eye me-1';
            } else {
                deletedInput.value = '1';
                statusText.textContent = 'Menu Disembunyikan (Hidden)';
                icon.className = 'fas fa-eye-slash me-1';
            }
        });

        // Form validation
        document.getElementById('menuForm').addEventListener('submit', function(event) {
            let isValid = true;
            const errorMessage = document.getElementById('hakAksesError');

            // Validasi checkbox hak akses
            const checkboxes = document.querySelectorAll('input[name="hak_akses[]"]:checked');

            if (checkboxes.length === 0) {
                event.preventDefault();
                errorMessage.style.display = 'block';
                isValid = false;

                // Scroll ke error
                errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                errorMessage.style.display = 'none';
            }

            // Validasi HTML5
            if (!this.checkValidity()) {
                event.preventDefault();
                isValid = false;
            }

            return isValid;
        });

        // Hide error saat checkbox diklik
        document.querySelectorAll('.hak-akses-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('input[name="hak_akses[]"]:checked');
                const errorMessage = document.getElementById('hakAksesError');

                if (checkboxes.length > 0) {
                    errorMessage.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

@extends('layout.default')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-shield-alt mr-2"></i>Role Employee</h1>
                    <small class="text-muted">Kelola level / role anggota tim.</small>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- Notifikasi --}}
            <div id="alertBox" style="display:none"></div>

            <div class="row">

                {{-- Form Add / Edit --}}
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title" id="formTitle">
                                <i class="fas fa-plus-circle mr-1"></i>Tambah Role
                            </h3>
                        </div>
                        <div class="card-body">
                            <input type="hidden" id="editId" value="">

                            <div class="form-group">
                                <label>Nama Role <span class="text-danger">*</span></label>
                                <input type="text" id="namaInput" class="form-control"
                                       placeholder="Contoh: Project Manager">
                                <small class="text-danger d-none" id="namaError"></small>
                            </div>

                            <div class="d-flex">
                                <button class="btn btn-primary mr-2" id="btnSave">
                                    <i class="fas fa-save mr-1"></i>Simpan
                                </button>
                                <button class="btn btn-secondary d-none" id="btnCancel">
                                    <i class="fas fa-times mr-1"></i>Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Data --}}
                <div class="col-md-8">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-1"></i>Daftar Role</h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width:200px">
                                    <input type="text" id="searchInput" class="form-control"
                                           placeholder="Cari role...">
                                    <div class="input-group-append">
                                        <button class="btn btn-default" id="clearSearch">
                                            <i class="fas fa-times text-muted"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-hover table-sm mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="40">#</th>
                                        <th>Nama Role</th>
                                        <th width="80" class="text-center">User</th>
                                        <th width="120">Dibuat Oleh</th>
                                        <th width="100" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="roleTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-spinner fa-spin"></i> Memuat...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer py-2">
                            <div class="row align-items-center">
                                <div class="col-sm-4">
                                    <small class="text-muted" id="totalInfo"></small>
                                </div>
                                <div class="col-sm-8">
                                    <ul class="pagination pagination-sm justify-content-end mb-0"
                                        id="paginationLinks"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-trash mr-1"></i>Hapus Role</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <p>Hapus role <strong id="deleteRoleName"></strong>?</p>
                <small class="text-muted">Role yang masih dipakai employee tidak bisa dihapus.</small>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger btn-sm" id="btnConfirmDelete">
                    <i class="fas fa-trash mr-1"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    var currentPage  = 1;
    var searchTimer  = null;
    var deleteId     = null;

    // =====================
    // LOAD DATA
    // =====================
    function loadRoles() {
        var search  = $('#searchInput').val().trim();
        var perPage = 10;

        $('#roleTableBody').html(
            '<tr><td colspan="5" class="text-center py-4">' +
            '<i class="fas fa-spinner fa-spin"></i> Memuat...</td></tr>'
        );

        $.ajax({
            url: '{{ url("Menu/team/role/data") }}',
            method: 'GET',
            data: { page: currentPage, per_page: perPage, search: search },
            success: function (res) {
                if (res.status !== 'success' || res.data.length === 0) {
                    $('#roleTableBody').html(
                        '<tr><td colspan="5" class="text-center py-4 text-muted">' +
                        '<i class="fas fa-inbox mr-1"></i>Tidak ada data.</td></tr>'
                    );
                    $('#totalInfo').text('');
                    $('#paginationLinks').html('');
                    return;
                }

                // Semua looping di JS
                var html = '';
                var no   = (res.page - 1) * res.per_page + 1;

                $.each(res.data, function (i, row) {
                    html += '<tr>';
                    html += '<td class="align-middle">' + (no + i) + '</td>';
                    html += '<td class="align-middle"><strong>' + escHtml(row.nama) + '</strong></td>';
                    html += '<td class="text-center align-middle">';
                    html += '  <span class="badge badge-' + (row.total_user > 0 ? 'primary' : 'secondary') + '">';
                    html += row.total_user + ' user</span>';
                    html += '</td>';
                    html += '<td class="align-middle text-sm">' + escHtml(row.created_username || '-') + '</td>';
                    html += '<td class="text-center align-middle">';
                    html += '  <button class="btn btn-xs btn-outline-warning btn-edit mr-1" ';
                    html += '    data-id="' + row.id + '" data-nama="' + escAttr(row.nama) + '" title="Edit">';
                    html += '    <i class="fas fa-edit"></i>';
                    html += '  </button>';
                    // html += '  <button class="btn btn-xs btn-outline-danger btn-delete" ';
                    // html += '    data-id="' + row.id + '" data-nama="' + escAttr(row.nama) + '" title="Hapus">';
                    // html += '    <i class="fas fa-trash"></i>';
                    // html += '  </button>';
                    html += '</td>';
                    html += '</tr>';
                });

                $('#roleTableBody').html(html);

                // Info
                var from = (res.page - 1) * res.per_page + 1;
                var to   = Math.min(res.page * res.per_page, res.total);
                $('#totalInfo').text(from + '–' + to + ' dari ' + res.total + ' role');

                renderPagination(res.page, res.last_page);
            },
            error: function () {
                $('#roleTableBody').html(
                    '<tr><td colspan="5" class="text-center py-4 text-danger">' +
                    '<i class="fas fa-exclamation-triangle mr-1"></i>Gagal memuat data.</td></tr>'
                );
            }
        });
    }

    // =====================
    // PAGINATION
    // =====================
    function renderPagination(current, last) {
        if (last <= 1) { $('#paginationLinks').html(''); return; }

        var html  = '';
        var start = Math.max(1, current - 2);
        var end   = Math.min(last, current + 2);

        html += '<li class="page-item ' + (current === 1 ? 'disabled' : '') + '">';
        html += '<a class="page-link page-btn" data-page="' + (current - 1) + '" href="#"><i class="fas fa-chevron-left"></i></a></li>';

        if (start > 1) {
            html += '<li class="page-item"><a class="page-link page-btn" data-page="1" href="#">1</a></li>';
            if (start > 2) html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
        }

        for (var p = start; p <= end; p++) {
            html += '<li class="page-item ' + (p === current ? 'active' : '') + '">';
            html += '<a class="page-link page-btn" data-page="' + p + '" href="#">' + p + '</a></li>';
        }

        if (end < last) {
            if (end < last - 1) html += '<li class="page-item disabled"><span class="page-link">…</span></li>';
            html += '<li class="page-item"><a class="page-link page-btn" data-page="' + last + '" href="#">' + last + '</a></li>';
        }

        html += '<li class="page-item ' + (current === last ? 'disabled' : '') + '">';
        html += '<a class="page-link page-btn" data-page="' + (current + 1) + '" href="#"><i class="fas fa-chevron-right"></i></a></li>';

        $('#paginationLinks').html(html);
    }

    // =====================
    // STORE / UPDATE
    // =====================
    $('#btnSave').on('click', function () {
        var id   = $('#editId').val();
        var nama = $('#namaInput').val().trim();

        // Reset error
        $('#namaError').addClass('d-none').text('');
        $('#namaInput').removeClass('is-invalid');

        if (!nama) {
            $('#namaInput').addClass('is-invalid');
            $('#namaError').removeClass('d-none').text('Nama role tidak boleh kosong.');
            return;
        }

        var url    = id ? '{{ url("Menu/team/role/update") }}/' + id : '{{ url("Menu/team/role/store") }}';
        var btn    = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Menyimpan...');

        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                nama: nama
            },
            success: function (res) {
                showAlert('success', res.message);
                resetForm();
                currentPage = 1;
                loadRoles();
            },
            error: function (xhr) {
                var msg = 'Terjadi kesalahan.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors && xhr.responseJSON.errors.nama) {
                        msg = xhr.responseJSON.errors.nama[0];
                        $('#namaInput').addClass('is-invalid');
                        $('#namaError').removeClass('d-none').text(msg);
                        return;
                    }
                    msg = xhr.responseJSON.message || msg;
                }
                showAlert('danger', msg);
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-save mr-1"></i>Simpan');
            }
        });
    });

    // =====================
    // TOMBOL EDIT (delegasi)
    // =====================
    $(document).on('click', '.btn-edit', function () {
        var id   = $(this).data('id');
        var nama = $(this).data('nama');

        $('#editId').val(id);
        $('#namaInput').val(nama).focus();
        $('#formTitle').html('<i class="fas fa-edit mr-1"></i>Edit Role');
        $('#btnCancel').removeClass('d-none');
        $('#namaInput').removeClass('is-invalid');
        $('#namaError').addClass('d-none');
    });

    // =====================
    // BATAL EDIT
    // =====================
    $('#btnCancel').on('click', function () {
        resetForm();
    });

    function resetForm() {
        $('#editId').val('');
        $('#namaInput').val('');
        $('#formTitle').html('<i class="fas fa-plus-circle mr-1"></i>Tambah Role');
        $('#btnCancel').addClass('d-none');
        $('#namaInput').removeClass('is-invalid');
        $('#namaError').addClass('d-none');
    }

    // =====================
    // TOMBOL HAPUS (delegasi)
    // =====================
    $(document).on('click', '.btn-delete', function () {
        deleteId = $(this).data('id');
        $('#deleteRoleName').text($(this).data('nama'));
        $('#modalDelete').modal('show');
    });

    $('#btnConfirmDelete').on('click', function () {
        if (!deleteId) return;

        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Menghapus...');

        $.ajax({
            url: '{{ url("Menu/team/role/delete") }}/' + deleteId,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function (res) {
                $('#modalDelete').modal('hide');
                showAlert('success', res.message);
                loadRoles();
            },
            error: function (xhr) {
                $('#modalDelete').modal('hide');
                var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Gagal menghapus role.';
                showAlert('danger', msg);
            },
            complete: function () {
                btn.prop('disabled', false).html('<i class="fas fa-trash mr-1"></i>Hapus');
                deleteId = null;
            }
        });
    });

    // =====================
    // SEARCH
    // =====================
    $('#searchInput').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            currentPage = 1;
            loadRoles();
        }, 400);
    });

    $('#clearSearch').on('click', function () {
        $('#searchInput').val('');
        currentPage = 1;
        loadRoles();
    });

    // =====================
    // PAGINATION KLIK
    // =====================
    $(document).on('click', '.page-btn', function (e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'));
        if (!page || page === currentPage) return;
        currentPage = page;
        loadRoles();
    });

    // =====================
    // HELPER
    // =====================
    function showAlert(type, msg) {
        $('#alertBox').removeClass().addClass('alert alert-' + type + ' alert-dismissible')
            .html('<i class="fas fa-' + (type === 'success' ? 'check' : 'times') + '-circle mr-1"></i>' +
                msg + '<button type="button" class="close" data-dismiss="alert">&times;</button>')
            .show();

        // Auto hide setelah 4 detik
        setTimeout(function () { $('#alertBox').fadeOut(); }, 4000);
    }

    function escHtml(str) {
        return $('<div>').text(str).html();
    }

    function escAttr(str) {
        return String(str).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    // Load awal
    loadRoles();
});
</script>
@endpush

@extends('layout.default')

@section('content')

<link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('adminlte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

<script src="{{ asset('adminlte/plugins/select2/js/select2.full.min.js') }}"></script>

<div class="content-wrapper">
    @include('layout.breadcrumb')

    <section class="content">
        <div class="container-fluid">

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-plus-circle"></i> Tambah Task Baru
                    </h3>
                </div>

                <form method="POST" action="#">
                    @csrf

                    <div class="card-body">
                        <div class="row">

                            <!-- JUDUL TASK -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Judul Task</label>
                                    <input type="text" class="form-control" placeholder="Contoh: Buat Dashboard Admin">
                                </div>
                            </div>

                            <!-- TIM -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tim</label>
                                    <select class="form-control">
                                        <option value="">-- Pilih Tim --</option>
                                        <option>Frontend</option>
                                        <option>Backend</option>
                                        <option>QA</option>
                                    </select>
                                </div>
                            </div>

                            <!-- ANGGOTA -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Anggota Task</label>
                                    <select name="users[]" class="form-control select2" multiple
                                            data-placeholder="Pilih satu atau lebih anggota">
                                        <option value="1">John Doe — Frontend</option>
                                        <option value="2">Jane Smith — Backend</option>
                                        <option value="3">Michael — QA</option>
                                    </select>
                                </div>
                            </div>

                            <!-- STATUS -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control">
                                        <option value="todo">To Do</option>
                                        <option value="progress">In Progress</option>
                                        <option value="done">Done</option>
                                    </select>
                                </div>
                            </div>

                            <!-- PRIORITAS -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Prioritas</label>
                                    <select class="form-control">
                                        <option>Low</option>
                                        <option>Medium</option>
                                        <option>High</option>
                                    </select>
                                </div>
                            </div>

                            <!-- MULAI -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" class="form-control">
                                </div>
                            </div>

                            <!-- DEADLINE -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Deadline</label>
                                    <input type="date" class="form-control">
                                </div>
                            </div>

                            <!-- DESKRIPSI -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Deskripsi / Catatan Task</label>
                                    <textarea class="form-control" rows="4"
                                        placeholder="Tuliskan detail task di sini..."></textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- FOOTER -->
                    <div class="card-footer border-0 p-0"
                         style="background: transparent !important;">
                        <div class="d-flex justify-content-between p-3">
                            <a href="#" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Task
                            </button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('.select2').select2({
        theme: 'bootstrap4'
    });
});
</script>
@endpush

@extends('layout.default')

@section('content')
<div class="content-wrapper">

@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tim</h5>

            <a href="#" class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus"></i> Tambah Anggota
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="text" class="form-control form-control-sm"
                           placeholder="Cari nama anggota...">
                </div>

                <div class="col-md-4 mb-2 mb-md-0">
                    <select class="form-control form-control-sm">
                        <option value="">Jabatan</option>
                        <option>Project Manager</option>
                        <option>Backend Developer</option>
                        <option>Frontend Developer</option>
                        <option>UI/UX Designer</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <select class="form-control form-control-sm">
                        <option value="">Status</option>
                        <option>Aktif</option>
                        <option>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- TEAM LIST --}}
    <div class="row">

        {{-- CARD MEMBER --}}
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-widget widget-user">
                <div class="widget-user-header bg-primary">
                    <h6 class="widget-user-username">John Doe</h6>
                    <h6 class="widget-user-desc">Project Manager</h6>
                </div>
                <div class="widget-user-image">
                    <img class="img-circle elevation-2"
                         src="{{ asset('adminlte/dist/img/user1-128x128.jpg') }}"
                         alt="User Avatar">
                </div>
                <div class="card-footer bg-white">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Project</small>
                            <h6 class="mb-0">8</h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Task</small>
                            <h6 class="mb-0">32</h6>
                        </div>
                    </div>

                    <div class="text-center mt-2">
                        <span class="badge badge-success">Aktif</span>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-xs btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD MEMBER --}}
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-widget widget-user">
                <div class="widget-user-header bg-info">
                    <h6 class="widget-user-username">Sarah Anderson</h6>
                    <h6 class="widget-user-desc">UI/UX Designer</h6>
                </div>
                <div class="widget-user-image">
                    <img class="img-circle elevation-2"
                         src="{{ asset('adminlte/dist/img/user3-128x128.jpg') }}"
                         alt="User Avatar">
                </div>
                <div class="card-footer bg-white">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Project</small>
                            <h6 class="mb-0">5</h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Task</small>
                            <h6 class="mb-0">21</h6>
                        </div>
                    </div>

                    <div class="text-center mt-2">
                        <span class="badge badge-success">Aktif</span>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-xs btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD MEMBER --}}
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card card-widget widget-user">
                <div class="widget-user-header bg-secondary">
                    <h6 class="widget-user-username">Mike Kim</h6>
                    <h6 class="widget-user-desc">Backend Developer</h6>
                </div>
                <div class="widget-user-image">
                    <img class="img-circle elevation-2"
                         src="{{ asset('adminlte/dist/img/user8-128x128.jpg') }}"
                         alt="User Avatar">
                </div>
                <div class="card-footer bg-white">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Project</small>
                            <h6 class="mb-0">6</h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Task</small>
                            <h6 class="mb-0">28</h6>
                        </div>
                    </div>

                    <div class="text-center mt-2">
                        <span class="badge badge-warning">Cuti</span>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-xs btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" class="btn btn-xs btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- pagination -->
    <div class="card-footer border-0 p-0" style="background: transparent !important;">
        <div class="row justify-content-center">
            <div class="col-auto">
                <ul class="pagination pagination-sm m-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">«</a>
                    </li>

                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">»</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- pagination -->

</div>
</section>
</div>
@endsection

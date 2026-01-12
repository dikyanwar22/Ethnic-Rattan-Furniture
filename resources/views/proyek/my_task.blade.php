@extends('layout.default')

@section('content')
<div class="content-wrapper">

@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Semua Tugas</h5>

            <a href="#" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Tugas
            </a>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row">
                <div class="col-md-4 mb-2 mb-md-0">
                    <input type="text" class="form-control form-control-sm"
                           placeholder="Cari task...">
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <select class="form-control form-control-sm">
                        <option value="">Status</option>
                        <option>Open</option>
                        <option>On Progress</option>
                        <option>Done</option>
                    </select>
                </div>

                <div class="col-md-3 mb-2 mb-md-0">
                    <select class="form-control form-control-sm">
                        <option value="">Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select class="form-control form-control-sm">
                        <option value="">Assigned</option>
                        <option>John Doe</option>
                        <option>Sarah</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- TASK LIST --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-sm mb-0">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>Task</th>
                        <th width="140">Assigned</th>
                        <th width="120">Deadline</th>
                        <th width="120">Progress</th>
                        <th width="120">Status</th>
                        <th width="80" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <strong>Design Homepage UI</strong><br>
                            <small class="text-muted">Project: Website Redesign</small>
                        </td>
                        <td>Sarah</td>
                        <td>12 Jan 2026</td>
                        <td>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-warning">On Progress</span>
                        </td>
                        <td class="text-center">
                            <a href="#" class="text-primary mr-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="#" class="text-info mr-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" class="text-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>
                            <strong>API Authentication</strong><br>
                            <small class="text-muted">Project: Mobile App</small>
                        </td>
                        <td>Mike</td>
                        <td>10 Jan 2026</td>
                        <td>
                            <div class="progress progress-xs">
                                <div class="progress-bar bg-success" style="width: 100%"></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-success">Done</span>
                        </td>
                        <td class="text-center">
                            <a href="#" class="text-primary mr-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="#" class="text-info mr-2">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" class="text-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-footer bg-white border-0">
            <ul class="pagination pagination-sm m-0 float-right">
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
</section>
</div>
@endsection

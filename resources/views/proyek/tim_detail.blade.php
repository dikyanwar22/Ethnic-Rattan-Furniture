@extends('layout.default')

@section('content')
<div class="content-wrapper">
    @include('layout.breadcrumb')

    <section class="content">
        <div class="container-fluid">

            <!-- PROFILE -->
            <div class="card card-outline card-primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="https://ui-avatars.com/api/?name=John+Doe&background=0D6EFD&color=fff"
                                 class="img-circle elevation-2"
                                 width="120"
                                 alt="User Image">
                        </div>
                        <div class="col-md-6">
                            <h4 class="mb-1"><strong>John Doe</strong></h4>
                            <p class="mb-1 text-muted">Frontend Developer</p>
                            <span class="badge badge-success">Active</span>
                        </div>
                        <div class="col-md-4 text-md-right mt-3 mt-md-0">
                            <a href="#" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit Anggota
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIC -->
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>24</h3>
                            <p>Total Task</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>15</h3>
                            <p>Done</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>7</h3>
                            <p>In Progress</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>2</h3>
                            <p>Overdue</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TASK LIST -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Daftar Task
                    </h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Project</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Deadline</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Implement Dashboard UI</td>
                                <td>Website Redesign</td>
                                <td><span class="badge badge-danger">High</span></td>
                                <td><span class="badge badge-warning">In Progress</span></td>
                                <td class="text-danger">12 Jan 2026</td>
                            </tr>
                            <tr>
                                <td>Fix Responsive Bug</td>
                                <td>Website Redesign</td>
                                <td><span class="badge badge-warning">Medium</span></td>
                                <td><span class="badge badge-success">Done</span></td>
                                <td>10 Jan 2026</td>
                            </tr>
                            <tr>
                                <td>Create Component Button</td>
                                <td>Design System</td>
                                <td><span class="badge badge-info">Low</span></td>
                                <td><span class="badge badge-secondary">To Do</span></td>
                                <td>15 Jan 2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION (TENGAH & TANPA BACKGROUND) -->
                <div class="card-footer border-0 p-0"
                     style="background: transparent !important;">
                    <div class="d-flex justify-content-center my-3">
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
                <!-- END PAGINATION -->

            </div>

        </div>
    </section>
</div>
@endsection

@extends('layout.default')

@section('content')
<div class="content-wrapper">

@include('layout.breadcrumb')

<section class="content pt-3">
<div class="container-fluid">

{{-- PROJECT HEADER --}}
<div class="card bg-primary">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3>
                    Website Redesign
                    <span class="badge badge-success">Aktif</span>
                </h3>
                <p class="mb-2 opacity-75">
                    Redesign landing page dan dashboard untuk meningkatkan user experience
                </p>

                <div class="row">
                    <div class="col-md-4">
                        <small>Project Manager</small><br>
                        <strong>John Doe</strong>
                    </div>
                    <div class="col-md-4">
                        <small>Deadline</small><br>
                        <strong>15 Januari 2026</strong>
                    </div>
                    <div class="col-md-4">
                        <small>Budget</small><br>
                        <strong>$45,000</strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-center">
                <h1 class="mb-0">75%</h1>
                <small>Complete</small>
            </div>
        </div>
    </div>
</div>

{{-- STATISTIC --}}
<div class="row mt-3">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>48</h3>
                <p>Total Tugas</p>
            </div>
            <div class="icon"><i class="fas fa-list"></i></div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>36</h3>
                <p>Selesai</p>
            </div>
            <div class="icon"><i class="fas fa-check"></i></div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>8</h3>
                <p>Progress</p>
            </div>
            <div class="icon"><i class="fas fa-spinner"></i></div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>4</h3>
                <p>Terlambat</p>
            </div>
            <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
    </div>
</div>

{{-- TABS --}}
<div class="card">
<div class="card-header p-2">
<ul class="nav nav-pills">
    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#overview">Ringkasan</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tasks">Tugas</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#team">Tim</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#timeline">Timeline</a></li>
    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#files">File</a></li>
</ul>
</div>

<div class="card-body">
<div class="tab-content">

{{-- OVERVIEW --}}
<div class="tab-pane active" id="overview">

    <div class="row">
        <div class="col-md-8">
            <h6 class="font-weight-bold mb-2">Deskripsi Proyek</h6>
            <p class="text-muted">
                Proyek ini bertujuan melakukan redesign landing page dan dashboard
                untuk meningkatkan pengalaman pengguna dan konversi.
            </p>

            <h6 class="font-weight-bold mt-4 mb-2">Tujuan</h6>
            <ul class="pl-3">
                <li>Meningkatkan user experience</li>
                <li>Mempercepat alur navigasi</li>
                <li>Optimasi tampilan mobile</li>
            </ul>
        </div>

        <div class="col-md-4">
            <div class="info-box bg-light">
                <span class="info-box-icon bg-primary">
                    <i class="fas fa-info-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Status Proyek</span>
                    <span class="info-box-number">Aktif</span>
                    <small>Berjalan sesuai jadwal</small>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- TASKS --}}
<div class="tab-pane" id="tasks">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalTambahAktivitas">
      <i class="fas fa-plus"></i> Tambah Aktivitas
    </button>
  </div>
    <div class="callout callout-danger">
        <strong>Review UI Design Homepage</strong><br>
        Priority: High — Deadline hari ini
    </div>

    <div class="callout callout-warning">
        <strong>Implementasi Dashboard Components</strong><br>
        Priority: Medium
    </div>
</div>

{{-- TEAM --}}
<div class="tab-pane" id="team">

    <div class="row">
        {{-- MEMBER --}}
        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-body box-profile text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('adminlte/dist/img/user1-128x128.jpg') }}"
                         alt="User profile picture">

                    <h6 class="profile-username mt-2 mb-0">John Doe</h6>
                    <small class="text-muted">Project Manager</small>

                    <ul class="list-group list-group-unbordered mt-3 mb-0">
                        <li class="list-group-item px-0">
                            <b>Tugas</b> <span class="float-right">12</span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Status</b>
                            <span class="badge badge-success float-right">Aktif</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- MEMBER --}}
        <div class="col-md-4">
            <div class="card card-outline card-info">
                <div class="card-body box-profile text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('adminlte/dist/img/user8-128x128.jpg') }}"
                         alt="User profile picture">

                    <h6 class="profile-username mt-2 mb-0">Sarah Anderson</h6>
                    <small class="text-muted">UI / UX Designer</small>

                    <ul class="list-group list-group-unbordered mt-3 mb-0">
                        <li class="list-group-item px-0">
                            <b>Tugas</b> <span class="float-right">8</span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Status</b>
                            <span class="badge badge-warning float-right">On Progress</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- MEMBER --}}
        <div class="col-md-4">
            <div class="card card-outline card-success">
                <div class="card-body box-profile text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ asset('adminlte/dist/img/user3-128x128.jpg') }}"
                         alt="User profile picture">

                    <h6 class="profile-username mt-2 mb-0">Mike Kim</h6>
                    <small class="text-muted">Backend Developer</small>

                    <ul class="list-group list-group-unbordered mt-3 mb-0">
                        <li class="list-group-item px-0">
                            <b>Tugas</b> <span class="float-right">15</span>
                        </li>
                        <li class="list-group-item px-0">
                            <b>Status</b>
                            <span class="badge badge-success float-right">Aktif</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>


{{-- TIMELINE --}}
<div class="tab-pane" id="timeline">
    <div class="timeline">
        <div>
            <i class="fas fa-check bg-success"></i>
            <div class="timeline-item">
                <span class="time">3 Jan 2026</span>
                <h3 class="timeline-header">User Research selesai</h3>
            </div>
        </div>

        <div>
            <i class="fas fa-upload bg-info"></i>
            <div class="timeline-item">
                <span class="time">4 Jan 2026</span>
                <h3 class="timeline-header">File requirements ditambahkan</h3>
            </div>
        </div>
    </div>
</div>

{{-- FILES --}}
<div class="tab-pane" id="files">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0 font-weight-bold">File Proyek</h6>
        <button class="btn btn-sm btn-primary">
            <i class="fas fa-upload"></i> Upload File
        </button>
    </div>

    <div class="card card-outline card-primary">
        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama File</th>
                        <th width="120">Ukuran</th>
                        <th width="160">Tanggal</th>
                        <th width="80" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <i class="far fa-file-pdf text-danger"></i>
                            Project-Requirement.pdf
                        </td>
                        <td>2.4 MB</td>
                        <td>04 Jan 2026</td>
                        <td class="text-center">
                            <a href="#" class="text-primary mr-2">
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="#" class="text-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <i class="far fa-file-image text-info"></i>
                            Wireframe.png
                        </td>
                        <td>1.1 MB</td>
                        <td>05 Jan 2026</td>
                        <td class="text-center">
                            <a href="#" class="text-primary mr-2">
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="#" class="text-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</div>


</div>
</div>
</div>

</div>
</section>
</div>

<!-- MODAL TAMBAH AKTIVITAS -->
<div class="modal fade" id="modalTambahAktivitas" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-tasks"></i> Tambah Aktivitas / Task
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="#" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row">

                        <!-- JUDUL -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Aktivitas</label>
                                <input type="text" class="form-control"
                                       placeholder="Contoh: Review UI Design">
                            </div>
                        </div>

                        <!-- PRIORITAS -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Prioritas</label>
                                <select class="form-control">
                                    <option>Low</option>
                                    <option selected>Medium</option>
                                    <option>High</option>
                                </select>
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
                                <label>Catatan</label>
                                <textarea class="form-control" rows="3"
                                    placeholder="Catatan aktivitas / task"></textarea>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Aktivitas
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- END MODAL -->

@endsection

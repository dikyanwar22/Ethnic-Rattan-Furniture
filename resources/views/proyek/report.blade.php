@extends('layout.default')

@section('content')
<div class="content-wrapper">
    @include('layout.breadcrumb')

    <section class="content">
        <div class="container-fluid">

            <!-- FILTER -->
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i> Filter Laporan
                    </h3>
                </div>

                <div class="card-body">
                  <form method="GET" action="#">
  <div class="row">

      <div class="col-md-3">
          <div class="form-group">
              <label>Tim</label>
              <select class="form-control">
                  <option value="">-- Semua Tim --</option>
                  <option>Frontend</option>
                  <option>Backend</option>
              </select>
          </div>
      </div>

      <div class="col-md-3">
          <div class="form-group">
              <label>Anggota</label>
              <select class="form-control">
                  <option value="">-- Semua Anggota --</option>
                  <option>John Doe</option>
                  <option>Jane Smith</option>
              </select>
          </div>
      </div>

      <div class="col-md-3">
          <div class="form-group">
              <label>Task</label>
              <select class="form-control">
                  <option value="">-- Semua Task --</option>
              </select>
          </div>
      </div>

      <div class="col-md-3">
          <div class="form-group">
              <label>Status</label>
              <select class="form-control">
                  <option value="">-- Semua Status --</option>
              </select>
          </div>
      </div>

      <div class="col-md-3">
          <div class="form-group">
              <label>Dari Tanggal</label>
              <input type="date" class="form-control">
          </div>
      </div>

      <div class="col-md-3">
          <div class="form-group">
              <label>Sampai Tanggal</label>
              <input type="date" class="form-control">
          </div>
      </div>

      <!-- BUTTON (SEJAJAR) -->
      <div class="col-md-6">
          <div class="form-group">
              <label>&nbsp;</label>
              <div>
                  <button class="btn btn-primary mr-2">
                      <i class="fas fa-search"></i> Tarik Laporan
                  </button>
                  <button type="reset" class="btn btn-secondary">
                      Reset
                  </button>
              </div>
          </div>
      </div>

  </div>
</form>

                </div>
            </div>

            <!-- SUMMARY -->
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>120</h3>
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
                            <h3>75</h3>
                            <p>Done</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>35</h3>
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
                            <h3>10</h3>
                            <p>Overdue</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REPORT TABLE -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i> Hasil Laporan
                    </h3>

                    <div class="card-tools">
                        <button class="btn btn-success btn-sm mr-1">
                            <i class="fas fa-file-excel"></i> Excel
                        </button>
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> PDF
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Tim</th>
                                <th>Nama</th>
                                <th>Task</th>
                                <th>Status</th>
                                <th>Mulai</th>
                                <th>Deadline</th>
                                <th>Selesai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Frontend</td>
                                <td>John Doe</td>
                                <td>Dashboard UI</td>
                                <td><span class="badge badge-success">Done</span></td>
                                <td>01 Jan 2026</td>
                                <td>10 Jan 2026</td>
                                <td>09 Jan 2026</td>
                            </tr>
                            <tr>
                                <td>Backend</td>
                                <td>Jane Smith</td>
                                <td>API Auth</td>
                                <td><span class="badge badge-warning">In Progress</span></td>
                                <td>05 Jan 2026</td>
                                <td>15 Jan 2026</td>
                                <td>-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="card-footer border-0 p-0"
                     style="background: transparent !important;">
                    <div class="d-flex justify-content-center my-3">
                        <ul class="pagination pagination-sm m-0">
                            <li class="page-item disabled"><a class="page-link">«</a></li>
                            <li class="page-item active"><a class="page-link">1</a></li>
                            <li class="page-item"><a class="page-link">2</a></li>
                            <li class="page-item"><a class="page-link">»</a></li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection

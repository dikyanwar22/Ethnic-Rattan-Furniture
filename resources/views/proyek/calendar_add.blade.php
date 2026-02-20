@extends('layout.default')

@section('content')
<div class="content-wrapper">
    @include('layout.breadcrumb')
    <section class="content pt-3">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-calendar-plus"></i> Buat Jadwal Baru
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Jadwal <span class="text-danger">*</span></label>
                                <input type="text" id="title" class="form-control" placeholder="Contoh: Rapat Mingguan">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Jenis Jadwal <span class="text-danger">*</span></label>
                                <select id="type" class="form-control">
                                    <option value="Rapat">Rapat</option>
                                    <option value="Sosialisasi">Sosialisasi</option>
                                    <option value="Training">Training</option>
                                    <option value="Presentasi">Presentasi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" id="start_date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" id="end_date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Deskripsi / Catatan</label>
                                <textarea id="description" class="form-control" rows="4"
                                    placeholder="Tuliskan catatan jadwal di sini..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="javascript:void(0)" onclick="window.history.back()" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" id="btn_save_schedule" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Jadwal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $('#btn_save_schedule').on('click', function () {
        var title       = $('#title').val();
        var type        = $('#type').val();
        var start_date  = $('#start_date').val();
        var end_date    = $('#end_date').val();
        var description = $('#description').val();

        if (!title)      { Swal.fire('Peringatan', 'Judul jadwal wajib diisi!', 'warning'); return; }
        if (!start_date) { Swal.fire('Peringatan', 'Tanggal mulai wajib diisi!', 'warning'); return; }
        if (!end_date)   { Swal.fire('Peringatan', 'Tanggal selesai wajib diisi!', 'warning'); return; }

        $.ajax({
            url: '{{ url("Menu/calendar/save_schedule") }}',
            method: 'POST',
            data: {
                _token:      '{{ csrf_token() }}',
                title:       title,
                type:        type,
                start_date:  start_date,
                end_date:    end_date,
                description: description,
            },
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Berhasil!', 'Jadwal berhasil disimpan!', 'success').then(() => {
                        window.location.href = '{{ url("Menu/calendar/my_schedule") }}';
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function (xhr) {
                Swal.fire('Error', xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan', 'error');
            }
        });
    });

});
</script>
@endpush

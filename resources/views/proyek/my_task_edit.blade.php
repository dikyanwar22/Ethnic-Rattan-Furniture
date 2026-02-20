@extends('layout.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<style type="text/css">
    .select2-results__option {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .select2-results__option input[type="checkbox"] {
        margin: 0;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .select2-selection--multiple {
        min-height: 38px !important;
    }
</style>

<div class="content-wrapper">
    @include('layout.breadcrumb')
    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Edit Task
                    </h3>
                </div>
                <div class="card-body">
                    <input type="hidden" id="task_id" value="{{ $task->id }}">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Judul Task <span class="text-danger">*</span></label>
                                <input type="text" id="task_name" class="form-control"
                                    value="{{ $task->task_name }}"
                                    placeholder="Contoh: Buat Dashboard Admin">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Atasan Task <span class="text-danger">*</span></label>
                                <select id="leader" multiple data-placeholder="Cari dan pilih atasan..." style="width:100%">
                                    @php $leader_ids = explode(',', $task->leader); @endphp
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ in_array($user->id, $leader_ids) ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Anggota Task <span class="text-danger">*</span></label>
                                <select id="assign_to" multiple data-placeholder="Cari dan pilih anggota..." style="width:100%">
                                    @php $assign_ids = explode(',', $task->assign_to); @endphp
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ in_array($user->id, $assign_ids) ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status <span class="text-danger">*</span></label>
                                <select id="task_status" class="form-control">
                                    <option value="1" {{ $task->task_status == 1 ? 'selected' : '' }}>To Do</option>
                                    <option value="2" {{ $task->task_status == 2 ? 'selected' : '' }}>In Progress</option>
                                    <option value="3" {{ $task->task_status == 3 ? 'selected' : '' }}>Done</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" id="start_at" class="form-control"
                                    value="{{ $task->start_at ? date('Y-m-d', strtotime($task->start_at)) : '' }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Deadline <span class="text-danger">*</span></label>
                                <input type="date" id="end_at" class="form-control"
                                    value="{{ $task->end_at ? date('Y-m-d', strtotime($task->end_at)) : '' }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Deskripsi / Catatan Task</label>
                                <textarea id="description" class="form-control" rows="4"
                                    placeholder="Tuliskan detail task di sini...">{{ $task->description }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="javascript:void(0)" onclick="window.history.back()" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="button" id="btn_update_task" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Task
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
$(document).ready(function () {

    function formatOption(option) {
        if (!option.id) return option.text;
        var checked = $(option.element).is(':selected') ? 'checked' : '';
        return $('<span><input type="checkbox" style="margin-right:8px;" ' + checked + '/>' + option.text + '</span>');
    }

    $('#leader, #assign_to').select2({
        templateResult: formatOption,
        closeOnSelect: false,
        allowClear: true,
        width: '100%'
    });

    $('#btn_update_task').on('click', function () {
        const task_id     = $('#task_id').val();
        const task_name   = $('#task_name').val();
        const leader      = $('#leader').val();
        const assign_to   = $('#assign_to').val();
        const task_status = $('#task_status').val();
        const start_at    = $('#start_at').val();
        const end_at      = $('#end_at').val();
        const description = $('#description').val();

        if (!task_name)                           { Swal.fire('Peringatan', 'Judul task wajib diisi!', 'warning'); return; }
        if (!leader || leader.length === 0)       { Swal.fire('Peringatan', 'Atasan wajib dipilih!', 'warning'); return; }
        if (!assign_to || assign_to.length === 0) { Swal.fire('Peringatan', 'Anggota wajib dipilih!', 'warning'); return; }
        if (!start_at || !end_at)                 { Swal.fire('Peringatan', 'Tanggal dan deadline wajib diisi!', 'warning'); return; }

        $.ajax({
            url: '{{ url("Menu/task/update_task") }}',
            method: 'POST',
            data: {
                _token:      '{{ csrf_token() }}',
                task_id:     task_id,
                task_name:   task_name,
                leader:      leader,
                assign_to:   assign_to,
                task_status: task_status,
                start_at:    start_at,
                end_at:      end_at,
                description: description,
            },
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Berhasil!', 'Task berhasil diupdate!', 'success').then(() => {
                        window.location.href = '{{ url("Menu/task/my_task") }}';
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function (xhr) {
                const res = xhr.responseJSON;
                Swal.fire('Error', res ? res.message : 'Terjadi kesalahan', 'error');
            }
        });
    });
});
</script>
@endpush

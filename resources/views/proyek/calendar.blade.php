@extends('layout.default')

@section('content')
<style>
    .fc-event { cursor: pointer; font-size: 0.78rem; }
    .fc-daygrid-event { border-radius: 4px; padding: 1px 4px; }
    .legend-dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; margin-right: 5px; }
</style>

<div class="content-wrapper">
    @include('layout.breadcrumb')
    <section class="content pt-3">
        <div class="container-fluid">

            {{-- LEGEND --}}
            <div class="card mb-3">
                <div class="card-body py-2">
                    <div class="d-flex flex-wrap" style="gap: 1rem;">
                        <span><span class="legend-dot" style="background:#6c757d"></span>To Do</span>
                        <span><span class="legend-dot" style="background:#ffc107"></span>In Progress</span>
                        <span><span class="legend-dot" style="background:#28a745"></span>Done</span>
                        <span><span class="legend-dot" style="background:#dc3545"></span>Overdue</span>
                        <span><span class="legend-dot" style="background:#007bff"></span>Jadwal Pribadi</span>
                    </div>
                </div>
            </div>

            {{-- CALENDAR --}}
            <div class="card">
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>

        </div>
    </section>
</div>

{{-- MODAL DETAIL EVENT --}}
<div class="modal fade" id="modalEventDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" id="modal_header">
                <h5 class="modal-title" id="modal_title">-</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="modal_body"></div>
            <div class="modal-footer" id="modal_footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- tambah CSS di atas --}}
<link rel="stylesheet" href="{{ asset('css/fullcalendar.min.css') }}">

{{-- @push scripts --}}
<script src="{{ asset('js/fullcalendar.min.js') }}"></script>
<script>
$(document).ready(function () {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,dayGridWeek'
        },
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week:  'Minggu',
        },
        events: function (info, successCallback, failureCallback) {
            $.ajax({
                url: '{{ url("Menu/calendar/get_events") }}',
                method: 'GET',
                success: function (res) {
                    if (res.status === 'success') successCallback(res.events);
                    else failureCallback(res.message);
                },
                error: failureCallback
            });
        },
        eventClick: function (info) {
            var e    = info.event;
            var prop = e.extendedProps;

            $('#modal_header').css('background', e.backgroundColor).css('color', '#fff');
            $('#modal_title').text(e.title);

            var body = '';
            if (prop.type === 'task') {
                var badge_color = prop.is_overdue ? 'danger' : (prop.status === 'Done' ? 'success' : (prop.status === 'In Progress' ? 'warning' : 'secondary'));
                body += '<table class="table table-sm table-borderless mb-0">';
                body += '<tr><td class="text-muted" width="110">Tipe</td><td><span class="badge badge-info">Task</span></td></tr>';
                body += '<tr><td class="text-muted">Status</td><td><span class="badge badge-' + badge_color + '">' + prop.status + (prop.is_overdue ? ' (Overdue)' : '') + '</span></td></tr>';
                body += '<tr><td class="text-muted">Mulai</td><td>' + prop.start_at + '</td></tr>';
                body += '<tr><td class="text-muted">Deadline</td><td>' + prop.end_at + '</td></tr>';
                body += '<tr><td class="text-muted">Catatan</td><td>' + (prop.description || '-') + '</td></tr>';
                body += '</table>';

                $('#modal_footer').html(
                    '<a href="{{ url("Navigation/task/all_task_detail") }}/' + prop.task_id + '" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Lihat Detail</a>' +
                    ' <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>'
                );
            } else {
                body += '<table class="table table-sm table-borderless mb-0">';
                body += '<tr><td class="text-muted" width="110">Tipe</td><td><span class="badge badge-primary">' + (prop.jenis || 'Jadwal') + '</span></td></tr>';
                body += '<tr><td class="text-muted">Mulai</td><td>' + prop.start_at + '</td></tr>';
                body += '<tr><td class="text-muted">Selesai</td><td>' + prop.end_at + '</td></tr>';
                body += '<tr><td class="text-muted">Catatan</td><td>' + (prop.description || '-') + '</td></tr>';
                body += '</table>';

                $('#modal_footer').html(
                    '<button type="button" class="btn btn-danger btn-sm" id="btn_delete_schedule" data-id="' + prop.schedule_id + '"><i class="fas fa-trash"></i> Hapus</button>' +
                    ' <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>'
                );
            }

            $('#modal_body').html(body);
            $('#modalEventDetail').modal('show');
        },
    });

    calendar.render();

    // Delete jadwal
    $(document).on('click', '#btn_delete_schedule', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Jadwal?',
            text: 'Jadwal ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("Menu/calendar/delete_schedule") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', id: id },
                    success: function (res) {
                        if (res.status === 'success') {
                            Swal.fire('Berhasil!', 'Jadwal berhasil dihapus', 'success').then(function () {
                                $('#modalEventDetail').modal('hide');
                                calendar.refetchEvents();
                            });
                        }
                    }
                });
            }
        });
    });

});
</script>
@endpush

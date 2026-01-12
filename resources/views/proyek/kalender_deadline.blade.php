@extends('layout.default')

@section('content')

{{-- FULLCALENDAR CSS (LANGSUNG, TANPA PUSH) --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">

<div class="content-wrapper">
    @include('layout.breadcrumb')

    <section class="content">
        <div class="container-fluid">

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="far fa-calendar-alt"></i>
                        Kalender Deadline Task Saya
                    </h3>
                </div>

                <div class="card-body">
                    {{-- PENTING: WAJIB ADA HEIGHT --}}
                    <div id="calendar" style="min-height: 600px;"></div>
                </div>
            </div>

        </div>
    </section>
</div>

{{-- MODAL DETAIL TASK --}}
<div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-tasks"></i> Detail Task
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150">Judul</th>
                        <td id="m-title"></td>
                    </tr>
                    <tr>
                        <th>Deadline</th>
                        <td id="m-date"></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td id="m-status"></td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td id="m-desc"></td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
</div>

{{-- FULLCALENDAR JS (LANGSUNG) --}}
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendarEl = document.getElementById('calendar');

    if (!calendarEl) {
        console.error('DIV #calendar tidak ditemukan');
        return;
    }

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        locale: 'id',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },

        events: [
            {
                title: 'Buat Dashboard Admin',
                start: '2026-01-12',
                extendedProps: {
                    status: 'In Progress',
                    desc: 'Membuat dashboard utama admin'
                }
            },
            {
                title: 'Fix Bug Login',
                start: '2026-01-15',
                color: '#dc3545',
                extendedProps: {
                    status: 'To Do',
                    desc: 'Bug login user tertentu'
                }
            }
        ],

        eventClick: function (info) {
            document.getElementById('m-title').innerText = info.event.title;
            document.getElementById('m-date').innerText =
                moment(info.event.start).format('DD MMMM YYYY');
            document.getElementById('m-status').innerText =
                info.event.extendedProps.status;
            document.getElementById('m-desc').innerText =
                info.event.extendedProps.desc;

            $('#taskModal').modal('show');
        }
    });

    calendar.render();
});
</script>

@endsection

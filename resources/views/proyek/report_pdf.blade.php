<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Task</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h3 { text-align: center; margin-bottom: 5px; }
        p { text-align: center; margin-top: 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #007bff; color: #fff; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .badge-done     { color: #fff; background: #28a745; padding: 2px 6px; border-radius: 4px; }
        .badge-progress { color: #fff; background: #ffc107; padding: 2px 6px; border-radius: 4px; }
        .badge-todo     { color: #fff; background: #6c757d; padding: 2px 6px; border-radius: 4px; }
        .summary { margin-top: 10px; margin-bottom: 10px; }
        .summary td { border: 1px solid #ddd; text-align: center; padding: 8px; }
    </style>
</head>
<body>
    <h3>Laporan Task</h3>
    <p>Dicetak pada: {{ date('d M Y H:i') }}</p>

    <table class="summary">
        <tr>
            <td><strong>Total Task</strong><br>{{ $statistik['total'] }}</td>
            <td><strong>Done</strong><br>{{ $statistik['done'] }}</td>
            <td><strong>In Progress</strong><br>{{ $statistik['in_progress'] }}</td>
            <td><strong>Overdue</strong><br>{{ $statistik['overdue'] }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Atasan</th>
                <th>Task</th>
                <th>Anggota</th>
                <th>Status</th>
                <th>Mulai</th>
                <th>Deadline</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t['leader'] }}</td>
                <td>{{ $t['task_name'] }}</td>
                <td>{{ $t['assign_to'] }}</td>
                <td>
                    @if($t['task_status'] == 3)
                        <span class="badge-done">Done</span>
                    @elseif($t['task_status'] == 2)
                        <span class="badge-progress">In Progress</span>
                    @else
                        <span class="badge-todo">To Do</span>
                    @endif
                </td>
                <td>{{ $t['start_at'] }}</td>
                <td>{{ $t['end_at'] }}</td>
                <td>{{ $t['keterangan'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

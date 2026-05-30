<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header-bar { background-color: #1E3A8A; height: 6px; width: 100%; }
        .page { padding: 20px 25px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; color: #1E3A8A; margin: 15px 0 5px; text-transform: uppercase; letter-spacing: 2px; }
        .subtitle { text-align: center; font-size: 12px; color: #555; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th { background-color: #1E3A8A; color: #fff; padding: 7px 8px; text-align: left; font-size: 10px; }
        .data-table td { padding: 5px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .footer { text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    <div class="page">
        <div class="title">Attendance Report</div>
        <div class="subtitle">Month: {{ $month ?? date('F') }} / Year: {{ $year ?? date('Y') }}</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances ?? [] as $attendance)
                <tr>
                    <td>{{ $attendance->date ?? $attendance['date'] ?? '' }}</td>
                    <td>{{ $attendance->employee->full_name ?? $attendance['employee_name'] ?? '' }}</td>
                    <td>{{ $attendance->employee->employee_id ?? $attendance['employee_id'] ?? '' }}</td>
                    <td>{{ $attendance->employee->department->name ?? $attendance['department'] ?? '' }}</td>
                    <td>{{ $attendance->check_in ?? $attendance['check_in'] ?? '-' }}</td>
                    <td>{{ $attendance->check_out ?? $attendance['check_out'] ?? '-' }}</td>
                    <td>{{ $attendance->status ?? $attendance['status'] ?? '' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No attendance records found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            This is a computer-generated document
        </div>
    </div>
</body>
</html>

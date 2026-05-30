<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leaves Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header-bar { background-color: #1E3A8A; height: 6px; width: 100%; }
        .page { padding: 20px 25px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; color: #1E3A8A; margin: 15px 0 5px; text-transform: uppercase; letter-spacing: 2px; }
        .subtitle { text-align: center; font-size: 12px; color: #555; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th { background-color: #1E3A8A; color: #fff; padding: 7px 8px; text-align: left; font-size: 10px; }
        .data-table th.right { text-align: right; }
        .data-table td { padding: 5px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .data-table td.right { text-align: right; }
        .footer { text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    <div class="page">
        <div class="title">Leaves Report</div>
        <div class="subtitle">Year: {{ $year ?? date('Y') }}</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th class="right">Days</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves ?? [] as $leave)
                <tr>
                    <td>{{ $leave->employee->full_name ?? $leave['employee_name'] ?? '' }}</td>
                    <td>{{ $leave->leave_type ?? $leave['leave_type'] ?? '' }}</td>
                    <td>{{ $leave->start_date ?? $leave['start_date'] ?? '' }}</td>
                    <td>{{ $leave->end_date ?? $leave['end_date'] ?? '' }}</td>
                    <td class="right">{{ $leave->days ?? $leave['days'] ?? '' }}</td>
                    <td>{{ $leave->status ?? $leave['status'] ?? '' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No leave records found</td>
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

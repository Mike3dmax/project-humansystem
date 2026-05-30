<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; margin: 0; padding: 0; }
        .header-bar { background-color: #1E3A8A; height: 6px; width: 100%; }
        .page { padding: 20px 25px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; color: #1E3A8A; margin: 15px 0 5px; text-transform: uppercase; letter-spacing: 2px; }
        .subtitle { text-align: center; font-size: 11px; color: #555; margin-bottom: 5px; }
        .info-line { text-align: center; font-size: 10px; color: #666; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table th { background-color: #1E3A8A; color: #fff; padding: 7px 8px; text-align: left; font-size: 10px; }
        .data-table td { padding: 5px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .data-table .total-row td { font-weight: bold; border-top: 2px solid #1E3A8A; background-color: #f0f4ff; padding: 7px 8px; }
        .footer { text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    <div class="page">
        <div class="title">Employee Report</div>
        <div class="subtitle">Generated on: {{ $generatedDate ?? date('F d, Y') }}</div>
        @if(isset($department) && $department)
        <div class="info-line">Department: {{ $department }}</div>
        @endif
        @if(isset($status) && $status)
        <div class="info-line">Status: {{ $status }}</div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Employee ID</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Hire Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees ?? [] as $employee)
                <tr>
                    <td>{{ $employee->full_name ?? $employee['full_name'] ?? '' }}</td>
                    <td>{{ $employee->email ?? $employee['email'] ?? '' }}</td>
                    <td>{{ $employee->employee_id ?? $employee['employee_id'] ?? '' }}</td>
                    <td>{{ $employee->department->name ?? $employee['department'] ?? '' }}</td>
                    <td>{{ $employee->position->name ?? $employee['position'] ?? '' }}</td>
                    <td>{{ $employee->hire_date ?? $employee['hire_date'] ?? '' }}</td>
                    <td>{{ $employee->status ?? $employee['status'] ?? '' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No employee records found</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="7">Total Employees: {{ $totalCount ?? count($employees ?? []) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            This is a computer-generated document
        </div>
    </div>
</body>
</html>

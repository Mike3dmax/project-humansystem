<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Payroll Report</title>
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
        .data-table .total-row td { font-weight: bold; border-top: 2px solid #1E3A8A; background-color: #f0f4ff; padding: 7px 8px; }
        .footer { text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    <div class="page">
        <div class="title">Bulk Payroll Report</div>
        <div class="subtitle">Pay Period: {{ $payPeriod ?? '' }}</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>ID</th>
                    <th class="right">Basic</th>
                    <th class="right">Allowances</th>
                    <th class="right">Deductions</th>
                    <th class="right">Tax</th>
                    <th class="right">Net Pay</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payrolls ?? [] as $payroll)
                <tr>
                    <td>{{ $payroll->employee->full_name ?? $payroll['employee_name'] ?? '' }}</td>
                    <td>{{ $payroll->employee->employee_id ?? $payroll['employee_id'] ?? '' }}</td>
                    <td class="right">{{ number_format($payroll->basic_salary ?? $payroll['basic_salary'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format(($payroll->housing_allowance ?? $payroll['housing_allowance'] ?? 0) + ($payroll->transport_allowance ?? $payroll['transport_allowance'] ?? 0) + ($payroll->other_allowances ?? $payroll['other_allowances'] ?? 0), 2) }}</td>
                    <td class="right">{{ number_format(($payroll->health_insurance ?? $payroll['health_insurance'] ?? 0) + ($payroll->pension_deduction ?? $payroll['pension_deduction'] ?? 0) + ($payroll->other_deductions ?? $payroll['other_deductions'] ?? 0), 2) }}</td>
                    <td class="right">{{ number_format($payroll->tax ?? $payroll['tax'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format($payroll->net_pay ?? $payroll['net_pay'] ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No payroll records found</td>
                </tr>
                @endforelse
            </tbody>
            @if(isset($totals))
            <tfoot>
                <tr class="total-row">
                    <td colspan="2">Total</td>
                    <td class="right">{{ number_format($totals['basic_salary'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format($totals['allowances'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format($totals['deductions'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format($totals['tax'] ?? 0, 2) }}</td>
                    <td class="right">{{ number_format($totals['net_pay'] ?? 0, 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>

        <div class="footer">
            Generated on: {{ $generatedDate ?? date('F d, Y H:i:s') }}
        </div>
    </div>
</body>
</html>

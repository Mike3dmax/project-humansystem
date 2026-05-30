<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; margin: 0; padding: 0; }
        .header-bar { background-color: #1E3A8A; height: 6px; width: 100%; }
        .page { padding: 20px 25px; }
        .company-header { text-align: center; margin-bottom: 20px; }
        .company-header h1 { color: #1E3A8A; font-size: 22px; margin: 0; }
        .company-header p { margin: 2px 0; font-size: 10px; color: #555; }
        .title { text-align: center; font-size: 18px; font-weight: bold; color: #1E3A8A; margin: 15px 0; text-transform: uppercase; letter-spacing: 2px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .info-table td { padding: 4px 8px; font-size: 11px; }
        .info-table .label { font-weight: bold; color: #555; width: 150px; }
        .info-table .value { color: #333; }
        .salary-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .salary-table th { background-color: #1E3A8A; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
        .salary-table td { padding: 6px 10px; border-bottom: 1px solid #ddd; font-size: 11px; }
        .salary-table .amount { text-align: right; }
        .salary-table .total td { font-weight: bold; border-top: 2px solid #1E3A8A; }
        .salary-table .net-pay td { font-weight: bold; font-size: 14px; color: #1E3A8A; border-top: 2px solid #1E3A8A; background-color: #f0f4ff; }
        .summary-section { margin-top: 10px; }
        .summary-section h3 { color: #1E3A8A; font-size: 12px; margin: 10px 0 5px; }
        .footer { text-align: center; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header-bar"></div>
    <div class="page">
        <div class="company-header">
            <h1>HRMS</h1>
            @if(isset($settings['company_name']))
                <p>{{ $settings['company_name'] }}</p>
            @endif
            @if(isset($settings['company_address']))
                <p>{{ $settings['company_address'] }}</p>
            @endif
            @if(isset($settings['company_email']) || isset($settings['company_phone']))
                <p>{{ $settings['company_email'] ?? '' }} {{ isset($settings['company_phone']) ? '| ' . $settings['company_phone'] : '' }}</p>
            @endif
        </div>

        <div class="title">Payslip</div>

        <table class="info-table">
            <tr>
                <td class="label">Employee Name:</td>
                <td class="value">{{ $employeeName ?? $payroll->employee->full_name ?? '' }}</td>
                <td class="label">Employee ID:</td>
                <td class="value">{{ $employeeId ?? $payroll->employee->employee_id ?? $payroll->employee_id ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Department:</td>
                <td class="value">{{ $department ?? $payroll->employee->department->name ?? '' }}</td>
                <td class="label">Position:</td>
                <td class="value">{{ $position ?? $payroll->employee->position->name ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Pay Period:</td>
                <td class="value">{{ $payPeriod ?? $payroll->pay_period ?? '' }}</td>
                <td></td>
                <td></td>
            </tr>
        </table>

        <table class="salary-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="amount">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary</td>
                    <td class="amount">{{ number_format($basicSalary ?? $payroll->basic_salary ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Housing Allowance (15%)</td>
                    <td class="amount">{{ number_format($housingAllowance ?? $payroll->housing_allowance ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Transport Allowance (5%)</td>
                    <td class="amount">{{ number_format($transportAllowance ?? $payroll->transport_allowance ?? 0, 2) }}</td>
                </tr>
                @if(isset($otherAllowances) || isset($payroll->other_allowances))
                <tr>
                    <td>Other Allowances</td>
                    <td class="amount">{{ number_format($otherAllowances ?? $payroll->other_allowances ?? 0, 2) }}</td>
                </tr>
                @endif
                <tr class="total">
                    <td>Gross Pay</td>
                    <td class="amount">{{ number_format($grossPay ?? $payroll->gross_pay ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Health Insurance</td>
                    <td class="amount">- {{ number_format($healthInsurance ?? $payroll->health_insurance ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Pension (7%)</td>
                    <td class="amount">- {{ number_format($pensionDeduction ?? $payroll->pension_deduction ?? 0, 2) }}</td>
                </tr>
                @if(isset($absentDeduction) && ($absentDeduction ?? $payroll->absent_deduction ?? 0) > 0)
                <tr>
                    <td>Absent Days Deduction</td>
                    <td class="amount">- {{ number_format($absentDeduction ?? $payroll->absent_deduction ?? 0, 2) }}</td>
                </tr>
                @endif
                @if(isset($otherDeductions) && ($otherDeductions ?? $payroll->other_deductions ?? 0) > 0)
                <tr>
                    <td>Other Deductions</td>
                    <td class="amount">- {{ number_format($otherDeductions ?? $payroll->other_deductions ?? 0, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td>Tax (Payee)</td>
                    <td class="amount">- {{ number_format($tax ?? $payroll->tax ?? 0, 2) }}</td>
                </tr>
                <tr class="net-pay">
                    <td>NET PAY</td>
                    <td class="amount">{{ number_format($netPay ?? $payroll->net_pay ?? 0, 2) }}</td>
                </tr>
            </tbody>
        </table>

        @if(isset($workingDays) || isset($presentDays))
        <div class="summary-section">
            <h3>Attendance Summary</h3>
            <table class="info-table">
                <tr>
                    <td class="label">Working Days:</td>
                    <td class="value">{{ $workingDays ?? $payroll->working_days ?? '-' }}</td>
                    <td class="label">Present Days:</td>
                    <td class="value">{{ $presentDays ?? $payroll->present_days ?? '-' }}</td>
                </tr>
                @if(isset($absentDays) || isset($payroll->absent_days))
                <tr>
                    <td class="label">Absent Days:</td>
                    <td class="value">{{ $absentDays ?? $payroll->absent_days ?? 0 }}</td>
                    <td></td>
                    <td></td>
                </tr>
                @endif
            </table>
        </div>
        @endif

        <div class="footer">
            This is a computer-generated document
        </div>
    </div>
</body>
</html>

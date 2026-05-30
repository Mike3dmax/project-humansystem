<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PayrollCalculator
{
    public function __construct(
        private AttendanceCalculator $attendanceCalculator
    ) {}

    public function calculate(int $employeeId, string $payPeriod): array
    {
        $employee = DB::table('employees')->where('id', $employeeId)->first();
        if (!$employee) {
            throw new \Exception("Employee not found");
        }

        [$year, $month] = explode('-', $payPeriod);
        $year = (int) $year;
        $month = (int) $month;

        $basicSalary = $employee->salary;
        $workingDays = $this->attendanceCalculator->calculateWorkingDays($year, $month);
        $presentDays = $this->attendanceCalculator->calculatePresentDays($employeeId, $year, $month);

        $dailyRate = $workingDays > 0 ? $basicSalary / $workingDays : 0;
        $allowances = $this->calculateAllowances($employee);
        $deductions = $this->calculateDeductions($employee, $presentDays, $workingDays);
        $tax = $this->calculateTax($basicSalary + $allowances - $deductions);
        $netPay = $basicSalary + $allowances - $deductions - $tax;

        return [
            'employee_id' => $employeeId,
            'pay_period' => $payPeriod,
            'basic_salary' => round($basicSalary, 2),
            'allowances' => round($allowances, 2),
            'deductions' => round($deductions, 2),
            'tax' => round($tax, 2),
            'net_pay' => round($netPay, 2),
            'working_days' => $workingDays,
            'present_days' => $presentDays,
        ];
    }

    private function calculateAllowances(\stdClass $employee): float
    {
        $rate = 0.15;
        $housing = $employee->salary * $rate;
        $transport = $employee->salary * 0.05;
        return $housing + $transport;
    }

    private function calculateDeductions(\stdClass $employee, int $presentDays, int $workingDays): float
    {
        $healthInsurance = 200;
        $pension = $employee->salary * 0.07;

        $absentDays = $workingDays - $presentDays;
        $absentDeduction = 0;
        if ($absentDays > 0 && $workingDays > 0) {
            $absentDeduction = ($employee->salary / $workingDays) * $absentDays;
        }

        return $healthInsurance + $pension + $absentDeduction;
    }

    private function calculateTax(float $taxableIncome): float
    {
        $annualIncome = $taxableIncome * 12;

        if ($annualIncome <= 300000) return 0;
        if ($annualIncome <= 600000) return ($annualIncome - 300000) * 0.05 / 12;
        if ($annualIncome <= 1200000) return (15000 + ($annualIncome - 600000) * 0.1) / 12;
        if ($annualIncome <= 2400000) return (75000 + ($annualIncome - 1200000) * 0.15) / 12;

        return (255000 + ($annualIncome - 2400000) * 0.2) / 12;
    }

    public function generateBulkPayroll(string $payPeriod): array
    {
        $employees = DB::table('employees')
            ->where('status', 'active')
            ->get();

        $results = [];
        foreach ($employees as $employee) {
            if (DB::table('payrolls')
                ->where('employee_id', $employee->id)
                ->where('pay_period', $payPeriod)
                ->exists()
            ) {
                continue;
            }

            $payrollData = $this->calculate($employee->id, $payPeriod);
            $payrollData['status'] = 'draft';
            $payrollData['created_at'] = now();
            $payrollData['updated_at'] = now();

            DB::table('payrolls')->insert($payrollData);
            $results[] = $payrollData;
        }

        return $results;
    }
}

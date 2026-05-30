<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Payroll
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('payrolls')->where('id', $id)->first();
    }

    public static function all(): array
    {
        return DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'payrolls.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'employees.department'
            )
            ->orderBy('payrolls.created_at', 'desc')
            ->get()
            ->all();
    }

    public static function getByEmployee(int $employeeId): array
    {
        return DB::table('payrolls')
            ->where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->all();
    }

    public static function create(array $data): int
    {
        return DB::table('payrolls')->insertGetId($data);
    }

    public static function update(int $id, array $data): void
    {
        DB::table('payrolls')->where('id', $id)->update($data);
    }

    public static function exists(int $employeeId, string $payPeriod): bool
    {
        return DB::table('payrolls')
            ->where('employee_id', $employeeId)
            ->where('pay_period', $payPeriod)
            ->exists();
    }

    public static function getPayPeriods(): array
    {
        return DB::table('payrolls')
            ->select('pay_period')
            ->distinct()
            ->orderBy('pay_period', 'desc')
            ->get()
            ->all();
    }

    public static function getByPayPeriod(string $payPeriod): array
    {
        return DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'payrolls.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'employees.department',
                'employees.position'
            )
            ->where('payrolls.pay_period', $payPeriod)
            ->orderBy('users.name')
            ->get()
            ->all();
    }

    public static function getMonthlySummary(?string $year = null): array
    {
        $q = DB::table('payrolls')
            ->select(
                'pay_period',
                DB::raw('COUNT(*) as total_employees'),
                DB::raw('SUM(net_pay) as total_net_pay'),
                DB::raw('SUM(tax) as total_tax'),
                DB::raw('SUM(deductions) as total_deductions')
            )
            ->groupBy('pay_period');

        if ($year) {
            $q->where('pay_period', 'like', "{$year}-%");
        }

        return $q->orderBy('pay_period', 'desc')->get()->all();
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LeaveBalanceService
{
    public function getBalances(int $employeeId): array
    {
        $leaveTypes = DB::table('leave_types')->get();
        $year = now()->year;
        $balances = [];

        foreach ($leaveTypes as $leaveType) {
            $usedDays = (int) DB::table('leave_requests')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->id)
                ->where('status', 'approved')
                ->whereYear('start_date', $year)
                ->sum('total_days');

            $pendingDays = (int) DB::table('leave_requests')
                ->where('employee_id', $employeeId)
                ->where('leave_type_id', $leaveType->id)
                ->where('status', 'pending')
                ->whereYear('start_date', $year)
                ->sum('total_days');

            $balances[] = [
                'leave_type' => $leaveType,
                'total_days' => $leaveType->days_per_year,
                'used_days' => $usedDays,
                'pending_days' => $pendingDays,
                'remaining_days' => $leaveType->days_per_year - $usedDays,
            ];
        }

        return $balances;
    }

    public function hasSufficientBalance(int $employeeId, int $leaveTypeId, int $daysRequested): bool
    {
        $leaveType = DB::table('leave_types')->where('id', $leaveTypeId)->first();
        if (!$leaveType) return false;

        $year = now()->year;
        $usedDays = (int) DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('total_days');

        return ($leaveType->days_per_year - $usedDays) >= $daysRequested;
    }

    public function getEmployeeLeaveSummary(int $employeeId): array
    {
        $year = now()->year;

        $approved = DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->count();

        $pending = DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->whereYear('start_date', $year)
            ->count();

        $rejected = DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('status', 'rejected')
            ->whereYear('start_date', $year)
            ->count();

        $totalDays = (int) DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('total_days');

        return compact('approved', 'pending', 'rejected', 'totalDays');
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AttendanceCalculator
{
    public function calculatePresentDays(int $employeeId, int $year, int $month): int
    {
        $m = sprintf('%02d', $month);
        $result = DB::table('attendances')
            ->where('employee_id', $employeeId)
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->whereIn('status', ['present', 'late'])
            ->count();

        return $result;
    }

    public function calculateWorkingDays(int $year, int $month): int
    {
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $workingDays = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = "{$year}-{$month}-{$day}";
            $dayOfWeek = date('w', strtotime($date));
            if ($dayOfWeek != 0 && $dayOfWeek != 6) {
                $workingDays++;
            }
        }

        return $workingDays;
    }

    public function getAttendanceRate(int $employeeId, int $year, int $month): float
    {
        $workingDays = $this->calculateWorkingDays($year, $month);
        if ($workingDays === 0) return 0;

        $presentDays = $this->calculatePresentDays($employeeId, $year, $month);
        return round(($presentDays / $workingDays) * 100, 2);
    }

    public function getDepartmentAverage(string $department, int $year, int $month): float
    {
        $m = sprintf('%02d', $month);
        $avg = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->where('employees.department', $department)
            ->whereYear('attendances.date', $year)
            ->whereMonth('attendances.date', $m)
            ->whereIn('attendances.status', ['present', 'late'])
            ->select(DB::raw('COUNT(*) / COUNT(DISTINCT employees.id) as avg_days'))
            ->first();

        $workingDays = $this->calculateWorkingDays($year, $month);
        if ($workingDays === 0 || !$avg || !$avg->avg_days) return 0;

        return round(($avg->avg_days / $workingDays) * 100, 2);
    }

    public function getMonthlyStats(int $year, int $month): array
    {
        $m = sprintf('%02d', $month);
        $stats = DB::table('attendances')
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->select(
                DB::raw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present"),
                DB::raw("SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late"),
                DB::raw("SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent"),
                DB::raw("SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_day"),
                DB::raw("COUNT(DISTINCT employee_id) as total_employees")
            )
            ->first();

        return $stats ? (array) $stats : [];
    }
}

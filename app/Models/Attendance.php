<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Attendance
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('attendances')->where('id', $id)->first();
    }

    public static function getByEmployee(int $employeeId, ?string $month = null): array
    {
        $q = DB::table('attendances')->where('employee_id', $employeeId);

        if ($month) {
            $q->whereYear('date', substr($month, 0, 4))
              ->whereMonth('date', substr($month, 5, 2));
        }

        return $q->orderBy('date', 'desc')->get()->all();
    }

    public static function getToday(int $employeeId): ?\stdClass
    {
        return DB::table('attendances')
            ->where('employee_id', $employeeId)
            ->whereDate('date', today())
            ->first();
    }

    public static function checkIn(int $employeeId): int
    {
        return DB::table('attendances')->insertGetId([
            'employee_id' => $employeeId,
            'date' => today(),
            'check_in' => now()->format('H:i:s'),
            'status' => 'present',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function checkOut(int $employeeId): void
    {
        DB::table('attendances')
            ->where('employee_id', $employeeId)
            ->whereDate('date', today())
            ->update([
                'check_out' => now()->format('H:i:s'),
                'updated_at' => now(),
            ]);
    }

    public static function getMonthlyReport(int $year, int $month): array
    {
        $m = sprintf('%02d', $month);
        return DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'attendances.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'employees.department'
            )
            ->whereYear('attendances.date', $year)
            ->whereMonth('attendances.date', $m)
            ->orderBy('attendances.date', 'desc')
            ->get()
            ->all();
    }

    public static function getSummary(int $employeeId, int $year, int $month): \stdClass
    {
        $m = sprintf('%02d', $month);
        return DB::table('attendances')
            ->select(
                DB::raw('COUNT(*) as total_days'),
                DB::raw("SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days"),
                DB::raw("SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days"),
                DB::raw("SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days"),
                DB::raw("SUM(CASE WHEN status = 'half_day' THEN 1 ELSE 0 END) as half_days")
            )
            ->where('employee_id', $employeeId)
            ->whereYear('date', $year)
            ->whereMonth('date', $m)
            ->first();
    }

    public static function updateStatus(int $id, string $status, ?string $notes = null): void
    {
        $data = ['status' => $status, 'updated_at' => now()];
        if ($notes !== null) {
            $data['notes'] = $notes;
        }
        DB::table('attendances')->where('id', $id)->update($data);
    }
}

<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class LeaveRequest
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('leave_requests')->where('id', $id)->first();
    }

    public static function all(): array
    {
        return DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select(
                'leave_requests.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'leave_types.name as leave_type_name',
                'leave_types.slug as leave_type_slug'
            )
            ->orderBy('leave_requests.created_at', 'desc')
            ->get()
            ->all();
    }

    public static function getByEmployee(int $employeeId): array
    {
        return DB::table('leave_requests')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select('leave_requests.*', 'leave_types.name as leave_type_name', 'leave_types.slug as leave_type_slug')
            ->where('leave_requests.employee_id', $employeeId)
            ->orderBy('leave_requests.created_at', 'desc')
            ->get()
            ->all();
    }

    public static function getPending(): array
    {
        return DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select(
                'leave_requests.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'leave_types.name as leave_type_name'
            )
            ->where('leave_requests.status', 'pending')
            ->orderBy('leave_requests.created_at', 'asc')
            ->get()
            ->all();
    }

    public static function create(array $data): int
    {
        return DB::table('leave_requests')->insertGetId($data);
    }

    public static function approve(int $id, int $approvedBy): void
    {
        DB::table('leave_requests')->where('id', $id)->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approved_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function reject(int $id, int $approvedBy, string $notes = null): void
    {
        DB::table('leave_requests')->where('id', $id)->update([
            'status' => 'rejected',
            'approved_by' => $approvedBy,
            'admin_notes' => $notes,
            'updated_at' => now(),
        ]);
    }

    public static function getUsedDays(int $employeeId, int $leaveTypeId, int $year): int
    {
        $result = DB::table('leave_requests')
            ->where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->select(DB::raw('COALESCE(SUM(total_days), 0) as used'))
            ->first();

        return $result ? (int) $result->used : 0;
    }
}

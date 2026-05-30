<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\AttendanceCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    use AjaxResponse;
    public function __construct(
        private AttendanceCalculator $attendanceCalculator
    ) {}

    public function index(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $department = $request->get('department');
        $status = $request->get('status');

        $query = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'attendances.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'employees.department'
            )
            ->whereYear('attendances.date', $year)
            ->whereMonth('attendances.date', sprintf('%02d', $month));

        if ($department) {
            $query->where('employees.department', $department);
        }

        if ($status) {
            $query->where('attendances.status', $status);
        }

        $attendances = $query->orderBy('attendances.date', 'desc')
            ->orderBy('users.name')
            ->get()
            ->all();

        $departments = DB::table('employees')
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->get()
            ->all();

        $summary = $this->attendanceCalculator->getMonthlyStats($year, $month);
        $workingDays = $this->attendanceCalculator->calculateWorkingDays($year, $month);

        return view('admin.attendance.index', compact(
            'attendances', 'departments', 'summary', 'year', 'month', 'workingDays'
        ));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:present,late,absent,half_day',
            'notes' => 'nullable|string|max:500',
        ]);

        Attendance::updateStatus($id, $request->status, $request->notes);

        return $this->jsonOrRedirect($request, 'Attendance updated successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:present,late,absent,half_day',
            'department' => 'nullable|string',
        ]);

        $query = DB::table('employees');

        if ($request->department) {
            $query->where('department', $request->department);
        }

        $employees = $query->where('status', 'active')->get();
        $count = 0;

        foreach ($employees as $employee) {
            $existing = DB::table('attendances')
                ->where('employee_id', $employee->id)
                ->whereDate('date', $request->date)
                ->first();

            if (!$existing) {
                DB::table('attendances')->insert([
                    'employee_id' => $employee->id,
                    'date' => $request->date,
                    'check_in' => '09:00:00',
                    'status' => $request->status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $count++;
            }
        }

        return $this->jsonOrRedirect($request, "Attendance marked for {$count} employees.");
    }

    public function summary(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $employees = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.id', 'users.name', 'employees.department', 'employees.employee_id')
            ->where('employees.status', 'active')
            ->orderBy('users.name')
            ->get()
            ->all();

        $records = [];
        foreach ($employees as $employee) {
            $summary = Attendance::getSummary($employee->id, $year, $month);
            $records[] = [
                'name' => $employee->name,
                'employee_id' => $employee->employee_id,
                'department' => $employee->department,
                'total' => $summary->total_days ?? 0,
                'present' => $summary->present_days ?? 0,
                'late' => $summary->late_days ?? 0,
                'absent' => $summary->absent_days ?? 0,
                'half' => $summary->half_days ?? 0,
            ];
        }

        return view('admin.attendance.summary', compact('records', 'year', 'month'));
    }
}

<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Services\AttendanceCalculator;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use \App\Http\Controllers\AjaxResponse;
    public function __construct(
        private AttendanceCalculator $attendanceCalculator,
        private LeaveBalanceService $leaveBalanceService
    ) {}

    public function index()
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your profile.');
        }

        $todayAttendance = Attendance::getToday($employee->id);
        $thisMonth = now()->month;
        $thisYear = now()->year;

        $attendanceSummary = Attendance::getSummary($employee->id, $thisYear, $thisMonth);
        $attendanceRate = $this->attendanceCalculator->getAttendanceRate($employee->id, $thisYear, $thisMonth);
        $leaveBalances = $this->leaveBalanceService->getBalances($employee->id);
        $leaveSummary = $this->leaveBalanceService->getEmployeeLeaveSummary($employee->id);

        $recentLeaves = DB::table('leave_requests')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select('leave_requests.*', 'leave_types.name as leave_type_name', 'leave_types.slug as leave_type_slug')
            ->where('leave_requests.employee_id', $employee->id)
            ->orderBy('leave_requests.created_at', 'desc')
            ->limit(5)
            ->get()
            ->all();

        $recentPayrolls = DB::table('payrolls')
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->all();

        return view('employee.dashboard', compact(
            'employee', 'todayAttendance', 'attendanceSummary',
            'attendanceRate', 'leaveBalances', 'leaveSummary',
            'recentLeaves', 'recentPayrolls'
        ));
    }

    public function checkIn(Request $request)
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return back()->with('error', 'Employee profile not found.');

        $existing = Attendance::getToday($employee->id);
        if ($existing && $existing->check_in) {
            return back()->with('info', 'Already checked in today.');
        }

        $status = now()->hour >= 9 ? 'late' : 'present';
        $id = Attendance::checkIn($employee->id);

        DB::table('attendances')->where('id', $id)->update(['status' => $status]);

        return $this->jsonOrRedirect($request, 'Checked in successfully at ' . now()->format('H:i'));
    }

    public function checkOut(Request $request)
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return back()->with('error', 'Employee profile not found.');

        $attendance = Attendance::getToday($employee->id);
        if (!$attendance || !$attendance->check_in) {
            return back()->with('error', 'Please check in first.');
        }

        if ($attendance->check_out) {
            return back()->with('info', 'Already checked out today.');
        }

        Attendance::checkOut($employee->id);
        return $this->jsonOrRedirect($request, 'Checked out successfully at ' . now()->format('H:i'));
    }
}

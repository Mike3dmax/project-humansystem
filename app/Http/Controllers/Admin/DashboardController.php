<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\AttendanceCalculator;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        private AttendanceCalculator $attendanceCalculator,
        private LeaveBalanceService $leaveBalanceService
    ) {}

    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = DB::table('employees')->where('status', 'active')->count();
        $pendingLeaves = count(LeaveRequest::getPending());
        $departmentCounts = Employee::countByDepartment();

        $today = now()->format('Y-m-d');
        $todayPresent = DB::table('attendances')
            ->whereDate('date', $today)
            ->whereIn('status', ['present', 'late'])
            ->count();
        $todayAbsent = DB::table('attendances')
            ->whereDate('date', $today)
            ->where('status', 'absent')
            ->count();

        $thisMonth = now()->month;
        $thisYear = now()->year;
        $monthlyStats = $this->attendanceCalculator->getMonthlyStats($thisYear, $thisMonth);

        $recentLeaves = DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select('leave_requests.*', 'users.name as user_name', 'leave_types.name as leave_type_name')
            ->orderBy('leave_requests.created_at', 'desc')
            ->limit(5)
            ->get()
            ->all();

        $recentPayroll = DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('payrolls.*', 'users.name as user_name')
            ->orderBy('payrolls.created_at', 'desc')
            ->limit(5)
            ->get()
            ->all();

        $payrollSummary = DB::table('payrolls')
            ->whereMonth('created_at', $thisMonth)
            ->whereYear('created_at', $thisYear)
            ->select(
                DB::raw('COALESCE(SUM(net_pay), 0) as total_payroll'),
                DB::raw('COALESCE(COUNT(*), 0) as payroll_count')
            )
            ->first();

        $attendanceData = $this->getAttendanceChartData();
        $departmentData = $this->getDepartmentChartData();
        $payrollTrend = $this->getPayrollTrend();
        $leaveTrend = $this->getLeaveTrend();

        return view('admin.dashboard', compact(
            'totalEmployees', 'activeEmployees', 'pendingLeaves',
            'todayPresent', 'todayAbsent', 'monthlyStats',
            'recentLeaves', 'recentPayroll', 'payrollSummary',
            'departmentCounts', 'attendanceData', 'departmentData',
            'payrollTrend', 'leaveTrend'
        ));
    }

    public function attendanceChart()
    {
        return response()->json($this->getAttendanceChartData());
    }

    public function departmentChart()
    {
        return response()->json($this->getDepartmentChartData());
    }

    public function payrollTrend()
    {
        return response()->json($this->getPayrollTrend());
    }

    public function leaveTrend()
    {
        return response()->json($this->getLeaveTrend());
    }

    private function getAttendanceChartData(): array
    {
        $data = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $stats = $this->attendanceCalculator->getMonthlyStats($date->year, $date->month);
            $data[] = [
                'month' => $date->format('M Y'),
                'present' => $stats['present'] ?? 0,
                'absent' => $stats['absent'] ?? 0,
                'late' => $stats['late'] ?? 0,
            ];
        }
        return $data;
    }

    private function getDepartmentChartData(): array
    {
        return DB::table('employees')
            ->select('department', DB::raw('COUNT(*) as total'))
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->get()
            ->all();
    }

    private function getPayrollTrend(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $total = DB::table('payrolls')
                ->whereYear('pay_period', $date->year)
                ->whereMonth('pay_period', $date->month)
                ->sum('net_pay');
            $data[] = [
                'month' => $date->format('M Y'),
                'total' => (float) $total,
            ];
        }
        return $data;
    }

    private function getLeaveTrend(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $approved = DB::table('leave_requests')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', 'approved')
                ->count();
            $pending = DB::table('leave_requests')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('status', 'pending')
                ->count();
            $data[] = [
                'month' => $date->format('M Y'),
                'approved' => $approved,
                'pending' => $pending,
            ];
        }
        return $data;
    }
}

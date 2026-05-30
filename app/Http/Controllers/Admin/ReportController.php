<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AttendanceCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct(
        private AttendanceCalculator $attendanceCalculator
    ) {}

    public function index()
    {
        return view('admin.reports.index');
    }

    public function employees(Request $request)
    {
        $department = $request->get('department');

        $employees = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.*', 'users.name as user_name', 'users.email', 'users.is_active');

        if ($department) {
            $employees->where('employees.department', $department);
        }

        $employees = $employees->orderBy('users.name')->get()->all();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('pdf.report-employees', compact('employees', 'department'));
                return $pdf->download('employees-report.pdf');
            }
        }

        $departments = DB::table('employees')
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->get()
            ->all();

        return view('admin.reports.employees', compact('employees', 'departments', 'department'));
    }

    public function attendance(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $department = $request->get('department');

        $query = DB::table('attendances')
            ->join('employees', 'attendances.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('attendances.*', 'users.name as user_name', 'employees.employee_id as emp_id', 'employees.department')
            ->whereYear('attendances.date', $year)
            ->whereMonth('attendances.date', sprintf('%02d', $month));

        if ($department) {
            $query->where('employees.department', $department);
        }

        $attendances = $query->orderBy('attendances.date')->orderBy('users.name')->get()->all();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('pdf.report-attendance', compact('attendances', 'year', 'month', 'department'));
                return $pdf->download("attendance-report-{$year}-{$month}.pdf");
            }
        }

        $departments = DB::table('employees')
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->get()
            ->all();

        return view('admin.reports.attendance', compact('attendances', 'departments', 'year', 'month', 'department'));
    }

    public function leaves(Request $request)
    {
        $status = $request->get('status');
        $year = $request->get('year', now()->year);

        $query = DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select('leave_requests.*', 'users.name as user_name', 'leave_types.name as leave_type_name')
            ->whereYear('leave_requests.start_date', $year);

        if ($status) {
            $query->where('leave_requests.status', $status);
        }

        $leaves = $query->orderBy('leave_requests.start_date', 'desc')->get()->all();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('pdf.report-leaves', compact('leaves', 'year', 'status'));
                return $pdf->download("leaves-report-{$year}.pdf");
            }
        }

        return view('admin.reports.leaves', compact('leaves', 'year', 'status'));
    }

    public function payroll(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $payPeriod = sprintf('%04d-%02d', $year, $month);

        $payrolls = DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select(
                'payrolls.*',
                'users.name as user_name',
                'employees.employee_id as emp_id',
                'employees.department',
                'employees.position'
            )
            ->where('payrolls.pay_period', $payPeriod)
            ->orderBy('users.name')
            ->get()
            ->all();

        if ($request->has('export')) {
            if ($request->export === 'pdf') {
                $pdf = Pdf::loadView('pdf.report-payroll', compact('payrolls', 'year', 'month', 'payPeriod'));
                return $pdf->download("payroll-report-{$payPeriod}.pdf");
            }
        }

        return view('admin.reports.payroll', compact('payrolls', 'year', 'month', 'payPeriod'));
    }
}

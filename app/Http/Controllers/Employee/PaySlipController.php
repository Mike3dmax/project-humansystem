<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PaySlipController extends Controller
{
    public function index()
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return redirect()->route('employee.dashboard')->with('error', 'Profile not found.');

        $payrolls = Payroll::getByEmployee($employee->id);

        return view('employee.payslips.index', compact('payrolls'));
    }

    public function download(int $id)
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) abort(403);

        $payroll = Payroll::find($id);
        if (!$payroll || $payroll->employee_id !== $employee->id) abort(403);

        $employeeData = \App\Models\Employee::find($payroll->employee_id);
        $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $employeeData->user_id)->first();
        $employeeData->user_name = $user->name;
        $employeeData->email = $user->email;

        $pdf = Pdf::loadView('pdf.payslip', [
            'payroll' => $payroll,
            'employee' => $employeeData,
        ]);

        return $pdf->download("payslip-{$employee->employee_id}-{$payroll->pay_period}.pdf");
    }

    public function view(int $id)
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) abort(403);

        $payroll = Payroll::find($id);
        if (!$payroll || $payroll->employee_id !== $employee->id) abort(403);

        $employeeData = \App\Models\Employee::find($payroll->employee_id);
        $user = \Illuminate\Support\Facades\DB::table('users')->where('id', $employeeData->user_id)->first();
        $employeeData->user_name = $user->name;
        $employeeData->email = $user->email;

        $pdf = Pdf::loadView('pdf.payslip', [
            'payroll' => $payroll,
            'employee' => $employeeData,
        ]);

        return $pdf->stream("payslip-{$employee->employee_id}-{$payroll->pay_period}.pdf");
    }
}

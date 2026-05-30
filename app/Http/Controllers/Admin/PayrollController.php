<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Services\PayrollCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    use AjaxResponse;
    public function __construct(
        private PayrollCalculator $payrollCalculator
    ) {}

    public function index(Request $request)
    {
        $payPeriod = $request->get('pay_period');

        if ($payPeriod) {
            $payrolls = Payroll::getByPayPeriod($payPeriod);
        } else {
            $payrolls = Payroll::all();
        }

        $payPeriods = Payroll::getPayPeriods();
        $summary = Payroll::getMonthlySummary($payPeriod ? substr($payPeriod, 0, 4) : null);

        return view('admin.payroll.index', compact('payrolls', 'payPeriods', 'payPeriod', 'summary'));
    }

    public function create()
    {
        $payPeriod = now()->format('Y-m');
        return view('admin.payroll.create', compact('payPeriod'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'pay_period' => 'required|date_format:Y-m',
        ]);

        try {
            $results = $this->payrollCalculator->generateBulkPayroll($request->pay_period);
            $count = count($results);

            return $this->jsonOrRedirect($request, "Payroll generated for {$count} employees.", route('admin.payroll.index', ['pay_period' => $request->pay_period]));
        } catch (\Exception $e) {
            return $this->jsonError($request, 'Failed to generate payroll: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $payroll = Payroll::find($id);
        if (!$payroll) abort(404);

        $employee = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.*', 'users.name as user_name', 'users.email')
            ->where('employees.id', $payroll->employee_id)
            ->first();

        return view('admin.payroll.show', compact('payroll', 'employee'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate(['status' => 'required|in:draft,approved,paid']);

        $data = ['status' => $request->status, 'updated_at' => now()];
        if ($request->status === 'paid') {
            $data['paid_at'] = now();
        }

        Payroll::update($id, $data);
        return $this->jsonOrRedirect($request, 'Payroll status updated.');
    }

    public function downloadPayslip(int $id)
    {
        $payroll = Payroll::find($id);
        if (!$payroll) abort(404);

        $employee = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.*', 'users.name as user_name', 'users.email')
            ->where('employees.id', $payroll->employee_id)
            ->first();

        $pdf = Pdf::loadView('pdf.payslip', compact('payroll', 'employee'));
        return $pdf->download("payslip-{$employee->employee_id}-{$payroll->pay_period}.pdf");
    }

    public function bulkDownload(Request $request)
    {
        $payPeriod = $request->get('pay_period', now()->format('Y-m'));

        $payrolls = Payroll::getByPayPeriod($payPeriod);

        $pdf = Pdf::loadView('pdf.bulk-payroll', compact('payrolls', 'payPeriod'));
        return $pdf->download("payroll-{$payPeriod}.pdf");
    }

    public function report(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $payPeriod = sprintf('%04d-%02d', $year, $month);

        $payrolls = Payroll::getByPayPeriod($payPeriod);
        $summary = Payroll::getMonthlySummary($year);

        return view('admin.payroll.report', compact('payrolls', 'summary', 'year', 'month', 'payPeriod'));
    }
}

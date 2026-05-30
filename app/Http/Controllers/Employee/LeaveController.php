<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Services\LeaveBalanceService;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    use \App\Http\Controllers\AjaxResponse;
    public function __construct(
        private LeaveBalanceService $leaveBalanceService
    ) {}

    public function index()
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return redirect()->route('employee.dashboard')->with('error', 'Profile not found.');

        $leaves = LeaveRequest::getByEmployee($employee->id);
        $balances = $this->leaveBalanceService->getBalances($employee->id);

        return view('employee.leaves.index', compact('leaves', 'balances'));
    }

    public function create()
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return redirect()->route('employee.dashboard')->with('error', 'Profile not found.');

        $leaveTypes = \App\Models\LeaveType::all();
        $balances = $this->leaveBalanceService->getBalances($employee->id);

        return view('employee.leaves.create', compact('leaveTypes', 'balances'));
    }

    public function store(StoreLeaveRequest $request)
    {
        $employee = Employee::findByUserId(Auth::id());
        if (!$employee) return back()->with('error', 'Profile not found.');

        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        if (!$this->leaveBalanceService->hasSufficientBalance($employee->id, $request->leave_type_id, $totalDays)) {
            return back()->withInput()->with('error', 'Insufficient leave balance.');
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->jsonOrRedirect($request, 'Leave request submitted successfully.', route('employee.leaves.index'));
    }
}

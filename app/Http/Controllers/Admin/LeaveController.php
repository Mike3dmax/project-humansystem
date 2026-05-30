<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    use AjaxResponse;
    public function __construct(
        private LeaveBalanceService $leaveBalanceService
    ) {}

    public function index(Request $request)
    {
        $status = $request->get('status');

        $leaves = DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select(
                'leave_requests.*',
                'users.name as user_name',
                'employees.employee_id as employee_id_number',
                'employees.department',
                'leave_types.name as leave_type_name',
                'leave_types.slug as leave_type_slug'
            );

        if ($status) {
            $leaves->where('leave_requests.status', $status);
        }

        $leaves = $leaves->orderBy('leave_requests.created_at', 'desc')->get()->all();

        return view('admin.leaves.index', compact('leaves'));
    }

    public function approve(Request $request, int $id)
    {
        $leaveRequest = LeaveRequest::find($id);
        if (!$leaveRequest || $leaveRequest->status !== 'pending') {
            return $this->jsonError($request, 'Leave request not found or already processed.');
        }

        LeaveRequest::approve($id, Auth::id());
        return $this->jsonOrRedirect($request, 'Leave request approved.');
    }

    public function reject(Request $request, int $id)
    {
        $request->validate(['notes' => 'nullable|string|max:500']);

        $leaveRequest = LeaveRequest::find($id);
        if (!$leaveRequest || $leaveRequest->status !== 'pending') {
            return $this->jsonError($request, 'Leave request not found or already processed.');
        }

        LeaveRequest::reject($id, Auth::id(), $request->notes);
        return $this->jsonOrRedirect($request, 'Leave request rejected.');
    }

    public function calendar()
    {
        $leaves = DB::table('leave_requests')
            ->join('employees', 'leave_requests.employee_id', '=', 'employees.id')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select(
                'leave_requests.*',
                'users.name as user_name',
                'leave_types.name as leave_type_name',
                'leave_types.slug as leave_type_slug'
            )
            ->where('leave_requests.status', 'approved')
            ->orderBy('leave_requests.start_date')
            ->get()
            ->all();

        return view('admin.leaves.calendar', compact('leaves'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AjaxResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    use AjaxResponse;
    public function index(Request $request)
    {
        $query = $request->get('search');
        $department = $request->get('department');
        $status = $request->get('status');

        if ($query || $department || $status) {
            $employees = Employee::search($query ?? '', $department, $status);
        } else {
            $employees = Employee::all();
        }

        $departments = DB::table('employees')
            ->select('department')
            ->distinct()
            ->orderBy('department')
            ->get()
            ->all();

        return view('admin.employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();

            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'employee',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Employee::create([
                'user_id' => $userId,
                'employee_id' => $request->employee_id,
                'department' => $request->department,
                'position' => $request->position,
                'hire_date' => $request->hire_date,
                'salary' => $request->salary,
                'phone' => $request->phone,
                'address' => $request->address,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return $this->jsonOrRedirect($request, 'Employee created successfully.', route('admin.employees.index'));
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->jsonError($request, 'Failed to create employee: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        $employee = Employee::find($id);
        if (!$employee) abort(404);

        $user = DB::table('users')->where('id', $employee->user_id)->first();

        $attendance = DB::table('attendances')
            ->where('employee_id', $id)
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get()
            ->all();

        $leaves = DB::table('leave_requests')
            ->join('leave_types', 'leave_requests.leave_type_id', '=', 'leave_types.id')
            ->select('leave_requests.*', 'leave_types.name as leave_type_name')
            ->where('leave_requests.employee_id', $id)
            ->orderBy('leave_requests.created_at', 'desc')
            ->limit(10)
            ->get()
            ->all();

        $payrolls = DB::table('payrolls')
            ->where('employee_id', $id)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->all();

        return view('admin.employees.show', compact('employee', 'user', 'attendance', 'leaves', 'payrolls'));
    }

    public function edit(int $id)
    {
        $employee = Employee::find($id);
        if (!$employee) abort(404);

        $user = DB::table('users')->where('id', $employee->user_id)->first();

        return view('admin.employees.edit', compact('employee', 'user'));
    }

    public function update(UpdateEmployeeRequest $request, int $id)
    {
        $employee = Employee::find($id);
        if (!$employee) abort(404);

        try {
            DB::beginTransaction();

            DB::table('users')->where('id', $employee->user_id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'is_active' => $request->boolean('is_active', true),
                'updated_at' => now(),
            ]);

            if ($request->filled('password')) {
                DB::table('users')->where('id', $employee->user_id)->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            Employee::update($id, [
                'employee_id' => $request->employee_id,
                'department' => $request->department,
                'position' => $request->position,
                'hire_date' => $request->hire_date,
                'salary' => $request->salary,
                'phone' => $request->phone,
                'address' => $request->address,
                'updated_at' => now(),
            ]);

            DB::commit();
            return $this->jsonOrRedirect($request, 'Employee updated successfully.', route('admin.employees.index'));
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->jsonError($request, 'Failed to update employee: ' . $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        $employee = Employee::find($id);
        if (!$employee) abort(404);

        try {
            DB::beginTransaction();
            DB::table('users')->where('id', $employee->user_id)->delete();
            Employee::delete($id);
            DB::commit();
            return $this->jsonOrRedirect($request, 'Employee deleted successfully.', route('admin.employees.index'));
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->jsonError($request, 'Failed to delete employee: ' . $e->getMessage());
        }
    }
}

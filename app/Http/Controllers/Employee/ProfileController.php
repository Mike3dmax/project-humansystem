<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    use \App\Http\Controllers\AjaxResponse;
    public function edit()
    {
        $user = Auth::user();
        $employee = Employee::findByUserId($user->id);

        return view('employee.profile', compact('user', 'employee'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::findByUserId($user->id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        DB::table('users')->where('id', $user->id)->update([
            'name' => $request->name,
            'updated_at' => now(),
        ]);

        if ($employee) {
            Employee::update($employee->id, [
                'phone' => $request->phone,
                'address' => $request->address,
                'updated_at' => now(),
            ]);
        }

        if ($request->filled('current_password') && $request->filled('password')) {
            $request->validate([
                'current_password' => ['required', function ($attr, $value, $fail) use ($user) {
                    if (!Hash::check($value, $user->password)) {
                        $fail('Current password is incorrect.');
                    }
                }],
                'password' => ['required', 'confirmed', Password::defaults()],
            ]);

            DB::table('users')->where('id', $user->id)->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return $this->jsonOrRedirect($request, 'Profile updated successfully.');
    }
}

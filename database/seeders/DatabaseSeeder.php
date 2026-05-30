<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin User',
            'email' => 'admin@hrms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Employee users
        $departments = ['Engineering', 'Marketing', 'Sales', 'Human Resources', 'Finance', 'Operations'];
        $positions = [
            'Engineering' => ['Software Engineer', 'Senior Developer', 'DevOps Engineer', 'QA Engineer'],
            'Marketing' => ['Marketing Manager', 'Content Writer', 'SEO Specialist', 'Brand Manager'],
            'Sales' => ['Sales Representative', 'Account Manager', 'Sales Director'],
            'Human Resources' => ['HR Coordinator', 'Recruiter', 'HR Manager'],
            'Finance' => ['Accountant', 'Financial Analyst', 'Finance Manager'],
            'Operations' => ['Operations Manager', 'Supply Chain Coordinator', 'Administrative Assistant'],
        ];

        $employees = [];
        $employeeIds = [];

        for ($i = 1; $i <= 20; $i++) {
            $dept = $departments[array_rand($departments)];
            $posList = $positions[$dept];
            $pos = $posList[array_rand($posList)];

            $userId = DB::table('users')->insertGetId([
                'name' => "Employee {$i}",
                'email' => "employee{$i}@hrms.com",
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $empId = DB::table('employees')->insertGetId([
                'user_id' => $userId,
                'employee_id' => 'EMP' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'department' => $dept,
                'position' => $pos,
                'hire_date' => now()->subMonths(rand(3, 24))->format('Y-m-d'),
                'salary' => rand(30000, 120000),
                'phone' => '555-' . str_pad(rand(1000, 9999), 4, '0'),
                'address' => "{$i} Main Street, City, State",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $employees[] = ['user_id' => $userId, 'emp_id' => $empId, 'dept' => $dept];
            $employeeIds[] = $empId;
        }

        // Leave types
        $leaveTypeIds = [];
        $leaveTypes = [
            ['name' => 'Annual Leave', 'slug' => 'annual', 'days_per_year' => 20, 'requires_approval' => true],
            ['name' => 'Sick Leave', 'slug' => 'sick', 'days_per_year' => 12, 'requires_approval' => true],
            ['name' => 'Personal Leave', 'slug' => 'personal', 'days_per_year' => 5, 'requires_approval' => true],
            ['name' => 'Maternity Leave', 'slug' => 'maternity', 'days_per_year' => 90, 'requires_approval' => true],
            ['name' => 'Public Holiday', 'slug' => 'public-holiday', 'days_per_year' => 10, 'requires_approval' => false],
        ];

        foreach ($leaveTypes as $lt) {
            $leaveTypeIds[] = DB::table('leave_types')->insertGetId(array_merge($lt, [
                'description' => "{$lt['name']} policy",
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Attendance records - last 30 days
        $statuses = ['present', 'present', 'present', 'present', 'present', 'present', 'present', 'late', 'absent'];
        for ($day = 29; $day >= 0; $day--) {
            $date = now()->subDays($day)->format('Y-m-d');
            $dayOfWeek = date('w', strtotime($date));

            if ($dayOfWeek == 0 || $dayOfWeek == 6) continue;

            foreach ($employeeIds as $eid) {
                $status = $statuses[array_rand($statuses)];
                $checkIn = sprintf('08:%02d:00', mt_rand(0, 30));
                $checkOut = sprintf('17:%02d:00', mt_rand(0, 30));

                DB::table('attendances')->insert([
                    'employee_id' => $eid,
                    'date' => $date,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Leave requests
        $leaveStatuses = ['approved', 'approved', 'pending', 'rejected'];
        for ($i = 0; $i < 10; $i++) {
            $emp = $employees[array_rand($employees)];
            $ltId = $leaveTypeIds[array_rand($leaveTypeIds)];
            $startDate = now()->subDays(rand(1, 60));
            $endDate = (clone $startDate)->addDays(rand(1, 3));
            $totalDays = $startDate->diffInDays($endDate) + 1;
            $status = $leaveStatuses[array_rand($leaveStatuses)];

            $data = [
                'employee_id' => $emp['emp_id'],
                'leave_type_id' => $ltId,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'total_days' => $totalDays,
                'reason' => 'Sample leave request for personal reasons.',
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($status !== 'pending') {
                $data['approved_by'] = $adminId;
                $data['approved_at'] = now();
            }

            DB::table('leave_requests')->insert($data);
        }

        // Payroll records - last 3 months
        for ($m = 0; $m < 3; $m++) {
            $payPeriod = now()->subMonths($m)->format('Y-m');

            foreach ($employees as $emp) {
                $employee = DB::table('employees')->where('id', $emp['emp_id'])->first();
                $basicSalary = $employee->salary;
                $allowances = $basicSalary * 0.20;
                $deductions = $basicSalary * 0.07 + 200;
                $tax = $basicSalary > 50000 ? ($basicSalary * 0.1) : 0;
                $netPay = $basicSalary + $allowances - $deductions - $tax;

                DB::table('payrolls')->insert([
                    'employee_id' => $emp['emp_id'],
                    'pay_period' => $payPeriod,
                    'basic_salary' => $basicSalary,
                    'allowances' => round($allowances, 2),
                    'deductions' => round($deductions, 2),
                    'tax' => round($tax, 2),
                    'net_pay' => round($netPay, 2),
                    'working_days' => 22,
                    'present_days' => rand(18, 22),
                    'status' => 'paid',
                    'paid_at' => now()->subMonths($m),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Job openings
        $jobIds = [];
        $jobs = [
            ['title' => 'Senior Software Engineer', 'department' => 'Engineering', 'description' => 'We are looking for a senior software engineer to join our team.', 'requirements' => '5+ years experience in PHP, Laravel, and JavaScript.', 'location' => 'Remote', 'vacancies' => 2],
            ['title' => 'Marketing Manager', 'department' => 'Marketing', 'description' => 'Lead our marketing team to new heights.', 'requirements' => '3+ years in marketing management.', 'location' => 'New York', 'vacancies' => 1],
            ['title' => 'HR Coordinator', 'department' => 'Human Resources', 'description' => 'Support HR operations and employee relations.', 'requirements' => '1+ year HR experience.', 'location' => 'Chicago', 'vacancies' => 1],
        ];

        foreach ($jobs as $job) {
            $jobIds[] = DB::table('job_openings')->insertGetId(array_merge($job, [
                'status' => 'open',
                'posted_at' => now()->subDays(rand(1, 30)),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Job applications
        $appStatuses = ['pending', 'reviewed', 'shortlisted', 'rejected'];
        $names = ['John Smith', 'Jane Doe', 'Bob Johnson'];
        foreach ($jobIds as $ji) {
            foreach ($names as $name) {
                DB::table('job_applications')->insert([
                    'job_opening_id' => $ji,
                    'applicant_name' => $name,
                    'email' => strtolower(str_replace(' ', '.', $name)) . '@email.com',
                    'phone' => '555-' . str_pad(rand(1000, 9999), 4, '0'),
                    'cover_letter' => 'I am very interested in this position and believe my skills would be a great fit.',
                    'status' => $appStatuses[array_rand($appStatuses)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Settings
        $settings = [
            ['key' => 'company_name', 'value' => 'HRMS Corp', 'group' => 'company'],
            ['key' => 'company_address', 'value' => '123 Business Ave, Suite 100, New York, NY 10001', 'group' => 'company'],
            ['key' => 'company_email', 'value' => 'info@hrmscorp.com', 'group' => 'company'],
            ['key' => 'company_phone', 'value' => '+1 (555) 123-4567', 'group' => 'company'],
            ['key' => 'tax_rate', 'value' => '10', 'group' => 'payroll'],
            ['key' => 'currency', 'value' => 'USD', 'group' => 'payroll'],
            ['key' => 'pension_rate', 'value' => '7', 'group' => 'payroll'],
            ['key' => 'health_insurance', 'value' => '200', 'group' => 'payroll'],
            ['key' => 'housing_allowance_rate', 'value' => '15', 'group' => 'payroll'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

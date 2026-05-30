<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Employee
{
    public static function fromStdClass(\stdClass $row): array
    {
        return (array) $row;
    }

    public static function find(int $id): ?\stdClass
    {
        return DB::table('employees')->where('id', $id)->first();
    }

    public static function findByUserId(int $userId): ?\stdClass
    {
        return DB::table('employees')->where('user_id', $userId)->first();
    }

    public static function all(): array
    {
        return DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.*', 'users.name as user_name', 'users.email', 'users.is_active')
            ->orderBy('employees.created_at', 'desc')
            ->get()
            ->all();
    }

    public static function create(array $data): int
    {
        return DB::table('employees')->insertGetId($data);
    }

    public static function update(int $id, array $data): void
    {
        DB::table('employees')->where('id', $id)->update($data);
    }

    public static function delete(int $id): void
    {
        DB::table('employees')->where('id', $id)->delete();
    }

    public static function count(): int
    {
        return DB::table('employees')->count();
    }

    public static function countByDepartment(): array
    {
        return DB::table('employees')
            ->select('department', DB::raw('COUNT(*) as total'))
            ->groupBy('department')
            ->orderBy('total', 'desc')
            ->get()
            ->all();
    }

    public static function search(string $query, ?string $department = null, ?string $status = null): array
    {
        $q = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->select('employees.*', 'users.name as user_name', 'users.email', 'users.is_active')
            ->where(function ($w) use ($query) {
                $w->where('users.name', 'like', "%{$query}%")
                  ->orWhere('employees.employee_id', 'like', "%{$query}%")
                  ->orWhere('employees.position', 'like', "%{$query}%")
                  ->orWhere('users.email', 'like', "%{$query}%");
            });

        if ($department) {
            $q->where('employees.department', $department);
        }

        if ($status) {
            $q->where('employees.status', $status);
        }

        return $q->orderBy('employees.created_at', 'desc')->get()->all();
    }
}

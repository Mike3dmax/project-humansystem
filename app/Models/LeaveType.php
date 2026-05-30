<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class LeaveType
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('leave_types')->where('id', $id)->first();
    }

    public static function all(): array
    {
        return DB::table('leave_types')->orderBy('name')->get()->all();
    }

    public static function create(array $data): int
    {
        return DB::table('leave_types')->insertGetId($data);
    }

    public static function update(int $id, array $data): void
    {
        DB::table('leave_types')->where('id', $id)->update($data);
    }

    public static function delete(int $id): void
    {
        DB::table('leave_types')->where('id', $id)->delete();
    }
}

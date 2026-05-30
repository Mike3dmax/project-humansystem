<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class JobOpening
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('job_openings')->where('id', $id)->first();
    }

    public static function all(): array
    {
        return DB::table('job_openings')->orderBy('created_at', 'desc')->get()->all();
    }

    public static function getOpen(): array
    {
        return DB::table('job_openings')
            ->where('status', 'open')
            ->orderBy('created_at', 'desc')
            ->get()
            ->all();
    }

    public static function create(array $data): int
    {
        return DB::table('job_openings')->insertGetId($data);
    }

    public static function update(int $id, array $data): void
    {
        DB::table('job_openings')->where('id', $id)->update($data);
    }

    public static function delete(int $id): void
    {
        DB::table('job_openings')->where('id', $id)->delete();
    }

    public static function countByStatus(): array
    {
        return DB::table('job_openings')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->all();
    }
}

<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class JobApplication
{
    public static function find(int $id): ?\stdClass
    {
        return DB::table('job_applications')->where('id', $id)->first();
    }

    public static function getByJobOpening(int $jobOpeningId): array
    {
        return DB::table('job_applications')
            ->where('job_opening_id', $jobOpeningId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->all();
    }

    public static function all(): array
    {
        return DB::table('job_applications')
            ->join('job_openings', 'job_applications.job_opening_id', '=', 'job_openings.id')
            ->select('job_applications.*', 'job_openings.title as job_title')
            ->orderBy('job_applications.created_at', 'desc')
            ->get()
            ->all();
    }

    public static function create(array $data): int
    {
        return DB::table('job_applications')->insertGetId($data);
    }

    public static function update(int $id, array $data): void
    {
        DB::table('job_applications')->where('id', $id)->update($data);
    }

    public static function countByStatus(): array
    {
        return DB::table('job_applications')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->all();
    }
}

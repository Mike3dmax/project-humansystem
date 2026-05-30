<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Setting
{
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = DB::table('settings')->where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'updated_at' => now()]
        );
    }

    public static function all(): array
    {
        return DB::table('settings')->orderBy('group')->orderBy('key')->get()->all();
    }

    public static function getByGroup(string $group): array
    {
        return DB::table('settings')->where('group', $group)->orderBy('key')->get()->all();
    }

    public static function delete(string $key): void
    {
        DB::table('settings')->where('key', $key)->delete();
    }
}

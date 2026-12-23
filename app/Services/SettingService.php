<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SettingService
{
    public static function getString(string $key, ?string $default = null): ?string
    {
        $defaults = [
            'system_name' => config('app.name', 'BPMS'),
            'system_logo' => null,
        ];

        $default ??= $defaults[$key] ?? null;

        try {
            if (!Schema::hasTable('settings')) {
                return $default;
            }

            $value = Cache::remember("setting.{$key}", 300, function () use ($key) {
                $row = DB::table('settings')->where('key', $key)->first();
                if (!$row) return null;
                return $row->value ?? null;
            });

            return filled($value) ? (string) $value : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

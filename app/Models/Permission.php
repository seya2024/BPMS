<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    protected $fillable = [
        'name',
        'guard_name',
        'display_name',
        'module',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $permission): void {
            if (empty($permission->module) && ! empty($permission->name)) {
                $permission->module = Str::contains((string) $permission->name, '.')
                    ? Str::before((string) $permission->name, '.')
                    : 'general';
            }
        });
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(UserGroup::class, 'group_permission', 'permission_id', 'group_id');
    }

    public function getModuleCodeAttribute(): string
    {
        $module = (string) ($this->attributes['module'] ?? '');
        if ($module !== '') {
            return $module;
        }

        return Str::contains((string) $this->name, '.')
            ? Str::before((string) $this->name, '.')
            : 'general';
    }

    public function getModuleLabelAttribute(): string
    {
        return Str::of($this->module_code)
            ->replace(['_', '-', '.'], ' ')
            ->trim()
            ->headline()
            ->toString();
    }
}

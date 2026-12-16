<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkingCalendar extends Model
{
    protected $fillable = ['name','branch_id','calendar_type','weekend_days','is_default','is_active'];

    protected function casts(): array
    {
        return [
            'weekend_days' => 'array',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function holidays(): HasMany { return $this->hasMany(WorkingCalendarHoliday::class); }

    public static function forBranch(?int $branchId): ?self
    {
        if ($branchId) {
            $cal = static::query()->where('is_active', true)->where('branch_id', $branchId)->first();
            if ($cal) return $cal;
        }
        return static::query()->where('is_active', true)->where('is_default', true)->first()
            ?? static::query()->where('is_active', true)->whereNull('branch_id')->first();
    }
}

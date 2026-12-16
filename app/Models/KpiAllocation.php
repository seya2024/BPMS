<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiAllocation extends Model
{
    protected $fillable = [
        'kpi_id',
        'parent_allocation_id',
        'district_id',
        'branch_id',
        'outlet_id',
        'working_unit_type',
        'allocated_by',
        'level',
        'period_type',
        'period_start',
        'period_end',
        'target_value',
        'weight_percent',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'target_value' => 'decimal:2',
            'weight_percent' => 'decimal:2',
        ];
    }

    public function kpi(): BelongsTo { return $this->belongsTo(KPI::class, 'kpi_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_allocation_id'); }
    public function children(): HasMany { return $this->hasMany(self::class, 'parent_allocation_id'); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function outlet(): BelongsTo { return $this->belongsTo(Outlet::class); }
    public function allocator(): BelongsTo { return $this->belongsTo(User::class, 'allocated_by'); }
}

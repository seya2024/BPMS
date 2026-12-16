<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeKpiAssignment extends Model
{
    protected $fillable = [
        'kpi_allocation_id',
        'kpi_id',
        'employee_id',
        'branch_id',
        'outlet_id',
        'working_unit_type',
        'district_id',
        'assigned_by',
        'period_type',
        'period_start',
        'period_end',
        'target_value',
        'weight_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'target_value' => 'decimal:2',
            'weight_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function allocation(): BelongsTo { return $this->belongsTo(KpiAllocation::class, 'kpi_allocation_id'); }
    public function kpi(): BelongsTo { return $this->belongsTo(KPI::class, 'kpi_id'); }
    public function employee(): BelongsTo { return $this->belongsTo(User::class, 'employee_id'); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function outlet(): BelongsTo { return $this->belongsTo(Outlet::class); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function assigner(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by'); }
}

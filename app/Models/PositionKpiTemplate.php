<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PositionKpiTemplate extends Model
{
    protected $fillable = [
        'job_position_id','kpi_id','default_weight_percent','default_target_value','default_period_type','is_active'
    ];

    protected function casts(): array
    {
        return [
            'default_weight_percent' => 'decimal:2',
            'default_target_value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function jobPosition(): BelongsTo { return $this->belongsTo(JobPosition::class); }
    public function kpi(): BelongsTo { return $this->belongsTo(KPI::class, 'kpi_id'); }
}

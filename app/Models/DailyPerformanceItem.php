<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyPerformanceItem extends Model
{
    protected $fillable = [
        'daily_performance_report_id','employee_kpi_assignment_id','kpi_id',
        'target_value','actual_value','achievement_percent','weighted_score','transaction_reference','remarks','status','approved_by','approved_at','approval_comment'
    ];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'achievement_percent' => 'decimal:2',
            'weighted_score' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo { return $this->belongsTo(DailyPerformanceReport::class, 'daily_performance_report_id'); }
    public function assignment(): BelongsTo { return $this->belongsTo(EmployeeKpiAssignment::class, 'employee_kpi_assignment_id'); }
    public function kpi(): BelongsTo { return $this->belongsTo(KPI::class, 'kpi_id'); }
}

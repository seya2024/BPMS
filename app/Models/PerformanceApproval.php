<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceApproval extends Model
{
    protected $fillable = [
        'daily_performance_report_id','acted_by','level','action','from_status','to_status','comments','acted_at'
    ];

    protected function casts(): array
    {
        return ['acted_at' => 'datetime'];
    }

    public function report(): BelongsTo { return $this->belongsTo(DailyPerformanceReport::class, 'daily_performance_report_id'); }
    public function actor(): BelongsTo { return $this->belongsTo(User::class, 'acted_by'); }
}

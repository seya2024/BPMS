<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceEvidence extends Model
{
    protected $fillable = [
        'daily_performance_report_id','daily_performance_item_id','uploaded_by','file_name','file_path','mime_type','file_size'
    ];

    public function report(): BelongsTo { return $this->belongsTo(DailyPerformanceReport::class, 'daily_performance_report_id'); }
    public function item(): BelongsTo { return $this->belongsTo(DailyPerformanceItem::class, 'daily_performance_item_id'); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}

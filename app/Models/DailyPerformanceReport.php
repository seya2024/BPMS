<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyPerformanceReport extends Model
{
    protected $fillable = [
        'employee_id',
        'branch_id',
        'outlet_id',
        'district_id',
        'supervisor_id',
        'business_date',
        'status',
        'submitted_at',
        'overall_score',
        'employee_remarks',
    ];

    protected function casts(): array
    {
        return ['business_date' => 'date', 'submitted_at' => 'datetime', 'overall_score' => 'decimal:2'];
    }

    public function employee(): BelongsTo { return $this->belongsTo(User::class, 'employee_id'); }
    public function supervisor(): BelongsTo { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function outlet(): BelongsTo { return $this->belongsTo(Outlet::class); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function items(): HasMany { return $this->hasMany(DailyPerformanceItem::class); }
    public function approvals(): HasMany { return $this->hasMany(PerformanceApproval::class); }
    public function evidence(): HasMany { return $this->hasMany(PerformanceEvidence::class); }
}

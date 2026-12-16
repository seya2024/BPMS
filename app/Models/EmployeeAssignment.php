<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeAssignment extends Model
{
    protected $fillable = [
        'user_id','district_id','branch_id','grade','job_position_id','effective_date','assigned_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function jobPosition(): BelongsTo { return $this->belongsTo(JobPosition::class, 'job_position_id'); }
    public function assignedBy(): BelongsTo { return $this->belongsTo(User::class, 'assigned_by'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePosition extends Model
{
    protected $fillable = [
        'employee_id',
        'job_position_id',
        'department_id',
        'district_id',
        'branch_id',
        'outlet_id',
        'effective_from',
        'effective_to',
        'is_current',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function employee(): BelongsTo { return $this->belongsTo(User::class, 'employee_id'); }
    public function jobPosition(): BelongsTo { return $this->belongsTo(JobPosition::class); }
    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function district(): BelongsTo { return $this->belongsTo(District::class); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function outlet(): BelongsTo { return $this->belongsTo(Outlet::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportingRelationship extends Model
{
    protected $fillable = ['supervisor_id','employee_id','branch_id','starts_on','ends_on','is_active'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date', 'is_active' => 'boolean'];
    }

    public function supervisor(): BelongsTo { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function employee(): BelongsTo { return $this->belongsTo(User::class, 'employee_id'); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
}

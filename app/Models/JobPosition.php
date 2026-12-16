<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosition extends Model
{
    protected $fillable = ['name','code','description','is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function templates(): HasMany { return $this->hasMany(PositionKpiTemplate::class); }
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function employeePositions(): HasMany { return $this->hasMany(EmployeePosition::class); }
}

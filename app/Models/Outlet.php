<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outlet extends Model
{
    protected $fillable = ['branch_id', 'district_id', 'name', 'code', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $outlet): void {
            if ($outlet->branch_id) {
                $branch = Branch::query()->select(['id', 'district_id', 'code'])->find($outlet->branch_id);
                if ($branch) {
                    $outlet->district_id = $branch->district_id;
                    $outlet->code = $branch->code; // Sub-branch/outlet uses the same code as main branch.
                }
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getFilamentName(): string
    {
        return $this->code ? "{$this->name} ({$this->code})" : $this->name;
    }

    public function scopeForBranch($query, int $branchId)
    {
        $branchCode = Branch::query()->whereKey($branchId)->value('code');

        return $query->where(function ($query) use ($branchId, $branchCode) {
            $query->where('branch_id', $branchId);

            if ($branchCode) {
                $query->orWhere('code', $branchCode);
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceRatingScale extends Model
{
    protected $fillable = ['label','min_percent','max_percent','color','bg_color','border_color','sort_order','is_active'];

    protected function casts(): array
    {
        return [
            'min_percent' => 'float',
            'max_percent' => 'float',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function resolveFor(?float $percent): array
    {
        $default = ['label' => 'N/A', 'bg' => '#f1f5f9', 'color' => '#475569', 'border' => '#e2e8f0'];
        if ($percent === null) return $default;

        $scale = static::query()
            ->where('is_active', true)
            ->orderByDesc('min_percent')
            ->get()
            ->first(function ($row) use ($percent) {
                $minOk = $percent >= (float) $row->min_percent;
                $maxOk = $row->max_percent === null ? true : $percent <= (float) $row->max_percent;
                return $minOk && $maxOk;
            });

        if (! $scale) return $default;

        return [
            'label' => $scale->label,
            'bg' => $scale->bg_color,
            'color' => $scale->color,
            'border' => $scale->border_color,
        ];
    }
}

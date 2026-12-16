<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkingCalendarHoliday extends Model
{
    protected $fillable = ['working_calendar_id','holiday_date','name','is_recurring'];

    protected function casts(): array
    {
        return [
            'holiday_date' => 'date',
            'is_recurring' => 'boolean',
        ];
    }

    public function calendar(): BelongsTo { return $this->belongsTo(WorkingCalendar::class, 'working_calendar_id'); }
}

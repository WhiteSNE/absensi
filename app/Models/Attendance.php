<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'site_id',
        'attendance_date',
        'clock_in_at',
        'clock_out_at',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'clock_in_at' => 'datetime',
            'clock_out_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Filter satu hari. Rentang setengah terbuka tetap memakai index pada kolom date.
     *
     * @param  Builder<Attendance>  $query
     */
    public function scopeOnDate(Builder $query, string $date): void
    {
        $query->where('attendance_date', '>=', $date)
            ->where('attendance_date', '<', Carbon::parse($date)->addDay()->toDateString());
    }

    /** @return BelongsTo<Site, $this> */
    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}

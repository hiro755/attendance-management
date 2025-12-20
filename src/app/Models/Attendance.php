<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BreakTime;
use App\Models\RequestApplication;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'work_date',
        'clock_in',
        'clock_out',
        'break_duration',
        'break_start',
        'on_break',
        'note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breakTimes()
    {
        return $this->hasMany(BreakTime::class);
    }

    public function requestApplication()
    {
        return $this->hasOne(RequestApplication::class);
    }


    public function getBreakTimeMinutesAttribute(): int
    {
        return $this->breakTimes->sum(function ($bt) {
            if (!$bt->start || !$bt->end) {
                return 0;
            }
            return Carbon::parse($bt->start)
                ->diffInMinutes(Carbon::parse($bt->end));
        });
    }

    public function getWorkingTimeMinutesAttribute(): ?int
    {
        if (!$this->clock_in || !$this->clock_out) {
            return null;
        }

        $total = Carbon::parse($this->clock_out)
            ->diffInMinutes(Carbon::parse($this->clock_in));

        return $total - $this->break_time_minutes;
    }
}
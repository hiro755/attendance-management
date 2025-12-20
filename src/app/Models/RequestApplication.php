<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Attendance;

class RequestApplication extends Model
{
    use HasFactory;

    protected $table = 'request_applications';

    protected $fillable = [
        'user_id',
        'attendance_id',
        'reason',
        'applied_at',
        'status',

        'clock_in_after',
        'clock_out_after',

        'break_start_1_after',
        'break_end_1_after',

        'break_start_2_after',
        'break_end_2_after',

        'note_after',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}
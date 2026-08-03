<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'status',
        'ip_address',
        'latitude',
        'longitude',
        'is_late',
        'is_early_exit',
        'total_working_hours',
        'is_manual',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
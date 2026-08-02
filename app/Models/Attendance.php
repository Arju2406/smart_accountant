<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'user_id',
        'date',
        'clock_in_time',
        'clock_out_time',
        'latitude',
        'longitude',
        'clock_in_location',
        'clock_out_location',
        'clockin_image',
        'clockout_image',
        'cash_collect',
        'cash_wallet',
        'total_hours'
    ];

    // Hide timestamps in API response
    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
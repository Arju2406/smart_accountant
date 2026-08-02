<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Languages extends Model
{
    protected $table = 'language';

    // Disable timestamps since the table uses custom datetime fields
    public $timestamps = false;

    protected $fillable = [
        'code',
        'language',
        'status',
        'by_default',
        'created_at',
        'updated_at',
    ];
}
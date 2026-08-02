<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminMaintenance extends Model
{
    protected $table = 'admin_maintenance';

    protected $fillable = [
        'maintenance_status',
        'contact_name',
        'contact_email',
        'contact_mobile',
        'contact_watsapp'
    ];
}
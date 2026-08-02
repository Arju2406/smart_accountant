<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'reg_no',
        'name',
        'blood_group',
        'identity_number',
        'relation',
        'relation_name',
        'contact_name',
        'contact_mobile',
        'mobile_country_id',
        'emergency_country_id',
        'company_website',
        'company_currency',
        'instagram_link',
        'youtube_link',
        'company_doc',
        'email',
        'password',
        'user_type',
        'mobile',
        'stripe_id',
        'profile_image',
        'accept_terms_privacy',
        'dob',
        'address',
        'step',
        'otp',
        'is_otp_verified',
        'bank_name',
        'account_number',
        'branch_name',
        'fcm_id',
        'device_type',
        'device_id',
        'auth_token',
        'api_token_expiry',
        'last_login_date',
        'driver_type_id',
        'company_id',
        'status',
        'admin_approval',
        'date_of_join',
        'reject_reason',
        'address_line_1',
        'address_line_2',
        'zipcode',
        'fax_no',
        'hr_no',
        'sos_country_id',
        'emergency_sos_number',
        'flag'
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp'
    ];

    /**
     * Cast fields
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_date' => 'datetime',
        'api_token_expiry' => 'datetime',
    ];
}
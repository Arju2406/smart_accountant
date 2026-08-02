<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CommonController extends Controller
{
    /**
     * Returns the profile payload used by every auth/profile API response.
     *
     * Fixed for the `accountant` users table:
     * - Removed joins/columns that don't exist on this table
     *   (business_documents, mobile_country / emergency_country, driver_type).
     * - user_auth_token is intentionally NOT selected — it should never be
     *   echoed back in an API response.
     * - business_type_id is stored as a JSON array on `users` (multi-select),
     *   decoded here and resolved to names via `business_type`.
     */
    public static function getUserDetail($user_id)
    {
        $user = DB::table('users')
            ->where('id', $user_id)
            ->select(
                'id',
                'full_name',
                'business_name',
                'business_type_id',
                'email',
                'mobile',
                'user_type',
                'user_image',
                'otp_verify',
                'step',
                'device_type',
                'created_at',
                'updated_at'
            )
            ->first();

        if (!$user) {
            return null;
        }

        // Profile image URL
        $user->user_image = !empty($user->user_image)
            ? url('public/uploads/users/' . $user->user_image)
            : url('public/images/avatar/avatar.png');

        // Decode multi-select business types and attach id + name pairs
        $businessTypeIds = !empty($user->business_type_id)
            ? json_decode($user->business_type_id, true)
            : [];

        $user->business_type_id = $businessTypeIds ?: [];

        $user->business_types = !empty($businessTypeIds)
            ? DB::table('business_type')
                ->whereIn('id', $businessTypeIds)
                ->select('id', 'name')
                ->get()
            : [];

        return $user;
    }
}
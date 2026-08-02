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
     * - user_auth_token is selected and re-exposed as `auth_token` since
     *   clients (e.g. VerifyOtp/login) rely on this payload to obtain the
     *   token issued at login.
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
                'user_auth_token',
                'token_expired_at',
                'created_at',
                'updated_at'
            )
            ->first();

        if (!$user) {
            return null;
        }

        // Re-expose under a clearer public name; drop the raw column.
        $user->auth_token = $user->user_auth_token;
        unset($user->user_auth_token);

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

    /**
     * Same shape as getUserDetail(), for callers (Login/ResendOtp) that need
     * to respond before an account exists — e.g. first-time signup, where
     * the row is only created later in VerifyOtp.
     */
    public static function emptyUserDetail($mobile = null)
    {
        return (object) [
            'id'               => null,
            'full_name'        => null,
            'business_name'    => null,
            'business_type_id' => [],
            'email'            => null,
            'mobile'           => $mobile,
            'user_type'        => null,
            'user_image'       => url('public/images/avatar/avatar.png'),
            'otp_verify'       => null,
            'step'             => null,
            'device_type'      => null,
            'auth_token'       => null,
            'token_expired_at' => null,
            'created_at'       => null,
            'updated_at'       => null,
            'business_types'   => [],
        ];
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CommonController;

class ApiController extends Controller
{
    /**
     * Validates the Authorization token header against `users`.
     * Returns null when the token is valid, or a JSON response to short-circuit the caller.
     */
    public function getAuthToken($user_id, $token)
    {
        $user = DB::table('users')->where('id', $user_id)->first();

        if (!$user) {
            return response()->json([
                'status'  => 2,
                'message' => 'User not found',
                'data'    => null
            ]);
        }

        if ($user->user_auth_token !== $token) {
            return response()->json([
                'status'  => 4,
                'message' => 'Invalid Token',
                'data'    => null
            ]);
        }

        if ($user->token_expired_at && now()->gt($user->token_expired_at)) {
            return response()->json([
                'status'  => 4,
                'message' => 'Token Expired',
                'data'    => null
            ]);
        }

        return null;
    }

    /**
     * Login by mobile number only. Works for both existing users and
     * first-time logins — OTP is sent either way; the account is created
     * on VerifyOtp. Email is collected later, in UpdateProfile.
     */
    public function Login(Request $request)
    {
        try {

            $mobile = trim($request->mobile);

            $validator = Validator::make($request->all(), [
                'mobile'      => 'required|digits_between:8,15',
                'device_type' => 'required|in:ANDROID,IOS,WEBSITE',
                'fcm_id'      => 'required'
            ], [
                'mobile.required'       => 'Enter your mobile number.',
                'mobile.digits_between' => 'Mobile number must be between 8 and 15 digits.',
                'device_type.required'  => 'Device type is required.',
                'device_type.in'        => 'Device type must be ANDROID, IOS or WEBSITE.',
                'fcm_id.required'       => 'FCM id is required.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first(),
                    'data'    => null
                ]);
            }

            $user = DB::table('users')->where('mobile', $mobile)->first();

            if ($user) {
                // Existing account — persist device/push info right away.
                DB::table('users')->where('id', $user->id)->update([
                    'device_type' => $request->device_type,
                    'fcm_token'   => $request->fcm_id,
                    'updated_at'  => now(),
                ]);
            }

            $this->SendMobileOTP($user->id ?? 0, $mobile, $request->device_type, $request->fcm_id);

            $user_detail = $user ? CommonController::getUserDetail($user->id) : CommonController::emptyUserDetail($mobile);

            return response()->json([
                'status'  => 1,
                'message' => 'OTP has been sent successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage(),
                'data'    => null
            ]);
        }
    }

    public function SendMobileOTP($user_id, $mobile, $device_type = null, $fcm_id = null)
    {
        $date = now();

        // TODO: dev-only static OTP. Wire up a real OTP/SMS gateway before production.
        $otp = '123456';

        if ($user_id > 0) {

            DB::table('users')->where('id', $user_id)->update([
                'otp_no'     => $otp,
                'updated_at' => $date,
            ]);

        } else {

            // Resend calls don't pass device_type/fcm_id — keep whatever
            // Login originally stored instead of wiping it on delete+insert.
            $existing = DB::table('signupotp')->where('mobile', $mobile)->first();

            DB::table('signupotp')->where('mobile', $mobile)->delete();

            DB::table('signupotp')->insert([
                'mobile'      => $mobile,
                'otp'         => $otp,
                'device_type' => $device_type ?? ($existing->device_type ?? null),
                'fcm_token'   => $fcm_id ?? ($existing->fcm_token ?? null),
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }
    }

    public function ResendOtp(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'mobile' => 'required|digits_between:8,15'
            ], [
                'mobile.required'       => 'Enter your mobile number.',
                'mobile.digits_between' => 'Mobile number must be between 8 and 15 digits.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first(),
                    'data'    => null
                ]);
            }

            $mobile = trim($request->mobile);
            $user   = DB::table('users')->where('mobile', $mobile)->first();

            $this->SendMobileOTP($user->id ?? 0, $mobile);

            $user_detail = $user ? CommonController::getUserDetail($user->id) : CommonController::emptyUserDetail($mobile);

            return response()->json([
                'status'  => 1,
                'message' => 'OTP resent successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage(),
                'data'    => null
            ]);
        }
    }

    public function VerifyOtp(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'mobile' => 'required|digits_between:8,15',
                // dev OTP "123456" is 6 digits — keep in sync with SendMobileOTP.
                'otp'    => 'required|digits:6'
            ], [
                'mobile.required'       => 'Enter your mobile number.',
                'mobile.digits_between' => 'Mobile number must be between 8 and 15 digits.',
                'otp.required'          => 'Enter OTP.',
                'otp.digits'            => 'OTP must be 6 digits.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first(),
                    'data'    => null
                ]);
            }

            $mobile = trim($request->mobile);
            $otp    = $request->otp;

            $user = DB::table('users')->where('mobile', $mobile)->first();

            if ($user) {

                // Existing user
                if ($user->otp_no != $otp) {
                    return response()->json([
                        'status'  => 0,
                        'message' => 'Invalid OTP',
                        'data'    => CommonController::emptyUserDetail($mobile)
                    ]);
                }

                $user_id = $user->id;

            } else {

                // First-time login — check the pre-signup OTP record
                $signupOtp = DB::table('signupotp')
                    ->where('mobile', $mobile)
                    ->where('otp', $otp)
                    ->first();

                if (!$signupOtp) {
                    return response()->json([
                        'status'  => 0,
                        'message' => 'Invalid OTP',
                        'data'    => CommonController::emptyUserDetail($mobile)
                    ]);
                }

                // device_type / fcm_id were collected in Login and stored on
                // this signupotp row since no users row existed yet.
                $user_id = DB::table('users')->insertGetId([
                    'mobile'      => $mobile,
                    'user_type'   => 'USER',
                    'otp_verify'  => 'NOT_VERIFIED',
                    'step'        => 0,
                    'device_type' => $signupOtp->device_type ?? null,
                    'fcm_token'   => $signupOtp->fcm_token ?? null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('signupotp')->where('mobile', $mobile)->delete();
            }

            // Issue auth token, 30 day expiry
            $token  = bin2hex(openssl_random_pseudo_bytes(16));
            $expiry = now()->addDays(30)->format('Y-m-d H:i:s');

            $updateData = [
                'otp_no'           => null,
                'otp_verify'       => 'VERIFIED',
                'user_auth_token'  => $token,
                'token_expired_at' => $expiry,
                'updated_at'       => now(),
            ];

            if ($request->filled('fcm_token')) {
                $updateData['fcm_token'] = $request->fcm_token;
            }

            DB::table('users')->where('id', $user_id)->update($updateData);

            $user_detail = CommonController::getUserDetail($user_id);

            return response()->json([
                'status'  => 1,
                'message' => 'OTP verified successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage(),
                'data'    => null
            ]);
        }
    }

    public function Logout(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first()
                ]);
            }

            $token = $request->header('Authorization');
            if ($resp = $this->getAuthToken($request->user_id, $token)) {
                return $resp;
            }

            DB::table('users')->where('id', $request->user_id)->update([
                'user_auth_token' => null,
                'updated_at'      => now(),
            ]);

            $user_detail = CommonController::getUserDetail($request->user_id);

            return response()->json([
                'status'  => 1,
                'message' => 'Logout successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 0,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function businessTypeList()
    {
        try {

            $businessTypes = DB::table('business_type')
                ->select('id', 'name')
                ->where('status', 'ACTIVE')
                ->orderBy('id', 'ASC')
                ->get();

            if ($businessTypes->isEmpty()) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'No business types found',
                    'data'    => []
                ]);
            }

            return response()->json([
                'status'  => 1,
                'message' => 'Business type list fetched successfully',
                'data'    => $businessTypes
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Completes the profile after OTP login: collects the user's email here
     * (mobile alone was used to log in), plus name and business details.
     */
    public function UpdateProfile(Request $request)
    {
        try {

            $user_id = $request->user_id;

            $validator = Validator::make($request->all(), [
                'user_id'              => 'required|exists:users,id',
                'full_name'            => 'required|string|max:255',
                'email'                => 'required|email|unique:users,email,' . $user_id,
                'business_name'        => 'required|string|max:255',
                'business_type_id'     => 'required|array|min:1',
                'business_type_id.*'   => 'integer|exists:business_type,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first()
                ]);
            }

            $token = $request->header('Authorization');
            if ($resp = $this->getAuthToken($user_id, $token)) {
                return $resp;
            }

            DB::table('users')->where('id', $user_id)->update([
                'email'            => $request->email,
                'full_name'        => $request->full_name,
                'business_name'    => $request->business_name,
                'business_type_id' => json_encode($request->business_type_id),
                'step'             => 1,
                'updated_at'       => now(),
            ]);

            $user_detail = CommonController::getUserDetail($user_id);

            return response()->json([
                'status'  => 1,
                'message' => 'Profile updated successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function updateUserImage(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'user_id'    => 'required|exists:users,id',
                'user_image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => $validator->errors()->first()
                ]);
            }

            $token = $request->header('Authorization');
            if ($resp = $this->getAuthToken($request->user_id, $token)) {
                return $resp;
            }

            $user_id = $request->user_id;
            $user    = DB::table('users')->where('id', $user_id)->first();

            if (!$user) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'User not found'
                ]);
            }

            $uploadPath = public_path('uploads/users/');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($user->user_image && File::exists($uploadPath . $user->user_image)) {
                File::delete($uploadPath . $user->user_image);
            }

            $file     = $request->file('user_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);

            DB::table('users')->where('id', $user_id)->update([
                'user_image' => $filename,
                'updated_at' => now(),
            ]);

            $user_detail = CommonController::getUserDetail($user_id);

            return response()->json([
                'status'  => 1,
                'message' => 'Profile image updated successfully',
                'data'    => $user_detail
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function userinfo(Request $request)
    {
        try {
            $user_id = $request->user_id;
            $token   = $request->header('Authorization');

            $token_check = $this->getAuthToken($user_id, $token);
            if ($token_check) {
                return $token_check;
            }

            $user = CommonController::getUserDetail($user_id);

            if (!$user) {
                return response()->json([
                    'status'  => 0,
                    'message' => 'User not found'
                ]);
            }

            return response()->json([
                'status'  => 1,
                'message' => 'User details fetched successfully',
                'data'    => $user
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'status'  => 0,
                'message' => $th->getMessage()
            ]);
        }
    }
}
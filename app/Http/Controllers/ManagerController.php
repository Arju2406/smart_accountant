<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Http\Controllers\CommonController;

class ManagerController extends Controller
{
    private function getCompanyId(): int
    {
        $user = auth()->user();

        // If logged in as MANAGER (owner), use their own ID
        if ($user->user_type === 'MANAGER') {
            return $user->id;
        }

        // If HR or SUB_MANAGER, use their company_id (owner's ID)
        return (int) $user->company_id;
    }

    // =========================================================
    //  AUTH
    // =========================================================

  public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('Manager.login');
    }

    public function waitingApproval($id)
{
    $user = User::where('id', $id)
        ->where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->firstOrFail();

    if (strtolower($user->admin_approval) === 'approved') {
        return redirect()->route('manager.login')
            ->with('success', 'Your account has been approved. Please login.');
    }

    if (strtolower(trim($user->admin_approval)) === 'rejected') {

            return redirect()
                ->route('manager.register')
                ->withInput([
                    'name'                 => $user->name,
                    'mobile'               => $user->mobile,
                    'email'                => $user->email,
                    'company_code'         => $user->company_code,
                    'company_currency'     => $user->company_currency,
                    'contact_name'         => $user->contact_name,
                    // 'door_no'              => $user->door_no,
                    'address_line_1'       => $user->address_line_1,
                    'address_line_2'       => $user->address_line_2,
                    'zipcode'              => $user->zipcode,
                    'fax_no'               => $user->fax_no,
                    'hr_no'                => $user->hr_no,
                    'mobile_country_id'    => $user->mobile_country_id,
                    'emergency_country_id' => $user->emergency_country_id,
                    'contact_mobile'       => $user->contact_mobile,
                    'company_website'      => $user->company_website,
                    'instagram_link'       => $user->instagram_link,
                    'youtube_link'         => $user->youtube_link,
                    'accept_terms_privacy' => 1,
                ])
                ->with('old_company_doc', $user->company_doc)
                ->with('reject_reason', $user->reject_reason ?? 'Your request was rejected. Please update details and resubmit.');
        }

    return view('Manager.waiting_approval', compact('user'));
}

    public function login(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard')
                ->with('info', 'You are already logged in.');
        }

        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email.'
            ])->withInput();
        }

        if ($user->status == 'INACTIVE') {
            return back()->withErrors([
                'email' => 'Your account is inactive. Please contact support.'
            ])->withInput();
        }

        if ($user->user_type == 'ADMIN') {
            return back()->withErrors([
                'email' => 'Admin are not allowed to login here.'
            ])->withInput();
        }

        if ($user->flag == 1) {
            return back()->withErrors([
                'email' => 'This account has been deleted.'
            ])->withInput();
        }

        $approvalStatus = strtolower(trim($user->admin_approval ?? 'pending'));

        if ($approvalStatus === 'pending') {
           return redirect()->route('manager.waiting.approval', $user->id);
        }

        if ($approvalStatus === 'rejected') {
            return redirect()
                ->route('manager.register')
                ->withInput([
                    'name'                 => $user->name,
                    'mobile'               => $user->mobile,
                    'email'                => $user->email,
                    'company_code'         => $user->company_code,
                    'company_currency'     => $user->company_currency,
                    'contact_name'         => $user->contact_name,
                    // 'door_no'              => $user->door_no,
                    'address_line_1'       => $user->address_line_1,
                    'address_line_2'       => $user->address_line_2,
                    'zipcode'              => $user->zipcode,
                    'fax_no'               => $user->fax_no,
                    'hr_no'                => $user->hr_no,
                    'mobile_country_id'    => $user->mobile_country_id,
                    'emergency_country_id' => $user->emergency_country_id,
                    'contact_mobile'       => $user->contact_mobile,
                    'company_website'      => $user->company_website,
                    'instagram_link'       => $user->instagram_link,
                    'youtube_link'         => $user->youtube_link,
                    'accept_terms_privacy' => 1,
                ])
                ->with('old_company_doc', $user->company_doc)
                ->with('reject_reason', $user->reject_reason ?? 'Your request was rejected. Please update details and resubmit.');
        }

        if ($approvalStatus !== 'approved') {
            return back()->withErrors([
                'email' => 'Your account approval status is invalid. Please contact support.'
            ])->withInput();
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            Auth::user()->update([
                'last_login_date' => now()
            ]);

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'password' => 'The password you entered is incorrect.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('manager.login')->with('success', 'You have been logged out.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $currencies = DB::table('currency')
        ->select('id', 'code', 'symbol','country_name')
        ->where('is_display', 1)
        ->orderBy('code', 'ASC')
        ->get();

      $countries = DB::table('countries')
        ->where('status', 'ACTIVE')
        ->orderBy('position', 'ASC')
        ->orderBy('name', 'ASC')
        ->select('id', 'name', 'phonecode', 'min_digit', 'max_digit', 'country_flag')
        ->get();

    return view('Manager.register', compact('currencies', 'countries'));
    }

    public function register(Request $request)
    {
        $rejectedUser = null;

        if ($request->filled('email')) {
            $rejectedUser = User::where('email', $request->email)
                ->where('user_type', 'MANAGER')
                ->where('admin_approval', 'Rejected')
                ->where('flag', 0)
                ->first();
        }

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'name')
                    ->where(function ($query) {
                        return $query->where('user_type', 'MANAGER')
                                    ->where('admin_approval', '!=', 'Rejected');
                    })
                    ->ignore($rejectedUser->id ?? null),
            ],

            'mobile' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'mobile')->ignore($rejectedUser->id ?? null),
            ],

            'company_currency' => 'required|exists:currency,id',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($rejectedUser->id ?? null),
            ],

            'password'             => 'required|min:6|confirmed',
            'contact_name'         => 'required|string|max:255',
            'contact_mobile'       => 'required|string|max:20',
            'company_website'      => 'nullable|url|max:255',
            'instagram_link'       => 'nullable|url|max:255',
            'youtube_link'         => 'nullable|url|max:255',

            'company_doc'          => $rejectedUser
                                        ? 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
                                        : 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'accept_terms_privacy' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($rejectedUser) {
            $docPath = $rejectedUser->company_doc;

            if ($request->hasFile('company_doc')) {
                $docPath = $request->file('company_doc')->store('company_docs', 'public');
            }

            $rejectedUser->update([
                'name'                  => $request->name,
                'mobile'                => $request->mobile,
                'email'                 => $request->email,
                'company_currency'      => $request->company_currency,
                'password'              => Hash::make($request->password),
                'contact_name'          => $request->contact_name,
                'mobile_country_id'     => $request->mobile_country_id,
                'emergency_country_id'  => $request->emergency_country_id,
                'contact_mobile'        => $request->contact_mobile,
                'company_website'       => $request->company_website,
                'instagram_link'        => $request->instagram_link,
                // 'address'               =>$request->address,
                // 'door_no'               => $request->door_no,
                'address_line_1'        => $request->address_line_1,
                'address_line_2'        => $request->address_line_2,
                'zipcode'               => $request->zipcode,
                'fax_no'                => $request->fax_no,
                'hr_no'                 => $request->hr_no,
                'youtube_link'          => $request->youtube_link,
                'company_doc'           => $docPath,
                'accept_terms_privacy'  => 1,
                'user_type'             => 'MANAGER',
                'status'                => 'ACTIVE',
                'admin_approval'        => 'Pending',
                'reject_reason'         => null,
                'flag'                  => 0,
            ]);

            $user = $rejectedUser;

            return redirect()->route('manager.waiting.approval', $user->id);
        }

        $docPath = null;

        if ($request->hasFile('company_doc')) {
            $docPath = $request->file('company_doc')->store('company_docs', 'public');
        }

        $user = User::create([
            'name'                  => $request->name,
            'mobile'                => $request->mobile,
            'email'                 => $request->email,
            'company_currency'      => $request->company_currency,
            'password'              => Hash::make($request->password),
            'contact_name'          => $request->contact_name,
            'mobile_country_id'     => $request->mobile_country_id,
            'emergency_country_id'  => $request->emergency_country_id,
            'contact_mobile'        => $request->contact_mobile,
            'company_website'       => $request->company_website,
            // 'address'               =>$request->address,
            'door_no'               => $request->door_no,
            'address_line_1'        => $request->address_line_1,
            'address_line_2'        => $request->address_line_2,
            'zipcode'               => $request->zipcode,
            'fax_no'                => $request->fax_no,
            'hr_no'                 => $request->hr_no,
            'instagram_link'        => $request->instagram_link,
            'youtube_link'          => $request->youtube_link,
            'company_doc'           => $docPath,
            'accept_terms_privacy'  => 1,
            'user_type'             => 'MANAGER',
            'status'                => 'ACTIVE',
            'admin_approval'        => 'Pending',
            'reject_reason'         => null,
            'flag'                  => 0,
        ]);

        return redirect()->route('manager.waiting.approval', $user->id);
    }

    

    // =========================================================
    //  DASHBOARD
    // =========================================================

   public function dashboard()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    // ── Driver Stats ──────────────────────────────────────
    $total_drivers   = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)->count();

    $active_drivers  = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)->where('status', 'ACTIVE')->count();

    $pending_drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)->where('admin_approval', 'Pending')->count();

    $approved_drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)->where('admin_approval', 'Approved')->count();

    // ── Today Attendance ──────────────────────────────────
    $today = now()->toDateString();

    $today_present = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('users.company_id', $manager_id)
        ->where('attendance.date', $today)
        ->count();

    $today_clocked_out = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('users.company_id', $manager_id)
        ->where('attendance.date', $today)
        ->whereNotNull('attendance.clock_out_time')
        ->count();

    // ── Last 7 Days Attendance Chart ──────────────────────
    $attendance_chart = [];
    for ($i = 6; $i >= 0; $i--) {
        $date  = now()->subDays($i)->toDateString();
        $label = now()->subDays($i)->format('d M');
        $count = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.company_id', $manager_id)
            ->where('attendance.date', $date)
            ->count();
        $attendance_chart[] = [
            'date'  => $label,
            'count' => $count,
        ];
    }

    // ── Leave Stats ───────────────────────────────────────
    $pending_leaves  = DB::table('leaves')
        ->join('users', 'users.id', '=', 'leaves.user_id')
        ->where('users.company_id', $manager_id)
        ->where('leaves.status', 'PENDING')
        ->count();

    $approved_leaves = DB::table('leaves')
        ->join('users', 'users.id', '=', 'leaves.user_id')
        ->where('users.company_id', $manager_id)
        ->where('leaves.status', 'APPROVED')
        ->whereMonth('leaves.from_date', now()->month)
        ->count();

    // ── Emergency Stats ───────────────────────────────────
    $open_emergencies = DB::table('emergencies')
        ->where('company_id', $manager_id)
        ->where('status', 'OPEN')
        ->count();

    // ── Ticket Stats ──────────────────────────────────────
    $open_tickets = DB::table('tickets')
        ->where('company_id', $manager_id)
        ->where('status', 'OPEN')
        ->count();

    // ── Vehicle Stats ─────────────────────────────────────
    $total_vehicles = DB::table('company_vehicles')
        ->where('company_id', $manager_id)
        ->count();

    $pending_vehicles = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->where('users.company_id', $manager_id)
        ->where(function($q) {
            $q->whereNull('vd.overall_status')
              ->orWhere('vd.overall_status', 'PENDING');
        })
        ->count();

    // ── Recent Pending Leaves ─────────────────────────────
    $recent_leaves = DB::table('leaves')
        ->join('users', 'users.id', '=', 'leaves.user_id')
        ->leftJoin('leave_types', 'leave_types.id', '=', 'leaves.leave_type_id')
        ->where('users.company_id', $manager_id)
        ->where('leaves.status', 'PENDING')
        ->select(
            'leaves.*',
            'users.name as driver_name',
            'users.profile_image',
            'leave_types.name as leave_type_name'
        )
        ->orderBy('leaves.created_at', 'desc')
        ->limit(5)
        ->get();

    // ── Recent Emergencies ────────────────────────────────
    $recent_emergencies = DB::table('emergencies as e')
        ->join('users as u', 'u.id', '=', 'e.user_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('e.company_id', $manager_id)
        ->select('e.*', 'u.name as driver_name', 'vt.name as type_name')
        ->orderBy('e.created_at', 'desc')
        ->limit(5)
        ->get();

    // ── Today's Attendance List ───────────────────────────
    $today_attendance = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('users.company_id', $manager_id)
        ->where('attendance.date', $today)
        ->select(
            'attendance.*',
            'users.name as driver_name',
            'users.profile_image'
        )
        ->orderBy('attendance.clock_in_time', 'desc')
        ->limit(5)
        ->get();

    return view('Manager.dashboard', compact(
        'total_drivers', 'active_drivers', 'pending_drivers', 'approved_drivers',
        'today_present', 'today_clocked_out',
        'attendance_chart',
        'pending_leaves', 'approved_leaves',
        'open_emergencies', 'open_tickets',
        'total_vehicles', 'pending_vehicles',
        'recent_leaves', 'recent_emergencies', 'today_attendance'
    ));
}

    // =========================================================
    //  ADMIN MANAGEMENT
    // =========================================================

    public function adminList()
    {
        $admins = User::where('user_type', 'ADMIN')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Manager.admin_list', compact('admins'));
    }

    public function storeAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'mobile'   => 'required|string|max:20|unique:users,mobile',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        }

        try {
            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'mobile'    => $request->mobile,
                'password'  => Hash::make($request->password),
                'user_type' => 'ADMIN',
                'status'    => 'ACTIVE',
                'flag'      => 0,
            ]);

            return redirect()->route('admin.list')->with('success', 'Admin created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to create admin. Please try again.');
        }
    }

    public function showAdmin($id)
    {
        $admin = User::where('id', $id)->where('user_type', 'ADMIN')->where('flag', 0)->firstOrFail();
        return view('Manager.admin_detail', compact('admin'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $admin = User::where('id', $id)->where('user_type', 'ADMIN')->where('flag', 0)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'mobile' => 'required|string|max:20|unique:users,mobile,' . $id,
            'email'  => 'required|email|max:255|unique:users,email,' . $id,
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Please fix the validation errors.');
        }

        try {
            $admin->update([
                'name'   => $request->name,
                'mobile' => $request->mobile,
                'email'  => $request->email,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.list')->with('success', 'Admin updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update admin. Please try again.');
        }
    }

    public function deleteAdmin($id)
    {
        $admin = User::where('id', $id)->where('user_type', 'ADMIN')->where('flag', 0)->firstOrFail();

        try {
            $admin->update(['flag' => 1]);
            return redirect()->route('admin.list')->with('success', 'Admin deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete admin. Please try again.');
        }
    }

     // =========================================================
    //  HR MANAGEMENT
    // =========================================================


    public function hrList()
    {
        $manager_id = $this->getCompanyId();

        $company = User::where('id', $manager_id)->first();

        $companyCountry = DB::table('countries')
            ->where('id', $company->mobile_country_id ?? null)
            ->first();

        $hrs = User::where('user_type', 'HR')
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Manager.hr_list', compact('hrs', 'companyCountry'));
    }

    public function storeHr(Request $request)
    {
        $manager_id = auth()->id();
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users,email',
            'mobile'                => 'required|string|max:20|unique:users,mobile',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator, 'addHr')  // ← named bag 'addHr'
                    ->withInput();
            }

        try {
            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'mobile'    => $request->mobile,
                'password'  => Hash::make($request->password),
                'user_type' => 'HR',
                'company_id' => $manager_id,
                'admin_approval'  => 'Approved',
                'status'    => 'ACTIVE',
                'flag'      => 0,
            ]);

            return redirect()->route('hr.list')->with('success', 'HR created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create HR. Please try again.');
        }
    }

    public function updateHr(Request $request, $id)
    {
        $hr = User::where('id', $id)->where('user_type', 'HR')->where('flag', 0)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'mobile' => 'required|string|max:20|unique:users,mobile,' . $id,
            'email'  => 'required|email|max:255|unique:users,email,' . $id,
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator, 'editHr_'.$id)->withInput()->with('error', 'Please fix the validation errors.');
        }

        try {
            $hr->update([
                'name'   => $request->name,
                'mobile' => $request->mobile,
                'email'  => $request->email,
                'status' => $request->status,
            ]);

            return redirect()->route('hr.list')->with('success', 'HR updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update HR. Please try again.');
        }
    }

    public function deleteHr($id)
    {
        $hr = User::where('id', $id)->where('user_type', 'HR')->where('flag', 0)->firstOrFail();

        try {
            $hr->update(['flag' => 1]);
            return redirect()->route('hr.list')->with('success', 'HR deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete HR. Please try again.');
        }
    }

    // =========================================================
    //  MANAGER MANAGEMENT
    // =========================================================

   
    public function managerList()
    {
        $manager_id = $this->getCompanyId();

        $company = User::where('id', $manager_id)->first();

        $companyCountry = DB::table('countries')
            ->where('id', $company->mobile_country_id ?? null)
            ->first();

        $managers = User::whereIn('user_type', ['SUB_MANAGER'])
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Manager.manager_list', compact('managers', 'companyCountry'));
    }

    public function storeManager(Request $request)
    {

         $manager_id = auth()->id();
        //  print_r($manager_id);
        // exit;
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|max:255|unique:users,email',
            'mobile'                => 'required|string|max:20|unique:users,mobile',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'addManager')  // ← named bag, this is the key change
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        }

        try {
            User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'mobile'    => $request->mobile,
                'password'  => Hash::make($request->password),
                'user_type' => 'SUB_MANAGER',
                'company_id' => $manager_id,
                'admin_approval'  => 'Approved',
                'status'    => 'ACTIVE',
                'flag'      => 0,
            ]);

            return redirect()->route('manager.list')->with('success', 'Manager created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create manager. Please try again.');
        }
    }

    public function updateManager(Request $request, $id)
    {
        $manager = User::where('id', $id)->where('user_type', 'SUB_MANAGER')->where('flag', 0)->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'mobile' => 'required|string|max:20|unique:users,mobile,' . $id,
            'email'  => 'required|email|max:255|unique:users,email,' . $id,
            'status' => 'required|in:ACTIVE,INACTIVE',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator, 'editManager_'.$id)->withInput()->with('error', 'Please fix the validation errors.');
        }

        try {
            $manager->update([
                'name'   => $request->name,
                'mobile' => $request->mobile,
                'email'  => $request->email,
                'status' => $request->status,
            ]);

            return redirect()->route('manager.list')->with('success', 'Manager updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update manager. Please try again.');
        }
    }

    public function deleteManager($id)
    {
        $manager = User::where('id', $id)->where('user_type', 'SUB_MANAGER')->where('flag', 0)->firstOrFail();

        try {
            $manager->update(['flag' => 1]);
            return redirect()->route('manager.list')->with('success', 'Manager deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete manager. Please try again.');
        }
    }
    public function rejectDriverApproval()
    {
        if (!auth()->check()) {
            return redirect()->route('manager.login');
        }
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();
    
        $drivers = User::where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('admin_approval', 'rejected')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    
            
        return view('Manager.pending_driver_approval', compact('drivers'));
    }
    public function pendingDriverApproval()
    {
        if (!auth()->check()) {
            return redirect()->route('manager.login');
        }
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();
    
        $drivers = User::where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('admin_approval', 'Pending')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    
            
        return view('Manager.pending_driver_approval', compact('drivers'));
    }
    public function pendingDriverDetail($id)
    {
        if (!auth()->check()) {
            return redirect()->route('manager.login');
        }

        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();
    
        $driver = User::where('id', $id)
            ->where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->firstOrFail();
    
        $document = DB::table('business_documents')
            ->where('user_id', $id)
            ->first();
    
        return view('Manager.pending_driver_detail', compact('driver', 'document'));
    }
 
    // public function driverDocUpdate(Request $request, $id)
    // {
    //     // $manager_id = auth()->id();
    //     $manager_id = $this->getCompanyId();
    
    //     // Ensure driver belongs to this manager
    //     $driver = User::where('id', $id)
    //         ->where('user_type', 'DRIVER')
    //         ->where('company_id', $manager_id)
    //         ->where('flag', 0)
    //         ->firstOrFail();
    
    //     $validator = Validator::make($request->all(), [
    //         'doc_type' => 'required|in:government_id,passport',
    //         'status'   => 'required|in:APPROVED,REJECTED',
    //         'reason'   => 'nullable|string|max:500',
    //     ]);
    
    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->with('error', 'Invalid request.');
    //     }
    
    //     $column = $request->doc_type === 'government_id'
    //         ? 'goverment_proof_approval'
    //         : 'passport_proof_approval';
    
    //     DB::table('business_documents')
    //         ->where('user_id', $id)
    //         ->update([
    //             $column      => $request->status,
    //             'updated_at' => now(),
    //         ]);
    
    //     $docLabel = $request->doc_type === 'government_id' ? 'Government ID' : 'Passport';
    //     $action   = ucfirst(strtolower($request->status));
    
    //     return redirect()
    //         ->route('manager.pending_driver_detail', $id)
    //         ->with('success', "{$docLabel} {$action} successfully.");
    // }

    public function driverDocUpdate(Request $request, $id)
{
    $manager_id = $this->getCompanyId();

    // Ensure driver belongs to this manager
    $driver = User::where('id', $id)
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->firstOrFail();

    $validator = Validator::make($request->all(), [
        'doc_type' => 'required|in:government_id,passport,legal_doc,offer_letter',
        'status'   => 'required|in:APPROVED,REJECTED',
        'reason'   => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->with('error', 'Invalid request.');
    }

    $documents = [
        'government_id' => [
            'column' => 'goverment_proof_approval',
            'label'  => 'Government ID',
        ],
        'passport' => [
            'column' => 'passport_proof_approval',
            'label'  => 'Passport',
        ],
        'legal_doc' => [
            'column' => 'legal_doc_approval',
            'label'  => 'Legal Document',
        ],
        'offer_letter' => [
            'column' => 'offer_letter_approval',
            'label'  => 'Offer Letter',
        ],
    ];

    $column   = $documents[$request->doc_type]['column'];
    $docLabel = $documents[$request->doc_type]['label'];

    DB::table('business_documents')
        ->where('user_id', $id)
        ->update([
            $column      => $request->status,
            'updated_at' => now(),
        ]);

    $action = ucfirst(strtolower($request->status));

    return redirect()
        ->route('manager.pending_driver_detail', $id)
        ->with('success', "{$docLabel} {$action} successfully.");
}
    public function driverOverallUpdate(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $driver = User::where('id', $id)
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->firstOrFail();

    $validator = Validator::make($request->all(), [
        'action'        => 'required|in:approve,reject',
        'reject_reason' => 'required_if:action,reject|nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->with('error', 'Please provide a rejection reason.');
    }

    if ($request->action === 'approve') {

        $driver->update([
            'admin_approval' => 'Approved',
            'reject_reason'  => null,
        ]);

        $title   = 'Profile Approved';
        $message = 'Your driver profile has been approved by the company.';
        $notify_type = 'DRIVER_APPROVED';
        $type    = 33;

        $success_message = "Driver '{$driver->name}' approved successfully.";

    } else {

        $driver->update([
            'admin_approval' => 'Rejected',
            'reject_reason'  => $request->reject_reason,
        ]);

        $title   = 'Profile Rejected';
        $message = 'Your driver profile has been rejected. Please review the rejection reason and update your details.';
        $notify_type = 'DRIVER_REJECTED';
        $type    = 34;

        $success_message = "Driver '{$driver->name}' rejected.";
    }

    // Save Notification
    DB::table('notifications')->insert([
        'user_id'    => $driver->id,
        'company_id' => $manager_id,
        'user_type'  => 'DRIVER',
        'title'      => $title,
        'message'    => $message,
        'type'       => $notify_type,
        'is_read'    => 0,
        'is_delete'  => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Push Notification
    CommonController::createNotificationActions(
        $driver->id,
        $title,
        $message,
        $driver->id,
        $type
    );

    return redirect()
        ->route('manager.pending_driver_approval')
        ->with('success', $success_message);
}
    // public function driverOverallUpdate(Request $request, $id)
    // {
    //     // $manager_id = auth()->id();
    //     $manager_id = $this->getCompanyId();
    
    //     $driver = User::where('id', $id)
    //         ->where('user_type', 'DRIVER')
    //         ->where('company_id', $manager_id)
    //         ->where('flag', 0)
    //         ->firstOrFail();
    
    //     $validator = Validator::make($request->all(), [
    //         'action'        => 'required|in:approve,reject',
    //         'reject_reason' => 'required_if:action,reject|nullable|string|max:500',
    //     ]);
    
    //     if ($validator->fails()) {
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->with('error', 'Please provide a rejection reason.');
    //     }
    
    //     if ($request->action === 'approve') {
    //         $driver->update([
    //             'admin_approval' => 'Approved',
    //             'reject_reason'  => null,
    //         ]);

    //           DB::table('notifications')->insert([
    //             'user_id'    => $driver->id,
    //             'title'      => 'Profile Approved',
    //             'user_type'  => 'DRIVER',
    //             'message'    => 'Your driver profile has been approved by the Company.',
    //             'type'       => 'DRIVER_APPROVED',
    //             'is_read'    => 0,
    //             'is_delete'  => 0,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //         return redirect()
    //             ->route('manager.pending_driver_approval')
    //             ->with('success', "Driver '{$driver->name}' approved successfully.");
    //     }
    
    //     // Reject
    //     $driver->update([
    //         'admin_approval' => 'Rejected',
    //         'reject_reason'  => $request->reject_reason,
    //     ]);
    
    //     return redirect()
    //         ->route('manager.pending_driver_approval')
    //         ->with('success', "Driver '{$driver->name}' rejected.");
    // }
    public function approvedDriverList()
    {
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();
    
        $drivers = User::where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('admin_approval', 'Approved')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('Manager.approved_driver_list', compact('drivers'));
    }
    
    // ── 2. Approved Driver Detail ─────────────────────────────
    public function approvedDriverDetail($id)
{
    $manager_id = $this->getCompanyId();

    $driver = User::leftJoin('driver_type', 'driver_type.id', '=', 'users.driver_type_id')
        ->where('users.id', $id)
        ->where('users.user_type', 'DRIVER')
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        ->select(
            'users.*',
            'driver_type.name as driver_type_name'
        )
        ->firstOrFail();

    $document = DB::table('business_documents')
        ->where('user_id', $id)
        ->first();

    return view('Manager.approved_driver_detail', compact('driver', 'document'));
}
    // ── Edit Driver (HR only) ─────────────────────────────
    public function editDriver($id)
{
    $manager_id = $this->getCompanyId();

    $driver = User::where('id', $id)
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->firstOrFail();

    $document = DB::table('business_documents')
        ->where('user_id', $id)
        ->first();

         $driverTypes = DB::table('driver_type')
        ->where('status', 'ACTIVE')
        ->orderBy('id', 'ASC')
        ->get();

          $salary = DB::table('salaries')
        ->where('user_id', $id)
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('status', 'ACTIVE')
        ->orderBy('id', 'DESC')
        ->first();

    $countries = DB::table('countries')
        ->where('status', 'ACTIVE')
        ->orderBy('position', 'asc')
        ->orderBy('name', 'asc')
        ->get();

    return view('Manager.edit_driver', compact('driver', 'document', 'countries','driverTypes', 'salary'));
}
    public function driverWallet($id)
{
    $manager_id = $this->getCompanyId();

    // ✅ Get company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    $driver = User::where('id', $id)
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->firstOrFail();

    // ✅ All configured salaries for this driver
    $salaryHistory = DB::table('salaries')
        ->where('user_id', $id)
        ->where('company_id', $manager_id)
        ->orderBy('effective_from', 'desc')
        ->get();

    // ✅ Current active salary
    $activeSalary        = $salaryHistory->where('status', 'ACTIVE')->first();
    $currentSalary       = $activeSalary->monthly_salary ?? 0;
    $salaryEffectiveFrom = $activeSalary->effective_from ?? null;

    // ✅ All payouts
    $payouts = DB::table('payouts')
        ->where('user_id', $id)
        ->where('company_id', $manager_id)
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get();

    // ✅ Main totals
    $totalEarned  = $payouts->sum('net_salary');
    $totalPaid    = $payouts->where('status', 'PAID')->sum('net_salary');
    $totalPending = $payouts->where('status', 'PENDING')->sum('net_salary');

    // ✅ Commission & Bonus totals
    $totalCommission = $payouts->sum(function ($row) {
        return (float) ($row->commission ?? 0);
    });

    $totalBonus = $payouts->sum(function ($row) {
        return (float) ($row->bonus ?? 0);
    });

    $paidCommission = $payouts->where('status', 'PAID')->sum(function ($row) {
        return (float) ($row->commission ?? 0);
    });

    $pendingCommission = $payouts->where('status', 'PENDING')->sum(function ($row) {
        return (float) ($row->commission ?? 0);
    });

    $paidBonus = $payouts->where('status', 'PAID')->sum(function ($row) {
        return (float) ($row->bonus ?? 0);
    });

    $pendingBonus = $payouts->where('status', 'PENDING')->sum(function ($row) {
        return (float) ($row->bonus ?? 0);
    });

    // ✅ Salary requests from this driver
    $salaryRequests = DB::table('salary_requests')
        ->where('user_id', $id)
        ->where('company_id', $manager_id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('Manager.driver_wallet', compact(
        'driver',
        'salaryHistory',
        'currentSalary',
        'salaryEffectiveFrom',
        'payouts',
        'totalEarned',
        'totalPaid',
        'totalPending',
        'totalCommission',
        'totalBonus',
        'paidCommission',
        'pendingCommission',
        'paidBonus',
        'pendingBonus',
        'salaryRequests',
        'currencySymbol',
        'currencyCode'
    ));
}

public function approveSalaryRequest($id)
{
    $manager_id = $this->getCompanyId();

    $request = DB::table('salary_requests')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->where('status', 'PENDING')
        ->first();


    DB::table('salary_requests')
        ->where('id', $id)
        ->update([
            'status'     => 'APPROVED',
            'updated_at' => now(),
        ]);

    return redirect()->back()->with('success', 'Salary request marked as paid successfully.');
}

    // ── Update Driver (HR only) ───────────────────────────
    public function updateDriver(Request $request, $id)
    {
        $manager_id = $this->getCompanyId();

        $driver = User::where('id', $id)
            ->where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->firstOrFail();

        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . $id,
            'mobile'           => 'required|unique:users,mobile,' . $id,
            'password'         => 'nullable|min:6|same:confirm_password',
            'confirm_password' => 'nullable',
            'profile_image'    => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'bank_name'        => 'nullable|string|max:255',
            'account_number'   => 'nullable|string|max:255',
            'branch_name'      => 'nullable|string|max:255',
            'driver_type_id'              => 'required|exists:driver_type,id',
            'basic_salary'                => 'nullable|numeric|min:0',
            'commission_effective_from'   => 'nullable|numeric|min:0',
            'relation'             => 'nullable|string|max:255',
            'relation_name'        => 'nullable|string|max:255',
            'government_id' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'passport'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'legal_doc'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'offer_letter'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ── Profile Image ──
        if ($request->hasFile('profile_image')) {
            $uploadPath = public_path('uploads/users/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file     = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $driver->profile_image = $filename;
        }

            // ── Core Fields ──
        $driver->name                = $request->name;
        $driver->email               = $request->email;
        $driver->mobile_country_id   = $request->mobile_country_id;
        $driver->mobile              = $request->mobile;
        $driver->address             = $request->location;

        // ── Extra fields from add flow ──
        $driver->dob                 = $request->dob;
        $driver->blood_group         = $request->blood_group;
        $driver->relation            = $request->relation;
        $driver->relation_name       = $request->relation_name;
        $driver->identity_number     = $request->identity_number;
        $driver->emergency_country_id = $request->emergency_country_id;
        $driver->contact_mobile      = $request->contact_mobile;
        $driver->date_of_join        = $request->date_of_join;

        // ── Bank Fields ──
        $driver->bank_name           = $request->bank_name;
        $driver->account_number      = $request->account_number;
        $driver->branch_name         = $request->branch_name;
        $driver->driver_type_id = $request->driver_type_id;

        if ($request->filled('password')) {
            $driver->password = Hash::make($request->password);
        }

        $driver->save();

        // ── Documents ──
        $docData = ['updated_at' => now()];

        if ($request->hasFile('government_id')) {
            $file    = $request->file('government_id');
            $govDoc  = time() . '_gov.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/documents'), $govDoc);
            $docData['goverment_proof']          = $govDoc;   // matches your column spelling
            $docData['goverment_proof_approval'] = 'APPROVED';
        }

        if ($request->hasFile('passport')) {
            $file     = $request->file('passport');
            $passport = time() . '_passport.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/documents'), $passport);
            $docData['passport_proof']          = $passport;
            $docData['passport_proof_approval'] = 'APPROVED';
        }
        if ($request->hasFile('legal_doc')) {
    $file = $request->file('legal_doc');

    $legalDoc = time() . '_legal.' . $file->getClientOriginalExtension();

    $file->move(public_path('uploads/documents'), $legalDoc);

    $docData['legal_doc'] = $legalDoc;
    $docData['legal_doc_approval'] = 'APPROVED';
}

if ($request->hasFile('offer_letter')) {
    $file = $request->file('offer_letter');

    $offerLetter = time() . '_offer.' . $file->getClientOriginalExtension();

    $file->move(public_path('uploads/documents'), $offerLetter);

    $docData['offer_letter'] = $offerLetter;
    $docData['offer_letter_approval'] = 'APPROVED';
}

        DB::table('business_documents')->updateOrInsert(
            ['user_id' => $id],
            $docData
        );

        // 🔥 Get latest data from DB
        $updatedDriver = User::find($id);

        $document = DB::table('business_documents')
            ->where('user_id', $id)
            ->first();

        // 🔥 Step logic based on DB values
        $updatedDriver->step = (
            !empty($updatedDriver->name) &&
            !empty($updatedDriver->email) &&
            !empty($updatedDriver->mobile) &&
            !empty($updatedDriver->address) &&
            !empty($updatedDriver->bank_name) &&
            !empty($updatedDriver->account_number) &&
            !empty($updatedDriver->branch_name) &&
            !empty($updatedDriver->dob) &&
            !empty($updatedDriver->blood_group) &&
            !empty($updatedDriver->identity_number) &&
            !empty($updatedDriver->contact_mobile) &&
            !empty($updatedDriver->date_of_join) &&
            !empty($document->goverment_proof ?? null) &&
            !empty($document->passport_proof ?? null) &&
            !empty($document->legal_doc ?? null) &&
            !empty($document->offer_letter ?? null)
        ) ? 1 : 0;

        $updatedDriver->save();

        DB::table('salaries')->updateOrInsert(
            [
                'company_id' => $manager_id,
                'user_id'    => $driver->id,
                'user_type'  => 'DRIVER',
            ],
            [
                'monthly_salary'            => $request->basic_salary ?? 0,
                'commission_effective_from' => $request->commission_effective_from ?? 0,
                'effective_from'            => $driver->date_of_join
                                                ? \Carbon\Carbon::parse($driver->date_of_join)->startOfMonth()->format('Y-m-d')
                                                : now()->startOfMonth()->format('Y-m-d'),
                'status'                    => 'ACTIVE',
                'updated_at'                => now(),
                'created_at'                => now(),
            ]
        );

        return redirect()->route('manager.approved_driver_list')
            ->with('success', 'Driver details updated successfully.');
    }
    
    // ── 3. Toggle Driver Active / Inactive ────────────────────
    public function driverToggleStatus($id)
    {
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();
    
        $driver = User::where('id', $id)
            ->where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->firstOrFail();
    
        $newStatus = $driver->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
    
        $driver->update(['status' => $newStatus]);
    
        $label = $newStatus === 'ACTIVE' ? 'activated' : 'deactivated';
    
        return redirect()->back()->with('success', "Driver '{$driver->name}' has been {$label} successfully.");
    }
    public function attendanceToday()
{
    $manager_id = $this->getCompanyId();
    $today      = \Carbon\Carbon::now('Asia/Kolkata')->format('Y-m-d');
 
    $attendance = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('users.user_type', 'DRIVER')
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        ->where('attendance.date', $today)
        ->select(
            'attendance.*',
            'users.name',
            'users.email',
            'users.mobile',
            'users.profile_image',
            'users.status as driver_status'
        )
        ->orderBy('attendance.clock_in_time', 'asc')
        ->get();
 
    // Attach session count & latest status for each attendance record
    foreach ($attendance as $rec) {
        $sessions = DB::table('attendance_sessions')
            ->where('attendance_id', $rec->id)
            ->orderBy('clock_in_time', 'asc')
            ->get();
 
        $rec->sessions       = $sessions;
        $rec->session_count  = $sessions->count();
 
        // Driver is currently "In" if the latest session has no clock_out_time
        $latest              = $sessions->last();
        $rec->currently_in   = $latest && is_null($latest->clock_out_time);
    }
 
    return view('Manager.attendance_today', compact('attendance', 'today'));
}
 
public function attendanceDetail($id)
{
    $manager_id = $this->getCompanyId();
 
    $record = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('attendance.id', $id)
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        ->select(
            'attendance.*',
            'users.name',
            'users.email',
            'users.mobile',
            'users.profile_image',
            'users.status as driver_status'
        )
        ->first();
 
    if (!$record) abort(404);
 
    // Fetch all sessions for this attendance record
    $sessions = DB::table('attendance_sessions')
        ->where('attendance_id', $record->id)
        ->orderBy('clock_in_time', 'asc')
        ->get();
 
    // Latest session drives current status
    $latestSession  = $sessions->last();
    $currentlyIn    = $latestSession && is_null($latestSession->clock_out_time);
 
    return view('Manager.attendance_detail', compact('record', 'sessions', 'currentlyIn'));
}
    public function attendanceHistory(Request $request)
{
    $manager_id = $this->getCompanyId();
 
    $query = DB::table('attendance')
        ->join('users', 'users.id', '=', 'attendance.user_id')
        ->where('users.user_type', 'DRIVER')
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        ->select(
            'attendance.*',
            'users.name',
            'users.email',
            'users.mobile',
            'users.profile_image'
        );
 
    if ($request->filled('from_date')) {
        $query->whereDate('attendance.date', '>=', $request->from_date);
    }
 
    if ($request->filled('to_date')) {
        $query->whereDate('attendance.date', '<=', $request->to_date);
    }
 
    if ($request->filled('driver_id')) {
        $query->where('attendance.user_id', $request->driver_id);
    }
 
    $history = $query
        ->orderBy('attendance.date', 'desc')
        ->orderBy('attendance.clock_in_time', 'desc')
        ->get();
 
    // ✅ Attach sessions to each record — same as attendanceToday()
    foreach ($history as $rec) {
        $sessions = DB::table('attendance_sessions')
            ->where('attendance_id', $rec->id)
            ->orderBy('clock_in_time', 'asc')
            ->get();
 
        $rec->sessions      = $sessions;
        $rec->session_count = $sessions->count();
 
        // Currently in if latest session has no clock_out
        $latest           = $sessions->last();
        $rec->currently_in = $latest && is_null($latest->clock_out_time);
    }
 
    $drivers = DB::table('users')
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->select('id', 'name')
        ->orderBy('name')
        ->get();
 
    return view('Manager.attendance_history', compact('history', 'drivers'));
}

    public function leavePending()
    {
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();

        $leaves = DB::table('leaves')
            ->join('users', 'users.id', '=', 'leaves.user_id')
            ->leftJoin('leave_types', 'leave_types.id', '=', 'leaves.leave_type_id')
            ->where('users.company_id', $manager_id)
            ->where('users.flag', 0)
            ->where('leaves.status', 'PENDING')
            ->select(
                'leaves.*',
                'users.name as driver_name',
                'users.mobile as driver_mobile',
                'users.profile_image',
                'leave_types.name as leave_type_name'
            )
            ->orderBy('leaves.created_at', 'desc')
            ->get();

        return view('Manager.leave_pending', compact('leaves'));
    }

    public function leaveAction(Request $request, $id)
    {
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();

        $leave = DB::table('leaves')
            ->join('users', 'users.id', '=', 'leaves.user_id')
            ->where('leaves.id', $id)
            ->where('users.company_id', $manager_id)
            ->select('leaves.*')
            ->first();

        if (!$leave) {
            return redirect()->back()->with('error', 'Leave request not found.');
        }

        // ✅ Only validate action
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:APPROVED,REJECTED',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        DB::table('leaves')->where('id', $id)->update([
            'status'     => $request->action,
            'updated_at' => now(),
        ]);
        // Send notification
            DB::table('notifications')->insert([
                'user_id'    => $leave->user_id,
                'company_id' => $manager_id,
                'user_type'  => 'DRIVER',
                'title'      => 'Leave Request Update',
                'message'    => $request->action === 'APPROVED'
                    ? 'Your leave request has been approved successfully. Please check your schedule accordingly.'
                    : 'Your leave request has been rejected. Please contact the management for further clarification.',
                'type'       => 'LEAVE_' . $request->action,
                'is_read'    => 0,
                'is_delete'  => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $content = $request->action === 'APPROVED'
                ? 'Your leave request has been approved successfully.'
                : 'Your leave request has been rejected.';

            $title = $request->action === 'APPROVED'
                ? 'Leave Approved'
                : 'Leave Rejected';

            $detail_id = $leave->id;

            $type = $request->action === 'APPROVED' ? 7 : 8;

            CommonController::createNotificationActions(
                $leave->user_id,
                $title,
                $content,
                $detail_id,
                $type
            );

        $msg = $request->action === 'APPROVED'
            ? 'Leave approved successfully.'
            : 'Leave rejected.';

        return redirect()->route('manager.leave_pending')->with('success', $msg);
    }

    public function leaveHistory(Request $request)
    {
        // $manager_id = auth()->id();
        $manager_id = $this->getCompanyId();

        $query = DB::table('leaves')
            ->join('users', 'users.id', '=', 'leaves.user_id')
            ->leftJoin('leave_types', 'leave_types.id', '=', 'leaves.leave_type_id')
            ->where('users.company_id', $manager_id)
            ->where('users.flag', 0)
            ->whereIn('leaves.status', ['APPROVED', 'REJECTED'])
            ->select(
                'leaves.*',
                'users.name as driver_name',
                'users.mobile as driver_mobile',
                'users.profile_image',
                'leave_types.name as leave_type_name'
            );

        if ($request->filled('from_date')) {
            $query->whereDate('leaves.from_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('leaves.to_date', '<=', $request->to_date);
        }
        if ($request->filled('driver_id')) {
            $query->where('leaves.user_id', $request->driver_id);
        }
        if ($request->filled('status')) {
            $query->where('leaves.status', $request->status);
        }
        if ($request->filled('leave_type')) {
            $query->where('leaves.leave_type_id', $request->leave_type);
        }

        $history = $query->orderBy('leaves.created_at', 'desc')->get();

        $drivers = DB::table('users')
            ->where('user_type', 'DRIVER')
            ->where('company_id', $manager_id)
            ->where('flag', 0)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $leaveTypes = DB::table('leave_types')
            ->where('status', 'ACTIVE')
            ->select('id', 'name')
            ->get();

        return view('Manager.leave_history', compact('history', 'drivers', 'leaveTypes'));
    }
    // =========================================================
//  VEHICLE MANAGEMENT
// =========================================================

public function vehiclePendingList()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicles = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->join('vehicle_types as vt', 'vt.id', '=', 'vd.vehicle_type_id')
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        // ->where(function($q) {
        //     $q->where('vd.driving_license_status', 'PENDING')
        //       ->orWhere('vd.insurance_status', 'PENDING')
        //       ->orWhere('vd.vehicle_book_status', 'PENDING')
        //       ->orWhereNull('vd.overall_status');
        // })
       ->where(function ($q) {
                $q->where('vd.overall_status', '!=', 'APPROVED')
                ->orWhereNull('vd.overall_status');
            })
        ->select(
            'vd.*',
            'users.name as driver_name',
            'users.mobile as driver_mobile',
            'users.profile_image',
            'vt.name as vehicle_type_name'
        )
        ->orderBy('vd.created_at', 'desc')
        ->get();

    return view('Manager.vehicle_pending', compact('vehicles'));
}

public function vehiclePendingDetail($id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicle = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->join('vehicle_types as vt', 'vt.id', '=', 'vd.vehicle_type_id')
        ->where('vd.id', $id)
        ->where('users.company_id', $manager_id)
        ->select(
            'vd.*',
            'users.name as driver_name',
            'users.mobile as driver_mobile',
            'users.email as driver_email',
            'users.profile_image',
            'vt.name as vehicle_type_name'
        )
        ->first();

    if (!$vehicle) {
        return redirect()->route('manager.vehicle_pending')->with('error', 'Vehicle not found.');
    }

    return view('Manager.vehicle_pending_detail', compact('vehicle'));
}

public function vehicleDocUpdate(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicle = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->where('vd.id', $id)
        ->where('users.company_id', $manager_id)
        ->select('vd.*')
        ->first();

    if (!$vehicle) {
        return redirect()->back()->with('error', 'Vehicle not found.');
    }

    $validator = Validator::make($request->all(), [
        'doc_type' => 'required|in:driving_license,insurance,vehicle_book',
        'status'   => 'required|in:APPROVED,REJECTED',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Invalid request.');
    }

    $column = match($request->doc_type) {
        'driving_license' => 'driving_license_status',
        'insurance'       => 'insurance_status',
        'vehicle_book'    => 'vehicle_book_status',
    };

    $label = match($request->doc_type) {
        'driving_license' => 'Driving License',
        'insurance'       => 'Insurance',
        'vehicle_book'    => 'Vehicle Book (RC)',
    };

    DB::table('vehicle_data')->where('id', $id)->update([
        $column      => $request->status,
        'updated_at' => now(),
    ]);

    $action = ucfirst(strtolower($request->status));
    return redirect()->route('manager.vehicle_pending_detail', $id)
        ->with('success', "{$label} {$action} successfully.");
}
public function vehicleOverallUpdate(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicle = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->where('vd.id', $id)
        ->where('users.company_id', $manager_id)
        ->select('vd.*', 'users.name as driver_name')
        ->first();

    if (!$vehicle) {
        return redirect()->back()->with('error', 'Vehicle not found.');
    }

    $validator = Validator::make($request->all(), [
        'action'        => 'required|in:approve,reject',
        'reject_reason' => 'required_if:action,reject|nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)
            ->with('error', 'Please provide a rejection reason.');
    }

    if ($request->action === 'approve') {

        DB::table('vehicle_data')->where('id', $id)->update([
            'overall_status' => 'APPROVED',
            'reject_reason'  => null,
            'updated_at'     => now(),
        ]);

        $title       = 'Vehicle Approved';
        $message     = 'Your vehicle documents have been approved successfully.';
        $notify_type = 'VEHICLE_APPROVED';
        $type        = 29;

        $success_message = "Vehicle for '{$vehicle->driver_name}' approved successfully.";

    } else {

        DB::table('vehicle_data')->where('id', $id)->update([
            'overall_status' => 'REJECTED',
            'reject_reason'  => $request->reject_reason,
            'updated_at'     => now(),
        ]);

        $title       = 'Vehicle Verification Rejected';
        $message     = 'Your vehicle verification has been rejected. Please review the rejection reason and update the required documents.';
        $notify_type = 'VEHICLE_REJECTED';
        $type        = 30;

        $success_message = "Vehicle for '{$vehicle->driver_name}' rejected.";
    }

    // Save Notification
    DB::table('notifications')->insert([
        'user_id'    => $vehicle->user_id,
        'company_id' => $manager_id,
        'user_type'  => 'DRIVER',
        'title'      => $title,
        'message'    => $message,
        'type'       => $notify_type,
        'is_read'    => 0,
        'is_delete'  => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Push Notification
    CommonController::createNotificationActions(
        $vehicle->user_id,
        $title,
        $message,
        $vehicle->id,
        $type
    );

    return redirect()->route('manager.vehicle_pending')
        ->with('success', $success_message);
}

// public function vehicleOverallUpdate(Request $request, $id)
// {
//     // $manager_id = auth()->id();
//     $manager_id = $this->getCompanyId();

//     $vehicle = DB::table('vehicle_data as vd')
//         ->join('users', 'users.id', '=', 'vd.user_id')
//         ->where('vd.id', $id)
//         ->where('users.company_id', $manager_id)
//         ->select('vd.*', 'users.name as driver_name')
//         ->first();

//     if (!$vehicle) {
//         return redirect()->back()->with('error', 'Vehicle not found.');
//     }

//     $validator = Validator::make($request->all(), [
//         'action'        => 'required|in:approve,reject',
//         'reject_reason' => 'required_if:action,reject|nullable|string|max:500',
//     ]);

//     if ($validator->fails()) {
//         return redirect()->back()->withErrors($validator)
//             ->with('error', 'Please provide a rejection reason.');
//     }

//     if ($request->action === 'approve') {
//         DB::table('vehicle_data')->where('id', $id)->update([
//             'overall_status' => 'APPROVED',
//             'reject_reason'  => null,
//             'updated_at'     => now(),
//         ]);
//         return redirect()->route('manager.vehicle_pending')
//             ->with('success', "Vehicle for '{$vehicle->driver_name}' approved successfully.");
//     }

//     DB::table('vehicle_data')->where('id', $id)->update([
//         'overall_status' => 'REJECTED',
//         'reject_reason'  => $request->reject_reason,
//         'updated_at'     => now(),
//     ]);
//     // Send notification
//         DB::table('notifications')->insert([
//             'user_id'    => $vehicle->user_id,
//             'company_id' => $manager_id,
//             'user_type'  => 'DRIVER',
//             'title'      => 'Vehicle Verification Update',
//             'message'    => $request->action === 'approve'
//                 ? 'Your vehicle documents have been approved successfully.'
//                 : 'Your vehicle verification has been rejected. Please review the rejection reason and update the required documents.',
//             'type'       => $request->action === 'approve'
//                 ? 'VEHICLE_APPROVED'
//                 : 'VEHICLE_REJECTED',
//             'is_read'    => 0,
//             'is_delete'  => 0,
//             'created_at' => now(),
//             'updated_at' => now(),
//         ]);

//     return redirect()->route('manager.vehicle_pending')
//         ->with('success', "Vehicle for '{$vehicle->driver_name}' rejected.");
// }

public function vehicleApprovedList()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicles = DB::table('vehicle_data as vd')
        ->join('users', 'users.id', '=', 'vd.user_id')
        ->join('vehicle_types as vt', 'vt.id', '=', 'vd.vehicle_type_id')
        ->where('users.company_id', $manager_id)
        ->where('users.flag', 0)
        ->where('vd.overall_status', 'APPROVED')
        ->select(
            'vd.*',
            'users.name as driver_name',
            'users.mobile as driver_mobile',
            'users.profile_image',
            'vt.name as vehicle_type_name'
        )
        ->orderBy('vd.created_at', 'desc')
        ->get();

    return view('Manager.vehicle_approved_list', compact('vehicles'));
}

public function vehicleTypes()
{
    return DB::table('vehicle_types')->where('status', 'ACTIVE')->select('id', 'name')->get();
}

public function vehicleStore(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'user_id'         => 'required|exists:users,id',
        'vehicle_type_id' => 'required|exists:vehicle_types,id',
        'brand'           => 'required|string|max:255',
        'vehicle_number'  => 'required|string|max:100',
        'driving_license' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'insurance'       => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'vehicle_book'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput()
            ->with('error', 'Please fix the validation errors.');
    }

    $uploadPath = public_path('uploads/vehicle_docs');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $dl   = null; $ins  = null; $vb   = null;

    if ($request->hasFile('driving_license')) {
        $f  = $request->file('driving_license');
        $dl = uniqid() . '_dl.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $dl);
    }
    if ($request->hasFile('insurance')) {
        $f   = $request->file('insurance');
        $ins = uniqid() . '_insurance.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $ins);
    }
    if ($request->hasFile('vehicle_book')) {
        $f  = $request->file('vehicle_book');
        $vb = uniqid() . '_rc.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $vb);
    }

    DB::table('vehicle_data')->insert([
        'user_id'                  => $request->user_id,
        'vehicle_type_id'          => $request->vehicle_type_id,
        'brand'                    => $request->brand,
        'vehicle_number'           => $request->vehicle_number,
        'driving_license'          => $dl,
        'insurance'                => $ins,
        'vehicle_book'             => $vb,
        'driving_license_status'   => 'PENDING',
        'insurance_status'         => 'PENDING',
        'vehicle_book_status'      => 'PENDING',
        'overall_status'           => 'PENDING',
        'created_at'               => now(),
        'updated_at'               => now(),
    ]);

    return redirect()->route('manager.vehicle_pending')
        ->with('success', 'Vehicle added successfully.');
}

        public function vehicleApprovedDetail($id)
        {
            // $manager_id = auth()->id();
            $manager_id = $this->getCompanyId();

            $vehicle = DB::table('vehicle_data as vd')
                ->join('users', 'users.id', '=', 'vd.user_id')
                ->join('vehicle_types as vt', 'vt.id', '=', 'vd.vehicle_type_id')
                ->where('vd.id', $id)
                ->where('users.company_id', $manager_id)
                ->where('vd.overall_status', 'APPROVED')
                ->select(
                    'vd.*',
                    'users.name as driver_name',
                    'users.mobile as driver_mobile',
                    'users.email as driver_email',
                    'users.profile_image',
                    'users.address',
                    'users.bank_name',
                    'users.account_number',
                    'users.branch_name',
                    'users.status as driver_status',
                    'users.created_at as driver_joined',
                    'users.last_login_date',
                    'vt.name as vehicle_type_name'
                )
                ->first();

            if (!$vehicle) {
                return redirect()->route('manager.vehicle_approved')->with('error', 'Vehicle not found.');
            }

            return view('Manager.vehicle_approved_detail', compact('vehicle'));
        }
        public function companyVehicleStore(Request $request)
{
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'vehicle_type_id'      => 'required|exists:vehicle_types,id',
        'brand'                => 'required|string|max:255',
        'vehicle_number'       => 'required|string|max:100',
        'insurance'            => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'vehicle_book'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'assigned_user'        => 'nullable|exists:users,id',
        'insurance_start_date' => 'nullable|date',
        'insurance_end_date'   => 'nullable|date|after_or_equal:insurance_start_date',
        'cod_date'             => 'nullable|date',
    ], [
        'insurance_end_date.after_or_equal' => 'Insurance end date must be greater than or equal to insurance start date.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Please fix the validation errors.');
    }

    $uploadPath = public_path('uploads/company_vehicles');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $insurancePath = null;
    if ($request->hasFile('insurance')) {
        $f = $request->file('insurance');
        $insurancePath = uniqid() . '_ins.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $insurancePath);
    }

    $vehicleBookPath = null;
    if ($request->hasFile('vehicle_book')) {
        $f = $request->file('vehicle_book');
        $vehicleBookPath = uniqid() . '_rc.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $vehicleBookPath);
    }

    DB::table('company_vehicles')->insert([
        'company_id'            => $manager_id,
        'vehicle_type_id'       => $request->vehicle_type_id,
        'brand'                 => $request->brand,
        'vehicle_number'        => strtoupper($request->vehicle_number),
        'insurance'             => $insurancePath,
        'insurance_start_date'  => $request->insurance_start_date ?: null,
        'insurance_end_date'    => $request->insurance_end_date ?: null,
        'cod_date'              => $request->cod_date ?: null,
        'vehicle_book'          => $vehicleBookPath,
        'assigned_user'         => $request->assigned_user ?: null,
        'created_at'            => now(),
        'updated_at'            => now(),
    ]);

    return redirect()->route('manager.company_vehicle_list')
        ->with('success', 'Vehicle added successfully.');
}

public function companyVehicleUpdate(Request $request, $id)
{
    $manager_id = $this->getCompanyId();

    $vehicle = DB::table('company_vehicles')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$vehicle) {
        return redirect()->back()->with('error', 'Vehicle not found.');
    }

    $validator = Validator::make($request->all(), [
        'vehicle_type_id'      => 'required|exists:vehicle_types,id',
        'brand'                => 'required|string|max:255',
        'vehicle_number'       => 'required|string|max:100',
        'insurance'            => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'vehicle_book'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'assigned_user'        => 'nullable|exists:users,id',
        'insurance_start_date' => 'nullable|date',
        'insurance_end_date'   => 'nullable|date|after_or_equal:insurance_start_date',
        'cod_date'             => 'nullable|date',
    ], [
        'insurance_end_date.after_or_equal' => 'Insurance end date must be greater than or equal to insurance start date.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Please fix the validation errors.');
    }

    $uploadPath = public_path('uploads/company_vehicles');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }

    $insurancePath = $vehicle->insurance;
    if ($request->hasFile('insurance')) {
        if ($insurancePath && file_exists($uploadPath . '/' . $insurancePath)) {
            unlink($uploadPath . '/' . $insurancePath);
        }

        $f = $request->file('insurance');
        $insurancePath = uniqid() . '_ins.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $insurancePath);
    }

    $vehicleBookPath = $vehicle->vehicle_book;
    if ($request->hasFile('vehicle_book')) {
        if ($vehicleBookPath && file_exists($uploadPath . '/' . $vehicleBookPath)) {
            unlink($uploadPath . '/' . $vehicleBookPath);
        }

        $f = $request->file('vehicle_book');
        $vehicleBookPath = uniqid() . '_rc.' . $f->getClientOriginalExtension();
        $f->move($uploadPath, $vehicleBookPath);
    }

    DB::table('company_vehicles')->where('id', $id)->update([
        'vehicle_type_id'       => $request->vehicle_type_id,
        'brand'                 => $request->brand,
        'vehicle_number'        => strtoupper($request->vehicle_number),
        'insurance'             => $insurancePath,
        'insurance_start_date'  => $request->insurance_start_date ?: null,
        'insurance_end_date'    => $request->insurance_end_date ?: null,
        'cod_date'              => $request->cod_date ?: null,
        'vehicle_book'          => $vehicleBookPath,
        'assigned_user'         => $request->assigned_user ?: null,
        'updated_at'            => now(),
    ]);

    return redirect()->route('manager.company_vehicle_list')
        ->with('success', 'Vehicle updated successfully.');
}
//         public function companyVehicleStore(Request $request)
// {
//     // $manager_id = auth()->id();
//     $manager_id = $this->getCompanyId();

//     $validator = Validator::make($request->all(), [
//         'vehicle_type_id' => 'required|exists:vehicle_types,id',
//         'brand'           => 'required|string|max:255',
//         'vehicle_number'  => 'required|string|max:100',
//         'insurance'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
//         'vehicle_book'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
//         'assigned_user'   => 'nullable|exists:users,id',
//     ]);

//     if ($validator->fails()) {
//         return redirect()->back()
//             ->withErrors($validator)->withInput()
//             ->with('error', 'Please fix the validation errors.');
//     }

//     $uploadPath = public_path('uploads/company_vehicles');
//     if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);

//     $insurancePath = null;
//     if ($request->hasFile('insurance')) {
//         $f = $request->file('insurance');
//         $insurancePath = uniqid() . '_ins.' . $f->getClientOriginalExtension();
//         $f->move($uploadPath, $insurancePath);
//     }

//     $vehicleBookPath = null;
//     if ($request->hasFile('vehicle_book')) {
//         $f = $request->file('vehicle_book');
//         $vehicleBookPath = uniqid() . '_rc.' . $f->getClientOriginalExtension();
//         $f->move($uploadPath, $vehicleBookPath);
//     }

//     DB::table('company_vehicles')->insert([
//         'company_id'      => $manager_id,
//         'vehicle_type_id' => $request->vehicle_type_id,
//         'brand'           => $request->brand,
//         'vehicle_number'  => strtoupper($request->vehicle_number),
//         'insurance'       => $insurancePath,
//         'vehicle_book'    => $vehicleBookPath,
//         'assigned_user'   => $request->assigned_user ?: null,
//         'created_at'      => now(),
//         'updated_at'      => now(),
//     ]);

//     return redirect()->route('manager.company_vehicle_list')
//         ->with('success', 'Vehicle added successfully.');
// }

// public function companyVehicleUpdate(Request $request, $id)
// {
//     // $manager_id = auth()->id();
//     $manager_id = $this->getCompanyId();

//     $vehicle = DB::table('company_vehicles')
//         ->where('id', $id)
//         ->where('company_id', $manager_id)
//         ->first();

//     if (!$vehicle) {
//         return redirect()->back()->with('error', 'Vehicle not found.');
//     }

//     $validator = Validator::make($request->all(), [
//         'vehicle_type_id' => 'required|exists:vehicle_types,id',
//         'brand'           => 'required|string|max:255',
//         'vehicle_number'  => 'required|string|max:100',
//         'insurance'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
//         'vehicle_book'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
//         'assigned_user'   => 'nullable|exists:users,id',
//     ]);

//     if ($validator->fails()) {
//         return redirect()->back()
//             ->withErrors($validator)->withInput()
//             ->with('error', 'Please fix the validation errors.');
//     }

//     $uploadPath = public_path('uploads/company_vehicles');
//     if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);

//     $insurancePath = $vehicle->insurance;
//     if ($request->hasFile('insurance')) {
//         if ($insurancePath && file_exists($uploadPath . '/' . $insurancePath)) {
//             unlink($uploadPath . '/' . $insurancePath);
//         }
//         $f = $request->file('insurance');
//         $insurancePath = uniqid() . '_ins.' . $f->getClientOriginalExtension();
//         $f->move($uploadPath, $insurancePath);
//     }

//     $vehicleBookPath = $vehicle->vehicle_book;
//     if ($request->hasFile('vehicle_book')) {
//         if ($vehicleBookPath && file_exists($uploadPath . '/' . $vehicleBookPath)) {
//             unlink($uploadPath . '/' . $vehicleBookPath);
//         }
//         $f = $request->file('vehicle_book');
//         $vehicleBookPath = uniqid() . '_rc.' . $f->getClientOriginalExtension();
//         $f->move($uploadPath, $vehicleBookPath);
//     }

//     DB::table('company_vehicles')->where('id', $id)->update([
//         'vehicle_type_id' => $request->vehicle_type_id,
//         'brand'           => $request->brand,
//         'vehicle_number'  => strtoupper($request->vehicle_number),
//         'insurance'       => $insurancePath,
//         'vehicle_book'    => $vehicleBookPath,
//         'assigned_user'   => $request->assigned_user ?: null,
//         'updated_at'      => now(),
//     ]);

//     return redirect()->route('manager.company_vehicle_list')
//         ->with('success', 'Vehicle updated successfully.');
// }

public function companyVehicleDelete($id)
{
    DB::table('company_vehicles')->where('id', $id)->delete();

    return redirect()->back()->with('success', 'Vehicle deleted successfully');
}

public function companyVehicleList()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicles = DB::table('company_vehicles as cv')
        ->join('vehicle_types as vt', 'vt.id', '=', 'cv.vehicle_type_id')
        ->leftJoin('users as u', 'u.id', '=', 'cv.assigned_user')
        ->where('cv.company_id', $manager_id)
        ->select(
            'cv.*',
            'vt.name as vehicle_type_name',
            'u.name as assigned_driver_name',
            'u.mobile as assigned_driver_mobile'
        )
        ->orderBy('cv.created_at', 'desc')
        ->get();

    $vehicleTypes = DB::table('vehicle_types')
        ->where('status', 'ACTIVE')
        ->select('id', 'name')
        ->get();

    $drivers = DB::table('users')
        ->where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->where('admin_approval', 'Approved')
        ->select('id', 'name', 'mobile')
        ->orderBy('name')
        ->get();

    return view('Manager.company_vehicle_list',
        compact('vehicles', 'vehicleTypes', 'drivers'));
}

// =========================================================
//  EMERGENCY INCIDENTS
// =========================================================

            public function emergencyList(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    // Date validation
    if ($request->filled('from_date') && $request->filled('to_date')) {
        if ($request->to_date < $request->from_date) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'To date cannot be earlier than From date.');
        }
    }

    $query = DB::table('emergencies as e')
        ->join('users as u', 'u.id', '=', 'e.user_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('e.company_id', $manager_id)
        ->select(
            'e.*',
            'u.name as driver_name',
            'u.mobile as driver_mobile',
            'u.profile_image',
            'vt.name as incident_type_name'
        );

    if ($request->filled('status')) {
        $query->where('e.status', $request->status);
    }

    if ($request->filled('type_id')) {
        $query->where('e.type_id', $request->type_id);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('e.created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('e.created_at', '<=', $request->to_date);
    }

    $emergencies = $query
        ->orderByRaw("FIELD(e.status, 'OPEN', 'IN_PROGRESS', 'CLOSED')")
        ->orderBy('e.created_at', 'desc')
        ->get();

    $incidentTypes = DB::table('vehicle_types')
        ->where('status', 'ACTIVE')
        ->select('id', 'name')
        ->get();

    return view('Manager.emergency_list',
        compact('emergencies', 'incidentTypes'));
}

public function emergencyDetail($id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $emergency = DB::table('emergencies as e')
        ->join('users as u', 'u.id', '=', 'e.user_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('e.id', $id)
        ->where('e.company_id', $manager_id)
        ->select(
            'e.*',
            'u.name as driver_name',
            'u.mobile as driver_mobile',
            'u.email as driver_email',
            'u.profile_image',
            'vt.name as incident_type_name'
        )
        ->first();

    if (!$emergency) {
        return redirect()->route('manager.emergency_list')
            ->with('error', 'Emergency report not found.');
    }

    return view('Manager.emergency_detail', compact('emergency'));
}

public function emergencyStatusUpdate(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $emergency = DB::table('emergencies')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$emergency) {
        return redirect()->back()->with('error', 'Record not found.');
    }

    $validator = Validator::make($request->all(), [
        'status' => 'required|in:OPEN,IN_PROGRESS,CLOSED',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Invalid status.');
    }

    DB::table('emergencies')->where('id', $id)->update([
        'status'     => $request->status,
        'updated_at' => now(),
    ]);
    if ($request->status == 'OPEN') {

    $title   = 'Incident Report Opened';
    $message = 'Your incident report has been received and is now open for review.';
    $type    = 20;

} elseif ($request->status == 'IN_PROGRESS') {

    $title   = 'Incident Report In Progress';
    $message = 'Your incident report is currently being reviewed by the management team.';
    $type    = 21;

} else {

    $title   = 'Incident Report Closed';
    $message = 'Your incident report has been resolved and closed successfully.';
    $type    = 22;
}
DB::table('notifications')->insert([
    'user_id'    => $emergency->user_id,
    'company_id' => $manager_id,
    'user_type'  => 'DRIVER',
    'title'      => $title,
    'message'    => $message,
    'type'       => 'INCIDENT_' . $request->status,
    'is_read'    => 0,
    'is_delete'  => 0,
    'created_at' => now(),
    'updated_at' => now(),
]);

CommonController::createNotificationActions(
    $emergency->user_id,
    $title,
    $message,
    $emergency->id,
    $type
);

    return redirect()->route('manager.emergency_detail', $id)
        ->with('success', 'Status updated successfully.');
}


// =========================================================
//  TICKET MANAGEMENT
// =========================================================

public function ticketList(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    // Date validation
    if ($request->filled('from_date') && $request->filled('to_date')) {
        if ($request->to_date < $request->from_date) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'To date cannot be earlier than From date.');
        }
    }

    $query = DB::table('tickets as t')
        ->join('users as u', 'u.id', '=', 't.user_id')
        ->leftJoin('ticket_type as tt', 'tt.id', '=', 't.ticket_type')
        ->where('t.company_id', $manager_id)
        ->select(
            't.*',
            'u.name as driver_name',
            'u.mobile as driver_mobile',
            'u.profile_image',
            'tt.name as ticket_type_name'
        );

    if ($request->filled('status')) {
        $query->where('t.status', $request->status);
    }

    if ($request->filled('ticket_type')) {
        $query->where('t.ticket_type', $request->ticket_type);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('t.created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('t.created_at', '<=', $request->to_date);
    }

    $tickets = $query
        ->orderByRaw("FIELD(t.status, 'OPEN', 'IN_PROGRESS', 'CLOSED')")
        ->orderBy('t.created_at', 'desc')
        ->get();

    $ticketTypes = DB::table('ticket_type')
        ->where('status', 'ACTIVE')
        ->select('id', 'name')
        ->get();

    return view('Manager.ticket_list', compact('tickets', 'ticketTypes'));
}

public function ticketDetail($id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $ticket = DB::table('tickets as t')
        ->join('users as u', 'u.id', '=', 't.user_id')
        ->leftJoin('ticket_type as tt', 'tt.id', '=', 't.ticket_type')
        ->where('t.id', $id)
        ->where('t.company_id', $manager_id)
        ->select(
            't.*',
            'u.name as driver_name',
            'u.mobile as driver_mobile',
            'u.email as driver_email',
            'u.profile_image',
            'tt.name as ticket_type_name'
        )
        ->first();

    if (!$ticket) {
        return redirect()->route('manager.ticket_list')
            ->with('error', 'Ticket not found.');
    }

    // Decode attachments safely
    $attachments = [];
    if ($ticket->attachments) {
        $decoded = json_decode($ticket->attachments, true);
        if (is_array($decoded)) {
            $attachments = $decoded;
        }
    }

    return view('Manager.ticket_detail', compact('ticket', 'attachments'));
}

public function ticketStatusUpdate(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $ticket = DB::table('tickets')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$ticket) {
        return redirect()->back()->with('error', 'Ticket not found.');
    }

    $validator = Validator::make($request->all(), [
        'status' => 'required|in:OPEN,IN_PROGRESS,CLOSED',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Invalid status.');
    }

    DB::table('tickets')->where('id', $id)->update([
        'status'     => $request->status,
        'updated_at' => now(),
    ]);
     if ($request->status == 'OPEN') {

        $title   = 'Support Ticket Opened';
        $message = 'Your support ticket has been received and is now open for review.';
        $type    = 23;

    } elseif ($request->status == 'IN_PROGRESS') {

        $title   = 'Support Ticket In Progress';
        $message = 'Your support ticket is currently being handled by the support team.';
        $type    = 24;

    } else {

        $title   = 'Support Ticket Closed';
        $message = 'Your support ticket has been resolved and closed successfully.';
        $type    = 25;
    }

    // Save Notification
    DB::table('notifications')->insert([
        'user_id'    => $ticket->user_id,
        'company_id' => $manager_id,
        'user_type'  => 'DRIVER',
        'title'      => $title,
        'message'    => $message,
        'type'       => 'TICKET_' . $request->status,
        'is_read'    => 0,
        'is_delete'  => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Push Notification
    CommonController::createNotificationActions(
        $ticket->user_id,
        $title,
        $message,
        $ticket->id,
        $type
    );


    return redirect()->route('manager.ticket_detail', $id)
        ->with('success', 'Ticket status updated successfully.');
}


// =========================================================
//  LEAVE PLANNER
// =========================================================

public function leavePlanner()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $currentMonth = now()->month;
    $currentYear  = now()->year;
    $nextMonth    = now()->addMonth()->month;
    $nextYear     = now()->addMonth()->year;

    // Fetch saved plans for current and next month
    $currentPlan = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $currentMonth)
        ->where('year',  $currentYear)
        ->first();

    $nextPlan = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $nextMonth)
        ->where('year',  $nextYear)
        ->first();

    $currentDates = $currentPlan
        ? json_decode($currentPlan->leave_dates, true)
        : [];

    $nextDates = $nextPlan
        ? json_decode($nextPlan->leave_dates, true)
        : [];

    return view('Manager.leave_planner', compact(
        'currentMonth', 'currentYear',
        'nextMonth',    'nextYear',
        'currentDates', 'nextDates',
        'currentPlan',  'nextPlan'
    ));
}

public function leavePlannerStore(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'month'       => 'required|integer|between:1,12',
        'year'        => 'required|integer|min:2024',
        'leave_dates' => 'nullable|array',
        'leave_dates.*' => 'date_format:Y-m-d',
        'note'        => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->with('error', 'Please fix the errors.');
    }

    $dates     = $request->leave_dates ?? [];
    $totalDays = count($dates);

    DB::table('leave_planner')->updateOrInsert(
        [
            'company_id' => $manager_id,
            'month'      => $request->month,
            'year'       => $request->year,
        ],
        [
            'leave_dates' => json_encode(array_values($dates)),
            'total_days'  => $totalDays,
            'note'        => $request->note,
            'updated_at'  => now(),
            'created_at'  => now(),
        ]
    );

    $monthName = \Carbon\Carbon::create($request->year, $request->month)->format('F Y');

    return redirect()->route('manager.leave_planner')
        ->with('success', "Leave plan for {$monthName} saved — {$totalDays} day(s) marked.");
}
public function salaryList()
{
    $manager_id = $this->getCompanyId();

    // ✅ Get company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    // ✅ ONLY DRIVERS
    $users = DB::table('users as u')
        ->leftJoin('salaries as s', function ($join) use ($manager_id) {
            $join->on('s.user_id', '=', 'u.id')
                 ->where('s.company_id', '=', $manager_id);
        })
        ->where('u.company_id', $manager_id)
        ->where('u.user_type', 'DRIVER')   // 🔥 only drivers
        ->where('u.status', 'ACTIVE')
        ->where('u.admin_approval', 'Approved')
        ->where('u.step', 1)
        ->where('u.flag', 0)
        ->select(
            'u.id',
            'u.name',
            'u.email',
            'u.mobile',
            'u.user_type',
            'u.profile_image',
            'u.status as user_status',
            's.commission_effective_from',
            's.id as salary_id',
            's.monthly_salary',
            's.effective_from',
            's.status as salary_status'
        )
        ->orderBy('u.name')
        ->get();

    // ✅ Summary stats (only drivers now)
    $totalPayroll = $users->whereNotNull('monthly_salary')->sum('monthly_salary');
    $setSalary    = $users->whereNotNull('salary_id')->count();
    $notSet       = $users->whereNull('salary_id')->count();

    // ✅ Currency fallback
    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    return view('Manager.salary_list', compact(
        'users',
        'totalPayroll',
        'setSalary',
        'notSet',
        'currencySymbol',
        'currencyCode'
    ));
}


public function salaryStore(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'user_id'        => 'required|exists:users,id',
        'monthly_salary' => 'required|numeric|min:1',
        'commission_effective_from' => 'nullable|numeric|min:0',
        'status'         => 'required|in:ACTIVE,INACTIVE',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)->withInput()
            ->with('error', 'Please fix the validation errors.');
    }

    // Verify user belongs to this company
    $user = User::where('id', $request->user_id)
        ->where('company_id', $manager_id)
        ->where('flag', 0)
        ->first();

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    DB::table('salaries')->updateOrInsert(
        [
            'company_id' => $manager_id,
            'user_id'    => $request->user_id,
        ],
        [
            'user_type'      => $user->user_type,
            'monthly_salary' => $request->monthly_salary,
            'commission_effective_from'  => $request->commission_effective_from ?? 0,
            'status'         => $request->status,
            'updated_at'     => now(),
            'created_at'     => now(),
        ]
    );

    return redirect()->route('manager.salary_list')
        ->with('success', "Salary for {$user->name} saved successfully.");
}

public function salaryDelete($id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $salary = DB::table('salaries')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$salary) {
        return redirect()->back()->with('error', 'Record not found.');
    }

    DB::table('salaries')->where('id', $id)->delete();

    return redirect()->route('manager.salary_list')
        ->with('success', 'Salary record removed.');
}


// ─────────────────────────────────────────────────────────
//  HELPER
// ─────────────────────────────────────────────────────────
private function resolvePayoutPeriod(?int $requestMonth = null, ?int $requestYear = null): array
{
    if ($requestMonth && $requestYear) {
        $now            = \Carbon\Carbon::now();
        $isCurrentMonth = ($requestYear == $now->year && $requestMonth == $now->month);

        if ($isCurrentMonth && $now->day === 1) {
            $ref         = $now->copy()->subMonth();
            $daysInMonth = $ref->daysInMonth;
            return [
                'month'       => (int) $ref->month,
                'year'        => (int) $ref->year,
                'count_up_to' => $ref->format('Y-m-') . str_pad($daysInMonth, 2, '0', STR_PAD_LEFT),
            ];
        }

        $countUpTo = $isCurrentMonth
            ? $now->copy()->subDay()->format('Y-m-d')
            : \Carbon\Carbon::create($requestYear, $requestMonth)->endOfMonth()->format('Y-m-d');

        return [
            'month'       => $requestMonth,
            'year'        => $requestYear,
            'count_up_to' => $countUpTo,
        ];
    }

    // Auto-detect
    $today = \Carbon\Carbon::now();

    if ($today->day === 1) {
        $ref         = $today->copy()->subMonth();
        $daysInMonth = $ref->daysInMonth;
        return [
            'month'       => (int) $ref->month,
            'year'        => (int) $ref->year,
            'count_up_to' => $ref->format('Y-m-') . str_pad($daysInMonth, 2, '0', STR_PAD_LEFT),
        ];
    }

    return [
        'month'       => (int) $today->month,
        'year'        => (int) $today->year,
        'count_up_to' => $today->copy()->subDay()->format('Y-m-d'),
    ];
}

private function effectiveStartDate(string $joinedAt, int $month, int $year): string
{
    $joined     = \Carbon\Carbon::parse($joinedAt);
    $monthStart = \Carbon\Carbon::create($year, $month, 1);

    return $joined->gt($monthStart) ? $joined->toDateString() : $monthStart->toDateString();
}

// ─────────────────────────────────────────────────────────
//  payoutList
// ─────────────────────────────────────────────────────────
public function payoutList(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $period    = $this->resolvePayoutPeriod(
        $request->filled('month') ? (int) $request->month : null,
        $request->filled('year')  ? (int) $request->year  : null
    );
    $month     = $period['month'];
    $year      = $period['year'];
    $countUpTo = $period['count_up_to'];

    $monthEnd = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

    $employees = DB::table('users as u')
        ->join('salaries as s', function ($j) use ($manager_id) {
            $j->on('s.user_id', '=', 'u.id')
              ->where('s.company_id', '=', $manager_id)
              ->where('s.status', '=', 'ACTIVE');
        })
        ->leftJoin('payouts as p', function ($j) use ($manager_id, $month, $year) {
            $j->on('p.user_id', '=', 'u.id')
              ->where('p.company_id', '=', $manager_id)
              ->where('p.month', '=', $month)
              ->where('p.year',  '=', $year);
        })
        ->where('u.company_id', $manager_id)
        ->where('u.flag', 0)
        ->where('u.user_type', 'DRIVER')
        ->where('u.created_at', '<=', $monthEnd)   // joined before or during this month
        ->select(
            'u.id as user_id',
            'u.name',
            'u.mobile',
            'u.user_type',
            'u.profile_image',
            'u.created_at as joined_at',
            's.id as salary_id',
            's.monthly_salary',
            'p.id as payout_id',
            'p.basic_salary',
            'p.leave_days',
            'p.leave_deduction',
            'p.net_salary',
            'p.status as payout_status',
            'p.paid_at'
        )
        ->orderBy('u.name')
        ->get();

    $daysInMonth = \Carbon\Carbon::create($year, $month)->daysInMonth;
    $countUpToCarbon = \Carbon\Carbon::parse($countUpTo);

    // Filter out employees whose effective start is after countUpTo
    $employees = $employees->filter(function ($emp) use ($month, $year, $countUpToCarbon) {
        $effectiveStart = \Carbon\Carbon::parse(
            $this->effectiveStartDate($emp->joined_at, $month, $year)
        );
        return $effectiveStart->lte($countUpToCarbon);
    })->values();

    foreach ($employees as $emp) {

        $effectiveStart        = $this->effectiveStartDate($emp->joined_at, $month, $year);
        $effectiveStartCarbon  = \Carbon\Carbon::parse($effectiveStart);
        $effectiveDays         = max(0, $effectiveStartCarbon->diffInDays($countUpToCarbon) + 1);
        $proratedSalary        = round($emp->monthly_salary / $daysInMonth * $effectiveDays, 2);

        $emp->effective_start  = $effectiveStart;
        $emp->effective_days   = $effectiveDays;
        $emp->prorated_salary  = $proratedSalary;

        // ── Approved leaves ──────────────────────────────
        $leaveDays = (float) DB::table('leaves')
            ->where('user_id', $emp->user_id)
            ->where('status', 'APPROVED')
            ->whereMonth('from_date', $month)
            ->whereYear('from_date', $year)
            ->sum('no_of_days');

        $emp->approved_leaves = $leaveDays;

        $leaveRecords = DB::table('leaves')
            ->where('user_id', $emp->user_id)
            ->where('status', 'APPROVED')
            ->whereMonth('from_date', $month)
            ->whereYear('from_date', $year)
            ->select('from_date', 'to_date', 'type')
            ->get();

        $leaveDateSet = collect();
        foreach ($leaveRecords as $lr) {
            if ((int) $lr->type === 3) {
                $leaveDateSet->push(\Carbon\Carbon::parse($lr->from_date)->toDateString());
            } else {
                foreach (\Carbon\CarbonPeriod::create($lr->from_date, $lr->to_date) as $d) {
                    $leaveDateSet->push($d->toDateString());
                }
            }
        }

        // ── Leave planner holidays ───────────────────────
        $plannerRecord = DB::table('leave_planner')
            ->where('company_id', $manager_id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        $plannerHolidays = collect();
        if ($plannerRecord && $plannerRecord->leave_dates) {
            $decoded = json_decode($plannerRecord->leave_dates, true);
            if (is_array($decoded)) {
                $plannerHolidays = collect($decoded);
            }
        }

        // ── Attendance dates ─────────────────────────────
        $attendanceDates = DB::table('attendance')
            ->where('user_id', $emp->user_id)
            ->whereDate('date', '>=', $effectiveStart)
            ->whereDate('date', '<=', $countUpTo)
            ->pluck('date')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->toDateString())
            ->unique()
            ->toArray();

        // ── Absent days ──────────────────────────────────
        $absentDays = 0;
        $cur = $effectiveStartCarbon->copy();
        $end = $countUpToCarbon->copy();

        while ($cur->lte($end)) {
            $ds = $cur->toDateString();
            if (
                !in_array($ds, $attendanceDates) &&
                !$leaveDateSet->contains($ds) &&
                !$plannerHolidays->contains($ds)
            ) {
                $absentDays++;
            }
            $cur->addDay();
        }

        $emp->absent_days = $absentDays;

        // ── Preview calculations ─────────────────────────
        $perDay          = round($emp->monthly_salary / $daysInMonth, 2);
        $leaveDeduction  = round($perDay * $leaveDays, 2);
        $absentDeduction = round($perDay * $absentDays, 2);
        $totalDeduction  = round($leaveDeduction + $absentDeduction, 2);
        $netSalary       = max(0, round($proratedSalary - $totalDeduction, 2));

        $emp->preview_per_day    = $perDay;
        $emp->preview_leave_ded  = $leaveDeduction;
        $emp->preview_absent_ded = $absentDeduction;
        $emp->preview_deduction  = $totalDeduction;
        $emp->preview_net        = $netSalary;
    }

    $totalPaid    = $employees->where('payout_status', 'PAID')->sum('net_salary');
    $totalPending = $employees->where('payout_status', 'PENDING')->count();
    $notSent      = $employees->whereNull('payout_id')->count();

    $salaryRequests = DB::table('salary_requests as sr')
        ->join('users as u', 'u.id', '=', 'sr.user_id')
        ->where('sr.company_id', $manager_id)
        ->where('sr.status', 'PENDING')
        ->select('sr.*', 'u.name as driver_name', 'u.mobile', 'u.profile_image')
        ->orderBy('sr.created_at', 'desc')
        ->get();

    return view('Manager.payout_list', compact(
        'employees', 'month', 'year', 'countUpTo',
        'totalPaid', 'totalPending', 'notSent',
        'salaryRequests'
    ));
}


// ─────────────────────────────────────────────────────────
//  payoutSend
// ─────────────────────────────────────────────────────────
public function payoutSend(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'month'   => 'required|integer|between:1,12',
        'year'    => 'required|integer|min:2024',
        'note'    => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Invalid request.');
    }

    $salary = DB::table('salaries')
        ->where('user_id', $request->user_id)
        ->where('company_id', $manager_id)
        ->where('status', 'ACTIVE')
        ->first();

    if (!$salary) {
        return redirect()->back()->with('error', 'No active salary found for this employee.');
    }

    // ── Resolve period ─────────────────────────────────────
    $period    = $this->resolvePayoutPeriod((int) $request->month, (int) $request->year);
    $month     = $period['month'];
    $year      = $period['year'];
    $countUpTo = $period['count_up_to'];

    $driver  = User::find($request->user_id);
    $company = User::find($manager_id);

    // ── Join-date proration ────────────────────────────────
    $daysInMonth    = \Carbon\Carbon::create($year, $month)->daysInMonth;
    $effectiveStart = $this->effectiveStartDate($driver->created_at, $month, $year);
    $effectiveDays  = max(0,
        \Carbon\Carbon::parse($effectiveStart)
            ->diffInDays(\Carbon\Carbon::parse($countUpTo)) + 1
    );
    $proratedSalary = round($salary->monthly_salary / $daysInMonth * $effectiveDays, 2);

    // ── Company settings ───────────────────────────────────
    $settings      = DB::table('company_settings')->where('company_id', $manager_id)->first();
    $paidLeaveDays = $settings->paid_leave_days ?? 0;

    // ── Approved leaves ────────────────────────────────────
    $leaveDays = (float) DB::table('leaves')
        ->where('user_id', $request->user_id)
        ->where('status', 'APPROVED')
        ->whereMonth('from_date', $month)
        ->whereYear('from_date', $year)
        ->sum('no_of_days');

    $leaveRecords = DB::table('leaves')
        ->where('user_id', $request->user_id)
        ->where('status', 'APPROVED')
        ->whereMonth('from_date', $month)
        ->whereYear('from_date', $year)
        ->select('from_date', 'to_date', 'type')
        ->get();

    $leaveDateSet = collect();
    foreach ($leaveRecords as $lr) {
        if ((int) $lr->type === 3) {
            $leaveDateSet->push(\Carbon\Carbon::parse($lr->from_date)->toDateString());
        } else {
            foreach (\Carbon\CarbonPeriod::create($lr->from_date, $lr->to_date) as $d) {
                $leaveDateSet->push($d->toDateString());
            }
        }
    }

    // ── Leave planner holidays ─────────────────────────────
    $plannerRecord   = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $month)
        ->where('year', $year)
        ->first();

    $plannerHolidays = collect();
    if ($plannerRecord && $plannerRecord->leave_dates) {
        $decoded = json_decode($plannerRecord->leave_dates, true);
        if (is_array($decoded)) {
            $plannerHolidays = collect($decoded);
        }
    }

    // ── Attendance dates (from effective start) ────────────
    $attendanceDates = DB::table('attendance')
        ->where('user_id', $request->user_id)
        ->whereDate('date', '>=', $effectiveStart)
        ->whereDate('date', '<=', $countUpTo)
        ->pluck('date')
        ->map(fn ($d) => \Carbon\Carbon::parse($d)->toDateString())
        ->unique()
        ->toArray();

    // ── Absent days ────────────────────────────────────────
    $absentDays  = 0;
    $absentDates = [];
    $current     = \Carbon\Carbon::parse($effectiveStart);
    $end         = \Carbon\Carbon::parse($countUpTo);

    while ($current->lte($end)) {
        $dateStr = $current->toDateString();
        if (
            !in_array($dateStr, $attendanceDates) &&
            !$leaveDateSet->contains($dateStr) &&
            !$plannerHolidays->contains($dateStr) &&
            !$current->isWeekend()
        ) {
            $absentDays++;
            $absentDates[] = $dateStr;
        }
        $current->addDay();
    }

    // ── Paid leave logic ───────────────────────────────────
    $deductibleLeaveDays = max(0, $leaveDays - $paidLeaveDays);
    $paidLeavesUsed      = min($leaveDays, $paidLeaveDays);

    // ── Calculations ───────────────────────────────────────
    $perDay          = round($salary->monthly_salary / $daysInMonth, 2);
    $leaveDeduction  = round($perDay * $deductibleLeaveDays, 2);
    $absentDeduction = round($perDay * $absentDays, 2);
    $totalDeduction  = round($leaveDeduction + $absentDeduction, 2);
    $netSalary       = max(0, round($proratedSalary - $totalDeduction, 2));

    $monthLabel         = \Carbon\Carbon::create($year, $month)->format('F Y');
    $isProrated         = ($effectiveDays < $daysInMonth);
    $joinDateFormatted  = \Carbon\Carbon::parse($driver->created_at)->format('d M Y');

    // ── Logo base64 ────────────────────────────────────────
    $logoBase64 = '';
    if ($settings && $settings->company_logo) {
        $logoPath = public_path($settings->company_logo);
        if (file_exists($logoPath)) {
            $ext        = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $mime       = $ext === 'png' ? 'image/png' : 'image/jpeg';
            $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
    }

    // ── PDF HTML ───────────────────────────────────────────
    $html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size:12px; color:#1e293b; padding:28px; }
.header-table { width:100%; margin-bottom:16px; border-bottom:2px solid #3b82f6; padding-bottom:14px; }
.company-name { font-size:17px; font-weight:bold; color:#0f172a; }
.company-sub  { font-size:10px; color:#64748b; margin-top:2px; }
.slip-title   { font-size:14px; font-weight:bold; color:#3b82f6; }
.slip-month   { font-size:10px; color:#64748b; margin-top:3px; }
.logo         { max-height:48px; max-width:130px; display:block; margin-bottom:5px; }
.status-badge   { display:inline-block; background:#fef9c3; color:#854d0e; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:bold; }
.prorated-badge { display:inline-block; background:#dbeafe; color:#1d4ed8; padding:2px 8px; border-radius:6px; font-size:10px; font-weight:bold; margin-top:4px; }
.section-title { font-size:10px; font-weight:bold; color:#64748b; text-transform:uppercase;
                 letter-spacing:.5px; border-bottom:1px solid #e2e8f0; padding-bottom:4px;
                 margin-bottom:10px; margin-top:16px; }
.info-table    { width:100%; border-collapse:collapse; }
.info-table td { padding:4px 6px; font-size:11px; vertical-align:top; }
.info-table .lbl { color:#94a3b8; width:22%; }
.info-table .val { font-weight:bold; color:#0f172a; width:28%; }
table.bk { width:100%; border-collapse:collapse; margin-top:4px; }
table.bk th { background:#f8fafc; padding:7px 10px; text-align:left; font-size:10px; color:#64748b;
              font-weight:bold; text-transform:uppercase; letter-spacing:.4px; border:1px solid #e2e8f0; }
table.bk td { padding:7px 10px; border:1px solid #e2e8f0; font-size:12px; }
.r  { text-align:right; font-weight:600; }
.rd { text-align:right; font-weight:700; color:#dc2626; }
.or { text-align:right; font-weight:700; color:#d97706; }
.gr { text-align:right; font-weight:700; color:#16a34a; }
.tc { text-align:center; }
.row-free     { background:#f0fdf4; }
.row-prorated { background:#eff6ff; }
.row-tot      { background:#fee2e2; }
.row-net td   { background:#f0fdf4; font-size:13px; font-weight:bold; }
.footer { margin-top:22px; border-top:1px solid #e2e8f0; padding-top:10px; font-size:10px; color:#94a3b8; }
.ft { width:100%; }
</style>
</head>
<body>

<table class="header-table" cellpadding="0" cellspacing="0">
<tr>
    <td style="vertical-align:middle;width:60%;">
        ' . ($logoBase64 ? '<img src="' . $logoBase64 . '" class="logo">' : '') . '
        <div class="company-name">' . htmlspecialchars($company->name) . '</div>
        <div class="company-sub">Salary Slip Document</div>
    </td>
    <td style="vertical-align:middle;text-align:right;width:40%;">
        <div class="slip-title">SALARY SLIP</div>
        <div class="slip-month">' . $monthLabel . '</div><br>
        <span class="status-badge">PENDING PAYMENT</span>
        ' . ($isProrated ? '<br><span class="prorated-badge">PRORATED — Joined ' . $joinDateFormatted . '</span>' : '') . '
    </td>
</tr>
</table>

<div class="section-title">Employee Details</div>
<table class="info-table" cellpadding="0" cellspacing="0">
    <tr>
        <td class="lbl">Name</td>
        <td class="val">' . htmlspecialchars($driver->name) . '</td>
        <td class="lbl">Mobile</td>
        <td class="val">' . htmlspecialchars($driver->mobile ?? '—') . '</td>
    </tr>
    <tr>
        <td class="lbl">Role</td>
        <td class="val">' . ucfirst(strtolower($driver->user_type)) . '</td>
        <td class="lbl">Pay Period</td>
        <td class="val">'
            . \Carbon\Carbon::parse($effectiveStart)->format('d M Y')
            . ' – '
            . \Carbon\Carbon::parse($countUpTo)->format('d M Y') . '
        </td>
    </tr>
    <tr>
        <td class="lbl">Joined On</td>
        <td class="val">' . $joinDateFormatted . '</td>
        <td class="lbl">Email</td>
        <td class="val">' . htmlspecialchars($driver->email ?? '—') . '</td>
    </tr>
</table>

<div class="section-title">Salary Breakdown</div>
<table class="bk" cellpadding="0" cellspacing="0">
    <thead>
        <tr>
            <th style="width:50%;">Description</th>
            <th style="width:20%;text-align:center;">Days</th>
            <th style="width:30%;text-align:right;">Amount (₹)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Monthly Basic Salary</td>
            <td class="tc">' . $daysInMonth . ' days/month</td>
            <td class="r">₹' . number_format($salary->monthly_salary, 2) . '</td>
        </tr>
        <tr>
            <td>Per Day Rate</td>
            <td class="tc">—</td>
            <td class="r">₹' . number_format($perDay, 2) . '</td>
        </tr>
        ' . ($isProrated ? '
        <tr class="row-prorated">
            <td>Prorated Salary (Joined mid-month: ' . $joinDateFormatted . ')</td>
            <td class="tc">' . $effectiveDays . ' of ' . $daysInMonth . ' days</td>
            <td class="r" style="color:#1d4ed8;">₹' . number_format($proratedSalary, 2) . '</td>
        </tr>' : '') . '
        <tr class="row-free">
            <td>Paid Leave (Free — no deduction)</td>
            <td class="tc">' . $paidLeavesUsed . ' day(s)</td>
            <td class="gr">₹0.00</td>
        </tr>
        <tr>
            <td>Leave Deduction (' . $deductibleLeaveDays . ' deductible day(s))</td>
            <td class="tc">' . $leaveDays . ' total leave</td>
            <td class="or">-₹' . number_format($leaveDeduction, 2) . '</td>
        </tr>
        <tr>
            <td>Absent Deduction</td>
            <td class="tc">' . $absentDays . ' day(s)</td>
            <td class="rd">-₹' . number_format($absentDeduction, 2) . '</td>
        </tr>
        <tr class="row-tot">
            <td colspan="2" style="font-weight:bold;">Total Deduction</td>
            <td class="rd">-₹' . number_format($totalDeduction, 2) . '</td>
        </tr>
    </tbody>
    <tfoot>
        <tr class="row-net">
            <td colspan="2">Net Salary Payable</td>
            <td class="gr" style="font-size:14px;text-align:right;">₹' . number_format($netSalary, 2) . '</td>
        </tr>
    </tfoot>
</table>

<div class="footer">
    <table class="ft" cellpadding="0" cellspacing="0">
        <tr>
            <td>Generated on: ' . now()->format('d M Y, h:i A') . '</td>
            <td style="text-align:right;">' . htmlspecialchars($company->name) . ' — System Generated Document</td>
        </tr>
    </table>
</div>

</body>
</html>';

    // ── Generate PDF — no HTML fallback ───────────────────
    $docFolder = public_path('uploads/salary_slips');
    if (!file_exists($docFolder)) {
        mkdir($docFolder, 0777, true);
    }

    $fileName  = 'slip_' . $request->user_id . '_' . $month . '_' . $year . '_' . time() . '.pdf';
    $filePath  = $docFolder . '/' . $fileName;
    $docDbPath = 'uploads/salary_slips/' . $fileName;

    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    $options->set('chroot', public_path());

    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    file_put_contents($filePath, $dompdf->output());

    // ── Save payout record ─────────────────────────────────
    DB::table('payouts')->updateOrInsert(
        [
            'company_id' => $manager_id,
            'user_id'    => $request->user_id,
            'month'      => $month,
            'year'       => $year,
        ],
        [
            'salary_id'        => $salary->id,
            'basic_salary'     => $salary->monthly_salary,
            'leave_days'       => $leaveDays,
            'absent_days'      => $absentDays,
            'per_day_salary'   => $perDay,
            'leave_deduction'  => $leaveDeduction,
            'absent_deduction' => $absentDeduction,
            'total_deduction'  => $totalDeduction,
            'net_salary'       => $netSalary,
            'status'           => 'PENDING',
            'note'             => $request->note,
            'doc_path'         => $docDbPath,
            'updated_at'       => now(),
            'created_at'       => now(),
        ]
    );

    return redirect()->back()->with('success',
        "Payout of ₹{$netSalary} sent to {$driver->name}. " .
        "({$effectiveDays} effective days, {$paidLeavesUsed} paid leave, " .
        "{$deductibleLeaveDays} deductible leave, {$absentDays} absent day(s) deducted)"
    );
}

public function payoutMarkPaid(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $payout = DB::table('payouts')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$payout) {
        return redirect()->back()->with('error', 'Payout not found.');
    }

    DB::table('payouts')->where('id', $id)->update([
        'status'     => 'PAID',
        'paid_at'    => now(),
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Payout marked as paid.');
}

public function payoutHistory(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $query = DB::table('payouts as p')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->where('p.company_id', $manager_id)
        ->select(
            'p.*',
            'u.name',
            'u.mobile',
            'u.user_type',
            'u.profile_image'
        );

    if ($request->filled('month')) $query->where('p.month', $request->month);
    if ($request->filled('year'))  $query->where('p.year',  $request->year);
    if ($request->filled('status')) $query->where('p.status', $request->status);

    $history = $query->orderBy('p.year', 'desc')
                     ->orderBy('p.month', 'desc')
                     ->orderBy('u.name')
                     ->get();

    return view('Manager.payout_history', compact('history'));
}

public function salaryRequestAction(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $sr = DB::table('salary_requests')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$sr) {
        return redirect()->back()->with('error', 'Request not found.');
    }

    $validator = Validator::make($request->all(), [
        'action' => 'required|in:APPROVED,REJECTED',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Invalid action.');
    }

    DB::table('salary_requests')->where('id', $id)->update([
        'status'     => $request->action,
        'updated_at' => now(),
    ]);

    $msg = $request->action === 'APPROVED'
        ? 'Salary request approved.'
        : 'Salary request rejected.';

    return redirect()->back()->with('success', $msg);
}

// =========================================================
//  VEHICLE ASSIGNMENT REQUESTS
// =========================================================

public function vehicleAssignmentList()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    // All pending + recent requests
   $requests = DB::table('vehicle_assign_requests as r')
    ->join('users as u', 'u.id', '=', 'r.user_id')
    ->where('r.company_id', $manager_id)
    ->where('r.status', '!=', 'REJECTED')
    ->whereRaw('r.id IN (
        SELECT MAX(id)
        FROM vehicle_assign_requests
        WHERE company_id = ?
        AND status != "REJECTED"
        GROUP BY user_id
    )', [$manager_id])
    ->select(
        'r.*',
        'u.name as driver_name',
        'u.mobile',
        'u.email',
        'u.profile_image'
    )
    ->orderByRaw("FIELD(r.status,'PENDING','APPROVED','REJECTED')")
    ->orderBy('r.created_at', 'desc')
    ->get();

    // Available company vehicles (unassigned)
    $availableVehicles = DB::table('company_vehicles as cv')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'cv.vehicle_type_id')
        ->where('cv.company_id', $manager_id)
        ->whereNull('cv.assigned_user')
        ->select('cv.*', 'vt.name as vehicle_type_name')
        ->orderBy('cv.brand')
        ->get();

    $stats = [
        'total'    => $requests->count(),
        'pending'  => $requests->where('status', 'PENDING')->count(),
        'approved' => $requests->where('status', 'APPROVED')->count(),
        'rejected' => $requests->where('status', 'REJECTED')->count(),
    ];

    return view('Manager.vehicle_assignment_list',
        compact('requests', 'availableVehicles', 'stats'));
}

public function vehicleAssignApprove(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $assignRequest = DB::table('vehicle_assign_requests')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->where('status', 'PENDING')
        ->first();

    if (!$assignRequest) {
        return redirect()->back()->with('error', 'Request not found or already processed.');
    }

    $validator = Validator::make($request->all(), [
        'vehicle_id' => 'required|exists:company_vehicles,id',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', 'Please select a vehicle.');
    }

    // Verify vehicle belongs to this company and is unassigned
    $vehicle = DB::table('company_vehicles')
        ->where('id', $request->vehicle_id)
        ->where('company_id', $manager_id)
        ->whereNull('assigned_user')
        ->first();

    if (!$vehicle) {
        return redirect()->back()
            ->with('error', 'Vehicle not found or already assigned to another driver.');
    }

    // Approve request
    DB::table('vehicle_assign_requests')
        ->where('id', $id)
        ->update([
            'status'     => 'APPROVED',
            'updated_at' => now(),
        ]);

    // Store driver_id in company_vehicles
    DB::table('company_vehicles')
        ->where('id', $request->vehicle_id)
        ->update([
            'assigned_user' => $assignRequest->user_id,
            'updated_at'    => now(),
        ]);

    $driver = DB::table('users')->where('id', $assignRequest->user_id)->first();

    // Notification Content
$title   = 'Vehicle Assigned';
$message = 'A company vehicle has been assigned to you. Please check your assigned vehicle details.';
$type    = 26;

// Save Notification
DB::table('notifications')->insert([
    'user_id'    => $assignRequest->user_id,
    'company_id' => $manager_id,
    'user_type'  => 'DRIVER',
    'title'      => $title,
    'message'    => $message,
    'type'       => 'VEHICLE_ASSIGNED',
    'is_read'    => 0,
    'is_delete'  => 0,
    'created_at' => now(),
    'updated_at' => now(),
]);

// Push Notification
CommonController::createNotificationActions(
    $assignRequest->user_id,
    $title,
    $message,
    $assignRequest->id,
    $type
);

    return redirect()->back()
        ->with('success',
            "Request approved. Vehicle {$vehicle->vehicle_number} assigned to {$driver->name}.");
}

public function vehicleAssignReject(Request $request, $id)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $assignRequest = DB::table('vehicle_assign_requests')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->where('status', 'PENDING')
        ->first();

    if (!$assignRequest) {
        return redirect()->back()->with('error', 'Request not found or already processed.');
    }

    DB::table('vehicle_assign_requests')
        ->where('id', $id)
        ->update([
            'status'        => 'REJECTED',
            'reject_reason' => $request->reject_reason,
            'updated_at'    => now(),
        ]);
            // Notification Content
    $title   = 'Vehicle Request Rejected';
    $message = 'Your vehicle assignment request has been rejected.';
    $type    = 27;

    // Save Notification
    DB::table('notifications')->insert([
        'user_id'    => $assignRequest->user_id,
        'company_id' => $manager_id,
        'user_type'  => 'DRIVER',
        'title'      => $title,
        'message'    => $message,
        'type'       => 'VEHICLE_REQUEST_REJECTED',
        'is_read'    => 0,
        'is_delete'  => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Push Notification
    CommonController::createNotificationActions(
        $assignRequest->user_id,
        $title,
        $message,
        $assignRequest->id,
        $type
    );


    return redirect()->back()->with('success', 'Request rejected.');
}

public function vehicleUnassign(Request $request, $vehicleId)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $vehicle = DB::table('company_vehicles')
        ->where('id', $vehicleId)
        ->where('company_id', $manager_id)
        ->whereNotNull('assigned_user')
        ->first();

    if (!$vehicle) {
        return redirect()->back()->with('error', 'Vehicle not found or not assigned.');
    }

    $driver_id = $vehicle->assigned_user;
    DB::table('company_vehicles')
        ->where('id', $vehicleId)
        ->update([
            'assigned_user' => null,
            'updated_at'    => now(),
        ]);

         // Notification Content
    $title   = 'Vehicle Unassigned';
    $message = 'Your assigned company vehicle has been removed. You may add your own vehicle or request another company vehicle.';
    $type    = 28;

    // Save Notification
    DB::table('notifications')->insert([
        'user_id'    => $driver_id,
        'company_id' => $manager_id,
        'user_type'  => 'DRIVER',
        'title'      => $title,
        'message'    => $message,
        'type'       => 'VEHICLE_UNASSIGNED',
        'is_read'    => 0,
        'is_delete'  => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Push Notification
    CommonController::createNotificationActions(
        $driver_id,
        $title,
        $message,
        $vehicleId,
        $type
    );


    return redirect()->back()->with('success', 'Vehicle unassigned successfully.');
}

public function settings()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $settings = DB::table('company_settings')
        ->where('company_id', $manager_id)
        ->first();

    return view('Manager.settings', compact('settings'));
}

public function settingsUpdate(Request $request)
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'company_logo'    => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->with('error', 'Please fix the errors.');
    }

    $existing = DB::table('company_settings')
        ->where('company_id', $manager_id)
        ->first();

    $logoPath = $existing->company_logo ?? null;

    if ($request->hasFile('company_logo')) {
        // Delete old logo
        if ($logoPath && file_exists(public_path($logoPath))) {
            unlink(public_path($logoPath));
        }
        $uploadPath = public_path('uploads/company_logos');
        if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);
        $file     = $request->file('company_logo');
        $fileName = uniqid() . '_logo.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $fileName);
        $logoPath = 'uploads/company_logos/' . $fileName;
    }

    DB::table('company_settings')->updateOrInsert(
        ['company_id' => $manager_id],
        [
            'company_logo'    => $logoPath,
            'updated_at'      => now(),
            'created_at'      => now(),
        ]
    );

    return redirect()->route('manager.settings')
        ->with('success', 'Settings saved successfully.');
}

public function pendingPayoutList()
{
    // $manager_id = auth()->id();
    $manager_id = $this->getCompanyId();

    $payouts = DB::table('payouts as p')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->where('p.company_id', $manager_id)
        ->where('p.status', 'PENDING')
        ->select(
            'p.*',
            'u.name as driver_name',
            'u.mobile',
            'u.email',
            'u.user_type',
            'u.profile_image',
            'u.bank_name',
            'u.account_number',
            'u.branch_name',
            'u.address'
        )
        ->orderBy('p.year', 'desc')
        ->orderBy('p.month', 'desc')
        ->orderBy('u.name')
        ->get();

    $totalPending = $payouts->sum('net_salary');

    return view('Manager.pending_payout_list', compact('payouts', 'totalPending'));
}

// public function salaryHistory()
// {
    
//     $manager_id = $this->getCompanyId();

//     $payouts = DB::table('payouts as p')
//         ->join('users as u', 'u.id', '=', 'p.user_id')
//         ->where('p.company_id', $manager_id)
//         ->where('p.status', 'PAID')
//         ->select(
//             'p.*',
//             'u.name as driver_name',
//             'u.mobile',
//             'u.email',
//             'u.user_type',
//             'u.profile_image',
//             'u.bank_name',
//             'u.account_number',
//             'u.branch_name',
//             'u.address'
//         )
//         ->orderBy('p.year', 'desc')
//         ->orderBy('p.month', 'desc')
//         ->orderBy('u.name')
//         ->get();

//     $totalPending = $payouts->sum('net_salary');

//     return view('Manager.salary_history', compact('payouts', 'totalPending'));
// }
public function salaryHistory()
{
    $manager_id = $this->getCompanyId();

    // ✅ Get company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $payouts = DB::table('payouts as p')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->where('p.company_id', $manager_id)
        ->where('p.status', 'PAID')
        ->select(
            'p.*',
            'u.name as driver_name',
            'u.mobile',
            'u.email',
            'u.user_type',
            'u.profile_image',
            'u.bank_name',
            'u.account_number',
            'u.branch_name',
            'u.address'
        )
        ->orderBy('p.year', 'desc')
        ->orderBy('p.month', 'desc')
        ->orderBy('u.name')
        ->get();

    $totalPending = $payouts->sum('net_salary');

    // ✅ Currency fallback
    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    return view('Manager.salary_history', compact(
        'payouts',
        'totalPending',
        'currencySymbol',
        'currencyCode'
    ));
}

public function downloadSlip($filename)
{
    $path = public_path('uploads/salary_slips/' . $filename);

    if (!file_exists($path)) {
        abort(404, 'File not found.');
    }

    return response()->download($path);
}


// =========================================================
//  PROFILE
// =========================================================

public function profile()
{
    $user = auth()->user();
    return view('Manager.profile', compact('user'));
}

public function profileUpdate(Request $request)
{
    $user = auth()->user();

    $validator = Validator::make($request->all(), [
        'name'            => 'required|string|max:255',
        'contact_name'    => 'nullable|string|max:255',
        'contact_mobile'  => 'nullable|string|max:20',
        'company_website' => 'nullable|url|max:255',
        'instagram_link'  => 'nullable|url|max:255',
        'youtube_link'    => 'nullable|url|max:255',
        'address'         => 'nullable|string|max:500',
        'profile_image'   => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)->withInput()
            ->with('error', 'Please fix the validation errors.');
    }

    $profileImagePath = $user->profile_image;

    if ($request->hasFile('profile_image')) {
        if ($profileImagePath &&
            file_exists(public_path('uploads/profiles/'.$profileImagePath))) {
            unlink(public_path('uploads/profiles/'.$profileImagePath));
        }
        $uploadPath = public_path('uploads/profiles');
        if (!file_exists($uploadPath)) mkdir($uploadPath, 0777, true);
        $file             = $request->file('profile_image');
        $profileImagePath = uniqid() . '_profile.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $profileImagePath);
    }

    $user->update([
        'name'            => $request->name,
        'contact_name'    => $request->contact_name,
        'contact_mobile'  => $request->contact_mobile,
        'company_website' => $request->company_website,
        'instagram_link'  => $request->instagram_link,
        'youtube_link'    => $request->youtube_link,
        'address'         => $request->address,
        'profile_image'   => $profileImagePath,
    ]);

    return redirect()->route('manager.profile')
        ->with('success', 'Profile updated successfully.');
}

public function changePassword(Request $request)
{
    $user = auth()->user();

    $validator = Validator::make($request->all(), [
        'current_password'      => 'required|string',
        'password'              => 'required|string|min:6|confirmed',
        'password_confirmation' => 'required',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->with('error', 'Please fix the validation errors.')
            ->with('open_password', true);
    }

    if (!Hash::check($request->current_password, $user->password)) {
        return redirect()->back()
            ->with('error', 'Current password is incorrect.')
            ->with('open_password', true);
    }

    $user->update([
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('manager.profile')
        ->with('success', 'Password changed successfully.');
}

public function salaryDispatchIndex(Request $request)
{
    $manager_id = $this->getCompanyId();

     $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $selMonth = (int) ($request->month ?? now()->month);
    $selYear  = (int) ($request->year ?? now()->year);

    $nowCarbon = \Carbon\Carbon::now();
    $selected  = \Carbon\Carbon::create($selYear, $selMonth, 1);

    if ($selected->gt($nowCarbon->copy()->startOfMonth())) {
        $selMonth = (int) $nowCarbon->month;
        $selYear  = (int) $nowCarbon->year;
        $selected = $nowCarbon->copy()->startOfMonth();
    }

    $monthStart  = \Carbon\Carbon::create($selYear, $selMonth, 1)->startOfDay();
    $monthEnd    = \Carbon\Carbon::create($selYear, $selMonth, 1)->endOfMonth()->endOfDay();
    $daysInMonth = $monthStart->daysInMonth;

    $isCurrentMonth = ($selYear == $nowCarbon->year && $selMonth == $nowCarbon->month);

    $countUpTo = $isCurrentMonth
        ? $nowCarbon->copy()->subDay()->format('Y-m-d')
        : $monthEnd->format('Y-m-d');

    if ($isCurrentMonth && $nowCarbon->day === 1) {
        $prev         = $nowCarbon->copy()->subMonth();
        $selMonth     = (int) $prev->month;
        $selYear      = (int) $prev->year;
        $countUpTo    = $prev->copy()->endOfMonth()->format('Y-m-d');
        $daysInMonth  = $prev->daysInMonth;
        $monthStart   = \Carbon\Carbon::create($selYear, $selMonth, 1)->startOfDay();
        $monthEnd     = $prev->copy()->endOfMonth()->endOfDay();
        $isCurrentMonth = false;
    }

    $drivers = DB::table('users as u')
        ->join('salaries as s', function ($j) use ($manager_id) {
            $j->on('s.user_id', '=', 'u.id')
              ->where('s.company_id', '=', $manager_id)
              ->where('s.status', '=', 'ACTIVE');
        })
        ->leftJoin('payouts as p', function ($j) use ($manager_id, $selMonth, $selYear) {
            $j->on('p.user_id', '=', 'u.id')
              ->where('p.company_id', '=', $manager_id)
              ->where('p.month', '=', $selMonth)
              ->where('p.year', '=', $selYear);
        })
        ->where('u.company_id', $manager_id)
        ->where('u.user_type', 'DRIVER')
        ->where('u.flag', 0)
        ->where('u.admin_approval', 'Approved')
        ->whereNotNull('u.date_of_join')
        ->whereDate('u.date_of_join', '<=', $monthEnd->toDateString())
        ->whereNull('p.id')
        ->select(
            'u.id',
            'u.name',
            'u.mobile',
            'u.email',
            'u.profile_image',
            'u.date_of_join as joined_at',
            'u.bank_name',
            'u.account_number',
            'u.branch_name',
            's.id as salary_id',
            's.monthly_salary'
        )
        ->orderBy('u.name')
        ->get();

    $settings      = DB::table('company_settings')->where('company_id', $manager_id)->first();
    $paidLeaveDays = $settings->paid_leave_days ?? 0;

    $plannerRecord = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $selMonth)
        ->where('year', $selYear)
        ->first();

    $plannerHolidays = collect();
    if ($plannerRecord && $plannerRecord->leave_dates) {
        $decoded = json_decode($plannerRecord->leave_dates, true);
        if (is_array($decoded)) {
            $plannerHolidays = collect($decoded);
        }
    }

    foreach ($drivers as $d) {
        $joined          = \Carbon\Carbon::parse($d->joined_at)->startOfDay();
        $effectiveStart  = $joined->gt($monthStart) ? $joined->toDateString() : $monthStart->toDateString();
        $effectiveStartC = \Carbon\Carbon::parse($effectiveStart);
        $countUpToC      = \Carbon\Carbon::parse($countUpTo);

        $effectiveDays = 0;
        if ($effectiveStartC->lte($countUpToC)) {
            $effectiveDays = $effectiveStartC->diffInDays($countUpToC) + 1;
        }

        $perDay         = round($d->monthly_salary / $daysInMonth, 2);
        $proratedSalary = round($perDay * $effectiveDays, 2);

        $presentDays = DB::table('attendance')
            ->where('user_id', $d->id)
            ->whereDate('date', '>=', $effectiveStart)
            ->whereDate('date', '<=', $countUpTo)
            ->distinct('date')
            ->count('date');

        $leaveDays = (float) DB::table('leaves')
            ->where('user_id', $d->id)
            ->where('status', 'APPROVED')
            ->whereMonth('from_date', $selMonth)
            ->whereYear('from_date', $selYear)
            ->sum('no_of_days');

        $leaveDateSet = collect();
        $leaveRecords = DB::table('leaves')
            ->where('user_id', $d->id)
            ->where('status', 'APPROVED')
            ->whereMonth('from_date', $selMonth)
            ->whereYear('from_date', $selYear)
            ->get();

        foreach ($leaveRecords as $lr) {
            if ((int) $lr->type === 3) {
                $leaveDateSet->push(\Carbon\Carbon::parse($lr->from_date)->toDateString());
            } else {
                foreach (\Carbon\CarbonPeriod::create($lr->from_date, $lr->to_date) as $day) {
                    $leaveDateSet->push($day->toDateString());
                }
            }
        }

        $attendanceDates = DB::table('attendance')
            ->where('user_id', $d->id)
            ->whereDate('date', '>=', $effectiveStart)
            ->whereDate('date', '<=', $countUpTo)
            ->pluck('date')
            ->map(fn($x) => \Carbon\Carbon::parse($x)->toDateString())
            ->unique()
            ->toArray();

        $absentDays = 0;
        $cur = $effectiveStartC->copy();

        while ($cur->lte($countUpToC)) {
            $ds = $cur->toDateString();
            if (
                !in_array($ds, $attendanceDates) &&
                !$leaveDateSet->contains($ds) &&
                !$plannerHolidays->contains($ds)
            ) {
                $absentDays++;
            }
            $cur->addDay();
        }

        $deductibleLeave = max(0, $leaveDays - $paidLeaveDays);
        $leaveDeduction  = round($perDay * $deductibleLeave, 2);
        $absentDeduction = round($perDay * $absentDays, 2);
        $totalDeduction  = round($leaveDeduction + $absentDeduction, 2);
        $netSalary       = max(0, round($proratedSalary - $totalDeduction, 2));

        $d->effective_start  = $effectiveStart;
        $d->effective_days   = $effectiveDays;
        $d->per_day          = $perDay;
        $d->prorated_salary  = $proratedSalary;
        $d->present_days     = $presentDays;
        $d->leave_days       = $leaveDays;
        $d->absent_days      = $absentDays;
        $d->leave_deduction  = $leaveDeduction;
        $d->absent_deduction = $absentDeduction;
        $d->total_deduction  = $totalDeduction;
        $d->suggested_net    = $netSalary;
        $d->is_prorated      = $effectiveDays < $daysInMonth;
    }

    $totalSuggested = $drivers->sum('suggested_net');

     $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    return view('Manager.salary_dispatch', compact(
        'drivers',
        'selMonth',
        'selYear',
        'daysInMonth',
        'countUpTo',
        'isCurrentMonth',
        'currencySymbol',
        'currencyCode',
        'paidLeaveDays',
        'totalSuggested'
    ));
}

 
// ─────────────────────────────────────────────────────────
//  salaryDispatchDriverModal
//  Returns JSON with full driver details + attendance +
//  leave breakdown for the given month. Used by modal.
// ─────────────────────────────────────────────────────────
public function salaryDispatchDriverModal(Request $request, $id)
{
    $manager_id = $this->getCompanyId();

    $selMonth = (int) ($request->month ?? now()->month);
    $selYear  = (int) ($request->year ?? now()->year);

    $monthStart  = \Carbon\Carbon::create($selYear, $selMonth, 1)->startOfDay();
    $monthEnd    = \Carbon\Carbon::create($selYear, $selMonth, 1)->endOfMonth()->endOfDay();
    $daysInMonth = $monthStart->daysInMonth;
    $nowCarbon   = \Carbon\Carbon::now();

    $isCurrentMonth = ($selYear == $nowCarbon->year && $selMonth == $nowCarbon->month);

    $countUpTo = $isCurrentMonth
        ? $nowCarbon->copy()->subDay()->format('Y-m-d')
        : $monthEnd->format('Y-m-d');

    $driver = User::where('id', $id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        abort(404);
    }

    $salary = DB::table('salaries')
        ->where('user_id', $id)
        ->where('company_id', $manager_id)
        ->where('status', 'ACTIVE')
        ->first();

    if (!$salary) {
        abort(404);
    }

    $settings      = DB::table('company_settings')->where('company_id', $manager_id)->first();
    $paidLeaveDays = $settings->paid_leave_days ?? 0;

    // IMPORTANT: use date_of_join, not created_at
    $joined = $driver->date_of_join
        ? \Carbon\Carbon::parse($driver->date_of_join)->startOfDay()
        : \Carbon\Carbon::parse($driver->created_at)->startOfDay();

    $effectiveStart  = $joined->gt($monthStart) ? $joined->toDateString() : $monthStart->toDateString();
    $effectiveStartC = \Carbon\Carbon::parse($effectiveStart);
    $countUpToC      = \Carbon\Carbon::parse($countUpTo);

    // If joined after count-up-to date, no working days
    if ($joined->gt($countUpToC)) {
        $effectiveDays = 0;
    } else {
        $effectiveDays = $effectiveStartC->diffInDays($countUpToC) + 1;
    }

    $perDay         = round($salary->monthly_salary / $daysInMonth, 2);
    $proratedSalary = round($perDay * $effectiveDays, 2);

    $attendanceRecords = DB::table('attendance')
        ->where('user_id', $id)
        ->whereDate('date', '>=', $effectiveStart)
        ->whereDate('date', '<=', $countUpTo)
        ->orderBy('date')
        ->get();

    $attendanceDates = $attendanceRecords->pluck('date')
        ->map(fn($x) => \Carbon\Carbon::parse($x)->toDateString())
        ->unique()
        ->toArray();

    $presentDays = count($attendanceDates);

    $totalMinutes = 0;
    foreach ($attendanceRecords as $att) {
        if ($att->clock_in_time && $att->clock_out_time) {
            $in  = \Carbon\Carbon::parse($att->clock_in_time);
            $out = \Carbon\Carbon::parse($att->clock_out_time);
            if ($out->gt($in)) {
                $totalMinutes += $in->diffInMinutes($out);
            }
        }
    }

    $leaveRecords = DB::table('leaves')
        ->join('leave_types', 'leave_types.id', '=', 'leaves.leave_type_id')
        ->where('leaves.user_id', $id)
        ->where('leaves.status', 'APPROVED')
        ->whereMonth('leaves.from_date', $selMonth)
        ->whereYear('leaves.from_date', $selYear)
        ->select('leaves.*', 'leave_types.name as leave_type_name')
        ->get();

    $leaveDays = (float) $leaveRecords->sum('no_of_days');

    $leaveDateSet = collect();
    foreach ($leaveRecords as $lr) {
        if ((int) $lr->type === 3) {
            $leaveDateSet->push(\Carbon\Carbon::parse($lr->from_date)->toDateString());
        } else {
            foreach (\Carbon\CarbonPeriod::create($lr->from_date, $lr->to_date) as $day) {
                $leaveDateSet->push($day->toDateString());
            }
        }
    }

    $plannerRecord = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $selMonth)
        ->where('year', $selYear)
        ->first();

    $plannerHolidays = collect();
    if ($plannerRecord && $plannerRecord->leave_dates) {
        $decoded = json_decode($plannerRecord->leave_dates, true);
        if (is_array($decoded)) {
            $plannerHolidays = collect($decoded);
        }
    }

    $absentDays = 0;
    $absentDates = [];
    $cur = $effectiveStartC->copy();

    while ($cur->lte($countUpToC)) {
        $ds = $cur->toDateString();
        if (
            !in_array($ds, $attendanceDates) &&
            !$leaveDateSet->contains($ds) &&
            !$plannerHolidays->contains($ds)
        ) {
            $absentDays++;
            $absentDates[] = $ds;
        }
        $cur->addDay();
    }

    $deductibleLeave = max(0, $leaveDays - $paidLeaveDays);
    $paidLeavesUsed  = min($leaveDays, $paidLeaveDays);
    $leaveDeduction  = round($perDay * $deductibleLeave, 2);
    $absentDeduction = round($perDay * $absentDays, 2);
    $totalDeduction  = round($leaveDeduction + $absentDeduction, 2);
    $suggestedNet    = max(0, round($proratedSalary - $totalDeduction, 2));

    $totalCommission = DB::table('commissions')
        ->where('driver_id', $id)
        ->where('company_id', $manager_id)
        ->whereMonth('commission_date', $selMonth)
        ->whereYear('commission_date', $selYear)
        ->sum('amount');

    $finalTotal = round($suggestedNet + $totalCommission, 2);

    return response()->json([
        'driver' => [
            'id'             => $driver->id,
            'name'           => $driver->name,
            'mobile'         => $driver->mobile,
            'email'          => $driver->email,
            'bank_name'      => $driver->bank_name,
            'account_number' => $driver->account_number,
            'branch_name'    => $driver->branch_name,
            'joined_at'      => $driver->date_of_join
                ? \Carbon\Carbon::parse($driver->date_of_join)->format('d M Y')
                : '—',
            'profile_image'  => $driver->profile_image,
        ],
        'salary' => [
            'monthly'        => $salary->monthly_salary,
            'per_day'        => $perDay,
            'prorated'       => $proratedSalary,
            'effective_days' => $effectiveDays,
            'days_in_month'  => $daysInMonth,
            'effective_from' => \Carbon\Carbon::parse($effectiveStart)->format('d M Y'),
            'count_up_to'    => \Carbon\Carbon::parse($countUpTo)->format('d M Y'),
        ],
        'attendance' => [
            'present_days'   => $presentDays,
            'total_hours'    => floor($totalMinutes / 60),
            'total_minutes'  => $totalMinutes % 60,
            'records'        => $attendanceRecords->map(fn($a) => [
                'date'      => \Carbon\Carbon::parse($a->date)->format('d M'),
                'clock_in'  => $a->clock_in_time ? \Carbon\Carbon::parse($a->clock_in_time)->format('h:i A') : '—',
                'clock_out' => $a->clock_out_time ? \Carbon\Carbon::parse($a->clock_out_time)->format('h:i A') : '—',
            ]),
        ],
        'leaves' => [
            'total_days' => $leaveDays,
            'paid_used'  => $paidLeavesUsed,
            'deductible' => $deductibleLeave,
            'records'    => $leaveRecords->map(fn($l) => [
                'type_name' => $l->leave_type_name ?? 'Leave',
                'from'      => \Carbon\Carbon::parse($l->from_date)->format('d M'),
                'to'        => \Carbon\Carbon::parse($l->to_date)->format('d M'),
                'days'      => $l->no_of_days,
            ]),
        ],
        'commission' => [
            'total' => $totalCommission
        ],
        'deductions' => [
            'leave'       => $leaveDeduction,
            'absent'      => $absentDeduction,
            'absent_days' => $absentDays,
            'total'       => $totalDeduction,
        ],
        'suggested_net'   => $suggestedNet,
        'final_total'     => $finalTotal,
        'paid_leave_days' => $paidLeaveDays,
        'month'           => $selMonth,
        'year'            => $selYear,
    ]);
}
 
// ─────────────────────────────────────────────────────────
//  salaryDispatchSend
//  Stores payout + generates PDF slip
// ─────────────────────────────────────────────────────────
public function salaryDispatchSend(Request $request)
{
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'user_id'      => 'required|exists:users,id',
        'month'        => 'required|integer|between:1,12',
        'year'         => 'required|integer|min:2024',
        'final_salary' => 'required|numeric|min:0',
        'note'         => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ], 422);
    }

    $selMonth = (int) $request->month;
    $selYear  = (int) $request->year;

    // Prevent duplicate payout
    $existing = DB::table('payouts')
        ->where('company_id', $manager_id)
        ->where('user_id', $request->user_id)
        ->where('month', $selMonth)
        ->where('year', $selYear)
        ->first();

    if ($existing) {
        return response()->json([
            'success' => false,
            'message' => 'Payout already sent for this employee this month.'
        ], 409);
    }

    $driver = User::where('id', $request->user_id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        return response()->json([
            'success' => false,
            'message' => 'Driver not found.'
        ], 404);
    }

    $salary = DB::table('salaries')
        ->where('user_id', $request->user_id)
        ->where('company_id', $manager_id)
        ->where('status', 'ACTIVE')
        ->first();

    if (!$salary) {
        return response()->json([
            'success' => false,
            'message' => 'No active salary record found.'
        ], 404);
    }

    // Period
    $monthStart     = \Carbon\Carbon::create($selYear, $selMonth, 1)->startOfDay();
    $monthEnd       = \Carbon\Carbon::create($selYear, $selMonth, 1)->endOfMonth()->endOfDay();
    $daysInMonth    = $monthStart->daysInMonth;
    $nowCarbon      = \Carbon\Carbon::now();
    $isCurrentMonth = ($selYear == $nowCarbon->year && $selMonth == $nowCarbon->month);

    $countUpTo = $isCurrentMonth
        ? $nowCarbon->copy()->subDay()->format('Y-m-d')
        : $monthEnd->format('Y-m-d');

    // IMPORTANT: use date_of_join, not created_at
    $joined = $driver->date_of_join
        ? \Carbon\Carbon::parse($driver->date_of_join)->startOfDay()
        : \Carbon\Carbon::parse($driver->created_at)->startOfDay();

    $effectiveStart  = $joined->gt($monthStart) ? $joined->toDateString() : $monthStart->toDateString();
    $effectiveStartC = \Carbon\Carbon::parse($effectiveStart);
    $countUpToC      = \Carbon\Carbon::parse($countUpTo);

    if ($joined->gt($countUpToC)) {
        $effectiveDays = 0;
    } else {
        $effectiveDays = $effectiveStartC->diffInDays($countUpToC) + 1;
    }

    $perDay         = round($salary->monthly_salary / $daysInMonth, 2);
    $proratedSalary = round($perDay * $effectiveDays, 2);
    $netSalary      = (float) $request->final_salary;
    $monthLabel     = \Carbon\Carbon::create($selYear, $selMonth)->format('F Y');

    // Leaves
    $leaveRecords = DB::table('leaves')
        ->where('user_id', $request->user_id)
        ->where('status', 'APPROVED')
        ->whereMonth('from_date', $selMonth)
        ->whereYear('from_date', $selYear)
        ->get();

    $leaveDays    = (float) $leaveRecords->sum('no_of_days');
    $leaveDateSet = collect();

    foreach ($leaveRecords as $lr) {
        if ((int) $lr->type === 3) {
            $leaveDateSet->push(\Carbon\Carbon::parse($lr->from_date)->toDateString());
        } else {
            foreach (\Carbon\CarbonPeriod::create($lr->from_date, $lr->to_date) as $day) {
                $leaveDateSet->push($day->toDateString());
            }
        }
    }

    // Commission
    $totalCommission = DB::table('commissions')
        ->where('driver_id', $request->user_id)
        ->where('company_id', $manager_id)
        ->whereMonth('commission_date', $selMonth)
        ->whereYear('commission_date', $selYear)
        ->sum('amount');

    $totalCommission = round((float) $totalCommission, 2);

    // Planner holidays
    $plannerRecord = DB::table('leave_planner')
        ->where('company_id', $manager_id)
        ->where('month', $selMonth)
        ->where('year', $selYear)
        ->first();

    $plannerHolidays = collect();
    if ($plannerRecord && $plannerRecord->leave_dates) {
        $decoded = json_decode($plannerRecord->leave_dates, true);
        if (is_array($decoded)) {
            $plannerHolidays = collect($decoded);
        }
    }

    // Attendance
    $attendanceDates = DB::table('attendance')
        ->where('user_id', $request->user_id)
        ->whereDate('date', '>=', $effectiveStart)
        ->whereDate('date', '<=', $countUpTo)
        ->pluck('date')
        ->map(fn($x) => \Carbon\Carbon::parse($x)->toDateString())
        ->unique()
        ->toArray();

    $presentDays = count($attendanceDates);

    // Absent days
    $absentDays = 0;
    $cur = $effectiveStartC->copy();

    while ($cur->lte($countUpToC)) {
        $ds = $cur->toDateString();

        if (
            !in_array($ds, $attendanceDates) &&
            !$leaveDateSet->contains($ds) &&
            !$plannerHolidays->contains($ds) &&
            !$cur->isWeekend()
        ) {
            $absentDays++;
        }

        $cur->addDay();
    }

    // Deductions
    $leaveDeduction  = round($perDay * $leaveDays, 2);
    $absentDeduction = round($perDay * $absentDays, 2);
    $totalDeduction  = round($leaveDeduction + $absentDeduction, 2);

    DB::beginTransaction();

    try {
        // Save payout record WITHOUT pdf/doc_path
        DB::table('payouts')->insert([
            'company_id'       => $manager_id,
            'user_id'          => $request->user_id,
            'salary_id'        => $salary->id,
            'month'            => $selMonth,
            'year'             => $selYear,
            'basic_salary'     => $salary->monthly_salary,
            'per_day_salary'   => $perDay,
            'leave_deduction'  => $leaveDeduction,
            'absent_deduction' => $absentDeduction,
            'commission'       => $totalCommission,
            'total_deduction'  => $totalDeduction,
            'net_salary'       => $netSalary,
            'status'           => 'PENDING',
            'note'             => $request->note,
            'doc_path'         => null,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // Insert notification only
        DB::table('notifications')->insert([
            'user_id'    => $driver->id,
            'company_id' => $manager_id,
            'user_type'  => 'DRIVER',
            'title'      => 'Salary Dispatched',
            'message'    => $request->note,
            'type'       => 'SALARY_DISPATCHED',
            'is_read'    => 0,
            'is_delete'  => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::commit();

        // Push Notification
CommonController::createNotificationActions(
    $driver->id,
    'Salary Dispatched',
    $request->note,
    $request->user_id,
    31
);

        return response()->json([
            'success' => true,
            'message' => "Salary notification sent for {$driver->name} — " . number_format($netSalary, 2) . " for {$monthLabel}.",
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}


public function hrDriverCreate()
{
    $manager_id = $this->getCompanyId();

    $company = User::where('id', $manager_id)->first();

    $countries = DB::table('countries')
        ->where('status', 'ACTIVE')
        ->orderBy('position', 'asc')
        ->orderBy('name', 'asc')
        ->get();

    $companyCountry = DB::table('countries')
        ->where('id', $company->mobile_country_id ?? null)
        ->first();

    $driverTypes = DB::table('driver_type')
        ->where('status', 'ACTIVE')
        ->orderBy('id', 'ASC')
        ->get();

    return view('Manager.driver_create', compact(
        'countries',
        'driverTypes',
        'companyCountry'
    ));
}

public function hrDriverStore(Request $request)
{
    try {
        $mobileCountry = null;
        $emergencyCountry = null;

        if ($request->filled('mobile_country_id')) {
            $mobileCountry = DB::table('countries')
                ->where('id', $request->mobile_country_id)
                ->where('status', 'ACTIVE')
                ->first();
        }

        if ($request->filled('emergency_country_id')) {
            $emergencyCountry = DB::table('countries')
                ->where('id', $request->emergency_country_id)
                ->where('status', 'ACTIVE')
                ->first();
        }

        $mobileRules = ['required', 'numeric', 'unique:users,mobile'];
        $emergencyRules = ['nullable', 'numeric', 'different:mobile'];

        if ($mobileCountry && !empty($mobileCountry->min_digit) && !empty($mobileCountry->max_digit)) {
            if ((int)$mobileCountry->min_digit === (int)$mobileCountry->max_digit) {
                $mobileRules[] = 'digits:' . (int)$mobileCountry->min_digit;
            } else {
                $mobileRules[] = 'digits_between:' . (int)$mobileCountry->min_digit . ',' . (int)$mobileCountry->max_digit;
            }
        } else {
            $mobileRules[] = 'digits_between:8,15';
        }

        if ($emergencyCountry && !empty($emergencyCountry->min_digit) && !empty($emergencyCountry->max_digit)) {
            if ((int)$emergencyCountry->min_digit === (int)$emergencyCountry->max_digit) {
                $emergencyRules[] = 'digits:' . (int)$emergencyCountry->min_digit;
            } else {
                $emergencyRules[] = 'digits_between:' . (int)$emergencyCountry->min_digit . ',' . (int)$emergencyCountry->max_digit;
            }
        } else {
            $emergencyRules[] = 'digits_between:8,15';
        }

        $validator = Validator::make($request->all(), [
            'name'                 => 'required|string|max:255',
            'email'                => 'required|email|unique:users,email',
            'mobile_country_id'    => 'required|exists:countries,id',
            'driver_type_id' => 'required|exists:driver_type,id',
            'mobile'               => $mobileRules,
            'password'             => 'required|min:6',
            'confirm_password'     => 'required|same:password',
            'basic_salary'              => 'nullable|numeric|min:0',
            'commission_effective_from' => 'nullable|numeric|min:0',

            'dob'                  => 'nullable|date',
            'blood_group'          => 'nullable|string|max:10',
            'relation'             => 'nullable|string|max:255',
            'relation_name'        => 'nullable|string|max:255',
            'identity_number'      => 'nullable|string|max:255',
            'emergency_country_id' => 'nullable|exists:countries,id',
            'contact_mobile'       => $emergencyRules,
            'date_of_join'         => 'nullable|date',

            'location'             => 'nullable|string|max:255',
            'bank_name'            => 'nullable|string|max:255',
            'account_number'       => 'nullable|string|max:255',
            'branch_name'          => 'nullable|string|max:255',

            'profile_image'        => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'government_id'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'passport'             => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'legal_doc'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'offer_letter' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'mobile_country_id.required' => 'Please select mobile country.',
            'mobile_country_id.exists'   => 'Selected mobile country is invalid.',
            'mobile.required'            => 'Mobile number is required.',
            'mobile.numeric'             => 'Mobile number must contain only digits.',
            'mobile.unique'              => 'This mobile number already exists.',

            'emergency_country_id.exists' => 'Selected emergency country is invalid.',
            'contact_mobile.numeric'      => 'Emergency contact number must contain only digits.',
            'contact_mobile.different'    => 'Emergency contact number must be different from mobile number.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $companyId = auth()->user()->company_id;

        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $uploadPath = public_path('uploads/users/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $file = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);

            $profileImagePath = $filename;
        }

        $driver = User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'mobile_country_id'    => $request->mobile_country_id,
            'mobile'               => $request->mobile,
            'password'             => Hash::make($request->password),

            'address'              => $request->location ?? null,
            'company_id'           => $companyId,

            'bank_name'            => $request->bank_name ?? null,
            'account_number'       => $request->account_number ?? null,
            'branch_name'          => $request->branch_name ?? null,
            'dob'                  => $request->dob ?? null,
            'driver_type_id' => $request->driver_type_id,
            'blood_group'          => $request->blood_group ?? null,
            'relation'             => $request->relation ?? null,
            'relation_name'        => $request->relation_name ?? null,
            'identity_number'      => $request->identity_number ?? null,
            'emergency_country_id' => $request->emergency_country_id ?? null,
            'contact_mobile'       => $request->contact_mobile ?? null,
            'date_of_join'         => $request->date_of_join ?? null,

            'user_type'            => 'DRIVER',
            'status'               => 'ACTIVE',
            'admin_approval'       => 'Approved',
            'profile_image'        => $profileImagePath,

            'accept_terms_privacy' => 0,
            'step'                 => 0,
        ]);

        $gov_doc = null;
        $passport = null;
        $legal_doc = null;
        $offer_letter = null;

        $docPath = public_path('uploads/documents/');
        if (!file_exists($docPath)) {
            mkdir($docPath, 0777, true);
        }

        if ($request->hasFile('government_id')) {
            $file = $request->file('government_id');
            $gov_doc = time() . '_gov.' . $file->getClientOriginalExtension();
            $file->move($docPath, $gov_doc);
        }

        if ($request->hasFile('passport')) {
            $file = $request->file('passport');
            $passport = time() . '_passport.' . $file->getClientOriginalExtension();
            $file->move($docPath, $passport);
        }

        if ($request->hasFile('legal_doc')) {
            $file = $request->file('legal_doc');
            $legal_doc = time().'_legal.'.$file->getClientOriginalExtension();
            $file->move($docPath, $legal_doc);
        }

        if ($request->hasFile('offer_letter')) {
            $file = $request->file('offer_letter');
            $offer_letter = time().'_offer.'.$file->getClientOriginalExtension();
            $file->move($docPath, $offer_letter);
        }

       if ($gov_doc || $passport || $legal_doc || $offer_letter) {
            DB::table('business_documents')->updateOrInsert(
                ['user_id' => $driver->id],
                [
                    'goverment_proof'          => $gov_doc,
                    'passport_proof'           => $passport,

                    'legal_doc'               => $legal_doc,
                    'offer_letter'            => $offer_letter,

                    'goverment_proof_approval' => 'APPROVED',
                    'passport_proof_approval'  => 'APPROVED',

                    'legal_doc_approval'      => 'APPROVED',
                    'offer_letter_approval'   => 'APPROVED',

                    'created_at'               => now(),
                    'updated_at'               => now(),
                ]
            );
        }

        $id = $driver->id;
        $updatedDriver = User::find($id);

        $document = DB::table('business_documents')
            ->where('user_id', $id)
            ->first();

        $updatedDriver->step = (
            filled($updatedDriver->name) &&
            filled($updatedDriver->email) &&
            filled($updatedDriver->mobile_country_id) &&
            filled($updatedDriver->mobile) &&
            filled($updatedDriver->address) &&
            filled($updatedDriver->bank_name) &&
            filled($updatedDriver->account_number) &&
            filled($updatedDriver->branch_name) &&
            filled($updatedDriver->dob) &&
            filled($updatedDriver->blood_group) &&
            filled($updatedDriver->relation) &&
            filled($updatedDriver->relation_name) &&
            filled($updatedDriver->identity_number) &&
            filled($updatedDriver->emergency_country_id) &&
            filled($updatedDriver->contact_mobile) &&
            filled($updatedDriver->date_of_join) &&
            filled(data_get($document, 'goverment_proof')) &&
            filled(data_get($document, 'passport_proof')) &&
            filled(data_get($document, 'legal_doc')) &&
            filled(data_get($document, 'offer_letter'))
        ) ? 1 : 0;

        $updatedDriver->save();


        if (!empty($request->basic_salary) || !empty($request->commission_effective_from)) {

                DB::table('salaries')->insert([
                    'company_id'                 => $companyId,
                    'user_id'                    => $driver->id,
                    'user_type'                  => 'DRIVER',
                    'monthly_salary'             => $request->basic_salary ?? 0,
                    'commission_effective_from'  => $request->commission_effective_from ?? 0,
                    'effective_from'             => now()->startOfMonth()->format('Y-m-d'),
                    'status'                     => 'ACTIVE',
                    'created_at'                 => now(),
                    'updated_at'                 => now(),
                ]);
            }

        return redirect()->route('manager.approved_driver_list')
            ->with('success', 'Driver created successfully.');
    } catch (\Throwable $th) {
        return redirect()->back()
            ->with('error', $th->getMessage())
            ->withInput();
    }
}

public function companyTerms()
{
    $terms = DB::table('company_policies')
        ->where('type', 'COMPANY_TERMS')
        ->value('message');

    return view('Manager.company_terms', compact('terms'));
}



public function commissionList(Request $request)
{
    $manager_id = $this->getCompanyId();

    // ✅ Get company currency from manager/company record
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('admin_approval', 'Approved')
        ->where('status', 'ACTIVE')
        ->where('flag', 0)
        ->orderBy('name', 'asc')
        ->get();

    $query = DB::table('commissions as c')
        ->join('users as u', 'u.id', '=', 'c.driver_id')
        ->where('c.company_id', $manager_id)
        ->where('u.company_id', $manager_id)
        ->where('u.flag', 0)
        ->select(
            'c.*',
            'u.name as driver_name',
            'u.profile_image',
            'u.mobile as driver_mobile'
        );

    if ($request->filled('driver_id')) {
        $query->where('c.driver_id', $request->driver_id);
    }

    // Month dropdown filter
    if ($request->filled('month')) {
        $query->whereRaw("DATE_FORMAT(c.commission_date, '%Y-%m') = ?", [$request->month]);
    }

    // From date filter
    if ($request->filled('from_date')) {
        $query->whereDate('c.commission_date', '>=', $request->from_date);
    }

    // To date filter
    if ($request->filled('to_date')) {
        $query->whereDate('c.end_date', '<=', $request->to_date);
    }

    $commissions = $query
        ->orderBy('c.created_at', 'desc')
        ->orderBy('c.id', 'desc')
        ->get();

    $totalAmount = $commissions->sum('amount');
    $totalCount  = $commissions->count();

    $months = DB::table('commissions')
        ->where('company_id', $manager_id)
        ->selectRaw("DATE_FORMAT(commission_date, '%Y-%m') as month_value")
        ->distinct()
        ->orderBy('month_value', 'desc')
        ->pluck('month_value');

    // ✅ Currency fallback
    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    return view('Manager.commission_list', compact(
        'commissions',
        'drivers',
        'totalAmount',
        'totalCount',
        'months',
        'currencySymbol',
        'currencyCode'
    ));
}

public function storeCommission(Request $request)
{
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'driver_id'       => 'required|exists:users,id',
        'commission_date' => 'required|date',
        'end_date'        => 'required|date|after_or_equal:commission_date',
        'amount'          => 'required|numeric|min:0.01',
        'notes'           => 'nullable|string|max:500',
    ], [
        'driver_id.required'       => 'Please select a driver.',
        'driver_id.exists'         => 'Selected driver does not exist.',
        'commission_date.required' => 'Please select from date.',
        'commission_date.date'     => 'From date must be a valid date.',
        'end_date.required'        => 'Please select to date.',
        'end_date.date'            => 'To date must be a valid date.',
        'end_date.after_or_equal'  => 'To date must be greater than or equal to from date.',
        'amount.required'          => 'Please enter amount.',
        'amount.numeric'           => 'Amount must be numeric.',
        'amount.min'               => 'Amount must be greater than 0.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'addCommission')
            ->withInput();
    }

    $driver = User::where('id', $request->driver_id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        return redirect()->back()
            ->withErrors([
                'driver_id' => 'Invalid driver selected for this company.'
            ], 'addCommission')
            ->withInput();
    }

    try {
        DB::table('commissions')->insert([
            'driver_id'       => $request->driver_id,
            'company_id'      => $manager_id,
            'commission_date' => $request->commission_date,
            'end_date'        => $request->end_date,
            'amount'          => $request->amount,
            'notes'           => $request->notes ?: null,
            'created_by'      => auth()->id(),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()->route('commission.list')->with('success', 'Commission added successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to add commission. ' . $e->getMessage());
    }
}

public function updateCommission(Request $request, $id)
{
    $manager_id = $this->getCompanyId();

    $commission = DB::table('commissions')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$commission) {
        return redirect()->route('commission.list')->with('error', 'Commission not found.');
    }

    $validator = Validator::make($request->all(), [
        'driver_id'       => 'required|exists:users,id',
        'commission_date' => 'required|date',
        'amount'          => 'required|numeric|min:0.01',
        'notes'           => 'nullable|string|max:500',
    ], [
        'driver_id.required'       => 'Please select a driver.',
        'commission_date.required' => 'Please select commission date.',
        'amount.required'          => 'Please enter amount.',
        'amount.min'               => 'Amount must be greater than 0.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'editCommission_' . $id)
            ->withInput();
    }

    $driver = User::where('id', $request->driver_id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        return redirect()->back()
            ->withErrors([
                'driver_id' => 'Invalid driver selected for this company.'
            ], 'editCommission_' . $id)
            ->withInput();
    }

    try {
        DB::table('commissions')
            ->where('id', $id)
            ->where('company_id', $manager_id)
            ->update([
                'driver_id'       => $request->driver_id,
                'commission_date' => $request->commission_date,
                'amount'          => $request->amount,
                'notes'           => $request->notes ?: null,
                'updated_at'      => now(),
            ]);

        return redirect()->route('commission.list')->with('success', 'Commission updated successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to update commission. ' . $e->getMessage());
    }
}

public function deleteCommission($id)
{
    $manager_id = $this->getCompanyId();

    $commission = DB::table('commissions')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$commission) {
        return redirect()->route('commission.list')->with('error', 'Commission not found.');
    }

    try {
        DB::table('commissions')
            ->where('id', $id)
            ->where('company_id', $manager_id)
            ->delete();

        return redirect()->route('commission.list')->with('success', 'Commission deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to delete commission. ' . $e->getMessage());
    }
}




public function getNotifications(Request $request)
{
    try {
        $user = Auth::user();

        $limit  = (int) $request->get('limit', 10);
        $offset = (int) $request->get('offset', 0);

        $query = DB::table('notifications')
            ->where('company_id', $user->id)
            ->where('user_type', 'ADMIN')
            ->where('is_delete', 0)
            ->orderBy('created_at', 'desc');

        $total = (clone $query)->count();

        $notifications = $query
            ->skip($offset)
            ->take($limit)
            ->get()
            ->map(function ($n) {
                return [
                    'id'         => $n->id,
                    'title'      => $n->title,
                    'message'    => $n->message,
                    'type'       => $n->type,
                    'created_at' => \Carbon\Carbon::parse($n->created_at)->format('d M Y · h:i A'),
                ];
            });

        return response()->json([
            'status'        => 1,
            'message'       => 'Notifications fetched successfully',
            'data'          => $notifications,
            'total'         => $total,
            'offset'        => $offset,
            'limit'         => $limit,
            'has_more'      => ($offset + $limit) < $total,
            'unread_count'  => DB::table('notifications')
                                ->where('company_id', $user->id)
                                ->where('user_type', 'ADMIN')
                                ->where('is_delete', 0)
                                ->count(),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 0,
            'message' => 'Failed to fetch notifications',
            'error'   => $e->getMessage()
        ], 500);
    }
}

public function deleteNotification(Request $request)
{
    try {
        $request->validate([
            'id' => 'required|integer|exists:notifications,id'
        ]);

        $user = Auth::user();

        $notification = DB::table('notifications')
            ->where('id', $request->id)
            ->where('company_id', $user->id)
            ->where('is_delete', 0)
            ->first();

        if (!$notification) {
            return response()->json([
                'status'  => 0,
                'message' => 'Notification not found'
            ], 404);
        }

        DB::table('notifications')
            ->where('id', $request->id)
            ->update([
                'is_delete'  => 1,
                'updated_at' => now()
            ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Notification deleted successfully'
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status'  => 0,
            'message' => $e->validator->errors()->first()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 0,
            'message' => 'Delete failed',
            'error'   => $e->getMessage()
        ], 500);
    }
}

public function notificationCount()
{
    try {
        $user = Auth::user();

        $count = DB::table('notifications')
            ->where('company_id', $user->id)
            ->where('user_type', 'ADMIN')
            ->where('is_delete', 0)
            ->count();

        return response()->json([
            'status' => 1,
            'count'  => $count
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 0,
            'message' => 'Failed to fetch count',
            'error'   => $e->getMessage()
        ], 500);
    }
}



 public function salaryInvoiceList(\Illuminate\Http\Request $request)
{
    $manager_id = $this->getCompanyId();

    $company = \DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $query = \DB::table('payouts as p')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->where('p.company_id', $manager_id)
        ->whereNull('p.doc_path')
        ->select(
            'p.*',
            'u.name as driver_name',
            'u.user_type'
        );

    if ($request->filled('month')) {
        $query->where('p.month', $request->month);
    }

    if ($request->filled('year')) {
        $query->where('p.year', $request->year);
    }

    if ($request->filled('status')) {
        $query->where('p.status', $request->status);
    }

    $payouts = $query->orderByDesc('p.id')->get();

    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    return view('Manager.salary_invoice_list', compact(
        'payouts',
        'currencySymbol',
        'currencyCode'
    ));
}
    public function salaryInvoiceEdit(int $id)
    {
        $data = $this->buildInvoiceData($id);
        return view('Manager.salary_invoice_edit', $data);
    }

    private function buildInvoiceData(int $payoutId): array
{
    $manager_id = $this->getCompanyId();

    $payout = \DB::table('payouts')
        ->where('id', $payoutId)
        ->where('company_id', $manager_id)
        ->first();

       

    if (!$payout) {
        abort(404, 'Payout not found.');
    }

    $selMonth = (int) $payout->month;
    $selYear  = (int) $payout->year;

    $driver = \App\Models\User::where('id', $payout->user_id)
        ->where('company_id', $manager_id)
        ->firstOrFail();

    $company = \App\Models\User::findOrFail($manager_id);

    $settings    = \DB::table('company_settings')->where('company_id', $manager_id)->first();
    $companyLogo = null;

    if ($settings && $settings->company_logo) {
        $logoPath = public_path($settings->company_logo);
        if (file_exists($logoPath)) {
            $ext         = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
            $mime        = $ext === 'png' ? 'image/png' : 'image/jpeg';
            $companyLogo = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
    }

    $monthStart  = \Carbon\Carbon::create($selYear, $selMonth, 1)->startOfDay();
    $monthEnd    = \Carbon\Carbon::create($selYear, $selMonth, 1)->endOfMonth()->endOfDay();
    $daysInMonth = $monthStart->daysInMonth;
    $monthLabel  = \Carbon\Carbon::create($selYear, $selMonth, 1)->format('F Y');

    $nowCarbon      = \Carbon\Carbon::now();
    $isCurrentMonth = ($selYear == $nowCarbon->year && $selMonth == $nowCarbon->month);

    $countUpTo = $isCurrentMonth
        ? $nowCarbon->copy()->subDay()->format('Y-m-d')
        : $monthEnd->format('Y-m-d');

    $joined = !empty($driver->date_of_join)
        ? \Carbon\Carbon::parse($driver->date_of_join)->startOfDay()
        : \Carbon\Carbon::parse($driver->created_at)->startOfDay();

    $effectiveStart  = $joined->gt($monthStart) ? $joined->toDateString() : $monthStart->toDateString();
    $effectiveStartC = \Carbon\Carbon::parse($effectiveStart);
    $countUpToC      = \Carbon\Carbon::parse($countUpTo);

    $effectiveDays = $joined->gt($countUpToC)
        ? 0
        : ($effectiveStartC->diffInDays($countUpToC) + 1);

    $isProrated     = $effectiveDays < $daysInMonth;
    $perDay         = round(($payout->basic_salary ?? 0) / max($daysInMonth, 1), 2);
    $proratedSalary = round($perDay * $effectiveDays, 2);
    $netBasic       = max(0, round($proratedSalary - ($payout->total_deduction ?? 0), 2));

    $salary = \DB::table('salaries')
        ->where('user_id', $payout->user_id)
        ->where('company_id', $manager_id)
        ->where('status', 'ACTIVE')
        ->orderByDesc('id')
        ->first();

    $commissionEffectiveFrom = $salary ? (float) $salary->commission_effective_from : 0.00;

    $commission      = (float) ($payout->commission ?? 0);
    $totalCommission = (float) ($payout->commission ?? 0);
    $bonus           = (float) ($payout->bonus ?? 0);

    $overtimeHours     = \Schema::hasColumn('payouts', 'overtime_hours') ? (float) ($payout->overtime_hours ?? 0) : 0;
    $overtimePay       = \Schema::hasColumn('payouts', 'overtime_pay') ? (float) ($payout->overtime_pay ?? 0) : 0;
    $totalCashReceived = \Schema::hasColumn('payouts', 'cash_received') ? (float) ($payout->cash_received ?? 0) : 0;

    $bonusType  = \Schema::hasColumn('payouts', 'bonus_type') ? ($payout->bonus_type ?? '') : '';
    $bonusNotes = \Schema::hasColumn('payouts', 'bonus_notes') ? ($payout->bonus_notes ?? '') : '';
    $paymentMode = \Schema::hasColumn('payouts', 'payment_mode') ? ($payout->payment_mode ?? 'Bank Transfer') : 'Bank Transfer';

    $currency = 'S$';

    return compact(
        'payout',
        'driver',
        'company',
        'companyLogo',
        'settings',
        'selMonth',
        'selYear',
        'monthLabel',
        'daysInMonth',
        'effectiveStart',
        'countUpTo',
        'effectiveDays',
        'isProrated',
        'proratedSalary',
        'perDay',
        'netBasic',
        'commissionEffectiveFrom',
        'commission',
        'totalCommission',
        'bonus',
        'bonusType',
        'bonusNotes',
        'paymentMode',
        'overtimeHours',
        'overtimePay',
        'totalCashReceived',
        'currency'
    );
}

public function salaryInvoiceGenerate(\Illuminate\Http\Request $request, int $id)
{
    $manager_id = $this->getCompanyId();

    $validated = $request->validate([
        'basic_salary'              => 'required|numeric|min:0',
        'commission_amount'         => 'nullable|numeric|min:0',
        'commission_effective_from' => 'nullable|numeric|min:0',
        'overtime_hours'            => 'nullable|numeric|min:0',
        'overtime_pay'              => 'nullable|numeric|min:0',
        'bonus_type'                => 'nullable|string|max:100',
        'bonus_notes'               => 'nullable|string|max:255',
        'bonus_amount'              => 'nullable|numeric|min:0',
        'cash_received'             => 'nullable|numeric|min:0',
        'net_salary'                => 'required|numeric|min:0',
        'payment_mode'              => 'nullable|string|max:50',
        'period_from'               => 'nullable|date',
        'period_to'                 => 'nullable|date|after_or_equal:period_from',
        'note'                      => 'nullable|string|max:2000',
        'show_bonus'                => 'nullable|in:0,1',
    'paid_at' => 'required|date',
], [
    'paid_at.required' => 'Date of payment is missing.',
    'paid_at.date'     => 'Please select a valid date of payment.',
]);

    $payout = \DB::table('payouts')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$payout) {
        return redirect()->back()->with('error', 'Payout not found.');
    }

    $commissionAmount = (float) ($validated['commission_amount'] ?? 0);

    $bonusAmount = ((int) ($validated['show_bonus'] ?? 1) === 1)
        ? (float) ($validated['bonus_amount'] ?? 0)
        : 0.00;

    $overtimeHours = (float) ($validated['overtime_hours'] ?? 0);
    $overtimePay   = (float) ($validated['overtime_pay'] ?? 0);
    $cashReceived  = (float) ($validated['cash_received'] ?? 0);

    $updateData = [
        'basic_salary' => (float) $validated['basic_salary'],
        'commission'   => $commissionAmount,
        'bonus'        => $bonusAmount,
        'note'         => $validated['note'] ?? null,
        'updated_at'   => now(),
    ];

    if (\Schema::hasColumn('payouts', 'overtime_hours')) {
        $updateData['overtime_hours'] = $overtimeHours;
    }

    if (\Schema::hasColumn('payouts', 'overtime_pay')) {
        $updateData['overtime_pay'] = $overtimePay;
    }

    if (\Schema::hasColumn('payouts', 'cash_received')) {
        $updateData['cash_received'] = $cashReceived;
    }

    if (\Schema::hasColumn('payouts', 'bonus_type')) {
        $updateData['bonus_type'] = $validated['bonus_type'] ?? null;
    }

    if (\Schema::hasColumn('payouts', 'bonus_notes')) {
        $updateData['bonus_notes'] = $validated['bonus_notes'] ?? null;
    }

    if (\Schema::hasColumn('payouts', 'payment_mode')) {
        $updateData['payment_mode'] = $validated['payment_mode'] ?? null;
    }

    if (!empty($validated['paid_at'])) {
        $updateData['paid_at'] = $validated['paid_at'];
        $updateData['status']  = 'PAID';
    }

    \DB::table('payouts')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->update($updateData);

    $data = $this->buildInvoiceData($id);

    $data['commission']        = $commissionAmount;
    $data['totalCommission']   = $commissionAmount;
    $data['bonus']             = $bonusAmount;
    $data['bonusType']         = $validated['bonus_type'] ?? '';
    $data['bonusNotes']        = $validated['bonus_notes'] ?? '';
    $data['overtimeHours']     = $overtimeHours;
    $data['overtimePay']       = $overtimePay;
    $data['totalCashReceived'] = $cashReceived;
    $data['paymentMode']       = $validated['payment_mode'] ?? 'Bank Transfer';
    $data['showBonus']         = (int) ($validated['show_bonus'] ?? 1);

    if (!empty($validated['period_from'])) {
        $data['effectiveStart'] = $validated['period_from'];
    }

    if (!empty($validated['period_to'])) {
        $data['countUpTo'] = $validated['period_to'];
    }

    $html = view('Manager.salary_dispatch_invoice', $data)->render();

    $options = new \Dompdf\Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');
    $options->set('chroot', public_path());

    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $driverName = $data['driver']->name ?? $data['driver']->full_name ?? ('driver_' . $data['driver']->id);
    $driverSlug = \Illuminate\Support\Str::slug($driverName);
    $filename   = "salary_slip_{$driverSlug}_{$data['selMonth']}_{$data['selYear']}.pdf";
    $docFolder  = public_path('uploads/salary_slips');

    if (!file_exists($docFolder)) {
        mkdir($docFolder, 0777, true);
    }

    file_put_contents($docFolder . '/' . $filename, $dompdf->output());

    $relativePath = 'uploads/salary_slips/' . $filename;

    \DB::table('payouts')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->update([
            'doc_path'   => $relativePath,
            'updated_at' => now(),
        ]);

    return redirect()
        ->route('manager.salary_dispatch_invoice_list')
        ->with('success', "Invoice generated successfully for {$driverName} — {$data['monthLabel']}.");
}


public function petrolExpenseList(Request $request)
{
    $manager_id = $this->getCompanyId();

    // Get company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('admin_approval', 'Approved')
        ->where('status', 'ACTIVE')
        ->where('flag', 0)
        ->orderBy('name', 'asc')
        ->get();

    $query = DB::table('petrol_expense as pe')
        ->join('users as u', 'u.id', '=', 'pe.driver_id')
        ->where('pe.company_id', $manager_id)
        ->where('u.company_id', $manager_id)
        ->where('u.flag', 0)
        ->select(
            'pe.*',
            'u.name as driver_name',
            'u.profile_image',
            'u.mobile as driver_mobile'
        );

    if ($request->filled('driver_id')) {
        $query->where('pe.driver_id', $request->driver_id);
    }

    // Month filter
    if ($request->filled('month')) {
        $query->whereRaw("DATE_FORMAT(pe.from_date, '%Y-%m') = ?", [$request->month]);
    }

    // From date filter
    if ($request->filled('from_date')) {
        $query->whereDate('pe.from_date', '>=', $request->from_date);
    }

    // To date filter
    if ($request->filled('to_date')) {
        $query->whereDate('pe.to_date', '<=', $request->to_date);
    }

    $expenses = $query
        ->orderBy('pe.created_at', 'desc')
        ->orderBy('pe.id', 'desc')
        ->get();

    $totalAmount = $expenses->sum('amount');
    $totalCount  = $expenses->count();

    $months = DB::table('petrol_expense')
        ->where('company_id', $manager_id)
        ->selectRaw("DATE_FORMAT(from_date, '%Y-%m') as month_value")
        ->distinct()
        ->orderBy('month_value', 'desc')
        ->pluck('month_value');

    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code)   ? $company->currency_code   : 'INR';

    return view('Manager.petrol_expense', compact(
        'expenses',
        'drivers',
        'totalAmount',
        'totalCount',
        'months',
        'currencySymbol',
        'currencyCode'
    ));
}


public function storePetrolExpense(Request $request)
{
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'driver_id' => 'required|exists:users,id',
        'from_date' => 'required|date',
        'to_date'   => 'required|date|after_or_equal:from_date',
        'amount'    => 'required|numeric|min:0.01',
        'notes'     => 'nullable|string|max:500',
    ], [
        'driver_id.required' => 'Please select a driver.',
        'driver_id.exists'   => 'Selected driver does not exist.',
        'from_date.required' => 'Please select from date.',
        'from_date.date'     => 'From date must be a valid date.',
        'to_date.required'   => 'Please select to date.',
        'to_date.date'       => 'To date must be a valid date.',
        'to_date.after_or_equal' => 'To date must be greater than or equal to from date.',
        'amount.required'    => 'Please enter amount.',
        'amount.numeric'     => 'Amount must be numeric.',
        'amount.min'         => 'Amount must be greater than 0.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'addPetrol')
            ->withInput();
    }

    // Verify driver belongs to this company
    $driver = User::where('id', $request->driver_id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        return redirect()->back()
            ->withErrors(['driver_id' => 'Invalid driver selected for this company.'], 'addPetrol')
            ->withInput();
    }

    try {
        DB::table('petrol_expense')->insert([
            'driver_id'  => $request->driver_id,
            'company_id' => $manager_id,
            'from_date'  => $request->from_date,
            'to_date'    => $request->to_date,
            'amount'     => $request->amount,
            'notes'      => $request->notes ?: null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    // ✅ Currency fallback
    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';


      
        // $message = 'Hey! Your April petrol bill (' . $currencySymbol . ' ' .
        //     number_format($request->amount, 2) .
        //     ') is due.';
        $monthName = \Carbon\Carbon::parse($request->from_date)->format('F');

$message = 'Hey! Your ' . $monthName . ' petrol expense (' . $currencySymbol . ' ' .
    number_format($request->amount, 2) .
    ') has been added.';

        DB::table('notifications')->insert([
            'user_id'    => $driver->id,
            'company_id' => $manager_id,
            'user_type'  => 'DRIVER',
            'title'      => 'Petrol Expense',
            'message'    => $message,
            'type'       => 'PETROL_EXPENSE',
            'is_read'    => 0,
            'is_delete'  => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Push Notification
CommonController::createNotificationActions(
    $driver->id,
    'Petrol Expense',
    $message,
    $request->driver_id,
    32
);

        return redirect()->route('petrol_expense.list')
            ->with('success', 'Petrol expense added successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to add petrol expense. ' . $e->getMessage());
    }
}

/**
 * Delete Petrol Expense
 * Route: DELETE /petrol-expense/{id}/delete
 * Name: petrol_expense.delete
 */
public function deletePetrolExpense($id)
{
    $manager_id = $this->getCompanyId();

    $expense = DB::table('petrol_expense')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$expense) {
        return redirect()->route('petrol_expense.list')
            ->with('error', 'Petrol expense not found.');
    }

    try {
        DB::table('petrol_expense')->where('id', $id)->delete();

        return redirect()->route('petrol_expense.list')
            ->with('success', 'Petrol expense deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->route('petrol_expense.list')
            ->with('error', 'Failed to delete petrol expense. ' . $e->getMessage());
    }
}



public function driverJobList(Request $request)
{
    $manager_id = $this->getCompanyId();

    // Company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select('u.id', 'u.company_currency', 'c.code as currency_code', 'c.symbol as currency_symbol')
        ->first();

    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code)   ? $company->currency_code   : 'INR';

    // Active drivers for this company
    $drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('admin_approval', 'Approved')
        ->where('status', 'ACTIVE')
        ->where('flag', 0)
        ->orderBy('name', 'asc')
        ->get();

    // Base query
    $query = DB::table('driver_jobs as dj')
        ->join('users as u', 'u.id', '=', 'dj.driver_id')
        ->where('dj.company_id', $manager_id)
        ->where('u.company_id', $manager_id)
        ->where('u.flag', 0)
        ->select(
            'dj.*',
            'u.name as driver_name',
            'u.profile_image',
            'u.mobile as driver_mobile'
        );

    // Filters
    if ($request->filled('driver_id')) {
        $query->where('dj.driver_id', $request->driver_id);
    }
    if ($request->filled('from_date')) {
        $query->whereDate('dj.from_date', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('dj.to_date', '<=', $request->to_date);
    }
    if ($request->filled('status')) {
        if ($request->status === 'completed') {
            $query->whereNotNull('dj.job_completed')->where('dj.job_completed', '>', 0);
        } elseif ($request->status === 'pending') {
            $query->where(function ($q) {
                $q->whereNull('dj.job_completed')->orWhere('dj.job_completed', 0);
            });
        }
    }

    $jobs = $query->orderBy('dj.created_at', 'desc')->orderBy('dj.id', 'desc')->get();

    $totalJobs      = $jobs->count();
    $totalAssigned  = $jobs->sum('job_assign');
    $totalCompleted = $jobs->sum('job_completed');

    return view('Manager.driver_jobs', compact(
        'jobs',
        'drivers',
        'totalJobs',
        'totalAssigned',
        'totalCompleted',
        'currencySymbol',
        'currencyCode'
    ));
}

public function storeDriverJob(Request $request)
{
    $manager_id = $this->getCompanyId();

    $validator = Validator::make($request->all(), [
        'driver_id'    => 'required|exists:users,id',
        'from_date'    => 'required|date',
        'to_date'      => 'required|date|after_or_equal:from_date',
        'job_assign'   => 'required|integer|min:1',
    ], [
        'driver_id.required'   => 'Please select a driver.',
        'driver_id.exists'     => 'Selected driver does not exist.',
        'from_date.required'   => 'Please select from date.',
        'from_date.date'       => 'From date must be a valid date.',
        'to_date.required'     => 'Please select to date.',
        'to_date.date'         => 'To date must be a valid date.',
        'to_date.after_or_equal' => 'To date must be on or after from date.',
        'job_assign.required'  => 'Please enter number of jobs assigned.',
        'job_assign.integer'   => 'Jobs assigned must be a whole number.',
        'job_assign.min'       => 'Jobs assigned must be at least 1.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator, 'addJob')
            ->withInput();
    }

    // Verify driver belongs to this company
    $driver = User::where('id', $request->driver_id)
        ->where('company_id', $manager_id)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->first();

    if (!$driver) {
        return redirect()->back()
            ->withErrors(['driver_id' => 'Invalid driver selected for this company.'], 'addJob')
            ->withInput();
    }

    try {
        DB::table('driver_jobs')->insert([
            'driver_id'     => $request->driver_id,
            'company_id'    => $manager_id,
            'from_date'     => $request->from_date,
            'to_date'       => $request->to_date,
            'job_assign'    => $request->job_assign,
            'job_completed' => 0,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('driver_jobs.list')
            ->with('success', 'Driver job assigned successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to assign job. ' . $e->getMessage());
    }
}

public function deleteDriverJob($id)
{
    $manager_id = $this->getCompanyId();

    $job = DB::table('driver_jobs')
        ->where('id', $id)
        ->where('company_id', $manager_id)
        ->first();

    if (!$job) {
        return redirect()->route('driver_jobs.list')
            ->with('error', 'Job record not found.');
    }

    try {
        DB::table('driver_jobs')->where('id', $id)->delete();

        return redirect()->route('driver_jobs.list')
            ->with('success', 'Job record deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->route('driver_jobs.list')
            ->with('error', 'Failed to delete job record. ' . $e->getMessage());
    }
}


public function jobHistoryList(Request $request)
{
    $manager_id = $this->getCompanyId();

    // Company currency
    $company = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $manager_id)
        ->select(
            'u.id',
            'u.company_currency',
            'c.code as currency_code',
            'c.symbol as currency_symbol'
        )
        ->first();

    $currencySymbol = !empty($company->currency_symbol) ? $company->currency_symbol : '₹';
    $currencyCode   = !empty($company->currency_code) ? $company->currency_code : 'INR';

    // Active drivers
    $drivers = User::where('user_type', 'DRIVER')
        ->where('company_id', $manager_id)
        ->where('admin_approval', 'Approved')
        ->where('status', 'ACTIVE')
        ->where('flag', 0)
        ->orderBy('name', 'asc')
        ->get();

    // Base list query
    $query = DB::table('attendance_sessions as s')
        ->join('attendance as a', 'a.id', '=', 's.attendance_id')
        ->join('users as u', 'u.id', '=', 's.user_id')
        ->where('u.company_id', $manager_id)
        ->where('u.user_type', 'DRIVER')
        ->where('u.flag', 0)
        ->where('s.status', 'CLOSED');

    // Summary query
    $aggregateQuery = DB::table('attendance_sessions as s')
        ->join('attendance as a', 'a.id', '=', 's.attendance_id')
        ->join('users as u', 'u.id', '=', 's.user_id')
        ->where('u.company_id', $manager_id)
        ->where('u.user_type', 'DRIVER')
        ->where('u.flag', 0)
        ->where('s.status', 'CLOSED');

    // Filters
    if ($request->filled('driver_id')) {
        $query->where('s.user_id', $request->driver_id);
        $aggregateQuery->where('s.user_id', $request->driver_id);
    }

    if ($request->filled('start_date')) {
        $query->whereDate('s.date', '>=', $request->start_date);
        $aggregateQuery->whereDate('s.date', '>=', $request->start_date);
    }

    if ($request->filled('end_date')) {
        $query->whereDate('s.date', '<=', $request->end_date);
        $aggregateQuery->whereDate('s.date', '<=', $request->end_date);
    }

    if ($request->filled('status')) {
        $query->where('s.status', strtoupper($request->status));
        $aggregateQuery->where('s.status', strtoupper($request->status));
    }

    // Summary totals
    $aggregates = $aggregateQuery
        ->selectRaw('
            COUNT(s.id) as total_records,
            COALESCE(SUM(s.job_completed), 0) as total_jobs_completed,
            COALESCE(SUM(s.worked_minutes), 0) as total_worked_minutes,
            COALESCE(SUM(s.cash_collect), 0) as total_cash_collect
        ')
        ->first();

    $totalRecords        = $aggregates->total_records ?? 0;
    $totalJobsCompleted  = $aggregates->total_jobs_completed ?? 0;
    $totalWorkedMinutes  = $aggregates->total_worked_minutes ?? 0;
    $totalCashCollect    = $aggregates->total_cash_collect ?? 0;

    // Paginated sessions
    $sessions = $query
        ->select(
            's.id',
            's.attendance_id',
            's.user_id',
            's.date',
            's.clock_in_time',
            's.clock_out_time',
            's.clock_out_day',
            's.clock_in_location',
            's.clock_out_location',
            's.worked_minutes',
            's.cash_collect',
            's.cash_wallet',
            's.job_completed',
            's.status',
            's.created_at',
            'u.name as driver_name',
            'u.mobile as driver_mobile',
            'u.profile_image'
        )
        ->orderBy('s.date', 'desc')
        ->orderBy('s.id', 'desc')
        ->paginate(25)
        ->withQueryString();

    return view('Manager.job_history', compact(
        'sessions',
        'drivers',
        'totalRecords',
        'totalJobsCompleted',
        'totalWorkedMinutes',
        'totalCashCollect',
        'currencySymbol',
        'currencyCode'
    ));
}

    
}
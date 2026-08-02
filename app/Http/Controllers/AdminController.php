<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Validation\Rule;


class AdminController extends Controller
{
    // =========================================================
    //  AUTH
    // =========================================================

    public function showLogin()
    {
        if (Auth::check() && Auth::user()->user_type === 'ADMIN') {
            return redirect()->route('admin.dashboard');
        }
        return view('Admin.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)
            ->where('user_type', 'ADMIN')
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No admin account found with this email.'
            ])->withInput();
        }

        if ($user->status === 'INACTIVE') {
            return back()->withErrors([
                'email' => 'Your account is inactive.'
            ])->withInput();
        }

        if ($user->flag == 1) {
            return back()->withErrors([
                'email' => 'This account has been deleted.'
            ])->withInput();
        }

        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            Auth::user()->update(['last_login_date' => now()]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'password' => 'Incorrect password.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')
            ->with('success', 'Logged out successfully.');
    }

    // =========================================================
    //  DASHBOARD
    // =========================================================

    // public function dashboard()
    // {
    //     $totalCompanies    = User::where('user_type', 'MANAGER')->where('flag', 0)->count();
    //     $activeCompanies   = User::where('user_type', 'MANAGER')->where('flag', 0)->where('status', 'ACTIVE')->count();
    //     $inactiveCompanies = User::where('user_type', 'MANAGER')->where('flag', 0)->where('status', 'INACTIVE')->count();
    //     $pendingCompanies  = User::where('user_type', 'MANAGER')->where('flag', 0)->where('admin_approval', 'Pending')->count();
    //     $approvedCompanies = User::where('user_type', 'MANAGER')->where('flag', 0)->where('admin_approval', 'Approved')->count();
    //     $totalDrivers      = User::where('user_type', 'DRIVER')->where('flag', 0)->count();
    //     $activeDrivers     = User::where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'ACTIVE')->count();
    //     $inactiveDrivers   = User::where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'INACTIVE')->count();

    //     $recentCompanies = User::where('user_type', 'MANAGER')
    //         ->where('flag', 0)
    //         ->orderBy('created_at', 'desc')
    //         ->limit(5)
    //         ->get();

    //     return view('Admin.dashboard', compact(
    //         'totalCompanies', 'activeCompanies', 'inactiveCompanies',
    //         'pendingCompanies', 'approvedCompanies',
    //         'totalDrivers', 'activeDrivers', 'inactiveDrivers',
    //         'recentCompanies'
    //     ));
    // }

    public function dashboard()
{
    // ── Companies ────────────────────────────────────────────
    $totalCompanies    = DB::table('users')->where('user_type', 'MANAGER')->where('flag', 0)->count();
    $activeCompanies   = DB::table('users')->where('user_type', 'MANAGER')->where('flag', 0)->where('status', 'ACTIVE')->count();
    $inactiveCompanies = DB::table('users')->where('user_type', 'MANAGER')->where('flag', 0)->where('status', 'INACTIVE')->count();
    $pendingCompanies  = DB::table('users')->where('user_type', 'MANAGER')->where('flag', 0)->where('admin_approval', 'Pending')->count();
    $approvedCompanies = DB::table('users')->where('user_type', 'MANAGER')->where('flag', 0)->where('admin_approval', 'Approved')->count();
 
    // ── Drivers ──────────────────────────────────────────────
    $totalDrivers    = DB::table('users')->where('user_type', 'DRIVER')->where('flag', 0)->count();
    $activeDrivers   = DB::table('users')->where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'ACTIVE')->count();
    $inactiveDrivers = DB::table('users')->where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'INACTIVE')->count();
 
    // ── Recent Companies (latest 5) ──────────────────────────
    $recentCompanies = DB::table('users')
        ->where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
 
    // ── Emergencies ──────────────────────────────────────────
    $openEmergencies       = DB::table('emergencies')->where('status', 'OPEN')->count();
    $inProgressEmergencies = DB::table('emergencies')->whereIn('status', ['IN_PROGRESS', 'IN PROGRESS', 'PROGRESS'])->count();
    $closedEmergencies     = DB::table('emergencies')->where('status', 'CLOSED')->count();
 
    $recentEmergencies = DB::table('emergencies')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
 
    // ── Tickets ──────────────────────────────────────────────
    $openTickets       = DB::table('tickets')->where('status', 'OPEN')->count();
    $inProgressTickets = DB::table('tickets')->whereIn('status', ['IN_PROGRESS', 'IN PROGRESS', 'PROGRESS'])->count();
    $closedTickets     = DB::table('tickets')->where('status', 'CLOSED')->count();
 
    $recentTickets = DB::table('tickets')
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
 
    return view('Admin.dashboard', compact(
        // companies
        'totalCompanies', 'activeCompanies', 'inactiveCompanies',
        'pendingCompanies', 'approvedCompanies',
        // drivers
        'totalDrivers', 'activeDrivers', 'inactiveDrivers',
        // recent companies
        'recentCompanies',
        // emergencies
        'openEmergencies', 'inProgressEmergencies', 'closedEmergencies',
        'recentEmergencies',
        // tickets
        'openTickets', 'inProgressTickets', 'closedTickets',
        'recentTickets'
    ));
}

    // =========================================================
    //  COMPANIES
    // =========================================================

    public function companiesList()
{
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->where('admin_approval', 'Approved')
        ->orderBy('created_at', 'desc')
        ->get();

    $totalCompanies    = $companies->count();
    $activeCompanies   = $companies->where('status', 'ACTIVE')->count();
    $inactiveCompanies = $companies->where('status', 'INACTIVE')->count();
    $pendingCompanies  = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->where('admin_approval', 'Pending')
        ->count();

    return view('Admin.companies_list', compact(
        'companies',
        'totalCompanies',
        'activeCompanies',
        'inactiveCompanies',
        'pendingCompanies'
    ));
}

    public function companyDetail($id)
    {
        $company = User::where('id', $id)
            ->where('user_type', 'MANAGER')
            ->where('flag', 0)
            ->firstOrFail();

        $totalDrivers    = User::where('company_id', $id)->where('user_type', 'DRIVER')->where('flag', 0)->count();
        $activeDrivers   = User::where('company_id', $id)->where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'ACTIVE')->count();
        $inactiveDrivers = User::where('company_id', $id)->where('user_type', 'DRIVER')->where('flag', 0)->where('status', 'INACTIVE')->count();
        $pendingDrivers  = User::where('company_id', $id)->where('user_type', 'DRIVER')->where('flag', 0)->where('admin_approval', 'Pending')->count();
        $totalVehicles   = DB::table('company_vehicles')->where('company_id', $id)->count();
        $totalEmergencies= DB::table('emergencies')->where('company_id', $id)->count();
        $totalTickets    = DB::table('tickets')->where('company_id', $id)->count();
        $totalPaid       = DB::table('payouts')->where('company_id', $id)->where('status', 'PAID')->sum('net_salary');

        $drivers = User::where('company_id', $id)
            ->where('user_type', 'DRIVER')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.company_detail', compact(
            'company', 'totalDrivers', 'activeDrivers',
            'inactiveDrivers', 'pendingDrivers',
            'totalVehicles', 'totalEmergencies',
            'totalTickets', 'totalPaid', 'drivers'
        ));
    }

    public function companyToggle($id)
    {
        $company   = User::where('id', $id)->where('user_type', 'MANAGER')->firstOrFail();
        $newStatus = $company->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
        $company->update(['status' => $newStatus]);
        return redirect()->back()
            ->with('success', "Company {$company->name} is now {$newStatus}.");
    }

    // =========================================================
    //  ATTENDANCE REPORT
    // =========================================================

    // public function attendanceReport(Request $request)
    // {
    //     $companies = User::where('user_type', 'MANAGER')
    //         ->where('flag', 0)
    //         ->orderBy('name')
    //         ->get(['id', 'name']);

    //     $today     = now()->toDateString();
    //     $companyId = $request->company_id;
    //     $driverId  = $request->driver_id;
    //     $fromDate  = $request->from_date ?? $today;
    //     $toDate    = $request->to_date   ?? $today;

    //     // Date validation
    //     if ($fromDate && $toDate && $toDate < $fromDate) {
    //         return redirect()->back()->withInput()
    //             ->with('error', 'To date cannot be earlier than From date.');
    //     }

    //     $query = DB::table('attendance')
    //         ->join('users', 'users.id', '=', 'attendance.user_id')
    //         ->where('users.user_type', 'DRIVER')
    //         ->where('users.flag', 0)
    //         ->whereDate('attendance.date', '>=', $fromDate)
    //         ->whereDate('attendance.date', '<=', $toDate)
    //         ->select(
    //             'attendance.*',
    //             'users.name as driver_name',
    //             'users.mobile',
    //             'users.company_id',
    //             'users.profile_image'
    //         );

    //     if ($companyId) {
    //         $query->where('users.company_id', $companyId);
    //     }

    //     if ($driverId) {
    //         $query->where('attendance.user_id', $driverId);
    //     }

    //     $attendance = $query->orderBy('attendance.date', 'desc')
    //         ->orderBy('attendance.clock_in_time', 'desc')
    //         ->get();

    //     // Drivers for selected company
    //     $drivers = collect();
    //     if ($companyId) {
    //         $drivers = User::where('company_id', $companyId)
    //             ->where('user_type', 'DRIVER')
    //             ->where('flag', 0)
    //             ->orderBy('name')
    //             ->get(['id', 'name']);
    //     }

    //     return view('Admin.attendance_report', compact(
    //         'companies', 'attendance', 'drivers',
    //         'companyId', 'driverId', 'fromDate', 'toDate'
    //     ));
    // }
    public function attendanceReport(Request $request)
    {
        $companies = User::where('user_type', 'MANAGER')
            ->where('flag', 0)
            ->orderBy('name')
            ->get(['id', 'name']);

        $today     = now()->toDateString();
        $companyId = $request->company_id;
        $driverId  = $request->driver_id;
        $fromDate  = $request->from_date ?? $today;
        $toDate    = $request->to_date ?? $today;

        if ($fromDate && $toDate && $toDate < $fromDate) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'To date cannot be earlier than From date.');
        }

        $query = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.user_type', 'DRIVER')
            ->where('users.flag', 0)
            ->whereDate('attendance.date', '>=', $fromDate)
            ->whereDate('attendance.date', '<=', $toDate)
            ->select(
                'attendance.*',
                'users.name as driver_name',
                'users.mobile',
                'users.company_id',
                'users.profile_image'
            );

        if (!empty($companyId)) {
            $query->where('users.company_id', $companyId);
        }

        if (!empty($driverId)) {
            $query->where('attendance.user_id', $driverId);
        }

        $attendance = $query
            ->orderBy('attendance.date', 'desc')
            ->orderBy('attendance.clock_in_time', 'desc')
            ->get();

        foreach ($attendance as $rec) {
            $sessions = DB::table('attendance_sessions')
                ->where('attendance_id', $rec->id)
                ->orderBy('clock_in_time', 'asc')
                ->get();

            $rec->sessions       = $sessions;
            $rec->session_count  = $sessions->count();

            $latest = $sessions->last();
            $rec->currently_in = $latest && is_null($latest->clock_out_time);
        }

        $drivers = collect();

        if (!empty($companyId)) {
            $drivers = User::where('company_id', $companyId)
                ->where('user_type', 'DRIVER')
                ->where('flag', 0)
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        return view('Admin.attendance_report', compact(
            'companies',
            'attendance',
            'drivers',
            'companyId',
            'driverId',
            'fromDate',
            'toDate'
        ));
    }

    public function getDriversByCompany(Request $request)
    {
        $drivers = User::where('company_id', $request->company_id)
            ->where('user_type', 'DRIVER')
            ->where('flag', 0)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($drivers);
    }

    // =========================================================
    //  REPORTS
    // =========================================================

    public function reports(Request $request)
    {
        $companies = User::where('user_type', 'MANAGER')
            ->where('flag', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'status', 'admin_approval', 'created_at']);

        return view('Admin.reports', compact('companies'));
    }

    public function reportData(Request $request)
    {
        $companyId = $request->company_id;
        $period    = $request->period ?? 'this_month';
        $fromDate  = $request->from_date;
        $toDate    = $request->to_date;

        $now = \Carbon\Carbon::now();
        switch ($period) {
            case 'this_month':
                $from = $now->copy()->startOfMonth()->toDateString();
                $to   = $now->copy()->endOfMonth()->toDateString();
                break;
            case 'last_month':
                $from = $now->copy()->subMonth()->startOfMonth()->toDateString();
                $to   = $now->copy()->subMonth()->endOfMonth()->toDateString();
                break;
            case 'last_3_months':
                $from = $now->copy()->subMonths(3)->startOfMonth()->toDateString();
                $to   = $now->copy()->endOfMonth()->toDateString();
                break;
            case 'this_year':
                $from = $now->copy()->startOfYear()->toDateString();
                $to   = $now->copy()->endOfYear()->toDateString();
                break;
            case 'custom':
                $from = $fromDate;
                $to   = $toDate;
                break;
            default:
                $from = $now->copy()->startOfMonth()->toDateString();
                $to   = $now->copy()->endOfMonth()->toDateString();
        }

        $company = User::find($companyId);
        if (!$company) return response()->json(['error' => 'Company not found'], 404);

        $driversQuery    = User::where('company_id', $companyId)->where('user_type', 'DRIVER')->where('flag', 0);
        $totalDrivers    = $driversQuery->count();
        $activeDrivers   = (clone $driversQuery)->where('status', 'ACTIVE')->count();
        $inactiveDrivers = (clone $driversQuery)->where('status', 'INACTIVE')->count();
        $pendingDrivers  = (clone $driversQuery)->where('admin_approval', 'Pending')->count();

        $attendanceBase = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.company_id', $companyId)
            ->where('users.flag', 0)
            ->whereDate('attendance.date', '>=', $from)
            ->whereDate('attendance.date', '<=', $to);

        $totalAttendance = $attendanceBase->count();

        $dailyAttendance = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('users.company_id', $companyId)
            ->where('users.flag', 0)
            ->whereDate('attendance.date', '>=', $from)
            ->whereDate('attendance.date', '<=', $to)
            ->select(DB::raw('DATE(attendance.date) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('attendance.date')
            ->orderBy('attendance.date')
            ->get();

        $leaveBase      = DB::table('leaves')
            ->join('users', 'users.id', '=', 'leaves.user_id')
            ->where('users.company_id', $companyId)
            ->where('users.flag', 0)
            ->whereDate('leaves.from_date', '>=', $from)
            ->whereDate('leaves.from_date', '<=', $to);

        $totalLeaves    = $leaveBase->count();
        $approvedLeaves = (clone $leaveBase)->where('leaves.status', 'APPROVED')->count();
        $pendingLeaves  = (clone $leaveBase)->where('leaves.status', 'PENDING')->count();
        $rejectedLeaves = (clone $leaveBase)->where('leaves.status', 'REJECTED')->count();

        $payoutBase   = DB::table('payouts')->where('company_id', $companyId)
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        $totalPaid    = (clone $payoutBase)->where('status', 'PAID')->sum('net_salary');
        $totalPending = (clone $payoutBase)->where('status', 'PENDING')->sum('net_salary');
        $payoutCount  = $payoutBase->count();

        $salaryChart = DB::table('payouts')
            ->where('company_id', $companyId)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(net_salary) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();

        $driverVehicles  = DB::table('vehicle_data')
            ->join('users', 'users.id', '=', 'vehicle_data.user_id')
            ->where('users.company_id', $companyId)
            ->whereDate('vehicle_data.created_at', '>=', $from)
            ->whereDate('vehicle_data.created_at', '<=', $to)
            ->count();

        $companyVehicles = DB::table('company_vehicles')
            ->where('company_id', $companyId)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $emergencyBase     = DB::table('emergencies')->where('company_id', $companyId)
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        $totalEmergencies  = $emergencyBase->count();
        $openEmergencies   = (clone $emergencyBase)->where('status', 'OPEN')->count();
        $closedEmergencies = (clone $emergencyBase)->where('status', 'CLOSED')->count();

        $ticketBase    = DB::table('tickets')->where('company_id', $companyId)
            ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
        $totalTickets  = $ticketBase->count();
        $openTickets   = (clone $ticketBase)->where('status', 'OPEN')->count();
        $closedTickets = (clone $ticketBase)->where('status', 'CLOSED')->count();

        $recentDrivers = User::where('company_id', $companyId)
            ->where('user_type', 'DRIVER')
            ->where('flag', 0)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get(['id', 'name', 'mobile', 'status', 'admin_approval', 'created_at']);

        return response()->json([
            'company'       => $company,
            'period_label'  => "$from to $to",
            'drivers'       => compact('totalDrivers', 'activeDrivers', 'inactiveDrivers', 'pendingDrivers'),
            'attendance'    => compact('totalAttendance', 'dailyAttendance'),
            'leaves'        => compact('totalLeaves', 'approvedLeaves', 'pendingLeaves', 'rejectedLeaves'),
            'salary'        => compact('totalPaid', 'totalPending', 'payoutCount', 'salaryChart'),
            'vehicles'      => compact('driverVehicles', 'companyVehicles'),
            'emergencies'   => compact('totalEmergencies', 'openEmergencies', 'closedEmergencies'),
            'tickets'       => compact('totalTickets', 'openTickets', 'closedTickets'),
            'recentDrivers' => $recentDrivers,
        ]);
    }

    public function driversList(Request $request)
{
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);

    $companyId = $request->company_id;
    $status    = $request->status;
    $fromDate  = $request->from_date;
    $toDate    = $request->to_date;

    $query = User::where('user_type', 'DRIVER')
        ->where('flag', 0);

    if ($companyId) {
        $query->where('company_id', $companyId);
    }

    if ($status) {
        $query->where('status', $status);
    }

    if ($fromDate) {
        $query->whereDate('created_at', '>=', $fromDate);
    }

    if ($toDate) {
        $query->whereDate('created_at', '<=', $toDate);
    }

    $drivers = $query->orderBy('created_at', 'desc')->get();

    $totalDrivers    = $drivers->count();
    $activeDrivers   = $drivers->where('status', 'ACTIVE')->count();
    $inactiveDrivers = $drivers->where('status', 'INACTIVE')->count();
    $pendingDrivers  = $drivers->where('admin_approval', 'Pending')->count();

    return view('Admin.drivers_list', compact(
        'companies', 'drivers',
        'totalDrivers', 'activeDrivers',
        'inactiveDrivers', 'pendingDrivers',
        'companyId', 'status', 'fromDate', 'toDate'
    ));
}


public function expenseCategory()
{
    $categories = DB::table('expense_categories')
        ->orderBy('id', 'desc')
        ->get();

    return view('Admin.expense_list', compact('categories'));
}
public function storeExpenseCategory(Request $request)
{
    try {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        DB::table('expense_categories')->insert([
            'name'       => $request->name,
            'status'     => 'ACTIVE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Category Added Successfully');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}


public function updateExpenseCategory(Request $request, $id)
{
    try {
        $request->validate([
            'name'   => 'required|max:255',
            'status' => 'required'
        ]);

        DB::table('expense_categories')
            ->where('id', $id)
            ->update([
                'name'       => $request->name,
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Category Updated Successfully');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function deleteExpenseCategory($id)
{
    try {
        DB::table('expense_categories')
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Category Deleted Successfully');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function expenseList(Request $request)
{
    // Companies from users table
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name', 'status', 'admin_approval', 'created_at']);

    // Categories
    $categories = DB::table('expense_categories')
        ->where('status', 'ACTIVE')
        ->get();

        $query = DB::table('expenses as e')
    ->join('users as u', 'u.id', '=', 'e.company_id')
    ->join('expense_categories as ec', 'ec.id', '=', 'e.category_id')
    ->select('e.*', 'u.name as company_name', 'ec.name as category_name');

if ($request->from_date) {
    $query->whereDate('e.expense_date', '>=', $request->from_date);
}

if ($request->to_date) {
    $query->whereDate('e.expense_date', '<=', $request->to_date);
}

if ($request->company_id) {
    $query->where('e.company_id', $request->company_id);
}

if ($request->category_id) {
    $query->where('e.category_id', $request->category_id);
}

$expenses = $query->orderBy('e.id', 'desc')->get();

    // Expenses (FIXED JOIN)
    $expenses = DB::table('expenses as e')
        ->join('users as u', 'u.id', '=', 'e.company_id') // ✅ FIX HERE
        ->join('expense_categories as ec', 'ec.id', '=', 'e.category_id')
        ->select(
            'e.*',
            'u.name as company_name', // ✅ FIX HERE
            'ec.name as category_name'
        )
        ->orderBy('e.id', 'desc')
        ->get();

    return view('Admin.expense', compact('companies', 'categories', 'expenses'));
}

public function storeExpense(Request $request)
{
    try {
        $request->validate([
            'company_id'  => 'required',
            'category_id' => 'required',
            'amount'      => 'required|numeric'
        ]);

        DB::table('expenses')->insert([
            'company_id'   => $request->company_id,
            'category_id'  => $request->category_id,
            'amount'       => $request->amount,
            'expense_date' => now(),
            'notes'        => $request->notes,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return back()->with('success', 'Expense Added');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function updateExpense(Request $request, $id)
{
    try {
        $request->validate([
            'company_id'  => 'required',
            'category_id' => 'required',
            'amount'      => 'required|numeric'
        ]);

        DB::table('expenses')
            ->where('id', $id)
            ->update([
                'company_id'   => $request->company_id,
                'category_id'  => $request->category_id,
                'amount'       => $request->amount,
                'notes'        => $request->notes,
                'updated_at'   => now(),
            ]);

        return back()->with('success', 'Expense Updated Successfully');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function deleteExpense($id)
{
    try {
        DB::table('expenses')
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Expense Deleted Successfully');

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

public function adminLogout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login')
        ->with('success', 'Admin logged out successfully');
}

public function complaints(Request $request)
{
    $complaintTypes = DB::table('complaint_type')->where('status', 'ACTIVE')->get();

    $typeId   = $request->get('complaint_type_id');
    $fromDate = $request->get('from_date', now()->toDateString());
    $toDate   = $request->get('to_date',   now()->toDateString());

    $query = DB::table('complaints')
        ->leftJoin('complaint_type', 'complaints.complaint_id', '=', 'complaint_type.id')
        ->leftJoin('users', 'complaints.user_id', '=', 'users.id')
        ->select(
            'complaints.id',
            'complaints.user_id',
            'complaints.complaint_id',
            'complaints.description',
            'complaints.created_at',
            'complaint_type.name as complaint_type_name',
            'users.name as user_name'
        );

    if ($typeId) {
        $query->where('complaints.complaint_id', $typeId);
    }

    if ($fromDate) {
        $query->whereDate('complaints.created_at', '>=', $fromDate);
    }

    if ($toDate) {
        $query->whereDate('complaints.created_at', '<=', $toDate);
    }

    $complaints = $query->orderBy('complaints.created_at', 'desc')->get();

    return view('Admin.Complaints', compact(
        'complaints', 'complaintTypes', 'typeId', 'fromDate', 'toDate'
    ));
}

public function deleteComplaint($id)
{
    DB::table('complaints')->where('id', $id)->delete();
    return redirect()->route('admin.complaints')->with('success', 'Complaint deleted successfully.');
}


// ====================================================================
//  REVENUE — LIST
// ====================================================================
public function revenueList(Request $request)
{
    $query = DB::table('revenues as r')
        ->join('users as c', 'c.id', '=', 'r.company_id')
        ->where('c.user_type', 'MANAGER')
        ->where('c.flag', 0)
        ->select('r.*', 'c.name as company_name');

    if ($request->filled('company_id')) {
        $query->where('r.company_id', $request->company_id);
    }
    if ($request->filled('from_date')) {
        $query->whereDate('r.revenue_date', '>=', $request->from_date);
    }
    if ($request->filled('to_date')) {
        $query->whereDate('r.revenue_date', '<=', $request->to_date);
    }

    $revenues  = $query->orderByDesc('r.revenue_date')->get();
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);

    return view('Admin.Revenue', compact('revenues', 'companies'));
}

// ====================================================================
//  REVENUE — STORE
// ====================================================================
public function revenueStore(Request $request)
{
    $request->validate([
        'company_id'   => 'required|exists:users,id',
        'amount'       => 'required|numeric|min:0',
        'revenue_date' => 'required|date',
    ]);

    DB::table('revenues')->insert([
        'company_id'   => $request->company_id,
        'source'       => $request->source,
        'amount'       => $request->amount,
        'revenue_date' => $request->revenue_date,
        'notes'        => $request->notes,
        'created_at'   => now(),
        'updated_at'   => now(),
    ]);

    return back()->with('success', 'Revenue added successfully!');
}

// ====================================================================
//  REVENUE — UPDATE
// ====================================================================
public function revenueUpdate(Request $request, $id)
{
    $request->validate([
        'company_id'   => 'required|exists:users,id',
        'amount'       => 'required|numeric|min:0',
        'revenue_date' => 'required|date',
    ]);

    DB::table('revenues')->where('id', $id)->update([
        'company_id'   => $request->company_id,
        'source'       => $request->source,
        'amount'       => $request->amount,
        'revenue_date' => $request->revenue_date,
        'notes'        => $request->notes,
        'updated_at'   => now(),
    ]);

    return back()->with('success', 'Revenue updated successfully!');
}

// ====================================================================
//  REVENUE — DELETE
// ====================================================================
public function revenueDelete($id)
{
    DB::table('revenues')->where('id', $id)->delete();
    return back()->with('success', 'Revenue deleted successfully!');
}

// ====================================================================
    //  PROFIT & LOSS DASHBOARD
    // ====================================================================
    // public function profitLoss(Request $request)
    // {
    //     // Fix MySQL only_full_group_by strict mode
    //     DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

    //     $companies = User::where('user_type', 'MANAGER')
    //         ->where('flag', 0)
    //         ->orderBy('name')
    //         ->get(['id', 'name']);

    //     $companyId  = $request->company_id  ?? ($companies->first()->id ?? null);
    //     $filterType = $request->filter_type ?? 'year'; // 'year' or 'month'
    //     $year       = $request->year        ?? now()->year;
    //     $month      = $request->month       ?? now()->month;

    //     $selectedCompany = $companies->firstWhere('id', $companyId);

    //     // ── Date range ───────────────────────────────────────────────────
    //     if ($filterType === 'month') {
    //         $fromDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
    //         $toDate   = \Carbon\Carbon::create($year, $month, 1)->endOfMonth();
    //     } else {
    //         $fromDate = \Carbon\Carbon::create($year, 1, 1)->startOfYear();
    //         $toDate   = \Carbon\Carbon::create($year, 12, 31)->endOfYear();
    //     }

    //     // ── Build chart labels + data ────────────────────────────────────
    //     $labels   = [];
    //     $revenues = [];
    //     $expenses = [];
    //     $profits  = [];

    //     if ($filterType === 'month') {
    //         // Day-by-day breakdown
    //         $dailyRevenue = DB::table('revenues')
    //             ->selectRaw('DAY(revenue_date) as day, SUM(amount) as total')
    //             ->where('company_id', $companyId)
    //             ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //             ->groupByRaw('DAY(revenue_date)')
    //             ->pluck('total', 'day');

    //         $dailyExpense = DB::table('expenses')
    //             ->selectRaw('DAY(expense_date) as day, SUM(amount) as total')
    //             ->where('company_id', $companyId)
    //             ->whereBetween('expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //             ->groupByRaw('DAY(expense_date)')
    //             ->pluck('total', 'day');

    //         $daysInMonth = $fromDate->daysInMonth;
    //         for ($d = 1; $d <= $daysInMonth; $d++) {
    //             $labels[]   = $d;
    //             $rev        = (float) ($dailyRevenue[$d] ?? 0);
    //             $exp        = (float) ($dailyExpense[$d] ?? 0);
    //             $revenues[] = $rev;
    //             $expenses[] = $exp;
    //             $profits[]  = round($rev - $exp, 2);
    //         }
    //     } else {
    //         // Month-by-month for year view
    //         $monthlyRevenue = DB::table('revenues')
    //             ->selectRaw('MONTH(revenue_date) as month, SUM(amount) as total')
    //             ->where('company_id', $companyId)
    //             ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //             ->groupByRaw('MONTH(revenue_date)')
    //             ->pluck('total', 'month');

    //         $monthlyExpense = DB::table('expenses')
    //             ->selectRaw('MONTH(expense_date) as month, SUM(amount) as total')
    //             ->where('company_id', $companyId)
    //             ->whereBetween('expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //             ->groupByRaw('MONTH(expense_date)')
    //             ->pluck('total', 'month');

    //         $monthNames = ['Jan','Feb','Mar','Apr','May','Jun',
    //                        'Jul','Aug','Sep','Oct','Nov','Dec'];
    //         for ($m = 1; $m <= 12; $m++) {
    //             $labels[]   = $monthNames[$m - 1];
    //             $rev        = (float) ($monthlyRevenue[$m] ?? 0);
    //             $exp        = (float) ($monthlyExpense[$m] ?? 0);
    //             $revenues[] = $rev;
    //             $expenses[] = $exp;
    //             $profits[]  = round($rev - $exp, 2);
    //         }
    //     }

    //     // ── Totals ───────────────────────────────────────────────────────
    //     $totalRevenue = array_sum($revenues);
    //     $totalExpense = array_sum($expenses);
    //     $netProfit    = $totalRevenue - $totalExpense;
    //     $profitMargin = $totalRevenue > 0
    //         ? round(($netProfit / $totalRevenue) * 100, 1)
    //         : 0;

    //     // ── Expense by Category (doughnut) ───────────────────────────────
    //     $expenseByCategory = DB::table('expenses as e')
    //         ->join('expense_categories as ec', 'ec.id', '=', 'e.category_id')
    //         ->selectRaw('ec.name as category, SUM(e.amount) as total')
    //         ->where('e.company_id', $companyId)
    //         ->whereBetween('e.expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //         ->groupBy('ec.id', 'ec.name')
    //         ->orderByDesc('total')
    //         ->get();

    //     // ── Revenue by Source (doughnut) ─────────────────────────────────
    //     $revenueBySource = DB::table('revenues')
    //         ->selectRaw("COALESCE(NULLIF(source,''), 'General') as source, SUM(amount) as total")
    //         ->where('company_id', $companyId)
    //         ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
    //         ->groupByRaw("COALESCE(NULLIF(source,''), 'General')")
    //         ->orderByDesc('total')
    //         ->get();

    //     return view('Admin.Profit', compact(
    //         'companies', 'selectedCompany', 'companyId', 'year', 'month', 'filterType',
    //         'labels', 'revenues', 'expenses', 'profits',
    //         'totalRevenue', 'totalExpense', 'netProfit', 'profitMargin',
    //         'expenseByCategory', 'revenueBySource'
    //     ));
    // }

    public function profitLoss(Request $request)
{
    // Fix MySQL only_full_group_by strict mode
    DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
 
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);
 
    $companyId  = $request->company_id  ?? ($companies->first()->id ?? null);
    $filterType = $request->filter_type ?? 'year'; // 'year' or 'month'
    $year       = $request->year        ?? now()->year;
    $month      = $request->month       ?? now()->month;
 
    $selectedCompany = $companies->firstWhere('id', $companyId);
 
    // ── Company currency ─────────────────────────────────────────────────
    $companyData = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $companyId)
        ->select('u.company_currency', 'c.code as currency_code', 'c.symbol as currency_symbol')
        ->first();
 
    $currencySymbol = !empty($companyData->currency_symbol) ? $companyData->currency_symbol : '₹';
    $currencyCode   = !empty($companyData->currency_code)   ? $companyData->currency_code   : 'INR';
 
    // ── Date range ───────────────────────────────────────────────────────
    if ($filterType === 'month') {
        $fromDate = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $toDate   = \Carbon\Carbon::create($year, $month, 1)->endOfMonth();
    } else {
        $fromDate = \Carbon\Carbon::create($year, 1, 1)->startOfYear();
        $toDate   = \Carbon\Carbon::create($year, 12, 31)->endOfYear();
    }
 
    // ── Build chart labels + data ────────────────────────────────────────
    $labels   = [];
    $revenues = [];
    $expenses = [];
    $profits  = [];
 
    if ($filterType === 'month') {
 
        // ── Daily revenue (revenues table) ───────────────────────────────
        $dailyRevenue = DB::table('revenues')
            ->selectRaw('DAY(revenue_date) as day, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(revenue_date)')
            ->pluck('total', 'day');
 
        // ── Daily cash_collect from attendance_sessions ───────────────────
        $dailyCashCollect = DB::table('attendance_sessions as ats')
            ->join('users as u', 'u.id', '=', 'ats.user_id')
            ->selectRaw('DAY(ats.date) as day, SUM(ats.cash_collect) as total')
            ->where('u.company_id', $companyId)
            ->where('ats.status', 'CLOSED')
            ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(ats.date)')
            ->pluck('total', 'day');
 
        // ── Daily cash_wallet from attendance_sessions ────────────────────
        $dailyCashWallet = DB::table('attendance_sessions as ats')
            ->join('users as u', 'u.id', '=', 'ats.user_id')
            ->selectRaw('DAY(ats.date) as day, SUM(ats.cash_wallet) as total')
            ->where('u.company_id', $companyId)
            ->where('ats.status', 'CLOSED')
            ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(ats.date)')
            ->pluck('total', 'day');
 
        // ── Daily core expenses ───────────────────────────────────────────
        $dailyCoreExpense = DB::table('expenses')
            ->selectRaw('DAY(expense_date) as day, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(expense_date)')
            ->pluck('total', 'day');
 
        // ── Daily petrol expenses ─────────────────────────────────────────
        $dailyPetrol = DB::table('petrol_expense')
            ->selectRaw('DAY(from_date) as day, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('from_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(from_date)')
            ->pluck('total', 'day');
 
        // ── Daily commission expenses ─────────────────────────────────────
        $dailyCommission = DB::table('commissions')
            ->selectRaw('DAY(commission_date) as day, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('commission_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('DAY(commission_date)')
            ->pluck('total', 'day');
 
        // ── Monthly salary (payouts PAID) — spread evenly across days ─────
        $monthlySalary = DB::table('payouts')
            ->where('company_id', $companyId)
            ->where('status', 'PAID')
            ->where('year', $year)
            ->where('month', $month)
            ->sum('net_salary');
 
        $daysInMonth  = $fromDate->daysInMonth;
        $salaryPerDay = $daysInMonth > 0 ? round($monthlySalary / $daysInMonth, 4) : 0;
 
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $labels[] = $d;
 
            $rev = (float) ($dailyRevenue[$d]     ?? 0)
                 + (float) ($dailyCashCollect[$d] ?? 0)
                 + (float) ($dailyCashWallet[$d]  ?? 0);
 
            $exp = (float) ($dailyCoreExpense[$d] ?? 0)
                 + (float) ($dailyPetrol[$d]      ?? 0)
                 + (float) ($dailyCommission[$d]  ?? 0)
                 + (float) $salaryPerDay;
 
            $revenues[] = round($rev, 2);
            $expenses[] = round($exp, 2);
            $profits[]  = round($rev - $exp, 2);
        }
 
    } else {
 
        // ── Monthly revenue (revenues table) ─────────────────────────────
        $monthlyRevenue = DB::table('revenues')
            ->selectRaw('MONTH(revenue_date) as month, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(revenue_date)')
            ->pluck('total', 'month');
 
        // ── Monthly cash_collect from attendance_sessions ─────────────────
        $monthlyCashCollect = DB::table('attendance_sessions as ats')
            ->join('users as u', 'u.id', '=', 'ats.user_id')
            ->selectRaw('MONTH(ats.date) as month, SUM(ats.cash_collect) as total')
            ->where('u.company_id', $companyId)
            ->where('ats.status', 'CLOSED')
            ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(ats.date)')
            ->pluck('total', 'month');
 
        // ── Monthly cash_wallet from attendance_sessions ──────────────────
        $monthlyCashWallet = DB::table('attendance_sessions as ats')
            ->join('users as u', 'u.id', '=', 'ats.user_id')
            ->selectRaw('MONTH(ats.date) as month, SUM(ats.cash_wallet) as total')
            ->where('u.company_id', $companyId)
            ->where('ats.status', 'CLOSED')
            ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(ats.date)')
            ->pluck('total', 'month');
 
        // ── Monthly core expenses ─────────────────────────────────────────
        $monthlyCoreExpense = DB::table('expenses')
            ->selectRaw('MONTH(expense_date) as month, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(expense_date)')
            ->pluck('total', 'month');
 
        // ── Monthly petrol expenses ───────────────────────────────────────
        $monthlyPetrol = DB::table('petrol_expense')
            ->selectRaw('MONTH(from_date) as month, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('from_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(from_date)')
            ->pluck('total', 'month');
 
        // ── Monthly commission expenses ───────────────────────────────────
        $monthlyCommission = DB::table('commissions')
            ->selectRaw('MONTH(commission_date) as month, SUM(amount) as total')
            ->where('company_id', $companyId)
            ->whereBetween('commission_date', [$fromDate->toDateString(), $toDate->toDateString()])
            ->groupByRaw('MONTH(commission_date)')
            ->pluck('total', 'month');
 
        // ── Monthly salary (payouts PAID) ─────────────────────────────────
        $monthlySalaryMap = DB::table('payouts')
            ->selectRaw('month, SUM(net_salary) as total')
            ->where('company_id', $companyId)
            ->where('status', 'PAID')
            ->where('year', $year)
            ->groupBy('month')
            ->pluck('total', 'month');
 
        $monthNames = ['Jan','Feb','Mar','Apr','May','Jun',
                       'Jul','Aug','Sep','Oct','Nov','Dec'];
 
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = $monthNames[$m - 1];
 
            $rev = (float) ($monthlyRevenue[$m]     ?? 0)
                 + (float) ($monthlyCashCollect[$m] ?? 0)
                 + (float) ($monthlyCashWallet[$m]  ?? 0);
 
            $exp = (float) ($monthlyCoreExpense[$m] ?? 0)
                 + (float) ($monthlyPetrol[$m]      ?? 0)
                 + (float) ($monthlyCommission[$m]  ?? 0)
                 + (float) ($monthlySalaryMap[$m]   ?? 0);
 
            $revenues[] = round($rev, 2);
            $expenses[] = round($exp, 2);
            $profits[]  = round($rev - $exp, 2);
        }
    }
 
    // ── Grand totals ─────────────────────────────────────────────────────
    $totalRevenue = array_sum($revenues);
    $totalExpense = array_sum($expenses);
    $netProfit    = $totalRevenue - $totalExpense;
    $profitMargin = $totalRevenue > 0
        ? round(($netProfit / $totalRevenue) * 100, 1)
        : 0;
 
    // ── Revenue breakdown totals ──────────────────────────────────────────
    $totalBaseRevenue = DB::table('revenues')
        ->where('company_id', $companyId)
        ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('amount');
 
    $totalCashCollect = DB::table('attendance_sessions as ats')
        ->join('users as u', 'u.id', '=', 'ats.user_id')
        ->where('u.company_id', $companyId)
        ->where('ats.status', 'CLOSED')
        ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('ats.cash_collect');
 
    $totalCashWallet = DB::table('attendance_sessions as ats')
        ->join('users as u', 'u.id', '=', 'ats.user_id')
        ->where('u.company_id', $companyId)
        ->where('ats.status', 'CLOSED')
        ->whereBetween('ats.date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('ats.cash_wallet');
 
    // ── Expense breakdown totals ──────────────────────────────────────────
    $totalCoreExpense = DB::table('expenses')
        ->where('company_id', $companyId)
        ->whereBetween('expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('amount');
 
    $totalPetrolExpense = DB::table('petrol_expense')
        ->where('company_id', $companyId)
        ->whereBetween('from_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('amount');
 
    $totalCommission = DB::table('commissions')
        ->where('company_id', $companyId)
        ->whereBetween('commission_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->sum('amount');
 
    $totalSalary = DB::table('payouts')
        ->where('company_id', $companyId)
        ->where('status', 'PAID')
        ->where('year', $year)
        ->when($filterType === 'month', fn($q) => $q->where('month', $month))
        ->sum('net_salary');
 
    // ── Expense by Category donut (core + petrol + commission + salary) ───
    $expenseByCategory = DB::table('expenses as e')
        ->join('expense_categories as ec', 'ec.id', '=', 'e.category_id')
        ->selectRaw('ec.name as category, SUM(e.amount) as total')
        ->where('e.company_id', $companyId)
        ->whereBetween('e.expense_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->groupBy('ec.id', 'ec.name')
        ->orderByDesc('total')
        ->get();
 
    $extraExpenseCategories = collect();
    if ($totalPetrolExpense > 0) {
        $extraExpenseCategories->push((object)['category' => 'Petrol',     'total' => $totalPetrolExpense]);
    }
    if ($totalCommission > 0) {
        $extraExpenseCategories->push((object)['category' => 'Commission', 'total' => $totalCommission]);
    }
    if ($totalSalary > 0) {
        $extraExpenseCategories->push((object)['category' => 'Salary',     'total' => $totalSalary]);
    }
 
    $expenseByCategory = $expenseByCategory->concat($extraExpenseCategories)
        ->sortByDesc('total')
        ->values();
 
    // ── Revenue by Source donut (revenues table + cash collect + cash wallet) ──
    $revenueBySource = DB::table('revenues')
        ->selectRaw("COALESCE(NULLIF(source,''), 'General') as source, SUM(amount) as total")
        ->where('company_id', $companyId)
        ->whereBetween('revenue_date', [$fromDate->toDateString(), $toDate->toDateString()])
        ->groupByRaw("COALESCE(NULLIF(source,''), 'General')")
        ->orderByDesc('total')
        ->get();
 
    $extraRevenueSources = collect();
    if ($totalCashCollect > 0) {
        $extraRevenueSources->push((object)['source' => 'Cash Collect', 'total' => $totalCashCollect]);
    }
    if ($totalCashWallet > 0) {
        $extraRevenueSources->push((object)['source' => 'Cash Wallet',  'total' => $totalCashWallet]);
    }
 
    $revenueBySource = $revenueBySource->concat($extraRevenueSources)
        ->sortByDesc('total')
        ->values();
 
    return view('Admin.Profit', compact(
        'companies', 'selectedCompany', 'companyId', 'year', 'month', 'filterType',
        'labels', 'revenues', 'expenses', 'profits',
        'totalRevenue', 'totalExpense', 'netProfit', 'profitMargin',
        'expenseByCategory', 'revenueBySource',
        // revenue breakdown
        'totalBaseRevenue', 'totalCashCollect', 'totalCashWallet',
        // expense breakdown
        'totalCoreExpense', 'totalPetrolExpense', 'totalCommission', 'totalSalary',
        'currencySymbol', 'currencyCode'
    ));
}

    public function vehicleReport(Request $request)
{
    // ── Filters ──────────────────────────────────────────────────────
    $companyId     = $request->company_id;
    $vehicleSource = $request->vehicle_source; // 'company' | 'own' | null
    $status        = $request->status;          // 'APPROVED' | 'PENDING' | 'REJECTED' | null
    $fromDate      = $request->from_date;
    $toDate        = $request->to_date;
 
    // Date validation
    if ($fromDate && $toDate && $toDate < $fromDate) {
        return redirect()->back()->withInput()
            ->with('error', 'To date cannot be earlier than From date.');
    }
 
    // ── Companies for dropdown ────────────────────────────────────────
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);
 
    // ── 1. Company Vehicles (company_vehicles table) ──────────────────
    $companyQ = DB::table('company_vehicles as cv')
        ->join('users as c', 'c.id', '=', 'cv.company_id')
        ->leftJoin('users as d', 'd.id', '=', 'cv.assigned_user')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'cv.vehicle_type_id')
        ->where('c.user_type', 'MANAGER')
        ->where('c.flag', 0)
        ->select(
            'cv.id',
            'cv.company_id',
            'cv.brand',
            'cv.vehicle_number',
            'cv.insurance    as insurance_file',
            'cv.vehicle_book as rc_file',
            'cv.created_at',
            'c.name          as company_name',
            'd.name          as driver_name',
            'd.mobile        as driver_mobile',
            'vt.name         as vehicle_type_name',
            DB::raw("'company'  as source"),
            DB::raw("'APPROVED' as overall_status"),   // company vehicles are always approved
            DB::raw("NULL       as insurance_status"),
            DB::raw("NULL       as vehicle_book_status"),
            DB::raw("NULL       as driving_license"),
            DB::raw("NULL       as reject_reason")
        );
 
    if ($companyId) {
        $companyQ->where('cv.company_id', $companyId);
    }
    if ($fromDate) {
        $companyQ->whereDate('cv.created_at', '>=', $fromDate);
    }
    if ($toDate) {
        $companyQ->whereDate('cv.created_at', '<=', $toDate);
    }
    // Status filter: company vehicles are always APPROVED
    // so if user filters by PENDING or REJECTED, exclude all company vehicles
    if ($status && $status !== 'APPROVED') {
        $companyQ->whereRaw('1 = 0');
    }
 
    // ── 2. Driver Own Vehicles (vehicle_data table) ───────────────────
    $ownQ = DB::table('vehicle_data as vd')
        ->join('users as d', 'd.id', '=', 'vd.user_id')
        ->join('users as c', 'c.id', '=', 'd.company_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'vd.vehicle_type_id')
        ->where('c.user_type', 'MANAGER')
        ->where('c.flag', 0)
        ->where('d.user_type', 'DRIVER')
        ->where('d.flag', 0)
        ->select(
            'vd.id',
            'd.company_id',
            'vd.brand',
            'vd.vehicle_number',
            'vd.insurance    as insurance_file',
            'vd.vehicle_book as rc_file',
            'vd.created_at',
            'c.name          as company_name',
            'd.name          as driver_name',
            'd.mobile        as driver_mobile',
            'vt.name         as vehicle_type_name',
            DB::raw("'own'   as source"),
            'vd.overall_status',
            'vd.insurance_status',
            'vd.vehicle_book_status',
            'vd.driving_license',
            'vd.reject_reason'
        );
 
    if ($companyId) {
        $ownQ->where('d.company_id', $companyId);
    }
    if ($fromDate) {
        $ownQ->whereDate('vd.created_at', '>=', $fromDate);
    }
    if ($toDate) {
        $ownQ->whereDate('vd.created_at', '<=', $toDate);
    }
    if ($status) {
        $ownQ->where('vd.overall_status', $status);
    }
 
    // ── Merge based on source filter ──────────────────────────────────
    if ($vehicleSource === 'company') {
        $vehicles = $companyQ->orderByDesc('cv.created_at')->get();
    } elseif ($vehicleSource === 'own') {
        $vehicles = $ownQ->orderByDesc('vd.created_at')->get();
    } else {
        $vehicles = $companyQ->get()
            ->merge($ownQ->get())
            ->sortByDesc('created_at')
            ->values();
    }
 
    // ── Stats ─────────────────────────────────────────────────────────
    $stats = [
        'total'   => $vehicles->count(),
        'company' => $vehicles->where('source', 'company')->count(),
        'own'     => $vehicles->where('source', 'own')->count(),
        'pending' => $vehicles->filter(fn($v) =>
            strtoupper($v->overall_status ?? '') === 'PENDING'
        )->count(),
    ];
 
    return view('Admin.vehicle_report', compact(
        'companies', 'vehicles', 'stats',
        'companyId', 'vehicleSource', 'status',
        'fromDate', 'toDate'
    ));
}

public function leaveTypeList()
{
    $leaveTypes = DB::table('leave_types')->orderByDesc('id')->get();
    return view('Admin.leave_type_list', compact('leaveTypes'));
}

public function leaveTypeStore(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    DB::table('leave_types')->insert([
        'name' => $request->name,
        'status' => 'ACTIVE',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return back()->with('success', 'Leave type added successfully');
}

public function leaveTypeUpdate(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'status' => 'required'
    ]);

    DB::table('leave_types')->where('id', $id)->update([
        'name' => $request->name,
        'status' => $request->status,
        'updated_at' => now()
    ]);

    return back()->with('success', 'Leave type updated successfully');
}

public function leaveTypeDelete($id)
{
    DB::table('leave_types')->where('id', $id)->delete();
    return back()->with('success', 'Leave type deleted successfully');
}

public function vehicleTypeList()
{
    $vehicleTypes = DB::table('vehicle_types')->orderByDesc('id')->get();
    return view('Admin.vehicle_types', compact('vehicleTypes'));
}

public function vehicleTypeStore(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    DB::table('vehicle_types')->insert([
        'name' => $request->name,
        'status' => 'ACTIVE',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Vehicle Type Added');
}

public function vehicleTypeUpdate(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'status' => 'required'
    ]);

    DB::table('vehicle_types')->where('id', $id)->update([
        'name' => $request->name,
        'status' => $request->status,
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Vehicle Type Updated');
}

public function deleteVehicleType($id)
{
    DB::table('vehicle_types')->where('id', $id)->delete();

    return redirect()->back()->with('success', 'Vehicle Type deleted successfully');
}


public function complaintTypes()
{
    $complaintTypes = DB::table('complaint_type')->get();
    return view('Admin.complaint_types', compact('complaintTypes'));
}

public function storeComplaintType(Request $request)
{
    DB::table('complaint_type')->insert([
        'name' => $request->name,
        'status' => 'ACTIVE',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return back()->with('success', 'Complaint Type added');
}

public function updateComplaintType(Request $request, $id)
{
    DB::table('complaint_type')->where('id', $id)->update([
        'name' => $request->name,
        'status' => $request->status,
        'updated_at' => now()
    ]);

    return back()->with('success', 'Updated successfully');
}

public function deleteComplaintType($id)
{
    DB::table('complaint_type')->where('id', $id)->delete();
    return back()->with('success', 'Deleted successfully');
}

public function ticketTypes()
{
    $ticketTypes = DB::table('ticket_type')->get();
    return view('Admin.ticket_types', compact('ticketTypes'));
}

public function storeTicketType(Request $request)
{
    DB::table('ticket_type')->insert([
        'name' => $request->name,
        'status' => 'ACTIVE',
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return back()->with('success', 'Ticket Type added');
}

public function updateTicketType(Request $request, $id)
{
    DB::table('ticket_type')->where('id', $id)->update([
        'name' => $request->name,
        'status' => $request->status,
        'updated_at' => now()
    ]);

    return back()->with('success', 'Updated successfully');
}

public function deleteTicketType($id)
{
    DB::table('ticket_type')->where('id', $id)->delete();
    return back()->with('success', 'Deleted successfully');
}


public function adminEmergencyList(Request $request)
{
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);

    // Incident types
    $incidentTypes = DB::table('vehicle_types')
        ->where('status', 'ACTIVE')
        ->orderBy('name')
        ->get();

    $query = DB::table('emergencies as e')
        ->join('users as d', 'd.id', '=', 'e.user_id')
        ->join('users as c', 'c.id', '=', 'e.company_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('c.user_type', 'MANAGER')
        ->where('c.flag', 0)
        ->where('d.user_type', 'DRIVER')
        ->select(
            'e.id',
            'e.company_id',
            'e.type_id',
            'e.status',
            'e.latitude',
            'e.longitude',
            'e.location',
            'e.time',
            'e.created_at',
            'e.updated_at',
            'c.name          as company_name',
            'd.name          as driver_name',
            'd.mobile        as driver_mobile',
            'd.profile_image as profile_image',
            'vt.name         as incident_type_name'
        );

    if ($request->filled('company_id')) {
        $query->where('e.company_id', $request->company_id);
    }

    if ($request->filled('status')) {
        $query->where('e.status', $request->status);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('e.created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('e.created_at', '<=', $request->to_date);
    }

    if ($request->filled('type_id')) {
        $query->where('e.type_id', $request->type_id);
    }

    $emergencies = $query->orderByDesc('e.created_at')->get();

    return view(
        'Admin.admin_emergency_list',
        compact('emergencies', 'companies', 'incidentTypes')
    );
}
 
 
// ── 2. Emergency Detail (admin view — read-only, no status update) ───
public function adminEmergencyDetail($id)
{
    $emergency = DB::table('emergencies as e')
        ->join('users as d', 'd.id', '=', 'e.user_id')
        ->join('users as c', 'c.id', '=', 'e.company_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('e.id', $id)
        ->select(
            'e.*',
            'c.name          as company_name',
            'd.name          as driver_name',
            'd.mobile        as driver_mobile',
            'd.email         as driver_email',
            'd.profile_image as profile_image',
            'vt.name         as incident_type_name'
        )
        ->first();
 
    abort_if(!$emergency, 404, 'Emergency incident not found.');
 
    return view('Admin.admin_emergency_detail', compact('emergency'));
}


    public function viewCompanyPolicies()
    {
        return view('Admin.terms_conditions');
    }

    /**
     * DataTable AJAX
     * Columns: id, type, updated_at
     */
    public function getCompanyPolicies(Request $request)
    {
        $draw   = $request->input('draw', 1);
        $start  = $request->input('start', 0);
        $length = $request->input('length', 10);
        $search = $request->input('search.value', '');

        $query = DB::table('company_policies');

        if (!empty($search)) {
            $query->where('type', 'like', "%{$search}%");
        }

        $total = DB::table('company_policies')->count();
        $filtered = (clone $query)->count();

        $data = (clone $query)
            ->select('id', 'type', 'message', 'updated_at')
            ->orderBy('id', 'asc')
            ->skip($start)
            ->take($length)
            ->get()
            ->map(function ($row, $i) use ($start) {
                $row->DT_RowIndex = $start + $i + 1;
                return $row;
            });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    /**
     * Fetch single policy
     */
    public function fetchCompanyPolicy(Request $request)
    {
        $policy = DB::table('company_policies')->where('id', $request->id)->first();

        if (!$policy) {
            return response()->json([
                'status' => 'FAILED',
                'message' => 'Policy not found.'
            ], 404);
        }

        return response()->json([
            'status' => 'SUCCESS',
            'data' => $policy
        ]);
    }

    /**
     * Save policy
     * Insert when id = 0
     * Update when id > 0
     */
    public function saveCompanyPolicy(Request $request)
    {
        $id = (int) $request->input('id', 0);

        $rules = [
            'message' => 'required|string',
        ];

        if ($id === 0) {
            $rules['type'] = [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Z0-9_]+$/',
                Rule::unique('company_policies', 'type'),
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'type.required' => 'Policy type is required.',
            'type.regex' => 'Type must contain only uppercase letters, numbers, and underscores.',
            'type.unique' => 'This policy type already exists.',
            'message.required' => 'Policy content cannot be empty.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'FAILED',
                'errors' => $validator->errors()->toArray(),
            ]);
        }

        if ($id > 0) {
            $policy = DB::table('company_policies')->where('id', $id)->first();

            if (!$policy) {
                return response()->json([
                    'status' => 'FAILED',
                    'message' => 'Policy not found.'
                ], 404);
            }

            DB::table('company_policies')->where('id', $id)->update([
                'message' => $request->message,
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Policy updated successfully.'
            ]);
        } else {
            DB::table('company_policies')->insert([
                'type' => strtoupper(trim($request->type)),
                'message' => $request->message,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Policy added successfully.'
            ]);
        }
    }

    /**
     * Delete policy
     */
    public function deleteCompanyPolicy(Request $request)
    {
        $policy = DB::table('company_policies')->where('id', $request->id)->first();

        if (!$policy) {
            return response()->json([
                'status' => 'FAILED',
                'message' => 'Policy not found.'
            ], 404);
        }

        DB::table('company_policies')->where('id', $request->id)->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Policy deleted successfully.'
        ]);
    }

    public function ticketList(Request $request)
{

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
    if ($request->filled('company_id')) {
    $query->where('u.company_id', $request->company_id);
}

    $tickets = $query
        ->orderByRaw("FIELD(t.status, 'OPEN', 'IN_PROGRESS', 'CLOSED')")
        ->orderBy('t.created_at', 'desc')
        ->get();
        

    $ticketTypes = DB::table('ticket_type')
        ->where('status', 'ACTIVE')
        ->select('id', 'name')
        ->get();
        $managers = DB::table('users')
    ->where('user_type', 'MANAGER')
    ->where('status', 'ACTIVE')
    ->select('id', 'name')
    ->orderBy('name')
    ->get();

    return view('Admin.ticket_list', compact('tickets', 'ticketTypes','managers'));
}

public function salaryList(Request $request)
{
    $query = DB::table('users as u')
        ->leftJoin('salaries as s', function($join) {
            $join->on('s.user_id', '=', 'u.id');
        })
        ->where('u.flag', 0);

    // ✅ Role filter
    if ($request->filled('role')) {
        $query->where('u.user_type', $request->role);
    }

    // ✅ Company filter
    if ($request->filled('company_id')) {
        $query->where('u.company_id', $request->company_id);
    }

    // ✅ Existing condition (important)
    $query->where(function($q) {
        $q->whereIn('u.user_type', ['HR', 'SUB_MANAGER'])
          ->orWhere(function($sub) {
              $sub->where('u.user_type', 'DRIVER')
                  ->where('u.status', 'ACTIVE')
                  ->where('u.admin_approval', 'Approved');
          });
    });

    $users = $query->select(
            'u.id',
            'u.name',
            'u.email',
            'u.mobile',
            'u.user_type',
            'u.profile_image',
            'u.company_id',
            'u.status as user_status',
            's.id as salary_id',
            's.monthly_salary',
            's.effective_from',
            's.status as salary_status'
        )
        ->orderByRaw("FIELD(u.user_type, 'SUB_MANAGER', 'HR', 'DRIVER')")
        ->orderBy('u.name')
        ->get();

    // ✅ Get companies (Managers)
    $companies = DB::table('users')
        ->where('user_type', 'MANAGER')
        ->where('status', 'ACTIVE')
        ->select('id', 'name')
        ->get();

    // Summary
    $totalPayroll = $users->whereNotNull('monthly_salary')->sum('monthly_salary');
    $setSalary    = $users->whereNotNull('salary_id')->count();
    $notSet       = $users->whereNull('salary_id')->count();

    return view('Admin.salary_list', compact(
        'users', 'totalPayroll', 'setSalary', 'notSet', 'companies'
    ));
}

// // ====================================================================
// //  DRIVER EARNINGS — Page
// // ====================================================================
// public function driverEarnings(Request $request)
// {
//     $companies = User::where('user_type', 'MANAGER')
//         ->where('flag', 0)
//         ->orderBy('name')
//         ->get(['id', 'name']);

//     return view('Admin.admin_driver_earnings', compact('companies'));
// }

// // ====================================================================
// //  DRIVER EARNINGS — AJAX: get drivers by company
// // ====================================================================
// public function earningsGetDrivers(Request $request)
// {
//     $drivers = User::where('company_id', $request->company_id)
//         ->where('user_type', 'DRIVER')
//         ->where('admin_approval', 'Approved')
//         ->where('flag', 0)
//         ->orderBy('name')
//         ->get(['id', 'name']);

//     return response()->json($drivers);
// }

// // ====================================================================
// //  DRIVER EARNINGS — AJAX: get full earnings detail
// // ====================================================================
// public function earningsDetail(Request $request)
// {
//     $driverId = $request->driver_id;

//     $driver = User::where('id', $driverId)
//         ->where('user_type', 'DRIVER')
//         ->where('flag', 0)
//         ->firstOrFail();

//     $companyName = User::where('id', $driver->company_id)->value('name');
//     $driver->company_name = $companyName;

//     $salaryHistory = DB::table('salaries')
//         ->where('user_id', $driverId)
//         ->orderBy('effective_from', 'desc')
//         ->get()
//         ->map(function ($s) {
//             $s->effective_from = \Carbon\Carbon::parse($s->effective_from)->format('M Y');
//             return $s;
//         });

//     $activeSalary = $salaryHistory->firstWhere('status', 'ACTIVE');

//     $currentSalary = $activeSalary->monthly_salary ?? 0;

//     $salaryEffectiveFrom = $activeSalary
//         ? $activeSalary->effective_from
//         : null;

//     $payouts = DB::table('payouts')
//         ->where('user_id', $driverId)
//         ->orderBy('year', 'desc')
//         ->orderBy('month', 'desc')
//         ->get()
//         ->map(function ($p) {
//             $p->paid_at = $p->paid_at
//                 ? \Carbon\Carbon::parse($p->paid_at)->format('d M Y')
//                 : null;

//             $p->commission = $p->commission ?? 0;
//             $p->bonus      = $p->bonus ?? 0;

//             return $p;
//         });

//     $totalEarned     = $payouts->sum('net_salary');
//     $totalPaid       = $payouts->where('status', 'PAID')->sum('net_salary');
//     $totalPending    = $payouts->where('status', 'PENDING')->sum('net_salary');
//     $totalCommission = $payouts->sum('commission');
//     $totalBonus      = $payouts->sum('bonus');

//     $paidCount    = $payouts->where('status', 'PAID')->count();
//     $pendingCount = $payouts->where('status', 'PENDING')->count();

//     $salaryRequests = DB::table('salary_requests')
//         ->where('user_id', $driverId)
//         ->orderBy('created_at', 'desc')
//         ->get()
//         ->map(function ($r) {
//             $r->created_at = \Carbon\Carbon::parse($r->created_at)->format('d M Y, h:i A');
//             return $r;
//         });

//     return response()->json([
//         'driver'              => $driver,
//         'currentSalary'       => $currentSalary,
//         'salaryEffectiveFrom' => $salaryEffectiveFrom,
//         'salaryHistory'       => $salaryHistory,
//         'payouts'             => $payouts->values(),
//         'payoutCount'         => $payouts->count(),
//         'totalEarned'         => $totalEarned,
//         'totalPaid'           => $totalPaid,
//         'totalPending'        => $totalPending,
//         'totalCommission'     => $totalCommission,
//         'totalBonus'          => $totalBonus,
//         'paidCount'           => $paidCount,
//         'pendingCount'        => $pendingCount,
//         'salaryRequests'      => $salaryRequests->values(),
//     ]);
// }
// ====================================================================
//  DRIVER EARNINGS — Page
// ====================================================================
public function driverEarnings(Request $request)
{
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);
 
    return view('Admin.admin_driver_earnings', compact('companies'));
}
 
// ====================================================================
//  DRIVER EARNINGS — AJAX: get drivers by company
// ====================================================================
public function earningsGetDrivers(Request $request)
{
    $drivers = User::where('company_id', $request->company_id)
        ->where('user_type', 'DRIVER')
        ->where('admin_approval', 'Approved')
        ->where('flag', 0)
        ->orderBy('name')
        ->get(['id', 'name']);
 
    return response()->json($drivers);
}
 
// ====================================================================
//  DRIVER EARNINGS — AJAX: company-level (all drivers)
// ====================================================================
public function earningsCompany(Request $request)
{
    $companyId = $request->company_id;
 
    // ── Currency ──────────────────────────────────────────────────────
    $companyData = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $companyId)
        ->select('c.symbol as currency_symbol', 'c.code as currency_code')
        ->first();
 
    $currencySymbol = $companyData->currency_symbol ?? '₹';
    $currencyCode   = $companyData->currency_code   ?? 'INR';
 
    // ── All approved drivers in this company ──────────────────────────
    $drivers = User::where('company_id', $companyId)
        ->where('user_type', 'DRIVER')
        ->where('admin_approval', 'Approved')
        ->where('flag', 0)
        ->where('step', 1)
        ->orderBy('name')
        ->get(['id', 'name', 'email', 'mobile', 'profile_image', 'status']);
 
    $rows = [];
 
    foreach ($drivers as $driver) {
        $driverId = $driver->id;
 
        // Payouts
        $payouts      = DB::table('payouts')->where('user_id', $driverId)->get();
        $totalEarned  = $payouts->sum('net_salary');
        $totalPaid    = $payouts->where('status', 'PAID')->sum('net_salary');
        $totalPending = $payouts->where('status', 'PENDING')->sum('net_salary');
        $paidCount    = $payouts->where('status', 'PAID')->count();
        $totalCommissionFromPayouts = $payouts->sum('commission');
        $totalBonusFromPayouts      = $payouts->sum('bonus');
 
        // Petrol expense (user_id = driver id, company_id for safety)
        $totalPetrol = DB::table('petrol_expense')
            ->where('driver_id', $driverId)
            ->where('company_id', $companyId)
            ->sum('amount');
 
        // Commission from commissions table
        $totalCommission = DB::table('commissions')
            ->where('driver_id', $driverId)
            ->where('company_id', $companyId)
            ->sum('amount');
 
        // Active salary
        $activeSalary  = DB::table('salaries')
            ->where('user_id', $driverId)
            ->where('status', 'ACTIVE')
            ->first();
        $currentSalary = $activeSalary->monthly_salary ?? 0;
 
        $rows[] = [
            'id'             => $driverId,
            'name'           => $driver->name,
            'email'          => $driver->email,
            'mobile'         => $driver->mobile,
            'profile_image'  => $driver->profile_image,
            'status'         => $driver->status,
            'currentSalary'  => $currentSalary,
            'totalEarned'    => $totalEarned,
            'totalPaid'      => $totalPaid,
            'totalPending'   => $totalPending,
            'paidCount'      => $paidCount,
            'payoutCount'    => $payouts->count(),
            'totalCommission'=> $totalCommission,
            'totalBonus'     => $totalBonusFromPayouts,
            'totalPetrol'    => $totalPetrol,
        ];
    }
 
    // Company-level summary
    $summary = [
        'totalSalary'     => array_sum(array_column($rows, 'currentSalary')),
        'totalEarned'    => array_sum(array_column($rows, 'totalEarned')),
        'totalPaid'      => array_sum(array_column($rows, 'totalPaid')),
        'totalPending'   => array_sum(array_column($rows, 'totalPending')),
        'totalCommission'=> array_sum(array_column($rows, 'totalCommission')),
        'totalBonus'     => array_sum(array_column($rows, 'totalBonus')),
        'totalPetrol'    => array_sum(array_column($rows, 'totalPetrol')),
        'driverCount'    => count($rows),
    ];
 
    return response()->json([
        'currencySymbol' => $currencySymbol,
        'currencyCode'   => $currencyCode,
        'summary'        => $summary,
        'drivers'        => $rows,
    ]);
}
 
// ====================================================================
//  DRIVER EARNINGS — AJAX: single driver detail
// ====================================================================
public function earningsDetail(Request $request)
{
    $driverId  = $request->driver_id;
    $companyId = $request->company_id;
 
    $driver = User::where('id', $driverId)
        ->where('user_type', 'DRIVER')
        ->where('flag', 0)
        ->firstOrFail();
 
    // ── Currency from driver's company ────────────────────────────────
    $companyData = DB::table('users as u')
        ->leftJoin('currency as c', 'c.id', '=', 'u.company_currency')
        ->where('u.id', $driver->company_id)
        ->select('u.name as company_name', 'c.symbol as currency_symbol', 'c.code as currency_code')
        ->first();
 
    $driver->company_name   = $companyData->company_name   ?? '—';
    $currencySymbol         = $companyData->currency_symbol ?? '₹';
    $currencyCode           = $companyData->currency_code   ?? 'INR';
 
    // ── Salary history ────────────────────────────────────────────────
    $salaryHistory = DB::table('salaries')
        ->where('user_id', $driverId)
        ->orderBy('effective_from', 'desc')
        ->get()
        ->map(function ($s) {
            $s->effective_from_formatted = \Carbon\Carbon::parse($s->effective_from)->format('M Y');
            return $s;
        });
 
    $activeSalary        = $salaryHistory->firstWhere('status', 'ACTIVE');
    $currentSalary       = $activeSalary->monthly_salary ?? 0;
    $salaryEffectiveFrom = $activeSalary
        ? \Carbon\Carbon::parse($activeSalary->effective_from)->format('M Y')
        : null;
 
    // ── Payouts ───────────────────────────────────────────────────────
    $payouts = DB::table('payouts')
        ->where('user_id', $driverId)
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get()
        ->map(function ($p) {
            $p->paid_at    = $p->paid_at ? \Carbon\Carbon::parse($p->paid_at)->format('d M Y') : null;
            $p->commission = $p->commission ?? 0;
            $p->bonus      = $p->bonus      ?? 0;
            return $p;
        });
 
    $totalEarned  = $payouts->sum('net_salary');
    $totalPaid    = $payouts->where('status', 'PAID')->sum('net_salary');
    $totalPending = $payouts->where('status', 'PENDING')->sum('net_salary');
    $paidCount    = $payouts->where('status', 'PAID')->count();
    $pendingCount = $payouts->where('status', 'PENDING')->count();
    $totalBonusFromPayouts = $payouts->sum('bonus');
 
    // ── Petrol expenses (all-time for this driver) ────────────────────
    $petrolExpenses = DB::table('petrol_expense')
        ->where('driver_id', $driverId)
        ->where('company_id', $driver->company_id)
        ->orderBy('from_date', 'desc')
        ->get()
        ->map(function ($p) {
            $p->from_date_fmt = \Carbon\Carbon::parse($p->from_date)->format('d M Y');
            $p->to_date_fmt   = $p->to_date ? \Carbon\Carbon::parse($p->to_date)->format('d M Y') : '—';
            return $p;
        });
 
    $totalPetrol = $petrolExpenses->sum('amount');
 
    // ── Commissions (all-time for this driver) ────────────────────────
    $commissions = DB::table('commissions')
        ->where('driver_id', $driverId)
        ->where('company_id', $driver->company_id)
        ->orderBy('commission_date', 'desc')
        ->get()
        ->map(function ($c) {
            $c->commission_date_fmt = \Carbon\Carbon::parse($c->commission_date)->format('d M Y');
            return $c;
        });
 
    $totalCommission = $commissions->sum('amount');
 
    // ── Salary requests ───────────────────────────────────────────────
    $salaryRequests = DB::table('salary_requests')
        ->where('user_id', $driverId)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($r) {
            $r->created_at = \Carbon\Carbon::parse($r->created_at)->format('d M Y, h:i A');
            return $r;
        });
 
    return response()->json([
        'driver'              => $driver,
        'currencySymbol'      => $currencySymbol,
        'currencyCode'        => $currencyCode,
        'currentSalary'       => $currentSalary,
        'salaryEffectiveFrom' => $salaryEffectiveFrom,
        'salaryHistory'       => $salaryHistory->values(),
        'payouts'             => $payouts->values(),
        'payoutCount'         => $payouts->count(),
        'totalEarned'         => $totalEarned,
        'totalPaid'           => $totalPaid,
        'totalPending'        => $totalPending,
        'totalCommission'     => $totalCommission,
        'totalBonus'          => $totalBonusFromPayouts,
        'totalPetrol'         => $totalPetrol,
        'paidCount'           => $paidCount,
        'pendingCount'        => $pendingCount,
        'petrolExpenses'      => $petrolExpenses->values(),
        'commissions'         => $commissions->values(),
        'salaryRequests'      => $salaryRequests->values(),
    ]);
}
public function maintenanceSettings()
{
    $maintenance = DB::table('admin_maintenance')->first();
 
    // If no row exists yet, create a default one
    if (!$maintenance) {
        DB::table('admin_maintenance')->insert([
            'maintenance_status' => 2,  // 2 = OFF (app live)
            'contact_name'       => null,
            'contact_email'      => null,
            'contact_mobile'     => null,
            'contact_watsapp'    => null,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);
        $maintenance = DB::table('admin_maintenance')->first();
    }
 
    return view('Admin.maintenance', compact('maintenance'));
}
 
public function maintenanceUpdate(Request $request)
{
    $request->validate([
        'contact_name'    => 'nullable|string|max:255',
        'contact_email'   => 'nullable|email|max:255',
        'contact_mobile'  => 'nullable|string|max:20',
        'contact_watsapp' => 'nullable|string|max:20',
    ]);
 
    // Checkbox: checked = 1 (ON), unchecked = not sent = 2 (OFF)
    $status = $request->has('maintenance_status') ? 1 : 2;
 
    DB::table('admin_maintenance')
        ->where('id', 1)
        ->update([
            'maintenance_status' => $status,
            'contact_name'       => $request->contact_name,
            'contact_email'      => $request->contact_email,
            'contact_mobile'     => $request->contact_mobile,
            'contact_watsapp'    => $request->contact_watsapp,
            'updated_at'         => now(),
        ]);
 
    return redirect()->back()->with('success', 'Maintenance settings updated successfully.');
}

public function pendingPayments(Request $request)
    {
        $companies = User::where('user_type', 'MANAGER')
            ->where('flag', 0)
            ->orderBy('name')
            ->get(['id', 'name']);

        $query = DB::table('payouts as p')
            ->join('users as c', 'c.id', '=', 'p.company_id')
            ->join('users as d', 'd.id', '=', 'p.user_id')
            ->where('p.status', 'PENDING')
            ->where('c.user_type', 'MANAGER')
            ->where('c.flag', 0)
            ->where('d.user_type', 'DRIVER')
            ->select(
                'p.id',
                'p.company_id',
                'p.user_id',
                'p.month',
                'p.year',
                'p.basic_salary',
                'p.leave_days',
                'p.absent_days',
                'p.per_day_salary',
                'p.leave_deduction',
                'p.absent_deduction',
                'p.total_deduction',
                'p.net_salary',
                'p.status',
                'p.doc_path',
                'p.note',
                'p.created_at',
                'c.name as company_name',
                'd.name as driver_name',
                'd.mobile as driver_mobile',
                'd.profile_image',
                'd.user_type',
                'd.bank_name',
                'd.account_number',
                'd.branch_name',
                'd.address'
            );

        if ($request->filled('company_id')) {
            $query->where('p.company_id', $request->company_id);
        }

        if ($request->filled('month')) {
            $query->where('p.month', $request->month);
        }

        if ($request->filled('year')) {
            $query->where('p.year', $request->year);
        }

        $payouts = $query->orderByDesc('p.created_at')->get();

        // Calculate total pending amount
        $totalPending = $payouts->sum('net_salary');

        return view('Admin.pending_payments', compact('payouts', 'companies', 'totalPending'));
    }

    // ── 2. Mark as Paid ────────────────────────────────────────────
    public function markPaymentPaid(Request $request, $id = null)
    {
        // Get payout_id from request body OR from URL parameter
        $payoutId = $id ?? $request->payout_id;

        if (!$payoutId) {
            return redirect()->back()->with('error', 'Payout ID is required.');
        }

        // Check if payout exists
        $payout = DB::table('payouts')->where('id', $payoutId)->first();

        if (!$payout) {
            return redirect()->back()->with('error', 'Payment record not found.');
        }

        // Check if already paid
        if ($payout->status === 'PAID') {
            return redirect()->back()->with('error', 'This payment is already marked as paid.');
        }

        // Mark as paid
        try {
            $updated = DB::table('payouts')
                ->where('id', $payoutId)
                ->update([
                    'status'     => 'PAID',
                    'paid_at'    => now(),
                    'updated_at' => now(),
                ]);

            if ($updated) {
                return redirect()->back()->with('success', 'Payment marked as paid successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to update payment status.');
            }
        } catch (\Exception $e) {
            Log::error('Error marking payment as paid: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while updating payment.');
        }
    }

    // ── 3. Payment History ─────────────────────────────────────────
    public function paymentHistory(Request $request)
    {
        $companies = User::where('user_type', 'MANAGER')
            ->where('flag', 0)
            ->orderBy('name')
            ->get(['id', 'name']);

        $query = DB::table('payouts as p')
            ->join('users as c', 'c.id', '=', 'p.company_id')
            ->join('users as d', 'd.id', '=', 'p.user_id')
            ->where('p.status', 'PAID')
            ->where('c.user_type', 'MANAGER')
            ->where('c.flag', 0)
            ->select(
                'p.id',
                'p.company_id',
                'p.user_id',
                'p.month',
                'p.year',
                'p.basic_salary',
                'p.leave_days',
                'p.absent_days',
                'p.total_deduction',
                'p.net_salary',
                'p.status',
                'p.paid_at',
                'p.doc_path',
                'p.note',
                'p.created_at',
                'c.name as company_name',
                'd.name as driver_name',
                'd.mobile as driver_mobile'
            );

        if ($request->filled('company_id')) {
            $query->where('p.company_id', $request->company_id);
        }

        if ($request->filled('month')) {
            $query->where('p.month', $request->month);
        }

        if ($request->filled('year')) {
            $query->where('p.year', $request->year);
        }

        $payouts = $query->orderByDesc('p.paid_at')->get();

        return view('Admin.payment_history', compact('payouts', 'companies'));
    }
    public function approvedDriverDetail($id)
    {
    
        $driver = User::where('id', $id)
            ->where('user_type', 'DRIVER')
            ->where('flag', 0)
            ->firstOrFail();
    
        $document = DB::table('business_documents')
            ->where('user_id', $id)
            ->first();
    
        return view('Admin.approved_driver_detail', compact('driver', 'document'));
    }
    public function attendanceDetail($id)
    {

            $record = DB::table('attendance')
            ->join('users', 'users.id', '=', 'attendance.user_id')
            ->where('attendance.id', $id)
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
    
        return view('Admin.attendance_detail', compact('record', 'sessions', 'currentlyIn'));
    }
     public function emergencyDetail($id)
{

    $emergency = DB::table('emergencies as e')
        ->join('users as u', 'u.id', '=', 'e.user_id')
        ->leftJoin('vehicle_types as vt', 'vt.id', '=', 'e.type_id')
        ->where('e.id', $id)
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

    return view('Admin.emergency_detail', compact('emergency'));
}

public function ticketDetail($id)
{

    $ticket = DB::table('tickets as t')
        ->join('users as u', 'u.id', '=', 't.user_id')
        ->leftJoin('ticket_type as tt', 'tt.id', '=', 't.ticket_type')
        ->where('t.id', $id)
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

    return view('Admin.ticket_detail', compact('ticket', 'attachments'));
}

public function countriesList()
{
    $countries = DB::table('countries')->orderBy('position')->get();
    return view('Admin.countries', compact('countries'));
}

// Store
public function countryStore(Request $request)
{
    $request->validate([
        'code'      => 'required|max:5',
        'name'      => 'required|max:100',
        'phonecode' => 'required|max:10',
        'min_digit' => 'required|integer',
        'max_digit' => 'required|integer|gte:min_digit',
        'position'  => 'required|integer',
        'flag'      => 'nullable|mimes:jpg,jpeg,png,webp,svg|max:2048',
    ]);

    $flagName = null;

    if ($request->hasFile('flag')) {
        $file = $request->file('flag');
        $flagName = strtolower($request->code) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/flags'), $flagName);
    }

    DB::table('countries')->insert([
        'code'         => strtoupper($request->code),
        'name'         => $request->name,
        'phonecode'    => $request->phonecode,
        'min_digit'    => $request->min_digit,
        'max_digit'    => $request->max_digit,
        'position'     => $request->position,
        'country_flag' => $flagName,
        'status'       => 'ACTIVE',
        'created_at'   => now(),
        'updated_at'   => now(),
    ]);

    return back()->with('success', 'Country added successfully.');
}

// Update
public function countryUpdate(Request $request, $id)
{
    $request->validate([
        'code'      => 'required|max:5',
        'name'      => 'required|max:100',
        'phonecode' => 'required|max:10',
        'min_digit' => 'required|integer',
        'max_digit' => 'required|integer',
        'position'  => 'required|integer',
        'status'    => 'required|in:ACTIVE,INACTIVE',
        'flag'      => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
    ]);

    $country = DB::table('countries')->where('id', $id)->first();
    $flagName = $country->country_flag; // keep old flag by default

    if ($request->hasFile('flag')) {
        // Delete old flag if exists
        if ($flagName && Storage::disk('public')->exists('flags/' . $flagName)) {
            Storage::disk('public')->delete('flags/' . $flagName);
        }
        $file     = $request->file('flag');
        $flagName = strtolower($request->code) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('flags', $flagName, 'public');
    }

    DB::table('countries')->where('id', $id)->update([
        'code'         => strtoupper($request->code),
        'name'         => $request->name,
        'phonecode'    => $request->phonecode,
        'min_digit'    => $request->min_digit,
        'max_digit'    => $request->max_digit,
        'position'     => $request->position,
        'status'       => $request->status,
        'country_flag' => $flagName,
        'updated_at'   => now(),
    ]);

    return back()->with('success', 'Country updated successfully.');
}

// Delete
public function countryDelete($id)
{
    $country = DB::table('countries')->where('id', $id)->first();

    // Delete flag file if exists
    if ($country && $country->country_flag && Storage::disk('public')->exists('flags/' . $country->country_flag)) {
        Storage::disk('public')->delete('flags/' . $country->country_flag);
    }

    DB::table('countries')->where('id', $id)->delete();
    return back()->with('success', 'Country deleted successfully.');
}

// AdminController.php

public function pendingCompaniesList()
{
    $companies = User::where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->where('admin_approval', 'Pending')
        ->orderBy('created_at', 'desc')
        ->get();

    $totalPending  = $companies->count();
    $totalToday    = $companies->where('created_at', '>=', now()->startOfDay())->count();

    return view('Admin.pending_companies_list', compact(
        'companies', 'totalPending', 'totalToday'
    ));
}

public function pendingCompanyDetail($id)
{
    $company = User::where('id', $id)
        ->where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->firstOrFail();

    $totalDrivers     = User::where('company_id', $id)->where('user_type', 'DRIVER')->where('flag', 0)->count();
    $totalVehicles    = DB::table('company_vehicles')->where('company_id', $id)->count();
    $totalEmergencies = DB::table('emergencies')->where('company_id', $id)->count();
    $totalTickets     = DB::table('tickets')->where('company_id', $id)->count();

    return view('Admin.pending_company_detail', compact(
        'company', 'totalDrivers', 'totalVehicles', 'totalEmergencies', 'totalTickets'
    ));
}

public function approveCompany(Request $request, $id)
{
    $company = User::where('id', $id)
        ->where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->firstOrFail();

    $company->admin_approval = 'Approved';
    $company->save();

    return redirect()->route('admin.pending.companies.list')
        ->with('success', '"' . $company->name . '" has been approved successfully.');
}

public function rejectCompany(Request $request, $id)
{
    $request->validate([
        'reject_reason' => 'required|string|max:500',
    ]);

    $company = User::where('id', $id)
        ->where('user_type', 'MANAGER')
        ->where('flag', 0)
        ->firstOrFail();

    $company->admin_approval = 'Rejected';
    $company->reject_reason  = $request->reject_reason;
    $company->save();

    return redirect()->route('admin.pending.companies.list')
        ->with('success', '"' . $company->name . '" has been rejected.');
}

public function driverTypeList()
{
    $driverTypes = DB::table('driver_type')->orderByDesc('created_at')->get();
    return view('Admin.DriverType', compact('driverTypes'));
}
 
public function driverTypeStore(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100|unique:driver_type,name',
    ], [
        'name.required' => 'Driver type name is required.',
        'name.unique'   => 'This driver type already exists.',
    ]);
 
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }
 
    DB::table('driver_type')->insert([
        'name'       => trim($request->name),
        'status'     => 'ACTIVE',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
 
    return redirect()->route('driver-type.list')
        ->with('success', 'Driver type added successfully.');
}
 
public function driverTypeUpdate(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'name'   => ['required', 'string', 'max:100', Rule::unique('driver_type', 'name')->ignore($id)],
        'status' => 'required|in:ACTIVE,INACTIVE',
    ], [
        'name.required' => 'Driver type name is required.',
        'name.unique'   => 'This driver type name is already taken.',
        'status.required' => 'Status is required.',
    ]);
 
    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }
 
    DB::table('driver_type')->where('id', $id)->update([
        'name'       => trim($request->name),
        'status'     => $request->status,
        'updated_at' => now(),
    ]);
 
    return redirect()->route('driver-type.list')
        ->with('success', 'Driver type updated successfully.');
}
 
public function deleteDriverType($id)
{
    DB::table('driver_type')->where('id', $id)->delete();
 
    return redirect()->route('driver-type.list')
        ->with('success', 'Driver type deleted successfully.');
}

}
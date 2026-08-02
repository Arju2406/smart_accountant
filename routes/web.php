<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;

Route::get('/', function () {
    return redirect()->route('manager.login');
});

// =========================================================
//  PUBLIC — No Auth Required
// =========================================================
Route::get('/login',     [ManagerController::class, 'showLogin'])->name('manager.login');
Route::post('/login',    [ManagerController::class, 'login'])->name('manager.login.submit');
Route::get('/register',  [ManagerController::class, 'showRegister'])->name('manager.register');
Route::post('/register', [ManagerController::class, 'register'])->name('manager.register.submit');
Route::post('/logout',   [ManagerController::class, 'logout'])->name('manager.logout');
        Route::get(
            '/waiting-approval/{id}',
            [ManagerController::class, 'waitingApproval']
        )->name('manager.waiting.approval');

// =========================================================
//  ALL ROLES — MANAGER, SUB_MANAGER, HR
// =========================================================
Route::middleware(['auth', 'role:MANAGER,SUB_MANAGER,HR'])->group(function () {



    // Dashboard
    Route::get('/dashboard',
        [ManagerController::class, 'dashboard'])->name('dashboard');

    // Attendance
    Route::get('/attendance-today',
        [ManagerController::class, 'attendanceToday'])->name('manager.attendance_today');
        Route::get('/attendance-today/{id}', [ManagerController::class, 'attendanceDetail'])->name('manager.attendance_detail');
    Route::get('/attendance-history',
        [ManagerController::class, 'attendanceHistory'])->name('manager.attendance_history');

    // Leave Management
    Route::get('/leave-pending',
        [ManagerController::class, 'leavePending'])->name('manager.leave_pending');
    Route::post('/leave-action/{id}',
        [ManagerController::class, 'leaveAction'])->name('manager.leave_action');
    Route::get('/leave-history',
        [ManagerController::class, 'leaveHistory'])->name('manager.leave_history');


         Route::get('/salary-dispatch/invoice/{id}',
     [ManagerController::class, 'salaryDispatchInvoice'])
     ->name('manager.salary_dispatch_invoice');

 Route::get('/salary-dispatch/invoice/{id}/pdf',
     [ManagerController::class, 'salaryDispatchInvoicePdf'])
     ->name('manager.salary_dispatch_invoice_pdf');

     Route::get ('/salary-dispatch/invoice',                [ManagerController::class, 'salaryInvoiceList'])    ->name('manager.salary_dispatch_invoice_list');
Route::get ('/salary-dispatch/invoice/{id}/edit',      [ManagerController::class, 'salaryInvoiceEdit'])    ->name('manager.salary_dispatch_invoice_edit');
Route::post('/salary-dispatch/invoice/{id}/generate',  [ManagerController::class, 'salaryInvoiceGenerate'])->name('manager.salary_dispatch_invoice_generate');

});

// =========================================================
//  MANAGER + SUB_MANAGER + HR — Driver Management
// =========================================================
Route::middleware(['auth', 'role:MANAGER,SUB_MANAGER,HR'])->group(function () {

    // Driver List only (approved drivers)
     Route::get('/pending-driver-approval/{id}',
        [ManagerController::class, 'pendingDriverDetail'])->name('manager.pending_driver_detail');
         Route::get('/pending-driver-approval',
        [ManagerController::class, 'pendingDriverApproval'])->name('manager.pending_driver_approval');
   
    Route::patch('/pending-driver-approval/{id}/doc-update',
        [ManagerController::class, 'driverDocUpdate'])->name('manager.driver_doc_update');
    Route::patch('/pending-driver-approval/{id}/overall-update',
        [ManagerController::class, 'driverOverallUpdate'])->name('manager.driver_overall_update');

    Route::get('/approved-drivers',
        [ManagerController::class, 'approvedDriverList'])->name('manager.approved_driver_list');
        Route::get('/rejected-driver-approval',
        [ManagerController::class, 'rejectDriverApproval'])->name('manager.reject_driver_approval');
    Route::get('/approved-drivers/{id}',
        [ManagerController::class, 'approvedDriverDetail'])->name('manager.approved_driver_detail');
         Route::patch('/approved-drivers/{id}/toggle-status',
        [ManagerController::class, 'driverToggleStatus'])->name('manager.driver_toggle_status');
        Route::get('/driver/{id}/edit',   [ManagerController::class, 'editDriver'])   ->name('manager.driver.edit');
       Route::post('/driver/{id}/update', [ManagerController::class, 'updateDriver']) ->name('manager.driver.update');

       Route::get('/driver/{id}/wallet', [ManagerController::class, 'driverWallet'])->name('manager.driver.wallet');
       Route::patch('/salary-request/{id}/approve', [ManagerController::class, 'approveSalaryRequest'])
     ->name('manager.salary_request.approve');

});

// =========================================================
//  MANAGER + SUB_MANAGER only
// =========================================================
Route::middleware(['auth', 'role:MANAGER,SUB_MANAGER'])->group(function () {

    // Driver Management — Pending Approval (SUB_MANAGER only extra)
   
   

    // Vehicle Management
    Route::get('/vehicle-pending',
        [ManagerController::class, 'vehiclePendingList'])->name('manager.vehicle_pending');
    Route::get('/vehicle-pending/{id}',
        [ManagerController::class, 'vehiclePendingDetail'])->name('manager.vehicle_pending_detail');
    Route::patch('/vehicle-pending/{id}/doc-update',
        [ManagerController::class, 'vehicleDocUpdate'])->name('manager.vehicle_doc_update');
    Route::patch('/vehicle-pending/{id}/overall-update',
        [ManagerController::class, 'vehicleOverallUpdate'])->name('manager.vehicle_overall_update');
    Route::get('/vehicle-approved',
        [ManagerController::class, 'vehicleApprovedList'])->name('manager.vehicle_approved');
    Route::get('/vehicle-approved/{id}',
        [ManagerController::class, 'vehicleApprovedDetail'])->name('manager.vehicle_approved_detail');
    Route::post('/vehicle-store',
        [ManagerController::class, 'vehicleStore'])->name('manager.vehicle_store');

    // Company Vehicles
    Route::get('/company-vehicles',
        [ManagerController::class, 'companyVehicleList'])->name('manager.company_vehicle_list');
    Route::post('/company-vehicles/store',
        [ManagerController::class, 'companyVehicleStore'])->name('manager.company_vehicle_store');
    Route::put('/company-vehicles/{id}',
        [ManagerController::class, 'companyVehicleUpdate'])->name('manager.company_vehicle_update');
    Route::delete('/company-vehicles/{id}',
        [ManagerController::class, 'companyVehicleDelete'])->name('manager.company_vehicle_delete');

    // Vehicle Assignment
    Route::get('/vehicle-assignment',
        [ManagerController::class, 'vehicleAssignmentList'])->name('manager.vehicle_assignment');
    Route::post('/vehicle-assignment/{id}/approve',
        [ManagerController::class, 'vehicleAssignApprove'])->name('manager.vehicle_assign_approve');
    Route::post('/vehicle-assignment/{id}/reject',
        [ManagerController::class, 'vehicleAssignReject'])->name('manager.vehicle_assign_reject');
    Route::patch('/vehicle-assignment/{vehicleId}/unassign',
        [ManagerController::class, 'vehicleUnassign'])->name('manager.vehicle_unassign');

    // Emergency Incidents
    Route::get('/emergencies',
        [ManagerController::class, 'emergencyList'])->name('manager.emergency_list');
    Route::get('/emergencies/{id}',
        [ManagerController::class, 'emergencyDetail'])->name('manager.emergency_detail');
    Route::patch('/emergencies/{id}/status',
        [ManagerController::class, 'emergencyStatusUpdate'])->name('manager.emergency_status_update');

    // Tickets
    Route::get('/tickets',
        [ManagerController::class, 'ticketList'])->name('manager.ticket_list');
    Route::get('/tickets/{id}',
        [ManagerController::class, 'ticketDetail'])->name('manager.ticket_detail');
    Route::patch('/tickets/{id}/status',
        [ManagerController::class, 'ticketStatusUpdate'])->name('manager.ticket_status_update');

});

// =========================================================
//  MANAGER + HR — Leave Planner, Salary, Payouts
// =========================================================
Route::middleware(['auth', 'role:MANAGER,HR'])->group(function () {

    // Leave Planner
    Route::get('/leave-planner',
        [ManagerController::class, 'leavePlanner'])->name('manager.leave_planner');
    Route::post('/leave-planner/store',
        [ManagerController::class, 'leavePlannerStore'])->name('manager.leave_planner_store');

    // Salary
    Route::get('/salary',
        [ManagerController::class, 'salaryList'])->name('manager.salary_list');
    Route::post('/salary/store',
        [ManagerController::class, 'salaryStore'])->name('manager.salary_store');
    Route::delete('/salary/{id}',
        [ManagerController::class, 'salaryDelete'])->name('manager.salary_delete');

    // Payouts
    // Note: static segments must come before dynamic {id} segments
    Route::get('/payout/pending',
        [ManagerController::class, 'pendingPayoutList'])->name('manager.pending_payout_list');
        Route::get('/salary/history',
        [ManagerController::class, 'salaryHistory'])->name('manager.salaryHistory');

    Route::get('/payout/history',
        [ManagerController::class, 'payoutHistory'])->name('manager.payout_history');
    Route::get('/payout/slip/download/{filename}',
        [ManagerController::class, 'downloadSlip'])->name('manager.slip_download');
    Route::get('/payout',
        [ManagerController::class, 'payoutList'])->name('manager.payout_list');
    Route::post('/payout/send',
        [ManagerController::class, 'payoutSend'])->name('manager.payout_send');
    Route::patch('/payout/{id}/paid',
        [ManagerController::class, 'payoutMarkPaid'])->name('manager.payout_paid');
    Route::get('/payout/{id}/detail',
        [ManagerController::class, 'payoutDetail'])->name('manager.payout_detail');
    Route::patch('/salary-request/{id}/action',
        [ManagerController::class, 'salaryRequestAction'])->name('manager.salary_request_action');
         Route::get('/salary-dispatch', [ManagerController::class, 'salaryDispatchIndex'])->name('manager.salary_dispatch');
Route::get('/salary-dispatch/driver/{id}', [ManagerController::class, 'salaryDispatchDriverModal'])->name('manager.salary_dispatch_driver');
Route::post('/salary-dispatch/send', [ManagerController::class, 'salaryDispatchSend'])->name('manager.salary_dispatch_send');

});

// =========================================================
//  HR only
// =========================================================
Route::middleware(['auth', 'role:HR'])->group(function () {
    Route::get('/hr/drivers/create', [ManagerController::class, 'hrDriverCreate'])
     ->name('hr.driver.create');
 
Route::post('/hr/drivers/store',  [ManagerController::class, 'hrDriverStore'])
     ->name('hr.driver.store');

     Route::get('/commissions',         [ManagerController::class, 'commissionList'])->name('commission.list');
Route::post('/commissions',        [ManagerController::class, 'storeCommission'])->name('commission.store');
Route::put('/commissions/{id}',    [ManagerController::class, 'updateCommission'])->name('commission.update');
Route::delete('/commissions/{id}', [ManagerController::class, 'deleteCommission'])->name('commission.delete');

Route::get('/petrol-expense',           [ManagerController::class, 'petrolExpenseList'])->name('petrol_expense.list');
Route::post('/petrol-expense/store',    [ManagerController::class, 'storePetrolExpense'])->name('petrol_expense.store');
Route::delete('/petrol-expense/{id}/delete', [ManagerController::class, 'deletePetrolExpense'])->name('petrol_expense.delete');

Route::get('/driver-jobs',                [ManagerController::class, 'driverJobList'])->name('driver_jobs.list');
Route::post('/driver-jobs/store',         [ManagerController::class, 'storeDriverJob'])->name('driver_jobs.store');
Route::delete('/driver-jobs/{id}/delete', [ManagerController::class, 'deleteDriverJob'])->name('driver_jobs.delete');


Route::get('/job-history', [ManagerController::class, 'jobHistoryList'])->name('job_history.list');

});
// =========================================================
//  MANAGER only
// =========================================================
Route::middleware(['auth', 'role:MANAGER'])->group(function () {

    // Profile
    Route::get('/profile',
        [ManagerController::class, 'profile'])->name('manager.profile');
    Route::post('/profile/update',
        [ManagerController::class, 'profileUpdate'])->name('manager.profile_update');
    Route::post('/profile/change-password',
        [ManagerController::class, 'changePassword'])->name('manager.change_password');

       

    // User Management
    Route::get('/admin-list',
        [ManagerController::class, 'adminList'])->name('admin.list');
    Route::post('/admin-store',
        [ManagerController::class, 'storeAdmin'])->name('admin.store');
    Route::get('/admin-list/{id}',
        [ManagerController::class, 'showAdmin'])->name('manager.admin_show');
    Route::put('/admin-list/{id}',
        [ManagerController::class, 'updateAdmin'])->name('manager.admin_update');
    Route::delete('/admin-list/{id}',
        [ManagerController::class, 'deleteAdmin'])->name('manager.admin_delete');

    Route::get('/hr-list',
        [ManagerController::class, 'hrList'])->name('hr.list');
    Route::post('/hr-store',
        [ManagerController::class, 'storeHr'])->name('hr.store');
    Route::put('/hr-list/{id}',
        [ManagerController::class, 'updateHr'])->name('manager.hr_update');
    Route::delete('/hr-list/{id}',
        [ManagerController::class, 'deleteHr'])->name('manager.hr_delete');

    Route::get('/manager-list',
        [ManagerController::class, 'managerList'])->name('manager.list');
    Route::post('/manager-store',
        [ManagerController::class, 'storeManager'])->name('manager.store');
    Route::put('/manager-list/{id}',
        [ManagerController::class, 'updateManager'])->name('manager.manager_update');
    Route::delete('/manager-list/{id}',
        [ManagerController::class, 'deleteManager'])->name('manager.manager_delete');

    // Settings
    Route::get('/settings',
        [ManagerController::class, 'settings'])->name('manager.settings');
    Route::post('/settings/update',
        [ManagerController::class, 'settingsUpdate'])->name('manager.settings_update');

});



   // =========================================================
//  ADMIN Routes
// =========================================================
Route::prefix('admin')->group(function () {

    // Login page — opens when /admin is visited
    Route::get('/',      [AdminController::class, 'showLogin'])->name('admin.login');
    Route::get('/login', [AdminController::class, 'showLogin']);
    Route::post('/login',[AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout',[AdminController::class, 'logout'])->name('admin.logout');

    // Protected admin routes
    Route::middleware(['auth', 'role:ADMIN'])->group(function () {



//    company pending list  

Route::get('/admin/pending-companies',          [AdminController::class, 'pendingCompaniesList'])   ->name('admin.pending.companies.list');
Route::get('/admin/pending-companies/{id}',     [AdminController::class, 'pendingCompanyDetail'])   ->name('admin.pending.companies.detail');
Route::post('/admin/pending-companies/{id}/approve', [AdminController::class, 'approveCompany'])   ->name('admin.pending.companies.approve');
Route::post('/admin/pending-companies/{id}/reject',  [AdminController::class, 'rejectCompany'])    ->name('admin.pending.companies.reject');


        Route::get('/dashboard',
            [AdminController::class, 'dashboard'])->name('admin.dashboard');
            // Companies
        Route::get('/companies',
            [AdminController::class, 'companiesList'])->name('admin.companies.list');
        Route::get('/companies/{id}',
            [AdminController::class, 'companyDetail'])->name('admin.companies.detail');
        Route::patch('/companies/{id}/toggle',
            [AdminController::class, 'companyToggle'])->name('admin.companies.toggle');


            // Countries
        Route::get('/countries',         [AdminController::class, 'countriesList'])->name('admin.countries.list');
        Route::post('/countries',        [AdminController::class, 'countryStore'])->name('admin.countries.store');
        Route::put('/countries/{id}',    [AdminController::class, 'countryUpdate'])->name('admin.countries.update');
        Route::delete('/countries/{id}', [AdminController::class, 'countryDelete'])->name('admin.countries.delete');

        // Attendance Report
        Route::get('/attendance',
            [AdminController::class, 'attendanceReport'])->name('admin.attendance');
        Route::get('/attendance/drivers',
            [AdminController::class, 'getDriversByCompany'])->name('admin.attendance.drivers');

            Route::get('/admin/drivers', [AdminController::class, 'driversList'])->name('admin.drivers');
            Route::get('/admin/drivers/companies', [AdminController::class, 'getCompaniesList'])->name('admin.drivers.companies');


            Route::get('expense-category', [AdminController::class, 'expenseCategory'])->name('expense-category.index');

            Route::post('expense-category/store', [AdminController::class, 'storeExpenseCategory'])->name('expense-category.store');

            Route::put('expense-category/update/{id}', [AdminController::class, 'updateExpenseCategory'])->name('expense-category.update');

            Route::delete('expense-category/delete/{id}', [AdminController::class, 'deleteExpenseCategory'])->name('expense-category.delete');

            Route::get('admin/expenses', [AdminController::class, 'expenseList'])->name('admin.expense.list');

            Route::post('admin/expenses/store', [AdminController::class, 'storeExpense'])->name('admin.expense.store');

            Route::put('admin/expenses/update/{id}', [AdminController::class, 'updateExpense'])
    ->name('admin.expense.update');

Route::delete('admin/expenses/delete/{id}', [AdminController::class, 'deleteExpense'])
    ->name('admin.expense.delete');

    Route::get('/admin/complaints',         [AdminController::class, 'complaints'])->name('admin.complaints');
   Route::delete('/admin/complaints/{id}', [AdminController::class, 'deleteComplaint'])->name('admin.complaints.delete');
    });


     Route::get('/admin/revenue',            [AdminController::class, 'revenueList'])   ->name('admin.revenue.list');
Route::post('/admin/revenue/store',     [AdminController::class, 'revenueStore'])  ->name('admin.revenue.store');
Route::put('/admin/revenue/{id}',       [AdminController::class, 'revenueUpdate']) ->name('admin.revenue.update');
Route::delete('/admin/revenue/{id}',    [AdminController::class, 'revenueDelete']) ->name('admin.revenue.delete');
 
// Profit & Loss
Route::get('/admin/profit-loss',        [AdminController::class, 'profitLoss'])    ->name('admin.profit.loss');

    Route::get('/admin/vehicle-report', [AdminController::class, 'vehicleReport'])
    ->name('admin.vehicle.report');

     Route::get('/admin/emergencies',          [AdminController::class, 'adminEmergencyList'])
     ->name('admin.emergency_list');
 
Route::get('/admin/emergencies/{id}',     [AdminController::class, 'adminEmergencyDetail'])
     ->name('admin.emergency_detail');




     Route::get('/admin/leave-types', [AdminController::class, 'leaveTypeList'])->name('admin.leave_type.list');

Route::post('/admin/leave-types/store', [AdminController::class, 'leaveTypeStore'])->name('admin.leave_type.store');

Route::put('/admin/leave-types/update/{id}', [AdminController::class, 'leaveTypeUpdate'])->name('admin.leave_type.update');

Route::delete('/admin/leave-types/delete/{id}', [AdminController::class, 'leaveTypeDelete'])->name('admin.leave_type.delete');

Route::get('/admin/vehicle-types', [AdminController::class, 'vehicleTypeList'])->name('vehicle-type.list');
Route::post('/admin/vehicle-types/store', [AdminController::class, 'vehicleTypeStore'])->name('vehicle-type.store');
Route::put('/admin/vehicle-types/update/{id}', [AdminController::class, 'vehicleTypeUpdate'])->name('vehicle-type.update');
Route::delete('/admin/vehicle-types/{id}', [AdminController::class, 'deleteVehicleType'])->name('admin.vehicle_types.delete');


Route::get('/admin/driver-types',           [AdminController::class, 'driverTypeList'])->name('driver-type.list');
Route::post('/admin/driver-types/store',    [AdminController::class, 'driverTypeStore'])->name('driver-type.store');
Route::put('/admin/driver-types/update/{id}', [AdminController::class, 'driverTypeUpdate'])->name('driver-type.update');
Route::delete('/admin/driver-types/{id}',   [AdminController::class, 'deleteDriverType'])->name('admin.driver_types.delete');



    Route::get('/admin/complaint-types', [AdminController::class, 'complaintTypes'])
    ->name('admin.complaint_types');

Route::post('/admin/complaint-types/store', [AdminController::class, 'storeComplaintType'])
    ->name('admin.complaint_types.store');

Route::put('/admin/complaint-types/update/{id}', [AdminController::class, 'updateComplaintType'])
    ->name('admin.complaint_types.update');

Route::delete('/admin/complaint-types/delete/{id}', [AdminController::class, 'deleteComplaintType'])
    ->name('admin.complaint_types.delete');

    Route::get('/admin/ticket-types', [AdminController::class, 'ticketTypes'])
    ->name('admin.ticket_types');

Route::post('/admin/ticket-types/store', [AdminController::class, 'storeTicketType'])
    ->name('admin.ticket_types.store');

Route::put('/admin/ticket-types/update/{id}', [AdminController::class, 'updateTicketType'])
    ->name('admin.ticket_types.update');

Route::delete('/admin/ticket-types/delete/{id}', [AdminController::class, 'deleteTicketType'])
    ->name('admin.ticket_types.delete');


    Route::get('/company-policies', [AdminController::class, 'viewCompanyPolicies'])->name('admin.company_policies.index');
    Route::get('/company-policies/data', [AdminController::class, 'getCompanyPolicies'])->name('admin.company_policies.data');
    Route::get('/company-policies/fetch', [AdminController::class, 'fetchCompanyPolicy'])->name('admin.company_policies.fetch');
    Route::post('/company-policies/save', [AdminController::class, 'saveCompanyPolicy'])->name('admin.company_policies.save');
    Route::post('/company-policies/delete', [AdminController::class, 'deleteCompanyPolicy'])->name('admin.company_policies.delete');


    Route::get('/tickets',
    [AdminController::class, 'ticketList'])->name('admin.ticket_list');
    Route::get('/salary',
    [AdminController::class, 'salaryList'])->name('admin.salary_list');


            Route::get('/driver-earnings',         [AdminController::class, 'driverEarnings'])    ->name('admin.driver.earnings');
        Route::get('/driver-earnings/drivers', [AdminController::class, 'earningsGetDrivers'])->name('admin.earnings.drivers');
        Route::get('/driver-earnings/detail',  [AdminController::class, 'earningsDetail'])    ->name('admin.earnings.detail');
        Route::get('/driver-earnings/company',  [AdminController::class, 'earningsCompany'])    ->name('admin.earnings.company');
        Route::get('earnings/company',  [AdminController::class, 'earningsCompany'])->name('admin.earnings.company');

        Route::get('/admin/maintenance',  [AdminController::class, 'maintenanceSettings'])->name('admin.maintenance');
        Route::post('/admin/maintenance', [AdminController::class, 'maintenanceUpdate'])->name('admin.maintenance.update');

        Route::get('/admin/payments/pending',    [AdminController::class, 'pendingPayments'])->name('admin.pending.payments');
        Route::post('/admin/payments/mark-paid', [AdminController::class, 'markPaymentPaid'])->name('admin.payment.mark.paid');
        Route::get('/admin/payments/history',    [AdminController::class, 'paymentHistory'])->name('admin.payment.history');

         Route::get('/approved-drivers/{id}',
        [AdminController::class, 'approvedDriverDetail'])->name('admin.approved_driver_detail');
        Route::get('/attendance-today/{id}', [AdminController::class, 'attendanceDetail'])->name('admin.attendance_detail');

         Route::get('/emergencies/{id}',
        [AdminController::class, 'emergencyDetail'])->name('admin.emergency_detail');

         Route::get('/tickets/{id}',
        [AdminController::class, 'ticketDetail'])->name('admin.ticket_detail');

        

});

Route::get('/terms-condition', [ApiController::class, 'terms'])->name('terms.page');
Route::get('/about-us', [ApiController::class, 'aboutUs'])->name('about.page');
Route::get('/company-terms', [ManagerController::class, 'companyTerms'])->name('company.terms');


Route::middleware(['auth', 'role:MANAGER'])->group(function () {
    Route::get('/manager/notifications', [ManagerController::class, 'getNotifications'])->name('manager.notifications.list');
    Route::post('/manager/notifications/delete', [ManagerController::class, 'deleteNotification'])->name('manager.notifications.delete');
    Route::get('/manager/notifications/count', [ManagerController::class, 'notificationCount'])->name('manager.notifications.count');
});
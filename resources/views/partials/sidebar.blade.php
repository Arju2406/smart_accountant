<style>
#sidebar {
    height: 100vh;
    overflow-y: auto;
    overflow-x: hidden;
}

.sidebar.collapsed .nav-link {
	margin: 0;
	background-color: transparent;
	padding: 8px 6px !important;
}
</style>
 @php
        $userType     = auth()->user()->user_type ?? 'MANAGER';
        $isAdmin      = $userType === 'ADMIN';
        $isManager    = $userType === 'MANAGER';
        $isSubManager = $userType === 'SUB_MANAGER';
        $isHR         = $userType === 'HR';
    @endphp
<!-- <aside id="sidebar" class="sidebar"> -->
    <aside id="sidebar" class="sidebar {{ $isAdmin ? 'admin-sidebar' : '' }}">

    <div class="logo-area mb-3">
        <a href="{{ $isAdmin ?? false ? route('admin.dashboard') : url('/dashboard') }}"
           class="d-inline-flex">
            <img src="{{ asset('public/images/logo.jpg') }}" width="60" alt="Logo" style="margin-left: -18px;">
        </a>
    </div>

   

    <ul class="nav flex-column">

        <li class="px-4 py-2">
            <small class="nav-text">Main</small>
        </li>

        {{-- ═══════════════════════════════════════════════ --}}
        {{--  ADMIN MENU ONLY                               --}}
        {{-- ═══════════════════════════════════════════════ --}}
        @if($isAdmin)

            <li>
                <a class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="ti ti-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/pending-companies*') ? 'active' : '' }}"
                href="{{ route('admin.pending.companies.list') }}">
                    <i class="ti ti-clock-hour-4"></i>
                    <span class="nav-text">Pending Companies</span>
                </a>
            </li>

           <li>
                <a class="nav-link {{ request()->is('admin/companies*') ? 'active' : '' }}"
                href="{{ route('admin.companies.list') }}">
                    <i class="ti ti-building"></i>
                    <span class="nav-text">Companies</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/drivers*') ? 'active' : '' }}"
                href="{{ route('admin.drivers') }}">
                    <i class="ti ti-steering-wheel"></i>
                    <span class="nav-text">Drivers</span>
                </a>
            </li>
             <li>
    <a class="nav-link {{ request()->is('driver-earnings*') ? 'active' : '' }}"
       href="{{ route('admin.driver.earnings') }}">
        <i class="ti ti-chart-bar"></i>
        <span class="nav-text">Driver Earnings</span>
    </a>
</li>
            <li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#mastersMenu"
       role="button"
       aria-expanded="{{ request()->is('admin/leave-types*') ? 'true' : 'false' }}">

        <span>
            <i class="ti ti-settings"></i>
            <span class="nav-text">Masters</span>
        </span>

        <i class="ti ti-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('admin/leave-types*') ? 'show' : '' }}"
         id="mastersMenu">

        <ul class="nav flex-column ms-4">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/leave-types*') ? 'active' : '' }}"
                   href="{{ route('admin.leave_type.list') }}">
                    <i class="ti ti-calendar-event"></i> Leave Types
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/vehicle-types*') ? 'active' : '' }}"
                href="{{ route('vehicle-type.list') }}">
                    <i class="ti ti-car"></i>
                    <span class="nav-text">Vehicle Types</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/driver-types*') ? 'active' : '' }}"
                href="{{ route('driver-type.list') }}">
                    <i class="ti ti-user-cog"></i>
                    <span class="nav-text">Driver Types</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/complaint-types*') ? 'active' : '' }}"
                   href="{{ route('admin.complaint_types') }}">
                    <i class="ti ti-alert-circle"></i>
                    <span class="nav-text">Complaint Types</span>
                </a>
            </li>
            <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/ticket-types*') ? 'active' : '' }}"
            href="{{ route('admin.ticket_types') }}">
                <i class="ti ti-ticket"></i>
                <span class="nav-text">Ticket Types</span>
            </a>
        </li>
        <!-- <li class="nav-item">
    <a class="nav-link {{ request()->is('admin/countries*') ? 'active' : '' }}"
       href="{{ route('admin.countries.list') }}">
        <i class="ti ti-flag"></i>
        <span class="nav-text">Countries</span>
    </a>
</li> -->
        <li class="nav-item">
    <a class="nav-link {{ request()->is('admin/company-policies*') ? 'active' : '' }}"
       href="{{ route('admin.company_policies.index') }}">
        <i class="ti ti-file-text"></i>
        <span class="nav-text">Company Policies</span>
    </a>
</li>

                </ul>
            </div>
        </li>
        <li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#paymentMenu"
       role="button"
       aria-expanded="{{ request()->is('admin/payments*') ? 'true' : 'false' }}">

        <span>
            <i class="ti ti-credit-card"></i>
            <span class="nav-text">Payment</span>
        </span>

        <i class="ti ti-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('admin/payments*') ? 'show' : '' }}"
         id="paymentMenu">

        <ul class="nav flex-column ms-4">

            <!-- <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/payments/pending') ? 'active' : '' }}"
                   href="{{ route('admin.pending.payments') }}">
                    <i class="ti ti-clock"></i> Pending Payments
                </a>
            </li> -->

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/payments/history') ? 'active' : '' }}"
                   href="{{ route('admin.payment.history') }}">
                    <i class="ti ti-history"></i> Payment History
                </a>
            </li>

        </ul>
    </div>
</li>
        <li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#reportMenu"
       role="button"
       aria-expanded="{{ request()->is('admin/profit-loss*') || request()->is('admin/vehicle-report*') ? 'true' : 'false' }}">

        <span>
            <i class="ti ti-report"></i>
            <span class="nav-text">Reports</span>
        </span>

        <i class="ti ti-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('admin/profit-loss*') || request()->is('admin/vehicle-report*') ? 'show' : '' }}"
         id="reportMenu">

        <ul class="nav flex-column ms-4">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/profit-loss*') ? 'active' : '' }}"
                   href="{{ route('admin.profit.loss') }}">
                    <i class="ti ti-chart-line"></i> Profit & Loss
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/vehicle-report*') ? 'active' : '' }}"
                   href="{{ route('admin.vehicle.report') }}">
                    <i class="ti ti-car"></i> Vehicle 
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/emergencies*') ? 'active' : '' }}"
       href="{{ route('admin.emergency_list') }}">
                    <i class="ti ti-alert-triangle"></i>
        Incident Report
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('salary*') ? 'active' : '' }}"
                   href="{{ route('admin.salary_list') }}">
                    <i class="ti ti-currency-rupee"></i>
                    Salary
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('tickets*') ? 'active' : '' }}"
                   href="{{ route('admin.ticket_list') }}">
                    <i class="ti ti-ticket"></i>
                    Tickets
                </a>
            </li>

        </ul>
    </div>
</li>

            <li>
                <a class="nav-link {{ request()->is('admin/attendance*') ? 'active' : '' }}"
                href="{{ route('admin.attendance') }}">
                    <i class="ti ti-calendar-check"></i>
                    <span class="nav-text">Attendance</span>
                </a>
            </li>

            <li>
                <a class="nav-link {{ request()->is('admin/expense-category*') ? 'active' : '' }}"
                href="{{ route('expense-category.index') }}">
                    <i class="ti ti-list"></i>
                    <span class="nav-text">Expense Categories</span>
                </a>
            </li>
             <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/revenue*') ? 'active' : '' }}"
                href="{{ route('admin.revenue.list') }}">
                    <i class="ti ti-currency-rupee"></i>
                    <span class="nav-text">Revenue</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/expenses*') ? 'active' : '' }}"
                href="{{ route('admin.expense.list') }}">
                    <i class="ti ti-receipt"></i>
                    <span class="nav-text">Expenses</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ request()->is('admin/complaints*') ? 'active' : '' }}"
                href="{{ route('admin.complaints') }}">
                    <i class="ti ti-message-report"></i>
                    <span class="nav-text">Complaints</span>
                </a>
            </li>
            
          

            {{-- Logout --}}
            <!-- <li class="mt-2">
                <a class="nav-link text-danger"
                   href="{{ route('admin.logout') }}"
                   onclick="event.preventDefault();
                            document.getElementById('admin-logout-form').submit();">
                    <i class="ti ti-logout"></i>
                    <span class="nav-text">Logout</span>
                </a>
                <form id="admin-logout-form"
                      action="{{ route('admin.logout') }}"
                      method="POST" style="display:none;">
                    @csrf
                </form>
            </li> -->

        @endif
        {{-- ═══════════════════════════════════════════════ --}}
        {{--  MANAGER / SUB_MANAGER / HR MENU ONLY          --}}
        {{-- ═══════════════════════════════════════════════ --}}
        @if(!$isAdmin)

            <li>
                <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}"
                   href="{{ url('/dashboard') }}">
                    <i class="ti ti-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            {{-- USER MANAGEMENT — MANAGER only --}}
            @if($isManager)
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#userManagementMenu"
                   role="button"
                   aria-expanded="{{ request()->routeIs('manager.list') || request()->is('hr*') ? 'true' : 'false' }}">
                    <span>
                        <i class="ti ti-users"></i>
                        <span class="nav-text">User Management</span>
                    </span>
                    <i class="ti ti-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs('manager.list') || request()->is('hr*') ? 'show' : '' }}"
                     id="userManagementMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('manager.list') ? 'active' : '' }}"
                               href="{{ route('manager.list') }}">
                                <i class="ti ti-user-check"></i> Manager
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('hr*') ? 'active' : '' }}"
                               href="{{ route('hr.list') }}">
                                <i class="ti ti-users"></i> HR
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            {{-- DRIVER LIST ONLY — HR --}}
            @if($isHR)
            <li>
                <a class="nav-link {{ request()->is('hr/drivers/create*') ? 'active' : '' }}"
                           href="{{ route('hr.driver.create') }}">
                    <i class="ti ti-steering-wheel"></i>
                    <span class="nav-text">Add Driver</span>
                </a>
            </li>
            @endif

            {{-- DRIVER MANAGEMENT — MANAGER + SUB_MANAGER --}}
            @if($isManager || $isHR)
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#driverManagementMenu"
                   role="button"
                   aria-expanded="{{ request()->is('approved-drivers*') || request()->is('pending-driver*') ? 'true' : 'false' }}">
                    <span>
                        <i class="ti ti-truck"></i>
                        <span class="nav-text">Driver Management</span>
                    </span>
                    <i class="ti ti-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('approved-drivers*') || request()->is('pending-driver*') ? 'show' : '' }}"
                     id="driverManagementMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('approved-drivers*') ? 'active' : '' }}"
                               href="{{ route('manager.approved_driver_list') }}">
                                <i class="ti ti-steering-wheel"></i> Approved Drivers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('pending-driver*') ? 'active' : '' }}"
                               href="{{ route('manager.pending_driver_approval') }}">
                                <i class="ti ti-user-check"></i> Pending Approval
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('rejected-driver-approval*') ? 'active' : '' }}"
                            href="{{ route('manager.reject_driver_approval') }}">
                                <i class="ti ti-user-minus"></i> Rejected Approval
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif

            {{-- DRIVER LIST ONLY — HR --}}
            @if($isSubManager)
            <li>
                <a class="nav-link {{ request()->is('approved-drivers*') ? 'active' : '' }}"
                   href="{{ route('manager.approved_driver_list') }}">
                    <i class="ti ti-steering-wheel"></i>
                    <span class="nav-text">Driver List</span>
                </a>
            </li>
            @endif

            {{-- ATTENDANCE — ALL --}}
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#attendanceMenu"
                   role="button"
                   aria-expanded="{{ request()->is('attendance*') ? 'true' : 'false' }}">
                    <span>
                        <i class="ti ti-calendar-check"></i>
                        <span class="nav-text">Attendance</span>
                    </span>
                    <i class="ti ti-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('attendance*') ? 'show' : '' }}"
                     id="attendanceMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('attendance-today*') ? 'active' : '' }}"
                               href="{{ route('manager.attendance_today') }}">
                                <i class="ti ti-calendar-check"></i> Today
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('attendance-history*') ? 'active' : '' }}"
                               href="{{ route('manager.attendance_history') }}">
                                <i class="ti ti-calendar-stats"></i> History
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            
            {{-- LEAVE MANAGEMENT — ALL --}}
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#leaveMenu"
                   role="button"
                   aria-expanded="{{ request()->is('leave-pending*') || request()->is('leave-history*') ? 'true' : 'false' }}">
                    <span>
                        <i class="ti ti-hourglass"></i>
                        <span class="nav-text">Leave Management</span>
                    </span>
                    <i class="ti ti-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('leave-pending*') || request()->is('leave-history*') ? 'show' : '' }}"
                     id="leaveMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('leave-pending*') ? 'active' : '' }}"
                               href="{{ route('manager.leave_pending') }}">
                                <i class="ti ti-clock"></i> Pending Leave
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('leave-history*') ? 'active' : '' }}"
                               href="{{ route('manager.leave_history') }}">
                                <i class="ti ti-calendar-stats"></i> Leave History
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- LEAVE PLANNER — MANAGER + HR --}}
            @if($isManager || $isHR)
            <li>
                <a class="nav-link {{ request()->is('leave-planner*') ? 'active' : '' }}"
                   href="{{ route('manager.leave_planner') }}">
                    <i class="ti ti-calendar-plus"></i>
                    <span class="nav-text">Leave Planner</span>
                </a>
            </li>
            @endif

            @if($isHR)
            <li>
                <a class="nav-link {{ request()->is('hr/petrol-expense*') ? 'active' : '' }}"
                href="{{ route('petrol_expense.list') }}">
                    <i class="ti ti-gas-station"></i>
                    <span class="nav-text">Petrol Expense</span>
                </a>
            </li>
            <li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#jobManagementMenu"
       role="button"
       aria-expanded="{{ request()->is('driver-jobs*') ? 'true' : 'false' }}">

        <span>
            <i class="ti ti-briefcase"></i>
            <span class="nav-text">Job Management</span>
        </span>

        <i class="ti ti-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('driver-jobs*') ? 'show' : '' }}"
         id="jobManagementMenu">

        <ul class="nav flex-column ms-4">

            <li class="nav-item">
                <a class="nav-link {{ request()->is('driver-jobs*') ? 'active' : '' }}"
                   href="{{ route('driver_jobs.list') }}">

                    <i class="ti ti-clipboard-list"></i>
                    Assign Jobs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('job-history*') ? 'active' : '' }}"
                href="{{ route('job_history.list') }}">

                    <i class="ti ti-history"></i>
                    Job History
                </a>
            </li>

        </ul>
    </div>
</li>
            @endif

            {{-- VEHICLE MANAGEMENT — MANAGER + SUB_MANAGER --}}
            @if($isManager || $isSubManager)
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center"
                   data-bs-toggle="collapse"
                   href="#vehicleMenu"
                   role="button"
                   aria-expanded="{{ request()->is('vehicle*') || request()->is('company-vehicles*') ? 'true' : 'false' }}">
                    <span>
                        <i class="ti ti-car"></i>
                        <span class="nav-text">Vehicle Management</span>
                    </span>
                    <i class="ti ti-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->is('vehicle*') || request()->is('company-vehicles*') ? 'show' : '' }}"
                     id="vehicleMenu">
                    <ul class="nav flex-column ms-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('vehicle-pending*') ? 'active' : '' }}"
                               href="{{ route('manager.vehicle_pending') }}">
                                <i class="ti ti-car"></i> Pending Approval
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('vehicle-approved*') ? 'active' : '' }}"
                               href="{{ route('manager.vehicle_approved') }}">
                                <i class="ti ti-circle-check"></i> Approved Vehicles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('company-vehicles*') ? 'active' : '' }}"
                               href="{{ route('manager.company_vehicle_list') }}">
                                <i class="ti ti-truck"></i> Company Vehicles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('vehicle-assignment*') ? 'active' : '' }}"
                               href="{{ route('manager.vehicle_assignment') }}">
                                <i class="ti ti-steering-wheel"></i> Vehicle Assignment
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            @endif
            

            {{-- EMERGENCY — MANAGER + SUB_MANAGER --}}
            @if($isManager || $isSubManager)
            <li>
                <a class="nav-link {{ request()->is('emergencies*') ? 'active' : '' }}"
                   href="{{ route('manager.emergency_list') }}">
                    <i class="ti ti-alert-triangle"></i>
                    <span class="nav-text">Incident Report</span>
                </a>
            </li>
            @endif

           

           {{-- SALARY MANAGEMENT — MANAGER + HR --}}
@if($isManager || $isHR)
<li class="nav-item">
    <a class="nav-link d-flex justify-content-between align-items-center"
       data-bs-toggle="collapse"
       href="#salaryManagementMenu"
       role="button"
       aria-expanded="{{ request()->is('salary*') || request()->is('commissions*') || request()->is('salary-dispatch*') || request()->is('payout/pending*') ? 'true' : 'false' }}">
        <span>
            <i class="ti ti-wallet"></i> {{-- ✅ Common icon --}}
            <span class="nav-text">Salary Management</span>
        </span>
        <i class="ti ti-chevron-down"></i>
    </a>

    <div class="collapse {{ request()->is('salary*') || request()->is('commissions*') || request()->is('salary-dispatch*') || request()->is('payout/pending*') ? 'show' : '' }}"
         id="salaryManagementMenu">
        <ul class="nav flex-column ms-4">

            <!-- <li class="nav-item">
                <a class="nav-link {{ request()->is('salary*') ? 'active' : '' }}"
                   href="{{ route('manager.salary_list') }}">
                    <i class="ti ti-cash"></i> {{-- ✅ salary --}}
                    Basic Salary
                </a>
            </li> -->

            @if($isHR)
            <li class="nav-item">
                <a class="nav-link {{ request()->is('commissions*') ? 'active' : '' }}"
                   href="{{ route('commission.list') }}">
                    <i class="ti ti-coins"></i> {{-- ✅ commission --}}
                    OT/Commission
                </a>
            </li>
            @endif

            <li class="nav-item">
                <a class="nav-link {{ request()->is('salary-dispatch') ? 'active' : '' }}"
                   href="{{ route('manager.salary_dispatch') }}">
                    <i class="ti ti-send"></i> {{-- ✅ dispatch --}}
                    Basic Salary
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->is('salary-dispatch/invoice*') ? 'active' : '' }}"
                   href="{{ route('manager.salary_dispatch_invoice_list') }}">
                    <i class="ti ti-file-invoice"></i> {{-- already good --}}
                    Payslip Generator
                </a>
            </li>

            <!-- <li class="nav-item">
                <a class="nav-link {{ request()->is('payout/pending*') ? 'active' : '' }}"
                   href="{{ route('manager.pending_payout_list') }}">
                    <i class="ti ti-hourglass"></i> {{-- ✅ pending --}}
                    Pending Payouts
                </a>
            </li> -->
            <li class="nav-item">
                <a class="nav-link {{ request()->is('salary/history*') ? 'active' : '' }}"
                   href="{{ route('manager.salaryHistory') }}">
                    <i class="ti ti-hourglass"></i> {{-- ✅ pending --}}
                    Salary History
                </a>
            </li>

        </ul>
    </div>
</li>
@endif
 {{-- TICKETS — MANAGER + SUB_MANAGER --}}
            @if($isManager || $isSubManager)
            <li>
                <a class="nav-link {{ request()->is('tickets*') ? 'active' : '' }}"
                   href="{{ route('manager.ticket_list') }}">
                    <i class="ti ti-ticket"></i>
                    <span class="nav-text">Communication Tickets</span>
                </a>
            </li>
            @endif
           

            

        @endif {{-- end !$isAdmin --}}

    </ul>

</aside>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        setTimeout(function () {

            document.querySelectorAll('.toast-custom').forEach(function (toast) {

                toast.classList.remove('show');

                toast.classList.add('fade');

                setTimeout(function () {
                    toast.remove();
                }, 500);

            });

        }, 3000); // 3 seconds

    });
</script>
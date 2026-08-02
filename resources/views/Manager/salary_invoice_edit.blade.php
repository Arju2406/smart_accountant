@extends('layouts.admin_master')

@section('title','Invoice')

@push('styles')
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 13px;
    color: #1e293b;
    background: #f1f5f9;
    padding: 30px 20px;
}

@media print {
    body { background: #fff; padding: 0; }
    .no-print { display: none !important; }
    .invoice-wrapper { box-shadow: none !important; border-radius: 0 !important; }
    @page { size: A4 portrait; margin: 12mm; }
}

.editable-field {
    background: #fffbeb;
    border: 1.5px dashed #f59e0b;
    border-radius: 4px;
    padding: 3px 7px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    min-width: 80px;
    width: 100%;
    transition: border-color .2s, background .2s;
    font-family: 'Segoe UI', Arial, sans-serif;
}
.editable-field:focus {
    outline: none;
    background: #fefce8;
    border-color: #d97706;
    box-shadow: 0 0 0 3px rgba(245,158,11,.15);
}
.editable-field.text-right { text-align: right; }
.editable-field.small { font-size: 12px; font-weight: 400; color: #334155; }
select.editable-field { appearance: auto; cursor: pointer; }

.invoice-wrapper {
    max-width: 780px;
    margin: 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 32px rgba(0,0,0,.10);
    overflow: hidden;
}

.co-header {
    background: #fff;
    text-align: center;
    padding: 16px 28px 10px;
    border-bottom: 2.5px solid #1a5c2a;
}
.co-header .co-name {
    font-size: 28px;
    font-weight: 900;
    color: #b8860b;
    letter-spacing: 1.5px;
    font-family: Georgia, 'Times New Roman', serif;
    text-transform: uppercase;
}
.co-header .co-addr {
    font-size: 12px;
    color: #1e293b;
    margin-bottom: 3px;
}
.co-header .co-contact {
    font-size: 12px;
    color: #1e293b;
}

.employee-strip {
    padding: 14px 28px;
    border-bottom: 1px solid #dbeafe;
}
.emp-row {
    display: grid;
    grid-template-columns: 140px 1fr 140px 1fr;
    gap: 6px 16px;
    margin-bottom: 4px;
}
.emp-row .ef-label { font-size: 12px; color: #334155; font-weight: 600; }
.emp-row .ef-value { font-size: 12px; color: #0f172a; }
.period-row {
    margin-top: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}
.date-range-wrap { display: flex; align-items: center; gap: 6px; }
.date-range-wrap input[type="date"].editable-field { width: 136px; min-width: unset; }

.invoice-body { padding: 22px 28px 26px; }

.section-label {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    border-bottom: 1px solid #cbd5e1;
    padding-bottom: 5px;
    margin-bottom: 8px;
    margin-top: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-label:first-of-type { margin-top: 0; }

.salary-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    table-layout: fixed;
}
.salary-table th {
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    border: 1px solid #cbd5e1;
    background: #f1f5f9;
    padding: 8px 12px;
}
.salary-table th.amount { text-align: right; }

.salary-table td {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    color: #334155;
    vertical-align: middle;
}
.salary-table td.amount {
    text-align: right;
    font-weight: 600;
    color: #0f172a;
}
.salary-table td.hours-cell {
    text-align: center;
    color: #64748b;
    font-size: 12px;
}
.salary-table tr.row-subtotal td { font-weight: 700; background: #f8fafc; }
.salary-table tr.row-deduct td.amount { color: #dc2626; }
.salary-table tr.row-commission td.amount { color: #16a34a; }
.salary-table tr.row-bonus td { background: #f5f3ff; }
.salary-table tr.row-bonus td.amount { color: #7c3aed; }
.salary-table tr.row-net td { color: #000; font-size: 14px; font-weight: 700; }
.salary-table tr.row-net td.amount { color: #1e40af; font-size: 15px; }

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 10px;
    max-width: 500px;
}
.info-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 8px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    gap: 10px;
}
.info-card .ic-label { color: #64748b; }
.info-card .ic-value { font-weight: 700; color: #0f172a; font-size: 13px; min-width: 110px; text-align: right; }

.payment-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 8px;
}
.payment-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 8px 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    gap: 10px;
}
.payment-card .pc-label { color: #64748b; }
.payment-card .pc-value { font-weight: 700; color: #0f172a; font-size: 13px; min-width: 110px; text-align: right; }

.signature-row {
    display: flex;
    justify-content: space-between;
    margin-top: 32px;
    padding: 0 8px;
    gap: 20px;
}
.sig-block {
    flex: 1;
    text-align: center;
}
.sig-block .sig-line {
    border-top: 1.5px solid #334155;
    margin-bottom: 5px;
    margin-top: 40px;
}
.sig-block .sig-name {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
}
.sig-block .sig-role {
    font-size: 11px;
    color: #64748b;
    margin-top: 2px;
}

.invoice-footer {
    padding: 10px 28px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    font-size: 10px;
    color: #94a3b8;
}

.action-bar {
    max-width: 780px;
    margin: 0 auto 14px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    flex-wrap: wrap;
}
.btn-back {
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 8px 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-back:hover { background: #e2e8f0; }
.btn-generate {
    background: #16a34a;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 22px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-generate:hover { background: #15803d; }

.btn-toggle-bonus {
    background: #f5f3ff;
    border: 1.5px dashed #c4b5fd;
    border-radius: 6px;
    padding: 3px 12px;
    font-size: 11px;
    color: #7c3aed;
    font-weight: 600;
    cursor: pointer;
    line-height: 1.6;
}
.btn-toggle-bonus:hover { background: #ede9fe; }
.btn-toggle-bonus.hidden-state {
    background: #fafafa;
    border-color: #d1d5db;
    color: #6b7280;
}
</style>
@endpush

@section('content')

@php
    /*
     * FIELD MAPPING (Edit form):
     *   netBasicVal          = payout->net_salary  (net salary after deductions)
     *   commEffFromVal       = commissionEffectiveFrom  (threshold, e.g. 2300)
     *   storedNetComm        = payout->commission  (net commission already stored)
     *   commInputDisplay     = storedNetComm + commEffFromVal  (gross wallet earnings shown in input)
     *   overtimePayVal       = overtime_pay
     *   bonusVal             = payout->bonus
     *   cashReceivedVal      = cash_received
     *   totalEarningsInit    = netBasic + netComm + overtime + bonus
     *   balanceInit          = totalEarnings - cashReceived
     *   commPaymentInit      = balance - netBasic  (mirrors Excel: F38 = F36 - F37)
     */
    $netBasicVal          = (float)($payout->net_salary ?? 0);
    $commEffFromVal       = (float)($commissionEffectiveFrom ?? 0);
    $storedNetComm        = (float)($commission ?? ($payout->commission ?? 0));
    $commInputDisplay     = $storedNetComm + $commEffFromVal;
    $overtimePayVal       = (float)($overtimePay ?? 0);
    $bonusVal             = (float)($bonus ?? ($payout->bonus ?? 0));
    $cashReceivedVal      = (float)($totalCashReceived ?? 0);
    $showBonusInit        = (int)(old('show_bonus', $bonusVal > 0 ? 1 : 0));
    $totalEarningsInit    = $netBasicVal + $storedNetComm + $overtimePayVal + ($showBonusInit ? $bonusVal : 0);
    $balanceInit          = max(0, $totalEarningsInit - $cashReceivedVal);
    $commPaymentInit      = max(0, $balanceInit - $netBasicVal);
@endphp

<div class="container-fluid px-3 px-lg-4">
{{-- TOAST --}}
<div class="toast-container-custom">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Validation Error --}}
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show toast-custom d-flex align-items-center" role="alert">
        <i class="ti ti-alert-circle fs-5 me-2"></i>
        <div>{{ $errors->first() }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

</div>
<form method="POST" action="{{ route('manager.salary_dispatch_invoice_generate', $payout->id) }}" id="invoiceForm">
@csrf

<div class="action-bar no-print">
    <a href="{{ route('manager.salary_dispatch_invoice_list') }}" class="btn-back">← Back to List</a>
    <button type="submit" class="btn-generate" id="generateBtn">⬇ Save &amp; Generate PDF</button>
</div>

<div class="invoice-wrapper">

    {{-- ── Company Header ── --}}
    <!-- <div class="co-header">
        <div class="co-name">Queen Sheeba Pte. Ltd.</div>
        <div class="co-addr">150 South Bridge Road,#02-25, Fook Hai Building, Singapore 058727</div>
        <div class="co-contact">Tell/Fax:63342453 /H.p:91448909 .Email:info@queensheeba.sg</div>
    </div> -->
    <div class="co-header">
    <div class="co-name">{{ $company->name ?? 'Company Name' }}</div>
    @php
        $addr1 = trim(implode(', ', array_filter([
            $company->door_no ?? null,
            $company->address_line_1 ?? null,
        ])));
        $addr2 = trim(implode(', ', array_filter([
            $company->address_line_2 ?? null,
            $company->zipcode ?? null,
        ])));
    @endphp
    @if($addr1)
    <div class="co-addr">{{ $addr1 }}</div>
    @endif
    @if($addr2)
    <div class="co-addr">{{ $addr2 }}</div>
    @endif
    <div class="co-contact">
        @if($company->fax_no ?? null)Tell/Fax: {{ $company->fax_no }}@endif
        @if($company->hr_no ?? null) &nbsp;/&nbsp;H.p: {{ $company->hr_no }}@endif
        @if($company->email ?? null) &nbsp;.Email: {{ $company->email }}@endif
    </div>
</div>

    {{-- ── Employee Info (matches Excel rows 6–11) ── --}}
    <div class="employee-strip">
        <div class="emp-row">
            <span class="ef-label">Name</span>
            <span class="ef-value">:&nbsp;&nbsp;&nbsp;{{ $driver->name ?? $driver->full_name ?? 'Driver Name' }}</span>
            <span class="ef-label">FIN / ID No</span>
            <span class="ef-value">:&nbsp;&nbsp;&nbsp;{{ $driver->identity_number ?? '—' }}</span>
        </div>
        <div class="emp-row">
            <span class="ef-label">Designation</span>
            <span class="ef-value">:&nbsp;&nbsp;&nbsp;{{ ucfirst(strtolower($driver->user_type ?? 'Driver')) }}</span>
            <span class="ef-label">Date of Join</span>
            <span class="ef-value">:&nbsp;&nbsp;&nbsp;{{ !empty($driver->date_of_join) ? \Carbon\Carbon::parse($driver->date_of_join)->format('d/m/Y') : '—' }}</span>
        </div>
        <div class="period-row">
            <span>Period:</span>
            <div class="date-range-wrap">
                <input type="date" name="period_from" id="period_from"
                       value="{{ old('period_from', isset($effectiveStart) ? \Carbon\Carbon::parse($effectiveStart)->format('Y-m-d') : date('Y-m-01')) }}"
                       class="editable-field small">
                <span>to</span>
                <input type="date" name="period_to" id="period_to"
                       value="{{ old('period_to', isset($countUpTo) ? \Carbon\Carbon::parse($countUpTo)->format('Y-m-d') : date('Y-m-t')) }}"
                       class="editable-field small">
            </div>
        </div>
    </div>

    <div class="invoice-body">

        {{-- ── A. Basic Earning Details ── --}}
        <div class="section-label">A. Basic Earning Details</div>
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width:65%">Description</th>
                    <th class="amount" style="width:35%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Basic Salary ({{ \Carbon\Carbon::create($selYear ?? date('Y'), $selMonth ?? date('m'))->format('m-Y') }})</td>
                    <td class="amount">
                        <input type="number"
                        step="0.01"
                        min="0"
                        name="basic_salary"
                        id="basic_salary"
                        value="{{ old('basic_salary', $payout->basic_salary ?? 0) }}"
                        class="editable-field text-right"
                        oninput="recalc()">
                    </td>
                </tr>
                <tr class="row-subtotal">
                    <td>Gross Salary</td>
                    <td class="amount">
                        <span id="display_gross_salary">
                            {{ number_format($payout->basic_salary ?? 0, 2) }}
                        </span>
                    </td>
                </tr>
                <tr class="row-deduct">
                    <td>Deductions</td>
                    <td class="amount">
                    <span id="display_deduction">
                        {{ number_format(max(0, ($payout->basic_salary ?? 0) - ($payout->net_salary ?? 0)), 2) }}
                    </span>
                </td>
                </tr>
                <tr class="row-subtotal">
                    <td>Net Salary</td>
                    <td class="amount" style="color:#1e40af;">
                        {{ number_format($payout->net_salary ?? 0, 2) }}
                        <input type="hidden" name="net_basic_for_calc" id="net_basic_for_calc" value="{{ $netBasicVal }}">
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- Date of Payment + Mode ── matches Excel rows 19-20 --}}
        <div class="info-grid" style="margin-top:12px;">
            <div class="info-card">
                <span class="ic-label">Date of Payment</span>
                <span class="ic-value">
                    <input type="date" name="paid_at"
                           value="{{ old('paid_at', isset($payout->paid_at) && $payout->paid_at ? \Carbon\Carbon::parse($payout->paid_at)->format('Y-m-d') : '') }}"
                           class="editable-field">
                </span>
            </div>
            <div class="info-card">
                <span class="ic-label">Payment Mode</span>
                <span class="ic-value">
                    <select name="payment_mode" class="editable-field" style="min-width:120px;">
                        <option value="Bank Transfer" {{ old('payment_mode', $paymentMode ?? 'Bank Transfer') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="Cash"          {{ old('payment_mode', $paymentMode ?? '') === 'Cash' ? 'selected' : '' }}>Cash</option>
                    </select>
                </span>
            </div>
        </div>

        {{-- ── B. Commission Earnings ── matches Excel rows 22-25 --}}
        <div class="section-label" style="margin-top:18px;">B. Commission Earnings</div>
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width:65%">Description</th>
                    <th class="amount" style="width:35%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr class="row-commission">
                    {{-- Excel B23: "Total Grab Cash Wallet Earnings" --}}
                    <td>Total Grab Cash Wallet Earnings</td>
                    <td class="amount">
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="commission_amount"
                               id="commission_amount"
                               value="{{ old('commission_amount') }}"
                               class="editable-field text-right"
                               oninput="recalc()">
                    </td>
                </tr>
                <tr>
                    {{-- Excel B24: "Commission Starts after $XXXX" --}}
                    <td>Commission Starts after $<span id="display_comm_eff_from_label">{{ number_format($commEffFromVal, 0) }}</span></td>
                    <td class="amount">
                        {{ number_format($commEffFromVal, 2) }}
                        <input type="hidden" name="commission_effective_from" id="commission_effective_from" value="{{ $commEffFromVal }}">
                    </td>
                </tr>
                <tr class="row-subtotal">
                    {{-- Excel B25: "Net Commission" --}}
                    <td>Net Commission</td>
                    <td class="amount" style="color:#16a34a;" id="display_net_commission">
                        {{ number_format($storedNetComm, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- ── C. Overtime Earnings ── matches Excel rows 27-29 --}}
        <div class="section-label" style="margin-top:18px;">
            C. Overtime Earnings
            (<span id="display_period_from">{{ isset($effectiveStart) ? \Carbon\Carbon::parse($effectiveStart)->format('d-m-Y') : date('01-m-Y') }}</span>
            &nbsp;to&nbsp;
            <span id="display_period_to">{{ isset($countUpTo) ? \Carbon\Carbon::parse($countUpTo)->format('d-m-Y') : date('t-m-Y') }}</span>)
        </div>
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width:45%">Description</th>
                    <th class="amount" style="width:20%">Hours</th>
                    <th class="amount" style="width:35%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    {{-- Excel B28: "Overtime Hours Worked - X Hours" --}}
                    <td>Overtime Hours Worked</td>
                    <td class="hours-cell">
                        <input type="number"
                               step="0.5"
                               min="0"
                               name="overtime_hours"
                               id="overtime_hours"
                               value="{{ old('overtime_hours', $overtimeHours ?? 0) }}"
                               class="editable-field small text-right"
                               style="width:70px;"
                               oninput="recalc()"> Hours
                    </td>
                    <td class="amount">
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="overtime_pay"
                               id="overtime_pay"
                               value="{{ old('overtime_pay', $overtimePayVal) }}"
                               class="editable-field text-right"
                               oninput="recalc()">
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="row-subtotal">
                    <td colspan="2">Total Overtime Pay</td>
                    <td class="amount" id="display_overtime_pay">{{ number_format($overtimePayVal, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- ── D. Bonus (optional) ── --}}
        <div class="section-label" style="margin-top:18px;">
            D. Bonus
            <button type="button"
                    class="btn-toggle-bonus no-print {{ $showBonusInit ? '' : 'hidden-state' }}"
                    id="bonusToggleBtn"
                    onclick="toggleBonus()">
                {{ $showBonusInit ? 'Hide Bonus' : 'Show Bonus' }}
            </button>
            <input type="hidden" name="show_bonus" id="show_bonus" value="{{ $showBonusInit }}">
        </div>

        <div id="bonus_section" style="{{ $showBonusInit ? '' : 'display:none;' }}">
            <table class="salary-table">
                <thead>
                    <tr>
                        <th style="width:65%">Bonus Type</th>
                        <th class="amount" style="width:35%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="row-bonus">
                        <td>
                            <input type="text"
                                   name="bonus_type"
                                   value="{{ old('bonus_type', $bonusType ?? '') }}"
                                   class="editable-field small"
                                   placeholder="e.g. Performance, Festival">
                            <input type="hidden" name="bonus_notes" value="{{ old('bonus_notes', $bonusNotes ?? '') }}">
                        </td>
                        <td class="amount">
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="bonus_amount"
                                   id="bonus_amount"
                                   value="{{ old('bonus_amount', $bonusVal) }}"
                                   class="editable-field text-right"
                                   oninput="recalc()">
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="row-subtotal">
                        <td>Total Bonus</td>
                        <td class="amount" style="color:#7c3aed;" id="display_total_bonus">{{ number_format($bonusVal, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- ── Total Earnings (A+B+C) ── matches Excel row 31-32 --}}
        <div class="section-label" style="margin-top:18px;">Total Earnings</div>
        <table class="salary-table">
            <tbody>
                <tr class="row-net">
                    <td style="width:65%">A+B+C
                        <span style="font-size:11px;font-weight:400;opacity:.7;">(Net Salary + Net Commission + Overtime{{ $showBonusInit ? ' + Bonus' : '' }})</span>
                    </td>
                    <td class="amount" style="width:35%;" id="display_total_earnings">
                        {{ number_format($totalEarningsInit, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
        <input type="hidden" name="net_salary" id="net_salary" value="{{ $totalEarningsInit }}">

        {{-- ── Payment Mode Breakdown ── matches Excel rows 34-38 --}}
        <div class="section-label" style="margin-top:18px;">Payment Mode Breakdown</div>
        <div class="payment-grid">
            <div class="payment-card">
                <span class="pc-label">Total Cash Received</span>
                <span class="pc-value">
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="cash_received"
                           id="cash_received"
                           value="{{ old('cash_received', $cashReceivedVal) }}"
                           class="editable-field text-right"
                           oninput="recalc()">
                </span>
            </div>
            {{-- Excel F36 = F32 - F35 --}}
            <div class="payment-card">
                <span class="pc-label">Balance to be Paid</span>
                <span class="pc-value" id="display_balance">
                    {{ number_format($balanceInit, 2) }}
                </span>
            </div>
            {{-- Excel F37: Basic Payment = net_salary --}}
            <div class="payment-card">
                <span class="pc-label">Basic Payment</span>
                <span class="pc-value" id="display_basic_payment">
                    {{ number_format($netBasicVal, 2) }}
                </span>
            </div>
            {{-- Excel F38: Commission Payment = Balance - Basic --}}
            <div class="payment-card" id="commission_payment_card"
                 style="{{ $storedNetComm > 0 ? 'display:flex;' : 'display:none;' }}">
                <span class="pc-label">Commission Payment</span>
                <span class="pc-value" id="display_comm_payment">
                    {{ number_format($commPaymentInit, 2) }}
                </span>
            </div>
            <div class="payment-card" id="bonus_payment_card"
                 style="{{ ($showBonusInit && $bonusVal > 0) ? 'display:flex;' : 'display:none;' }}">
                <span class="pc-label">Bonus Payment</span>
                <span class="pc-value" id="display_bonus_payment">
                    {{ number_format($bonusVal, 2) }}
                </span>
            </div>
        </div>

        @if(isset($driver->bank_name) && $driver->bank_name)
        <div class="payment-grid" style="margin-top:8px;">
            <div class="payment-card">
                <span class="pc-label">Bank</span>
                <span class="pc-value">{{ $driver->bank_name }}</span>
            </div>
            <div class="payment-card">
                <span class="pc-label">Account No</span>
                <span class="pc-value">{{ $driver->account_number ?? '—' }}</span>
            </div>
        </div>
        @endif

        {{-- ── Notes ── matches Excel rows 40-41 --}}
        <div style="margin-top:16px;font-size:11px;color:#64748b;line-height:1.8;padding:9px 12px;background:#f8fafc;border-radius:6px;border:1px dashed #e2e8f0;">
            * No allowance shall be payable to the Employee unless stated above.<br>
            * Overtime beyond 44 hours per week will be paid at 1.5 times the hourly rate.
        </div>

        {{-- ── Signatures ── matches Excel rows 46+ --}}
        <div class="signature-row">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-role">Received By</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-name">{{ $company->name ?? '' }}</div>
                <div class="sig-role">Paid By</div>
            </div>
        </div>

        <input type="hidden" name="days_in_month"  value="{{ $daysInMonth ?? 30 }}">
        <input type="hidden" name="effective_days" value="{{ $effectiveDays ?? 30 }}">
        <input type="hidden" name="is_prorated"    value="{{ isset($isProrated) && $isProrated ? 1 : 0 }}">

    </div>{{-- /invoice-body --}}

    <div class="invoice-footer">
        <span>Generated on: {{ now()->format('d M Y, h:i A') }}</span>
        <span>{{ $company->name ?? 'Company' }} — System Generated Document</span>
    </div>

</div>{{-- /invoice-wrapper --}}
</form>
</div>

@endsection

@push('scripts')
<script>
// ── Initialise from PHP-rendered values ──────────────────────
const NET_BASIC           = parseFloat(document.getElementById('net_basic_for_calc').value) || 0;
const COMM_EFFECTIVE_FROM = parseFloat(document.getElementById('commission_effective_from').value) || 0;

let bonusVisible = document.getElementById('show_bonus').value === '1';

// ── Period date display ───────────────────────────────────────
document.getElementById('period_from').addEventListener('change', function () {
    const d = this.value ? new Date(this.value + 'T00:00:00') : null;
    document.getElementById('display_period_from').textContent = d
        ? ('0' + d.getDate()).slice(-2) + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + d.getFullYear()
        : '';
});
document.getElementById('period_to').addEventListener('change', function () {
    const d = this.value ? new Date(this.value + 'T00:00:00') : null;
    document.getElementById('display_period_to').textContent = d
        ? ('0' + d.getDate()).slice(-2) + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + d.getFullYear()
        : '';
});

// ── Main recalc ───────────────────────────────────────────────
function recalc() {
    // A — net salary (fixed from DB)
    const netBasic = NET_BASIC;

    const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
setText('display_gross_salary', fmt(basicSalary));

const deduction = Math.max(0, basicSalary - netBasic);
setText('display_deduction', fmt(deduction));
    // B — commission: user enters gross wallet earnings; subtract threshold to get net
    //     Net Commission = Gross Wallet Earnings - Commission Effective From
    const grossWalletEarnings = parseFloat(document.getElementById('commission_amount').value) || 0;
    const netCommission       = Math.max(0, grossWalletEarnings - COMM_EFFECTIVE_FROM);

    // Update "Commission Starts after $X" label
    const labelEl = document.getElementById('display_comm_eff_from_label');
    if (labelEl) labelEl.textContent = Math.round(COMM_EFFECTIVE_FROM).toLocaleString();

    // C — overtime
    const overtimePay = parseFloat(document.getElementById('overtime_pay').value) || 0;

    // D — bonus (only when visible)
    const totalBonus = bonusVisible
        ? (parseFloat(document.getElementById('bonus_amount').value) || 0)
        : 0;

    // Total = Net Salary + Net Commission + Overtime + Bonus  (Excel: F17 + F25 + F29)
    const totalEarnings = netBasic + netCommission + overtimePay + totalBonus;

    const cashReceived = parseFloat(document.getElementById('cash_received').value) || 0;

    // Balance = Total - Cash Received  (Excel: F36 = F32 - F35)
    const balance = Math.max(0, totalEarnings - cashReceived);

    // Commission Payment = Balance - Basic Payment  (Excel: F38 = F36 - F37)
    const commPayment = Math.max(0, balance - netBasic);

    // ── Update hidden field for form submission ──
    document.getElementById('net_salary').value = totalEarnings.toFixed(2);

    // ── Update display spans ──
    setText('display_net_commission',  fmt(netCommission));
    setText('display_overtime_pay',    fmt(overtimePay));
    setText('display_total_bonus',     fmt(totalBonus));
    setText('display_total_earnings',  fmt(totalEarnings));
    setText('display_basic_payment',   fmt(netBasic));
    setText('display_comm_payment',    fmt(commPayment));
    setText('display_bonus_payment',   fmt(totalBonus));
    setText('display_balance',         fmt(balance));

    // Show/hide commission card
    const commCard = document.getElementById('commission_payment_card');
    if (commCard) commCard.style.display = netCommission > 0 ? 'flex' : 'none';

    // Show/hide bonus payment card
    const bonusCard = document.getElementById('bonus_payment_card');
    if (bonusCard) bonusCard.style.display = (bonusVisible && totalBonus > 0) ? 'flex' : 'none';
}

// ── Bonus toggle ──────────────────────────────────────────────
function toggleBonus() {
    bonusVisible = !bonusVisible;
    const section = document.getElementById('bonus_section');
    const btn     = document.getElementById('bonusToggleBtn');
    const hidden  = document.getElementById('show_bonus');
    section.style.display = bonusVisible ? '' : 'none';
    btn.textContent = bonusVisible ? 'Hide Bonus' : 'Show Bonus';
    btn.className   = bonusVisible
        ? 'btn-toggle-bonus no-print'
        : 'btn-toggle-bonus hidden-state no-print';
    hidden.value = bonusVisible ? '1' : '0';
    recalc();
}

// ── Helpers ───────────────────────────────────────────────────
function fmt(n) {
    return Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function setText(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
}

// ── Init ──────────────────────────────────────────────────────
recalc();
</script>
@endpush
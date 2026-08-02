<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salary Dispatch Invoice</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family:'Segoe UI',Arial,sans-serif; font-size:13px; color:#1e293b; background:#f1f5f9; padding:30px 20px; }
@media print {
    body { background:#fff; padding:0; }
    .invoice-wrapper { box-shadow:none !important; border-radius:0 !important; }
    @page { size:A4 portrait; margin:12mm; }
}
.invoice-wrapper { max-width:780px; margin:0 auto; background:#fff; border-radius:12px; box-shadow:0 4px 32px rgba(0,0,0,.10); overflow:hidden; }

/* Header */
.co-header { background:#fff; text-align:center; padding:16px 28px 10px; border-bottom:2.5px solid #1a5c2a; }
.co-header .co-name { font-size:28px; font-weight:900; color:#b8860b; letter-spacing:1.5px; font-family:Georgia,'Times New Roman',serif; text-transform:uppercase; }
.co-header .co-addr { font-size:12px; color:#1e293b; margin-bottom:3px; }
.co-header .co-contact { font-size:12px; color:#1e293b; }

/* Employee strip */
.employee-strip { padding:14px 28px; border-bottom:1px solid #dbeafe; }
.emp-row { display:table; width:100%; margin-bottom:4px; }
.emp-row .emp-cell { display:table-cell; width:50%; font-size:12px; }
.emp-row .emp-cell .ef-label { color:#334155; font-weight:600; }
.emp-row .emp-cell .ef-value { color:#0f172a; }
.period-line { font-size:13px; font-weight:700; color:#0f172a; margin-top:8px; }

/* Body */
.invoice-body { padding:22px 28px 26px; }
.section-label { font-size:13px; font-weight:700; color:#0f172a; border-bottom:1px solid #cbd5e1; padding-bottom:5px; margin-bottom:8px; margin-top:18px; }
.section-label:first-of-type { margin-top:0; }

/* Tables */
.salary-table { width:100%; border-collapse:collapse; font-size:13px; table-layout:fixed; }
.salary-table th { text-align:left; font-size:12px; font-weight:700; color:#334155; border:1px solid #cbd5e1; background:#f1f5f9; padding:8px 12px; }
.salary-table th.amount { text-align:right; }
.salary-table td { padding:8px 12px; border:1px solid #e2e8f0; color:#334155; vertical-align:middle; }
.salary-table td.amount { text-align:right; font-weight:600; color:#0f172a; }
.salary-table td.hours-cell { text-align:center; color:#64748b; font-size:12px; }
.salary-table tr.row-subtotal td { font-weight:700; background:#f8fafc; }
.salary-table tr.row-deduct td.amount { color:#dc2626; }
.salary-table tr.row-commission td.amount { color:#16a34a; }
.salary-table tr.row-bonus td { background:#f5f3ff; }
.salary-table tr.row-bonus td.amount { color:#7c3aed; }
.salary-table tr.row-net td { color:#000; font-size:14px; font-weight:700; }
.salary-table tr.row-net td.amount { color:#1e40af; font-size:15px; }

/* Date/Mode cards */
.info-pair { display:flex; gap:8px; margin-top:12px; max-width:500px; }
.info-card { flex:1; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 12px; display:flex; justify-content:space-between; align-items:center; font-size:12px; gap:10px; }
.info-card .ic-label { color:#64748b; }
.info-card .ic-value { font-weight:700; color:#0f172a; font-size:13px; text-align:right; }

/* Signatures */
.signature-row { display:table; width:100%; table-layout:fixed; margin-top:48px; }
.sig-block { display:table-cell; width:50%; text-align:center; padding:0 24px; vertical-align:bottom; }
.sig-spacer { height:50px; }
.sig-line { border-top:1.5px solid #334155; margin-bottom:5px; }
.sig-name { font-size:13px; font-weight:700; color:#0f172a; }
.sig-role { font-size:11px; color:#64748b; margin-top:2px; }

/* Footer */
.invoice-footer { padding:10px 28px; background:#f8fafc; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; font-size:10px; color:#94a3b8; }
</style>
</head>
<body>
@php
    $driverName = $driver->name ?? $driver->full_name ?? 'Driver Name';

    // EXACTLY follow edit blade flow
    $basicSalary       = (float) ($payout->basic_salary ?? 0);
    $grossSalary       = (float) ($payout->basic_salary ?? 0);

   $netBasicSalary = (float) ($payout->net_salary ?? 0);

    $deductions        = (float) max(0, $grossSalary - $netBasicSalary);

    $commEffFrom       = (float) ($commissionEffectiveFrom ?? 0);
$rawCommission    = (float) ($payout->commission ?? 0);

$commissionAmount = max(0, $rawCommission - $commEffFrom);
$grossWalletEntered = (float) ($payout->commission ?? 0);

    $bonusAmount       = (float) ($bonus ?? ($payout->bonus ?? 0));
    $overtimeHoursVal  = (float) ($overtimeHours ?? 0);
    $overtimePayVal    = (float) ($overtimePay ?? 0);
    $cashReceived      = (float) ($totalCashReceived ?? 0);
    $paymentModeValue  = $paymentMode ?? ($payout->payment_mode ?? 'Bank Transfer');
    $showBonusSection  = ((isset($showBonus) ? (int) $showBonus : ($bonusAmount > 0 ? 1 : 0)) == 1);

    // Same total flow as edit blade
    $totalEarnings = $netBasicSalary + $commissionAmount + $overtimePayVal + ($showBonusSection ? $bonusAmount : 0);

    $balanceToBePaid = max(0, $totalEarnings - $cashReceived);
    $commPayment     = max(0, $balanceToBePaid - $netBasicSalary);
@endphp

<div class="invoice-wrapper">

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

    <div class="employee-strip">
        <div class="emp-row">
            <div class="emp-cell">
                <span class="ef-label">Name</span>
                <span class="ef-value">&nbsp;:&nbsp;&nbsp;&nbsp;{{ $driverName }}</span>
            </div>
            <div class="emp-cell">
                <span class="ef-label">FIN / ID No</span>
                <span class="ef-value">&nbsp;:&nbsp;&nbsp;&nbsp;{{ $driver->identity_number ?? '—' }}</span>
            </div>
        </div>
        <div class="emp-row">
            <div class="emp-cell">
                <span class="ef-label">Designation</span>
                <span class="ef-value">&nbsp;:&nbsp;&nbsp;&nbsp;{{ ucfirst(strtolower($driver->user_type ?? 'Driver')) }}</span>
            </div>
            <div class="emp-cell">
                <span class="ef-label">Date of Join</span>
                <span class="ef-value">&nbsp;:&nbsp;&nbsp;&nbsp;{{ !empty($driver->date_of_join) ? \Carbon\Carbon::parse($driver->date_of_join)->format('d/m/Y') : '—' }}</span>
            </div>
        </div>
        <div class="period-line">
            Period:&nbsp;
            {{ !empty($effectiveStart) ? \Carbon\Carbon::parse($effectiveStart)->format('d-m-Y') : '—' }}
            &nbsp;to&nbsp;
            {{ !empty($countUpTo) ? \Carbon\Carbon::parse($countUpTo)->format('d-m-Y') : '—' }}
        </div>
    </div>

    <div class="invoice-body">

        {{-- A. Basic Earning Details --}}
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
                    <td class="amount">{{ number_format($basicSalary, 2) }}</td>
                </tr>
                <tr class="row-subtotal">
                    <td>Gross Salary</td>
                    <td class="amount">{{ number_format($grossSalary, 2) }}</td>
                </tr>
                <tr class="row-deduct">
                    <td>Deductions</td>
                    <td class="amount">{{ number_format($deductions, 2) }}</td>
                </tr>
                <tr class="row-subtotal">
                    <td>Net Salary</td>
                    <td class="amount" style="color:#1e40af;">{{ number_format($netBasicSalary, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="info-pair">
            <div class="info-card">
                <span class="ic-label">Date of Payment</span>
                <span class="ic-value">{{ !empty($payout->paid_at) ? \Carbon\Carbon::parse($payout->paid_at)->format('d/m/Y') : '—' }}</span>
            </div>
            <div class="info-card">
                <span class="ic-label">Payment Mode</span>
                <span class="ic-value">{{ $paymentModeValue }}</span>
            </div>
        </div>

        {{-- B. Commission Earnings --}}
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
                    <td>Total Grab Cash Wallet Earnings</td>
                    <td class="amount">{{ number_format($grossWalletEntered, 2) }}</td>
                </tr>
                <tr>
                    <td>Commission Starts after ${{ number_format($commEffFrom, 0) }}</td>
                    <td class="amount">{{ number_format($commEffFrom, 2) }}</td>
                </tr>
                <tr class="row-subtotal">
                    <td>Net Commission</td>
                    <td class="amount" style="color:#16a34a;">{{ number_format($commissionAmount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- C. Overtime Earnings --}}
        <div class="section-label" style="margin-top:18px;">
            C. Overtime Earnings
            ({{ !empty($effectiveStart) ? \Carbon\Carbon::parse($effectiveStart)->format('d-m-Y') : '—' }}
            &nbsp;to&nbsp;
            {{ !empty($countUpTo) ? \Carbon\Carbon::parse($countUpTo)->format('d-m-Y') : '—' }})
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
                    <td>Overtime Hours Worked</td>
                    <td class="hours-cell">{{ number_format($overtimeHoursVal, 2) }} Hours</td>
                    <td class="amount">{{ number_format($overtimePayVal, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="row-subtotal">
                    <td colspan="2">Total Overtime Pay</td>
                    <td class="amount">{{ number_format($overtimePayVal, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- D. Bonus --}}
        @if($showBonusSection && $bonusAmount > 0)
        <div class="section-label" style="margin-top:18px;">D. Bonus</div>
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width:65%">Bonus Type</th>
                    <th class="amount" style="width:35%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr class="row-bonus">
                    <td>{{ $bonusType ?? 'Bonus' }}</td>
                    <td class="amount">{{ number_format($bonusAmount, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="row-subtotal">
                    <td>Total Bonus</td>
                    <td class="amount" style="color:#7c3aed;">{{ number_format($bonusAmount, 2) }}</td>
                </tr>
            </tfoot>
        </table>
        @endif

        {{-- Total Earnings --}}
        <div class="section-label" style="margin-top:18px;">Total Earnings</div>
        <table class="salary-table">
            <tbody>
                <tr class="row-net">
                    <td style="width:65%">
                        Total Earnings
                    
                    </td>
                    <td class="amount" style="width:35%;">{{ number_format($totalEarnings, 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Payment Mode Breakdown --}}
        <div class="section-label" style="margin-top:90px;">Payment Mode Breakdown</div>
        <table class="salary-table">
            <thead>
                <tr>
                    <th style="width:65%">Description</th>
                    <th class="amount" style="width:35%">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Cash Received</td>
                    <td class="amount">{{ number_format($cashReceived, 2) }}</td>
                </tr>
                <tr class="row-subtotal">
                    <td>Balance to be Paid</td>
                    <td class="amount">{{ number_format($balanceToBePaid, 2) }}</td>
                </tr>
                <tr>
                    <td>Basic Payment</td>
                    <td class="amount">{{ number_format($netBasicSalary, 2) }}</td>
                </tr>
                @if($commissionAmount > 0)
                <tr>
                    <td>Commission Payment</td>
                    <td class="amount">{{ number_format($commissionAmount, 2) }}</td>
                </tr>
                @endif
                @if($showBonusSection && $bonusAmount > 0)
                <tr>
                    <td>Bonus Payment</td>
                    <td class="amount">{{ number_format($bonusAmount, 2) }}</td>
                </tr>
                @endif
                @if($overtimePayVal > 0)
                <tr>
                    <td>Overtime Payment</td>
                    <td class="amount">{{ number_format($overtimePayVal, 2) }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        @if(!empty($payout->note))
        <div style="margin-top:14px;">
            <div class="section-label">Note</div>
            <div style="padding:9px 12px;background:#fff8dc;border-radius:6px;border:1px solid #e2e8f0;font-size:12px;color:#334155;white-space:pre-line;">{!! nl2br(e($payout->note)) !!}</div>
        </div>
        @endif

        <div style="margin-top:16px;font-size:11px;color:#64748b;line-height:1.8;padding:9px 12px;background:#f8fafc;border-radius:6px;border:1px dashed #e2e8f0;">
            * No allowance shall be payable to the Employee unless stated above.<br>
            * Overtime beyond 44 hours per week will be paid at 1.5 times the hourly rate.
        </div>

        <div class="signature-row">
            <div class="sig-block">
                <div class="sig-spacer"></div>
                <div class="sig-line"></div>
                <div class="sig-role">Received By</div>
            </div>
            <div class="sig-block">
                <div class="sig-spacer"></div>
                <div class="sig-name">{{ $company->name ?? '' }}</div>
                <div class="sig-role">Paid By</div>
            </div>
        </div>

    </div>

    <div class="invoice-footer">
        <span>Generated on: {{ now()->format('d M Y, h:i A') }}</span>
        <span>{{ $company->name ?? 'Company' }} &mdash; System Generated Document</span>
    </div>

</div>
</body>
</html>
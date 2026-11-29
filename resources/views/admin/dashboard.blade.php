@extends('layouts.admin')

@section('title', 'PayWise - Payroll Dashboard')
@section('page_title', 'Payroll Dashboard')

@section('header_actions')
    <button
        type="button"
        onclick="openInfoModal('Export Report', 'Exporting summary payroll report (PDF / Excel) for Nov 1 – Nov 15, 2026.')"
        class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200 hover:text-white transition-colors cursor-pointer"
    >
        Export report
    </button>
    <button
        type="button"
        onclick="openInfoModal('Run Payroll', 'Ready to calculate gross pay, statutory deductions, and net pay for 248 employees.')"
        class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer"
    >
        Run payroll
    </button>
@endsection

@section('content')
    <!-- Top 4 KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <div
            onclick="openInfoModal('Total Employees', '172 Teaching staff and 76 Non-teaching staff currently active on payroll.')"
            class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors cursor-pointer"
        >
            <p class="text-xs text-slate-400 font-medium">Total employees</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">248</p>
            <p class="text-[11px] text-slate-400 mt-2.5">Teaching 172 &middot; Non-teaching 76</p>
        </div>

        <div
            onclick="openInfoModal('Net Payroll This Period', 'Total net pay across all active staff is ₱2.58M (+1.2% vs last period).')"
            class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors cursor-pointer"
        >
            <p class="text-xs text-slate-400 font-medium">Net payroll this period</p>
            <p class="text-[28px] font-bold text-emerald-400 mt-1.5 leading-none font-mono">₱2.58M</p>
            <p class="text-[11px] text-emerald-400 font-medium mt-2.5">+1.2% vs last period</p>
        </div>

        <div
            onclick="openInfoModal('Total Deductions', 'Combined tax and contributions for this period: ₱412K.')"
            class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors cursor-pointer"
        >
            <p class="text-xs text-slate-400 font-medium">Total deductions</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">₱412K</p>
            <p class="text-[11px] text-slate-400 mt-2.5">Tax and contributions</p>
        </div>

        <div
            onclick="openInfoModal('Pending Approvals', '12 items awaiting review, with 5 needing action today.')"
            class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors cursor-pointer"
        >
            <p class="text-xs text-slate-400 font-medium">Pending approvals</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">12</p>
            <p class="text-[11px] text-amber-400 font-medium mt-2.5">5 need action today</p>
        </div>
    </section>

    <!-- Middle Row: Payroll Trend Chart + Smart Alerts -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
        <div class="lg:col-span-7 bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-sm font-bold text-white">Payroll trend (click a bar)</h2>
                <span class="text-[11px] text-slate-400">Net pay, ₱ millions</span>
            </div>

            @php
                $bars = [
                    ['period' => 'Aug 1–15',  'value' => 2.41, 'height' => 115, 'selected' => false, 'dark' => false],
                    ['period' => 'Aug 16–31', 'value' => 2.44, 'height' => 122, 'selected' => false, 'dark' => false],
                    ['period' => 'Sep 1–15',  'value' => 2.46, 'height' => 128, 'selected' => false, 'dark' => false],
                    ['period' => 'Sep 16–30', 'value' => 2.52, 'height' => 140, 'selected' => false, 'dark' => false],
                    ['period' => 'Oct 1–15',  'value' => 2.55, 'height' => 148, 'selected' => true,  'dark' => false],
                    ['period' => 'Oct 16–31', 'value' => 2.58, 'height' => 156, 'selected' => true,  'dark' => true],
                ];
            @endphp

            <div class="grid grid-cols-6 gap-2.5 items-end pt-3 pb-1">
                @foreach ($bars as $bar)
                    <button
                        type="button"
                        onclick="openInfoModal('Period: {{ $bar['period'] }}', 'Net payroll for {{ $bar['period'] }} was ₱{{ number_format($bar['value'], 2) }}M.')"
                        class="flex flex-col items-center p-2 rounded-lg transition-all cursor-pointer focus:outline-none {{ $bar['selected'] ? 'ring-1 ring-emerald-400/50 bg-emerald-950/30' : 'hover:bg-slate-800/60' }}"
                    >
                        <span class="text-[11px] font-mono font-medium text-slate-300 mb-1.5">
                            {{ number_format($bar['value'], 2) }}
                        </span>
                        <div
                            style="height: {{ $bar['height'] }}px;"
                            class="w-10 sm:w-12 rounded-t-md transition-colors {{ $bar['dark'] ? 'bg-emerald-400 shadow-lg shadow-emerald-500/20' : 'bg-emerald-500/45 border border-emerald-400/40' }}"
                        ></div>
                        <span class="text-[11px] text-slate-400 mt-2.5 whitespace-nowrap">
                            {{ $bar['period'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Smart alerts</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/30">
                    4 active
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                <div
                    onclick="openInfoModal('Payroll Deadline', 'Nov 15 cut-off is in 3 days. Ensure overtime and adjustments are submitted.')"
                    class="p-3 rounded-lg bg-amber-500/10 border border-amber-500/25 border-l-4 border-l-amber-400 cursor-pointer hover:bg-amber-500/15 transition-colors"
                >
                    <p class="font-bold text-white">Payroll deadline in 3 days</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Nov 15 cut-off for this period.</p>
                </div>

                <div
                    onclick="openInfoModal('Missing Attendance Records', '7 employees are missing time logs for the current cycle.')"
                    class="p-3 rounded-lg bg-rose-500/10 border border-rose-500/25 border-l-4 border-l-rose-400 cursor-pointer hover:bg-rose-500/15 transition-colors"
                >
                    <p class="font-bold text-white">7 missing attendance records</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Payroll can't finalize until resolved.</p>
                </div>

                <div
                    onclick="openInfoModal('Validation Errors', '5 employee records have incomplete IDs or mismatched deductions.')"
                    class="p-3 rounded-lg bg-rose-500/10 border border-rose-500/25 border-l-4 border-l-rose-500 cursor-pointer hover:bg-rose-500/15 transition-colors"
                >
                    <p class="font-bold text-white">5 validation errors</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Incomplete IDs and mismatched deductions.</p>
                </div>

                <div
                    onclick="openInfoModal('Approvals Pending', '12 leave, overtime, and adjustment requests await approval.')"
                    class="p-3 rounded-lg bg-sky-500/10 border border-sky-500/25 border-l-4 border-l-sky-400 cursor-pointer hover:bg-sky-500/15 transition-colors"
                >
                    <p class="font-bold text-white">12 approvals pending</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Leave, overtime and adjustments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Row: Payroll by Department + Pending Approvals -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-6 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-white mb-4">Payroll by department</h2>

                <div class="space-y-4 text-xs">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-slate-300 font-medium">Teaching staff</span>
                            <span class="font-mono font-semibold text-emerald-400">₱1.62M</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-emerald-400" style="width: 66%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-slate-300 font-medium">Administrative</span>
                            <span class="font-mono font-semibold text-white">₱0.51M</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-500" style="width: 21%;"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-slate-300 font-medium">Support &amp; maintenance</span>
                            <span class="font-mono font-semibold text-white">₱0.45M</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full rounded-full bg-amber-400" style="width: 18%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 pt-6 mt-4 border-t border-slate-800/80">
                <a
                    href="{{ route('admin.payslips') }}"
                    class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors"
                >
                    Generate payslips
                </a>
                <a
                    href="{{ route('admin.employees') }}"
                    class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors"
                >
                    Add employee
                </a>
                <a
                    href="{{ route('admin.attendance') }}"
                    class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors"
                >
                    Review attendance
                </a>
            </div>
        </div>

        <div class="lg:col-span-6 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Pending approvals</h2>
                <a
                    href="{{ route('admin.attendance') }}"
                    class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors"
                >
                    View all
                </a>
            </div>

            <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-2.5 px-4">Employee</th>
                            <th class="py-2.5 px-4">Request</th>
                            <th class="py-2.5 px-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-slate-300">
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3 px-4 font-medium text-white">[Employee name]</td>
                            <td class="py-3 px-4 text-slate-400">Overtime, 6 hrs</td>
                            <td class="py-3 px-4 text-right">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                    Pending
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3 px-4 font-medium text-white">[Employee name]</td>
                            <td class="py-3 px-4 text-slate-400">Sick leave, 2 days</td>
                            <td class="py-3 px-4 text-right">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                    Pending
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3 px-4 font-medium text-white">[Employee name]</td>
                            <td class="py-3 px-4 text-slate-400">Salary adjustment</td>
                            <td class="py-3 px-4 text-right">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-orange-500/10 text-orange-400 border border-orange-500/30">
                                    In review
                                </span>
                            </td>
                        </tr>
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3 px-4 font-medium text-white">[Employee name]</td>
                            <td class="py-3 px-4 text-slate-400">Loan deduction</td>
                            <td class="py-3 px-4 text-right">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">
                                    Pending
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
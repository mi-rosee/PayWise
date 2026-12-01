@extends('layouts.management')

@section('title', 'PayWise - Payroll Dashboard')
@section('page_title', 'Payroll Dashboard')

@section('header_actions')
    <a href="{{ route('management.reports.export', ['type' => 'payroll-summary', 'period' => $period->id]) }}"
       class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200 hover:text-white transition-colors">
        Export report
    </a>
@endsection

@section('content')
@php
    // ₱ amounts in a compact form: ₱2.58M / ₱412.0K / ₱950.00
    $short = fn ($v) => $v >= 1000000 ? '₱' . number_format($v / 1000000, 2) . 'M' : ($v >= 1000 ? '₱' . number_format($v / 1000, 1) . 'K' : '₱' . number_format($v, 2));
    $tone = [
        'amber' => ['bg-amber-500/10 border-amber-500/25 border-l-amber-400', 'hover:bg-amber-500/15'],
        'rose'  => ['bg-rose-500/10 border-rose-500/25 border-l-rose-400',   'hover:bg-rose-500/15'],
        'sky'   => ['bg-sky-500/10 border-sky-500/25 border-l-sky-400',     'hover:bg-sky-500/15'],
    ];
    $deptColors = ['bg-emerald-400', 'bg-indigo-500', 'bg-amber-400', 'bg-sky-400', 'bg-rose-400'];
@endphp

    <!-- Top 4 KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
        <a href="{{ route('management.payroll.processing') }}" class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors">
            <p class="text-xs text-slate-400 font-medium">Total employees</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">{{ $activeCount }}</p>
            <p class="text-[11px] text-slate-400 mt-2.5">Active on payroll &middot; {{ $departmentCount }} {{ \Illuminate\Support\Str::plural('department', $departmentCount) }}</p>
        </a>

        <a href="{{ route('management.payroll.processing') }}" class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors">
            <p class="text-xs text-slate-400 font-medium">Net payroll this period</p>
            <p class="text-[28px] font-bold text-emerald-400 mt-1.5 leading-none font-mono">{{ $short($net) }}</p>
            @if ($netChange === null)
                <p class="text-[11px] text-slate-400 mt-2.5">{{ $slipCount ? 'No previous period to compare' : 'Payroll not run yet' }}</p>
            @else
                <p class="text-[11px] font-medium mt-2.5 {{ $netChange >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ $netChange >= 0 ? '+' : '' }}{{ number_format($netChange, 1) }}% vs last period
                </p>
            @endif
        </a>

        <a href="{{ route('management.reports.export', ['type' => 'deductions', 'period' => $period->id]) }}" class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg hover:border-emerald-500/40 transition-colors">
            <p class="text-xs text-slate-400 font-medium">Total deductions</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">{{ $short($deductions) }}</p>
            <p class="text-[11px] text-slate-400 mt-2.5">Tax and contributions &middot; download CSV</p>
        </a>

        <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
            <p class="text-xs text-slate-400 font-medium">Pending approvals</p>
            <p class="text-[28px] font-bold text-white mt-1.5 leading-none font-mono">{{ $pendingCount }}</p>
            <p class="text-[11px] font-medium mt-2.5 {{ $pendingSoon ? 'text-amber-400' : 'text-slate-400' }}">
                {{ $pendingSoon ? $pendingSoon . ' start within 3 days' : 'Nothing urgent' }}
            </p>
        </div>
    </section>

    <!-- Middle Row: Payroll Trend Chart + Smart Alerts -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
        <div class="lg:col-span-7 bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-sm font-bold text-white">Payroll trend</h2>
                <span class="text-[11px] text-slate-400">Net pay per period</span>
            </div>

            <div class="grid grid-cols-6 gap-2.5 items-end pt-3 pb-1">
                @foreach ($trend as $bar)
                    @php $h = $bar['value'] > 0 ? max(8, (int) round($bar['value'] / $trendMax * 156)) : 4; @endphp
                    <div class="flex flex-col items-center p-2 rounded-lg" title="Net payroll {{ $bar['label'] }}: ₱{{ number_format($bar['value'], 2) }}">
                        <span class="text-[11px] font-mono font-medium text-slate-300 mb-1.5">{{ $bar['value'] > 0 ? $short($bar['value']) : '—' }}</span>
                        <div style="height: {{ $h }}px;"
                             class="w-10 sm:w-12 rounded-t-md {{ $bar['current'] ? 'bg-emerald-400 shadow-lg shadow-emerald-500/20' : 'bg-emerald-500/45 border border-emerald-400/40' }}"></div>
                        <span class="text-[11px] text-slate-400 mt-2.5 whitespace-nowrap">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Smart alerts</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ count($alerts) ? 'bg-rose-500/10 text-rose-400 border-rose-500/30' : 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' }}">
                    {{ count($alerts) ? count($alerts) . ' active' : 'All clear' }}
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                @forelse ($alerts as $a)
                    <div class="p-3 rounded-lg border border-l-4 transition-colors {{ $tone[$a['tone']][0] }} {{ $tone[$a['tone']][1] }}">
                        <p class="font-bold text-white">{{ $a['title'] }}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $a['text'] }}</p>
                    </div>
                @empty
                    <p class="text-slate-400">No issues detected for this period.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bottom Row: Payroll by Department + Pending Approvals -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-6 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-white mb-4">Payroll by department</h2>
                <div class="space-y-4 text-xs">
                    @forelse ($byDept as $i => $d)
                        @php $pct = round($d->total / $deptTotal * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-slate-300 font-medium">{{ $d->dept }}</span>
                                <span class="font-mono font-semibold {{ $i === 0 ? 'text-emerald-400' : 'text-white' }}">{{ $short($d->total) }} <span class="text-slate-500 font-normal">({{ $pct }}%)</span></span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full {{ $deptColors[$i % count($deptColors)] }}" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400">Run payroll to see the department breakdown.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 pt-6 mt-4 border-t border-slate-800/80">
                <a href="{{ route('management.payroll.processing') }}" class="px-3.5 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold transition-colors">Payroll processing</a>
                <a href="{{ route('management.reports.export', ['type' => 'payroll-summary', 'period' => $period->id]) }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors">Payroll summary CSV</a>
                <a href="{{ route('management.reports.export', ['type' => 'attendance', 'period' => $period->id]) }}" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-medium text-slate-200 hover:text-white transition-colors">Attendance CSV</a>
            </div>
        </div>

        <div class="lg:col-span-6 bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Pending approvals</h2>
                <span class="text-[11px] text-slate-400">{{ $pendingCount }} total &middot; leave requests</span>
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
                        @forelse ($pendingList as $l)
                            <tr class="hover:bg-slate-900/80 transition-colors">
                                <td class="py-3 px-4 font-medium text-white">{{ $l->employee->full_name }}</td>
                                <td class="py-3 px-4 text-slate-400">{{ $l->leave_type }}, {{ $l->days + 0 }} {{ \Illuminate\Support\Str::plural('day', $l->days) }}</td>
                                <td class="py-3 px-4 text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">Pending</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-6 px-4 text-center text-slate-500">No pending requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-[11px] text-slate-500 mt-3">Leave requests are approved by HR / Admin.</p>
        </div>
    </section>
@endsection

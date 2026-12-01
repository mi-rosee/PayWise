@extends('layouts.admin')

@section('title', 'PayWise - Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Active employees</p>
                <p class="text-lg font-bold text-white mt-1.5">{{ $activeCount }}</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Gross payroll ({{ $period->label }})</p>
                <p class="text-lg font-bold text-white mt-1.5 font-mono">₱{{ number_format($totalGross, 2) }}</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Net payroll</p>
                <p class="text-lg font-bold text-emerald-400 mt-1.5 font-mono">₱{{ number_format($totalNet, 2) }}</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pending leave requests</p>
                <p class="text-lg font-bold text-amber-400 mt-1.5">{{ $pendingCount }}</p>
            </div>
        </div>

        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-white">Pay period status</h2>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-500/10 text-sky-400 border border-sky-500/30">{{ $period->status }}</span>
            </div>
            <p class="text-xs text-slate-400">{{ $period->label }} &middot; {{ $slipCount }} payslip record(s) &middot; Total deductions
                <span class="font-mono text-rose-400">₱{{ number_format($totalDeduct, 2) }}</span></p>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.payroll.processing') }}" class="inline-block mt-4 px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold transition-colors">Go to payroll processing</a>
            @endif
        </section>

        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
            <h2 class="text-sm font-bold text-white mb-4">Latest pending leave requests</h2>
            @forelse ($pendingLeaves as $leave)
                <div class="flex flex-wrap justify-between gap-2 py-2.5 border-b border-slate-800/70 text-xs">
                    <span class="font-medium text-white">{{ $leave->employee->full_name }}</span>
                    <span class="text-slate-400">{{ $leave->leave_type }} &middot; {{ \Carbon\Carbon::parse($leave->start_date)->format('M j') }}–{{ \Carbon\Carbon::parse($leave->end_date)->format('M j, Y') }} ({{ $leave->days + 0 }} d)</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">No pending requests.</p>
            @endforelse
            @if ($pendingCount && auth()->user()->isAdmin())
                <a href="{{ route('admin.attendance') }}" class="inline-block mt-3 text-xs text-emerald-400 hover:underline">Review requests →</a>
            @endif
        </section>
    </div>
@endsection

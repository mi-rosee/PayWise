@extends('layouts.employee')

@section('title', 'PayWise - My Dashboard')
@section('page_title', 'My Dashboard')

@section('content')
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Current Pay Period</p>
                <p class="text-lg font-bold text-white mt-1.5">{{ \App\Models\PayrollPeriod::currentLabel() }}</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Latest Net Pay</p>
                <p class="text-lg font-bold text-emerald-400 mt-1.5 font-mono">
                    {{ $lastNetPay !== null ? '₱' . number_format($lastNetPay, 2) : 'No payslip yet' }}
                </p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Leave Balance</p>
                <p class="text-lg font-bold text-white mt-1.5">{{ $leaveBalance + 0 }} Days Remaining</p>
            </div>
        </div>
    </div>
@endsection

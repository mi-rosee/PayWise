@extends('layouts.admin')

@section('title', 'PayWise - Payroll Processing')
@section('page_title', 'Payroll Processing')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Run, review and lock payroll for each pay period.</p>

        <div class="mb-5">
            <button
                type="button"
                onclick="openInfoModal('Run Payroll', 'Computing gross earnings, deductions, and net pay for Nov 1 – Nov 15, 2026.')"
                class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer"
            >
                Run payroll
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th>
                        <th class="py-3 px-4">Gross</th>
                        <th class="py-3 px-4">Deductions</th>
                        <th class="py-3 px-4">Net</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 font-mono">₱[amount]</td>
                        <td class="py-3.5 px-4 font-mono text-rose-400">₱[amount]</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱[amount]</td>
                    </tr>
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 font-mono">₱[amount]</td>
                        <td class="py-3.5 px-4 font-mono text-rose-400">₱[amount]</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱[amount]</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
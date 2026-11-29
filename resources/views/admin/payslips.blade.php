@extends('layouts.admin')

@section('title', 'PayWise - Payslips')
@section('page_title', 'Payslips')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Generate payslips and notify employees.</p>

        <div class="mb-5">
            <button
                type="button"
                onclick="openInfoModal('Generate Payslips', 'Generating digital payslips and sending notifications for Nov 1 – Nov 15, 2026.')"
                class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer"
            >
                Generate payslips
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th>
                        <th class="py-3 px-4">Period</th>
                        <th class="py-3 px-4">Net pay</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 text-slate-400">Nov 1–15</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱[amount]</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                Generated
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 text-slate-400">Nov 1–15</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱[amount]</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-500/10 text-sky-400 border border-sky-500/30">
                                Sent
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
@extends('layouts.admin')

@section('title', 'PayWise - Attendance & Leave')
@section('page_title', 'Attendance & Leave')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Track daily attendance, lates, absences and leave balances.</p>

        <div class="mb-5">
            <button
                type="button"
                onclick="openInfoModal('Review Attendance', 'Review daily time logs, verify lates/absences, and approve pending leave requests.')"
                class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200 hover:text-white transition-colors cursor-pointer"
            >
                Review attendance
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th>
                        <th class="py-3 px-4">Days present</th>
                        <th class="py-3 px-4">Late</th>
                        <th class="py-3 px-4">Leave balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 font-mono text-emerald-400">[days]</td>
                        <td class="py-3.5 px-4 font-mono">[count]</td>
                        <td class="py-3.5 px-4 font-mono">[days]</td>
                    </tr>
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">[Name]</td>
                        <td class="py-3.5 px-4 font-mono text-emerald-400">[days]</td>
                        <td class="py-3.5 px-4 font-mono">[count]</td>
                        <td class="py-3.5 px-4 font-mono">[days]</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
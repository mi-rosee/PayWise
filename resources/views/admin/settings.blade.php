@extends('layouts.admin')

@section('title', 'PayWise - System Settings')
@section('page_title', 'System Settings')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Configuration and lookup tables used by the whole system.</p>

        <div class="flex flex-wrap items-center gap-2.5 mb-5">
            <button
                type="button"
                onclick="openInfoModal('Edit Rates and Tables', 'Configure tax brackets, statutory contribution rates, and pay period schedules.')"
                class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer"
            >
                Edit rates and tables
            </button>
            <button
                type="button"
                onclick="openInfoModal('Manage Users and Roles', 'Assign Administrator, Management, and Employee access permissions.')"
                class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200 hover:text-white transition-colors cursor-pointer"
            >
                Manage users and roles
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Setting</th>
                        <th class="py-3 px-4">Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">Contribution rates</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                Editable
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-medium text-white">Pay periods</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                Editable
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
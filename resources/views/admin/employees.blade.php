@extends('layouts.admin')

@section('title', 'PayWise - Employees')
@section('page_title', 'Employees')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Manage all employee records: profiles, positions, salary and government IDs.</p>

        <div class="flex flex-wrap items-center gap-2.5 mb-5">
            <button
                type="button"
                onclick="openInfoModal('Add Employee', 'Open the employee creation form to add a profile, position, salary, and government IDs.')"
                class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer"
            >
                Add employee
            </button>
            <button
                type="button"
                onclick="openInfoModal('Edit or Delete Employee', 'Select an employee row to update their profile, compensation, or active status.')"
                class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200 hover:text-white transition-colors cursor-pointer"
            >
                Edit or delete employee
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Position</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-mono font-medium text-white">EMP-001</td>
                        <td class="py-3.5 px-4">[Name]</td>
                        <td class="py-3.5 px-4 text-slate-400">Teacher</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                Active
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-900/80 transition-colors">
                        <td class="py-3.5 px-4 font-mono font-medium text-white">EMP-002</td>
                        <td class="py-3.5 px-4">[Name]</td>
                        <td class="py-3.5 px-4 text-slate-400">Registrar</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                Active
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
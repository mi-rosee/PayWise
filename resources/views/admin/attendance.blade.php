@extends('layouts.admin')

@section('title', 'PayWise - Attendance & Leave')
@section('page_title', 'Attendance & Leave')

@section('content')
@php
    $inputCls = 'w-full px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-400';
    $badge = fn ($s) => match ($s) {
        'Present' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
        'Late' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
        'Absent' => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
        default => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
    };
@endphp
<div class="space-y-6">

    <!-- Pending leave requests -->
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <h2 class="text-sm font-bold text-white">Pending leave requests</h2>
        <p class="text-xs text-slate-400 mt-0.5 mb-4">Approving deducts the employee's leave balance and marks the dates as On Leave.</p>
        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th><th class="py-3 px-4">Type</th><th class="py-3 px-4">Dates</th>
                        <th class="py-3 px-4">Days</th><th class="py-3 px-4">Reason</th><th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($pending as $leave)
                        <tr class="hover:bg-slate-900/80">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $leave->employee->full_name }}</td>
                            <td class="py-3.5 px-4">{{ $leave->leave_type }}</td>
                            <td class="py-3.5 px-4">{{ \Carbon\Carbon::parse($leave->start_date)->format('M j') }}–{{ \Carbon\Carbon::parse($leave->end_date)->format('M j, Y') }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $leave->days + 0 }}</td>
                            <td class="py-3.5 px-4 text-slate-400 max-w-xs truncate">{{ $leave->reason ?: '—' }}</td>
                            <td class="py-3.5 px-4">
                                <form method="POST" action="{{ route('admin.leaves.review', $leave) }}" class="flex justify-end gap-2">
                                    @csrf @method('PATCH')
                                    <button name="action" value="approve" class="px-3 py-1.5 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-[11px] font-bold">Approve</button>
                                    <button name="action" value="reject" class="px-3 py-1.5 rounded-lg text-[11px] font-semibold text-rose-400 hover:bg-rose-500/10 border border-rose-500/30">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 px-4 text-center text-slate-500">No pending requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Period summary -->
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
        <h2 class="text-sm font-bold text-white">Period summary</h2>
        <p class="text-xs text-slate-400 mt-0.5 mb-4">{{ $period->label }} &middot; days present, lates and leave balances.</p>
        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th><th class="py-3 px-4">Days present</th><th class="py-3 px-4">Late</th>
                        <th class="py-3 px-4">Absent</th><th class="py-3 px-4">Vacation bal.</th><th class="py-3 px-4">Sick bal.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($employees as $e)
                        @php $s = $summary->get($e->id); @endphp
                        <tr class="hover:bg-slate-900/80">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $e->full_name }}</td>
                            <td class="py-3.5 px-4 font-mono text-emerald-400">{{ $s->present_days ?? 0 }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $s->late_count ?? 0 }}</td>
                            <td class="py-3.5 px-4 font-mono text-rose-400">{{ $s->absent_days ?? 0 }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $e->vacation_balance + 0 }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $e->sick_balance + 0 }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 px-4 text-center text-slate-500">No active employees yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Daily log -->
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
        <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
            <form method="GET" class="flex items-end gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Daily log for</label>
                    <input type="date" name="date" value="{{ $date }}" class="{{ $inputCls }}">
                </div>
                <button class="px-4 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200">View</button>
            </form>
            <button type="button" onclick="openModal('log-modal')"
                    class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15">Record attendance</button>
        </div>
        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th><th class="py-3 px-4">In</th><th class="py-3 px-4">Out</th>
                        <th class="py-3 px-4">Hours</th><th class="py-3 px-4">Late (min)</th><th class="py-3 px-4">Status</th><th class="py-3 px-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-900/80">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $log->employee->full_name }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $log->time_in ?? '—' }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $log->time_out ?? '—' }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $log->hours_worked + 0 }}</td>
                            <td class="py-3.5 px-4 font-mono">{{ $log->late_minutes }}</td>
                            <td class="py-3.5 px-4"><span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badge($log->status) }}">{{ $log->status }}</span></td>
                            <td class="py-3.5 px-4 text-right">
                                <form method="POST" action="{{ route('admin.attendance.destroy', $log) }}" onsubmit="return confirm('Remove this log?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-400 hover:text-rose-300"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 px-4 text-center text-slate-500">No logs for this date.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<div id="log-modal" data-modal class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-slate-900 rounded-2xl border border-slate-700 max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3.5">
            <h2 class="text-base font-bold text-white">Record Attendance</h2>
            <button type="button" onclick="closeModal('log-modal')" class="text-slate-400 hover:text-emerald-400"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.attendance.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Employee</label>
                <select name="employee_id" required class="{{ $inputCls }}">
                    @foreach ($employees as $e)<option value="{{ $e->id }}">{{ $e->employee_code }} – {{ $e->full_name }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Date</label>
                    <input type="date" name="work_date" value="{{ $date }}" required class="{{ $inputCls }}"></div>
                <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Status</label>
                    <select name="status" class="{{ $inputCls }}"><option>Present</option><option>Absent</option><option>On Leave</option></select></div>
                <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Time in</label>
                    <input type="time" name="time_in" class="{{ $inputCls }}"></div>
                <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Time out</label>
                    <input type="time" name="time_out" class="{{ $inputCls }}"></div>
            </div>
            <p class="text-[11px] text-slate-500">Lateness is detected automatically from the shift start time in System Settings. Saving again for the same employee and date updates the existing log.</p>
            <div class="flex justify-end gap-2 pt-3 border-t border-slate-800/80">
                <button type="button" onclick="closeModal('log-modal')" class="px-4 py-2 rounded-lg border border-slate-700 bg-slate-800 text-xs font-semibold text-slate-200">Cancel</button>
                <button class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

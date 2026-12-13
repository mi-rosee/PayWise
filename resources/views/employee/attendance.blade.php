@extends('layouts.employee')

@section('title', 'PayWise - My Attendance & Leave')
@section('page_title', 'My Attendance & Leave')

@section('content')
@php
    $inputCls = 'w-full px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-400';
    $badge = fn ($s) => match ($s) {
        'Approved', 'Present' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30',
        'Pending', 'Late' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
        'Rejected', 'Absent' => 'bg-rose-500/10 text-rose-400 border-rose-500/30',
        default => 'bg-sky-500/10 text-sky-400 border-sky-500/30',
    };
    $fmtTime = fn ($t) => $t ? \Carbon\Carbon::createFromFormat(strlen($t) === 8 ? 'H:i:s' : 'H:i', $t)->format('h:i A') : '—';
@endphp
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Vacation Leave Balance</p>
                <p class="text-lg font-bold text-white mt-1.5">{{ $vacationBalance + 0 }} Days</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sick Leave Balance</p>
                <p class="text-lg font-bold text-emerald-400 mt-1.5">{{ $sickBalance + 0 }} Days</p>
            </div>
            <div class="bg-slate-900/90 rounded-2xl border border-slate-800 p-5 shadow-lg">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pending Requests</p>
                <p class="text-lg font-bold text-amber-400 mt-1.5">{{ $pendingLeaves }} {{ \Illuminate\Support\Str::plural('Request', $pendingLeaves) }}</p>
            </div>
        </div>

        <!-- Clock In / Clock Out Card -->
        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-white">Today's Shift ({{ now()->format('M j, Y') }})</h2>
                    @if (! $todayLog)
                        <p class="text-xs text-slate-400 mt-0.5">You haven't clocked in yet today. Clock in to record your attendance.</p>
                    @elseif ($todayLog->time_in && ! $todayLog->time_out)
                        <p class="text-xs text-slate-400 mt-0.5">
                            Clocked in at <span class="text-emerald-400 font-semibold">{{ $fmtTime($todayLog->time_in) }}</span>. Don't forget to clock out when your shift ends.
                        </p>
                    @else
                        <p class="text-xs text-slate-400 mt-0.5">
                            Time In: <span class="text-white font-semibold">{{ $fmtTime($todayLog->time_in) }}</span>
                            &middot; Time Out: <span class="text-white font-semibold">{{ $fmtTime($todayLog->time_out) }}</span>
                            &middot; Total: <span class="text-emerald-400 font-semibold">{{ number_format($todayLog->hours_worked, 2) }} hrs</span>
                        </p>
                    @endif
                </div>

                <div class="flex items-center gap-2.5">
                    @if (! $todayLog)
                        <form method="POST" action="{{ route('employee.attendance.clock-in') }}">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-right-to-bracket"></i><span>Clock In</span>
                            </button>
                        </form>
                    @elseif ($todayLog->time_in && ! $todayLog->time_out)
                        <span class="px-3 py-1.5 rounded-lg text-[11px] font-semibold border {{ $badge($todayLog->status) }}">
                            {{ $todayLog->status }}
                        </span>
                        <form method="POST" action="{{ route('employee.attendance.clock-out') }}">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-amber-400 hover:bg-amber-300 active:bg-amber-500 text-slate-950 text-xs font-bold shadow-md shadow-amber-500/15 flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-right-from-bracket"></i><span>Clock Out</span>
                            </button>
                        </form>
                    @else
                        <span class="inline-flex px-3 py-1.5 rounded-full text-[11px] font-semibold border {{ $badge($todayLog->status) }}">
                            Shift Completed &middot; {{ $todayLog->status }}
                        </span>
                    @endif
                </div>
            </div>
        </section>

        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-800">
                <div>
                    <h2 class="text-sm font-bold text-white">Leave Requests</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Your submitted leave applications and approval status.</p>
                </div>
                <button type="button" onclick="openModal('leave-modal')"
                        class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-plus"></i><span>File leave</span>
                </button>
            </div>
            <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">Leave Type</th><th class="py-3 px-4">Dates</th><th class="py-3 px-4">Days</th><th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs text-slate-300">
                        @forelse ($leaves as $l)
                            @php $s = \Carbon\Carbon::parse($l->start_date); $e = \Carbon\Carbon::parse($l->end_date); @endphp
                            <tr class="hover:bg-slate-900/80 transition-colors">
                                <td class="py-3.5 px-4 font-medium text-white">{{ $l->leave_type }}</td>
                                <td class="py-3.5 px-4">{{ $s->isSameDay($e) ? $s->format('M j, Y') : $s->format('M j') . '–' . $e->format('M j, Y') }}</td>
                                <td class="py-3.5 px-4 font-mono">{{ number_format($l->days, 1) }}</td>
                                <td class="py-3.5 px-4"><span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badge($l->status) }}">{{ $l->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 px-4 text-center text-slate-500">You haven't filed any leave yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
            <div class="mb-4 pb-3 border-b border-slate-800">
                <h2 class="text-sm font-bold text-white">Attendance Logs</h2>
                <p class="text-xs text-slate-400 mt-0.5">Attendance logs for the current pay period.</p>
            </div>
            <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4">Time In</th>
                            <th class="py-3 px-4">Time Out</th>
                            <th class="py-3 px-4">Hours Logged</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70 text-xs text-slate-300">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-slate-900/80 transition-colors">
                                <td class="py-3.5 px-4 font-medium text-white">{{ \Carbon\Carbon::parse($log->work_date)->format('M j, Y') }}</td>
                                <td class="py-3.5 px-4 font-mono">{{ $fmtTime($log->time_in) }}</td>
                                <td class="py-3.5 px-4 font-mono">{{ $fmtTime($log->time_out) }}</td>
                                <td class="py-3.5 px-4 font-mono">{{ number_format($log->hours_worked, 2) }} hrs</td>
                                <td class="py-3.5 px-4"><span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badge($log->status) }}">{{ $log->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 px-4 text-center text-slate-500">No attendance logged for this period yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div id="leave-modal" data-modal class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 rounded-2xl border border-slate-700 max-w-md w-full p-6 shadow-2xl glow-emerald space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3.5">
                <div>
                    <h2 class="text-base font-bold text-white">File Leave Request</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Submit dates and reason for HR / manager review.</p>
                </div>
                <button type="button" onclick="closeModal('leave-modal')" class="text-slate-400 hover:text-emerald-400 text-sm"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form method="POST" action="{{ route('employee.leave.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="leave_type" class="block text-xs font-semibold text-slate-300 mb-1.5">Leave Type</label>
                    <select id="leave_type" name="leave_type" required class="{{ $inputCls }}">
                        @foreach (['Vacation Leave', 'Sick Leave', 'Emergency Leave'] as $t)<option value="{{ $t }}" @selected(old('leave_type') === $t)>{{ $t }}</option>@endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="start_date" class="block text-xs font-semibold text-slate-300 mb-1.5">Start Date</label>
                        <input id="start_date" name="start_date" type="date" required value="{{ old('start_date') }}" class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="end_date" class="block text-xs font-semibold text-slate-300 mb-1.5">End Date</label>
                        <input id="end_date" name="end_date" type="date" required value="{{ old('end_date') }}" class="{{ $inputCls }}">
                    </div>
                </div>
                <div>
                    <label for="reason" class="block text-xs font-semibold text-slate-300 mb-1.5">Reason (Optional)</label>
                    <textarea id="reason" name="reason" rows="2" placeholder="Add brief notes for your approver..." class="{{ $inputCls }}">{{ old('reason') }}</textarea>
                </div>
                <p class="text-[11px] text-slate-500">Only weekdays are counted against your balance.</p>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800/80">
                    <button type="button" onclick="closeModal('leave-modal')" class="px-4 py-2 rounded-lg border border-slate-700 bg-slate-800 text-xs font-semibold text-slate-200 hover:bg-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">Submit request</button>
                </div>
            </form>
        </div>
    </div>
@endsections
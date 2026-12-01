@extends('layouts.management')

@section('title', 'PayWise - Payroll Processing')
@section('page_title', 'Payroll Processing')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Run, review and lock payroll for each pay period.</p>

        <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
            <form method="GET" class="flex items-end gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pay period</label>
                    <select name="period" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        @foreach ($periods as $p)<option value="{{ $p->id }}" @selected($p->id === $period->id)>{{ $p->label }} ({{ $p->status }})</option>@endforeach
                    </select>
                </div>
            </form>

            <div class="flex gap-2">
                @if ($period->status !== 'Locked')
                    <form method="POST" action="{{ route('management.payroll.run') }}" onsubmit="return confirm('Compute payroll for {{ $period->label }}? Existing computed figures will be recalculated.')">
                        @csrf <input type="hidden" name="period_id" value="{{ $period->id }}">
                        <button class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15">
                            {{ $period->status === 'Draft' ? 'Run payroll' : 'Re-run payroll' }}
                        </button>
                    </form>
                @endif
                @if ($period->status === 'Processed')
                    <form method="POST" action="{{ route('management.payroll.lock', $period) }}" onsubmit="return confirm('Lock this period? Payroll can no longer be re-run until unlocked.')">
                        @csrf <button class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200">Lock period</button>
                    </form>
                @elseif ($period->status === 'Locked')
                    <form method="POST" action="{{ route('management.payroll.unlock', $period) }}">
                        @csrf <button class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200">Unlock period</button>
                    </form>
                @endif
            </div>
        </div>

        <p class="text-xs text-slate-400 mb-3">Status:
            <span class="font-semibold text-sky-400">{{ $period->status }}</span>
            @if ($period->processed_at) &middot; last run {{ \Carbon\Carbon::parse($period->processed_at)->format('M j, Y g:i A') }} @endif
        </p>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th><th class="py-3 px-4">Gross</th><th class="py-3 px-4">Deductions</th>
                        <th class="py-3 px-4">Net</th><th class="py-3 px-4">Payslip</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($payslips as $s)
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $s->employee->full_name }}</td>
                            <td class="py-3.5 px-4 font-mono">₱{{ number_format($s->gross_pay, 2) }}</td>
                            <td class="py-3.5 px-4 font-mono text-rose-400">₱{{ number_format($s->total_deductions, 2) }}</td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱{{ number_format($s->net_pay, 2) }}</td>
                            <td class="py-3.5 px-4"><a href="{{ route('payslips.print', $s) }}" target="_blank" class="text-emerald-400 hover:underline">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 px-4 text-center text-slate-500">Payroll has not been run for this period.</td></tr>
                    @endforelse
                </tbody>
                @if ($payslips->count())
                    <tfoot>
                        <tr class="bg-slate-900/90 border-t border-slate-700 font-semibold text-white">
                            <td class="py-3 px-4">Total ({{ $payslips->count() }})</td>
                            <td class="py-3 px-4 font-mono">₱{{ number_format($payslips->sum('gross_pay'), 2) }}</td>
                            <td class="py-3 px-4 font-mono text-rose-400">₱{{ number_format($payslips->sum('total_deductions'), 2) }}</td>
                            <td class="py-3 px-4 font-mono text-emerald-400">₱{{ number_format($payslips->sum('net_pay'), 2) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>
@endsection

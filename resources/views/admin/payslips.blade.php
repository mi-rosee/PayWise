@extends('layouts.admin')

@section('title', 'PayWise - Payslips')
@section('page_title', 'Payslips')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Generate payslips (makes them visible to employees), then mark them as sent.</p>

        <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
            <form method="GET">
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pay period</label>
                <select name="period" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                    @foreach ($periods as $p)<option value="{{ $p->id }}" @selected($p->id === $period->id)>{{ $p->label }} ({{ $p->status }})</option>@endforeach
                </select>
            </form>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('admin.payslips.generate') }}">
                    @csrf <input type="hidden" name="period_id" value="{{ $period->id }}">
                    <button class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15">Generate payslips</button>
                </form>
                <form method="POST" action="{{ route('admin.payslips.send') }}">
                    @csrf <input type="hidden" name="period_id" value="{{ $period->id }}">
                    <button class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200">Send to employees</button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Employee</th><th class="py-3 px-4">Period</th><th class="py-3 px-4">Net pay</th>
                        <th class="py-3 px-4">Status</th><th class="py-3 px-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($payslips as $s)
                        @php $cls = ['Computed' => 'bg-slate-500/10 text-slate-300 border-slate-500/30', 'Generated' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30', 'Sent' => 'bg-sky-500/10 text-sky-400 border-sky-500/30'][$s->status]; @endphp
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $s->employee->full_name }}</td>
                            <td class="py-3.5 px-4 text-slate-400">{{ $period->label }}</td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-emerald-400">₱{{ number_format($s->net_pay, 2) }}</td>
                            <td class="py-3.5 px-4"><span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $cls }}">{{ $s->status }}</span></td>
                            <td class="py-3.5 px-4 text-right"><a href="{{ route('payslips.print', $s) }}" target="_blank" class="text-emerald-400 hover:underline">View / print</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 px-4 text-center text-slate-500">No payslips yet. Run payroll for this period first.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@extends('layouts.management')

@section('title', 'PayWise - Reports')
@section('page_title', 'Reports')

@section('content')
<div class="space-y-5">
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Payroll summaries and reports, exported as CSV (opens in Excel).</p>

        <form method="GET" class="mb-5">
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pay period</label>
            <select name="period" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                @foreach ($periods as $p)<option value="{{ $p->id }}" @selected($p->id === $period->id)>{{ $p->label }} ({{ $p->status }})</option>@endforeach
            </select>
        </form>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5 text-xs">
            @foreach ([['Payslips', $totals['count'], 'text-white'], ['Gross', '₱' . number_format($totals['gross'], 2), 'text-white'], ['Deductions', '₱' . number_format($totals['deductions'], 2), 'text-rose-400'], ['Net', '₱' . number_format($totals['net'], 2), 'text-emerald-400']] as [$l, $v, $c])
                <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">{{ $l }}</p>
                    <p class="mt-1 text-sm font-bold font-mono {{ $c }}">{{ $v }}</p>
                </div>
            @endforeach
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Report</th><th class="py-3 px-4">Format</th><th class="py-3 px-4 text-right">Export</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @foreach ($types as $slug => $label)
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3.5 px-4 font-medium text-white">{{ $label }}</td>
                            <td class="py-3.5 px-4 font-mono text-emerald-400">CSV</td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('management.reports.export', ['type' => $slug, 'period' => $period->id]) }}"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-[11px] font-bold">Download</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

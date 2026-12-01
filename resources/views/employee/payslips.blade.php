@extends('layouts.employee')

@section('title', 'PayWise - My Payslips')
@section('page_title', 'My Payslips')

@section('content')
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-5 pb-4 border-b border-slate-800">Your payslip history. You only see your own records. Click a row for details.</p>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Period</th><th class="py-3 px-4">Net pay</th><th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-xs text-slate-300">
                    @forelse ($payslips as $p)
                        @php
                            $payload = [
                                'period' => $p->period->label,
                                'basic' => number_format($p->basic_pay, 2), 'attendance' => number_format($p->attendance_deduction, 2),
                                'gross' => number_format($p->gross_pay, 2), 'sss' => number_format($p->sss, 2),
                                'philhealth' => number_format($p->philhealth, 2), 'pagibig' => number_format($p->pagibig, 2),
                                'tax' => number_format($p->tax, 2), 'net' => number_format($p->net_pay, 2),
                                'url' => route('payslips.print', $p),
                            ];
                        @endphp
                        <tr onclick="openPayslipModal({{ \Illuminate\Support\Js::from($payload) }})" class="hover:bg-slate-900/80 cursor-pointer transition-colors group">
                            <td class="py-3.5 px-4 font-medium text-white group-hover:text-emerald-400 transition-colors">{{ $p->period->label }}</td>
                            <td class="py-3.5 px-4 font-mono text-emerald-400">₱{{ number_format($p->net_pay, 2) }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Available</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 px-4 text-center text-slate-500">No payslips available yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div id="payslip-modal" data-modal class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 rounded-2xl border border-slate-700 max-w-md w-full p-6 shadow-2xl glow-emerald space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3.5">
                <div>
                    <h2 class="text-base font-bold text-white">Payslip Details</h2>
                    <p id="ps-period" class="text-xs text-slate-400 mt-0.5"></p>
                </div>
                <button type="button" onclick="closeModal('payslip-modal')" class="text-slate-400 hover:text-emerald-400 text-sm"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="space-y-2.5 text-xs">
                @foreach ([['Basic Pay', 'basic', ''], ['Absences / Lates', 'attendance', '-'], ['Gross Pay', 'gross', ''], ['SSS', 'sss', '-'], ['PhilHealth', 'philhealth', '-'], ['Pag-IBIG', 'pagibig', '-'], ['Withholding Tax', 'tax', '-']] as [$label, $key, $sign])
                    <div class="flex justify-between py-2 border-b border-slate-800/80">
                        <span class="text-slate-400">{{ $label }}</span>
                        <span class="font-mono font-medium {{ $sign ? 'text-rose-400' : 'text-slate-100' }}">{{ $sign }}₱<span id="ps-{{ $key }}"></span></span>
                    </div>
                @endforeach
                <div class="flex justify-between pt-2.5 text-sm font-bold text-white">
                    <span>Net Pay</span><span class="font-mono text-emerald-400">₱<span id="ps-net"></span></span>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-800/80">
                <a id="ps-print" target="_blank" class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">Print / Save PDF</a>
                <button type="button" onclick="closeModal('payslip-modal')" class="px-4 py-2 rounded-lg border border-slate-700 bg-slate-800 text-xs font-semibold text-slate-200 hover:bg-slate-700">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openPayslipModal(p) {
        document.getElementById('ps-period').innerText = p.period;
        ['basic', 'attendance', 'gross', 'sss', 'philhealth', 'pagibig', 'tax', 'net'].forEach(k => document.getElementById('ps-' + k).innerText = p[k]);
        document.getElementById('ps-print').href = p.url;
        openModal('payslip-modal');
    }
</script>
@endpush

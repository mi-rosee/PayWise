@extends('layouts.admin')

@section('title', 'PayWise - System Settings')
@section('page_title', 'System Settings')

@section('content')
@php
    $inputCls = 'w-full px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-400';
    $groups = [
        'Company' => [['company_name', 'Company name', 'text'], ['company_code', 'Registration company code (blank = open sign-up)', 'text']],
        'Pay rules' => [['working_days_per_month', 'Working days per month', 'number'], ['hours_per_day', 'Hours per day', 'number'], ['shift_start', 'Shift start time', 'time']],
        'Contribution rates (employee share)' => [
            ['sss_rate', 'SSS rate (0.05 = 5%)', 'number'], ['sss_min_msc', 'SSS min. salary credit', 'number'], ['sss_max_msc', 'SSS max. salary credit', 'number'],
            ['philhealth_rate', 'PhilHealth rate', 'number'], ['philhealth_min_base', 'PhilHealth min. base', 'number'], ['philhealth_max_base', 'PhilHealth max. base', 'number'],
            ['pagibig_rate', 'Pag-IBIG rate', 'number'], ['pagibig_max_base', 'Pag-IBIG max. base', 'number'],
        ],
    ];
@endphp
<div class="space-y-6">
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <h2 class="text-sm font-bold text-white mb-1">Rates and tables</h2>
        <p class="text-xs text-slate-400 mb-5">Statutory rates change by law. Verify the values below against current SSS, PhilHealth, Pag-IBIG and BIR schedules.</p>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf @method('PUT')

            @foreach ($groups as $title => $fields)
                <div>
                    <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">{{ $title }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach ($fields as [$key, $label, $type])
                            <div>
                                <label for="{{ $key }}" class="block text-xs font-semibold text-slate-300 mb-1.5">{{ $label }}</label>
                                <input id="{{ $key }}" name="{{ $key }}" type="{{ $type }}" {{ $type === 'number' ? 'step=any' : '' }}
                                       value="{{ old($key, $values[$key]) }}" class="{{ $inputCls }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div>
                <h3 class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Monthly withholding tax table (JSON)</h3>
                <p class="text-[11px] text-slate-500 mb-2">tax = base + (monthly taxable income − over) × rate, using the last row whose "over" is below the income.</p>
                <textarea name="tax_brackets" rows="10" class="{{ $inputCls }} font-mono">{{ old('tax_brackets', $values['tax_brackets']) }}</textarea>
            </div>

            <div class="flex justify-end">
                <button class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15">Save settings</button>
            </div>
        </form>
    </section>

    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
        <h2 class="text-sm font-bold text-white mb-1">Users and roles</h2>
        <p class="text-xs text-slate-400 mb-4">Administrator / HR / Payroll Admin: full access &middot; Management: dashboard and reports &middot; Employee: own portal only.</p>
        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">User</th><th class="py-3 px-4">Email</th><th class="py-3 px-4">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @foreach ($users as $u)
                        <tr class="hover:bg-slate-900/80">
                            <td class="py-3 px-4 font-medium text-white">{{ $u->name }}</td>
                            <td class="py-3 px-4 text-slate-400">{{ $u->work_email }}</td>
                            <td class="py-3 px-4">
                                @if ($u->id === auth()->id())
                                    <span class="text-slate-400">{{ $u->role }} (you)</span>
                                @else
                                    <form method="POST" action="{{ route('admin.settings.roles', $u) }}" class="flex gap-2">
                                        @csrf @method('PUT')
                                        <select name="role" class="px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                            @foreach ($roles as $r)<option @selected($u->role === $r)>{{ $r }}</option>@endforeach
                                        </select>
                                        <button class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-[11px] font-semibold text-slate-200">Update</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

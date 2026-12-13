@extends('layouts.admin')

@section('title', 'PayWise - Employees')
@section('page_title', 'Employees')

@section('content')
@php
    $inputCls = 'w-full px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white focus:outline-none focus:border-emerald-400';
    $fields = [
        ['first_name', 'First name', 'text', true], ['last_name', 'Last name', 'text', true],
        ['work_email', 'Work email', 'email', true], ['position', 'Position', 'text', false],
        ['department', 'Department', 'text', false], ['monthly_salary', 'Monthly salary (₱)', 'number', true],
        ['date_hired', 'Date hired', 'date', false], ['tin', 'TIN', 'text', false],
        ['sss_no', 'SSS no.', 'text', false], ['philhealth_no', 'PhilHealth no.', 'text', false],
        ['pagibig_no', 'Pag-IBIG no.', 'text', false], ['bank_name', 'Bank', 'text', false],
        ['bank_account', 'Bank account no.', 'text', false],
    ];
@endphp
    <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
        <p class="text-xs text-slate-400 mb-4">Manage all employee records: profiles, positions, salary, account approvals, and government IDs.</p>

        <div class="flex flex-wrap items-center justify-between gap-2.5 mb-5">
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search name, ID, position…" class="{{ $inputCls }} w-64">
                <button class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-slate-200">Search</button>
            </form>
            <button type="button" onclick="openEmployeeModal()"
                    class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold shadow-md shadow-emerald-500/15 transition-colors cursor-pointer">
                Add employee
            </button>
        </div>

        <div class="overflow-x-auto border border-slate-800 rounded-xl bg-slate-950/60">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-900/90 border-b border-slate-800 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Position</th>
                        <th class="py-3 px-4">Monthly salary</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70 text-slate-300">
                    @forelse ($employees as $e)
                        @php
                            $payload = array_merge(
                                $e->only(['id', 'department', 'position', 'employment_status', 'pay_cycle', 'monthly_salary', 'date_hired', 'sss_no', 'philhealth_no', 'pagibig_no', 'tin', 'bank_name', 'bank_account']),
                                ['first_name' => $e->user?->first_name, 'last_name' => $e->user?->last_name, 'work_email' => $e->user?->work_email]
                            );
                        @endphp
                        <tr class="hover:bg-slate-900/80 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-medium text-white">{{ $e->employee_code }}</td>
                            <td class="py-3.5 px-4">{{ $e->full_name }}<span class="block text-[11px] text-slate-500">{{ $e->user?->work_email }}</span></td>
                            <td class="py-3.5 px-4 text-slate-400">{{ $e->position ?? '—' }}</td>
                            <td class="py-3.5 px-4 font-mono">₱{{ number_format($e->monthly_salary, 2) }}</td>
                            <td class="py-3.5 px-4">
                                @if ($e->employment_status === 'Active')
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">Active</span>
                                @elseif ($e->employment_status === 'Pending')
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/30">Pending</span>
                                @elseif ($e->employment_status === 'Denied')
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/30">Denied</span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-500/10 text-slate-400 border border-slate-500/30">Inactive</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex justify-end flex-wrap gap-2">
                                    @if ($e->employment_status !== 'Active')
                                        <form method="POST" action="{{ route('admin.employees.approve', $e) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25 border border-emerald-500/30 cursor-pointer">
                                                Approve
                                            </button>
                                        </form>
                                    @endif

                                    @if ($e->employment_status === 'Pending')
                                        <form method="POST" action="{{ route('admin.employees.deny', $e) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-amber-500/15 text-amber-300 hover:bg-amber-500/25 border border-amber-500/30 cursor-pointer">
                                                Deny
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button" onclick="openEmployeeModal({{ \Illuminate\Support\Js::from($payload) }})"
                                            class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-[11px] font-semibold text-slate-200 cursor-pointer">Edit</button>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $e) }}" onsubmit="return confirm('Delete {{ $e->employee_code }}? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1.5 rounded-lg text-[11px] font-semibold text-rose-400 hover:bg-rose-500/10 border border-rose-500/30 cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 px-4 text-center text-slate-500">No employees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-xs">{{ $employees->links() }}</div>
    </section>

    <!-- Add / Edit modal -->
    <div id="emp-modal" data-modal class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 rounded-2xl border border-slate-700 max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3.5">
                <h2 id="emp-title" class="text-base font-bold text-white">Add Employee</h2>
                <button type="button" onclick="closeModal('emp-modal')" class="text-slate-400 hover:text-emerald-400"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="emp-form" method="POST" action="{{ route('admin.employees.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="emp-method" value="POST">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($fields as [$name, $label, $type, $required])
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">{{ $label }}</label>
                            <input name="{{ $name }}" type="{{ $type }}" {{ $required ? 'required' : '' }} {{ $type === 'number' ? 'step=0.01 min=0' : '' }} class="{{ $inputCls }}">
                        </div>
                    @endforeach
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Pay cycle</label>
                        <select name="pay_cycle" class="{{ $inputCls }}"><option>Semi-Monthly</option><option>Monthly</option></select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Status</label>
                        <select name="employment_status" class="{{ $inputCls }}">
                            <option>Pending</option>
                            <option>Active</option>
                            <option>Denied</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                </div>
                <p id="emp-note" class="text-[11px] text-slate-500">A sign-in account is created automatically; a temporary password is shown once after saving.</p>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800/80">
                    <button type="button" onclick="closeModal('emp-modal')" class="px-4 py-2 rounded-lg border border-slate-700 bg-slate-800 text-xs font-semibold text-slate-200 hover:bg-slate-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEmployeeModal(emp = null) {
        const f = document.getElementById('emp-form');
        const edit = !!emp;
        const defaults = { employment_status: 'Active', pay_cycle: 'Semi-Monthly' };
        f.reset();
        document.getElementById('emp-title').innerText = edit ? 'Edit Employee' : 'Add Employee';
        document.getElementById('emp-note').style.display = edit ? 'none' : 'block';
        f.action = edit ? "{{ url('admin/employees') }}/" + emp.id : "{{ route('admin.employees.store') }}";
        document.getElementById('emp-method').value = edit ? 'PUT' : 'POST';
        Array.from(f.elements).forEach(el => {
            if (!el.name || el.name === '_token' || el.name === '_method') return;
            el.value = edit ? (emp[el.name] ?? '') : (defaults[el.name] ?? '');
        });
        openModal('emp-modal');
    }
</script>
@endpush
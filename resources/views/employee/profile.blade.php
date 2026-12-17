@extends('layouts.employee')

@section('title', 'PayWise - My Profile')
@section('page_title', 'My Profile')

@section('content')
@php
    $user = auth()->user();
    $inputCls = 'w-full px-3.5 py-2.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white placeholder-slate-600 focus:outline-none focus:border-emerald-400';
    $acct = $employee->bank_account ? '•••• ' . substr($employee->bank_account, -4) : 'Not set';
@endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6 shadow-lg space-y-4 h-fit">
            <div class="flex items-center gap-3.5 pb-4 border-b border-slate-800">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 font-extrabold text-base flex items-center justify-center shrink-0 overflow-hidden">
                    <img
                        id="profile-photo-preview"
                        src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : '' }}"
                        alt="Profile picture preview"
                        class="w-full h-full object-cover {{ $user->profile_photo_path ? '' : 'hidden' }}"
                    >
                    <span id="profile-photo-initials" class="{{ $user->profile_photo_path ? 'hidden' : '' }}">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-400">{{ $employee->employee_code }} &middot; {{ $employee->employment_status }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('employee.profile.photo') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label for="profile_photo" class="block text-xs font-semibold text-slate-300 mb-1.5">Profile picture</label>
                    <input
                        id="profile_photo"
                        name="profile_photo"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        required
                        class="block w-full text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-700"
                    >
                    <p class="mt-1.5 text-[11px] text-slate-500">JPG, PNG, or WebP; maximum 5 MB.</p>
                </div>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">
                    Upload picture
                </button>
            </form>
            <dl class="space-y-3 text-xs">
                <div class="flex justify-between"><dt class="text-slate-400">Department</dt><dd class="font-medium text-slate-200">{{ $employee->department ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Position</dt><dd class="font-medium text-slate-200">{{ $employee->position ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Pay Cycle</dt><dd class="font-medium text-slate-200">{{ $employee->pay_cycle }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Payout Channel</dt><dd class="font-mono text-emerald-400">{{ $employee->bank_name ? $employee->bank_name . ' (' . $acct . ')' : 'Not set' }}</dd></div>
            </dl>
            <p class="text-[11px] text-slate-500">Salary, position and government IDs are managed by HR.</p>
        </section>

        <div class="lg:col-span-2 space-y-6">
            <section class="bg-slate-900/90 rounded-2xl border border-slate-800 glow-emerald p-6">
                <h2 class="text-sm font-bold text-white mb-1">Contact &amp; Payout Details</h2>
                <p class="text-xs text-slate-400 mb-5">Keep your work contact information up to date for payroll notices.</p>

                <form method="POST" action="{{ route('employee.profile.update') }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">First Name</label>
                            <input name="first_name" type="text" required value="{{ old('first_name', $user->first_name) }}" class="{{ $inputCls }}"></div>
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Last Name</label>
                            <input name="last_name" type="text" required value="{{ old('last_name', $user->last_name) }}" class="{{ $inputCls }}"></div>
                        <div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-300 mb-1.5">Work Email</label>
                            <input name="email" type="email" required value="{{ old('email', $user->work_email) }}" class="{{ $inputCls }}"></div>
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Bank</label>
                            <input name="bank_name" type="text" value="{{ old('bank_name', $employee->bank_name) }}" class="{{ $inputCls }}"></div>
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Bank Account No.</label>
                            <input name="bank_account" type="text" value="{{ old('bank_account', $employee->bank_account) }}" class="{{ $inputCls }}"></div>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold">Save changes</button>
                    </div>
                </form>
            </section>

            <section id="security" class="bg-slate-900/90 rounded-2xl border border-slate-800 p-6">
                <h2 class="text-sm font-bold text-white mb-1">Change Password</h2>
                <p class="text-xs text-slate-400 mb-5">Use a strong password with at least 8 characters.</p>

                <form method="POST" action="{{ route('employee.profile.password') }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1.5">Current Password</label>
                        <input name="current_password" type="password" required autocomplete="current-password" class="{{ $inputCls }}">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">New Password</label>
                            <input name="password" type="password" required autocomplete="new-password" placeholder="Enter new password" class="{{ $inputCls }}"></div>
                        <div><label class="block text-xs font-semibold text-slate-300 mb-1.5">Confirm Password</label>
                            <input name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Re-enter new password" class="{{ $inputCls }}"></div>
                    </div>
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-white">Update password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
    <script>
        document.getElementById('profile_photo').addEventListener('change', event => {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('profile-photo-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            document.getElementById('profile-photo-initials').classList.add('hidden');
        });
    </script>
@endsection

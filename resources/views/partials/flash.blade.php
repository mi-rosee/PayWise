@if (session('status'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs font-semibold flex items-center gap-2.5">
        <i class="fa-solid fa-circle-check text-emerald-400 text-sm shrink-0"></i>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('temp_password'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-200 text-xs">
        <p class="font-semibold mb-1">Share these sign-in details with the employee. The password is shown only once.</p>
        <p>Employee ID: <span class="font-mono font-bold">{{ session('temp_password.code') }}</span>
            &nbsp;·&nbsp; Temporary password: <span class="font-mono font-bold">{{ session('temp_password.password') }}</span></p>
    </div>
@endif

@if (session('error'))
    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-semibold flex items-center gap-2.5">
        <i class="fa-solid fa-triangle-exclamation text-rose-400 text-sm shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
        <p class="font-semibold mb-1">Please fix the following:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

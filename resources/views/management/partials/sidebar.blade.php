@php
    $me = auth()->user();
    $links = [
        ['management.dashboard',          'management.dashboard', 'Dashboard'],
        ['management.payroll.processing', 'management.payroll.*', 'Payroll Processing'],
        ['management.reports',            'management.reports*',  'Reports'],
    ];
    if ($me->isHr() || $me->isAdmin()) {
        $links[] = ['management.registration-code-requests', 'management.registration-code-requests*', 'Company Code Requests'];
    }
@endphp
<aside class="w-64 shrink-0 bg-sidebar-bg border-r border-slate-800/80 text-slate-300 flex flex-col justify-between min-h-screen select-none">
    <div>
        <div class="px-5 pt-5 pb-6 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-emerald-400 p-0.5 flex items-center justify-center shadow-lg shrink-0">
                <div class="w-full h-full bg-slate-950 rounded-[6px] flex items-center justify-center">
                    <i class="fa-solid fa-wallet text-xs text-emerald-400"></i>
                </div>
            </div>
            <span class="font-extrabold text-lg text-white tracking-tight">Pay<span class="text-emerald-400">Wise</span></span>
        </div>

        <nav class="px-3 space-y-1.5 text-[13px]">
            @foreach ($links as [$route, $pattern, $label])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}"
                   class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-4 border-t border-slate-800/80 text-[11px] text-slate-400 space-y-3">
        <div>
            <p class="text-xs font-semibold text-white truncate">{{ $me->name }}</p>
            <span class="inline-flex items-center gap-1.5 text-emerald-400 font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>{{ $me->isHr() ? 'HR Mode' : 'Management Mode' }}
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-rose-400 hover:bg-rose-500/10 transition-colors font-semibold text-xs">
                <i class="fa-solid fa-right-from-bracket w-4 text-center"></i><span>Sign out</span>
            </button>
        </form>
    </div>
</aside>

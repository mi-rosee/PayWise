<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PayWise - Payroll Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: {
                fontFamily: { sans: ['Inter', 'sans-serif'] },
                colors: {
                    brand: { 50: '#064e3b', 100: '#065f46', 600: '#10B981', 700: '#059669', 800: '#047857' },
                    sidebar: { bg: '#030712', active: '#0e3b3a', accent: '#2dd4bf' }
                }
            } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #020617; }
        .glow-emerald { box-shadow: 0 0 25px rgba(16, 185, 129, 0.12); }
    </style>
</head>
<body class="min-h-screen flex bg-[#020617] text-slate-100 antialiased selection:bg-emerald-500 selection:text-slate-950">
@php
    $me = auth()->user();
    $isAdmin = $me->isAdmin();
    // [route, active pattern, label, visible to Management too?]
    $nav = [
        ['admin.dashboard',          'admin.dashboard',    'Dashboard',          true],
        ['admin.employees',          'admin.employees*',   'Employees',          false],
        ['admin.attendance',         'admin.attendance*',  'Attendance & Leave', false],
        ['admin.payroll.processing', 'admin.payroll.*',    'Payroll Processing', false],
        ['admin.payslips',           'admin.payslips*',    'Payslips',           false],
        ['admin.reports',            'admin.reports*',     'Reports',            true],
        ['admin.settings',           'admin.settings*',    'System Settings',    false],
    ];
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
                @foreach ($nav as [$route, $pattern, $label, $mgmt])
                    @if ($isAdmin || $mgmt)
                        @php $active = request()->routeIs($pattern); @endphp
                        <a href="{{ route($route) }}"
                           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                            <span>{{ $label }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800/80 text-[11px] text-slate-400 space-y-3">
            <div>
                <p class="text-xs font-semibold text-white truncate">{{ $me->name }}</p>
                <span class="inline-flex items-center gap-1.5 text-emerald-400 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>{{ $me->role }}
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

    <main class="flex-1 px-8 py-7 max-w-[1380px] mx-auto bg-[#090d16] min-w-0">
        <header class="flex flex-wrap items-start justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">@yield('page_title')</h1>
                <p class="text-xs text-slate-400 mt-1">
                    <span class="text-emerald-400 font-semibold">{{ $me->role }}</span> &middot; Current pay period: {{ \App\Models\PayrollPeriod::currentLabel() }}
                </p>
            </div>
            <div class="flex items-center gap-2.5">@yield('header_actions')</div>
        </header>

        @include('partials.flash')

        @yield('content')
    </main>

    <script>
        function openModal(id) { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
        function closeModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.querySelectorAll('[data-modal]').forEach(m => closeModal(m.id));
        });
    </script>

    @stack('scripts')
</body>
</html>

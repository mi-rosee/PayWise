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
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#064e3b',
                            100: '#065f46',
                            600: '#10B981',
                            700: '#059669',
                            800: '#047857',
                        },
                        sidebar: {
                            bg: '#030712',
                            active: '#0e3b3a',
                            accent: '#2dd4bf',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
        }
        .glow-emerald {
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.12);
        }
    </style>
</head>
<body class="min-h-screen flex bg-[#020617] text-slate-100 antialiased selection:bg-emerald-500 selection:text-slate-950">

    <!-- Left Sidebar -->
    <aside class="w-64 shrink-0 bg-sidebar-bg border-r border-slate-800/80 text-slate-300 flex flex-col justify-between min-h-screen select-none">
        <div>
            <!-- PayWise Gradient Wallet Logo -->
            <div class="px-5 pt-5 pb-6 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-emerald-400 p-0.5 flex items-center justify-center shadow-lg shrink-0">
                    <div class="w-full h-full bg-slate-950 rounded-[6px] flex items-center justify-center">
                        <i class="fa-solid fa-wallet text-xs text-emerald-400"></i>
                    </div>
                </div>
                <span class="font-extrabold text-lg text-white tracking-tight">Pay<span class="text-emerald-400">Wise</span></span>
            </div>

            <!-- Main Navigation -->
            <nav class="px-3 space-y-1.5 text-[13px]">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Dashboard</span>
                </a>

                <a
                    href="{{ route('admin.employees') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.employees') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.employees') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Employees</span>
                </a>

                <a
                    href="{{ route('admin.attendance') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.attendance') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.attendance') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Attendance &amp; Leave</span>
                </a>

                <a
                    href="{{ route('admin.payroll.processing') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.payroll.processing') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.payroll.processing') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Payroll Processing</span>
                </a>

                <a
                    href="{{ route('admin.payslips') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.payslips') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.payslips') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Payslips</span>
                </a>

                <a
                    href="{{ route('admin.reports') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.reports') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.reports') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>Reports</span>
                </a>

                <a
                    href="{{ route('admin.settings') }}"
                    class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.settings') ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white border border-transparent' }}"
                >
                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.settings') ? 'bg-emerald-400' : 'bg-slate-600' }}"></span>
                    <span>System Settings</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800/80 text-[11px] text-slate-400">
            <span class="inline-flex items-center gap-1.5 text-emerald-400 font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                Administrator Mode
            </span>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 px-8 py-7 max-w-[1380px] mx-auto bg-[#090d16]">
        <!-- Header Row -->
        <header class="flex flex-wrap items-start justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">@yield('page_title')</h1>
                <p class="text-xs text-slate-400 mt-1">
                    <span class="text-emerald-400 font-semibold">Administrator</span> &middot; Pay period: Nov 1 – Nov 15, 2026 &middot; Sample data
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                @yield('header_actions')
            </div>
        </header>

        <!-- Tip Banner -->
        <div
            onclick="openInfoModal('Interactive Tip', 'Click any card, button, alert or menu item to see what is inside and what it does.')"
            role="button"
            tabindex="0"
            class="mb-5 px-4 py-3 rounded-xl bg-emerald-950/30 border border-emerald-500/30 text-emerald-300 text-xs font-medium cursor-pointer hover:bg-emerald-950/50 hover:border-emerald-400/50 transition-all flex items-center gap-2.5"
        >
            <i class="fa-solid fa-circle-info text-emerald-400 text-sm shrink-0"></i>
            <span>Tip: click any card, button, alert or menu item to see what's inside and what it does.</span>
        </div>

        @yield('content')
    </main>

    <!-- Interactive Details Modal -->
    <div id="info-modal" class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
        <div class="bg-slate-900 rounded-2xl border border-slate-700 max-w-md w-full p-6 shadow-2xl glow-emerald space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3.5">
                <h3 id="info-modal-title" class="text-sm font-bold text-white">Details</h3>
                <button type="button" onclick="closeInfoModal()" class="text-slate-400 hover:text-emerald-400 text-sm transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <p id="info-modal-body" class="text-xs text-slate-300 leading-relaxed"></p>
            <div class="flex justify-end pt-3 border-t border-slate-800/80">
                <button
                    type="button"
                    onclick="closeInfoModal()"
                    class="px-4 py-2 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold cursor-pointer transition-colors"
                >
                    Done
                </button>
            </div>
        </div>
    </div>

    <script>
        function openInfoModal(title, message) {
            document.getElementById('info-modal-title').innerText = title;
            document.getElementById('info-modal-body').innerText = message;
            const modal = document.getElementById('info-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeInfoModal() {
            const modal = document.getElementById('info-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

    @stack('scripts')
</body>
</html>
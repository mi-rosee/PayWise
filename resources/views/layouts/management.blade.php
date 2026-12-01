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
    @include('management.partials.sidebar')

    <main class="flex-1 px-8 py-7 max-w-[1380px] mx-auto bg-[#090d16] min-w-0">
        <header class="flex flex-wrap items-start justify-between gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">@yield('page_title')</h1>
                <p class="text-xs text-slate-400 mt-1">
                    <span class="text-emerald-400 font-semibold">Management</span> &middot; Current pay period: {{ \App\Models\PayrollPeriod::currentLabel() }}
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

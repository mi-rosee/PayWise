<aside class="w-64 shrink-0 bg-[#053330] text-slate-200 flex flex-col justify-between min-h-screen select-none">
    <div>
        <!-- Brand Header -->
        <div class="px-5 pt-5 pb-6 flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-md bg-[#2dd4bf] text-[#053330] font-extrabold text-xs flex items-center justify-center shadow-sm">
                PW
            </div>
            <span class="font-bold text-lg text-white tracking-tight">PayWise</span>
        </div>

        <!-- Main Navigation -->
        <nav class="px-3 space-y-1 text-[13px]">
            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Dashboard</span>
            </a>

            <a
                href="{{ route('admin.employees') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.employees') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.employees') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Employees</span>
            </a>

            <a
                href="{{ route('admin.attendance') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.attendance') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.attendance') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Attendance &amp; Leave</span>
            </a>

            <a
                href="{{ route('admin.payroll.processing') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.payroll.processing') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.payroll.processing') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Payroll Processing</span>
            </a>

            <a
                href="{{ route('admin.payslips') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.payslips') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.payslips') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Payslips</span>
            </a>

            <a
                href="{{ route('admin.reports') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.reports') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.reports') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>Reports</span>
            </a>

            <a
                href="{{ route('admin.settings') }}"
                class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.settings') ? 'bg-[#124945] text-white font-semibold' : 'text-slate-300/80 hover:bg-[#0d3f3c] hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('admin.settings') ? 'bg-[#2dd4bf]' : 'bg-slate-400/60' }}"></span>
                <span>System Settings</span>
            </a>
        </nav>
    </div>
</aside>
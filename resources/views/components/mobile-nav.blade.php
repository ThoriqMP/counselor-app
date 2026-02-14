<div class="fixed bottom-6 left-6 right-6 rounded-2xl bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl shadow-lg border border-white/20 dark:border-slate-700/50 md:hidden z-40 transition-all duration-300">
    <div class="flex items-center justify-around p-4">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('dashboard') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span>Dashboard</span>
        </a>
        @if(Auth::check() && Auth::user()->role === 'admin')
        <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.users.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span>Users</span>
        </a>
        <a href="{{ route('admin.questions.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.questions.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="file-question" class="w-5 h-5"></i>
            <span>Bank Soal</span>
        </a>
        <a href="{{ route('admin.instruments.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('admin.instruments.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
            <span>Instrumen</span>
        </a>
        @endif
        @if(Auth::check() && Auth::user()->role === 'counselor')
        <a href="{{ route('counselor.tickets.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('counselor.tickets.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="user-plus" class="w-5 h-5"></i>
            <span>Tiket</span>
        </a>
        <a href="{{ route('counselor.checklist.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('counselor.checklist.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="check-square" class="w-5 h-5"></i>
            <span>Checklist</span>
        </a>
        <a href="{{ route('counselor.payroll.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('counselor.payroll.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="wallet" class="w-5 h-5"></i>
            <span>Payroll</span>
        </a>
        @endif
        @if(Auth::check() && Auth::user()->role === 'psychologist')
        <a href="{{ route('psychologist.assessments.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('psychologist.assessments.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
            <span>Asesmen</span>
        </a>
        @endif
        @if(Auth::check() && Auth::user()->role === 'user')
        <a href="{{ route('user.assessments.index') }}" class="flex flex-col items-center text-xs {{ request()->routeIs('user.assessments.*') ? 'text-teal-600 dark:text-teal-400' : 'text-slate-500 dark:text-slate-400' }}">
            <i data-lucide="clipboard-list" class="w-5 h-5"></i>
            <span>Asesmen</span>
        </a>
        @endif
    </div>
</div>

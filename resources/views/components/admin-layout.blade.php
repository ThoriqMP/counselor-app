<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MindBridge') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Theme Script -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-slate-900 transition-colors duration-300">
    <div class="min-h-screen flex" id="app-shell">
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900/95 dark:bg-slate-950/90 backdrop-blur-xl border-r border-white/10 text-white transition-transform duration-300 ease-in-out transform -translate-x-full md:translate-x-0 md:static md:inset-0">
            
            <!-- Logo -->
            <div class="flex items-center justify-between h-16 bg-slate-800/50 border-b border-white/10 px-4">
                <span class="text-2xl font-bold tracking-wider text-teal-400">MindBridge</span>
                <!-- Theme Toggle Desktop -->
                <button id="theme-toggle-desktop" class="hidden md:flex p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                    <i data-lucide="moon" class="w-5 h-5 dark:hidden"></i>
                    <i data-lucide="sun" class="w-5 h-5 hidden dark:block"></i>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
                <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Main</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i>
                    Dashboard
                </a>

                @if(Auth::user()->role === 'admin')
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-2">Administration</p>
                    
                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                        User Management
                    </a>

                    <a href="{{ route('admin.questions.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.questions.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="file-question" class="w-5 h-5 mr-3"></i>
                        Bank Soal
                    </a>
                    <a href="{{ route('admin.instruments.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.instruments.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="clipboard-list" class="w-5 h-5 mr-3"></i>
                        Instruments
                    </a>
                @endif

                @if(Auth::user()->role === 'psychologist')
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-2">Psychologist</p>
                    <a href="{{ route('psychologist.assessments.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('psychologist.assessments.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="clipboard-check" class="w-5 h-5 mr-3"></i>
                        Assessments
                    </a>
                    <a href="{{ route('psychologist.referrals.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('psychologist.referrals.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                        Operan Konseling
                    </a>
                    <a href="{{ route('psychologist.schedules.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('psychologist.schedules.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="calendar" class="w-5 h-5 mr-3"></i>
                        Atur Jadwal
                    </a>
                @endif

                @if(Auth::user()->role === 'counselor')
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-2">Counselor</p>
                    <a href="{{ route('counselor.tickets.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('counselor.tickets.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="user-plus" class="w-5 h-5 mr-3"></i>
                        Tiket Asesmen
                    </a>
                    <a href="{{ route('counselor.checklist.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('counselor.checklist.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="check-square" class="w-5 h-5 mr-3"></i>
                        Checklist
                    </a>
                    <a href="{{ route('counselor.payroll.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('counselor.payroll.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="wallet" class="w-5 h-5 mr-3"></i>
                        Payroll
                    </a>
                @endif

                @if(Auth::user()->role === 'user')
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-2">User</p>
                    <a href="{{ route('user.assessments.index') }}" class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('user.assessments.*') ? 'bg-teal-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="clipboard-list" class="w-5 h-5 mr-3"></i>
                        Asesmen
                    </a>
                @endif
            </nav>

            <!-- User Profile Bottom -->
            <div class="p-4 bg-slate-800 border-t border-slate-700">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-teal-500 flex items-center justify-center text-white font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-xs font-medium text-red-400 bg-slate-900 rounded-lg hover:bg-red-900/20 transition-colors border border-slate-700 hover:border-red-800">
                        <i data-lucide="log-out" class="w-3 h-3 mr-2"></i> Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Mobile Header -->
            <header class="flex items-center justify-between p-4 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-sm border-b border-gray-200 dark:border-slate-800 md:hidden sticky top-0 z-30">
                <span class="text-xl font-bold text-teal-600 dark:text-teal-400">MindBridge</span>
                <div class="flex items-center space-x-2">
                    <button id="theme-toggle-mobile" class="p-2 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-slate-800 rounded-lg">
                        <i data-lucide="moon" class="w-6 h-6 dark:hidden"></i>
                        <i data-lucide="sun" class="w-6 h-6 hidden dark:block"></i>
                    </button>
                    <button id="toggleSidebar" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 focus:outline-none">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </header>

            <!-- Content Body -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 dark:bg-slate-900 p-4 md:p-6 pb-28 md:pb-6 transition-colors duration-300">
                @if(isset($header))
                    <header class="mb-6">
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $header }}</h1>
                    </header>
                @endif

                {{ $slot }}
            </main>
        </div>
        
        <!-- Overlay for mobile sidebar -->
        <div id="overlay" class="fixed inset-0 z-40 bg-black opacity-50 md:hidden hidden"></div>
        @include('components.mobile-nav')
    </div>

    <script>
        requestAnimationFrame(() => { lucide.createIcons(); });
        (function () {
            // Sidebar Logic
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');
            const overlay = document.getElementById('overlay');
            const open = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            };
            const close = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            };
            toggleBtn.addEventListener('click', () => {
                const isHidden = sidebar.classList.contains('-translate-x-full');
                if (isHidden) open(); else close();
            });
            overlay.addEventListener('click', close);

            // Theme Toggle Logic
            const themeToggleDesktop = document.getElementById('theme-toggle-desktop');
            const themeToggleMobile = document.getElementById('theme-toggle-mobile');
            
            const toggleTheme = () => {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                }
                lucide.createIcons(); // Refresh icons if needed
            };

            if(themeToggleDesktop) themeToggleDesktop.addEventListener('click', toggleTheme);
            if(themeToggleMobile) themeToggleMobile.addEventListener('click', toggleTheme);
        })();
    </script>
</body>
</html>

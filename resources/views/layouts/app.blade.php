<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospital EMR &mdash; @yield('page_title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (localStorage.getItem('theme') !== 'light') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-[#14181c] text-slate-900 dark:text-slate-100 min-h-screen font-sans flex transition-colors duration-200">

    {{-- ═══════════════════════════════════════════════════════
         LEFT SIDEBAR
    ═══════════════════════════════════════════════════════ --}}
    <aside class="w-64 min-h-screen bg-white dark:bg-[#1b2026] border-r border-slate-200 dark:border-white/10 flex flex-col fixed top-0 left-0 z-30 transition-colors duration-200">

        {{-- Brand --}}
        <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-200 dark:border-white/10 shrink-0">
            <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m4-6h2m4 0h2M9 7h2m4 0h2M9 11h2m4 0h2"/>
                </svg>
            </div>
            <div class="leading-tight">
                <p class="text-sm font-bold text-slate-900 dark:text-white tracking-wide">Hospital EMR</p>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 font-medium tracking-widest uppercase">Healthcare Management</p>
            </div>
        </div>

        {{-- Scrollable nav --}}
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

            {{-- Dashboard --}}
            @php $isDashboard = request()->routeIs('dashboard'); @endphp
            <a href="{{ route('dashboard') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isDashboard
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            {{-- Section: MAIN MENU --}}
            <p class="pt-4 pb-1 px-3 text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Main Menu</p>

            @php $isPatCreate = request()->routeIs('patients.create'); @endphp
            <a href="{{ route('patients.create') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isPatCreate
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Patient Registration
            </a>

            @php $isPatIndex = request()->routeIs('patients.index'); @endphp
            <a href="{{ route('patients.index') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isPatIndex
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Patient Search
            </a>

            @php $isCardIndex = request()->routeIs('cards.*'); @endphp
            <a href="{{ route('cards.index') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isCardIndex
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                </svg>
                Patient Card
            </a>

            {{-- Section: CLINICAL & ADMIN --}}
            <p class="pt-4 pb-1 px-3 text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Clinical &amp; Admin</p>

            @php $isDocIndex = request()->routeIs('doctors.*'); @endphp
            <a href="{{ route('doctors.index') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isDocIndex
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Doctors
            </a>

            @php $isApptIndex = request()->routeIs('appointments.*'); @endphp
            <a href="{{ route('appointments.index') }}"
               class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                      {{ $isApptIndex
                          ? 'bg-sky-50 dark:bg-teal-500/15 text-sky-600 dark:text-teal-300 border-l-2 border-sky-500 dark:border-teal-400'
                          : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Appointment Management
            </a>

            {{-- Section: EMR REPORTS --}}
            <p class="pt-4 pb-1 px-3 text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest">EMR Reports</p>

            @foreach([
                ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Patient Management'],
                ['icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Patient Admission'],
                ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Encounter Report'],
            ] as $mod)
            <a href="#" onclick="return false;"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-400/60 dark:text-slate-500/60 cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $mod['icon'] }}"/>
                </svg>
                <span class="flex-1 truncate">{{ $mod['label'] }}</span>
                <span class="text-[9px] font-semibold bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-slate-500 px-1.5 py-0.5 rounded uppercase tracking-wider shrink-0">New</span>
            </a>
            @endforeach

        </nav>

        {{-- Bottom pinned: Settings --}}
        <div class="shrink-0 border-t border-slate-200 dark:border-white/10 px-3 py-3">
            <button onclick="openSettings()"
               class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Settings
            </button>
        </div>

    </aside>

    {{-- ═══════════════════════════════════════════════════════
         RIGHT COLUMN (header + content)
    ═══════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col ml-64 min-h-screen">

        {{-- Top Header --}}
        <header class="h-16 bg-white dark:bg-[#1b2026] border-b border-slate-200 dark:border-white/10 flex items-center justify-between px-6 shrink-0 sticky top-0 z-20 transition-colors duration-200">

            {{-- Page title --}}
            <h2 class="text-sm font-semibold text-slate-700 dark:text-slate-200 tracking-wide">
                @yield('page_title', 'Dashboard')
            </h2>

            {{-- Right controls --}}
            <div class="flex items-center gap-3">

                {{-- Dark / Light toggle --}}
                <button id="theme-toggle"
                        onclick="document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light'); syncThemeIcon();"
                        title="Toggle dark/light mode"
                        class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-white/15 transition-colors">
                    {{-- Sun: visible in dark mode --}}
                    <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m8.66-9h-1M4.34 12h-1m15.07-6.07-.71.71M6.34 17.66l-.71.71m12.73 0-.71-.71M6.34 6.34l-.71-.71M12 5a7 7 0 100 14A7 7 0 0012 5z"/>
                    </svg>
                    {{-- Moon: visible in light mode --}}
                    <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                </button>

                {{-- Settings icon --}}
                <button onclick="openSettings()" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-white/15 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </button>

                {{-- Notifications --}}
                <div class="relative">
                    <button id="notif-btn" onclick="toggleNotif()" class="relative w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/8 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200 dark:hover:bg-white/15 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white dark:border-[#1b2026]"></span>
                    </button>
                    <div id="notif-panel" class="hidden absolute right-0 top-10 w-80 bg-white dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl shadow-2xl z-50">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-200 dark:border-white/10">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Notifications</p>
                            <span class="text-xs bg-blue-100 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded-full font-medium">3 new</span>
                        </div>
                        <ul class="divide-y divide-slate-100 dark:divide-white/5 max-h-72 overflow-y-auto">
                            <li class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white">New appointment booked</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">A new appointment has been scheduled for today.</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">2 minutes ago</p>
                            </li>
                            <li class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white">Patient record updated</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Patient details were modified in the system.</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">1 hour ago</p>
                            </li>
                            <li class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white">Doctor profile added</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">A new doctor has been registered in the system.</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">3 hours ago</p>
                            </li>
                        </ul>
                        <div class="px-4 py-2.5 border-t border-slate-200 dark:border-white/10">
                            <button onclick="clearNotif()" class="text-xs text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Mark all as read</button>
                        </div>
                    </div>
                </div>

                {{-- User pill --}}
                <div class="flex items-center gap-2 bg-slate-100 dark:bg-white/8 rounded-lg px-3 py-1.5">
                    <div class="w-6 h-6 rounded-full bg-blue-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <p class="text-xs font-semibold text-slate-900 dark:text-white">Administrator</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">admin@hospital.com</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>

            </div>
        </header>

        {{-- Main content --}}
        <main class="flex-1 p-6">

            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')

        </main>
    </div>

    {{-- ═══════════════════════════════════════════════════════
         SETTINGS SLIDE-OVER PANEL
    ═══════════════════════════════════════════════════════ --}}
    <div id="settings-backdrop" onclick="closeSettings()"
         class="hidden fixed inset-0 bg-black/40 dark:bg-black/60 z-40 backdrop-blur-sm"></div>

    <div id="settings-panel"
         class="fixed top-0 right-0 h-full w-96 bg-white dark:bg-[#1b2026] border-l border-slate-200 dark:border-white/10 z-50 flex flex-col translate-x-full transition-transform duration-300">

        <div class="h-16 flex items-center justify-between px-5 border-b border-slate-200 dark:border-white/10 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-500/15 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">System Settings</p>
            </div>
            <button onclick="closeSettings()" class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-white/8 hover:bg-slate-200 dark:hover:bg-white/15 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-6">

            <div>
                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Administrator Profile</p>
                <div class="bg-slate-50 dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-white">Administrator</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">admin@hospital.com</p>
                        <span class="inline-block mt-1 text-[9px] font-semibold bg-blue-100 dark:bg-blue-500/15 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded-full uppercase tracking-wider">Super Admin</span>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Notifications</p>
                <div class="bg-slate-50 dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl divide-y divide-slate-100 dark:divide-white/5">
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">Email Alerts</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Appointment &amp; patient notifications</p>
                        </div>
                        <button onclick="toggleSwitch(this)" data-on="true"
                                class="relative w-10 h-5 rounded-full bg-blue-600 transition-colors focus:outline-none">
                            <span class="absolute top-0.5 left-5 w-4 h-4 bg-white rounded-full shadow transition-all"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">SMS Reminders</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Remind patients before appointments</p>
                        </div>
                        <button onclick="toggleSwitch(this)" data-on="false"
                                class="relative w-10 h-5 rounded-full bg-slate-200 dark:bg-white/10 transition-colors focus:outline-none">
                            <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-all"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">System Alerts</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Critical system notifications</p>
                        </div>
                        <button onclick="toggleSwitch(this)" data-on="true"
                                class="relative w-10 h-5 rounded-full bg-blue-600 transition-colors focus:outline-none">
                            <span class="absolute top-0.5 left-5 w-4 h-4 bg-white rounded-full shadow transition-all"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Display</p>
                <div class="bg-slate-50 dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl divide-y divide-slate-100 dark:divide-white/5">
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">Compact Tables</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Reduce row padding in list views</p>
                        </div>
                        <button onclick="toggleSwitch(this)" data-on="false"
                                class="relative w-10 h-5 rounded-full bg-slate-200 dark:bg-white/10 transition-colors focus:outline-none">
                            <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-all"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-900 dark:text-white">Show Row Numbers</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Display index in all tables</p>
                        </div>
                        <button onclick="toggleSwitch(this)" data-on="false"
                                class="relative w-10 h-5 rounded-full bg-slate-200 dark:bg-white/10 transition-colors focus:outline-none">
                            <span class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-all"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">System</p>
                <div class="bg-slate-50 dark:bg-[#22282f] border border-slate-200 dark:border-white/10 rounded-xl divide-y divide-slate-100 dark:divide-white/5">
                    <div class="px-4 py-3">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Application Version</p>
                        <p class="text-sm text-slate-900 dark:text-white font-semibold">Hospital EMR v1.0.0</p>
                    </div>
                    <div class="px-4 py-3">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Environment</p>
                        <span class="inline-block text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded-full">Production</span>
                    </div>
                    <div class="px-4 py-3">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">Database Status</p>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                            <span class="text-sm text-slate-900 dark:text-white">Connected</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="shrink-0 border-t border-slate-200 dark:border-white/10 p-4">
            <button onclick="closeSettings()"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                Close Settings
            </button>
        </div>
    </div>

    @stack('scripts')

    <script>
        function syncThemeIcon() {
            var dark = document.documentElement.classList.contains('dark');
            document.getElementById('icon-sun').classList.toggle('hidden', !dark);
            document.getElementById('icon-moon').classList.toggle('hidden', dark);
        }
        syncThemeIcon();

        function openSettings() {
            document.getElementById('settings-backdrop').classList.remove('hidden');
            var p = document.getElementById('settings-panel');
            p.classList.remove('translate-x-full');
            p.classList.add('translate-x-0');
            closeNotif();
        }
        function closeSettings() {
            var p = document.getElementById('settings-panel');
            p.classList.add('translate-x-full');
            p.classList.remove('translate-x-0');
            document.getElementById('settings-backdrop').classList.add('hidden');
        }
        function toggleNotif() {
            document.getElementById('notif-panel').classList.toggle('hidden');
        }
        function closeNotif() {
            document.getElementById('notif-panel').classList.add('hidden');
        }
        function clearNotif() {
            var badge = document.querySelector('#notif-btn .bg-red-500');
            if (badge) badge.remove();
            document.querySelectorAll('#notif-panel li').forEach(function(li) { li.style.opacity = '0.4'; });
        }
        function toggleSwitch(btn) {
            var on = btn.dataset.on === 'true';
            var thumb = btn.querySelector('span');
            if (on) {
                btn.dataset.on = 'false';
                btn.classList.remove('bg-blue-600');
                btn.classList.add('bg-slate-200', 'dark:bg-white/10');
                thumb.classList.replace('left-5', 'left-0.5');
            } else {
                btn.dataset.on = 'true';
                btn.classList.remove('bg-slate-200', 'dark:bg-white/10');
                btn.classList.add('bg-blue-600');
                thumb.classList.replace('left-0.5', 'left-5');
            }
        }
        document.addEventListener('click', function(e) {
            var btn = document.getElementById('notif-btn');
            var panel = document.getElementById('notif-panel');
            if (btn && panel && !btn.contains(e.target) && !panel.contains(e.target)) {
                panel.classList.add('hidden');
            }
        });
    </script>

</body>
</html>

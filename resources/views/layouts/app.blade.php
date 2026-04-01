<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pustaka') — Perpustakaan</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        slate: {
                            850: '#1e293b',
                            950: '#0f172a',
                        },
                        dark: {
                            DEFAULT: '#121212',
                            card: '#1e1e1e',
                            border: '#B0B0B0',
                            hover: '#E0E0E0'
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'dark-soft': '0 4px 20px -5px rgba(0, 0, 0, 0.5)',
                    }
                },
            },
        }
    </script>

    {{-- Dark Mode Init Script --}}
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link.active { 
            background-color: #312e81; 
            color: white !important; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 40px -1px rgba(0, 0, 0, 0.06);
        }
        .sidebar-link:not(.active):hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .dark ::-webkit-scrollbar-thumb { background: #334155; }
        .dark ::-webkit-scrollbar-thumb:hover { background: #475569; }

        .dropdown-animate {
            animation: dropdownFade 0.2s ease-out;
        }
        @keyframes dropdownFade {
            from { opacity: 0; transform: scale(0.95) translateY(-10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .badge-pulse { animation: pulse 2s cubic-bezier(.4,0,.6,1) infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
        
        main { animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from{opacity:0; transform: translateY(5px);} to{opacity:1; transform: none;} }
    </style>

    @stack('styles')
</head>
<body class="h-full text-slate-800 bg-[#f5f7fa] dark:text-white dark:bg-dark font-sans transition-colors duration-300 antialiased selection:bg-indigo-100 selection:text-indigo-900">
    <script>
        // Sidebar State Check (Prevent Flicker)
        if (localStorage.getItem('sidebar-collapsed') === 'true' && window.innerWidth >= 768) {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>
    {{-- ======================= MAIN WRAPPER ======================= --}}
    <div class="flex min-h-screen bg-[#f8fafc] overflow-hidden">
        
        {{-- Sidebar (True Sibling on Desktop) --}}
        @if(auth()->check())
            @if(auth()->user()->role !== 'anggota')
                <x-admin.sidebar />
            @else
                <aside class="fixed inset-y-0 left-0 z-50 w-80 bg-[#00bcd4] text-white transform -translate-x-full md:relative md:translate-x-0 flex-shrink-0 transition-all duration-300 shadow-xl overflow-y-auto custom-scrollbar" id="adminSidebar">
                    <div class="flex flex-col p-6 min-h-full">
                        {{-- Logo Section --}}
                        <div class="flex items-center gap-2 mb-10 px-2">
                            <div class="bg-white rounded-lg p-1.5 w-8 h-8 flex items-center justify-center shadow-lg flex-shrink-0">
                                @if(isset($appSettings['app_logo']) && $appSettings['app_logo'])
                                    <img src="{{ asset('storage/' . $appSettings['app_logo']) . '?v=' . time() }}" alt="Logo" class="w-full h-full object-cover rounded-sm">
                                @else
                                    <i class="fas fa-book-reader text-[#00bcd4] text-sm"></i>
                                @endif
                            </div>
                            <div class="leading-none">
                                <h1 class="text-[10px] font-black uppercase tracking-tight text-white">
                                    {!! str_replace(' ', '<br>', $appSettings['app_name'] ?? 'Perpustakaan<br>Digital') !!}
                                </h1>
                            </div>
                        </div>

                        {{-- User Profile Section (Matching Admin Style) --}}
                        <div class="flex flex-col items-center mb-10 px-2">
                            <div class="relative">
                                <div class="absolute inset-0 bg-white/20 rounded-full blur-sm"></div>
                                <div class="relative w-16 h-16 rounded-full border-2 border-white/50 bg-white shadow-xl flex items-center justify-center text-[#00bcd4] font-black text-xl overflow-hidden">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) . '?v=' . time() }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </div>
                            </div>
                            <div class="mt-3 text-center">
                                <h2 class="text-sm font-black tracking-tight text-white capitalize leading-none">{{ auth()->user()->name }}</h2>
                                <p class="text-[9px] font-bold text-white/80 uppercase tracking-widest mt-1">{{ auth()->user()->role_label }}</p>
                            </div>
                        </div>
                        
                        <nav class="flex-1 space-y-6 overflow-y-auto custom-scrollbar -mr-2 pr-2">
                            <div class="space-y-6">
                                @yield('sidebar-nav')
                            </div>
                        </nav>
                    </div>
                </aside>
            @endif
        @endif

        {{-- Main Column --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            
            {{-- Top Navbar --}}
            @if(auth()->check())
                @if(auth()->user()->role !== 'anggota')
                    <x-admin.topbar />
                @else
                    <header class="h-16 bg-white border-b border-slate-200/60 flex items-center justify-between px-6 lg:px-10 z-40 flex-shrink-0">
                        <div class="flex items-center gap-4">
                            <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                <i class="fas fa-bars-staggered text-sm"></i>
                            </button>
                            <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">@yield('page-title', 'Dashboard')</h2>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex flex-col items-end leading-none hidden sm:flex">
                                <span class="text-[11px] font-black text-slate-800 uppercase">{{ auth()->user()->name }}</span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ auth()->user()->role_label }}</span>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200 overflow-hidden">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-user-circle text-lg"></i>
                                @endif
                            </div>
                        </div>
                    </header>
                @endif
            @endif

            {{-- Main Content Area --}}
            <main class="flex-1 overflow-y-auto p-4 md:p-8 lg:p-10 custom-scrollbar bg-slate-50/50">
                <div class="max-w-[1600px] mx-auto w-full">
                    @yield('content')
                </div>
            </main>

            {{-- Footer --}}
            <footer class="h-12 bg-white border-t border-slate-200 flex items-center justify-between px-8 text-slate-400">
                <span class="text-[10px] font-bold uppercase tracking-widest">&copy; {{ date('Y') }} {{ $appSettings['app_name'] ?? 'DigiLib' }}</span>
            </footer>
        </div>
    </div>

    {{-- Mobile Overlay --}}
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    <script>
        // Theme Toggle Logic
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            // Dispatch event for other components if needed
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: isDark ? 'dark' : 'light' } }));
        }

        // Sidebar Toggle
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        function toggleSidebar() {
            if (sidebar) {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        }

        // Dropdown Toggle
        function toggleDropdown(event) {
            if (event) event.stopPropagation();
            const menu = document.getElementById('dropdownMenu');
            const icon = document.getElementById('dropdownIcon');
            if (menu && icon) {
                menu.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            }
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profileDropdown');
            const menu = document.getElementById('dropdownMenu');
            const icon = document.getElementById('dropdownIcon');
            if (dropdown && !dropdown.contains(e.target) && menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (icon) icon.classList.remove('rotate-180');
            }
        });

        // Auto-dismiss alerts
        document.querySelectorAll('.alert').forEach(el => {
            setTimeout(() => {
                el.style.transition = 'all 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';
                setTimeout(() => el.remove(), 400);
            }, 6000);
        });
    </script>

    @stack('scripts')
</body>
</html>

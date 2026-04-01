{{-- resources/views/partials/header.blade.php --}}
<header class="fixed top-0 left-0 right-0 z-50 h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 sm:px-6">

    {{-- Left Side: Hamburger + Logo grouped together --}}
    <div class="flex items-center gap-1 sm:gap-3">
        {{-- Hamburger button — only visible on mobile --}}
      <button onclick="openSidebar()"
                class="lg:hidden flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition-colors"
                aria-label="Open menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold text-gray-900 text-lg tracking-tight">
            <span class="w-7 h-7 bg-gray-900 rounded-md flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </span>
            MyApp
        </a>
    </div>

    {{-- Right Side Actions --}}
    <div class="flex items-center gap-4">

        {{-- Search --}}
        <div class="relative hidden sm:block">
            <input
                type="text"
                placeholder="Search..."
                class="w-52 pl-9 pr-4 py-1.5 text-sm bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent placeholder-gray-400"
            />
            <svg class="absolute left-2.5 top-2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        {{-- Notification Bell --}}
        <button class="relative p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        {{-- Avatar / User Menu --}}
        <div class="relative hidden lg:block" id="doctor-user-menu">
            <button onclick="toggleUserDropdown('doctor')" class="flex items-center gap-2 cursor-pointer group focus:outline-none">
                <div class="w-8 h-8 rounded-full bg-gray-900 text-white text-sm font-medium flex items-center justify-center">
                    JD
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-800 leading-tight">Dr. {{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 leading-tight">Doctor</p>
                </div>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" id="doctor-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Dropdown Menu --}}
            <div id="doctor-user-dropdown"
                 class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-2 opacity-0 invisible translate-y-1 transition-all duration-200 ease-out z-50">

                {{-- User Info Header --}}
                <div class="px-4 py-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gray-900 text-white text-sm font-medium flex items-center justify-center">
                        JD
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Dr. {{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    
                    </div>
                </div>

                {{-- Menu Items --}}
                <div class="py-1">
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Settings
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Support / Help
                    </a>
                </div>

                {{-- Dark Mode Toggle --}}
                <div class="border-t border-gray-100 py-1">
                    <button onclick="toggleDarkMode()" class="flex items-center justify-between w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            Dark Mode
                        </span>
                        <div id="doctor-dark-mode-toggle" class="relative w-9 h-5 bg-gray-200 rounded-full transition-colors duration-200">
                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform duration-200"></div>
                        </div>
                    </button>
                </div>

                

                {{-- Logout --}}
                <div class="border-t border-gray-100 py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Log out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Avatar (mobile only — no dropdown) --}}
        <div class="flex items-center gap-2 cursor-pointer group lg:hidden">
            <div class="w-8 h-8 rounded-full bg-gray-900 text-white text-sm font-medium flex items-center justify-center">
                JD
            </div>
        </div>

    </div>
</header>



@push('scripts')
<script>
    function toggleUserDropdown(role) {
        const dropdown = document.getElementById(`${role}-user-dropdown`);
        const chevron = document.getElementById(`${role}-chevron`);
        
        if (dropdown.classList.contains('opacity-0')) {
            dropdown.classList.remove('opacity-0', 'invisible', 'translate-y-1');
            dropdown.classList.add('opacity-100', 'visible', 'translate-y-0');
            chevron.classList.add('rotate-180');
        } else {
            dropdown.classList.add('opacity-0', 'invisible', 'translate-y-1');
            dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
            chevron.classList.remove('rotate-180');
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const roles = ['admin', 'doctor', 'patient'];
        
        roles.forEach(role => {
            const menu = document.getElementById(`${role}-user-menu`);
            if (menu && !menu.contains(event.target)) {
                const dropdown = document.getElementById(`${role}-user-dropdown`);
                const chevron = document.getElementById(`${role}-chevron`);
                
                if (dropdown && !dropdown.classList.contains('opacity-0')) {
                    dropdown.classList.add('opacity-0', 'invisible', 'translate-y-1');
                    dropdown.classList.remove('opacity-100', 'visible', 'translate-y-0');
                    if (chevron) chevron.classList.remove('rotate-180');
                }
            }
        });
    });

    function toggleDarkMode() {
        const roles = ['admin', 'doctor', 'patient'];
        const isDark = document.body.classList.contains('dark');
        
        if (isDark) {
            document.body.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            document.body.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }

        roles.forEach(role => {
            const toggle = document.getElementById(`${role}-dark-mode-toggle`);
            if (toggle) {
                const circle = toggle.querySelector('div');
                if (isDark) {
                    toggle.classList.replace('bg-blue-600', 'bg-gray-200');
                    circle.classList.remove('translate-x-4');
                } else {
                    toggle.classList.replace('bg-gray-200', 'bg-blue-600');
                    circle.classList.add('translate-x-4');
                }
            }
        });
    }

    // Set initial dark mode state
    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.body.classList.add('dark');
            const roles = ['admin', 'doctor', 'patient'];
            roles.forEach(role => {
                const toggle = document.getElementById(`${role}-dark-mode-toggle`);
                if (toggle) {
                    const circle = toggle.querySelector('div');
                    toggle.classList.replace('bg-gray-200', 'bg-blue-600');
                    circle.classList.add('translate-x-4');
                }
            });
        } else {
            document.body.classList.remove('dark');
        }
    });
</script>
@endpush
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
        <div class="flex items-center gap-2 cursor-pointer group">
            <div class="w-8 h-8 rounded-full bg-gray-900 text-white text-sm font-medium flex items-center justify-center">
                JD
            </div>
            <div class="hidden sm:block">
                <p class="text-sm font-medium text-gray-800 leading-tight">John Doe</p>
                <p class="text-xs text-gray-400 leading-tight">Admin</p>
            </div>
        </div>

    </div>
</header>
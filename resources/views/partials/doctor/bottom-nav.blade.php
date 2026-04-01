{{-- resources/views/partials/doctor/bottom-nav.blade.php --}}
@php $activeNav = $activeNav ?? 'dashboard'; @endphp

<nav id="bottom-nav"
     class="fixed bottom-0 inset-x-0 z-50 bg-white/80 backdrop-blur-xl border-t border-gray-200/60
            flex lg:hidden items-center justify-around
            h-16 px-1
            safe-area-bottom">  

    {{-- Dashboard --}}
    <a href="{{ url('/dashboard') }}"
       class="flex flex-col items-center justify-center gap-0.5 flex-1 py-1.5 rounded-xl transition-all duration-200 group
              {{ $activeNav === 'dashboard' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
        <span class="relative flex items-center justify-center w-10 h-7 rounded-full transition-colors duration-200
                     {{ $activeNav === 'dashboard' ? 'bg-gray-900/10' : 'group-hover:bg-gray-100' }}">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </span>
        <span class="text-[10px] font-semibold leading-none tracking-wide">Home</span>
    </a>

    {{-- Users --}}
    <a href="{{ url('/users') }}"
       class="flex flex-col items-center justify-center gap-0.5 flex-1 py-1.5 rounded-xl transition-all duration-200 group
              {{ $activeNav === 'users' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
        <span class="relative flex items-center justify-center w-10 h-7 rounded-full transition-colors duration-200
                     {{ $activeNav === 'users' ? 'bg-gray-900/10' : 'group-hover:bg-gray-100' }}">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>
        <span class="text-[10px] font-semibold leading-none tracking-wide">Users</span>
    </a>

    {{-- Analytics --}}
    <a href="{{ url('/analytics') }}"
       class="flex flex-col items-center justify-center gap-0.5 flex-1 py-1.5 rounded-xl transition-all duration-200 group
              {{ $activeNav === 'analytics' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
        <span class="relative flex items-center justify-center w-10 h-7 rounded-full transition-colors duration-200
                     {{ $activeNav === 'analytics' ? 'bg-gray-900/10' : 'group-hover:bg-gray-100' }}">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </span>
        <span class="text-[10px] font-semibold leading-none tracking-wide">Analytics</span>
    </a>

    {{-- Settings --}}
    <a href="{{ url('/settings') }}"
       class="flex flex-col items-center justify-center gap-0.5 flex-1 py-1.5 rounded-xl transition-all duration-200 group
              {{ $activeNav === 'settings' ? 'text-gray-900' : 'text-gray-400 hover:text-gray-600' }}">
        <span class="relative flex items-center justify-center w-10 h-7 rounded-full transition-colors duration-200
                     {{ $activeNav === 'settings' ? 'bg-gray-900/10' : 'group-hover:bg-gray-100' }}">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>
        <span class="text-[10px] font-semibold leading-none tracking-wide">Settings</span>
    </a>

    {{-- More (opens sidebar) --}}
   <button onclick="toggleSidebar()"
        class="flex flex-col items-center justify-center gap-0.5 flex-1 py-1.5 rounded-xl transition-all duration-200 group
               text-gray-400 hover:text-gray-600">
    <span class="relative flex items-center justify-center w-10 h-7 rounded-full transition-colors duration-200
                 group-hover:bg-gray-100">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </span>
    <span class="text-[10px] font-semibold leading-none tracking-wide">More</span>
</button>
</nav>



<style>
    .safe-area-bottom {
        padding-bottom: env(safe-area-inset-bottom, 0px);
    }
</style>


@push('bottom-nav-scripts')
<script>
    console.log('Bottom nav script loaded');
</script>
@endpush

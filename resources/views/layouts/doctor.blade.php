<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'MyApp')</title>

    {{-- Tailwind CSS CDN (replace with Vite in production) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Mono&display=swap" rel="stylesheet" />

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        code { font-family: 'DM Mono', monospace; }
    </style>

    {{-- Page-specific styles   --}}
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    {{-- Top Header --}}
    @include('partials.doctor.header')

    <div class="flex min-h-screen pt-16">

        {{-- Sidebar --}}
        @include('partials.doctor.sidebar')

        {{-- Mobile Bottom Navigation --}}
       @include('partials.doctor.bottom-nav')

        {{-- Main Content Area --}}
       <main class="flex-1 lg:ml-60 p-8 pb-20 lg:pb-8">

            {{-- Page Header (title + breadcrumb) --}}
            @hasSection('page-title')
                <div class="mb-8">
                    <h1 class="text-2xl font-semibold text-gray-900">@yield('page-title')</h1>
                    @hasSection('breadcrumb')
                        <p class="text-sm text-gray-400 mt-1">@yield('breadcrumb')</p>
                    @endif
                </div>
            @endif

            {{-- Main Slot --}}
            @yield('content')

        </main>
    </div>

    {{-- Footer --}}
   {{-- @include('partials.footer')--}}

   <script>
    function openSidebar() {
        const sidebar = document.getElementById('main-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('opacity-0', 'pointer-events-none');
        backdrop.classList.add('opacity-100');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('main-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('opacity-0', 'pointer-events-none');
        backdrop.classList.remove('opacity-100');
        document.body.classList.remove('overflow-hidden');  
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('main-sidebar');
        if (sidebar.classList.contains('-translate-x-full')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    }

            </script>


@stack('scripts')

</body>
</html>
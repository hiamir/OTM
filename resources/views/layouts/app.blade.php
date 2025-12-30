<!DOCTYPE html>
<html
    id="@yield('html-id', 'HTML')"
    lang="en"
    class="@yield('html-class')"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Active menu detection -->
    <meta name="current-route" content="{{ Route::currentRouteName() }}">

    <title>@yield('title', config('app.name'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="@yield('body-class', 'bg-gray-50')"
    x-data="appLayout"
    x-resize.document="wWidth = $width; hHeight = $height"
    @open-eic-drawer.window="drawerBackground = true"
    @close-eic-drawer.window="drawerBackground = false"
    @open-highlight-drawer.window="drawerBackground = true"
    @close-highlight-drawer.window="drawerBackground = false"
    :class="[drawerBackground ? 'overflow-y-hidden' : 'overflow-y-auto']"
    x-init="init()"
>

{{-- Page Wrapper --}}
<div class="bg-white">

    {{-- Header --}}
    <div class="header-wrapper">
        @hasSection('header')
            @yield('header')
        @else
            @include('layouts.header')
        @endif
    </div>

    {{-- Main Content --}}
    <main class="flex-1 relative">

        <!-- Scroll progress bar -->
        <div x-data="scrollProgress" x-init="init()" x-cloak class="fixed inset-x-0 top-0 z-50">
            <div
                class="h-2 bg-amber-500 transition-all duration-150"
                :style="`width: ${percent}%`">
            </div>
        </div>

        <!-- Loader -->
        <div id="loader-main" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white">
            <div class="loader" role="status" aria-label="Loading Oman Medical Journal">
                OMJ
            </div>
        </div>

        <!-- Disable scroll & hide loader -->
        <script>
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';

            window.addEventListener('load', function () {
                const loader = document.getElementById('loader-main');
                loader.style.opacity = '0';
                loader.style.transition = 'opacity 0.6s ease-out';
                setTimeout(() => {
                    loader.style.display = 'none';
                    document.documentElement.style.overflow = '';
                    document.body.style.overflow = '';
                }, 600);
            });

            // Fallback: hide loader after 5s
            setTimeout(() => {
                const loader = document.getElementById('loader-main');
                if (loader && loader.style.display !== 'none') {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                        document.documentElement.style.overflow = '';
                        document.body.style.overflow = '';
                    }, 600);
                }
            }, 5000);
        </script>

        <!-- Back to top button -->
        <button
            id="back-to-top"
            type="button"
            class="fixed bottom-8 right-8 z-40 text-white bg-blue-700 hover:bg-blue-800 rounded-full p-3 shadow-lg">
            <svg class="w-5 h-5 rotate-[-90deg]" fill="none" stroke="currentColor" viewBox="0 0 14 10">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M1 5h12m0 0L9 1m4 4L9 9"/>
            </svg>
        </button>

        {{-- Page content --}}
        @yield('content')

    </main>

    {{-- Footer --}}
    <div class="footer-wrapper">
        @hasSection('footer')
            @yield('footer')
        @else
            @include('layouts.footer')
        @endif
    </div>

</div>

{{-- Overlays / Drawers / Modals --}}
@yield('overlays')

@livewireScriptConfig
@stack('scripts')

</body>
</html>

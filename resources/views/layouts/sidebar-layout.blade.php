@extends('layouts.app')

@section('content')
    <!-- Mobile drawer overlay -->
    <div id="mobileOverlay" class="fixed inset-0 z-30 bg-black/50 hidden"></div>

    <div class="flex w-full">
        <div id="content-wrapper"
             class="container relative max-w-7xl w-full mx-auto flex flex-row p-8">

            {{-- Sidebar --}}
            @include('partials.sidebar')

            {{-- Main Content --}}
            <div id="content" class="flex-1 lg:ml-0">
                {{-- Page header --}}
                <section class="flex flex-row space-x-3 mb-4">
                    <button id="desktopSidebarButton" class="flex relative !z-10">
                        @include('partials.sidebar-toggle')
                    </button>

                    <button id="mobileSidebarButton"
                            class="sidebar-toggle-mobile absolute top-4 right-4 z-50 flex lg:hidden">
                        @include('partials.hamburger')
                    </button>

                    <h2 class="page-title">
                        @yield('page-title')
                    </h2>
                </section>

                {{-- Page specific content --}}
                @yield('page-content')
            </div>
        </div>
    </div>
@endsection

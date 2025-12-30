<header
    x-data="headerNavigation()"
    x-init="init()"
    x-ref="header"
    class="omj-blue relative"
>
    <nav class="mx-auto max-w-7xl px-6 pt-10 pb-4 lg:pt-5">

        <!-- ================= TOP BAR ================= -->
        <div class="relative flex flex-col items-center justify-between gap-6 md:flex-row">
            <a href="{{ route('home') }}" class="flex flex-col items-center md:flex-row md:items-center">
                <img src="{{ $omj['company_logo'] ?? asset('images/logo.png') }}" class="h-10 md:h-12" alt="OMJ">
                <div class="md:ml-4 text-center md:text-left">
                    <h1 class="font-garamond text-xl uppercase tracking-widest text-white">
                        {{ $omj['department_name'] ?? "Oman Medical Journal" }}
                    </h1>
                    <div class="mt-1 flex items-center justify-center md:justify-start text-blue-300 text-xs">
                        <x-icon.lock class="h-3 w-3 mr-1"/>
                        {{ $omj['access_policy'] ?? "open access"}}
                    </div>
                </div>
            </a>

            <div class="flex items-center">
                <img src="{{ $omj['logo2040'] ?? asset('images/2040logo.png') }}" class="max-h-14 md:max-h-24" alt="OMJ 2040">
            </div>

            <button @click="toggleMainMenu = !toggleMainMenu" class="lg:hidden text-white">
                <x-icon.menu class="h-8 w-8"/>
            </button>
        </div>

        <!-- ================= DESKTOP MENU ================= -->
        <div class="mt-5 hidden lg:flex lg:items-center lg:justify-between w-full">
            <ul class="flex gap-10 text-white font-semibold flex-1">

                <!-- Articles & Issues -->
                <li x-bind:class="activeMenu === 'articles' ? 'active' : ''" class="relative">
                    <button @click="toggleSubMenu('articles')" class="flex items-center gap-1 menu-text hover:text-yellow-300 transition-colors duration-200">
                        Articles & Issues
                        <x-icon.chevron-down
                            class="h-5 w-5 text-gray-400 transition-transform duration-200"
                            x-bind:class="openSubMenu === 'articles' ? 'rotate-180' : ''"
                        />
                    </button>

                    <div x-show="openSubMenu === 'articles'" @click.away="closeSubMenu()" x-transition class="absolute left-0 top-full mt-4 w-screen max-w-2xl rounded-b-xl bg-white shadow-xl p-6 break-words whitespace-normal">
                        <a href="{{ route('404') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.bolt class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Latest Issue</p>
                                <p class="text-sm text-gray-600">Read the most recent issue of OMJ</p>
                            </div>
                        </a>
                        <a href="{{ route('404') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.globe class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Online First</p>
                                <p class="text-sm text-gray-600">Read recently accepted articles published online</p>
                            </div>
                        </a>
                        <!-- Add other submenu links as needed -->
                    </div>
                </li>

                <!-- Publish -->
                <li x-bind:class="activeMenu === 'publish' ? 'active' : ''" class="relative">
                    <button @click="toggleSubMenu('publish')" class="flex items-center gap-1 menu-text hover:text-yellow-300 transition-colors duration-200">
                        Publish
                        <x-icon.chevron-down
                            class="h-5 w-5 text-gray-400 transition-transform duration-200"
                            x-bind:class="openSubMenu === 'publish' ? 'rotate-180' : ''"
                        />
                    </button>

                    <div x-show="openSubMenu === 'publish'" @click.away="closeSubMenu()" x-transition class="absolute left-0 top-full mt-4 w-screen max-w-2xl rounded-b-xl bg-white shadow-xl p-6">
                        <a href="{{ safe_route('guidelines-for-reviewer') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.user-group class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Peer review guidelines</p>
                                <p class="text-sm text-gray-600">Peer reviewer is responsible for critiquing manuscripts</p>
                            </div>
                        </a>
                        <a href="{{ safe_route('policy') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.document-check class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Policy</p>
                                <p class="text-sm text-gray-600">OMJ has policies to ensure research integrity</p>
                            </div>
                        </a>
                    </div>
                </li>

                <!-- About -->
                <li x-bind:class="activeMenu === 'about' ? 'active' : ''" class="relative">
                    <button @click="toggleSubMenu('about')" class="flex items-center gap-1 menu-text hover:text-yellow-300 transition-colors duration-200">
                        About
                        <x-icon.chevron-down
                            class="h-5 w-5 text-gray-400 transition-transform duration-200"
                            x-bind:class="openSubMenu === 'about' ? 'rotate-180' : ''"
                        />
                    </button>

                    <div x-show="openSubMenu === 'about'" @click.away="closeSubMenu()" x-transition class="absolute left-0 top-full mt-4 w-screen max-w-2xl rounded-b-xl bg-white shadow-xl p-6">
                        <a href="{{ safe_route('about-oman-medical-journal') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.information-circle class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">About the Journal</p>
                                <p class="text-sm text-gray-600">General information about Oman Medical Journal</p>
                            </div>
                        </a>
                        <a href="{{ safe_route('editorial-board') }}" class="group flex gap-4 p-4 hover:bg-gray-50 rounded-lg">
                            <div class="flex h-11 w-11 items-center justify-center bg-gray-50 group-hover:bg-white">
                                <x-icon.academic-cap class="h-6 w-6 text-blue-600"/>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Editorial Board</p>
                                <p class="text-sm text-gray-600">Individuals who provide peer reviews for the journal</p>
                            </div>
                        </a>
                    </div>
                </li>

                <!-- Contact -->
                <li x-bind:class="activeMenu === 'contact' ? 'active' : ''">
                    <a href="{{ safe_route('contact') ?? route('404') }}" class="menu-text hover:text-yellow-300 transition-colors duration-200">
                        Contact
                    </a>
                </li>

            </ul>

            <!-- Top right links -->
            <div class="flex items-center gap-10 text-white font-semibold">
                <a href="{{ safe_route('guidelines-for-author') }}" class="menu-text hover:text-yellow-300 transition-colors duration-200">
                    Guideline for Author
                </a>
                <a href="https://www.editorialmanager.com/omj/default.aspx" class="flex items-center gap-1 menu-text hover:text-yellow-300 transition-colors duration-200">
                    Submit Manuscript
                    <x-icon.arrow-up-right class="h-4 w-4"/>
                </a>
            </div>
        </div>
    </nav>

    <!-- Mobile menu can be added here using x-show="toggleMainMenu" -->
</header>


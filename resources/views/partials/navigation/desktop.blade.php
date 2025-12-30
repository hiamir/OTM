<ul x-data="navigation()" class="flex gap-10" role="menubar">
    {{-- Articles & Issues --}}
    <li class="relative">
        <button
            @click="toggle('articles')"
            :aria-expanded="openMenu === 'articles'"
            class="menu-text"
        >
            Articles & Issues
            <x-icon.chevron class="h-4 w-4" />
        </button>

        <div
            x-show="openMenu === 'articles'"
            x-transition
            @click.away="close()"
            role="menu"
            class="dropdown"
        >
            <x-menu.item
                title="Latest Issue"
                description="Read the most recent issue"
                :href="route('404')"
            >
                <x-slot name="icon">
                    <x-icon.bolt class="h-5 w-5" />
                </x-slot>
            </x-menu.item>

            <x-menu.item
                title="Online First"
                description="Recently accepted articles"
                :href="route('404')"
            >
                <x-slot name="icon">
                    <x-icon.globe class="h-5 w-5" />
                </x-slot>
            </x-menu.item>

            <x-menu.item
                title="Supplements"
                description="Published supplements"
                :href="route('404')"
            >
                <x-slot name="icon">
                    <x-icon.pill class="h-5 w-5" />
                </x-slot>
            </x-menu.item>

            <x-menu.item
                title="Browse Archive"
                description="All issues since 2010"
                :href="route('404')"
            >
                <x-slot name="icon">
                    <x-icon.archive class="h-5 w-5" />
                </x-slot>
            </x-menu.item>
        </div>
    </li>

    {{-- Guidelines --}}
    <li>
        <a href="{{ safe_route('guidelines-for-author') }}" class="menu-text">
            Guidelines for Author
        </a>
    </li>

    {{-- About --}}
    <li class="relative">
        <button @click="toggle('about')" class="menu-text">
            About <x-icon.chevron class="h-4 w-4" />
        </button>

        <div x-show="openMenu === 'about'" @click.away="close()" class="dropdown">
            <x-menu.item
                title="About the Journal"
                :href="safe_route('about-oman-medical-journal')"
            />

            <x-menu.item
                title="FAQ"
                :href="safe_route('frequently-asked-questions')"
            />
        </div>
    </li>

    {{-- Contact --}}
    <li>
        <a href="{{ route('404') }}" class="menu-text">
            Contact
        </a>
    </li>
</ul>

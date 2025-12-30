<ul class="flex space-x-4">

    {{-- Articles & Issues --}}
    <li class="relative" x-data="{ key: 'articles' }">
        <button
            @click="toggle(key)"
            :aria-expanded="openMenu === key"
            class="menu-text"
        >
            Articles & Issues
            <x-icon.chevron />
        </button>

        <div
            x-show="openMenu === key"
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

    {{-- Guidelines for Authors --}}
    <li>
        <a href="{{ route('guidelines-for-author') }}" class="menu-text">
            Guidelines for Author
        </a>
    </li>

    {{-- About --}}
    <li class="relative" x-data="{ key: 'about' }">
        <button @click="toggle(key)" class="menu-text">
            About <x-icon.chevron />
        </button>

        <div x-show="openMenu === key" @click.away="close()" class="dropdown">
            <x-menu.item
                title="About the Journal"
                :href="route('about-oman-medical-journal')"
            />

            <x-menu.item
                title="FAQ"
                :href="route('frequently-asked-questions')"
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

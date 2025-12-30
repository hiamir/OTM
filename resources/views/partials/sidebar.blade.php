<div id="asideLeft"
     x-data
     :class="{
        'expanded': isSidebarExpanded,
        'collapsed': !isSidebarExpanded && wWidth >= 1024
     }"
     class="bg-white lg:bg-transparent">

    <aside
        class="flex fixed right-0 top-0 z-40 lg:flex lg:relative
               bg-white lg:bg-transparent flex-col transition-all
               duration-300 ease-in-out overflow-y-auto w-full h-full">

        <nav class="navigation">
            <ul>
                @foreach($page['sections'] ?? [] as $section)
                    @if(!empty($section['name']))
                        <li>
                            <a href="#{{ \Illuminate\Support\Str::slug($section['name']) }}">
                                {{ $section['name'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

    </aside>
</div>

@extends('layouts.sidebar-layout')

@section('html-id', 'guidelines-page')
@section('html-class', 'internal-page scroll-smooth')
@section('body-class', 'guidelines-body bg-gray-50')

@section('title', 'Guidelines for Authors | Oman Medical Journal')

@section('page-title')
    Guidelines for Author
@endsection

@section('page-content')
    <div class="flex flex-col">

        @forelse($page['sections'] ?? [] as $sectionIndex => $section)
            @if($section['is_visible'] ?? true)
                <section id="ref_{{ $sectionIndex + 1 }}" class="flex flex-col">

                    {{-- Section title --}}
                    <h3 class="omj_content {{ $sectionIndex === 0 ? 'content_title_first' : 'content_title' }} flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             class="size-6">
                            <path fill-rule="evenodd"
                                  d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75
                                 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75
                                 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75
                                 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                  clip-rule="evenodd"/>
                        </svg>

                        <span class="ref_heading_1">
                        {{ $section['name'] ?? 'Untitled Section' }}
                    </span>
                    </h3>

                    {{-- Section content --}}
                    <p class="omj_content text_normal">
                    @php
                        $allBlocks = [];
                        $subtitleCount = 0;
                        $afterH3 = false;

                        if (!empty($section['contents'])) {
                            foreach ($section['contents'] as $block) {
                                $allBlocks[] = $block;
                                if (!empty($block['children'])) {
                                    $allBlocks = array_merge($allBlocks, $block['children']);
                                }
                            }
                        }
                    @endphp

                    @foreach($allBlocks as $block)
                        @php
                            $slug = $block['content_type_slug'] ?? 'paragraph';
                            $item = $block['content'][0] ?? [];
                            $isFirstSubtitle = ($slug === 'subtitle' && $subtitleCount === 0);
                            if ($slug === 'subtitle') $subtitleCount++;
                        @endphp

                        @switch($slug)

                            @case('title')
                            <div class="omj_content font-bold uppercase text-2xl sub_title mt-5 mb-2">
                                {{ $item['title'] ?? '' }}
                            </div>
                            @php $afterH3 = false; @endphp
                            @break

                            @case('subtitle')
                            <h6 class="omj_content {{ $isFirstSubtitle ? 'sub_title_first' : 'sub_title' }}">
                                {{ $item['subtitle'] ?? '' }}
                            </h6>
                            @php $afterH3 = false; @endphp
                            @break

                            @case('heading')
                            <h6 class="omj_content sub_title font-bold mt-6 mb-3">
                                {{ $item['text'] ?? '' }}
                            </h6>
                            @php $afterH3 = false; @endphp
                            @break

                            @case('paragraph')
                            @if(!empty($item['paragraph']))
                                {!! Str::of($item['paragraph'])
                                    ->replaceMatches('/<h3[^>]*>(.*?)<\/h3>/is', function ($m) use (&$afterH3) {
                                        $afterH3 = true;
                                        return '<div class="flex sub_sub_title">'.$m[1].'</div>';
                                    })
                                    ->replaceMatches('/<h[2-6][^>]*>(.*?)<\/h[2-6]>/is', function ($m) use (&$subtitleCount, &$afterH3) {
                                        if (str_starts_with($m[0], '<h3')) return $m[0];
                                        $isFirst = ($subtitleCount === 0);
                                        $subtitleCount++;
                                        $afterH3 = false;
                                        return '<h6 class="omj_content '.($isFirst ? 'sub_title_first' : 'sub_title').'">'.$m[1].'</h6>';
                                    })
                                    ->replaceMatches('/<p([^>]*)>/i', '<p class="omj_content text_normal"$1>')
                                    ->replaceMatches('/<(ol|ul)([^>]*)>/i', function ($m) use (&$afterH3) {
                                        $tag = $m[1];
                                        $cls = $afterH3
                                            ? ($tag === 'ul' ? 'sub_sub_title_text list-disc ml-4' : 'sub_sub_title_text list-decimal ml-4')
                                            : ($tag === 'ul' ? 'omj_content list-disc ml-6 mt-3' : 'omj_content numbering_ol text_normal mt-3');
                                        $afterH3 = false;
                                        return "<{$tag} class=\"{$cls}\"{$m[2]}>";
                                    })
                                    ->replaceMatches('/<li([^>]*)>/i', '<li class="omj_content numbering_li"$1>')
                                !!}
                            @endif
                            @break

                            @case('list-item')
                            @php $ordered = $item['ordered'] ?? false; @endphp
                            @if(!empty($item['items']))
                                @if($ordered)
                                    <ol class="omj_content numbering_ol text_normal mt-3">
                                        @foreach($item['items'] as $li)
                                            <li class="omj_content numbering_li">{!! $li['item'] ?? '' !!}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    <ul class="omj_content list-disc ml-6 mt-3">
                                        @foreach($item['items'] as $li)
                                            <li>{!! $li['item'] ?? '' !!}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                            @break

                            @case('link')
                            <a href="{{ $item['url'] ?? '#' }}"
                               target="{{ $item['target'] ?? '_blank' }}"
                               class="omj_content button-blue underline">
                                {{ $item['text'] ?? $item['url'] ?? 'Link' }}
                            </a>
                            @break

                            @case('media')
                            @if(!empty($item['url']))
                                <div class="my-8 flex justify-center">
                                    <img src="{{ Storage::url($item['url']) }}"
                                         alt="{{ $item['alt'] ?? 'Image' }}"
                                         class="max-w-full h-auto rounded-lg shadow-md">
                                </div>
                            @endif
                            @break

                            @default
                            <div class="bg-red-100 p-4 rounded mb-4">
                                <strong>Unknown content type:</strong> {{ $slug }}
                            </div>
                            @endswitch
                            @endforeach
                            </p>

                </section>
            @endif
        @empty
            <p class="text-gray-500">No sections found.</p>
        @endforelse

    </div>
@endsection

@section('meta_description',
    $page['meta_description'] ?? 'Guidelines for Authors submitting to Oman Medical Journal'
)

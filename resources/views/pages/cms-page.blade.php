@extends('layouts.sidebar-layout')

@section('html-id', $htmlId ?? '')
@section('html-class', $htmlClass ?? '')
@section('body-class', $bodyClass ?? '')

@section('title', $title ?? ($page['name'] ?? 'CMS Page'))

@section('page-title')
    {{ $pageTitle ?? ($page['name'] ?? 'CMS Page') }}
@endsection

@section('page-content')
    <div class="flex flex-col">

        {{-- Render sections --}}
        @forelse($page['sections'] ?? [] as $sectionIndex => $section)
            @if($section['is_visible'] ?? true)
                <section id="{{ \Illuminate\Support\Str::slug($section['name']) }}" class="flex flex-col mb-8">

                    {{-- Section title --}}
                    <h3 class="omj_content {{ $sectionIndex === 0 ? 'content_title_first' : 'content_title_first' }} flex items-center gap-2 mb-4">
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
                    @include('pages.partials.render-blocks', ['blocks' => $section['contents'] ?? []])

                </section>
            @endif
        @empty
            <p class="text-gray-500">No sections found.</p>
        @endforelse

        {{-- Render direct content blocks --}}
        @if(!empty($directContentBlocks))
            <section class="flex flex-col mb-8">
                @include('pages.partials.render-blocks', ['blocks' => $directContentBlocks])
            </section>
        @endif

    </div>
@endsection

@section('meta_description', $metaDescription ?? ($page['meta_description'] ?? 'CMS Page'))

@props([
'block',
'isFirst' => false,
])

@php
    $slug = $block['content_type_slug'] ?? 'unknown';
    $content = $block['content'] ?? [];
@endphp

<div class="flex flex-col gap-y-4">

    @switch($slug)

        @case('title')
        <h4 class="omj_content uppercase font-bold text-2xl {{ $isFirst ? 'sub_title_first' : 'sub_title' }}">
            {{ $content[0]['title'] ?? 'Untitled' }}
        </h4>
        @break

        @case('subtitle')
        <h6 class="omj_content italic font-semibold text-xl {{ $isFirst ? 'sub_title_first' : 'sub_title' }}">
            {{ $content[0]['subtitle'] ?? 'Untitled' }}
        </h6>
        @break

        @case('heading')
        @php $level = max(3, min(6, $content[0]['level'] ?? 4)); @endphp
        <h{{ $level }} class="omj_content font-bold text-lg mt-6">
        {{ $content[0]['text'] ?? '' }}
        </h{{ $level }}>
        @break

        @case('paragraph')
        @foreach($content as $item)
            <p class="omj_content text_normal leading-relaxed">
                {!! $item['paragraph'] !!}
            </p>
        @endforeach
        @break

        @case('list-item')
        @php $ordered = $content[0]['ordered'] ?? false; @endphp

        @if($ordered)
            <ol class="omj_content numbering_ol list-decimal ml-6">
                @foreach($content[0]['items'] ?? [] as $item)
                    <li class="numbering_li">{!! $item['item'] !!}</li>
                @endforeach
            </ol>
        @else
            <ul class="omj_content list-disc ml-6">
                @foreach($content[0]['items'] ?? [] as $item)
                    <li>{!! $item['item'] !!}</li>
                @endforeach
            </ul>
        @endif
        @break

        @case('link')
        <a href="{{ $content[0]['url'] ?? '#' }}"
           target="{{ $content[0]['target'] ?? '_blank' }}"
           class="text-blue-600 underline">
            {{ $content[0]['text'] ?? 'Link' }}
        </a>
        @break

        @case('media')
        <img src="{{ Storage::url($content[0]['url']) }}"
             alt="{{ $content[0]['alt'] ?? '' }}"
             class="rounded-lg shadow max-w-full">
        @break

    @endswitch

</div>

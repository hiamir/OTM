@php
    // $record is the model instance passed by Filament.
    $record = $getRecord();
    $contents = $record->contents ?? [];
@endphp

@if(empty($contents))
    <span class="text-gray-500 text-sm">No contents</span>
@else
    <div class="session_content space-y-2">
        <style>
            .title:not(:first-child) {
                margin-top: 20px !important;
            }
            .title {
                margin-bottom: 5px;
            }
        </style>
        @foreach($contents as $content)
<div class="flex flex-col " style="margin-bottom: 20px; :last-child: margin-bottom: 0px;">
            @foreach($content->content as $index =>$block)

            @php
                // Get the content type model (adjust the namespace as needed)
                $contentType = isset($block['website_page_content_type_id'])
                    ? \App\Models\WebsitePageContentType::find($block['website_page_content_type_id'])
                    : null;
                $slug = $contentType->slug ?? 'unknown';
            @endphp

            <div class="flex flex-col space-y-4 text-sm text-gray-700 dark:text-gray-200" >
{{--                @if($contentType)--}}
{{--                    <div class="font-bold ">{{ ucfirst($slug) }}</div>--}}
{{--                @endif--}}

                @switch($slug)
                    @case('title')
                    <div class="font-bold uppercase"
                         style="{{ $index === 0 ? 'margin-top: 0px !important; margin-bottom: 5px' : 'margin-top: 20px !important; margin-bottom: 5px' }}">
                        {{ $block['title'] ?? 'Untitled' }}
                    </div>
                    @break

                    @case('subtitle')
                    <div class="flex font-medium italic" style="margin-top: 10px">{{ $block['subtitle'] ?? 'Untitled' }}</div>
                    @break

                    @case('heading')
                    <div>
                        Heading ({{ $block['level'] ?? 'h2' }}):
                        {{ $block['text'] ?? 'No text' }}
                    </div>
                    @break

                    @case('paragraph')
                    <div>
                        {!! str($block['paragraph'])->sanitizeHtml()  ?? 'No content' !!}
{{--                        {{($block['paragraph'] ?? 'No content') }}--}}
                    </div>
                    @break

                    @case('list-item')
                    <div>
{{--                        List: {{ ($block['ordered'] ?? false) ? 'Ordered' : 'Unordered' }}--}}
                        @if(isset($block['items']) && is_array($block['items']))
                            <div class="flex !ml-4" style="margin-left: 15px">
                                @if($block['ordered'])
                                    <ol class="list-decimal list-outside ms-8 text-sm" style="list-style-type: decimal; font-size: 0.875rem">
                                        @foreach($block['items'] as $item)
                                            <li class="mb-2">{{ $item['item'] ?? '' }}</li>
                                        @endforeach
                                    </ol>

                                @else
                                <ul class="list-disc list-outside ms-8 text-sm">
                                        @foreach($block['items'] as $item)
                                            <li class="mb-2">{{ $item['item'] ?? '' }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    </div>
                    @break

                    @case('link')
                    <div>

                        @if(!empty($block['url']))
                            <a href="{{ $block['url'] }}" target="{{ $block['target'] }}" class="text-primary-600 underline hover:text-primary-500">{{ $block['text'] }}</a>

                        @endif
                    </div>
                    @break

                    @case('media')
                    <div>
                        Media:
                        @if(!empty($block['url']))
                            <img src="{{ Storage::url($block['url']) }}"
                                 alt="{{ $block['alt'] ?? 'Media' }}"
                                 style="max-width: 100px; height:auto;">
                        @endif
                    </div>
                    @break

                    @default
                    <div>Unsupported content type</div>
                @endswitch
            </div>
            @endforeach
</div>
        @endforeach
    </div>
@endif

@extends('layouts.sidebar-layout')

@php
    use Illuminate\Support\Str;
@endphp

@section('html-id', $htmlId ?? '')
@section('html-class', $htmlClass ?? '')
@section('body-class', $bodyClass ?? '')

@section('title', $title ?? 'Editorial Board Members')

@section('page-title')
    {{ $pageTitle ?? 'Editorial Board Members' }}
@endsection

@section('meta_description', $metaDescription ?? '')

@section('page-content')
    <div class="flex flex-col">

        {{-- ================= TOP-LEVEL GROUPS ================= --}}
        @foreach($board->groups as $group)

            @php
                $groupSlug = Str::slug($group->name);
            @endphp

            <section id="{{ $groupSlug }}" class="flex flex-col content_titlescroll-mt-24">

                {{-- Group Heading --}}
                <h3 class="omj_content content_title flex items-center gap-2 mt-2 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75
                                 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75
                                 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75
                                 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ref_heading_1">{{ $group->name }}</span>
                </h3>

                {{-- ===== Members directly under group (no sub-group) ===== --}}
                @php
                    $directMembers = $board->members
                        ->where('board_group_id', $group->id)
                        ->whereNull('board_sub_group_id');
                @endphp

                @if($directMembers->isNotEmpty())
                    <div class="flex flex-col gap-y-4 mb-6">
                        @foreach($directMembers as $member)
                            <div class="flex flex-row eib-member-body-wrapper">
                                <div class="flex eib-member-icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path fill="#fff" stroke-linecap="round" stroke-linejoin="round"
                                              d="M15.75 6a3.75 3.75 0 1 1-7.5 0
                                             3.75 3.75 0 0 1 7.5 0ZM4.501 20.118
                                             a7.5 7.5 0 0 1 14.998 0
                                             A17.933 17.933 0 0 1 12 21.75
                                             c-2.676 0-5.216-.584-7.499-1.632Z"/>
                                    </svg>
                                </div>

                                <div class="flex flex-col w-full eib-member-wrapper">
                                    <div class="eib-member-name">
                                        {{ $member->user->full_name ?? 'Name not set' }}
                                    </div>
                                    <div class="eib-member-designation">
                                        {{ $member->user->affiliation ?? 'Organization' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- ================= SUB-GROUPS ================= --}}
                @foreach($group->subGroups as $subGroup)

                    @php
                        $subGroupSlug = Str::slug($group->name . '-' . $subGroup->name);

                        $subMembers = $board->members
                            ->where('board_group_id', $group->id)
                            ->where('board_sub_group_id', $subGroup->id);
                    @endphp

                    @if($subMembers->isNotEmpty())
                        <div id="{{ $subGroupSlug }}"
                             class="pl-10 pb-6 scroll-mt-24">

                            <h6 class="omj_content sub_title mt-2 mb-3">
                                {{ $subGroup->name }}
                            </h6>

                            <div class="flex flex-col gap-y-4">
                                @foreach($subMembers as $member)
                                    <div class="flex flex-row eib-member-body-wrapper">
                                        <div class="flex eib-member-icon-wrapper">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                 stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path fill="#fff" stroke-linecap="round" stroke-linejoin="round"
                                                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0
                                                     3.75 3.75 0 0 1 7.5 0ZM4.501 20.118
                                                     a7.5 7.5 0 0 1 14.998 0
                                                     A17.933 17.933 0 0 1 12 21.75
                                                     c-2.676 0-5.216-.584-7.499-1.632Z"/>
                                            </svg>
                                        </div>

                                        <div class="flex flex-col w-full eib-member-wrapper">
                                            <div class="eib-member-name">
                                                {{ $member->user->full_name ?? 'Name not set' }}
                                            </div>
                                            <div class="eib-member-designation">
                                                {{ $member->user->affiliation ?? 'Organization' }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                @endforeach

            </section>
        @endforeach

        {{-- ================= ORPHANED MEMBERS ================= --}}
        @php
            $orphanedMembers = $board->members
                ->whereNull('board_group_id')
                ->whereNull('board_sub_group_id');
        @endphp

        @if($orphanedMembers->isNotEmpty())
            <section id="other-members" class="flex flex-col content_titlescroll-mt-24">

                <h3 class="omj_content content_title flex items-center gap-2 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75
                                 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75
                                 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75
                                 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ref_heading_1">Other Members</span>
                </h3>

                <div class="flex flex-col gap-y-4">
                    @foreach($orphanedMembers as $member)
                        <div class="flex flex-row eib-member-body-wrapper">
                            <div class="flex eib-member-icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path fill="#fff" stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.75 6a3.75 3.75 0 1 1-7.5 0
                                         3.75 3.75 0 0 1 7.5 0ZM4.501 20.118
                                         a7.5 7.5 0 0 1 14.998 0
                                         A17.933 17.933 0 0 1 12 21.75
                                         c-2.676 0-5.216-.584-7.499-1.632Z"/>
                                </svg>
                            </div>

                            <div class="flex flex-col w-full eib-member-wrapper">
                                <div class="eib-member-name">
                                    {{ $member->user->full_name ?? 'Name not set' }}
                                </div>
                                <div class="eib-member-designation">
                                    {{ $member->user->affiliation ?? 'Organization' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </section>
        @endif

    </div>
@endsection

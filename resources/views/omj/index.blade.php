<!doctype html>

<html x-data="{ drawerBackground: false, showEIC:false,showHighlight:false }"
      :class="[drawerBackground ? 'overflow-y-hidden' : 'overflow-y-auto']">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
<div class="bg-white ">
    <!-- ---------------------------------------------------------------------- -->
    <!--                          HEADER                                        -->
    <!-- ---------------------------------------------------------------------- -->
    <header x-ref="header" x-data="{
      toggleMainMenu:false,
      toggleCurrentSubMenu :  false,
      togglePublishSubMenu:false,
      toggleAboutSubMenu:false,
      toggleSubmitSubMenu:false
}" x-init="headerHeight=$refs.header.getBoundingClientRect().height" class="omj-blue relative">
        <nav class="relative mx-auto flex flex-col max-w-7xl items-center justify-between p-8 pb-4  pt-10 lg:pt-20"
             aria-label="Global">
            <div class="flex lg:flex-1 w-full justify-center md:justify-between items-center mb-4 lg:mb-6">
                <div class="absolute right-5 top-5">
                    <img class="flex max-h-14 md:max-h-24 w-auto" src="{{$omj['logo2040']}}" alt="">
                </div>
                <a href="../dist/index.html" class="flex ">
                    <span class="sr-only">Oman Medical Journal</span>
                    <div class="flex flex-col md:flex-row justify-center items-center ">
                        <img class="flex max-h-12  mb-4 md:h-10 md:mb-0 w-auto " src="{{$omj['company_logo']}}" alt="">
                        <div class="flex flex-col md:ml-4 w-full">
                            <h1
                                class=" flex text-center md:text-left font-garamond  uppercase font-semibold text-[1.5rem] md:text-[1.5rem] leading-7 tracking-widest text-white">
                                {{$omj['department_name']}}</h1>
                            <div class="flex flex-row justify-center md:justify-start items-center mt-2 md:mt-0 ">
                  <span class="flex">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-3 text-blue-400">
                      <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 10.5V6.75a4.5 4.5 0 1 1 9 0v3.75M3.75 21.75h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H3.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                  </span>
                                <span class="flex text-xs text-blue-400 ml-1">{{$omj['access_policy']}}</span>
                            </div>

                        </div>
                    </div>
                </a>
                <!-- <div class="flex divide-x">
      <div class="flex flex-col text-center justify-center items-center px-2">
      <div class="flex font-semibold text-lg">2</div>
      <div class="flex">Citescore</div>
      </div>
      <div class="flex text-center px-2">Impact Factor</div>
      </div> -->
            </div>

            <!-- ---------------------------------------------------------------------- -->
            <!--                            MAIN MENU                                   -->
            <!-- ---------------------------------------------------------------------- -->
            <div class="flex w-full justify-start items-center">
                <div x-on:click="toggleMainMenu=!toggleMainMenu" class="flex lg:hidden">
                    <button type="button" class="-m-2.5 inline-flex items-center justify-center  p-2.5 text-gray-300">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
                <div class="hidden lg:flex lg:gap-x-12">
                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             CURRENT ISSUE SUB MENU                      -->
                    <!-- ----------------------------------------------------------------------- -->
                    <div @click="toggleCurrentSubMenu=!toggleCurrentSubMenu" class="relative ">
                        <button type="button" class="menu-text" aria-expanded="false">
                            Articles & Issues
                            <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-cloak x-show="toggleCurrentSubMenu" @click.away="toggleCurrentSubMenu = false"
                             class="hidden absolute -left-8 top-full z-50 mt-2 w-screen max-w-md overflow-y-auto  overflow-hidden  bg-white shadow-lg ring-1 ring-gray-900/5"
                             :class="{'block':toggleCurrentSubMenu,'hidden':!toggleCurrentSubMenu}">
                            <div class="p-4">

                                <!-- ------------------- CURRENT ISSUE SUB MENU  CURRENT ITEM ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-5" color="blue">
                                            <path fill="#aaa"
                                                  d="M349.4 44.6c5.9-13.7 1.5-29.7-10.6-38.5s-28.6-8-39.9 1.8l-256 224c-10 8.8-13.6 22.9-8.9 35.3S50.7 288 64 288H175.5L98.6 467.4c-5.9 13.7-1.5 29.7 10.6 38.5s28.6 8 39.9-1.8l256-224c10-8.8 13.6-22.9 8.9-35.3s-16.6-20.7-30-20.7H272.5L349.4 44.6z" />
                                        </svg>
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/current_issue.html" class="block font-semibold text-gray-900">
                                            Latest Issue
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Read the most recent issue of
                                            OMJ</p>
                                    </div>
                                </div>

                                <!-- ------------------- ONLINE FIRST SUB MENU RECENT ITEM ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M352 256c0 22.2-1.2 43.6-3.3 64H163.3c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64H348.7c2.2 20.4 3.3 41.8 3.3 64zm28.8-64H503.9c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64H380.8c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32H376.7c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0H167.7c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0H18.6C48.6 85.9 112.2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192H131.2c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64H8.1C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6H344.3c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352H135.3zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6H493.4z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/online_first.html" class="block font-semibold text-gray-900">
                                            Online First
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Read recently accpeted articles
                                            published online
                                        </p>
                                    </div>
                                </div>

                                <!-- ------------------- SUPPLEMENT SUB MENU RECENT ITEM ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M96 0C78.3 0 64 14.3 64 32v96h64V32c0-17.7-14.3-32-32-32zM288 0c-17.7 0-32 14.3-32 32v96h64V32c0-17.7-14.3-32-32-32zM32 160c-17.7 0-32 14.3-32 32s14.3 32 32 32v32c0 77.4 55 142 128 156.8V480c0 17.7 14.3 32 32 32s32-14.3 32-32V412.8C297 398 352 333.4 352 256V224c17.7 0 32-14.3 32-32s-14.3-32-32-32H32z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/supplements.html" class="block font-semibold text-gray-900">
                                            Supplements
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Read supplements published
                                        </p>
                                    </div>
                                </div>

                                <!-- ------------------- BROWSE FULL INDEX SUB MENU BROWSE ALL ITEM ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M32 32C32 14.3 46.3 0 64 0S96 14.3 96 32V240H32V32zM224 192c0-17.7 14.3-32 32-32s32 14.3 32 32v64c0 17.7-14.3 32-32 32s-32-14.3-32-32V192zm-64-64c17.7 0 32 14.3 32 32v48c0 17.7-14.3 32-32 32s-32-14.3-32-32V160c0-17.7 14.3-32 32-32zm160 96c0-17.7 14.3-32 32-32s32 14.3 32 32v64c0 17.7-14.3 32-32 32s-32-14.3-32-32V224zm-96 88l0-.6c9.4 5.4 20.3 8.6 32 8.6c13.2 0 25.4-4 35.6-10.8c8.7 24.9 32.5 42.8 60.4 42.8c11.7 0 22.6-3.1 32-8.6V352c0 88.4-71.6 160-160 160H162.3c-42.4 0-83.1-16.9-113.1-46.9L37.5 453.5C13.5 429.5 0 396.9 0 363V336c0-35.3 28.7-64 64-64h88c22.1 0 40 17.9 40 40s-17.9 40-40 40H96c-8.8 0-16 7.2-16 16s7.2 16 16 16h56c39.8 0 72-32.2 72-72z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/archive.html" class="block font-semibold text-gray-900">
                                            Browse Full Issue Index
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Find all previous issues dataing
                                            back 2010</p>
                                    </div>
                                </div>
                            </div>

                            <!-- ------------------- CURRENT ISSUE SUB MENU FOOTER ------------------- -->
                            <div class="hidden grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                                <a href="#"
                                   class="flex items-center justify-center gap-x-2.5 p-3 text-sm font-semibold leading-6 text-gray-900 hover:bg-gray-100">
                                    <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor"
                                         aria-hidden="true">
                                        <path fill-rule="evenodd"
                                              d="M2 10a8 8 0 1116 0 8 8 0 01-16 0zm6.39-2.908a.75.75 0 01.766.027l3.5 2.25a.75.75 0 010 1.262l-3.5 2.25A.75.75 0 018 12.25v-4.5a.75.75 0 01.39-.658z"
                                              clip-rule="evenodd" />
                                    </svg>
                                    Watch demo
                                </a>
                                <a href="#"
                                   class="flex items-center justify-center gap-x-2.5 p-3 text-sm font-semibold leading-6 text-gray-900 hover:bg-gray-100">
                                    <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor"
                                         aria-hidden="true">
                                        <path fill-rule="evenodd"
                                              d="M2 3.5A1.5 1.5 0 013.5 2h1.148a1.5 1.5 0 011.465 1.175l.716 3.223a1.5 1.5 0 01-1.052 1.767l-.933.267c-.41.117-.643.555-.48.95a11.542 11.542 0 006.254 6.254c.395.163.833-.07.95-.48l.267-.933a1.5 1.5 0 011.767-1.052l3.223.716A1.5 1.5 0 0118 15.352V16.5a1.5 1.5 0 01-1.5 1.5H15c-1.149 0-2.263-.15-3.326-.43A13.022 13.022 0 012.43 8.326 13.019 13.019 0 012 5V3.5z"
                                              clip-rule="evenodd" />
                                    </svg>
                                    Contact sales
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             PUBLISH SUB MENU                              -->
                    <!-- ----------------------------------------------------------------------- -->
                    <div @click="togglePublishSubMenu=!togglePublishSubMenu" class="relative">
                        <button type="button" class="menu-text" aria-expanded="false">
                            Publish
                            <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-cloak x-show="togglePublishSubMenu" @click.away="togglePublishSubMenu = false"
                             class="hidden absolute -left-8 top-full z-50 mt-2 w-screen max-w-lg overflow-hidden  bg-white shadow-lg ring-1 ring-gray-900/5"
                             :class="{'block':togglePublishSubMenu,'hidden':!togglePublishSubMenu}">
                            <div class="p-4">

                                <!-- ------------------- TOPIC SUB MENU FOR REVIEWERS ITEM ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path fill="#aaa"
                                                  d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/reviewer_guidelines.html" class="block font-semibold text-gray-900">
                                            Peer review guidelines
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Peer reviewer is responsible for critiquing by reading
                                            and evaluating manuscripts in the field of expertise</p>
                                    </div>
                                </div>

                                <!-- ------------------- TOPIC SUB MENU POLICY ------------------- -->
                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                            <path fill="#aaa"
                                                  d="M342.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 178.7l-57.4-57.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l80 80c12.5 12.5 32.8 12.5 45.3 0l160-160zm96 128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 402.7 54.6 297.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l256-256z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/policy.html" class="block font-semibold text-gray-900">
                                            Policy
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">OMJ typically have specific policies to ensure
                                            research integrity, transparency, and quality. </p>
                                    </div>
                                </div>


                            </div>


                        </div>
                    </div>

                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             AUTHOR SUB MENU                             -->
                    <!-- ----------------------------------------------------------------------- -->
                    <!-- <a href="../dist/reviewer_guidelines.html" class="menu-text">For Reviewers</a> -->

                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             ABOUT SUB MENU                              -->
                    <!-- ----------------------------------------------------------------------- -->
                    <div @click="toggleAboutSubMenu=!toggleAboutSubMenu" class="relative">
                        <button type="button" class="menu-text" aria-expanded="false">
                            About
                            <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-cloak x-show="toggleAboutSubMenu" @click.away="toggleAboutSubMenu = false"
                             class="hidden absolute -left-80 top-full z-50 mt-2 w-screen max-w-lg overflow-hidden  bg-white shadow-lg ring-1 ring-gray-900/5"
                             :class="{'block':toggleAboutSubMenu,'hidden':!toggleAboutSubMenu}">
                            <div class="p-4">


                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">

                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M361.5 1.2c5 2.1 8.6 6.6 9.6 11.9L391 121l107.9 19.8c5.3 1 9.8 4.6 11.9 9.6s1.5 10.7-1.6 15.2L446.9 256l62.3 90.3c3.1 4.5 3.7 10.2 1.6 15.2s-6.6 8.6-11.9 9.6L391 391 371.1 498.9c-1 5.3-4.6 9.8-9.6 11.9s-10.7 1.5-15.2-1.6L256 446.9l-90.3 62.3c-4.5 3.1-10.2 3.7-15.2 1.6s-8.6-6.6-9.6-11.9L121 391 13.1 371.1c-5.3-1-9.8-4.6-11.9-9.6s-1.5-10.7 1.6-15.2L65.1 256 2.8 165.7c-3.1-4.5-3.7-10.2-1.6-15.2s6.6-8.6 11.9-9.6L121 121 140.9 13.1c1-5.3 4.6-9.8 9.6-11.9s10.7-1.5 15.2 1.6L256 65.1 346.3 2.8c4.5-3.1 10.2-3.7 15.2-1.6zM160 256a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zm224 0a128 128 0 1 0 -256 0 128 128 0 1 0 256 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/about.html" class="block font-semibold text-gray-900">
                                            About the Journal
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">General information about Oman
                                            Medical Journal </p>
                                    </div>
                                </div>


                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">

                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M335.5 4l288 160c15.4 8.6 21 28.1 12.4 43.5s-28.1 21-43.5 12.4L320 68.6 47.5 220c-15.4 8.6-34.9 3-43.5-12.4s-3-34.9 12.4-43.5L304.5 4c9.7-5.4 21.4-5.4 31.1 0zM320 160a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM144 256a40 40 0 1 1 0 80 40 40 0 1 1 0-80zm312 40a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM226.9 491.4L200 441.5V480c0 17.7-14.3 32-32 32H120c-17.7 0-32-14.3-32-32V441.5L61.1 491.4c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l37.9-70.3c15.3-28.5 45.1-46.3 77.5-46.3h19.5c16.3 0 31.9 4.5 45.4 12.6l33.6-62.3c15.3-28.5 45.1-46.3 77.5-46.3h19.5c32.4 0 62.1 17.8 77.5 46.3l33.6 62.3c13.5-8.1 29.1-12.6 45.4-12.6h19.5c32.4 0 62.1 17.8 77.5 46.3l37.9 70.3c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8L552 441.5V480c0 17.7-14.3 32-32 32H472c-17.7 0-32-14.3-32-32V441.5l-26.9 49.9c-6.3 11.7-20.8 16-32.5 9.8s-16-20.8-9.8-32.5l36.3-67.5c-1.7-1.7-3.2-3.6-4.3-5.8L376 345.5V400c0 17.7-14.3 32-32 32H296c-17.7 0-32-14.3-32-32V345.5l-26.9 49.9c-1.2 2.2-2.6 4.1-4.3 5.8l36.3 67.5c6.3 11.7 1.9 26.2-9.8 32.5s-26.2 1.9-32.5-9.8z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/editorial_board.html" class="block font-semibold text-gray-900">
                                            Editorial Board
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Individuals who commit in
                                            advance to provide peer reviews for a journal </p>
                                    </div>
                                </div>

                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M211.2 96a64 64 0 1 0 -128 0 64 64 0 1 0 128 0zM32 256c0 17.7 14.3 32 32 32h85.6c10.1-39.4 38.6-71.5 75.8-86.6c-9.7-6-21.2-9.4-33.4-9.4H96c-35.3 0-64 28.7-64 64zm461.6 32H576c17.7 0 32-14.3 32-32c0-35.3-28.7-64-64-64H448c-11.7 0-22.7 3.1-32.1 8.6c38.1 14.8 67.4 47.3 77.7 87.4zM391.2 226.4c-6.9-1.6-14.2-2.4-21.6-2.4h-96c-8.5 0-16.7 1.1-24.5 3.1c-30.8 8.1-55.6 31.1-66.1 60.9c-3.5 10-5.5 20.8-5.5 32c0 17.7 14.3 32 32 32h224c17.7 0 32-14.3 32-32c0-11.2-1.9-22-5.5-32c-10.8-30.7-36.8-54.2-68.9-61.6zM563.2 96a64 64 0 1 0 -128 0 64 64 0 1 0 128 0zM321.6 192a80 80 0 1 0 0-160 80 80 0 1 0 0 160zM32 416c-17.7 0-32 14.3-32 32s14.3 32 32 32H608c17.7 0 32-14.3 32-32s-14.3-32-32-32H32z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/editors_choice.html" class="block font-semibold text-gray-900">
                                            OMJ's choice
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Articles based on recommendations by the scientific
                                            editors </p>
                                    </div>
                                </div>


                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM169.8 165.3c7.9-22.3 29.1-37.3 52.8-37.3h58.3c34.9 0 63.1 28.3 63.1 63.1c0 22.6-12.1 43.5-31.7 54.8L280 264.4c-.2 13-10.9 23.6-24 23.6c-13.3 0-24-10.7-24-24V250.5c0-8.6 4.6-16.5 12.1-20.8l44.3-25.4c4.7-2.7 7.6-7.7 7.6-13.1c0-8.4-6.8-15.1-15.1-15.1H222.6c-3.4 0-6.4 2.1-7.5 5.3l-.4 1.2c-4.4 12.5-18.2 19-30.6 14.6s-19-18.2-14.6-30.6l.4-1.2zM224 352a32 32 0 1 1 64 0 32 32 0 1 1 -64 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/faq.html" class="block font-semibold text-gray-900">
                                            Frequently asked questions
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Articles based on recommendations by the scientific
                                            editors </p>
                                    </div>
                                </div>



                            </div>
                            <div class="hidden grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                                <a href="#"
                                   class="flex items-center justify-center gap-x-2.5 p-3 text-sm font-semibold leading-6 text-gray-900 hover:bg-gray-100">

                                    <svg class="h-5 w-5 flex-none text-gray-400" fill="#555555" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" fill="currentColor" class="size-7">
                                        <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        <path fill-rule="evenodd"
                                              d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z"
                                              clip-rule="evenodd" />
                                    </svg>


                                    View All Topics
                                </a>

                            </div>
                        </div>
                    </div>

                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             CONTACT SUB MENU                            -->
                    <!-- ----------------------------------------------------------------------- -->
                    <a href="../dist/contact.html" class="menu-text">Contact</a>


                    <!-- ----------------------------------------------------------------------- -->
                    <!--                             SUBMIT SUB MENU                              -->
                    <!-- ----------------------------------------------------------------------- -->
                    <div @click="toggleSubmitSubMenu=!toggleSubmitSubMenu" class="hidden relative">
                        <button type="button" class="menu-text" aria-expanded="false">
                            Submit
                            <svg class="h-6 w-6 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                      d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                      clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-cloak x-show="toggleSubmitSubMenu" @click.away="toggleSubmitSubMenu = false"
                             class="hidden absolute -left-80 top-full z-50 mt-2 w-screen max-w-lg overflow-hidden  bg-white shadow-lg ring-1 ring-gray-900/5"
                             :class="{'block':toggleSubmitSubMenu,'hidden':!toggleSubmitSubMenu}">
                            <div class="p-4">


                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">

                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5">
                                            <path fill="#aaa"
                                                  d="M361.5 1.2c5 2.1 8.6 6.6 9.6 11.9L391 121l107.9 19.8c5.3 1 9.8 4.6 11.9 9.6s1.5 10.7-1.6 15.2L446.9 256l62.3 90.3c3.1 4.5 3.7 10.2 1.6 15.2s-6.6 8.6-11.9 9.6L391 391 371.1 498.9c-1 5.3-4.6 9.8-9.6 11.9s-10.7 1.5-15.2-1.6L256 446.9l-90.3 62.3c-4.5 3.1-10.2 3.7-15.2 1.6s-8.6-6.6-9.6-11.9L121 391 13.1 371.1c-5.3-1-9.8-4.6-11.9-9.6s-1.5-10.7 1.6-15.2L65.1 256 2.8 165.7c-3.1-4.5-3.7-10.2-1.6-15.2s6.6-8.6 11.9-9.6L121 121 140.9 13.1c1-5.3 4.6-9.8 9.6-11.9s10.7-1.5 15.2 1.6L256 65.1 346.3 2.8c4.5-3.1 10.2-3.7 15.2-1.6zM160 256a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zm224 0a128 128 0 1 0 -256 0 128 128 0 1 0 256 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="../dist/author_guidelines.html" class=" block font-semibold text-gray-900">Guideline for
                                            Author
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">General information about Oman
                                            Medical Journal </p>
                                    </div>
                                </div>


                                <div class="group relative flex items-center gap-x-6  p-4 text-sm leading-6 hover:bg-gray-50">
                                    <div class="flex h-11 w-11 flex-none items-center justify-center  bg-gray-50 group-hover:bg-white">

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor" class="size-5 ">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                                        </svg>
                                    </div>
                                    <div class="flex-auto">
                                        <a href="https://www.editorialmanager.com/omj/default.aspx" class="block font-semibold text-gray-900">Submit
                                            Manuscript
                                            <span class="absolute inset-0"></span>
                                        </a>
                                        <p class="mt-1 text-gray-600 leading-tight">Individuals who commit in
                                            advance to provide peer reviews for a journal </p>
                                    </div>
                                </div>


                            </div>
                            <!-- <div class="hidden grid grid-cols-2 divide-x divide-gray-900/5 bg-gray-50">
                              <a href="#"
                                class="flex items-center justify-center gap-x-2.5 p-3 text-sm font-semibold leading-6 text-gray-900 hover:bg-gray-100">

                                <svg class="h-5 w-5 flex-none text-gray-400" fill="#555555" xmlns="http://www.w3.org/2000/svg"
                                  viewBox="0 0 24 24" fill="currentColor" class="size-7">
                                  <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                  <path fill-rule="evenodd"
                                    d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z"
                                    clip-rule="evenodd" />
                                </svg>


                                View All Topics
                              </a>

                            </div> -->
                        </div>
                    </div>

                </div>



                <div class="hidden lg:flex lg:flex-1  lg:justify-end  divide-x *:px-4">

                    <a href="../dist/author_guidelines.html" class=" menu-text  duration-300">Guideline for
                        Author</a>
                    <a href="https://www.editorialmanager.com/omj/default.aspx" class=" menu-text  duration-300">Submit
                        Manuscript <span aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-4 ">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
                </svg>

              </span></a>
                </div>
            </div>
        </nav>
        <!-- Mobile menu, show/hide based on menu open state. -->
        <div class="lg:hidden" role="dialog" aria-modal="true">
            <!-- Background backdrop, show/hide based on slide-over state. -->

            <div x-show="toggleMainMenu"
                 class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-white px-6 py-6  sm:ring-1 sm:ring-gray-900/10">
                <div class="flex items-center justify-between">
                    <a href="#" class="-m-1.5 p-1.5">
                        <span class="sr-only">Your Company</span>
                        <img class="h-8 w-auto" src="{{$omj['company_logo']}}" alt="">
                    </a>
                    <button x-on:click="toggleMainMenu=false" type="button" class="-m-2.5  p-2.5 text-gray-700 ">
                        <span class="sr-only">Close menu</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            <div class="-mx-3">
                                <button @click="toggleCurrentSubMenu=!toggleCurrentSubMenu" type="button"
                                        class="flex w-full items-center justify-between  py-2 pl-3 pr-3.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50"
                                        aria-controls="disclosure-1" aria-expanded="false">
                                    Article & Issues

                                    <svg class="h-5 w-5 flex-none" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd"
                                              d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <!-- Issue submenu -->
                                <div x-show="toggleCurrentSubMenu" class="mt-2 space-y-2" id="disclosure-1">
                                    <a href="../dist/current_issue.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Latest
                                        Issues</a>
                                    <a href="../dist/online_first.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Online
                                        First</a>
                                    <a href="../dist/supplements.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Supplements</a>
                                    <a href="../dist/archive.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Browse
                                        Full Issue Index</a>

                                </div>
                            </div>

                            <a href="../dist/reviewer_guidelines.html"
                               class="-mx-3 block  px-3 py-2 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50 hover:">For
                                reviewers</a>

                            <div class="-mx-3">
                                <button @click="toggleAboutSubMenu=!toggleAboutSubMenu" type="button"
                                        class="flex w-full items-center justify-between  py-2 pl-3 pr-3.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50"
                                        aria-controls="disclosure-2" aria-expanded="false">
                                    About

                                    <svg class="h-5 w-5 flex-none" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd"
                                              d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <!-- About sub menu -->
                                <div x-show="toggleAboutSubMenu" class="mt-2 space-y-2" id="disclosure-2">
                                    <a href="../dist/about.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">About</a>
                                    <a href="../dist/editorial_board.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Editorial
                                        Board</a>
                                    <a href="../dist/editors_choice.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Editors
                                        Choice</a>
                                    <a href="../dist/faq.html"
                                       class="block  py-2 pl-6 pr-3 text-sm font-semibold leading-7 text-gray-900 hover:bg-gray-50">Frequesntly
                                        Asked Questions</a>
                                </div>
                            </div>

                            <a href="../dist/contact.html"
                               class="-mx-3 block  px-3 py-2 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50">Contact</a>
                        </div>

                        <div class="py-6">
                            <a href="https://www.editorialmanager.com/omj/default.aspx"
                               class="-mx-3 block  px-3 py-2.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50">Submit
                                Manuscript</a>
                            <a href="../dist/author_guidelines.html"
                               class="-mx-3 block  px-3 py-2.5 text-base font-semibold leading-7 text-gray-900 hover:bg-gray-50">Guidelines
                                for Author</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ---------------------------------------------------------------------- -->
    <!--                           LOADER                                   -->
    <!-- ---------------------------------------------------------------------- -->

    <div id="loader-main" class="flex w-full justify-center items-center">
        <div role="status">
            <svg aria-hidden="true"
                 class="inline w-10 h-10 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600"
                 viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                    fill="currentColor" />
                <path
                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                    fill="currentFill" />
            </svg>
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Back to top button -->
    <button id="back-to-top" type="button"
            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none  font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
        <svg class="w-4 h-4 rotate-[-90deg]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 14 10">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M1 5h12m0 0L9 1m4 4L9 9" />
        </svg>
    </button>


    <div class="flex flex-col relative z-10 isolate px-0  ">
        <!-- <div class="absolute inset-x-0 top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:top-80" aria-hidden="true">
          <div
            class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"
            style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)">
          </div>
        </div> -->
        <div  class="flex  h-96 landscape:h-52 landscape:lg:h-[35vh] portrait::lg:h-[55vh] bg-white">
            <div class="omj-img flex  flex-col justify-center items-center w-full h-full bg-cover bg-center">

                <!-- STATS -->
                <!-- <div class="hidden absolute lg:flex justify-end items-end top-0 right-8 ">
                  <dl
                    class="flex   bg-amber-300 p-3 px-5   rounded-b-lg text-center  sm:max-w-sm lg:max-w-xl sm:grid sm:grid-cols-3 sm:gap-3 lg:gap-3 self-end">
                    <div class="flex flex-col">
                      <dd class="order-1 text-xl font-bold text-fuchsia-700">1,621</dd>
                      <dt class="order-2  text-xs  font-normal text-slate-700">Published articles</dt>
                    </div>
                    <div class="flex flex-col">
                      <dd class="order-1 text-xl font-bold text-fuchsia-700">3.1</dd>
                      <dt class="order-2 text-xs font-normal text-slate-700">Sitescore</dt>
                    </div>
                    <div class="flex flex-col">
                      <dd class="order-1 text-xl font-bold text-fuchsia-700">1.265</dd>
                      <dt class="order-2 text-xs font-normal text-slate-700 whitespace-pre-wrap">Impact factor</dt>
                    </div>
                  </dl>
                </div> -->

                <div class="flex justify-end items-end max-w-[30%]  mb-1">

                </div>
                <!-- SEARCH -->

                <form class="w-[90%] md:w-[85%] lg:w-[70%] xl:w-[60%] 2xl:w-[40%]">

                    <div class="flex  tracking-tight text-base self-start font-light mb-1  text-gray-200">Looking for something specific?</div>
                    <div class="flex">
                        <label for="search-dropdown" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Your
                            Email</label>
                        <button id="dropdown-button" data-dropdown-toggle="dropdown"
                                class="flex-shrink-0 z-10 md:space-x-2 inline-flex items-center py-2.5 px-4 text-sm font-medium text-center text-gray-900 bg-gray-100 border border-gray-300 rounded-s-lg hover:bg-gray-200  dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-gray-700 dark:text-white dark:border-gray-600"
                                type="button"><span class="hidden lg:flex">All manuscripts</span> <svg class="w-2.5 h-2.5 "
                                                                                                       aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">

                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="m1 1 4 4 4-4" />
                            </svg></button>
                        <div id="dropdown"
                             class="z-40 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">
                            <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdown-button">
                                <li>
                                    <button type="button"
                                            class="inline-flex w-full px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Articles</button>
                                </li>
                                <li>
                                    <button type="button"
                                            class="inline-flex w-full px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Authors</button>
                                </li>
                                <li>
                                    <button type="button"
                                            class="inline-flex w-full px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Keywords</button>
                                </li>
                                <li>
                                    <button type="button"
                                            class="inline-flex w-full px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Issue</button>
                                </li>
                                <li>
                                    <button type="button"
                                            class="inline-flex w-full px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Year</button>
                                </li>
                            </ul>
                        </div>
                        <div class="relative w-full">
                            <input type="search" id="search-dropdown"
                                   class="block p-3 lg:p-3 w-full z-20 text-sm text-gray-900 focus-visible:bg-white/[0.9]  bg-white/[0.6] ease-in-out duration-500 backdrop-blur-sm rounded-e-lg border-s-gray-50 border-s-0 border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-s-gray-700  dark:border-gray-600 placeholder-gray-800 dark:placeholder-gray-400 dark:text-white dark:focus:border-blue-500"
                                   placeholder="Search Manuscripts, authors, keywords, article types..." required />
                            <button type="submit"
                                    class="absolute top-0 end-0 p-3  lg:p5 text-sm font-medium h-full text-white bg-blue-700 rounded-e-lg border border-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                <svg class=" flex w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                </svg>
                                <span class="sr-only">Search</span>
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </div>
        <div class=" flex flex-col relative z-30 max-w-7xl overflow-y-auto overflow-x-hidden lg:overflow-x-hidden mx-auto justify-between  w-full">



            <!-- ---------------------------------------------------------------------- -->
            <!--                           Highlight                                           -->
            <!-- ---------------------------------------------------------------------- -->
            <div class="section bg-blue-100 border-t-amber-500 border-t-4">
                <div class="flex flex-col justify-center items-start lg:items-start md:justify-start md:items-start w-full">
                    <div class="flex flex-row justify-center items-center mb-5">
              <span class="mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                  <path fill-rule="evenodd"
                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                        clip-rule="evenodd" />
                </svg>
              </span>
                        <div class="flex flex-col md:flex-row space-x-0 md:space-x-3 divide-x-0 md:divide-x divide-slate-400">
                            <h2 class="flex title-1">Journal Highlight</h2>
                            <button @click="drawerBackground = true; showEIC=true"
                                    class="link font-normal   pl-0 md:pl-2  text-left " type="button">
                                Message from Editor-in-chief
                            </button>
                        </div>
                        <!-- <a href="../dist/editorial_board.html" class="flex flex-row justify-center items-center space-x-3 ">
                          <h2 class="flex title-1 ">Editor-in-Chief</h2>
                          <span class="flex link border-l pl-3 border-gray-500"> View full editorial board members</span>
                        </a> -->

                    </div>

                    <div class="flex flex-col w-full">

                        <div class="flex flex-col md:flex-row items-start gap-x-6">
                            <!-- <div class="flex w-full justify-center mb-2">
                              <img class="flex h-32 w-32 lg:w-36 lg:h-36 rounded-full " src="../images/EIC-sqr.jpg" alt="">
                            </div> -->
                            <div flex flex-col>
                                <!-- <h3 class="text-base font-sans font-normal leading-7 tracking-wide  text-left  mb-4 md:mb-0">
                                  Prof. Ibrahim Al-Zakwani</h3> -->

                                <p class="content-text text-justify ">
                                    Oman Medical Journal is a bimonthly open access peer-reviewed medical journal. It was
                                    established in 1984 and published by the Oman Medical Specialty Board. At the start of 2020, Oman
                                    Medical Journal transitioned from a print-publication to an electronic-only publication.
                                </p>

                                <div class="text-left">
                                    <button @click="drawerBackground = true; showHighlight=true"
                                            class="link font-normal   pt-2.5  text-left " type="button">
                                        More about Oman Medical Journal
                                    </button>
                                </div>

                                <!--      STATS       -->
                                <div class="flex flex-col  my-10 bg-">
                                    <h2 class="flex text-base   text-slate-800 font-medium mb-2">Journal metrics</h2>
                                    <div class="max-w-full px-0  text-center   lg:px-0  lg:py-6  w-full  rounded-lg   border-t border-b border-slate-400 border-dashed">
                                        <!-- <div class="flex justify-center mb-6  "> <h5 class="uppercase tracking-widest text-xs font-light"> Journal Metrics</h5></div> -->

                                        <dl class="grid w-full max-w-full text-gray-900 grid-cols-2  md:grid-cols-3 lg:grid-cols-6 dark:text-white  divide-dashed
                    [&>*:nth-child(2n+1)]:border-l
                    md:[&>*:nth-child(2n+1)]:border-l-0
                    md:[&>*:nth-child(3n+1)]:border-l
                    md:[&>*:nth-child(3n+3)]:border-l
                    lg:[&>*:nth-child(2n+1)]:border-l
                    divide-slate-400 ">
                                            <div data-tooltip-target="tooltip-published" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="count mb-0 text-xl  md:text-2xl !font-normal tracking-tight  text-purple-600">{{$omj['metrics']['impact-factor']['value']}}</dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['impact-factor']['name']}}</dd>
                                            </div>

                                            <div id="tooltip-published" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal !border-0 rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg opacity-0 tooltip dark:bg-gray-700">
                                                OMJ is published bimonthly since 2007
                                                <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                            </div>



                                            <div  data-tooltip-target="tooltip-citescore" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="count mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600">{{round($omj['metrics']['cite-score']['value'],1)}}</dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['impact-factor']['name']}}</dd>

                                                <div id="tooltip-citescore" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg  opacity-0 tooltip dark:bg-gray-700">
                                                    <div class="flex flex-col justify-center items-center">
                                                        <div class="flex font-medium bg-slate-200 px-2 py-1 w-full justify-center items-center mb-1"><span class="flex">{{$omj['metrics']['cite-score']['name']}}</span></div>
                                                        <div class="flex justify-center items-center space-x-2">
                                                            <div class="flex">3.1 =</div>
                                                            <div class="flex flex-col  divide-y-2 justify-center items-center">
                                                                <span class="flex p-1">{{$omj['metrics']['cite-score']['value']}} Citations to date</span>
                                                                <span class="flex p-1">384 Documents to date</span>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="flex text-xs text-amber-600 mt-2">Powred by Scopus</div> -->
                                                    </div>
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>

                                            <div data-tooltip-target="tooltip-acceptance" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class=" mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600">
                                                    <span class="count">{{round($omj['metrics']['acceptance-rate']['value'],1)}}</span><span class="tracking-tight">{{$omj['metrics']['acceptance-rate']['unit']}}</span>
                                                </dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['acceptance-rate']['name']}}</dd>

                                                <div id="tooltip-acceptance" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg  opacity-0 tooltip dark:bg-gray-700">
                                                    Impact factor
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>


                                            <div data-tooltip-target="{{$omj['metrics']['avg-time-from-submission-to-first-decision']['name']}}" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600"> <span class="count">{{round($omj['metrics']['avg-time-from-submission-to-first-decision']['value'],1)}}</span><span class="ml-2 tracking-tight">{{$omj['metrics']['avg-time-from-submission-to-first-decision']['unit']}}</span></dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['avg-time-from-submission-to-first-decision']['name']}}</dd>

                                                <div id="tooltip-first-decision" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg   opacity-0 tooltip dark:bg-gray-700">
                                                    Average first decision
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>

                                            <div data-tooltip-target="{{$omj['metrics']['avg-time-from-submission-to-post-review']['name']}}" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600"><span
                                                        class="count tracking-tight">{{round($omj['metrics']['avg-time-from-submission-to-post-review']['value'],1)}}</span><span class="ml-2 tracking-tight">{{$omj['metrics']['avg-time-from-submission-to-post-review']['unit']}}</span></dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['avg-time-from-submission-to-post-review']['name']}}</dd>

                                                <div id="tooltip-first-decision" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg   opacity-0 tooltip dark:bg-gray-700">
                                                    Average first decision
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>






                                            <div  data-tooltip-target="tooltip-publication-time" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer ">
                                                <dt class=" mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600"><span
                                                        class="count  tracking-tight">{{round($omj['metrics']['avg-time-from-acceptance-to-online-publication']['value'],1)}}</span><span class="ml-2 tracking-tight">{{$omj['metrics']['avg-time-from-acceptance-to-online-publication']['unit']}}</span></dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['avg-time-from-acceptance-to-online-publication']['name']}}</dd>

                                                <div id="tooltip-publication-time" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg  opacity-0 tooltip dark:bg-gray-700">
                                                    Median publication time
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>
                                        </dl>

                                    </div>
                                    <div class="flex text-xs italic mt-2"> *JCR:Journal Citation Reports (JCR) </div>
                                </div>

                                <section class="">
                                    <div class=" max-w-screen-xl  mt-8">
                                        <div class="sm:text-left ">
                                            <h2 class="mb-0 text-base   text-slate-800 font-medium">Get the latest from OMJ</h2>
                                            <!-- <p class=" text-xs font-light text-gray-500  dark:text-gray-400">Stay up to date with the roadmap progress, announcements and exclusive discounts feel free to sign up with your email.</p> -->
                                            <form action="#">
                                                <div class=" items-center  mt-2 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                                                    <div class="relative w-full">
                                                        <label for="email" class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Email address</label>
                                                        <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                                                        </div>
                                                        <input class="block p-2 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Enter your email" type="email" id="email" required="">
                                                    </div>
                                                    <div>
                                                        <button type="submit" class=" py-2 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-blue-600 border-blue-600 sm:rounded-none sm:rounded-r-md hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-600 dark:focus:ring-blue-800">Subscribe</button>
                                                    </div>
                                                </div>
                                                <div class=" mt-2 max-w-screen-sm text-sm text-left text-gray-500 newsletter-form-footer dark:text-gray-300">We care about the protection of your data. <a href="#" class="font-normal text-blue-600 dark:text-blue-500 hover:underline">Read our Privacy Policy</a>.</div>
                                            </form>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>

                    </div>
                </div>


            </div>

            <div class="flex flex-col gap-y-10">


                <!-- ---------------------------------------------------------------------- -->
                <!--                          ONLINE FIRST                                       -->
                <!-- ---------------------------------------------------------------------- -->

                <div  id="content"   class="relative lg:flex flex-col w-full  section    ">
                    <div class="flex w-full flex-col">

                        <div class="flex flex-row justify-start items-center mb-5">
                <span class="mr-2">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                  <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd"></path>
                </svg>
                </span>
                            <h2 class="flex title-1">Online first</h2>
                        </div>


                        <div class="slideContainer grid grid-cols-1 md:grid-cols-2  lg:grid-cols-4 gap-8  bg-white duration-700 ease-in-out"  data-carousel-item>

                            <a x-ref="slide" href="../dist/article1.html" class="slideData flex flex-col group cursor-pointer border-0 border-dashed border-slate-400 ">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index ">Comparing Opioid with Opioid-free
                                    Anesthesia Technique in Neonates Undergoing
                                    Tracheoesophageal Fistula Repair</div>
                                <div class="flex article-author">Maria Paul, Charu Bamba, Vinay V., Bhavya Krishna1 and Bharani
                                    Kumar B.</div>
                                <div class="flex article-issue">march 2023 </div>

                            </a>

                            <a  x-ref="slide" href="../dist/article1.html" class="slideData flex flex-col group cursor-pointer">
                                <div class="flex article-type">case report</div>
                                <div class="flex article_title_index">Microbiological and Antimicrobial Susceptibility Pattern of
                                    Asymptomatic Bacteriuria in Pregnant Women Attending SQUH</div>
                                <div class="flex article-author">Umaima Al-Hinai, Nuha Al-Habsi, Zuzanna Kościuszko, Ibrahim
                                    Al-Busaidi</div>
                                <div class="flex article-issue">march 2024 </div>


                            </a>

                            <a x-ref="slide" href="../dist/article2.html" class="slideData flex flex-col group cursor-pointer">
                                <div class="flex article-type">review article</div>
                                <div class="flex article_title_index">A Pediatric Cardiology Outreach Clinic in a Local Hospital: An
                                    Experience Review from South A'Sharqiyah, Oman</div>
                                <div class="flex article-author">Khalfan Salim Al Senaidi, Wael Sulaiman</div>
                                <div class="flex article-issue">march 2023 </div>


                            </a>

                            <a x-ref="slide" href="../dist/article2.html" class="slideData flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">Sleep Quality and its Daytime Effects among University
                                    Students in the
                                    UAE</div>
                                <div class="flex article-author">Nisha Shantakumari, Safielrahman Haitham Sami Elawaddlly, Ahmad
                                    Jalal Amir Kanawati, Abdulrahman Salem Abufanas, Abdulilah Dakak, Fathima Manal Ibham, Ibrahim
                                    Bani</div>
                                <div class="flex article-issue">march 2024 </div>
                            </a>
                        </div>
                    </div>







                    <div class="flex flex-col">
                        <div class="flex mt-10">
                            <a href="../dist/online_first.html" class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent cursor-pointer ">
                                View all Online first
                            </a>
                        </div>
                    </div>

                </div>

            </div>









            <!-- ---------------------------------------------------------------------- -->
            <!--                            CURRENT ISSUE                                   -->
            <!-- ---------------------------------------------------------------------- -->
            <div class="flex flex-col section bg-slate-100 ">

                <div class="grid grid-cols-1 lg:grid-cols-5 gap-x-10 lg:divide-x divide-slate-400 divide-dashed">
                    <div class="col-span-3">


                        <div class="flex flex-row justify-start items-center mb-5">
                  <span class="mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                      <path fill-rule="evenodd"
                            d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                            clip-rule="evenodd" />
                    </svg>
                  </span>
                            <h2 class="flex title-1">Current Issue - September 2024</h2>
                        </div>



                        <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                            <img src="../images/slider/editor-choice-1.jpg" class="flex   w-full " alt="...">
                            <div class="flex flex-col justify-start md:justify-center items-start md:items-center mt-5">
                                <div
                                    class="flex article-type lg:text-fuchsia-600">
                                    original article</div>
                                <div
                                    class="flex  decoration-1 decoration-amber-500 article text-left md:text-center text-lg md:text-2xl leading-7 md:leading-9 font-normal group-hover:underline group-hover:underline-offset-4 ">
                                    Performance
                                    of Modification of Diet in Renal Disease and Chronic Kidney Disease Epidemiology Collaboration
                                    Equations Versus 99Tc-DTPA- Renogram in Assessing Kidney Function</div>
                                <div class="flex article-author text-base">Maria Paul, Charu Bamba, Vinay V., Bhavya Krishna1 and
                                    Bharani
                                    Kumar B.</div>
                                <div class="article-abstract text-left lg:text-justify">To evaluate the performance of measurement of glomerular filtration
                                    rate (GFR) using Modification of Diet in Renal Disease equations (MDRD186, MDRD175) and Chronic
                                    Kidney Disease Epidemiology Collaboration (CKD-EPI) equations, in comparison with technetium-99m
                                    diethylenetriaminepentaacetic acid (99Tc-DTPA) renogram method, the gold standard. A related aim
                                    was to correlate the three equations to estimate GFR and their impact on reclassifying the stages
                                    of CKD in adult Omani patients.</div>
                            </div>
                            <!-- <div class="flex justify-center md:justify-start">
                              <a href="../dist/featured.html"
                                class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border mt-5 mb-10 md:mt-10 lg:mb-0 border-blue-500 hover:border-transparent cursor-pointer">
                                View all Featured articles
                              </a>
                            </div> -->
                        </a>
                    </div>
                    <div class="flex flex-col mt-8 lg:mt-0 col-span-3 lg:col-span-2 w-full pl:0 lg:pl-10">

                        <!-- <div class="flex flex-row justify-start items-center mb-5">
                          <span class="mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                              <path fill-rule="evenodd"
                                d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                clip-rule="evenodd" />
                            </svg>
                          </span>
                          <h2 class="flex title-1">OMJ's choice</h2>
                        </div> -->

                        <div class="grid grid-cols-1 gap-10">


                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index ">Comparing Opioid with Opioid-free
                                    Anesthesia Technique in Neonates Undergoing
                                    Tracheoesophageal Fistula Repair</div>
                                <div class="flex article-author">Maria Paul, Charu Bamba, Vinay V., Bhavya Krishna1 and Bharani
                                    Kumar B.</div>
                                <!-- <div class="flex article-issue">september 2023 </div> -->
                                <!-- <div class="flex article-file"></div> -->
                            </a>



                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">Microbiological and Antimicrobial Susceptibility Pattern of
                                    Asymptomatic
                                    Bacteriuria in Pregnant Women Attending SQUH</div>
                                <div class="flex article-author">Umaima Al-Hinai, Nuha Al-Habsi, Zuzanna Kościuszko, Ibrahim
                                    Al-Busaidi</div>
                                <!-- <div class="flex article-issue">march 2024 </div> -->
                                <!-- <div class="flex article-file"></div> -->
                            </a>



                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">A Pediatric Cardiology Outreach Clinic in a Local Hospital: An
                                    Experience Review from South A'Sharqiyah, Oman</div>
                                <div class="flex article-author">Khalfan Salim Al Senaidi, Wael Sulaiman</div>
                                <!-- <div class="flex article-issue">march 2023 </div> -->
                                <!-- <div class="flex article-file"></div> -->
                            </a>



                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">Sleep Quality and its Daytime Effects among University
                                    Students in the
                                    UAE</div>
                                <div class="flex article-author">Nisha Shantakumari, Safielrahman Haitham Sami Elawaddlly, Ahmad
                                    Jalal Amir Kanawati, Abdulrahman Salem Abufanas, Abdulilah Dakak, Fathima Manal Ibham, Ibrahim
                                    Bani</div>
                                <!-- <div class="flex article-issue">march 2024 </div> -->
                                <!-- <div class="flex article-file"></div> -->
                            </a>
                        </div>
                    </div>

                    <div class="flex col-span-full mt-8">
                        <a href="../dist/current_issue.html"
                           class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent cursor-pointer">
                            View all Current Issue articles
                        </a>
                    </div>
                </div>






            </div>





            <!-- ---------------------------------------------------------------------- -->
            <!--                            LATEST RESEARCH                                 -->
            <!-- ---------------------------------------------------------------------- -->
            <div class="flex flex-col section  ">

                <div class="flex flex-row justify-start items-center mb-5 ">
              <span class="mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                  <path fill-rule="evenodd"
                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                        clip-rule="evenodd" />
                </svg>
              </span>
                    <h2 class="flex title-1">Latest Research</h2>
                </div>



                <div class="grid grid-cols-1 md:grid-cols-2  lg:grid-cols-4 gap-8">
                    <a href="../dist/article2.html" class="article-content group p-0">
                        <!-- <div class="flex article-type">Original Article</div> -->
                        <div class="flex w-full aspect-square border border-gray-300 border-dashed mb-3">
                            <img class=" flex object-contain p-3" src="../images//articles//thumb-1.jpg" alt="">
                        </div>
                        <div class="flex article-sans article_title_index">Comparing Opioid with Opioid-free Anesthesia
                            Technique in Neonates Undergoing Tracheoesophageal Fistula Repair</div>
                        <div class="flex article-more">Maria Paul, Charu Bamba, Vinay V., Bhavya Krishna1 and Bharani Kumar B.
                        </div>
                    </a>
                    <a href="../dist/article2.html" class="article-content group p-0">
                        <!-- <div class="flex article-type">Original Article</div> -->
                        <div class="flex w-full aspect-square border border-gray-300 border-dashed mb-3">
                            <img class=" flex object-contain p-3" src="../images//articles//thumb-2.jpg" alt="">
                        </div>
                        <div class="flex article-sans article_title_index">Microbiological and Antimicrobial Susceptibility
                            Pattern of Asymptomatic Bacteriuria in Pregnant Women Attending SQUH
                            Management Conference</div>
                        <div class="flex article-more">Asya Al Riyami, Mahmoud Attia Abd Elaty, Magdi Morsi, Hilal Al Kharusi,
                            Waleed Al Shukaily and Sanjay Jaju</div>
                    </a>
                    <a href="../dist/article2.html" class="article-content group p-0">
                        <!-- <div class="flex article-type">Original Article</div> -->
                        <div class="flex w-full aspect-square border border-gray-300 border-dashed mb-3">
                            <img class=" flex object-contain p-3" src="../images//articles//thumb-3.jpg" alt="">
                        </div>
                        <div class="flex article-sans article_title_index">A Pediatric Cardiology Outreach Clinic in a Local
                            Hospital: An Experience Review from South A'Sharqiyah, Oman</div>
                        <div class="flex article-more">Khalfan Salim Al Senaidi, Wael Sulaiman
                        </div>
                    </a>
                    <a href="../dist/article1.html" class="article-content group p-0">
                        <!-- <div class="flex article-type">Original Article</div> -->
                        <div class="flex w-full aspect-square border border-gray-300 border-dashed mb-3">
                            <img class=" flex object-contain p-3" src="../images//articles//thumb-4.jpg" alt="">
                        </div>
                        <div class="flex article-sans article_title_index ">Sleep Quality and its Daytime Effects among
                            University Students in the UAE</div>
                        <div class="flex article-more">Nisha Shantakumari, Safielrahman Haitham Sami Elawaddlly, Ahmad Jalal
                            Amir Kanawati, Abdulrahman Salem Abufanas, Abdulilah Dakak, Fathima Manal Ibham, Ibrahim Bani</div>
                    </a>
                </div>
                <div class="flex flex-col">
                    <div class="flex mt-10">
                        <a href="../dist/supplements.html"
                           class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent cursor-pointer ">
                            View more Research articles
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ---------------------------------------------------------------------- -->
    <!--                            ARTICLES                                    -->
    <!-- ---------------------------------------------------------------------- -->

    <div class="relative lg:flex flex-col w-full r bg-slate-100  section  ">
        <div class=" flex flex-col relative z-30 max-w-7xl  mx-auto justify-between  w-full lg:px-12">

            <div class="flex flex-row justify-start items-center mb-5">
            <span class="mr-2">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd"
                      d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                      clip-rule="evenodd" />
              </svg>
            </span>
                <h2 class="flex title-1">Articles</h2>
            </div>

            <div class="mb-4 border-b border-dashed border-gray-700 dark:border-gray-700">
                <ul class="flex flex-col lg:flex-row lg:flex-wrap -mb-px text-sm font-medium text-left lg:text-center space-x-0  space-y-4 lg:space-x-10 lg:space-y-0" id="default-styled-tab"
                    data-tabs-toggle="#default-styled-tab-content"
                    data-tabs-active-classes="text-blue-600 hover:text-blue-600 dark:text-blue-500 border-amber-600 hover:border-amber-600 border-b dark:border-blue-500"
                    data-tabs-inactive-classes="dark:border-transparent text-gray-500 border-b hover:text-gray-900 border-gray-200/[0] hover:border-gray-700 dark:border-amber-600 dark:hover:text-amber-600"
                    role="tablist">
                    <li class="me-2" role="presentation">
                        <button
                            class="inline-block lg:flex w-full lg:text-left justify-start items-start pb-2 lg:pb-4 border-b-2 rounded-t-lg hover:text-gray-900 hover:border-gray-300  text-md font-normal"
                            id="omj-pick-styled-tab" data-tabs-target="#styled-omj-pick" type="button" role="tab"
                            aria-controls="omj-pick" aria-selected="false"><span class="flex">OMJ's choice</span></button>
                    </li>
                    <li class="me-2" role="presentation">
                        <button
                            class="inline-block lg:flex w-full lg:text-left justify-start items-start pb-2 lg:pb-4  border-b-2 rounded-t-lg hover:text-gray-500 hover:border-gray-300  text-md font-normal"
                            id="top-cited-styled-tab" data-tabs-target="#styled-top-cited" type="button" role="tab"
                            aria-controls="top-cited" aria-selected="false"><span class="flex">Top cited</span></button>
                    </li>
                    <li role="presentation">
                        <button
                            class="inline-block lg:flex w-full lg:text-left justify-start items-start pb-2 lg:pb-4  border-b-2 rounded-t-lg hover:text-gray-500 hover:border-gray-300  text-md font-normal"
                            id="most-downloads-styled-tab" data-tabs-target="#styled-most-downloads" type="button" role="tab"
                            aria-controls="most-downloads" aria-selected="false"><span class="flex">Most downloaded</span></button>
                    </li>
                    <li role="presentation">
                        <button
                            class="inline-block lg:flex w-full lg:text-left justify-start items-start pb-2 lg:pb-4  border-b-2 rounded-t-lg hover:text-gray-500 hover:border-gray-300  text-md font-normal"
                            id="most-popular-styled-tab" data-tabs-target="#styled-most-popular" type="button" role="tab"
                            aria-controls="most-popular" aria-selected="false"><span class="flex">Most popular</span></button>
                    </li>
                </ul>
            </div>
            <div id="default-styled-tab-content">
                <div class="hidden  px-0 md:px-4 rounded-lg dark:bg-gray-800" id="styled-omj-pick"
                     role="tabpanel" aria-labelledby="omj-pick-tab">


                    <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 gap-12 ">

                        <div>
                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index ">Comparing Opioid with Opioid-free
                                    Anesthesia Technique in Neonates Undergoing
                                    Tracheoesophageal Fistula Repair</div>
                                <div class="flex article-author">Maria Paul, Charu Bamba, Vinay V., Bhavya Krishna1 and Bharani
                                    Kumar B.</div>
                                <div class="flex article-issue">september 2023 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">Microbiological and Antimicrobial Susceptibility Pattern of
                                    Asymptomatic
                                    Bacteriuria in Pregnant Women Attending SQUH</div>
                                <div class="flex article-author">Umaima Al-Hinai, Nuha Al-Habsi, Zuzanna Kościuszko, Ibrahim
                                    Al-Busaidi</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">A Pediatric Cardiology Outreach Clinic in a Local Hospital:
                                    An
                                    Experience Review from South A'Sharqiyah, Oman</div>
                                <div class="flex article-author">Khalfan Salim Al Senaidi, Wael Sulaiman</div>
                                <div class="flex article-issue">march 2023 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">original article</div>
                                <div class="flex article_title_index">Sleep Quality and its Daytime Effects among University
                                    Students in the
                                    UAE</div>
                                <div class="flex article-author">Nisha Shantakumari, Safielrahman Haitham Sami Elawaddlly, Ahmad
                                    Jalal Amir Kanawati, Abdulrahman Salem Abufanas, Abdulilah Dakak, Fathima Manal Ibham, Ibrahim
                                    Bani</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">case report</div>
                                <div class="flex article_title_index">Aortic Dissection Complicated by Coronary Malperfusion and
                                    Tamponade: A
                                    Case Report
                                </div>
                                <div class="flex article-author">Sarah S. Abdul-Nabi, Mariam Azim, Tharwat El Zahran</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">case report</div>
                                <div class="flex article_title_index">Vaginal Hysterectomy Management of Pelvic Organ Prolapse
                                    with Cervical
                                    Elongation: A Case Report
                                </div>
                                <div class="flex article-author">Suskhan Djusad, Siti Azizah</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article2.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">case report</div>
                                <div class="flex article_title_index">Placenta Accreta Spectrum in Normal Situated Placenta and
                                    Unscarred
                                    Uterus
                                </div>
                                <div class="flex article-author">Harun M. H. Hakimi, Nadia Ramli, Malini Mat Napes, Wan N. N.
                                    Wahab, Rabiatul Adawiyah Abdul Rohim</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                        <div>
                            <a href="../dist/article1.html" class="flex flex-col group cursor-pointer">
                                <div class="flex article-type">case report</div>
                                <div class="flex article_title_index">A Complicated Case of Thrombotic Thrombocytopenic Purpura in
                                    Pregnancy
                                    with Superimposed Preeclampsia</div>
                                <div class="flex article-author">Ikram Abdelaziz Shinko, Zenab Yusuf Tambawala, Shabnam Saquib,
                                    Saba Al Sayari</div>
                                <div class="flex article-issue">march 2024 </div>
                                <div class="flex article-file"></div>
                            </a>
                        </div>

                    </div>
                    <div class="flex flex-col">
                        <div class="flex mt-5">
                            <button
                                class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent">
                                View all OMJ's choice
                            </button>
                        </div>
                    </div>

                </div>

                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-top-cited" role="tabpanel"
                     aria-labelledby="top-cited-tab">
                    <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong
                            class="font-medium text-gray-800 dark:text-white">Top-cited tab's associated content</strong>.
                        Clicking
                        another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to
                        control the content visibility and styling.</p>
                </div>
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-most-downloads" role="tabpanel"
                     aria-labelledby="most-downloads-tab">
                    <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong
                            class="font-medium text-gray-800 dark:text-white">Most-downloads tab's associated content</strong>.
                        Clicking
                        another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to
                        control the content visibility and styling.</p>
                </div>
                <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-most-popular" role="tabpanel"
                     aria-labelledby="most-popular-tab">
                    <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong
                            class="font-medium text-gray-800 dark:text-white">Most-popular tab's associated content</strong>.
                        Clicking
                        another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to
                        control the content visibility and styling.</p>
                </div>
            </div>
        </div>
    </div>











    <!-- ---------------------------------------------------------------------- -->
    <!--                            RECENT ISSUES                                -->
    <!-- ---------------------------------------------------------------------- -->


    <div class=" flex flex-col relative z-30 max-w-7xl  mx-auto justify-between  w-full">



        <div class="flex flex-col gap-y-10">

            <div class="flex flex-col  section  pt-16 ">

                <div class="flex flex-row justify-start items-center mb-5">
              <span class="mr-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                  <path fill-rule="evenodd"
                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                        clip-rule="evenodd" />
                </svg>
              </span>
                    <h2 class="flex title-1">Recent issues</h2>
                </div>



                <div class="grid grid-cols-2 md:grid-cols-3  lg:grid-cols-5 gap-x-10">




                </div>








                <!-- <div class="text-sm font-medium text-center text-gray-500 border-b border-gray-200 dark:text-gray-400 dark:border-gray-700">
                  <ul class="flex flex-wrap -mb-px">
                      <li class="me-2">
                        <a href="../dist/article1.html" class="article-content group p-0 w-52">
                          <div class="flex w-full aspect-square mb-2">
                            <img class=" flex object-contain filter grayscale opacity-80 hover:opacity-90 hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                          </div>
                          <div class="flex  uppercase text-sm tracking-tight text-slate-600 text-center justify-center items-baseline "><span class="flex">Volume 36, Issue 4 July 2022</span></div>
                        </a>
                      </li>
                      <li class="me-2">
                        <a href="../dist/article1.html" class="article-content group p-0  w-52">
                          <div class="flex w-full aspect-square mb-2">
                            <img class=" flex object-contain filter grayscale opacity-80 hover:opacity-90 hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                          </div>
                          <div class="flex  uppercase text-sm tracking-tight text-slate-600 text-center justify-center items-baseline "><span class="flex">Volume 36, Issue 5 September 2022</span></div>
                        </a>
                      </li>
                      <li class="me-2">
                        <a href="../dist/article1.html" class="article-content group p-0  w-52">
                          <div class="flex w-full aspect-square mb-2">
                            <img class=" flex object-contain filter grayscale opacity-80 hover:opacity-90 hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                          </div>
                          <div class="flex  uppercase text-sm tracking-tight text-slate-600 text-center justify-center items-baseline "><span class="flex">Volume 36, Issue 5 September 2022</span></div>
                        </a>
                      </li>
                      <li class="me-2">
                        <a href="../dist/article1.html" class="article-content group p-0  w-52">
                          <div class="flex w-full aspect-square  mb-2">
                            <img class=" flex object-contain filter grayscale opacity-80 hover:opacity-90 hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-November-2023.jpg" alt="">
                          </div>
                          <div class="flex  uppercase text-sm tracking-tight text-slate-600 text-center justify-center items-baseline "><span class="flex">Volume 37, Issue 5 September 2022</span></div>

                        </a>
                      </li>
                      <li>
                        <a href="../dist/article1.html" class="article-content group p-0  w-52">
                          <div class="flex w-full aspect-square mb-2">
                            <img class=" flex object-contain filter grayscale opacity-80 hover:opacity-90 hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-January-2024.jpg" alt="">
                          </div>
                          <div class="flex  uppercase text-sm tracking-tight text-slate-600 text-center justify-center items-baseline "><span class="flex">Volume 37, Issue 5 September 2022</span></div>

                        </a>
                        </a>
                      </li>
                  </ul>
                </div> -->


                <div
                    x-data="{
  active:'issue1'
}"
                    class="mb-4 border-b border-gray-200 dark:border-gray-700">
                    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center gap-y-5" id="default-tab" data-tabs-toggle="#default-tab-content" role="tablist">
                        <li x-on:click="active='issue1'" class="m-0 lg:me-2 group w-full lg:w-auto" role="presentation">
                            <button class="flex w-full lg:w-auto lg:inline-block pb-4 border-b-2 rounded-t-lg" id="issue1-tab" data-tabs-target="#issue1" type="button" role="tab" aria-controls="issue1" aria-selected="true">
                                <div class="flex flex-col">
                                    <div class="hidden lg:flex w-full aspect-square mb-2 h-56 lg:h-72">
                                        <img  :class="{ 'grayscale-0':active==='issue1' }" class=" flex object-contain filter grayscale opacity-80 group-hover:opacity-90 group-hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                                    </div><span class="uppercase text-md lg:text-sm font-normal tracking-tight text-slate-600 text-center justify-center items-baseline">Volume 39, Issue 3, May 2024</span>
                                </div>
                            </button>
                        </li>

                        <li x-on:click="active='issue2'" class="m-0 lg:me-2  group w-full lg:w-auto" role="presentation">
                            <button class="flex w-full lg:w-auto lg:inline-block  pb-4 border-b-2 rounded-t-lg" id="issue2-tab" data-tabs-target="#issue2" type="button" role="tab" aria-controls="issue2" aria-selected="false">
                                <div class="flex flex-col">
                                    <div class="hidden lg:flex w-full aspect-square mb-2  h-56 lg:h-72">
                                        <img  :class="{ 'grayscale-0':active==='issue2' }" class=" flex object-contain filter grayscale opacity-80 group-hover:opacity-90 group-hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                                    </div><span class="uppercase text-md lg:text-sm  font-normal tracking-tight text-slate-600 text-center justify-center items-baseline ">Volume 39, Issue 2 March 2024</span>
                                </div>
                            </button>
                        </li>

                        <li x-on:click="active='issue3'" class="m-0 lg:me-2  group w-full lg:w-auto" role="presentation">
                            <button class="flex w-full lg:w-auto lg:inline-block  pb-4 border-b-2 rounded-t-lg" id="issue3-tab" data-tabs-target="#issue3" type="button" role="tab" aria-controls="issue3" aria-selected="false">
                                <div class="flex flex-col">
                                    <div class="hidden lg:flex  w-full aspect-square mb-2  h-56 lg:h-72">
                                        <img  :class="{ 'grayscale-0':active==='issue3' }" class=" flex object-contain filter grayscale opacity-80 group-hover:opacity-90 group-hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                                    </div><span class="uppercase text-md lg:text-sm font-normal tracking-tight text-slate-600 text-center justify-center items-baseline">Volume 39, Issue 1, January 2024</span>
                                </div>
                            </button>
                        </li>

                        <li x-on:click="active='issue4'" class="m-0 lg:me-2  group w-full lg:w-auto" role="presentation">
                            <button class="flex w-full lg:w-auto lg:inline-block pb-4 border-b-2 rounded-t-lg" id="issue4-tab" data-tabs-target="#issue4" type="button" role="tab" aria-controls="issue4" aria-selected="false">
                                <div class="flex flex-col">
                                    <div class="hidden lg:flex  w-full aspect-square mb-2  h-56 lg:h-72">
                                        <img  :class="{ 'grayscale-0':active==='issue4' }" class=" flex object-contain filter grayscale opacity-80 group-hover:opacity-90 group-hover:grayscale-0 ease-in-out duration-700" src="../images/Issues/OMJ-september-2023.jpg" alt="">
                                    </div><span class="uppercase text-md lg:text-sm font-normal tracking-tight text-slate-600 text-center justify-center items-baseline">Volume 38, Issue 6, November 2024</span>
                                </div>
                            </button>
                        </li>

                    </ul>
                </div>
                <div id="default-tab-content">
                    <div class="hidden " id="issue1" role="tabpanel" aria-labelledby="issue1-tab">


                        <ul class="text-sm text-gray-500 dark:text-gray-400 space-y-10 mt-5">
                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">ED</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Adopting the Information-knowledge-attitude-practice Model for Transforming Health Behaviors in Medical Practice </div>
                                        <div class="flex article_author">Isaac KS Ng</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Prognostic Role of Ultrasound Diagnostic Methods in Patients with Acute Decompensated Heart Failure</div>
                                        <div class="flex article_author">Zhanna D. Kobalava, Tolkacheva Veronika Vladimirovna, Sarlykov Bekbolot Kanatbekovich, Rena Sh Aslanova, Lapshin Artem Alekseevich, Nazarov Ivan Sergeevich, Smirnov Ilya Pavlovich, Maria V Vatsik-Gorodetskaya, Ghazaal Alavi Tabatabaei, Ibrahim Al-Zakwani, Mohammed Al Jarallah, Georgiana Luisa Baca, Peter A Brady, Rajesh Rajan, Bhavesh Talera</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Influential Factors in the Selection of Subspecialty Fellowship Training Among Surgical Trainees in Oman</div>
                                        <div class="flex article_author">Miada Alabdulsalam, Muna Al Saadoon</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Medical Tourism and Neurological Diseases: Omani Patients’ Experience Seeking Treatment Abroad</div>
                                        <div class="flex article_author">Abdullah Al-Asmi, Fatma Sultan Al-Jabri, Sara Abdullah Al-Amrani, Yahya Al Farsi, Fatema Al Sabahi, Amna Al-Futaisi, Samir Al-Adawi</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Complementary and Alternative Medicine for People with Epilepsy: Opinions of Physicians in Oman</div>
                                        <div class="flex article_author">Abdullah Al-Asmi, Fatema Al Sabahi, Samir Al-Adawi, Intisar Al-Yaqoubi, Sanjay Jaju, Moon Fai Chan, Haifa Al-Abri, Zahir Al-Anqoodi, Ali A. Asadi-Pooya</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index">	Prognostic Role of Ultrasound Diagnostic Methods in Patients with Acute Decompensated Heart Failure</div>
                                        <div class="flex article_author">Zhanna D. Kobalava, Tolkacheva Veronika Vladimirovna, Sarlykov Bekbolot Kanatbekovich, Rena Sh Aslanova, Lapshin Artem Alekseevich, Nazarov Ivan Sergeevich, Smirnov Ilya Pavlovich, Maria V Vatsik-Gorodetskaya, Ghazaal Alavi Tabatabaei, Ibrahim Al-Zakwani, Mohammed Al Jarallah, Georgiana Luisa Baca, Peter A Brady, Rajesh Rajan, Bhavesh Talera</div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="flex flex-col">
                            <div class="flex mt-10">
                                <a href="../dist/current_issue.html"
                                   class="bg-transparent hover:bg-blue-500 text-blue-700 font-normal hover:text-white py-2 px-4 border border-blue-500 hover:border-transparent cursor-pointer ">
                                    View more from Volume 39, Issue 3, May 2024
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="issue2" role="tabpanel" aria-labelledby="issue2-tab">
                        <p class="text-base text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">issue2 tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
                    </div>
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="issue3" role="tabpanel" aria-labelledby="issue3-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">issue3 tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
                    </div>
                    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="issue4" role="tabpanel" aria-labelledby="issue4-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">This is some placeholder content the <strong class="font-medium text-gray-800 dark:text-white">issue4 tab's associated content</strong>. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling.</p>
                    </div>
                </div>









            </div>
        </div>
    </div>





















    <!-- ---------------------------------------------------------------------- -->
    <!--                            FOOTER                                     -->
    <!-- ---------------------------------------------------------------------- -->

    <footer x-ref="footer" class="omj-blue dark:bg-gray-900 mt-24">
        <div class="w-full max-w-screen-xl mx-auto p-8 md:py-16 space-y-10">
            <div class="sm:flex sm:items-center sm:justify-between">
                <a href="#" class="flex items-center mb-4 sm:mb-0 space-x-3 rtl:space-x-reverse divide-x">
                    <img src="{{$omj['company_logo']}}" class="h-8" alt="OMJ Logo" />
                    <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">
                      <div class="flex-flex-col text-left font-light text-white text-sm ml-2">
                          <div class="flex">ISSN:1999-768X (Print)</div>
                          <div class="flex">ISSN:2070-5204 (Electronic)</div>
                      </div>
                  </span>
                </a>
                <!-- <ul
                  class="flex flex-wrap items-center mb-6 text-sm font-medium text-white/[0.5] sm:mb-0 dark:text-gray-400">
                  <li>
                    <a href="#" class="hover:underline me-4 md:me-6">About</a>
                  </li>
                  <li>
                    <a href="#" class="hover:underline me-4 md:me-6">Privacy Policy</a>
                  </li>
                  <li>
                    <a href="#" class="hover:underline me-4 md:me-6">Licensing</a>
                  </li>
                  <li>
                    <a href="#" class="hover:underline">Contact</a>
                  </li>
                </ul> -->
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-10 gap-y-5 md:gap-y-0 mt-5 px-10">

                <div class="footer-content">
                    <div class="flex font-semibold mb-2 text-sm uppercase tracking-widest text-white/[0.7]">Article
                        section</div>
                    <div class="flex font-light  text-sm">
                        <ul class="flex flex-col space-y-2 ">
                            <li class="flex footer-link">Research</li>
                            <li class="flex footer-link">Case reports</li>
                            <li class="flex footer-link">Review</li>
                            <li class="flex footer-link">Browse all articles</li>
                            <li class="flex footer-link">Current issue</li>
                            <li class="flex footer-link">Browse full issue</li>
                        </ul>
                    </div>
                </div>

                <div class="footer-content">
                    <div class="flex font-semibold mb-2 text-sm uppercase tracking-widest text-white/[0.7]">Resources
                    </div>
                    <div class="flex font-light  text-sm">
                        <ul class="flex flex-col space-y-2 ">
                            <li class="flex footer-link">Author guidelines</li>
                            <li class="flex footer-link">Review guidelines</li>
                            <li class="flex footer-link">Submit manuscript</li>
                        </ul>
                    </div>
                </div>

                <div class="footer-content">
                    <div class="flex font-semibold mb-2 text-sm uppercase tracking-widest text-white/[0.7]">About us
                    </div>
                    <div class="flex font-light  text-sm">
                        <ul class="flex flex-col space-y-2 ">
                            <li class="flex footer-link">About OMJ</li>
                            <li class="flex footer-link">Editorial board members</li>
                            <li class="flex footer-link">International Advisory Board Members </li>
                            <li class="flex footer-link">Policy</li>
                        </ul>
                    </div>
                </div>

                <div class="footer-content">
                    <div class="flex font-semibold mb-2 text-sm uppercase tracking-widest text-white/[0.7]">Contact us
                    </div>
                    <div class="flex font-light  text-sm">
                        <ul class="flex flex-col space-y-2 ">
                            <li class="flex flex-col  space-y-1">
                                <span class="flex">Oman Medical Journal</span>
                                <span class="flex">Way #443, Bldg. 18, Block 244, Plot 404</span>
                                <span class="flex"> North Azaiba, Muscat</span>
                                <span class="flex"> Sultanate of Oman</span>
                            </li>
                            <hr class="border-white/[0.2]">
                            <li class="flex  ">
                                <span class="font-normal mr-2">Tel:</span> <span class="italics">(+968) 2418 1050</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <hr class="my-6  sm:mx-auto  lg:my-8 border-white/[0.3]" />
            <span class="block text-sm text-gray-500 sm:text-center dark:text-gray-400 !mt-5">© 2024 <a href="#"
                                                                                                        class="hover:underline">Oman Medical Journal™</a>. All Rights Reserved.</span>
        </div>
    </footer>




</div>












</div>

<!-- ---------------------------------------------------------------------- -->
<!--                           HIGHLIGHT DRAWER                       -->
<!-- ---------------------------------------------------------------------- -->
<div id="drawer-Highlight" x-show="showHighlight" x-on:click.away="drawerBackground=false; showHighlight=false"
     :class="{'overflow-y-auto':drawerBackground,'overflow-y-hidden':!drawerBackground, 'hidden':!showHighlight,'block':showHighlight}"
     x-transition:enter="transform   duration-300 sm:duration-300" x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0" x-transition:leave="transform   duration-300 sm:duration-300"
     x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
     class=" hidden fixed top-0 right-0 z-50 h-screen p-5 lg:p-10   !max-h-full; overflow-auto bg-white md:w-[90%] lg:w-[40rem] dark:bg-gray-800"
     tabindex="-1">
    <!-- <h3 id="drawer-Highlight-label" class="content-heading-1  text-center  text-gray-800 flex w-full items-center justify-center mb-5 "> <span class="flex">Highlight</span> </h3> -->

    <button x-on:click="drawerBackground=false; showHighlight=false" type="button"
            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900  text-sm w-8 h-8 absolute top-2.5 end-2.5 flex items-center justify-center dark:hover:bg-gray-600 dark:hover:text-white">
        <svg class="w-2 h-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
        <span class="sr-only">Close menu</span>
    </button>

    <!-- <div class="content-body">
      <h6 class="content-heading-2">Aims and scope</h6>
      <div class="content-text">
        Oman Medical Journal is an Open Access International Journal, which intends to engage and inform doctors,
        researchers and other health professionals by publishing a wide range of peer-reviewed articles. Our background
        is solidly grounded in publishing a high degree of articles covering all aspects of medicine.
      </div>
    </div> -->
    <div class="content-body ">
        <div class="flex w-full justify-center mb-5">
            <img class="flex h-28 w-28 lg:w-24 lg:h-24 rounded-full " src="asset('images/logo-blue.png')" alt="">
        </div>
        <div class="mt-2 content-text mb-4">
            <span class="italic font-normal">The Oman Medical Journal</span> is a bimonthly open access
            peer-reviewed
            medical journal. It was established in 1984 and published by the <a class="link text-blue-600"
                                                                                href="http://www.omsb.gov.om">Oman Medical Specialty Board</a>. At the start of 2020, Oman Medical
            Journal transitioned from a print-publication to an electronic-only publication.
        </div>


        <h6
            class="content-heading-2 text-medium mb-2 uppercase tracking-wider underline underline-offset-8 decoration-1 mt-2">
            Content</h6>
        <div class="content-text">
            The journal publishes different types of articles from various medical disciplines:
            <ul class="list-disc ml-5 space-y-2 mt-3">
                <li>Editorial</li>
                <li>Review article</li>
                <li>Original article</li>
                <li>Case report</li>
                <li>Brief communications</li>
                <li>Clinical quiz</li>
                <li>Clinical notes</li>
                <li>Letters to the Editor</li>

            </ul>
        </div>
    </div>


    <div class="content-body">
        <h6 class="content-heading-2  mb-2 uppercase tracking-wider underline underline-offset-8 decoration-1">Abstracting
            and indexing</h6>
        <div class="content-text ">

            The journal is listed in
            <ul class="journal_listing_ul">
                <li class="journal_listing_li group ml-2 group">
                    <a class="link" href="https://pubmed.ncbi.nlm.nih.gov" title="PubMed">PubMed</a> and <a class="link"
                                                                                                            href="https://www.ncbi.nlm.nih.gov/pmc/" title="PubMed Central">PubMed Central</a>
                </li>
                <li class="journal_listing_li group">
                    <a class="link_group" href="https://www.globalindexmedicus.net/biblioteca/imemr/"
                       title="Index Medicus for the Eastern Mediterranean Region">Indexed in Index Medicus for the Eastern
                        Mediterranean
                        Region</a>
                </li>
                <li class="journal_listing_li group"><a href="https://www.scimagojr.com/" class="link_group"
                                                        title="SCImago Journal &amp; Country Rank">SCImago
                        Journal &amp; Country Rank</a></li>
                <li class="journal_listing_li group"><a href="https://www.scopus.com/home.uri" class="link_group"
                                                        title="Scopus">Scopus</a></li>
                <li class="journal_listing_li group"> <a class="link_group" href="https://scholar.google.com/"
                                                         title="Google Scholar">Google Scholar</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.crossref.org/" class="link_group"
                                                         title="CrossRef">CrossRef</a> </li>
                <li class="journal_listing_li group"> <a href="https://indexcopernicus.com/index.php/pl/" class="link_group"
                                                         title="Index Copernicus">Index
                        Copernicus</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.ebsco.com/" class="link_group"
                                                         title="CINAHL">CINAHL</a> </li>
                <li class="journal_listing_li group"> <a href="https://doaj.org/" class="link_group" title="DOAJ">DOAJ</a>
                </li>
                <li class="journal_listing_li group"> <a href="https://www.cabidigitallibrary.org/product/he"
                                                         class="link_group" title="Global Health (database)">Global Health</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.gale.com/" class="link_group"
                                                         title="Academic OneFile">Academic OneFile</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.cabidigitallibrary.org/product/ca"
                                                         class="link_group" title="CAB Abstracts">CAB
                        Abstracts</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.cabidigitallibrary.org/product/ca"
                                                         class="link_group" title="CABI Publishing">CABI
                        Publishing</a> </li>
                <li class="journal_listing_li group"> <a href="https://www.cabidigitallibrary.org/product/ca"
                                                         class="link_group" title="CABI Publishing">CABI
                        Publishing</a> </li>
                <li class="journal_listing_li group"><a href="https://www.cas.org/" class="link_group"
                                                        title="Chemical Abstracts">Chemical Abstracts</a></li>
                <li class="journal_listing_li group"><a href="https://www.library.cornell.edu/" class="link_group"
                                                        title="Cornell University Library">Cornell
                        University Library</a></li>
                <li class="journal_listing_li group"> <a href="https://www.elsevier.com/products/embase" class="link_group"
                                                         title="Embase">Embase</a></li>
                <li class="journal_listing_li group"> <a
                        href="https://en.wikipedia.org/wiki/Electronic_Journals_Library_(EZB)" class="link_group"
                        title="Electronic Journals Library (EZB)">Electronic Journals Library (EZB)</a></li>
                <li class="journal_listing_li group"> <a href="http://infotrac.cengage.com/" class="link_group"
                                                         title="Expanded Academic ASAP">Expanded Academic
                        ASAP</a></li>
                <li class="journal_listing_li group"> <a href="https://journalseek.net/" class="link_group"
                                                         title="Genamics JournalSeek">Genamics JournalSeek</a>
                </li>
                <li class="journal_listing_li group"> <a href="https://www.icmje.org/recommendations/" class="link_group"
                                                         title="Health Reference Center">Health
                        Reference Center</a></li>
                <li class="journal_listing_li group"><a href="https://www.icmje.org/recommendations/" class="link_group"
                                                        title="ICMJE">ICMJE</a></li>
            </ul>

        </div>
    </div>
</div>




<!-- ---------------------------------------------------------------------- -->
<!--                           EDITOR IN CHIEF DRAWER                       -->
<!-- ---------------------------------------------------------------------- -->
<div id="drawer-eic" x-show="showEIC" x-on:click.away="drawerBackground=false; showEIC=false"
     :class="{'overflow-y-auto':drawerBackground,'overflow-y-hidden':!drawerBackground, 'hidden':!showEIC,'block':showEIC}"
     x-transition:enter="transform duration-300 sm:duration-300" x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0" x-transition:leave="transform duration-300 sm:duration-300"
     x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
     class="  hidden fixed top-0 right-0 z-50 h-screen p-5 lg:p-10   !max-h-full; overflow-auto bg-white md:w-[90%] lg:w-[40rem] dark:bg-gray-800"
     tabindex="-1">
    <!-- <h3 id="drawer-eic-label" class="content-heading-1"> Message from the Editor-in-chief </h3> -->

    <button x-on:click="drawerBackground=false; showEIC=false" type="button"
            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900  text-sm w-8 h-8 absolute top-2.5 end-2.5 flex items-center justify-center dark:hover:bg-gray-600 dark:hover:text-white">
        <svg class="w-2 h-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
        </svg>
        <span class="sr-only">Close menu</span>
    </button>

    <div class="content-body ">
        <div class="flex w-full justify-center mb-10">
            <img class="flex h-32 w-32 lg:w-36 lg:h-36 rounded-full " src="../images/EIC-sqr.jpg" alt="">
        </div>
        <div class="content-text">
            <p class="text-justify mb-5 eic-drop">Welcome to the home of the Oman Medical Journal. The OMJ was established
                in 1984
                and has been published
                under the Oman Medical Specialty Board since 2007. Initially, we started with one issue a year, which later
                increased to four and then to six in 2011. We currently publish over 100 articles a year covering all aspects
                of medicine and healthcare. These are selected by our committed and multi-disciplinary Editorial Board.
            </p>
            <p class="text-justify mb-5">
                We take a no barriers approach to publishing and are proud to offer the journal free to all those who wish to
                read it and charge no publication fees to authors/researchers. We publish a wide range of articles, including
                original research, case reports, and preliminary studies. We also publish editorials and letters intended to
                inform and spark debate about key medical issues. We do this to complement OMSB’s mission to provide quality
                healthcare through quality medical education. As part of this commitment, we are listed and indexed in over 35
                databases, and this number continues to grow.
            </p>
            <p class="text-justify mb-5">
                We have added some exciting new features to this website. We now offer our authors the opportunity to publish
                their articles as soon as they are accepted with our preprint facility.
            </p>
            <p class="text-justify mb-5">
                On behalf of the entire OMJ team, thank you for visiting the online home of the OMJ. We hope you will find
                this site to be a helpful resource. Please do not hesitate to contact us with any questions, concerns, or
                comments you have.
            </p>
            <p class="flex flex-col mt-10">
                <span class="flex font-normal">Prof. Ibrahim Al-Zakwani</span>
                <span class="flex text-sm font-thin">BSc, MSc, MS, PhD</span>
            </p>
        </div>
    </div>


</div>

<div x-show="drawerBackground" x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 "
     x-transition:leave-end="opacity-0 "
     class="drawerBackground">
</div>


</body>
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>--}}
{{--<script src="../src/js/loader.js"></script>--}}
{{--<script src="../src/js/back_to_top.js"></script>--}}
{{--<script src="../src/js/main.js"></script>--}}
{{--<script src="../node_modules/flowbite/dist/flowbite.min.js"></script>--}}

</html>

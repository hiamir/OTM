@extends('layouts.app')

{{-- Unique HTML tag settings --}}
@section('html-id', 'home-page')
@section('html-class', 'home-theme') {{-- optional extra classes --}}
@section('body-class', 'home-body bg-gradient')

@section('title', 'Home | Oman Medical Journal')

{{-- ALL Alpine attributes for <html> — unique to home page --}}
@section('alpine-html-attributes')
    x-data="{ drawerBackground: false }"
    @open-eic-drawer.window="drawerBackground = true"
    @close-eic-drawer.window="drawerBackground = false"
    @open-highlight-drawer.window="drawerBackground = true"
    @close-highlight-drawer.window="drawerBackground = false"
    :class="drawerBackground ? 'overflow-hidden' : 'overflow-auto'"
@endsection

@section('content')
    <div class="flex flex-col relative z-10 isolate px-0  ">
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
                            <button
                                @click="$dispatch('open-eic-drawer')"
                                class="link font-normal pl-0 md:pl-2 text-left"
                                type="button"
                            >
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
                                    <button
                                        @click="$dispatch('open-highlight-drawer')"
                                        class="link font-normal pt-2.5 text-left"
                                        type="button"
                                    >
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
                                                Impact factor
                                                <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                            </div>



                                            <div  data-tooltip-target="tooltip-citescore" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="count mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600">{{round($omj['metrics']['cite-score']['value'],1)}}</dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['cite-score']['name']}}</dd>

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
                                                    Acceptance rate
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>


                                            <div data-tooltip-target="tooltip-first-decision" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600"> <span class="count">{{round($omj['metrics']['avg-time-from-submission-to-first-decision']['value'],1)}}</span><span class="ml-2 tracking-tight">{{$omj['metrics']['avg-time-from-submission-to-first-decision']['unit']}}</span></dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['avg-time-from-submission-to-first-decision']['name']}}</dd>

                                                <div id="tooltip-first-decision" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg   opacity-0 tooltip dark:bg-gray-700">
                                                    Average first decision
                                                    <div class="tooltip-arrow bg-slate-100" data-popper-arrow></div>
                                                </div>
                                            </div>

                                            <div data-tooltip-target="tooltip-first-decision-postreview" class="flex flex-col items-center justify-start my-4 lg:my-0 hover:cursor-pointer">
                                                <dt class="mb-0 text-xl md:text-2xl !font-normal  tracking-tight text-purple-600"><span
                                                        class="count tracking-tight">{{round($omj['metrics']['avg-time-from-submission-to-post-review']['value'],1)}}</span><span class="ml-2 tracking-tight">{{$omj['metrics']['avg-time-from-submission-to-post-review']['unit']}}</span></dt>
                                                <dd class="font-light text-sm text-black dark:text-gray-400 tracking-tight  px-4">{{$omj['metrics']['avg-time-from-submission-to-post-review']['name']}}</dd>

                                                <div id="tooltip-first-decision-postreview" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-xs font-normal rounded-md text-slate-500 transition-opacity duration-300 bg-slate-100 shadow-lg   opacity-0 tooltip dark:bg-gray-700">
                                                    Average time post-review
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
                                        <div class="flex article_title_index"> Adopting the Information-knowledge-attitude-practice Model for Transforming Health Behaviors in Medical Practice </div>
                                        <div class="flex article_author">Isaac KS Ng</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index"> Prognostic Role of Ultrasound Diagnostic Methods in Patients with Acute Decompensated Heart Failure</div>
                                        <div class="flex article_author">Zhanna D. Kobalava, Tolkacheva Veronika Vladimirovna, Sarlykov Bekbolot Kanatbekovich, Rena Sh Aslanova, Lapshin Artem Alekseevich, Nazarov Ivan Sergeevich, Smirnov Ilya Pavlovich, Maria V Vatsik-Gorodetskaya, Ghazaal Alavi Tabatabaei, Ibrahim Al-Zakwani, Mohammed Al Jarallah, Georgiana Luisa Baca, Peter A Brady, Rajesh Rajan, Bhavesh Talera</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index"> Influential Factors in the Selection of Subspecialty Fellowship Training Among Surgical Trainees in Oman</div>
                                        <div class="flex article_author">Miada Alabdulsalam, Muna Al Saadoon</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index"> Medical Tourism and Neurological Diseases: Omani Patients’ Experience Seeking Treatment Abroad</div>
                                        <div class="flex article_author">Abdullah Al-Asmi, Fatma Sultan Al-Jabri, Sara Abdullah Al-Amrani, Yahya Al Farsi, Fatema Al Sabahi, Amna Al-Futaisi, Samir Al-Adawi</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index"> Complementary and Alternative Medicine for People with Epilepsy: Opinions of Physicians in Oman</div>
                                        <div class="flex article_author">Abdullah Al-Asmi, Fatema Al Sabahi, Samir Al-Adawi, Intisar Al-Yaqoubi, Sanjay Jaju, Moon Fai Chan, Haifa Al-Abri, Zahir Al-Anqoodi, Ali A. Asadi-Pooya</div>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="flex flex-row space-x-4">
                                    <div class="flex"><div class="block w-[40px] h-[40px] bg-slate-400 text-white"><span class="flex h-full justify-center items-center"><span class="flex text-base font-normal">OS</span></span></div></div>
                                    <div class="flex flex-col">
                                        <div class="flex article_title_index"> Prognostic Role of Ultrasound Diagnostic Methods in Patients with Acute Decompensated Heart Failure</div>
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

    <!-- Global listener for EIC drawer event -->
    <div x-on:open-eic-drawer.window="showEIC = true; drawerBackground = true" class="invisible"></div>

@endsection

{{-- Overlays: Backdrop + Drawers with smooth slide & fade --}}
@section('overlays')
    <div x-data>
        <!-- Backdrop - fade in/out -->
        <div
            x-show="drawerBackground"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="$dispatch('close-eic-drawer'); $dispatch('close-highlight-drawer')"
            class="fixed inset-0 z-40 bg-black/50"
            x-cloak
        ></div>

        <!-- Highlight Drawer - slide from right -->
        <div
            x-data="{ open: false }"
            x-show="open"
            @open-highlight-drawer.window="open = true"
            @close-highlight-drawer.window="open = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed top-0 right-0 z-50 h-full w-full max-w-2xl bg-white shadow-2xl overflow-y-auto"
            x-cloak
        >
            <div class="p-8 lg:p-12 relative">
                <button @click="$dispatch('close-highlight-drawer')" class="absolute top-6 right-6 text-gray-500 hover:text-gray-900">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="content-body ">
                    <div class="flex w-full justify-center mb-10">
                        <img
                            class="flex h-32 w-32 lg:w-36 lg:h-36 rounded-full"
                            src="{{ asset('images/logo-blue.png') }}"
                            alt="Highlight logo"
                        />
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
        </div>

        <!-- Editor-in-Chief Drawer - slide from right -->
        <div
            x-data="{ open: false }"
            x-show="open"
            @open-eic-drawer.window="open = true"
            @close-eic-drawer.window="open = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed top-0 right-0 z-50 h-full w-full max-w-2xl bg-white shadow-2xl overflow-y-auto"
            x-cloak
        >
            <div class="p-8 lg:p-12 relative">
                <button @click="$dispatch('close-eic-drawer')" class="absolute top-6 right-6 text-gray-500 hover:text-gray-900">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="content-body ">
                    <div class="flex w-full justify-center mb-10">
                        <img
                            class="flex h-32 w-32 lg:w-36 lg:h-36 rounded-full"
                            src="{{ asset('images/EIC-sqr.jpg') }}"
                            alt="EIC logo"
                        />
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
        </div>
    </div>
@endsection

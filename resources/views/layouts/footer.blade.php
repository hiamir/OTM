<footer x-ref="footer" class="omj-blue dark:bg-gray-900 mt-24">
    <div class="w-full max-w-screen-xl mx-auto p-8 md:py-16 space-y-10">
        <div class="sm:flex sm:items-center sm:justify-between">
            <a href="#" class="flex items-center mb-4 sm:mb-0 space-x-3 rtl:space-x-reverse divide-x">
                <img src="{{$omj['company_logo'] ?? asset('images/logo.png')  }}" class="h-8" alt="OMJ Logo" />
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

<div style="margin-left: 60px;" class="mt-2 ml-3">
    @if(($getState()) !== null)

        <ol class="relative border-l border-gray-200 dark:border-gray-700">

            @foreach($getState() as $state)
                <div
                    class="p-5 pl-2 ml-6  mt-6 border border-gray-100 rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
                    <li class=" ml-6 p-3">
                    <span style="margin-left: -60px;"
                        class="absolute flex items-center justify-center w-8 h-8 bg-blue-100 dark:bg-gray-800 bg-gray-300 rounded-full -left-4 mt-[-20px] text-xs  text-gray-300">
                        {{$loop->index+1}}
                        {{--                       <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24"--}}
                        {{--                            stroke="currentColor" stroke-width="2">--}}
                        {{--                          <path stroke-linecap="round" stroke-linejoin="round"--}}
                        {{--                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>--}}
                        {{--                        </svg>--}}
                    </span>
                        <div class="sm:block md:flex flex-row">
                            <h5 class="flex items-center text-md font-semibold text-green-600 dark:text-green-500 mr-2">{{ \App\Traits\Eloquent::get_manuscript_progress_type_category_name_from_id($state['name']) }} </h5>
                            @if(count($state['role_id']) > 0 )
                                <div class="flex  sm: mb-1 md:mb-0 ">
                                    @foreach($state['role_id'] as $roleID)
                                        <div class="flex bg-gray-200 dark:bg-gray-700 mx-1 my-1 px-2 py-1 ml-0 rounded-lg justify-center items-center">
                                            <span class="flex text-xs leading-[0.75rem]">{{\App\Traits\Eloquent::get_role_name_from_id($roleID)}}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <time
                            class="block mb-2 text-sm font-normal leading-[1rem] text-gray-400 dark:text-gray-500">{{ \App\Traits\Eloquent::get_manuscript_progress_type_category_description_from_id($state['name']) }}</time>
                        <ol class="ml-3">
                            @foreach(\App\Traits\Eloquent::get_manuscript_progress_type_from_category_id($state['name'])->manuscript_progress as $progress)
                                <li class="text-sm list-disc dark:text-gray-300 text-gray-600 mb-1 list-inside">{{$progress->name}}</li>
                            @endforeach
                        </ol>
                    </li>

                </div>
            @endforeach
        </ol>
    @endif
</div>


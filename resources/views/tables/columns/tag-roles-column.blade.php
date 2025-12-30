<div>
    @if($getState() !== null)
    @if(count($getState()) > 0)
        @foreach($getState() as $role)
            <div class="inline-flex items-center justify-center space-x-2 rtl:space-x-reverse min-h-6 px-2 py-1 mb-2 text-xs
        font-medium tracking-tight rounded-xl whitespace-nowrap
        @if($role->name === 'Manager') text-danger-600  dark:text-danger-500 @else
                text-danger-600 border border-primary-500 dark:text-white @endif
                ">

            <span>
                {{$role->name}}
            </span>

            </div>
        @endforeach
    @else
        <div class="inline-flex items-center justify-center space-x-1 rtl:space-x-reverse min-h-6 px-2 py-0.5 text-xs
        font-medium tracking-tight rounded-xl whitespace-nowrap text-success-700 dark:text-gray-500">

            <span>
                No Data
            </span>

        </div>
    @endif
    @endif

</div>

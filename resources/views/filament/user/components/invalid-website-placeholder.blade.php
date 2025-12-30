<div class="w-full rounded-md bg-red-700 p-4 shadow-md text-white">
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0">
            <svg class="w-6 h-6 text-red" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-sm font-semibold">Invalid Website ID</h2>
            <p class="mt-1 text-xs">
                Website ID is missing or empty.
            </p>
            <a href="{{ url('/user/websites') }}" class="mt-2 inline-block text-xs font-medium underline hover:text-gray-300">
                Back to Domains
            </a>
        </div>
    </div>
</div>

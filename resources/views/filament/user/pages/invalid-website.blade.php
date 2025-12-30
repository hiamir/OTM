<x-filament::page>
    <div class="text-center py-16">
        <h2 class="text-2xl font-bold text-danger-600">
            Invalid Website ID
        </h2>
        <p class="mt-4 text-gray-600">
            {{ $message }}
        </p>
        <a href="{{ url()->previous() }}" class="inline-block mt-6 text-primary-600 hover:underline">
            ← Go Back
        </a>
    </div>
</x-filament::page>

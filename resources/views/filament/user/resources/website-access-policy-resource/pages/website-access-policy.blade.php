<x-filament::page>
    <div class="space-y-6">
        <!-- Parent Record CRUD Section -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Manage Parent Records</h2>

            <!-- Create/Edit Parent Record Form -->
            <form wire:submit.prevent="{{ $isEditingParent ? 'updateParent' : 'createParent' }}">
                {{ $this->form }}

                <div class="flex justify-end mt-4 space-x-2">
                    @if ($isEditingParent)
                        <button type="button" wire:click="cancelEditParent" class="bg-gray-500 text-white px-4 py-2 rounded">
                            Cancel
                        </button>
                    @endif
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                        {{ $isEditingParent ? 'Update Parent' : 'Create Parent' }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Child Records Table -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Manage Child Records</h2>
            {{ $this->table }}
        </div>
    </div>
</x-filament::page>

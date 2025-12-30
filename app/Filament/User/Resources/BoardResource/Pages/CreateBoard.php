<?php

namespace App\Filament\User\Resources\BoardResource\Pages;

use App\Filament\User\Resources\BoardResource;
use App\Models\Role;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CreateBoard extends CreateRecord
{
    protected static string $resource = BoardResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        try {
            return DB::transaction(function () use ($data) {
                // Create the record using the parent method
                $newRecord = parent::handleRecordCreation($data);

                // Validate role IDs
                if (empty($data['roles']) || !is_array($data['roles'])) {
                    throw new \Exception('No valid roles provided');
                }

                // Fetch roles by IDs
                $roles = Role::where('guard_name', 'web')
                    ->whereIn('id', $data['roles'])
                    ->pluck('name')
                    ->toArray();

                // Log for debugging
                \Log::debug('Syncing roles for new record', [
                    'model_id' => $newRecord->id,
                    'model_type' => get_class($newRecord),
                    'input_role_ids' => $data['roles'],
                    'found_role_names' => $roles,
                ]);

                // Check if roles were found
                if (empty($roles)) {
                    throw new \Exception('No valid roles found for the provided IDs');
                }

                // Sync roles using role names
                $newRecord->syncRoles($roles);

                return $newRecord;
            });
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Failed to create record and sync roles', [
                'data' => $data,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Notify user using Filament's notification system
            \Filament\Notifications\Notification::make()
                ->title('Error')
                ->body('Failed to create board: ' . $e->getMessage())
                ->danger()
                ->send();

            // Re-throw to let Filament handle the error
            throw $e;
        }
    }

}

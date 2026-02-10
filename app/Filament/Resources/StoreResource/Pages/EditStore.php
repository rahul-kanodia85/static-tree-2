<?php

namespace App\Filament\Resources\StoreResource\Pages;

use App\Filament\Resources\StoreResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStore extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = StoreResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $store = $this->record;

        // Get the translations for all translatable fields
        $data['name_en'] = $store->name('en') ?? '';
        $data['name_ar'] = $store->name('ar') ?? '';

        // Get the associated user's email if it exists
        if ($store->user) {
            $data['email'] = $store->user->email ?? '';
        }

        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['name' => $this->data['name_en']],
            2 => ['name' => $this->data['name_ar']],
        ]);

        // Update or create the associated user
        $userData = [
            'name' => $this->data['name_ar'],
            'email' => $this->data['email'],
            'store_id' => $this->record->id,
        ];

        // Only update password if it's provided
        if (!empty($this->data['password'])) {
            $userData['password'] = $this->data['password'];
        }

        // Update or create the user
        if ($this->record->user) {
            $this->record->user->update($userData);
        } else {
            // If no user exists, we need to create one with a password
            if (empty($userData['password'])) {
                $userData['password'] = bcrypt(uniqid()); // Generate a random password
            }
            User::create($userData);
        }
    }

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

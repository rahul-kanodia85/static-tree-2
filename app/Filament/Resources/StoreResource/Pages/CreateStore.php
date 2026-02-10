<?php

namespace App\Filament\Resources\StoreResource\Pages;

use App\Filament\Resources\StoreResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateStore extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = StoreResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['name' => $this->data['name_en']],
            2 => ['name' => $this->data['name_ar']],
        ]);

        // Create a new user for this store
        User::create([
            'name' => $this->data['name_ar'],
            'email' => $this->data['email'],
            'password' => $this->data['password'],
            'store_id' => $this->record->id,
        ]);
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

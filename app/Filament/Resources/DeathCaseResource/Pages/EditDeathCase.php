<?php

namespace App\Filament\Resources\DeathCaseResource\Pages;

use App\Filament\Resources\DeathCaseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDeathCase extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = DeathCaseResource::class;

    /**
     * @return array|Actions\Action[]|Actions\ActionGroup[]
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

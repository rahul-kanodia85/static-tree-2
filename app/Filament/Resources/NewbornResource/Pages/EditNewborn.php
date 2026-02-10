<?php

namespace App\Filament\Resources\NewbornResource\Pages;

use App\Filament\Resources\NewbornResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNewborn extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = NewbornResource::class;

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

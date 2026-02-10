<?php

namespace App\Filament\Resources\WifeResource\Pages;

use App\Filament\Resources\WifeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWife extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = WifeResource::class;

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

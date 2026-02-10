<?php

namespace App\Filament\Resources\WifeResource\Pages;

use App\Filament\Resources\WifeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWives extends ListRecords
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
            Actions\CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\NewbornResource\Pages;

use App\Filament\Resources\NewbornResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNewborns extends ListRecords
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
            Actions\CreateAction::make(),
        ];
    }
}

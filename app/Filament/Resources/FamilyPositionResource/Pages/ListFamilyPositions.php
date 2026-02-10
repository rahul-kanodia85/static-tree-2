<?php

namespace App\Filament\Resources\FamilyPositionResource\Pages;

use App\Filament\Resources\FamilyPositionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFamilyPositions extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = FamilyPositionResource::class;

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

<?php

namespace App\Filament\Resources\FamilyTreeResource\Pages;

use App\Filament\Resources\FamilyTreeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFamilyTrees extends ListRecords
{
    protected static string $resource = FamilyTreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // We're not using CreateAction here as we're only importing data
        ];
    }
}

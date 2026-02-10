<?php

namespace App\Filament\Resources\ContactTypeCategoryResource\Pages;

use App\Filament\Resources\ContactTypeCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContactTypeCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = ContactTypeCategoryResource::class;

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

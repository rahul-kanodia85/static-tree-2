<?php

namespace App\Filament\Resources\ServiceInstitutionCategoryResource\Pages;

use App\Filament\Resources\ServiceInstitutionCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceInstitutionCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = ServiceInstitutionCategoryResource::class;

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

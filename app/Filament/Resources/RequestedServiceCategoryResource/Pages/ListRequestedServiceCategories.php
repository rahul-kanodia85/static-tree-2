<?php

namespace App\Filament\Resources\RequestedServiceCategoryResource\Pages;

use App\Filament\Resources\RequestedServiceCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRequestedServiceCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = RequestedServiceCategoryResource::class;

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

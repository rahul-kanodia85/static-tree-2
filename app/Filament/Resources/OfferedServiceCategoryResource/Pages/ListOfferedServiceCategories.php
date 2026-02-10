<?php

namespace App\Filament\Resources\OfferedServiceCategoryResource\Pages;

use App\Filament\Resources\OfferedServiceCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOfferedServiceCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = OfferedServiceCategoryResource::class;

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

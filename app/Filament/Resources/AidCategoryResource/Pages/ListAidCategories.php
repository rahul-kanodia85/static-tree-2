<?php

namespace App\Filament\Resources\AidCategoryResource\Pages;

use App\Filament\Resources\AidCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAidCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = AidCategoryResource::class;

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

<?php

namespace App\Filament\Resources\CouponCategoryResource\Pages;

use App\Filament\Resources\CouponCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCouponCategories extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = CouponCategoryResource::class;

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

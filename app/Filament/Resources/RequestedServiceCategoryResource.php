<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\RequestedServiceCategoryResource\Pages\CreateRequestedServiceCategory;
use App\Filament\Resources\RequestedServiceCategoryResource\Pages\EditRequestedServiceCategory;
use App\Filament\Resources\RequestedServiceCategoryResource\Pages\ListRequestedServiceCategories;

class RequestedServiceCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::REQUESTED_SERVICE;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-hand-raised';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'requested_service_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'requested_service_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.requested_service_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.requested_service_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListRequestedServiceCategories::route('/'),
            'create' => CreateRequestedServiceCategory::route('/create'),
            'edit' => EditRequestedServiceCategory::route('/{record}/edit'),
        ];
    }
}

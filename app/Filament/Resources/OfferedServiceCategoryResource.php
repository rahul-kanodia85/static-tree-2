<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\OfferedServiceCategoryResource\Pages\CreateOfferedServiceCategory;
use App\Filament\Resources\OfferedServiceCategoryResource\Pages\EditOfferedServiceCategory;
use App\Filament\Resources\OfferedServiceCategoryResource\Pages\ListOfferedServiceCategories;

class OfferedServiceCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::OFFERED_SERVICE;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-gift';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'offered_service_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'offered_service_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.offered_service_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.offered_service_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListOfferedServiceCategories::route('/'),
            'create' => CreateOfferedServiceCategory::route('/create'),
            'edit' => EditOfferedServiceCategory::route('/{record}/edit'),
        ];
    }
}

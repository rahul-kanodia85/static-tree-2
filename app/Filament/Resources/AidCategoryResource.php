<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\AidCategoryResource\Pages\CreateAidCategory;
use App\Filament\Resources\AidCategoryResource\Pages\EditAidCategory;
use App\Filament\Resources\AidCategoryResource\Pages\ListAidCategories;

class AidCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::AID;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-heart';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'aid_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'aid_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.aid_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.aid_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListAidCategories::route('/'),
            'create' => CreateAidCategory::route('/create'),
            'edit' => EditAidCategory::route('/{record}/edit'),
        ];
    }
}

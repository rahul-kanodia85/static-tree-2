<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\NewsCategoryResource\Pages\CreateNewsCategory;
use App\Filament\Resources\NewsCategoryResource\Pages\EditNewsCategory;
use App\Filament\Resources\NewsCategoryResource\Pages\ListNewsCategories;

class NewsCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::NEWS;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'news_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'news_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.news_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.news_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListNewsCategories::route('/'),
            'create' => CreateNewsCategory::route('/create'),
            'edit' => EditNewsCategory::route('/{record}/edit'),
        ];
    }
}

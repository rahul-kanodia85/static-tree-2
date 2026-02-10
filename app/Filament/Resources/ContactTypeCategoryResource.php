<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\ContactTypeCategoryResource\Pages\CreateContactTypeCategory;
use App\Filament\Resources\ContactTypeCategoryResource\Pages\EditContactTypeCategory;
use App\Filament\Resources\ContactTypeCategoryResource\Pages\ListContactTypeCategories;

class ContactTypeCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::CONTACT_TYPES;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'contact_type_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'contact_type_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.contact_type_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.contact_type_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListContactTypeCategories::route('/'),
            'create' => CreateContactTypeCategory::route('/create'),
            'edit' => EditContactTypeCategory::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\ServiceInstitutionCategoryResource\Pages\CreateServiceInstitutionCategory;
use App\Filament\Resources\ServiceInstitutionCategoryResource\Pages\EditServiceInstitutionCategory;
use App\Filament\Resources\ServiceInstitutionCategoryResource\Pages\ListServiceInstitutionCategories;

class ServiceInstitutionCategoryResource extends CategoryResource
{
    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType = CategoryTypes::SERVICE_INSTITUTION;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'service_institution_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'service_institution_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.service_institution_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.service_institution_categories');
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListServiceInstitutionCategories::route('/'),
            'create' => CreateServiceInstitutionCategory::route('/create'),
            'edit' => EditServiceInstitutionCategory::route('/{record}/edit'),
        ];
    }
}

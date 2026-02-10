<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponCategoryResource\Pages\CreateCouponCategory;
use App\Filament\Resources\CouponCategoryResource\Pages\EditCouponCategory;
use App\Filament\Resources\CouponCategoryResource\Pages\ListCouponCategories;
use App\Models\CouponCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponCategoryResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = CouponCategory::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-tag';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Coupons';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.coupons');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'coupon_category';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'coupon_categories';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.coupon_category');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.coupon_categories');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 40; // Arbitrary number for Coupons section
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.coupon_category_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name_en')
                            ->label(__('aks.name_en'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('name_ar')
                            ->label(__('aks.name_ar'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        FileUpload::make('icon')
                            ->label(__('aks.icon'))
                            ->image()
                            ->directory('coupon_categories/icons')
                            ->rules(['required'])
                            ->columnSpan(6),
                    ]),
            ]);
    }

    /**
     * @param Table $table
     * @return Table
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('icon')
                    ->label(__('aks.icon'))
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->getStateUsing(fn(CouponCategory $record): string => $record->name(app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('aks.updated_at'))
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListCouponCategories::route('/'),
            'create' => CreateCouponCategory::route('/create'),
            'edit' => EditCouponCategory::route('/{record}/edit'),
        ];
    }
}

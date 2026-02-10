<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductTypeResource\Pages\CreateProductType;
use App\Filament\Resources\ProductTypeResource\Pages\EditProductType;
use App\Filament\Resources\ProductTypeResource\Pages\ListProductTypes;
use App\Models\ProductType;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class ProductTypeResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = ProductType::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Categories';

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-tag';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'product_type';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'product_types';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.categories');
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.product_type');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.product_types');
    }

    /**
     * @return bool
     */
    public static function shouldRegisterNavigation(): bool
    {
        return config('features.donation-store-feature', false);
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make()
                ->columns(2)
                ->schema([
                    TextInput::make('name_en')
                        ->label(__('aks.name_en'))
                        ->rule(function ($record) {
                            $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                            return [
                                'required',
                                'max:255',
                                Rule::unique('product_types_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
                    TextInput::make('name_ar')
                        ->label(__('aks.name_ar'))
                        ->rule(function ($record) {
                            $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                            return [
                                'required',
                                'max:255',
                                Rule::unique('product_types_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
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
                TextColumn::make('id')
                    ->label(__('aks.id'))
                    ->sortable(),
                TextColumn::make('name_en')
                    ->label(__('aks.name_en'))
                    ->getStateUsing(fn(ProductType $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->label(__('aks.name_ar'))
                    ->getStateUsing(fn(ProductType $record): string => $record->name('ar'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('aks.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => ListProductTypes::route('/'),
            'create' => CreateProductType::route('/create'),
            'edit' => EditProductType::route('/{record}/edit'),
        ];
    }
}


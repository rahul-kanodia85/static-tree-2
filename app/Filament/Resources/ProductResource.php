<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Models\Product;
use App\Models\ProductType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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

class ProductResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Product::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Store Management';

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'product';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'products';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.store_management');
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.product');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.products');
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
            Section::make(__('aks.basic_information'))
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label(__('aks.name'))
                        ->required()
                        ->maxLength(255),
                    Select::make('product_type_id')
                        ->label(__('aks.product_type'))
                        ->options(function () {
                            $productTypes = [];
                            ProductType::all()
                                ->each(function ($item) use (&$productTypes) {
                                    $productTypes[$item->id] = $item->name('ar');
                                });
                            return $productTypes;
                        })
                        ->required()
                        ->searchable(),
                    TextInput::make('price')
                        ->label(__('aks.price'))
                        ->numeric()
                        ->required()
                        ->prefix('SAR')
                        ->step(0.01),
                    FileUpload::make('image')
                        ->label(__('aks.image'))
                        ->image()
                        ->directory('products/images')
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label(__('aks.description'))
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
            Section::make(__('aks.media'))
                ->columns(1)
                ->schema([
                    Repeater::make('media')
                        ->label(__('aks.media'))
                        ->schema([
                            FileUpload::make('attachment')
                                ->label(__('aks.image'))
                                ->image()
                                ->directory('products/media')
                                ->required(),
                        ])
                        ->defaultItems(0)
                        ->addActionLabel(__('aks.add_image'))
                        ->itemLabel(function (array $state): ?string {
                            $attachment = $state['attachment'] ?? null;
                            if (is_array($attachment)) {
                                return $attachment[0] ?? null;
                            }
                            return is_string($attachment) ? $attachment : null;
                        })
                        ->columnSpanFull(),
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
                ImageColumn::make('image')
                    ->label(__('aks.image'))
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('productType.name')
                    ->label(__('aks.product_type'))
                    ->getStateUsing(fn(Product $record): string => $record->productType->name('ar'))
                    ->sortable(),
                TextColumn::make('price')
                    ->label(__('aks.price'))
                    ->money('SAR')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable(),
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}


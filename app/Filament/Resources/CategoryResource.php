<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

abstract class CategoryResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Category::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Categories';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.categories');
    }

    /**
     * @var CategoryTypes
     */
    protected static CategoryTypes $categoryType;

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
                                Rule::unique('categories_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
                    TextInput::make('name_ar')
                        ->label(__('aks.name_ar'))
                        ->rule(function ($record) {
                            $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                            return [
                                'required',
                                'max:255',
                                Rule::unique('categories_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
                    FileUpload::make('icon')
                        ->label(__('aks.icon'))
                        ->image()
                        ->directory('categories')
                        ->rules(['image', 'max:2048'])
                        ->columnSpanFull()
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
                ImageColumn::make('icon')
                    ->circular()
                    ->label(__('aks.icon')),
                TextColumn::make('name')
                    ->label(__('aks.name_en'))
                    ->getStateUsing(fn(Category $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(Category $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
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
     * Apply a global scope to the query to only show categories of the specified type
     */
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->where('type', static::$categoryType->value);
    }
}

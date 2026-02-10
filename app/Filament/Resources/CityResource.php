<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages\CreateCity;
use App\Filament\Resources\CityResource\Pages\EditCity;
use App\Filament\Resources\CityResource\Pages\ListCities;
use App\Models\City;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class CityResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = City::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Settings';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'city';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'cities';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.city');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.cities');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 21;
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.city_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name_en')
                            ->label(__('aks.name_en'))
                            ->maxLength(255)
                            ->rule(function ($record) {
                                $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                                return [
                                    'required',
                                    'max:255',
                                    Rule::unique('cities_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                                ];
                            })
                            ->columnSpan(6),
                        TextInput::make('name_ar')
                            ->label(__('aks.name_ar'))
                            ->maxLength(255)
                            ->rule(function ($record) {
                                $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                                return [
                                    'required',
                                    'max:255',
                                    Rule::unique('cities_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                                ];
                            })
                            ->columnSpan(6),
                        ToggleButtons::make('status')
                            ->label(__('aks.is_active'))
                            ->boolean()
                            ->default(false)
                            ->rules(['required'])
                            ->inline()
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
                TextColumn::make('name')
                    ->label(__('aks.name_en'))
                    ->getStateUsing(fn(City $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(City $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label(__('aks.active'))
                    ->onColor('success')
                    ->offColor('danger'),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->date()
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
            'index' => ListCities::route('/'),
            'create' => CreateCity::route('/create'),
            'edit' => EditCity::route('/{record}/edit'),
        ];
    }
}

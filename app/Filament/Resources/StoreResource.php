<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreResource\Pages\CreateStore;
use App\Filament\Resources\StoreResource\Pages\EditStore;
use App\Filament\Resources\StoreResource\Pages\ListStores;
use App\Models\Store;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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

class StoreResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Store::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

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
    protected static ?string $modelLabel = 'store';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'stores';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.store');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.stores');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 41; // After CouponCategory which is 40
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.store_information'))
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
                        TextInput::make('address')
                            ->label(__('aks.address'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        TextInput::make('latitude')
                            ->label(__('aks.latitude'))
                            ->rules(['numeric'])
                            ->columnSpan(6),
                        TextInput::make('longitude')
                            ->label(__('aks.longitude'))
                            ->rules(['numeric'])
                            ->columnSpan(6),
                        ToggleButtons::make('family_store')
                            ->label(__('aks.family_store'))
                            ->default(false)
                            ->boolean()
                            ->inline()
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.user_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('email')
                            ->label(__('aks.email'))
                            ->email()
                            ->rules(['required', 'email', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('password')
                            ->label(__('aks.password'))
                            ->password()
                            ->rules(fn ($livewire) => $livewire instanceof CreateStore
                                ? ['required', 'max:255', 'confirmed']
                                : ['max:255', 'confirmed'])
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpan(6),

                        TextInput::make('password_confirmation')
                            ->label(__('aks.password_confirmation'))
                            ->password()
                            ->dehydrated(false)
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
                    ->label(__('aks.name'))
                    ->getStateUsing(fn(Store $record): string => $record->name(app()->getLocale()))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('aks.email'))
                    ->getStateUsing(fn(Store $record): string => $record->user?->email)
                    ->sortable(),
                ToggleColumn::make('family_store')
                    ->label(__('aks.family_store'))
                    ->sortable(),
                TextColumn::make('address')
                    ->label(__('aks.address'))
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
            'index' => ListStores::route('/'),
            'create' => CreateStore::route('/create'),
            'edit' => EditStore::route('/{record}/edit'),
        ];
    }
}

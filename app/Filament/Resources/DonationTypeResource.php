<?php

namespace App\Filament\Resources;

use App\Enums\DonationTypeEnum;
use App\Filament\Resources\DonationTypeResource\Pages\CreateDonationType;
use App\Filament\Resources\DonationTypeResource\Pages\EditDonationType;
use App\Filament\Resources\DonationTypeResource\Pages\ListDonationTypes;
use App\Models\DonationType;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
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

class DonationTypeResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = DonationType::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Categories';

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'donation_type';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'donation_types';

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
        return __('aks.donation_type');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.donation_types');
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
                                Rule::unique('donation_types_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
                    TextInput::make('name_ar')
                        ->label(__('aks.name_ar'))
                        ->rule(function ($record) {
                            $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                            return [
                                'required',
                                'max:255',
                                Rule::unique('donation_types_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                            ];
                        }),
                    Select::make('type')
                        ->label(__('aks.type'))
                        ->options([
                            DonationTypeEnum::DONATION->value => __('aks.donation'),
                            DonationTypeEnum::SUBSCRIPTION->value => __('aks.subscription'),
                        ])
                        ->required()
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
                TextColumn::make('name')
                    ->label(__('aks.name_en'))
                    ->getStateUsing(fn(DonationType $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(DonationType $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('aks.type'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        DonationTypeEnum::DONATION->value => 'success',
                        DonationTypeEnum::SUBSCRIPTION->value => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        DonationTypeEnum::DONATION->value => __('aks.donation'),
                        DonationTypeEnum::SUBSCRIPTION->value => __('aks.subscription'),
                        default => $state,
                    })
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
            'index' => ListDonationTypes::route('/'),
            'create' => CreateDonationType::route('/create'),
            'edit' => EditDonationType::route('/{record}/edit'),
        ];
    }
}


<?php

namespace App\Filament\Resources;

use App\Enums\RelationTypes;
use App\Enums\Status;
use App\Filament\Resources\DeathCaseResource\Pages\CreateDeathCase;
use App\Filament\Resources\DeathCaseResource\Pages\EditDeathCase;
use App\Filament\Resources\DeathCaseResource\Pages\ListDeathCases;
use App\Models\Branch;
use App\Models\DeathCase;
use App\Models\Member;
use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Collection;

class DeathCaseResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = DeathCase::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-flag';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Member Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.member_management');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'death_case';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'death_cases';

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 5;
    }

    /**
     * @return string|null
     */
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', Status::PENDING->value)->count() ?: null;
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.death_case');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.death_cases');
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.death_case_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('aks.name'))
                            ->rules(['required', 'max:255', 'string', 'regex:/^[\p{L}\s]+$/u'])
                            ->columnSpan(6),
                        DatePicker::make('death_date')
                            ->label(__('aks.death_date'))
                            ->rules(['required', 'before_or_equal:today'])
                            ->columnSpan(6),
                        Select::make('relation')
                            ->label(__('aks.relation'))
                            ->rules(['required', 'max:255'])
                            ->options([
                                RelationTypes::SON->value => RelationTypes::SON->toLabel(app()->getLocale()),
                                RelationTypes::DAUGHTER->value => RelationTypes::DAUGHTER->toLabel(app()->getLocale()),
                                RelationTypes::BROTHER->value => RelationTypes::BROTHER->toLabel(app()->getLocale()),
                                RelationTypes::SISTER->value => RelationTypes::SISTER->toLabel(app()->getLocale()),
                                RelationTypes::SON_OF_BROTHER->value => RelationTypes::SON_OF_BROTHER->toLabel(app()->getLocale()),
                                RelationTypes::SON_OF_SISTER->value => RelationTypes::SON_OF_SISTER->toLabel(app()->getLocale()),
                                RelationTypes::DAUGHTER_OF_BROTHER->value => RelationTypes::DAUGHTER_OF_BROTHER->toLabel(app()->getLocale()),
                                RelationTypes::DAUGHTER_OF_SISTER->value => RelationTypes::DAUGHTER_OF_SISTER->toLabel(app()->getLocale()),
                                RelationTypes::GRANDSON->value => RelationTypes::GRANDSON->toLabel(app()->getLocale()),
                                RelationTypes::GRAND_DAUGHTER->value => RelationTypes::GRAND_DAUGHTER->toLabel(app()->getLocale()),
                            ])
                            ->columnSpan(6),
                        Select::make('status')
                            ->label(__('aks.status'))
                            ->options([
                                Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                                Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                                Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                            ])
                            ->default(Status::PENDING->value)
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        Select::make('member_id')
                            ->label(__('aks.member'))
                            ->relationship('member', 'name')
                            ->rules(['required', 'max:255'])
                            ->preload()
                            ->columnSpan(6),
                        Select::make('branch_id')
                            ->label(__('aks.branch'))
                            ->options(function () {
                                $branches = [];
                                Branch::all()->each(function ($item) use (&$branches) {
                                    $branches[$item->id] = $item->name;
                                });
                                return $branches;
                            })
                            ->preload()
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.burial_location'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('burial_location')
                            ->label(__('aks.burial_location'))
                            ->rules(['max:255'])
                            ->disabled(fn($record) => $record)
                            ->columnSpan(12),
                        Map::make('location')
                            ->label(__('aks.location'))
                            ->columnSpanFull()
                            ->defaultLocation('25.2048', '55.270') // Default to Dubai, UAE
                            ->draggable()
                            ->showFullscreenControl()
                            ->showMarker()
                            ->showZoomControl()
                            ->reactive()
                            ->clickable(true)
                            ->afterStateHydrated(function ($state, $record, Set $set): void {
                                $set('location', ['lat' => $record?->burial_location_latitude, 'lng' => $record?->burial_location_longitude]);
                            })
                            ->afterStateUpdated(function ($state, Set $set): void {
                                if ($state && is_array($state) && isset($state['lat']) && isset($state['lng'])) {
                                    $set('burial_location_latitude', $state['lat']);
                                    $set('burial_location_longitude', $state['lng']);
                                }
                            }),
                        TextInput::make('burial_location_latitude')
                            ->label(__('aks.latitude'))
                            ->hiddenLabel()
                            ->columnSpan(6)
                            ->reactive(),
                        TextInput::make('burial_location_longitude')
                            ->label(__('aks.longitude'))
                            ->hiddenLabel()
                            ->columnSpan(6)
                            ->reactive(),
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
                    ->searchable()
                    ->sortable(),
                TextColumn::make('death_date')
                    ->label(__('aks.death_date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('relation')
                    ->label(__('aks.relation'))
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        (string)RelationTypes::SON->value => RelationTypes::SON->toLabel(app()->getLocale()),
                        (string)RelationTypes::DAUGHTER->value => RelationTypes::DAUGHTER->toLabel(app()->getLocale()),
                        (string)RelationTypes::BROTHER->value => RelationTypes::BROTHER->toLabel(app()->getLocale()),
                        (string)RelationTypes::SISTER->value => RelationTypes::SISTER->toLabel(app()->getLocale()),
                        (string)RelationTypes::SON_OF_BROTHER->value => RelationTypes::SON_OF_BROTHER->toLabel(app()->getLocale()),
                        (string)RelationTypes::SON_OF_SISTER->value => RelationTypes::SON_OF_SISTER->toLabel(app()->getLocale()),
                        (string)RelationTypes::DAUGHTER_OF_BROTHER->value => RelationTypes::DAUGHTER_OF_BROTHER->toLabel(app()->getLocale()),
                        (string)RelationTypes::DAUGHTER_OF_SISTER->value => RelationTypes::DAUGHTER_OF_SISTER->toLabel(app()->getLocale()),
                        (string)RelationTypes::GRANDSON->value => RelationTypes::GRANDSON->toLabel(app()->getLocale()),
                        (string)RelationTypes::GRAND_DAUGHTER->value => RelationTypes::GRAND_DAUGHTER->toLabel(app()->getLocale()),
                        default => $state,
                    }),
                ToggleColumn::make('status')
                    ->label(__('aks.status'))
                    ->getStateUsing(fn($record) => !in_array(Status::tryFrom($record->status)->value, [Status::PENDING->value, Status::REJECTED->value]))
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-m-check-circle')
                    ->offIcon('heroicon-m-x-circle')
                    ->beforeStateUpdated(function ($record, $state) {
                        // Only toggle between accepted (1) and rejected (0)
                        return $state ? Status::ACCEPTED->value : Status::REJECTED->value;
                    })
                    ->afterStateUpdated(function ($record, $state) {
                        if (in_array($state, [Status::ACCEPTED->value, Status::REJECTED->value])) {
                            $record->update(['status' => $state]);
                        }
                    }),
                TextColumn::make('member.name')
                    ->label(__('aks.member')),
                TextColumn::make('branch')
                    ->label(__('aks.branch'))
                    ->getStateUsing(fn($record) => $record->branch?->name ?: '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('burial_location')
                    ->label(__('aks.burial_location'))
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('changeStatus')
                        ->label(__('aks.change_status'))
                        ->icon('heroicon-o-check-circle')
                        ->form([
                            Select::make('status')
                                ->label(__('aks.status'))
                                ->options([
                                    Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                                    Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                                    Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                                ])
                                ->rules(['required', 'max:255']),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each(function ($record) use ($data): void {
                                $record->update(['status' => $data['status']]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListDeathCases::route('/'),
            'create' => CreateDeathCase::route('/create'),
            'edit' => EditDeathCase::route('/{record}/edit'),
        ];
    }
}

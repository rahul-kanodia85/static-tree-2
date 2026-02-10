<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Enums\HouseStatus;
use App\Enums\SocialStatus;
use App\Enums\Status;
use App\Filament\Resources\AidResource\Pages\ListAids;
use App\Filament\Resources\AidResource\Pages\ViewAid;
use App\Models\Aid;
use App\Models\Category;
use App\Models\City;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Illuminate\Support\Collection;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AidResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Aid::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-heart';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Aid Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.aid_management');
    }

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'aid';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'aids';

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 1;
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
        return __('aks.aid');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.aids');
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('aks.basic_information'))
                ->columns(3)
                ->schema([
                    TextInput::make('name')
                        ->label(__('aks.name'))
                        ->disabled(),
                    TextInput::make('phone')
                        ->label(__('aks.phone'))
                        ->disabled(),
                    TextInput::make('national_id')
                        ->label(__('aks.national_id'))
                        ->disabled(),
                    TextInput::make('age')
                        ->label(__('aks.age'))
                        ->disabled(),
                    Select::make('member_id')
                        ->relationship('member', 'name')
                        ->label(__('aks.member'))
                        ->disabled(),
                    Select::make('city_id')
                        ->options(function () {
                            $cities = [];
                            City::all()
                                ->each(function ($item) use (&$cities) {
                                    $cities[$item->id] = $item->name;
                                });
                            return $cities;
                        })
                        ->label(__('aks.city'))
                        ->disabled(),
                    Select::make('category_id')
                        ->options(function () {
                            $categories = [];
                            Category::where('type', CategoryTypes::AID->value)
                                ->get()
                                ->each(function ($item) use (&$categories) {
                                    $categories[$item->id] = $item->name;
                                });
                            return $categories;
                        })
                        ->label(__('aks.aid_type'))
                        ->disabled(),
                ]),
            Section::make(__('aks.attachments'))
                ->columns(12)
                ->schema([
                    FileUpload::make('attachments')
                        ->label(__('aks.attachments'))
                        ->multiple()
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/gif', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                        ->directory('media/images')
                        ->columnSpanFull(),
                ]),
            Section::make(__('aks.housing_information'))
                ->columns(3)
                ->schema([
                    Select::make('house_status')
                        ->options([
                            HouseStatus::RENT->value => HouseStatus::RENT->toLabel(app()->getLocale()),
                            HouseStatus::OWN->value => HouseStatus::OWN->toLabel(app()->getLocale()),
                        ])
                        ->label(__('aks.house_status'))
                        ->disabled(),
                    TextInput::make('rent_value')
                        ->label(__('aks.rent_value'))
                        ->visible(fn($record) => $record->house_status == HouseStatus::RENT->value)
                        ->disabled(),
                ]),

            Section::make(__('aks.family_information'))
                ->columns(3)
                ->schema([
                    Select::make('social_status')
                        ->options([
                            SocialStatus::MARRIED->value => SocialStatus::MARRIED->toLabel(app()->getLocale()),
                            SocialStatus::SINGLE->value => SocialStatus::SINGLE->toLabel(app()->getLocale()),
                        ])
                        ->label(__('aks.social_status'))
                        ->disabled(),
                    TextInput::make('num_boys')
                        ->label(__('aks.number_of_boys'))
                        ->disabled(),
                    TextInput::make('num_girls')
                        ->label(__('aks.number_of_girls'))
                        ->disabled(),
                    ToggleButtons::make('is_father_live')
                        ->label(__('aks.is_father_alive'))
                        ->boolean()
                        ->inline()
                        ->disabled(),
                    ToggleButtons::make('is_mother_live')
                        ->label(__('aks.is_mother_alive'))
                        ->boolean()
                        ->inline()
                        ->disabled(),
                ]),

            Section::make(__('aks.employment_and_insurance'))
                ->columns(3)
                ->schema([
                    ToggleButtons::make('is_employee')
                        ->label(__('aks.is_employed'))
                        ->boolean()
                        ->inline()
                        ->disabled(),
                    ToggleButtons::make('has_insurance')
                        ->label(__('aks.has_insurance'))
                        ->boolean()
                        ->inline()
                        ->disabled(),
                    TextInput::make('insurance_value')
                        ->label(__('aks.insurance_value'))
                        ->visible(fn($record) => $record->has_insurance)
                        ->disabled(),
                    ToggleButtons::make('has_citizen_account')
                        ->label(__('aks.has_citizen_account'))
                        ->boolean()
                        ->inline()
                        ->disabled(),
                    TextInput::make('citizen_account_value')
                        ->label(__('aks.citizen_account_value'))
                        ->visible(fn($record) => $record->has_citizen_account)
                        ->disabled(),
                ]),
            Section::make(__('aks.reason_and_status'))
                ->columns(2)
                ->schema([
                    Textarea::make('reason')
                        ->label(__('aks.reason'))
                        ->disabled()
                        ->columns(6),
                    Select::make('status')
                        ->options([
                            Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                            Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                            Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                        ])
                        ->label(__('aks.status'))
                        ->columns(6)
                        ->disabled(),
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
                TextColumn::make('member.name')
                    ->label(__('aks.member_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('aidType')
                    ->getStateUsing(fn(Aid $record): string => $record->aidType->name)
                    ->label(__('aks.aid_type'))
                    ->sortable(),
                TextColumn::make('city')
                    ->getStateUsing(fn(Aid $record): string => $record->city->name)
                    ->label(__('aks.city'))
                    ->sortable(),
                ToggleColumn::make('status')
                    ->label(__('aks.status'))
                    ->getStateUsing(fn($record) => $record->status == Status::ACCEPTED->value)
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-m-check-circle')
                    ->offIcon('heroicon-m-x-circle')
                    ->beforeStateUpdated(function ($record, $state) {
                        return $state ? Status::ACCEPTED->value : Status::REJECTED->value;
                    })
                    ->afterStateUpdated(function ($record, $state) {
                        if (in_array($state, [Status::ACCEPTED->value, Status::REJECTED->value])) {
                            $record->update(['status' => $state]);
                        }
                    }),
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
            ->filters([
                SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options(function () {
                        return [
                            Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                            Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                            Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                        ];
                    }),
            ])
            ->actions([
                ViewAction::make(),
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
                                ->required(),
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
            'index' => ListAids::route('/'),
            'view' => ViewAid::route('/{record}'),
        ];
    }
}

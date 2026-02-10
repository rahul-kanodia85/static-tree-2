<?php

namespace App\Filament\Resources;

use App\Enums\MaritalStatus;
use App\Enums\MemberGender;
use App\Enums\Status;
use App\Filament\Resources\WifeResource\Pages\CreateWife;
use App\Filament\Resources\WifeResource\Pages\EditWife;
use App\Filament\Resources\WifeResource\Pages\ListWives;
use App\Models\Member;
use App\Models\Wife;
use Filament\Forms\Components\DatePicker;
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
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class WifeResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Wife::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-heart';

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
    protected static ?string $modelLabel = 'wife';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'wives';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.wife');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.wives');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 7;
    }

    /**
     * @return string|null
     */
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', Status::PENDING->value)->count() ?: null;
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.wife_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('full_name')
                            ->label(__('aks.full_name'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        TextInput::make('family_name')
                            ->label(__('aks.family_name'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        Select::make('member_id')
                            ->label(__('aks.husband'))
                            ->relationship('husband', 'name')
                            ->searchable()
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        Select::make('wife_member_id')
                            ->label(__('aks.wife_member'))
                            ->relationship('member', 'name')
                            ->searchable()
                            ->columnSpan(6),
                        Select::make('status')
                            ->label(__('aks.status'))
                            ->options([
                                Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                                Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                                Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                            ])
                            ->rules(['required', 'max:255'])
                            ->default(Status::PENDING->value)
                            ->columnSpan(6),
                        Select::make('marital_status')
                            ->label(__('aks.marital_status_text'))
                            ->options([
                                MaritalStatus::SINGLE->value => MaritalStatus::SINGLE->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                                MaritalStatus::MARRIED->value => MaritalStatus::MARRIED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                                MaritalStatus::DIVORCED->value => MaritalStatus::DIVORCED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                                MaritalStatus::WIDOW->value => MaritalStatus::WIDOW->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                                MaritalStatus::DEAD->value => MaritalStatus::DEAD->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                            ])
                            ->rules(['required', 'max:255'])
                            ->default(MaritalStatus::MARRIED->value)
                            ->columnSpan(6),
                        DatePicker::make('marriage_date')
                            ->label(__('aks.marriage_date'))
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
                TextColumn::make('full_name')
                    ->getStateUsing(fn(Wife $record) => $record->member?->name ?: $record->full_name ?: '-')
                    ->label(__('aks.full_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('family_name')
                    ->label(__('aks.family_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('husband.name')
                    ->label(__('aks.husband'))
                    ->searchable()
                    ->sortable(),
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
                TextColumn::make('marital_status')
                    ->label(__('aks.marital_status_text'))
                    ->badge()
                    ->getStateUsing(fn($record) => match ($record->marital_status) {
                        MaritalStatus::SINGLE->value => MaritalStatus::SINGLE->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::MARRIED->value => MaritalStatus::MARRIED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::DIVORCED->value => MaritalStatus::DIVORCED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::WIDOW->value => MaritalStatus::WIDOW->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::DEAD->value => MaritalStatus::DEAD->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        default => 'Unknown'
                    })
                    ->colors([
                        'primary' => fn($state) => $state === MaritalStatus::SINGLE->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        'success' => fn($state) => $state === MaritalStatus::MARRIED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        'danger' => fn($state) => $state === MaritalStatus::DIVORCED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        'gray' => fn($state) => $state === MaritalStatus::WIDOW->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        'warning' => fn($state) => $state === MaritalStatus::DEAD->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                    ]),
                TextColumn::make('marriage_date')
                    ->label(__('aks.marriage_date'))
                    ->date()
                    ->sortable()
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
            ->filters([
                SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
                SelectFilter::make('marital_status')
                    ->label(__('aks.marital_status_text'))
                    ->options([
                        MaritalStatus::SINGLE->value => MaritalStatus::SINGLE->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::MARRIED->value => MaritalStatus::MARRIED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::DIVORCED->value => MaritalStatus::DIVORCED->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::WIDOW->value => MaritalStatus::WIDOW->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                        MaritalStatus::DEAD->value => MaritalStatus::DEAD->toLabel(MemberGender::FEMALE->value, app()->getLocale()),
                    ]),
                SelectFilter::make('husband')
                    ->label(__('aks.husband'))
                    ->relationship('husband', 'name')
                    ->searchable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    \Filament\Tables\Actions\BulkAction::make('changeStatus')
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
            'index' => ListWives::route('/'),
            'create' => CreateWife::route('/create'),
            'edit' => EditWife::route('/{record}/edit'),
        ];
    }
}

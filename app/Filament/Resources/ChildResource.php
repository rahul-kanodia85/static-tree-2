<?php

namespace App\Filament\Resources;

use App\Enums\MaritalStatus;
use App\Enums\MemberGender;
use App\Enums\Status;
use App\Filament\Resources\ChildResource\Pages\CreateChild;
use App\Filament\Resources\ChildResource\Pages\EditChild;
use App\Filament\Resources\ChildResource\Pages\ListChildren;
use App\Models\Child;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class ChildResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Child::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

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
    protected static ?string $modelLabel = 'child';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'children';

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 5;
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.child');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.children');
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
                Section::make(__('aks.child_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('aks.name'))
                            ->rules(['required', 'max:255', 'string', 'regex:/^[\p{L}\s]+$/u'])
                            ->columnSpan(6),
                        DatePicker::make('birth_date')
                            ->label(__('aks.birth_date'))
                            ->rules(['required', 'before_or_equal:today'])
                            ->columnSpan(6),
                        Select::make('gender')
                            ->label(__('aks.gender'))
                            ->options([
                                MemberGender::MALE->value => MemberGender::MALE->toLabel(app()->getLocale()),
                                MemberGender::FEMALE->value => MemberGender::FEMALE->toLabel(app()->getLocale()),
                            ])
                            ->rules(['required', 'max:255'])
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
                            ->label(__('aks.parent'))
                            ->relationship('member', 'name')
                            ->rules(['required', 'max:255'])
                            ->preload()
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
                    ->searchable()
                    ->sortable(),
                TextColumn::make('birth_date')
                    ->label(__('aks.birth_date'))
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->label(__('aks.gender'))
                    ->getStateUsing(fn($record) => MemberGender::tryFrom($record->gender)?->toLabel(app()->getLocale()))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        MemberGender::MALE->toLabel(app()->getLocale()) => 'primary',
                        MemberGender::FEMALE->toLabel(app()->getLocale()) => 'danger',
                        default => 'gray',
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
                TextColumn::make('marital_status')
                    ->label(__('aks.marital_status_text'))
                    ->badge()
                    ->getStateUsing(fn($record) => match ($record->marital_status) {
                        MaritalStatus::SINGLE->value => MaritalStatus::SINGLE->toLabel($record->gender, app()->getLocale()),
                        MaritalStatus::MARRIED->value => MaritalStatus::MARRIED->toLabel($record->gender, app()->getLocale()),
                        MaritalStatus::DIVORCED->value => MaritalStatus::DIVORCED->toLabel($record->gender, app()->getLocale()),
                        MaritalStatus::WIDOW->value => MaritalStatus::WIDOW->toLabel($record->gender, app()->getLocale()),
                        MaritalStatus::DEAD->value => MaritalStatus::DEAD->toLabel($record->gender, app()->getLocale()),
                        default => 'Unknown'
                    })
                    ->colors([
                        'primary' => fn($state, $record) => $state === MaritalStatus::SINGLE->toLabel($record->gender, app()->getLocale()),
                        'success' => fn($state, $record) => $state === MaritalStatus::MARRIED->toLabel($record->gender, app()->getLocale()),
                        'danger' => fn($state, $record) => $state === MaritalStatus::DIVORCED->toLabel($record->gender, app()->getLocale()),
                        'gray' => fn($state, $record) => $state === MaritalStatus::WIDOW->toLabel($record->gender, app()->getLocale()),
                        'warning' => fn($state, $record) => $state === MaritalStatus::DEAD->toLabel($record->gender, app()->getLocale()),
                    ]),
                TextColumn::make('member.name')
                    ->label(__('aks.parent')),
                TextColumn::make('partner_name')
                    ->label(__('aks.partner'))
                    ->getStateUsing(function ($record) {
                        if ($record->gender == MemberGender::MALE->value) {
                            // If male, show wife's name
                            return $record->wife?->member?->name ?? $record->wife?->full_name ?? '-';
                        } else {
                            // If female, show husband's name
                            return $record->husband?->member?->name ?? '-';
                        }
                    }),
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
                SelectFilter::make('gender')
                    ->label(__('aks.gender'))
                    ->options([
                        MemberGender::MALE->value => MemberGender::MALE->toLabel(app()->getLocale()),
                        MemberGender::FEMALE->value => MemberGender::FEMALE->toLabel(app()->getLocale()),
                    ]),
                SelectFilter::make('member')
                    ->label(__('aks.parent'))
                    ->relationship('member', 'name'),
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
            'index' => ListChildren::route('/'),
            'create' => CreateChild::route('/create'),
            'edit' => EditChild::route('/{record}/edit'),
        ];
    }
}

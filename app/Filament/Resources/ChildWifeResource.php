<?php

namespace App\Filament\Resources;

use App\Enums\MemberGender;
use App\Enums\Status;
use App\Filament\Resources\ChildWifeResource\Pages\ListChildWives;
use App\Models\Child;
use App\Models\ChildWife;
use App\Models\Member;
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

class ChildWifeResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = ChildWife::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-user';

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
    protected static ?string $modelLabel = 'child_wife';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'child_wives';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.child_wife');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.child_wives');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 9;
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
                Section::make(__('aks.child_wife_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('aks.name'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        Select::make('member_id')
                            ->label(__('aks.member'))
                            ->relationship('member', 'name')
                            ->searchable()
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        Select::make('wife_member_id')
                            ->label(__('aks.wife'))
                            ->options(function () {
                                return Member::where('gender', MemberGender::FEMALE->value)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->columnSpan(6),
                        Select::make('child_id')
                            ->label(__('aks.child'))
                            ->options(function () {
                                return Child::where('gender', MemberGender::MALE->value)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->rules(['required', 'max:255'])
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
                    ->getStateUsing(fn($record) => $record->wife_member_id ? Member::find($record->wife_member_id)?->name : $record->name)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('child.name')
                    ->label(__('aks.child'))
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
                SelectFilter::make('member')
                    ->label(__('aks.member'))
                    ->relationship('member', 'name')
                    ->searchable(),
                SelectFilter::make('child')
                    ->label(__('aks.child'))
                    ->relationship('child', 'name')
                    ->searchable(),
            ])
            ->actions([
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
            'index' => ListChildWives::route('/')
        ];
    }
}

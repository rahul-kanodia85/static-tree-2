<?php

namespace App\Filament\Resources;

use App\Enums\MemberGender;
use App\Enums\MemberStatuses;
use App\Enums\Status;
use App\Filament\Resources\MemberResource\Pages;
use App\Models\Branch;
use App\Models\City;
use App\Models\FamilyPosition;
use App\Models\Member;
use App\Models\SocialMedia;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Member Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.member_management');
    }

    protected static ?string $modelLabel = 'member';

    protected static ?string $pluralModelLabel = 'members';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.member');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.members');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.basic_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('aks.name'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('email')
                            ->label(__('aks.email'))
                            ->rules(['required', 'email', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('phone')
                            ->label(__('aks.phone'))
                            ->tel()
                            ->rules(['required', 'max:255', 'regex:/^0?5\d{8}$/'])
                            ->columnSpan(6),
                        Select::make('country_code')
                            ->label(__('aks.country_code'))
                            ->options([
                                '+966' => '+966',
                            ])
                            ->default('+966')
                            ->columnSpan(6),
                        TextInput::make('ID_number')
                            ->label(__('aks.id_number'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        TextInput::make('mother_name')
                            ->label(__('aks.mother_name'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        TextInput::make('job')
                            ->label(__('aks.job'))
                            ->rules(['max:255'])
                            ->columnSpan(6),
                        Forms\Components\DatePicker::make('birth_date')
                            ->label(__('aks.birth_date'))
                            ->columnSpan(6),
                        Select::make('gender')
                            ->label(__('aks.gender'))
                            ->options([
                                MemberGender::MALE->value => MemberGender::MALE->toLabel(app()->getLocale()),
                                MemberGender::FEMALE->value => MemberGender::FEMALE->toLabel(app()->getLocale()),
                            ])
                            ->rules(['required'])
                            ->columnSpan(6),
                        Select::make('status')
                            ->label(__('aks.status'))
                            ->options([
                                MemberStatuses::PENDING->value => MemberStatuses::PENDING->toLabel(app()->getLocale()),
                                MemberStatuses::ACCEPTED->value => MemberStatuses::ACCEPTED->toLabel(app()->getLocale()),
                                MemberStatuses::REJECTED->value => MemberStatuses::REJECTED->toLabel(app()->getLocale()),
                            ])
                            ->rules(['required'])
                            ->columnSpan(6),
                        Select::make('branch_id')
                            ->label(__('aks.branch'))
                            ->searchable()
                            ->rules(['required'])
                            ->options(function () {
                                $branches = [];
                                Branch::all()->each(function ($item) use (&$branches) {
                                    $branches[$item->id] = $item->name;
                                });
                                return $branches;
                            })
                            ->columnSpan(6),
                        Select::make('city_id')
                            ->label(__('aks.city'))
                            ->rules(['required'])
                            ->searchable()
                            ->options(function () {
                                $cities = [];
                                City::all()->each(function ($item) use (&$cities) {
                                    $cities[$item->id] = $item->name;
                                });
                                return $cities;
                            })
                            ->columnSpan(6),
                        Select::make('family_position_id')
                            ->label(__('aks.family_position'))
                            ->searchable()
                            ->options(function () {
                                $positions = [];
                                FamilyPosition::all()->each(function ($item) use (&$positions) {
                                    $positions[$item->id] = $item->name;
                                });
                                return $positions;
                            })
                            ->columnSpan(6),
                        TextInput::make('linked_in_profile')
                            ->label(__('aks.linkedin'))
                            ->rules(['url', 'max:255'])
                            ->columnSpan(6),
                        Textarea::make('about')
                            ->label(__('aks.about'))
                            ->rules(['max:65535'])
                            ->columnSpan(12),
                        FileUpload::make('avatar')
                            ->label(__('aks.avatar'))
                            ->image()
                            ->directory('members/avatars')
                            ->rules(['image', 'max:2048'])
                            ->columnSpan(12),
                        ToggleButtons::make('is_notables')
                            ->label(__('aks.is_notable'))
                            ->boolean()
                            ->inline()
                            ->default(false)
                            ->columnSpan(6),
                        ToggleButtons::make('hide_phone')
                            ->label(__('aks.hide_phone_number'))
                            ->boolean()
                            ->inline()
                            ->default(false)
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.courses'))
                    ->schema([
                        Repeater::make('courses')
                            ->label(__('aks.courses'))
                            ->relationship()
                            ->schema([
                                FileUpload::make('image')
                                    ->label(__('aks.image'))
                                    ->image()
                                    ->directory('courses/images')
                                    ->rules(['required', 'image', 'max:2048'])
                            ])
                            ->columnSpanFull()
                    ]),
                Section::make(__('aks.social_media_links'))
                    ->schema([
                        Repeater::make('socialMedia')
                            ->label(__('aks.social_media_links'))
                            ->schema([
                                Select::make('social_media_id')
                                    ->label(__('aks.platform'))
                                    ->options(function () {
                                        $platforms = [];
                                        SocialMedia::all()->each(function ($item) use (&$platforms) {
                                            $platforms[$item->id] = $item->title(app()->getLocale());
                                        });
                                        return $platforms;
                                    })
                                    ->rules(['required'])
                                    ->columnSpan(6),
                                TextInput::make('link_value')
                                    ->label(__('aks.username'))
                                    ->rules(['required', 'max:255'])
                                    ->columnSpan(6),
                                Select::make('status')
                                    ->label(__('aks.status'))
                                    ->options([
                                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                                    ])
                                    ->default(Status::ACCEPTED->value)
                                    ->rules(['required'])
                                    ->columnSpan(6),
                            ])
                            ->columns(12)
                            ->columnSpanFull()
                    ]),
                Section::make(__('aks.password'))
                    ->schema([
                        TextInput::make('password')
                            ->label(__('aks.password'))
                            ->password()
                            ->dehydrated(fn($state) => filled($state))
                            ->rules(fn(string $context): array => $context === 'create' ? ['required', 'confirmed'] : ['confirmed']),
                        TextInput::make('password_confirmation')
                            ->label(__('aks.password_confirmation'))
                            ->password()
                            ->dehydrated(false)
                            ->rules(fn(string $context): array => $context === 'create' ? ['required'] : []),
                    ])
                    ->columns(2)
                    ->visible(fn(string $context): bool => $context === 'create'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label(__('aks.avatar'))
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('aks.email'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label(__('aks.phone'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('ID_number')
                    ->label(__('aks.id_number'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('job')
                    ->label(__('aks.job'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('branch')
                    ->label(__('aks.branch'))
                    ->getStateUsing(fn($record) => $record->branch?->name ?: '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('city')
                    ->label(__('aks.city'))
                    ->getStateUsing(fn($record) => $record->city?->name ?: '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('position')
                    ->label(__('aks.family_position'))
                    ->getStateUsing(fn($record) => $record->position?->name ?: '-')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('gender')
                    ->label(__('aks.gender'))
                    ->getStateUsing(fn($record) => $record->gender->toLabel(app()->getLocale()))
                    ->badge()
                    ->color('success')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ToggleColumn::make('status')
                    ->label(__('aks.status'))
                    ->getStateUsing(fn($record) => !in_array($record->status->value, [MemberStatuses::PENDING->value, MemberStatuses::REJECTED->value]))
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-m-check-circle')
                    ->offIcon('heroicon-m-x-circle')
                    ->beforeStateUpdated(function ($record, $state) {
                        // Only toggle between accepted (1) and rejected (0)
                        return $state ? MemberStatuses::ACCEPTED->value : MemberStatuses::REJECTED->value;
                    })
                    ->afterStateUpdated(function ($record, $state) {
                        if (in_array($state, [MemberStatuses::ACCEPTED->value, MemberStatuses::REJECTED->value])) {
                            $record->update(['status' => $state]);
                        }
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('aks.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('views_count')
                    ->label(__('aks.views'))
                    ->getStateUsing(function ($record) {
                        return \App\Models\MemberView::where('member_id', $record->id)->count();
                    })
                    ->sortable(false),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
                Tables\Filters\SelectFilter::make('gender')
                    ->label(__('aks.gender'))
                    ->options([
                        MemberGender::MALE->value => MemberGender::MALE->toLabel(app()->getLocale()),
                        MemberGender::FEMALE->value => MemberGender::FEMALE->toLabel(app()->getLocale()),
                    ]),
                Tables\Filters\SelectFilter::make('branch_id')
                    ->label(__('aks.branch'))
                    ->options(function () {
                        $branches = [];
                        Branch::all()->each(function ($item) use (&$branches) {
                            $branches[$item->id] = $item->name;
                        });
                        return $branches;
                    }),
                Tables\Filters\SelectFilter::make('city_id')
                    ->label(__('aks.city'))
                    ->options(function () {
                        $cities = [];
                        City::all()->each(function ($item) use (&$cities) {
                            $cities[$item->id] = $item->name;
                        });
                        return $cities;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('changeStatus')
                        ->label(__('aks.change_status'))
                        ->icon('heroicon-o-check-circle')
                        ->form([
                            Select::make('status')
                                ->label(__('aks.status'))
                                ->options([
                                    MemberStatuses::PENDING->value => MemberStatuses::PENDING->toLabel(app()->getLocale()),
                                    MemberStatuses::ACCEPTED->value => MemberStatuses::ACCEPTED->toLabel(app()->getLocale()),
                                    MemberStatuses::REJECTED->value => MemberStatuses::REJECTED->toLabel(app()->getLocale()),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }
}

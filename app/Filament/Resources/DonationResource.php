<?php

namespace App\Filament\Resources;

use App\Enums\DonationTypeEnum;
use App\Filament\Resources\DonationResource\Pages\ListDonations;
use App\Filament\Resources\DonationResource\Pages\ViewDonation;
use App\Models\Donation;
use App\Models\DonationType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DonationResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Donation::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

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
    protected static ?string $modelLabel = 'donation';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'donations';

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    /**
     * @return bool
     */
    public static function shouldRegisterNavigation(): bool
    {
        return config('features.donation-store-feature', false);
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.donation');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.donations');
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
                    Select::make('member_id')
                        ->relationship('member', 'name')
                        ->label(__('aks.member'))
                        ->disabled(),
                    Select::make('donation_type_id')
                        ->options(function () {
                            $donationTypes = [];
                            DonationType::all()
                                ->each(function ($item) use (&$donationTypes) {
                                    $donationTypes[$item->id] = $item->name;
                                });
                            return $donationTypes;
                        })
                        ->label(__('aks.donation_type'))
                        ->disabled(),
                    Select::make('type')
                        ->options([
                            DonationTypeEnum::DONATION->value => __('aks.donation'),
                            DonationTypeEnum::SUBSCRIPTION->value => __('aks.subscription'),
                        ])
                        ->label(__('aks.type'))
                        ->disabled(),
                    TextInput::make('number_of_shares')
                        ->label(__('aks.number_of_shares'))
                        ->visible(fn($record) => !is_null($record?->number_of_shares))
                        ->disabled(),
                    TextInput::make('number_of_months')
                        ->label(__('aks.number_of_months'))
                        ->visible(fn($record) => !is_null($record?->number_of_months))
                        ->disabled(),
                    TextInput::make('fixed_amount')
                        ->label(__('aks.fixed_amount'))
                        ->visible(fn($record) => !is_null($record?->fixed_amount))
                        ->disabled(),
                    TextInput::make('total_amount')
                        ->label(__('aks.total_amount'))
                        ->disabled(),
                ]),
            Section::make(__('aks.notes'))
                ->columns(1)
                ->schema([
                    Textarea::make('notes')
                        ->label(__('aks.notes'))
                        ->disabled()
                        ->columnSpanFull(),
                ]),
            Section::make(__('aks.subscribers'))
                ->columns(3)
                ->visible(fn($record) => $record && $record->type === DonationTypeEnum::SUBSCRIPTION->value)
                ->schema([
                    Repeater::make('subscribers')
                        ->label(__('aks.subscribers'))
                        ->relationship('subscribers')
                        ->schema([
                            TextInput::make('name')
                                ->label(__('aks.name'))
                                ->disabled(),
                            TextInput::make('phone')
                                ->label(__('aks.phone'))
                                ->disabled(),
                            Select::make('city_id')
                                ->options(function () {
                                    $cities = [];
                                    \App\Models\City::all()
                                        ->each(function ($item) use (&$cities) {
                                            $cities[$item->id] = $item->name;
                                        });
                                    return $cities;
                                })
                                ->label(__('aks.city'))
                                ->disabled(),
                            Select::make('branch_id')
                                ->options(function () {
                                    $branches = [];
                                    \App\Models\Branch::all()
                                        ->each(function ($item) use (&$branches) {
                                            $branches[$item->id] = $item->name;
                                        });
                                    return $branches;
                                })
                                ->label(__('aks.branch'))
                                ->disabled(),
                        ])
                        ->columns(2)
                        ->disabled()
                        ->columnSpanFull(),
                ]),
            Section::make(__('aks.payment_receipt'))
                ->columns(1)
                ->schema([
                    FileUpload::make('payment_receipt')
                        ->label(__('aks.attach_payment_receipt_image'))
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'])
                        ->maxSize(5120) // 5MB
                        ->directory('donations/payment_receipts')
                        ->disabled()
                        ->downloadable()
                        ->openable()
                        ->previewable()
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
                TextColumn::make('member.name')
                    ->label(__('aks.member_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('donationType.name')
                    ->label(__('aks.donation_type'))
                    ->getStateUsing(fn(Donation $record): string => $record->donationType->name)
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
                TextColumn::make('number_of_shares')
                    ->label(__('aks.number_of_shares'))
                    ->getStateUsing(fn(Donation $record): string => $record->number_of_shares ? (string) $record->number_of_shares : '-')
                    ->sortable(),
                TextColumn::make('number_of_months')
                    ->label(__('aks.number_of_months'))
                    ->getStateUsing(fn(Donation $record): string => $record->number_of_months ? (string) $record->number_of_months : '-')
                    ->sortable(),
                TextColumn::make('fixed_amount')
                    ->label(__('aks.fixed_amount'))
                    ->money('SAR')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label(__('aks.total_amount'))
                    ->money('SAR')
                    ->sortable(),
                TextColumn::make('payment_receipt')
                    ->label(__('aks.payment_receipt'))
                    ->formatStateUsing(fn(Donation $record): ?string => $record->payment_receipt 
                        ? '<a href="' . Storage::disk('public')->url($record->payment_receipt) . '" target="_blank" class="text-primary-600 hover:text-primary-800">' . __('aks.view_receipt') . '</a>'
                        : '-'
                    )
                    ->html()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label(__('aks.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('aks.type'))
                    ->options([
                        DonationTypeEnum::DONATION->value => __('aks.donation'),
                        DonationTypeEnum::SUBSCRIPTION->value => __('aks.subscription'),
                    ]),
                SelectFilter::make('donation_type_id')
                    ->label(__('aks.donation_type'))
                    ->relationship('donationType', 'name')
                    ->searchable(),
            ])
            ->actions([
                ViewAction::make(),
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
            'index' => ListDonations::route('/'),
            'view' => ViewDonation::route('/{record}'),
        ];
    }
}


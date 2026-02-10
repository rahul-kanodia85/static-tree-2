<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages\CreateCoupon;
use App\Filament\Resources\CouponResource\Pages\EditCoupon;
use App\Filament\Resources\CouponResource\Pages\ListCoupons;
use App\Models\Coupon;
use App\Models\CouponCategory;
use App\Models\Member;
use App\Models\Store;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Coupon::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-ticket';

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
    protected static ?string $modelLabel = 'coupon';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'coupons';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.coupon');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.coupons');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 42; // After Store which is 41
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.coupon_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('title_en')
                            ->label(__('aks.title_en'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('title_ar')
                            ->label(__('aks.title_ar'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        Textarea::make('description_en')
                            ->label(__('aks.description_en'))
                            ->columnSpan(6),
                        Textarea::make('description_ar')
                            ->label(__('aks.description_ar'))
                            ->columnSpan(6),
                        Select::make('store_id')
                            ->label(__('aks.store'))
                            ->options(function () {
                                $stores = [];
                                Store::all()->each(function ($item) use (&$stores) {
                                    $stores[$item->id] = $item->name(app()->getLocale());
                                });
                                return $stores;
                            })
                            ->rules(['required'])
                            ->searchable()
                            ->columnSpan(6),
                        Select::make('coupon_category_id')
                            ->label(__('aks.coupon_category'))
                            ->options(function () {
                                $categories = [];
                                CouponCategory::all()->each(function ($item) use (&$categories) {
                                    $categories[$item->id] = $item->name(app()->getLocale());
                                });
                                return $categories;
                            })
                            ->rules(['required'])
                            ->searchable()
                            ->columnSpan(6),
                        TextInput::make('code')
                            ->label(__('aks.code'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('discount_percentage')
                            ->label(__('aks.discount_percentage'))
                            ->rules(['required', 'numeric', 'min:0', 'max:100'])
                            ->columnSpan(6),
                        DateTimePicker::make('start_date')
                            ->label(__('aks.start_date'))
                            ->rules(['required'])
                            ->columnSpan(6),
                        DateTimePicker::make('end_date')
                            ->label(__('aks.end_date'))
                            ->rules(['required'])
                            ->columnSpan(6),
                        TextInput::make('using_count')
                            ->label(__('aks.using_count'))
                            ->helperText('Set to -1 for unlimited usage')
                            ->rules(['required', 'numeric'])
                            ->default(-1)
                            ->columnSpan(6),
                        ToggleButtons::make('applied_for_all')
                            ->label(__('aks.applied_for_all'))
                            ->default(true)
                            ->boolean()
                            ->inline()
                            ->reactive()
                            ->columnSpan(6),
                        Select::make('family_members')
                            ->label(__('aks.family_members'))
                            ->multiple()
                            ->relationship('members', 'name')
                            ->preload()
                            ->searchable()
                            ->hidden(fn (callable $get) => $get('applied_for_all'))
                            ->columnSpan(6),
                        FileUpload::make('thumbnail')
                            ->label(__('aks.thumbnail'))
                            ->image()
                            ->rules(['required', 'image', 'max:2048'])
                            ->directory('coupons/thumbnails')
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
                ImageColumn::make('thumbnail')
                    ->label(__('aks.thumbnail'))
                    ->circular(),
                TextColumn::make('title')
                    ->label(__('aks.title'))
                    ->getStateUsing(fn(Coupon $record): string => $record->title(app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label(__('aks.code'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('store.name')
                    ->label(__('aks.store'))
                    ->getStateUsing(fn(Coupon $record): string => $record->store->name(app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label(__('aks.coupon_category'))
                    ->getStateUsing(fn(Coupon $record): string => $record->category?->name(app()->getLocale()) ?: '-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('discount_percentage')
                    ->label(__('aks.discount_percentage'))
                    ->formatStateUsing(fn (int $state): string => $state . '%')
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label(__('aks.start_date'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label(__('aks.end_date'))
                    ->dateTime()
                    ->sortable(),
                ToggleColumn::make('applied_for_all')
                    ->label(__('aks.applied_for_all'))
                    ->sortable(),
                TextColumn::make('number_of_uses')
                    ->label(__('aks.number_of_uses'))
                    ->getStateUsing(fn(Coupon $record): int => $record->consumptions()->count())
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
                SelectFilter::make('store_id')
                    ->label(__('aks.store'))
                    ->options(function () {
                        $stores = [];
                        Store::all()->each(function ($item) use (&$stores) {
                            $stores[$item->id] = $item->name(app()->getLocale());
                        });
                        return $stores;
                    })
                    ->searchable(),
                SelectFilter::make('coupon_category_id')
                    ->label(__('aks.coupon_category'))
                    ->options(function () {
                        $categories = [];
                        CouponCategory::all()->each(function ($item) use (&$categories) {
                            $categories[$item->id] = $item->name(app()->getLocale());
                        });
                        return $categories;
                    })
                    ->searchable(),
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
            'index' => ListCoupons::route('/'),
            'create' => CreateCoupon::route('/create'),
            'edit' => EditCoupon::route('/{record}/edit'),
        ];
    }
}

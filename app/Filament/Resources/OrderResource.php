<?php

namespace App\Filament\Resources;

use App\Enums\OrderStatusEnum;
use App\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class OrderResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Order::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Store Management';

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'order';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'orders';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.store_management');
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.order');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.orders');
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
            Section::make(__('aks.basic_information'))
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label(__('aks.name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('phone')
                        ->label(__('aks.phone'))
                        ->required()
                        ->tel()
                        ->maxLength(20),
                    Select::make('product_id')
                        ->label(__('aks.product'))
                        ->relationship('product', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('quantity')
                        ->label(__('aks.quantity'))
                        ->numeric()
                        ->required()
                        ->default(1)
                        ->minValue(1),
                    Select::make('status')
                        ->label(__('aks.status'))
                        ->options([
                            OrderStatusEnum::PENDING->value => __('aks.order_status.pending'),
                            OrderStatusEnum::PREPARING->value => __('aks.order_status.preparing'),
                            OrderStatusEnum::OUT_FOR_DELIVERY->value => __('aks.order_status.out_for_delivery'),
                            OrderStatusEnum::DELIVERING->value => __('aks.order_status.delivering'),
                            OrderStatusEnum::FINISHED->value => __('aks.order_status.finished'),
                            OrderStatusEnum::CANCELLED->value => __('aks.order_status.cancelled'),
                        ])
                        ->required()
                        ->default(OrderStatusEnum::PENDING->value),
                ]),
            Section::make(__('aks.delivery_information'))
                ->columns(1)
                ->schema([
                    Textarea::make('delivery_address')
                        ->label(__('aks.delivery_address'))
                        ->required()
                        ->rows(2)
                        ->columnSpanFull(),
                    TextInput::make('lat')
                        ->label(__('aks.lat'))
                        ->numeric()
                        ->step(0.00000001),
                    TextInput::make('long')
                        ->label(__('aks.long'))
                        ->numeric()
                        ->step(0.00000001),
                ]),
            Section::make(__('aks.notes'))
                ->columns(1)
                ->schema([
                    Textarea::make('notes')
                        ->label(__('aks.notes'))
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
            Section::make(__('aks.payment_receipt'))
                ->columns(1)
                ->schema([
                    FileUpload::make('payment_receipt')
                        ->label(__('aks.attach_payment_receipt_image'))
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'])
                        ->maxSize(5120) // 5MB
                        ->directory('orders/payment_receipts')
                        ->required(fn($livewire) => $livewire instanceof CreateOrder)
                        ->disabled(fn($livewire) => $livewire instanceof EditOrder)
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
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label(__('aks.phone'))
                    ->searchable(),
                TextColumn::make('product.name')
                    ->label(__('aks.product'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label(__('aks.quantity'))
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('aks.status'))
                    ->badge()
                    ->color(fn(OrderStatusEnum|string $state): string => match ($state instanceof OrderStatusEnum ? $state->value : $state) {
                        OrderStatusEnum::PENDING->value => 'warning',
                        OrderStatusEnum::PREPARING->value => 'info',
                        OrderStatusEnum::OUT_FOR_DELIVERY->value => 'info',
                        OrderStatusEnum::DELIVERING->value => 'info',
                        OrderStatusEnum::FINISHED->value => 'success',
                        OrderStatusEnum::CANCELLED->value => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(OrderStatusEnum|string $state): string => __('aks.order_status.' . ($state instanceof OrderStatusEnum ? $state->value : $state)))
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label(__('aks.total_amount'))
                    ->getStateUsing(fn(Order $record): string => number_format($record->total_amount, 2) . ' ' . __('aks.riyal'))
                    ->sortable(),
                TextColumn::make('payment_receipt')
                    ->label(__('aks.payment_receipt'))
                    ->formatStateUsing(fn(Order $record): ?string => $record->payment_receipt 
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
                SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        OrderStatusEnum::PENDING->value => __('aks.order_status.pending'),
                        OrderStatusEnum::PREPARING->value => __('aks.order_status.preparing'),
                        OrderStatusEnum::OUT_FOR_DELIVERY->value => __('aks.order_status.out_for_delivery'),
                        OrderStatusEnum::DELIVERING->value => __('aks.order_status.delivering'),
                        OrderStatusEnum::FINISHED->value => __('aks.order_status.finished'),
                        OrderStatusEnum::CANCELLED->value => __('aks.order_status.cancelled'),
                    ]),
            ])
            ->actions([
                ViewAction::make(),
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}


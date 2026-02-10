<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Enums\MemberStatuses;
use App\Enums\Status;
use App\Filament\Resources\MessageResource\Pages\ListMessages;
use App\Models\Category;
use App\Models\Message;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MessageResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Message::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Communication';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.communication');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'message';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'messages';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.message');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.messages');
    }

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
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.message_information'))
                    ->columns(12)
                    ->schema([
                        Textarea::make('message')
                            ->label(__('aks.message'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(12)
                            ->disabled(),
                        Textarea::make('name')
                            ->label(__('aks.name'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6)
                            ->disabled(),
                        Textarea::make('email')
                            ->label(__('aks.email'))
                            ->required()
                            ->columnSpan(6)
                            ->disabled(),
                    ]),
                Section::make(__('aks.comments'))
                    ->columns(12)
                    ->schema([
                        \Filament\Forms\Components\Repeater::make('comments')
                            ->label(__('aks.existing_comments'))
                            ->relationship('comments')
                            ->schema([
                                Textarea::make('comment')
                                    ->label(__('aks.comment'))
                                    ->disabled(),
                                Textarea::make('created_at')
                                    ->label(__('aks.date'))
                                    ->formatStateUsing(fn ($state) => $state ? date('Y-m-d H:i', strtotime($state)) : '')
                                    ->disabled(),
                                Textarea::make('admin.name')
                                    ->label(__('aks.by'))
                                    ->disabled(),
                            ])
                            ->columnSpanFull()
                            ->disableItemCreation()
                            ->disableItemDeletion()
                            ->disableItemMovement()
                            ->collapsed(),
                    ]),
                Section::make(__('aks.add_comment'))
                    ->columns(12)
                    ->schema([
                        RichEditor::make('comment')
                            ->label(__('aks.comment'))
                            ->required()
                            ->columnSpan(12),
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
                TextColumn::make('message')
                    ->label(__('aks.message'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('aks.email'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')
                    ->label(__('aks.phone'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('category')
                    ->getStateUsing(fn(Message $record): string => $record->category->name)
                    ->label(__('aks.category')),
                ToggleColumn::make('status')
                    ->label(__('aks.status'))
                    ->getStateUsing(fn($record) => !in_array(MemberStatuses::tryFrom($record->status)->value, [MemberStatuses::PENDING->value, MemberStatuses::REJECTED->value]))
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
                SelectFilter::make('category_id')
                    ->label(__('aks.category'))
                    ->options(function () {
                        $categories = [];
                        Category::where('type', CategoryTypes::CONTACT_TYPES->value)
                            ->each(function ($item) use (&$categories) {
                                $categories[$item->id] = $item->name;
                            });
                        return $categories;
                    }),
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
                EditAction::make(),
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
            'index' => ListMessages::route('/')
        ];
    }
}

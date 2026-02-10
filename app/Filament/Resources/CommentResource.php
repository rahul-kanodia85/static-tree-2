<?php

namespace App\Filament\Resources;

use App\Enums\Status;
use App\Filament\Resources\CommentResource\Pages\ListComments;
use App\Models\Comment;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\PageRegistration;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Collection;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class CommentResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Comment::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Comments Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.comments_management');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'comment';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'comments';

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 2; // Higher number means lower priority (appears after NewsResource)
    }

    /**
     * @return string|null
     */
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', Status::PENDING->value)->count() ?: null;
    }

    /**
     * @return string|null
     */
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.comment');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.comments');
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('member_id')
                    ->label(__('aks.member'))
                    ->relationship('member', 'name')
                    ->rules(['required', 'max:255']),
                Textarea::make('text')
                    ->label(__('aks.comment'))
                    ->rules(['required'])
                    ->columnSpanFull(),
                Select::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ])
                    ->default(Status::PENDING->value)
                    ->rules(['required', 'max:255']),
                Select::make('model_type')
                    ->label(__('aks.type'))
                    ->options([
                        'App\\Models\\News' => __('aks.comment_types.App\\Models\\News'),
                        'App\\Models\\Album' => __('aks.comment_types.App\\Models\\Album'),
                    ])
                    ->rules(['required', 'max:255'])
                    ->reactive(),
                Select::make('model_id')
                    ->label(__('aks.model'))
                    ->options(function (callable $get) {
                        $modelType = $get('model_type');
                        if (!$modelType) {
                            return [];
                        }

                        if ($modelType === 'App\\Models\\Album') {
                            // For albums, we need to get the translated name
                            return $modelType::all()->mapWithKeys(function ($item) {
                                return [$item->id => $item->name(app()->getLocale())];
                            });
                        }

                        return $modelType::all()->pluck('title', 'id');
                    })
                    ->rules(['required', 'max:255']),
            ]);
    }

    /**
     * @param Table $table
     * @return Table
     * @throws \Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.name')
                    ->label(__('aks.member'))
                    ->searchable(),
                TextColumn::make('text')
                    ->label(__('aks.comment'))
                    ->limit(50)
                    ->searchable(),
                SelectColumn::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
                TextColumn::make('model_type')
                    ->label(__('aks.type'))
                    ->formatStateUsing(fn(string $state) => __('aks.comment_types.' . $state)),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->date()
                    ->sortable(),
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
                SelectFilter::make('model_type')
                    ->label(__('aks.type'))
                    ->options([
                        'App\\Models\\News' => __('aks.comment_types.App\\Models\\News'),
                        'App\\Models\\Album' => __('aks.comment_types.App\\Models\\Album'),
                    ]),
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
     * @return array|PageRegistration[]
     */
    public static function getPages(): array
    {
        return [
            'index' => ListComments::route('/')
        ];
    }
}

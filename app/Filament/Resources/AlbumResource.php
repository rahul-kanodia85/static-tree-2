<?php

namespace App\Filament\Resources;

use App\Enums\Status;
use App\Filament\Resources\AlbumResource\Pages\CreateAlbum;
use App\Filament\Resources\AlbumResource\Pages\EditAlbum;
use App\Filament\Resources\AlbumResource\Pages\ListAlbums;
use App\Models\Album;
use App\Models\Comment;
use App\Models\Library;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AlbumResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Album::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-photo';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Media';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.media');
    }

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'album';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'albums';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.album');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.albums');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 31; // After Library which is 30
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.album_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name_en')
                            ->label(__('aks.name_en'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        TextInput::make('name_ar')
                            ->label(__('aks.name_ar'))
                            ->rules(['required', 'max:255'])
                            ->columnSpan(6),
                        RichEditor::make('description_en')
                            ->label(__('aks.description') . ' (' . __('aks.name_en') . ')')
                            ->maxLength(1000)
                            ->columnSpan(6),
                        RichEditor::make('description_ar')
                            ->label(__('aks.description') . ' (' . __('aks.name_ar') . ')')
                            ->maxLength(1000)
                            ->columnSpan(6),
                        Select::make('library_id')
                            ->label(__('aks.library'))
                            ->options(function () {
                                $libraries = [];
                                Library::all()->each(function ($item) use (&$libraries) {
                                    $libraries[$item->id] = $item->name(app()->getLocale());
                                });
                                return $libraries;
                            })
                            ->rules(['required', 'max:255'])
                            ->searchable()
                            ->columnSpan(6),
                        TextInput::make('date')
                            ->label(__('aks.date'))
                            ->rules([
                                'required',
                                'regex:/^\d{4}$/',
                            ])
                            ->validationMessages([
                                'required' => app()->getLocale() === 'ar'
                                    ? 'هذا الحقل مطلوب.'
                                    : 'This field is required.',

                                'regex' => app()->getLocale() === 'ar'
                                    ? 'يجب أن يكون التاريخ مكونًا من أربعة أرقام فقط مثل 1990 أو 2021.'
                                    : 'The date must be a 4-digit year like 1990 or 2021.',
                            ])
                            ->columnSpan(6),
                        FileUpload::make('thumbnail')
                            ->label(__('aks.thumbnail'))
                            ->image()
                            ->required()
                            ->rules(['required'])
                            ->directory('albums/thumbnails')
                            ->columnSpan(6),
                        ToggleButtons::make('is_pined')
                            ->label(__('aks.is_pined'))
                            ->default(false)
                            ->boolean()
                            ->inline()
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.attachments'))
                    ->columns(12)
                    ->schema([
                        FileUpload::make('album_files')
                            ->label(__('aks.attachments'))
                            ->multiple()
                            ->acceptedFileTypes(['image/*', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(10240) // 10MB
                            ->directory('albums/files')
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
                ImageColumn::make('thumbnail')
                    ->label(__('aks.thumbnail'))
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->getStateUsing(fn(Album $record): string => $record->name(app()->getLocale()))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('library.name')
                    ->label(__('aks.library'))
                    ->getStateUsing(fn(Album $record): string => $record->library->name(app()->getLocale()))
                    ->sortable(),
                TextColumn::make('date')
                    ->label(__('aks.date'))
                    ->sortable(),
                ToggleColumn::make('is_pined')
                    ->label(__('aks.is_pined'))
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
                SelectFilter::make('library_id')
                    ->label(__('aks.library'))
                    ->options(function () {
                        $libraries = [];
                        Library::all()->each(function ($item) use (&$libraries) {
                            $libraries[$item->id] = $item->name(app()->getLocale());
                        });
                        return $libraries;
                    })
                    ->searchable()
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
            'index' => ListAlbums::route('/'),
            'create' => CreateAlbum::route('/create'),
            'edit' => EditAlbum::route('/{record}/edit'),
        ];
    }

    /**
     * @return array
     */
    public static function getRelations(): array
    {
        return [
            CommentsRelationManager::class,
        ];
    }
}

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    protected static ?string $recordTitleAttribute = 'text';

    public static function getTitle(?\Illuminate\Database\Eloquent\Model $ownerRecord = null, ?string $pageClass = null): string
    {
        return __('aks.album_comments');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('text')
                    ->label(__('aks.comment'))
                    ->rules(['required', 'max:255'])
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
            ]);
    }

    public function table(Table $table): Table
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
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
            ])
            ->headerActions([
                // No header actions needed
            ])
            ->actions([
                Action::make('changeStatus')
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
                    ->action(function (Comment $record, array $data): void {
                        $record->update(['status' => $data['status']]);
                    }),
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
                        ->action(function (\Illuminate\Support\Collection $records, array $data): void {
                            $records->each(function ($record) use ($data): void {
                                $record->update(['status' => $data['status']]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }
}

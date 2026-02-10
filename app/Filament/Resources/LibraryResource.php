<?php

namespace App\Filament\Resources;

use App\Enums\LibraryTypes;
use App\Filament\Resources\LibraryResource\Pages\CreateLibrary;
use App\Filament\Resources\LibraryResource\Pages\EditLibrary;
use App\Filament\Resources\LibraryResource\Pages\ListLibraries;
use App\Models\Library;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LibraryResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Library::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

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
    protected static ?string $modelLabel = 'library';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'libraries';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.library');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.libraries');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 30; // Arbitrary number for Media section
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.library_information'))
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
                        Select::make('type')
                            ->label(__('aks.library_type'))
                            ->options([
                                LibraryTypes::IMAGES->value => LibraryTypes::IMAGES->toLabel(app()->getLocale()),
                                LibraryTypes::VIDEOS->value => LibraryTypes::VIDEOS->toLabel(app()->getLocale()),
                                LibraryTypes::DOCUMENTS->value => LibraryTypes::DOCUMENTS->toLabel(app()->getLocale()),
                            ])
                            ->rules(['required'])
                            ->columnSpan(6),
                        FileUpload::make('thumbnail')
                            ->label(__('aks.thumbnail'))
                            ->image()
                            ->directory('libraries/thumbnails')
                            ->required()
                            ->rules(['required', 'image', 'max:2048'])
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
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->getStateUsing(fn(Library $record): string => $record->name(app()->getLocale()))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('aks.library_type'))
                    ->formatStateUsing(fn(string $state): string => LibraryTypes::tryFrom($state)->toLabel(app()->getLocale()))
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
                //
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
            'index' => ListLibraries::route('/'),
            'create' => CreateLibrary::route('/create'),
            'edit' => EditLibrary::route('/{record}/edit'),
        ];
    }
}

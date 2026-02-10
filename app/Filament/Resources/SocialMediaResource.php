<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialMediaResource\Pages\CreateSocialMedia;
use App\Filament\Resources\SocialMediaResource\Pages\EditSocialMedia;
use App\Filament\Resources\SocialMediaResource\Pages\ListSocialMedia;
use App\Models\SocialMedia;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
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
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class SocialMediaResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = SocialMedia::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-share';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Settings';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'social_media';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'social_media';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.social_media');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.social_media');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 20;
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.social_media_information'))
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
                        TextInput::make('url')
                            ->label(__('aks.url'))
                            ->rules(['url', 'max:255'])
                            ->columnSpan(6),
                        ToggleButtons::make('status')
                            ->label(__('aks.is_active'))
                            ->rules(['required'])
                            ->default(false)
                            ->boolean()
                            ->inline()
                            ->columnSpan(6),
                        FileUpload::make('icon')
                            ->label(__('aks.icon'))
                            ->image()
                            ->required()
                            ->maxSize('400')
                            ->rules(['required', 'image', 'max:2048'])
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
                TextColumn::make('title')
                    ->label(__('aks.title'))
                    ->getStateUsing(fn(SocialMedia $record): string => $record->title(app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('url')
                    ->label(__('aks.url'))
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('icon')
                    ->label(__('aks.icon'))
                    ->circular(),
                ToggleColumn::make('status')
                    ->label(__('aks.active'))
                    ->onColor('success')
                    ->offColor('danger'),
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
            'index' => ListSocialMedia::route('/'),
            'create' => CreateSocialMedia::route('/create'),
            'edit' => EditSocialMedia::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Filament\Resources\NewsResource\Pages\CreateNews;
use App\Filament\Resources\NewsResource\Pages\EditNews;
use App\Filament\Resources\NewsResource\Pages\ListNews;
use App\Models\Category;
use App\Models\News;
use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Pages\PageRegistration;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = News::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'News Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.news_management');
    }

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'news';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'news';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.news');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.news');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 1; // Lower number means higher priority (appears first)
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.basic_information'))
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
                        RichEditor::make('description_en')
                            ->label(__('aks.description_en'))
                            ->rules(['required'])
                            ->columnSpan(6),
                        RichEditor::make('description_ar')
                            ->label(__('aks.description_ar'))
                            ->rules(['required'])
                            ->columnSpan(6),
                        Textarea::make('first_text_en')
                            ->label(function (callable $get) {
                                $categoryId = $get('category_id');
                                if ($categoryId == 1) {
                                    return __('aks.baby_name_en');
                                } elseif ($categoryId == 2) {
                                    return __('aks.deceased_name_en');
                                } elseif ($categoryId == 3) {
                                    return __('aks.bride_name_en');
                                }
                                return __('aks.first_text_en');
                            })
                            ->visible(function (callable $get) {
                                $categoryId = $get('category_id');
                                return in_array($categoryId, [1, 2, 3]);
                            })
                            ->columnSpan(6),
                        Textarea::make('first_text_ar')
                            ->label(function (callable $get) {
                                $categoryId = $get('category_id');
                                if ($categoryId == 1) {
                                    return __('aks.baby_name_ar');
                                } elseif ($categoryId == 2) {
                                    return __('aks.deceased_name_ar');
                                } elseif ($categoryId == 3) {
                                    return __('aks.bride_name_ar');
                                }
                                return __('aks.first_text_ar');
                            })
                            ->visible(function (callable $get) {
                                $categoryId = $get('category_id');
                                return in_array($categoryId, [1, 2, 3]);
                            })
                            ->columnSpan(6),
                        Textarea::make('second_text_en')
                            ->label(function (callable $get) {
                                $categoryId = $get('category_id');
                                if ($categoryId == 1) {
                                    return __('aks.father_name_en');
                                } elseif ($categoryId == 3) {
                                    return __('aks.groom_name_en');
                                }
                                return __('aks.second_text_en');
                            })
                            ->visible(function (callable $get) {
                                $categoryId = $get('category_id');
                                return in_array($categoryId, [1, 3]);
                            })
                            ->columnSpan(6),
                        Textarea::make('second_text_ar')
                            ->label(function (callable $get) {
                                $categoryId = $get('category_id');
                                if ($categoryId == 1) {
                                    return __('aks.father_name_ar');
                                } elseif ($categoryId == 3) {
                                    return __('aks.groom_name_ar');
                                }
                                return __('aks.second_text_ar');
                            })
                            ->visible(function (callable $get) {
                                $categoryId = $get('category_id');
                                return in_array($categoryId, [1, 3]);
                            })
                            ->columnSpan(6),
                        Select::make('category_id')
                            ->label(__('aks.category'))
                            ->options(function () {
                                $categories = [];
                                Category::where('type', CategoryTypes::NEWS->value)
                                    ->get()
                                    ->each(function ($item) use (&$categories) {
                                        $categories[$item->id] = $item->name;
                                    });
                                return $categories;
                            })
                            ->rules(['required'])
                            ->reactive()
                            ->columnSpan(6),
                        DatePicker::make('release_date')
                            ->label(__('aks.release_date'))
                            ->format('Y-m-d')
                            ->rules(['required'])
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.media'))
                    ->columns(12)
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label(__('aks.thumbnail'))
                            ->image()
                            ->directory('news/thumbnails')
                            ->rules(['image', 'max:2048'])
                            ->columnSpan(6),
                        FileUpload::make('icon')
                            ->label(__('aks.icon'))
                            ->image()
                            ->directory('news/icons')
                            ->rules(['image', 'max:2048'])
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.burial_site'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('location_search')
                            ->label(__('aks.search_location'))
                            ->placeholder(__('aks.enter_address_to_search'))
                            ->columnSpanFull()
                            ->extraAttributes(['id' => 'location-search']),
                        Map::make('location')
                            ->label(__('aks.location'))
                            ->columnSpanFull()
                            ->defaultLocation('25.2048', '55.270') // Default to Dubai, UAE
                            ->draggable()
                            ->showFullscreenControl()
                            ->showMarker()
                            ->showZoomControl()
                            ->reactive()
                            ->clickable(true)
                            ->afterStateHydrated(function ($state, $record, Set $set): void {
                                $set('location', ['lat' => $record?->latitude, 'lng' => $record?->longitude]);
                            })
                            ->afterStateUpdated(function ($state, Set $set): void {
                                if ($state && is_array($state) && isset($state['lat']) && isset($state['lng'])) {
                                    $set('latitude', $state['lat']);
                                    $set('longitude', $state['lng']);
                                }
                            }),
                        TextInput::make('latitude')
                            ->label(__('aks.latitude'))
                            ->hiddenLabel()
                            ->columnSpan(6)
                            ->reactive(),
                        TextInput::make('longitude')
                            ->label(__('aks.longitude'))
                            ->hiddenLabel()
                            ->columnSpan(6)
                            ->reactive(),
                    ])
                    ->visible(function (callable $get) {
                        $categoryId = $get('category_id');
                        return in_array($categoryId, [2]);
                    }),
                Section::make(__('aks.wedding_images'))
                    ->columns(12)
                    ->schema([
                        FileUpload::make('wedding_images')
                            ->label(__('aks.images'))
                            ->multiple()
                            ->image()
                            ->directory('news/wedding_images')
                            ->rules(['image', 'max:2048'])
                            ->columnSpanFull(),
                    ])
                    ->visible(function (callable $get) {
                        $categoryId = $get('category_id');
                        return in_array($categoryId, [3]);
                    })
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
                ImageColumn::make('thumbnail')
                    ->label(__('aks.thumbnail'))
                    ->circular(),
                TextColumn::make('title')
                    ->label(__('aks.title'))
                    ->getStateUsing(fn(News $record): string => $record->title)
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('title', 'like', "%{$search}%");
                            });
                        }
                    ),
                TextColumn::make('category')
                    ->label(__('aks.category'))
                    ->getStateUsing(fn(News $record): string => $record->category->name),
                TextColumn::make('release_date')
                    ->label(__('aks.release_date'))
                    ->date()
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
                SelectFilter::make('category_id')
                    ->label(__('aks.category'))
                    ->options(function () {
                        $categories = [];
                        Category::where('type', CategoryTypes::NEWS->value)
                            ->get()
                            ->each(function ($item) use (&$categories) {
                                $categories[$item->id] = $item->name;
                            });
                        return $categories;
                    })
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
     * @return array|PageRegistration[]
     */
    public static function getPages(): array
    {
        return [
            'index' => ListNews::route('/'),
            'create' => CreateNews::route('/create'),
            'edit' => EditNews::route('/{record}/edit'),
        ];
    }
}

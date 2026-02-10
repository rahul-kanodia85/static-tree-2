<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerJobResource\Pages\CreateVolunteerJob;
use App\Filament\Resources\VolunteerJobResource\Pages\EditVolunteerJob;
use App\Filament\Resources\VolunteerJobResource\Pages\ListVolunteerJobs;
use App\Filament\Resources\VolunteerJobResource\Pages\ListVolunteers;
use App\Models\VolunteerJob;
use Exception;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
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

class VolunteerJobResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = VolunteerJob::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Volunteer Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.volunteer_management');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'volunteer_job';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'volunteer_jobs';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.volunteer_job');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.volunteer_jobs');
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
                        TextInput::make('address_en')
                            ->label(__('aks.address_en'))
                            ->columnSpan(6),
                        TextInput::make('address_ar')
                            ->label(__('aks.address_ar'))
                            ->columnSpan(6),
                        TextInput::make('phone')
                            ->label(__('aks.phone_number'))
                            ->tel()
                            ->rules(['required', 'max:255', 'regex:/^0?5\d{8}$/'])
                            ->columnSpan(6),
                        TextInput::make('cost')
                            ->label(__('aks.cost'))
                            ->numeric()
                            ->prefix('$')
                            ->columnSpan(6),
                        TextInput::make('google_map_link')
                            ->label(__('aks.google_map_link'))
                            ->rules(['url'])
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.job_steps'))
                    ->columns(12)
                    ->schema([
                        Repeater::make('steps')
                            ->label(__('aks.steps'))
                            ->schema([
                                TextInput::make('title_en')
                                    ->label(__('aks.step_title_en'))
                                    ->rules(['required', 'max:255'])
                                    ->columnSpan(6),
                                TextInput::make('title_ar')
                                    ->label(__('aks.step_title_ar'))
                                    ->rules(['required', 'max:255'])
                                    ->columnSpan(6)
                            ])
                            ->columns(12)
                            ->columnSpanFull()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title_en'] ?? null)
                            ->reorderable()
                            ->addActionLabel(__('aks.add_step'))
                            ->defaultItems(0),
                    ]),
                Section::make(__('aks.media'))
                    ->columns(12)
                    ->schema([
                        FileUpload::make('image')
                            ->label(__('aks.image'))
                            ->image()
                            ->rules(['required'])
                            ->directory('volunteer-jobs/images')
                            ->columnSpan(6),
                    ]),
                Section::make(__('aks.attachments'))
                    ->columns(12)
                    ->schema([
                        FileUpload::make('attachments')
                            ->label(__('aks.attachments'))
                            ->multiple()
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/gif', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->directory('volunteer-jobs/attachments')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /**
     * @param Table $table
     * @return Table
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label(__('aks.image'))
                    ->circular(),
                TextColumn::make('title')
                    ->label(__('aks.title'))
                    ->getStateUsing(fn(VolunteerJob $record): string => $record->title)
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('title', 'like', "%{$search}%");
                            });
                        }
                    ),
                TextColumn::make('phone')
                    ->label(__('aks.phone'))
                    ->searchable(),
                TextColumn::make('cost')
                    ->label(__('aks.cost'))
                    ->money('USD')
                    ->getStateUsing(fn(VolunteerJob $record): string => $record->cost ? '$' . $record->cost : __('aks.free'))
                    ->badge()
                    ->color(fn(VolunteerJob $record): string => $record->cost ? 'warning' : 'success'),
                TextColumn::make('google_map_link')
                    ->label(__('aks.map_link'))
                    ->url(fn(VolunteerJob $record): ?string => $record->google_map_link)
                    ->openUrlInNewTab()
                    ->toggleable(),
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
                Filter::make('is_free')
                    ->label(__('aks.free_jobs'))
                    ->query(fn (Builder $query): Builder => $query->whereNull('cost')->orWhere('cost', 0)),
                Filter::make('is_paid')
                    ->label(__('aks.paid_jobs'))
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('cost')->where('cost', '>', 0)),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
                Action::make('volunteers')
                    ->label(__('aks.view_volunteers'))
                    ->icon('heroicon-o-users')
                    ->url(fn (VolunteerJob $record): string => route('filament.admin-panel.resources.volunteer-jobs.volunteers', $record))
                    ->color('success'),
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
            'index' => ListVolunteerJobs::route('/'),
            'create' => CreateVolunteerJob::route('/create'),
            'edit' => EditVolunteerJob::route('/{record}/edit'),
            'volunteers' => ListVolunteers::route('/{record}/volunteers'),
        ];
    }
}

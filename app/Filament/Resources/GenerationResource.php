<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GenerationResource\Pages\CreateGeneration;
use App\Filament\Resources\GenerationResource\Pages\EditGeneration;
use App\Filament\Resources\GenerationResource\Pages\ListGenerations;
use App\Models\Generation;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;

class GenerationResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Generation::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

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
    protected static ?string $modelLabel = 'generation';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'generations';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.generation');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.generations');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 22; // After City which is 21
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.generation_information'))
                    ->columns(12)
                    ->schema([
                        TextInput::make('name_en')
                            ->label(__('aks.name_en'))
                            ->maxLength(255)
                            ->rule(function ($record) {
                                $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                                return [
                                    'required',
                                    'max:255',
                                    Rule::unique('generations_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                                ];
                            })
                            ->columnSpan(6),
                        TextInput::make('name_ar')
                            ->label(__('aks.name_ar'))
                            ->maxLength(255)
                            ->rule(function ($record) {
                                $ignoreIds = $record?->translations?->pluck('pivot.id')->toArray();
                                return [
                                    'required',
                                    'max:255',
                                    Rule::unique('generations_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                                ];
                            })
                            ->columnSpan(6),
                        ColorPicker::make('color')
                            ->label(__('aks.color'))
                            ->rules(['required'])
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
                TextColumn::make('name')
                    ->label(__('aks.name_en'))
                    ->getStateUsing(fn(Generation $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(Generation $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
                    ->sortable(),
                ColorColumn::make('color')
                    ->label(__('aks.color')),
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
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading(fn() => __('aks.generation_delete_warning'))
                    ->modalDescription(fn() => __('aks.generation_delete_confirmation'))
                    ->modalSubmitActionLabel(fn() => __('aks.yes_delete_generation'))
                    ->before(function (Generation $record) {
                        // Get all Person records associated with the branch
                        $record->persons()->each(function ($person) {
                            $person->deleteWithChildren();
                        });

                        // Get all FamilyTree records associated with the branch
                        $record->familyTrees()->each(function ($tree) {
                            $tree->deleteWithChildren();
                        });
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading(fn() => __('aks.branch_delete_warning'))
                        ->modalDescription(fn() => __('aks.branch_delete_confirmation'))
                        ->modalSubmitActionLabel(fn() => __('aks.yes_delete_branch'))
                        ->before(function (Collection $records) {
                            foreach ($records as $record) {
                                // Get all Person records associated with the branch
                                $record->persons()->each(function ($person) {
                                    $person->deleteWithChildren();
                                });

                                // Get all FamilyTree records associated with the branch
                                $record->familyTrees()->each(function ($tree) {
                                    $tree->deleteWithChildren();
                                });
                            }
                        }),
                ]),
            ]);
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListGenerations::route('/'),
            'create' => CreateGeneration::route('/create'),
            'edit' => EditGeneration::route('/{record}/edit'),
        ];
    }
}

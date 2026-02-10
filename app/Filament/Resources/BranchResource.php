<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BranchResource\Pages\CreateBranch;
use App\Filament\Resources\BranchResource\Pages\EditBranch;
use App\Filament\Resources\BranchResource\Pages\ListBranches;
use App\Models\Branch;
use App\Models\FamilyTree;
use App\Models\Person;
use Illuminate\Database\Eloquent\Collection;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BranchResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Branch::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-building-library';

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
    protected static ?string $modelLabel = 'branch';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'branches';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.branch');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.branches');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 22;
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('aks.branch_information'))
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
                                    Rule::unique('branches_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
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
                                    Rule::unique('branches_translations', 'name')->whereNotIn('id', $ignoreIds ?: []),
                                ];
                            })
                            ->columnSpan(6),
                        Select::make('ancestor_id')
                            ->label(__('aks.ancestor'))
                            ->options(FamilyTree::all()->pluck('name', 'id'))
                            ->searchable()
                            ->required()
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
                    ->getStateUsing(fn(Branch $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(Branch $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
                    ->sortable(),
                TextColumn::make('ancestor.name')
                    ->label(__('aks.ancestor'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->date()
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
                    ->modalHeading(fn() => __('aks.branch_delete_warning'))
                    ->modalDescription(fn() => __('aks.branch_delete_confirmation'))
                    ->modalSubmitActionLabel(fn() => __('aks.yes_delete_branch'))
                    ->before(function (Branch $record) {
                        // Get all Person records associated with the branch
                        $record->persons()->each(function ($person) {
                            $person->deleteWithChildren();
                        });

                        // Delete related DeathCase records
                        $record->deathCases()->delete();

                        // Delete related Newborn records
                        $record->newborns()->delete();

                        // Get all FamilyTree records associated with the branch
                        $record->familyTrees()->each(function ($tree) {
                            $tree->deleteWithChildren();
                        });

                        // Delete related SubscriptionSubscriber records
                        $record->subscriptionSubscribers()->delete();

                        // Delete related Member records
                        $record->members()->delete();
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

                                // Delete related DeathCase records
                                $record->deathCases()->delete();

                                // Delete related Newborn records
                                $record->newborns()->delete();

                                // Get all FamilyTree records associated with the branch
                                $record->familyTrees()->each(function ($tree) {
                                    $tree->deleteWithChildren();
                                });

                                // Delete related SubscriptionSubscriber records
                                $record->subscriptionSubscribers()->delete();

                                // Delete related Member records
                                $record->members()->delete();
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
            'index' => ListBranches::route('/'),
            'create' => CreateBranch::route('/create'),
            'edit' => EditBranch::route('/{record}/edit'),
        ];
    }
}

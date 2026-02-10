<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FamilyPositionResource\Pages\CreateFamilyPosition;
use App\Filament\Resources\FamilyPositionResource\Pages\EditFamilyPosition;
use App\Filament\Resources\FamilyPositionResource\Pages\ListFamilyPositions;
use App\Models\FamilyPosition;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FamilyPositionResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = FamilyPosition::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Family Management';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.family_management');
    }
    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'family_position';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'family_positions';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.family_position');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.family_positions');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 2;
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
                        TextInput::make('name_en')
                            ->label(__('aks.name_en'))
                            ->rules(['required', 'max:255', 'string', 'regex:/^[\p{L}\s]+$/u'])
                            ->columnSpan(6),
                        TextInput::make('name_ar')
                            ->label(__('aks.name_ar'))
                            ->rules(['required', 'max:255', 'string', 'regex:/^[\p{L}\s]+$/u'])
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
                    ->getStateUsing(fn(FamilyPosition $record): string => $record->name('en'))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('translations', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('name_ar')
                    ->getStateUsing(fn(FamilyPosition $record): string => $record->name('ar'))
                    ->label(__('aks.name_ar'))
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
            'index' => ListFamilyPositions::route('/'),
            'create' => CreateFamilyPosition::route('/create'),
            'edit' => EditFamilyPosition::route('/{record}/edit'),
        ];
    }
}

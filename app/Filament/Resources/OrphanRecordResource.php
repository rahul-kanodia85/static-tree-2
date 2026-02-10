<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrphanRecordResource\Pages\ListOrphanRecords;
use App\Models\OrphanRecord;
use App\Models\Person;
use App\Models\FamilyTree;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrphanRecordResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = OrphanRecord::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    /**
     * @var string|null
     */
    protected static ?string $slug = 'orphan-records';

    /**
     * @var bool
     */
    protected static bool $shouldRegisterNavigation = false;

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 24; // After Tree which is 23
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.orphan_records');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.orphan_records');
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('aks.name'))
                    ->required(),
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

                TextColumn::make('created_at')
                    ->label(__('aks.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @return array|\Filament\Resources\Pages\PageRegistration[]
     */
    public static function getPages(): array
    {
        return [
            'index' => ListOrphanRecords::route('/'),
        ];
    }
}

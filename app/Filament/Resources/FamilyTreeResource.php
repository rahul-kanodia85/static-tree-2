<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FamilyTreeResource\Pages\ListFamilyTrees;
use App\Filament\Resources\FamilyTreeResource\Pages\ImportFamilyTree;
use App\Filament\Resources\FamilyTreeResource\Pages\EditFamilyTree;
use App\Models\FamilyTree;
use App\Models\City;
use App\Models\Generation;
use App\Models\Branch;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use App\Services\ExcelService;

class FamilyTreeResource extends Resource
{
    protected static ?string $model = FamilyTree::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $slug = 'family-tree';

    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }

    public static function getNavigationSort(): ?int
    {
        return 24; // After Tree which is 23
    }

    /**
     * @return bool
     */
    public static function shouldRegisterNavigation(): bool
    {
        return ExcelService::staticTreeSampleFile() !== null;
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.family_tree');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.family_tree');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('excel_file')
                    ->label('Excel File')
                    ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'])
                    ->required()
                    ->disk('public')
                    ->directory('imports')
                    ->visible(fn($livewire) => $livewire instanceof ImportFamilyTree),

                // Edit form fields
                TextInput::make('path')
                    ->label(__('aks.tree_path'))
                    ->disabled(),

                TextInput::make('name')
                    ->label(__('aks.name'))
                    ->required()
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('gender')
                    ->label(__('aks.gender'))
                    ->options([
                        '1' => __('aks.male'),
                        '2' => __('aks.female'),
                    ])
                    ->required()
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('city_id')
                    ->label(__('aks.city'))
                    ->options(function () {
                        $cities = [];
                        City::all()->each(function ($item) use (&$cities) {
                            $cities[$item->id] = $item->name(app()->getLocale());
                        });
                        return $cities;
                    })
                    ->getOptionLabelUsing(fn($value): ?string => City::find($value)?->id)
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('is_live')
                    ->label(__('aks.status'))
                    ->options([
                        '1' => __('aks.alive'),
                        '0' => __('aks.deceased'),
                    ])
                    ->required()
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                TextInput::make('birth_year')
                    ->label(__('aks.birth_year'))
                    ->numeric()
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                TextInput::make('family_code')
                    ->label(__('aks.person_code'))
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                DatePicker::make('birth_date')
                    ->label(__('aks.birth_date'))
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                DatePicker::make('death_date')
                    ->label(__('aks.death_date'))
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('generation_id')
                    ->label(__('aks.generation'))
                    ->options(function () {
                        $generations = [];
                        Generation::all()->each(function ($item) use (&$generations) {
                            $generations[$item->id] = $item->name(app()->getLocale());
                        });
                        return $generations;
                    })
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('branch_id')
                    ->label(__('aks.branch'))
                    ->options(function () {
                        $branches = [];
                        Branch::all()->each(function ($item) use (&$branches) {
                            $branches[$item->id] = $item->name(app()->getLocale());
                        });
                        return $branches;
                    })
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Select::make('parent_id')
                    ->label(__('aks.parent'))
                    ->options(function () {
                        $parents = [];
                        FamilyTree::all()->each(function ($item) use (&$parents) {
                            $parents[$item->id] = $item->name;
                        });
                        return $parents;
                    })
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                FileUpload::make('image')
                    ->label(__('aks.image'))
                    ->image()
                    ->disk('public')
                    ->directory('family-tree-images')
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),

                Textarea::make('notes')
                    ->rows(5)
                    ->label(__('aks.notes'))
                    ->visible(fn($livewire) => $livewire instanceof EditFamilyTree),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('aks.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gender')
                    ->label(__('aks.gender'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        '1' => 'success',
                        '2' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '1' => __('aks.male'),
                        '2' => __('aks.female'),
                        default => '',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('is_live')
                    ->label(__('aks.status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        '1' => 'success',
                        '0' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        '1' => __('aks.alive'),
                        '0' => __('aks.deceased'),
                        default => '',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('birth_year')
                    ->label(__('aks.birth_year'))
                    ->sortable(),
                TextColumn::make('generation.name')
                    ->getStateUsing(fn(FamilyTree $record): string => $record->generation ? $record->generation->name(app()->getLocale()) : '-')
                    ->label(__('aks.generation'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('branch.name')
                    ->getStateUsing(fn(FamilyTree $record): string => $record->branch ? $record->branch->name(app()->getLocale()) : '-')
                    ->label(__('aks.branch'))
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('import')
                    ->label(__('aks.import_data'))
                    ->url(fn() => route('filament.admin-panel.resources.family-tree.import'))
                    ->icon('heroicon-o-arrow-up-tray'),
                Action::make('download_sample')
                    ->label(__('aks.download_sample'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        // Create a sample Excel file with one record
                        $samplePath = ExcelService::staticTreeSampleFile();

                        if ($samplePath === null) {
                            // Handle the case where the sample file doesn't exist
                            return back()->with('error', 'Sample file not available');
                        }

                        return response()->download($samplePath, 'family-tree-sample.xlsx');
                    }),
                Action::make('view_static_tree')
                    ->label(__('aks.view_static_tree'))
                    ->url(fn () => env('STATIC_TREE_URL'))
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFamilyTrees::route('/'),
            'import' => ImportFamilyTree::route('/import'),
            'edit' => EditFamilyTree::route('/{record}/edit'),
        ];
    }
}

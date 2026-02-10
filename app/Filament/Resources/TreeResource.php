<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TreeResource\Pages\ListTrees;
use App\Filament\Resources\TreeResource\Pages\ImportTree;
use App\Filament\Resources\TreeResource\Pages\EditTree;
use App\Models\Person;
use App\Models\City;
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

class TreeResource extends Resource
{
    protected static ?string $model = Person::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $slug = 'tree';

    public static function getNavigationGroup(): ?string
    {
        return __('aks.settings');
    }

    public static function getNavigationSort(): ?int
    {
        return 23; // After Generation which is 22
    }

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.tree');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.tree');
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
                    ->visible(fn ($livewire) => $livewire instanceof ImportTree),

                // Edit form fields
                TextInput::make('name')
                    ->label(__('aks.name'))
                    ->required()
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                Select::make('sex')
                    ->label(__('aks.gender'))
                    ->options([
                        'male' => __('aks.male'),
                        'female' => __('aks.female'),
                    ])
                    ->required()
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                Select::make('city_id')
                    ->label(__('aks.city'))
                    ->options(function () {
                        $cities = [];
                        City::all()->each(function ($item) use (&$cities) {
                            $cities[$item->id] = $item->name(app()->getLocale());
                        });
                        return $cities;
                    })
                    ->getOptionLabelUsing(fn ($value): ?string => City::find($value)?->id)
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                Select::make('condition')
                    ->label(__('aks.status'))
                    ->options([
                        'alive' => __('aks.alive'),
                        'deceased' => __('aks.deceased'),
                    ])
                    ->required()
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                TextInput::make('birth_year')
                    ->label(__('aks.birth_year'))
                    ->numeric()
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                TextInput::make('person_code')
                    ->label(__('aks.person_code'))
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                DatePicker::make('birth_date')
                    ->label(__('aks.birth_date'))
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                DatePicker::make('death_date')
                    ->label(__('aks.death_date'))
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                FileUpload::make('image_path')
                    ->label(__('aks.image'))
                    ->image()
                    ->disk('public')
                    ->directory('person-images')
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),

                Textarea::make('notes')
                    ->rows(5)
                    ->label(__('aks.notes'))
                    ->visible(fn ($livewire) => $livewire instanceof EditTree),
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
                TextColumn::make('sex')
                    ->label(__('aks.gender'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'male' => 'success',
                        'female' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('condition')
                    ->label(__('aks.status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'alive' => 'success',
                        'deceased' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('birth_year')
                    ->label(__('aks.birth_year'))
                    ->sortable(),
                TextColumn::make('generation.name')
                    ->getStateUsing(fn(Person $record): string => $record->generation?->name('ar') ?: '-')
                    ->label(__('aks.generation'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('branch.name')
                    ->getStateUsing(fn(Person $record): string => $record->branch?->name('ar') ?: '-')
                    ->label(__('aks.branch'))
                    ->searchable()
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
            ])
            ->headerActions([
                Action::make('import')
                    ->label(__('aks.import_data'))
                    ->url(fn () => route('filament.admin-panel.resources.tree.import'))
                    ->icon('heroicon-o-arrow-up-tray'),
                Action::make('download_sample')
                    ->label(__('aks.download_sample'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        // Create a sample Excel file with one record
                        $samplePath = ExcelService::createSampleFile();

                        return response()->download($samplePath, 'family-tree-sample.xlsx');
                    }),
                Action::make('orphan_records')
                    ->label(__('aks.orphan_records'))
                    ->url(fn () => route('filament.admin-panel.resources.orphan-records.index'))
                    ->icon('heroicon-o-user-group')
                    ->color('danger'),
                Action::make('view_structural_tree')
                    ->label(__('aks.view_structural_tree'))
                    ->url(fn () => rtrim(config('app.url'),'/') . '/structural-tree')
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
            'index' => ListTrees::route('/'),
            'import' => ImportTree::route('/import'),
            'edit' => EditTree::route('/{record}/edit'),
        ];
    }
}

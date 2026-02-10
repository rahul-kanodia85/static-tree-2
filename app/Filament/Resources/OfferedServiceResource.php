<?php

namespace App\Filament\Resources;

use App\Enums\CategoryTypes;
use App\Enums\ServiceTypes;
use App\Enums\Status;
use App\Filament\Resources\OfferedServiceResource\Pages\ListOfferedServices;
use App\Filament\Resources\OfferedServiceResource\Pages\ListServiceBeneficiaries;
use App\Models\Category;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class OfferedServiceResource extends Resource
{
    /**
     * @var string|null
     */
    protected static ?string $model = Service::class;

    /**
     * @var string|null
     */
    protected static ?string $navigationIcon = 'heroicon-o-gift';

    /**
     * @var string|null
     */
    protected static ?string $navigationGroup = 'Services';

    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.services');
    }

    /**
     * @var string|null
     */
    protected static ?string $modelLabel = 'offered_service';

    /**
     * @var string|null
     */
    protected static ?string $pluralModelLabel = 'offered_services';

    /**
     * @return string
     */
    public static function getModelLabel(): string
    {
        return __('aks.offered_service');
    }

    /**
     * @return string
     */
    public static function getPluralModelLabel(): string
    {
        return __('aks.offered_services');
    }

    /**
     * @return int|null
     */
    public static function getNavigationSort(): ?int
    {
        return 50; // Arbitrary number for Services section
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('type', ServiceTypes::OFFERED->value);
    }

    /**
     * @return string|null
     */
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('type', ServiceTypes::OFFERED->value)
            ->where('status', Status::PENDING->value)->count() ?: null;
    }

    /**
     * @param Form $form
     * @return Form
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // No form fields needed as we only want to allow status changes and deletion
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
                    ->label(__('aks.name_institution_company_individuals'))
                    ->getStateUsing(fn(Service $record): string => $record->member->name ?? '-')
                    ->url(fn(Service $record): string => route('filament.admin-panel.resources.offered-services.beneficiaries', $record))
                    ->searchable(
                        query: function ($query, string $search) {
                            $query->whereHas('member', function ($q) use ($search) {
                                $q->where('name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(),
                TextColumn::make('service_introducer')
                    ->label(__('aks.service_introducer'))
                    ->getStateUsing(fn(Service $record): string => __("aks.service_introducer_list.$record->service_introducer"))
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('aks.email'))
                    ->getStateUsing(fn(Service $record): string => $record->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('address')
                    ->label(__('aks.address'))
                    ->getStateUsing(fn(Service $record): string => $record->address)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('serviceType.name')
                    ->label(__('aks.service_type'))
                    ->getStateUsing(fn(Service $record): string => $record->serviceType?->name(app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                SelectColumn::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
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
                SelectFilter::make('status')
                    ->label(__('aks.status'))
                    ->options([
                        Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                        Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                        Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                    ]),
                SelectFilter::make('category_id')
                    ->label(__('aks.category'))
                    ->options(function () {
                        $categories = [];
                        Category::where('type', CategoryTypes::OFFERED_SERVICE->value)->get()->map(function ($category) use (&$categories) {
                            $categories[$category->id] = $category->name;
                        });
                        return $categories;
                    })
                    ->searchable(),
            ])
            ->actions([
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('changeStatus')
                        ->label(__('aks.change_status'))
                        ->icon('heroicon-o-check-circle')
                        ->form([
                            Select::make('status')
                                ->label(__('aks.status'))
                                ->options([
                                    Status::PENDING->value => Status::PENDING->toLabel(app()->getLocale()),
                                    Status::ACCEPTED->value => Status::ACCEPTED->toLabel(app()->getLocale()),
                                    Status::REJECTED->value => Status::REJECTED->toLabel(app()->getLocale()),
                                ])
                                ->rules(['required', 'max:255']),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each(function ($record) use ($data): void {
                                $record->update(['status' => $data['status']]);
                            });
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    /**
     * @return array
     */
    public static function getPages(): array
    {
        return [
            'index' => ListOfferedServices::route('/'),
            'beneficiaries' => ListServiceBeneficiaries::route('/{record}/beneficiaries'),
        ];
    }
}

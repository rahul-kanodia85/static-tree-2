<?php

namespace App\Filament\Resources\TreeResource\Pages;

use App\Filament\Resources\TreeResource;
use App\Models\Person;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListTrees extends ListRecords
{
    protected static string $resource = TreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // We're not using CreateAction here as we're only importing data
            Action::make('removeAllRecords')
                ->label(__('aks.remove_all_records'))
                ->color('danger')
                ->icon('heroicon-o-trash')
                ->requiresConfirmation()
                ->modalHeading(__('aks.remove_all_records'))
                ->modalDescription(__('aks.remove_all_records_confirmation'))
                ->modalSubmitActionLabel(__('aks.yes_remove_all'))
                ->action(function () {
                    $count = Person::count();
                    Person::truncate();

                    Notification::make()
                        ->title(__('aks.all_records_removed'))
                        ->body(__('aks.successfully_removed_records', ['count' => $count]))
                        ->success()
                        ->send();
                }),
        ];
    }
}

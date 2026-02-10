<?php

namespace App\Filament\Resources\VolunteerJobResource\Pages;

use App\Filament\Resources\VolunteerJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVolunteerJobs extends ListRecords
{
    protected static string $resource = VolunteerJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\RequestedServiceResource\Pages;

use App\Filament\Resources\RequestedServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequestedServices extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = RequestedServiceResource::class;
}

<?php

namespace App\Filament\Resources\OfferedServiceResource\Pages;

use App\Filament\Resources\OfferedServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOfferedServices extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = OfferedServiceResource::class;
}

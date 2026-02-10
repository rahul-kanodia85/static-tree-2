<?php

namespace App\Filament\Resources\AidResource\Pages;

use App\Filament\Resources\AidResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAids extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = AidResource::class;
}

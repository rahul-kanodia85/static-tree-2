<?php

namespace App\Filament\Resources\ChildHusbandResource\Pages;

use App\Filament\Resources\ChildHusbandResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChildHusbands extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = ChildHusbandResource::class;
}

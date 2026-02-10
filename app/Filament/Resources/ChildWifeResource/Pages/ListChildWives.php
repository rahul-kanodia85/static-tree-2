<?php

namespace App\Filament\Resources\ChildWifeResource\Pages;

use App\Filament\Resources\ChildWifeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChildWives extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = ChildWifeResource::class;
}

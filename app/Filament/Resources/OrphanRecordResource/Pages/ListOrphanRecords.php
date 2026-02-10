<?php

namespace App\Filament\Resources\OrphanRecordResource\Pages;

use App\Filament\Resources\OrphanRecordResource;
use Filament\Resources\Pages\ListRecords;

class ListOrphanRecords extends ListRecords
{
    /**
     * @var string
     */
    protected static string $resource = OrphanRecordResource::class;

    /**
     * @return array|\Filament\Actions\Action[]|\Filament\Actions\ActionGroup[]
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}

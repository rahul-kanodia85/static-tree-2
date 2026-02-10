<?php

namespace App\Filament\Resources\NewbornResource\Pages;

use App\Filament\Resources\NewbornResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNewborn extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = NewbornResource::class;

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\DeathCaseResource\Pages;

use App\Filament\Resources\DeathCaseResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDeathCase extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = DeathCaseResource::class;

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

<?php

namespace App\Filament\Resources\WifeResource\Pages;

use App\Filament\Resources\WifeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWife extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = WifeResource::class;

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

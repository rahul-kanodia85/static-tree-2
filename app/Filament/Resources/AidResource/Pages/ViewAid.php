<?php

namespace App\Filament\Resources\AidResource\Pages;

use App\Filament\Resources\AidResource;
use Filament\Resources\Pages\ViewRecord;

class ViewAid extends ViewRecord
{
    /**
     * @var string
     */
    protected static string $resource = AidResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $aid = $this->record;

        // Get existing attachments
        $data['attachments'] = $aid->attachments()->pluck('attachment')->toArray();

        return $data;
    }
}

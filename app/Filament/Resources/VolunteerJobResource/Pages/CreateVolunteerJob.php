<?php

namespace App\Filament\Resources\VolunteerJobResource\Pages;

use App\Filament\Resources\VolunteerJobResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateVolunteerJob extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = VolunteerJobResource::class;

    /**
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // If is_free is checked, set cost to null
        if (isset($data['is_free']) && $data['is_free']) {
            $data['cost'] = null;
        }

        // Remove is_free from data as it's not a database field
        unset($data['is_free']);

        return $data;
    }

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Process steps data
        $stepsEn = [];
        $stepsAr = [];

        if (isset($this->data['steps']) && is_array($this->data['steps'])) {
            foreach ($this->data['steps'] as $step) {
                if (isset($step['title_en']) && $step['title_en'])
                    $stepsEn[] = $step['title_en'];
                if (isset($step['title_ar']) && $step['title_ar'])
                    $stepsAr[] = $step['title_ar'];
            }
        }

        // Convert steps arrays to JSON strings
        $stepsEnJson = !empty($stepsEn) ? json_encode($stepsEn) : json_encode([]);
        $stepsArJson = !empty($stepsAr) ? json_encode($stepsAr) : json_encode([]);

        // Sync the translations
        $this->record->translations()->sync([
            1 => [
                'title' => $this->data['title_en'],
                'description' => $this->data['description_en'],
                'steps' => $stepsEnJson,
                'address' => $this->data['address_en'],
            ],
            2 => [
                'title' => $this->data['title_ar'],
                'description' => $this->data['description_ar'],
                'steps' => $stepsArJson,
                'address' => $this->data['address_ar'],
            ],
        ]);

        // Save attachments if provided
        if (isset($this->data['attachments']) && is_array($this->data['attachments'])) {
            foreach ($this->data['attachments'] as $attachment) {
                $this->record->attachments()->create([
                    'attachment' => $attachment,
                    'attachment_type' => pathinfo($attachment, PATHINFO_EXTENSION),
                ]);
            }
        }
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

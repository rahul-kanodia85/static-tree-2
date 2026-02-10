<?php

namespace App\Filament\Resources\VolunteerJobResource\Pages;

use App\Filament\Resources\VolunteerJobResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVolunteerJob extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = VolunteerJobResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $volunteerJob = $this->record;

        // Get the translations for all translatable fields
        $data['title_en'] = $volunteerJob->title('en') ?? '';
        $data['title_ar'] = $volunteerJob->title('ar') ?? '';
        $data['description_en'] = $volunteerJob->description('en') ?? '';
        $data['description_ar'] = $volunteerJob->description('ar') ?? '';
        $data['address_en'] = $volunteerJob->address('en') ?? '';
        $data['address_ar'] = $volunteerJob->address('ar') ?? '';

        // Set is_free based on cost value
        $data['is_free'] = empty($volunteerJob->cost) || $volunteerJob->cost == 0;

        // Process steps data
        $stepsEn = $volunteerJob->steps('en') ?? '';
        $stepsAr = $volunteerJob->steps('ar') ?? '';

        // Initialize steps array
        $data['steps'] = [];

        // Parse JSON strings to arrays
        $stepsEnArray = !empty($stepsEn) ? json_decode($stepsEn, true) : [];
        $stepsArArray = !empty($stepsAr) ? json_decode($stepsAr, true) : [];

        // Combine English and Arabic steps data
        if (!empty($stepsEnArray) && is_array($stepsEnArray)) {
            foreach ($stepsEnArray as $index => $stepEn) {
                $stepAr = $stepsArArray[$index] ?? '';
                $data['steps'][] = ['title_en' => $stepEn, 'title_ar' => $stepAr,];
            }
        }

        // Get existing attachments
        $data['attachments'] = $volunteerJob->attachments()->pluck('attachment')->toArray();

        return $data;
    }

    /**
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeSave(array $data): array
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
    protected function afterSave(): void
    {
        // Process steps data
        $stepsEn = [];
        $stepsAr = [];

        if (isset($this->data['steps']) && is_array($this->data['steps'])) {
            foreach ($this->data['steps'] as $step) {
                $stepsEn[] = $step['title_en'] ?? '';
                $stepsAr[] = $step['title_ar'] ?? '';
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

        // Handle attachments
        // Delete all existing attachments and create new ones
        // This approach is simpler than trying to determine which attachments were added/removed
        $this->record->attachments()->delete();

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
     * @return array|Actions\Action[]|Actions\ActionGroup[]
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

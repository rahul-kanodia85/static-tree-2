<?php

namespace App\Filament\Resources\DonationResource\Pages;

use App\Filament\Resources\DonationResource;
use Filament\Resources\Pages\ViewRecord;

class ViewDonation extends ViewRecord
{
    /**
     * @var string
     */
    protected static string $resource = DonationResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $donation = $this->record;

        // Load subscribers relationship
        $donation->load('subscribers.city', 'subscribers.branch');

        // Add subscribers data if subscription type
        if ($donation->type === \App\Enums\DonationTypeEnum::SUBSCRIPTION->value && $donation->subscribers) {
            $data['subscribers'] = $donation->subscribers->map(function ($subscriber) {
                return [
                    'name' => $subscriber->name,
                    'phone' => $subscriber->phone,
                    'city_id' => $subscriber->city_id,
                    'branch_id' => $subscriber->branch_id,
                ];
            })->toArray();
        }

        return $data;
    }

    /**
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [];
    }
}


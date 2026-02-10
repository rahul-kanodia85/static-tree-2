<?php

namespace App\Transformers;

use App\Models\Donation;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class DonationTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'member',
        'donation_type',
        'subscribers'
    ];

    /**
     * A Fractal transformer.
     *
     * @param Donation $donation
     * @return array
     */
    public function transform(Donation $donation)
    {
        return [
            'id' => $donation->id,
            'operation_number' => '#' . $donation->id,
            'type' => $donation->type,
            'type_text' => $donation->type === 'donation' ? __('aks.donation') : __('aks.subscription'),
            'donation_type_id' => $donation->donation_type_id,
            'number_of_shares' => $donation->number_of_shares,
            'number_of_months' => $donation->number_of_months,
            'fixed_amount' => $donation->fixed_amount,
            'total_amount' => $donation->total_amount,
            'notes' => $donation->notes,
            'payment_receipt' => $donation->payment_receipt ? Storage::disk('public')->url($donation->payment_receipt) : null,
            'date' => $donation->created_at->translatedFormat('d/m/Y'),
            'time' => $donation->created_at->translatedFormat('h:i A'),
            'created_at' => $donation->created_at->toDateTimeString(),
        ];
    }

    /**
     * Include member data
     *
     * @param Donation $donation
     * @return Item|Primitive
     */
    public function includeMember(Donation $donation)
    {
        return $donation->member
            ? $this->item($donation->member, function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'phone' => $member->phone,
                    'branch' => $member->branch ? $member->branch->name : null,
                    'id_number' => $member->ID_number ?? null,
                ];
            })
            : $this->primitive(null);
    }

    /**
     * Include donation type data
     *
     * @param Donation $donation
     * @return Item|Primitive
     */
    public function includeDonationType(Donation $donation)
    {
        return $donation->donationType
            ? $this->item($donation->donationType, function ($donationType) {
                return [
                    'id' => $donationType->id,
                    'name' => $donationType->name,
                    'type' => $donationType->type,
                ];
            })
            : $this->primitive(null);
    }

    /**
     * Include subscribers data
     *
     * @param Donation $donation
     * @return Collection|Primitive
     */
    public function includeSubscribers(Donation $donation)
    {
        if ($donation->type !== 'subscription' || !$donation->subscribers || $donation->subscribers->isEmpty()) {
            return $this->primitive(null);
        }

        return $this->collection($donation->subscribers, function ($subscriber) {
            return [
                'id' => $subscriber->id,
                'name' => $subscriber->name,
                'phone' => $subscriber->phone,
                'city_id' => $subscriber->city_id,
                'city_name' => $subscriber->city ? $subscriber->city->name : null,
                'branch_id' => $subscriber->branch_id,
                'branch_name' => $subscriber->branch ? $subscriber->branch->name : null,
                'created_at' => $subscriber->created_at->toDateTimeString(),
            ];
        });
    }
}


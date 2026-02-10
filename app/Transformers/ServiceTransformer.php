<?php

namespace App\Transformers;

use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class ServiceTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = ['attachments'];

    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ['service_type'];

    /**
     * A Fractal transformer.
     *
     * @param Service $service
     * @return array
     */
    public function transform(Service $service)
    {
        return [
            'id' => $service->id,
            'name' => $service->name,
            'service_introducer' => $service->service_introducer,
            'service_introducer_text' => __("aks.service_introducer_list.$service->service_introducer"),
            'email' => $service->email,
            'whatsapp' => $service->whatsapp,
            'address' => $service->address,
            'latitude' => $service->latitude,
            'longitude' => $service->longitude,
            'short_description' => $service->short_description,
            'description' => $service->description,
            'is_mine' => ($service->member_id == Auth::guard('api')->id()),
            'status' => $service->status,
            'status_text' => __("aks.status_list.$service->status"),
            'date' => $service->created_at->translatedFormat("Y/m/d"),
            'time' => $service->created_at->translatedFormat("h:m a"),
            'is_requested' => $service->beneficiaries->contains('member_id', Auth::guard('api')->id())
        ];
    }


    /**
     * @param Service $service
     * @return Collection|Primitive
     */
    public function includeAttachments(Service $service)
    {
        return $service->attachments()->exists()
            ? $this->collection($service->attachments, new AttachmentTransformer)
            : $this->primitive(null);
    }


    /**
     * @param Service $service
     * @return Item
     */
    public function includeServiceType(Service $service)
    {
        return $this->item($service->serviceType, new CategoriesTransformer);
    }
}

<?php

namespace App\Transformers;

use App\Enums\MemberRequestTypes;
use App\Models\MemberRequest;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class MemberRequestTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        "requestable_data"
    ];

    /**
     * A Fractal transformer.
     *
     * @param MemberRequest $member_request
     * @return array
     */
    public function transform(MemberRequest $member_request)
    {
        $type = MemberRequestTypes::mapModel($member_request->requestable_type)->value;

        return [
            'id' => $member_request->id,
            'status' => $member_request->status,
            'status_text' => __("aks.status_list.$member_request->status"),
            'type' => $type,
            'type_text' => __("aks.member_request_types.$type"),
            'date' => $member_request->created_at->translatedFormat("Y/m/d"),
            'time' => $member_request->created_at->translatedFormat("h:i a")
        ];
    }

    /**
     * @param MemberRequest $member_request
     * @return Item|Primitive
     */
    public function includeRequestableData(MemberRequest $member_request)
    {
        $type = MemberRequestTypes::mapModel($member_request->requestable_type)->value;
        $transformer = MemberRequestTypes::mapTransformer($type);

        return $member_request->requestable
            ? $this->item($member_request->requestable, app($transformer))
            : $this->primitive(null);
    }
}

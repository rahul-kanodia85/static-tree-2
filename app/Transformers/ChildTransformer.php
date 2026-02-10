<?php

namespace App\Transformers;

use App\Models\Child;
use App\Models\FamilyPosition;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class ChildTransformer extends TransformerAbstract
{
    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ["branch"];

    /**
     * A Fractal transformer.
     *
     * @param FamilyPosition $familyPosition
     * @return array
     */
    public function transform(Child $child)
    {
        return [
            'id' => $child->id,
            'name' => $child->name,
            'marital_status' => $child->marital_status,
            'marital_status_text' => __("aks.marital_status.$child->gender.$child->marital_status"),
            'partner_name' => $child->partener_name,
            'birth_date' => $child->birth_date,
            "status" => $child->status,
            "status_text" => __("aks.status_list.$child->status"),
        ];
    }


    /**
     * @param Child $child
     * @return Item|Primitive
     */
    public function includeBranch(Child $child)
    {
        return $child->branch
            ? $this->item($child->branch, new BranchesTransformer)
            : $this->primitive(null);
    }
}

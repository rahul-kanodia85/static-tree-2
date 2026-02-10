<?php

namespace App\Transformers;

use App\Models\Category;
use App\Models\Child;
use App\Models\ChildHusband;
use App\Models\ChildWife;
use App\Models\FamilyPosition;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class ChildHusbandTransformer extends TransformerAbstract
{

    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ["branch", "child"];

    /**
     * A Fractal transformer.
     *
     * @param FamilyPosition $familyPosition
     * @return array
     */
    public function transform(ChildHusband $child_husband)
    {
        return [
            'id' => $child_husband->id,
            'name' => $child_husband->name,
            "status" => $child_husband->status,
            "status_text" => __("aks.status_list.$child_husband->status"),
        ];
    }


    /**
     * @param Newborn $newborn
     * @return Item
     */
    public function includeBranch(ChildHusband $child_husband)
    {

        $branch = $child_husband->tree?->branch;
        return $branch ? $this->item($branch, new BranchesTransformer) : $this->primitive(null);
    }
    /**
     * @param Newborn $newborn
     * @return Item
     */
    public function includeChild(ChildHusband $child_husband)
    {

        $child = $child_husband->child;
        return $child ? $this->item($child, new ChildTransformer) : $this->primitive(null);
    }
}

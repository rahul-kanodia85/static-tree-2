<?php

namespace App\Transformers;

use App\Models\Category;
use App\Models\Child;
use App\Models\ChildWife;
use App\Models\FamilyPosition;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class ChildWifeTransformer extends TransformerAbstract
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
    public function transform(ChildWife $child_wife)
    {
        return [
            'id' => $child_wife->id,
            'name' => $child_wife->name,
            "status" => $child_wife->status,
            "status_text" => __("aks.status_list.$child_wife->status"),
        ];
    }

    /**
     * @param Newborn $newborn
     * @return Item
     */
    public function includeBranch(ChildWife $child_wife)
    {

        $branch = $child_wife->tree?->branch;
        return $branch ? $this->item($branch, new BranchesTransformer) : $this->primitive(null);
    }
    /**
     * @param Newborn $newborn
     * @return Item
     */
    public function includeChild(ChildWife $child_wife)
    {

        $child = $child_wife->child;
        return $child ? $this->item($child, new ChildTransformer) : $this->primitive(null);
    }
}

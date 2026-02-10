<?php

namespace App\Transformers;

use App\Enums\MemberGender;
use App\Models\FamilyPosition;
use App\Models\Wife;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class WifeTransformer extends TransformerAbstract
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
    public function transform(Wife $wife)
    {
        $gender = MemberGender::FEMALE->value;
        return [
            'id' => $wife->id,
            'name' => $wife->full_name,
            'father_name' => $this->arabic_remove_first_word($wife->full_name),
            'marital_status' => $wife->marital_status,
            'marital_status_text' => __("aks.marital_status.$gender.$wife->marital_status"),
            'marriage_date' => $wife->marriage_date,
            "status" => $wife->status,
            "status_text" => __("aks.status_list.$wife->status"),
        ];
    }


    /**
     * @param Wife $wife
     * @return Item|Primitive
     */
    public function includeBranch(Wife $wife)
    {
        return $wife->branch
            ? $this->item($wife->branch, new BranchesTransformer)
            : $this->primitive(null);
    }


    /**
     * @param $str
     * @param $return_format
     */
    public function arabic_remove_first_word($str)
    {
        // Remove diacritics (optional, depends on your use case)
        $str = preg_replace('/\p{M}/u', '', $str);

        // Use a regular expression to split the string into words
        $words = preg_split('/\s+/u', $str, -1, PREG_SPLIT_NO_EMPTY);

        return implode(" ", $words);
    }
}

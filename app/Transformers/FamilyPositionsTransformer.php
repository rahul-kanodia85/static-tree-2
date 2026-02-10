<?php

namespace App\Transformers;

use App\Models\FamilyPosition;
use League\Fractal\TransformerAbstract;

class FamilyPositionsTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param FamilyPosition $familyPosition
     * @return array
     */
    public function transform(FamilyPosition $familyPosition)
    {
        return [
            'id' => $familyPosition->id,
            'name' => $familyPosition->name
        ];
    }
}

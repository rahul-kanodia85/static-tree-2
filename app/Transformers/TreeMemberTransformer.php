<?php

namespace App\Transformers;

use App\Models\Person;
use League\Fractal\TransformerAbstract;

class TreeMemberTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(Person $person): array
    {
        return [
            'id' => $person->id,
            'name' => $person->name
        ];
    }
}

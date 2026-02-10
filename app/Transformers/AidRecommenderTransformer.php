<?php

namespace App\Transformers;

use App\Models\AidRecommender;
use League\Fractal\TransformerAbstract;

class AidRecommenderTransformer extends TransformerAbstract
{

    /**
     * A Fractal transformer.
     *
     * @param AidRecommender $aidRecommender
     * @return array
     */
    public function transform(AidRecommender $aidRecommender)
    {
        return [
            'id' => $aidRecommender->id,
            'name' => $aidRecommender->name,
            'phone' => $aidRecommender->phone,
        ];
    }
}

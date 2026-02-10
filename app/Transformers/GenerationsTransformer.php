<?php

namespace App\Transformers;

use App\Models\Generation;
use League\Fractal\TransformerAbstract;

class GenerationsTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Generation $generation
     * @return array
     */
    public function transform(Generation $generation)
    {
        return [
            'id' => $generation->id,
            'level' => $generation->name(request()->header('X-localization', 'ar')),
            'leaf_template' => $generation->name(request()->header('X-localization', 'ar')),
            'name' => $generation->name(request()->header('X-localization', 'ar')),
        ];
    }
}

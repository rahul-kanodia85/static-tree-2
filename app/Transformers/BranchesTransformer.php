<?php

namespace App\Transformers;

use App\Models\Branch;

use League\Fractal\TransformerAbstract;

class BranchesTransformer extends TransformerAbstract
{

    /**
     * A Fractal transformer.
     *
     * @param Branch $branch
     * @return array
     */
    public function transform(Branch $branch)
    {
        return [
            'id' => $branch->id,
            'name' => $branch->name(request()->header('X-localization', 'ar')),
            'nickname' => $branch->name(request()->header('X-localization', 'ar'))
        ];
    }
}

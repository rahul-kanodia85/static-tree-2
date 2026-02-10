<?php

namespace App\Transformers;

use App\Models\DeathCase;
use League\Fractal\TransformerAbstract;
use Alkoumi\LaravelHijriDate\Hijri;

class DeathCasesTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param DeathCase $deathCase
     * @return array
     */
    public function transform(DeathCase $deathCase)
    {
        return [
            'id' => $deathCase->id,
            'name' => $deathCase->name,
            'death_date' => $deathCase->death_date,
            'death_date_hijri' => Hijri::Date('Y/m/j',$deathCase->death_date),
            'burial_location' => [
                'longitude' => $deathCase->burial_location_longitude,
                'latitude' => $deathCase->burial_location_latitude,
                'name' => $deathCase->burial_location
            ],
            'status' => __("aks.status_list.$deathCase->status"),
            'status_code' => $deathCase->status,
            'relation' => $deathCase->relation,
            'relation_text' => __("aks.relations_types_list.$deathCase->relation"),
        ];
    }
}

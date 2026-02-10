<?php

namespace App\Transformers;

use App\Models\Newborn;
use League\Fractal\TransformerAbstract;
use Alkoumi\LaravelHijriDate\Hijri;

class NewbornTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Newborn $newborn
     * @return array
     */
    public function transform(Newborn $newborn)
    {
        return [
            'id' => $newborn->id,
            'name' => $newborn->name,
            'birthdate' => $newborn->birthdate,
            'birthdate_hijri' => Hijri::Date('Y/m/j', $newborn->birthdate),
            'father_name' => $newborn->father_name,
            'mother_name' => $newborn->mother_name,
            'gender' => $newborn->gender,
            'gender_text' => __("aks.gender_list.$newborn->gender"),
            'relation' => $newborn->relation,
            'relation_text' => __("aks.relations_types_list.$newborn->relation"),
            'status' => __("aks.status_list.$newborn->status"),
            'status_code' => $newborn->status
        ];
    }
}

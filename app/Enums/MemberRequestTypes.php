<?php

namespace App\Enums;

use App\Models\Child;
use App\Models\ChildHusband;
use App\Models\ChildWife;
use App\Models\DeathCase;
use App\Models\Newborn;
use App\Models\Wife;
use App\Transformers\ChildHusbandTransformer;
use App\Transformers\ChildTransformer;
use App\Transformers\ChildWifeTransformer;
use App\Transformers\DeathCasesTransformer;
use App\Transformers\NewbornTransformer;
use App\Transformers\WifeTransformer;

enum MemberRequestTypes: string
{
    case CHILD = "child";
    case BOY_CHILD = "boy_child";
    case GIRL_CHILD = "girl_child";
    case CHILD_WIFE = "child_wife";
    case CHILD_HUSBAND = "child_husband";
    case WIVES = "wives";
    case DEATHS = "deaths";
    case BORN = "born";

    /**
     * @return array
     */
    public static function list()
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return English label, specifically.
     */
    public function toLabel($local): string
    {
        return trans('aks.member_request_types.' . $this->value, [], $local);
    }

    /**
     * @return MemberRequestTypes
     */
    public static function mapModel($model)
    {
        $models = [
            Child::class => self::CHILD,
            ChildWife::class => self::CHILD_WIFE,
            ChildHusband::class => self::CHILD_HUSBAND,
            Wife::class => self::WIVES,
            DeathCase::class => self::DEATHS,
            Newborn::class => self::BORN,
        ];

        return $models[$model];
    }

    /**
     * @return string
     */
    public static function mapTransformer($type)
    {
        $transformers = [
            self::CHILD->value => ChildTransformer::class,
            self::CHILD_WIFE->value => ChildWifeTransformer::class,
            self::CHILD_HUSBAND->value => ChildHusbandTransformer::class,
            self::WIVES->value => WifeTransformer::class,
            self::DEATHS->value => DeathCasesTransformer::class,
            self::BORN->value => NewbornTransformer::class
        ];

        return $transformers[$type];
    }
}

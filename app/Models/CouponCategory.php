<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\HasUploads;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class CouponCategory extends Model
{
    use Translatable, Filterable, HasUploads;

    /**
     * @var string
     */
    protected $table = 'coupon_categories';

    /**
     * @var string[]
     */
    protected $fillable = ['icon'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * @var string[]
     */
    protected static $uploads = ['icon'];
}

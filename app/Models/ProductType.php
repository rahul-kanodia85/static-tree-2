<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    use Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'product_types';

    /**
     * @var string[]
     */
    protected $fillable = [];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];
}


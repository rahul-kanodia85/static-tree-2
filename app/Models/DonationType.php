<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class DonationType extends Model
{
    use Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'donation_types';

    /**
     * @var string[]
     */
    protected $fillable = ['type'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];
}


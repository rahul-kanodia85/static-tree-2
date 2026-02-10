<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyPosition extends Model
{
    use Filterable, Translatable;

    /**
     * @var string
     */
    protected $table = 'family_positions';

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * @return HasMany
     */
    public function members()
    {
        return $this->hasMany(Member::class);
    }
}

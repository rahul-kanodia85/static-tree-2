<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Person;
use App\Models\FamilyTree;

class City extends Model
{
    use Translatable, Filterable;

    /**
     * @var string
     */
    protected $table = 'cities';

    /**
     * @var string[]
     */
    protected $fillable = ['status'];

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

    /**
     * @return HasMany
     */
    public function people()
    {
        return $this->hasMany(Person::class);
    }

    /**
     * @return HasMany
     */
    public function familyTrees()
    {
        return $this->hasMany(FamilyTree::class);
    }
}

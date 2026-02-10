<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Generation extends Model
{
    use Translatable, Filterable;

    /**
     * @var string
     */
    protected $table = 'generations';

    /**
     * @var string[]
     */
    protected $fillable = ['color'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * Get the persons associated with this branch.
     */
    public function persons()
    {
        return $this->hasMany(Person::class);
    }

    /**
     * Get the family trees associated with this branch.
     */
    public function familyTrees()
    {
        return $this->hasMany(FamilyTree::class);
    }
}

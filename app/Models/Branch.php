<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use App\Services\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Branch extends Model
{
    use Translatable, Filterable;

    /**
     * @var string
     */
    protected $table = 'branches';

    /**
     * @var string[]
     */
    protected $fillable = ['ancestor_id'];

    /**
     * @var string[]
     */
    protected $translatable_attributes = ['name'];

    /**
     * Get the ancestor for the branch.
     */
    public function ancestor(): BelongsTo
    {
        return $this->belongsTo(FamilyTree::class, 'ancestor_id');
    }

    /**
     * Get the persons associated with this branch.
     */
    public function persons()
    {
        return $this->hasMany(Person::class);
    }

    /**
     * Get the members associated with this branch.
     */
    public function members()
    {
        return $this->hasMany(Member::class);
    }

    /**
     * Get the newborns associated with this branch.
     */
    public function newborns()
    {
        return $this->hasMany(Newborn::class);
    }

    /**
     * Get the family trees associated with this branch.
     */
    public function familyTrees()
    {
        return $this->hasMany(FamilyTree::class);
    }

    /**
     * Get the death cases associated with this branch.
     */
    public function deathCases()
    {
        return $this->hasMany(DeathCase::class);
    }

    /**
     * Get the subscription subscribers associated with this branch.
     */
    public function subscriptionSubscribers()
    {
        return $this->hasMany(SubscriptionSubscriber::class);
    }
}

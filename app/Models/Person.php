<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\City;
use App\Models\Member;

class Person extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'parent_id',
        'name',
        'person_code',
        'birth_year',
        'mobile',
        'email',
        'image_path',
        'sex',
        'condition',
        'birth_date',
        'death_date',
        'notes',
        'generation_id',
        'branch_id',
        'city_id',
        'member_id',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'death_date' => 'date',
        'birth_year' => 'integer',
    ];

    /**
     * Get the parent of this person.
     */
    public function parent()
    {
        return $this->belongsTo(Person::class, 'parent_id');
    }

    /**
     * Get the children of this person.
     */
    public function children()
    {
        return $this->hasMany(Person::class, 'parent_id');
    }

    /**
     * Get the generation of this person.
     */
    public function generation()
    {
        return $this->belongsTo(Generation::class);
    }

    /**
     * Check if this person is the root (first person) in the family tree.
     */
    public function isRoot()
    {
        return is_null($this->parent_id);
    }

    /**
     * Get all descendants of this person (children, grandchildren, etc.).
     */
    public function descendants()
    {
        return $this->children()->with('descendants');
    }

    /**
     * Get all ancestors of this person (parent, grandparent, etc.).
     */
    public function ancestors()
    {
        return $this->parent()->with('ancestors');
    }

    /**
     * Get the branch of this person.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the city of this person.
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the member associated with this person.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return void
     */
    public function deleteWithChildren()
    {
        foreach ($this->children as $child) {
            $child->deleteWithChildren();
        }

        $this->delete();
    }
}

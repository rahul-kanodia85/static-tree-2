<?php

namespace App\Models;

use App\Services\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\City;

class FamilyTree extends Model
{
    use HasFactory, Filterable;

    /**
     * @var string
     */
    protected $table = 'family_trees';

    /**
     * @var string[]
     */
    protected $fillable = [
        'member_id',
        'generation_id',
        'branch_id',
        'parent_id',
        'name',
        'birth_year',
        'phone',
        'email',
        'family_code',
        'image',
        'gender',
        'is_live',
        'birth_date',
        'death_date',
        'notes',
        'city_id',
        'status',
        'marital_status'
    ];

    /**
     * @return BelongsTo
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * @return BelongsTo
     */
    public function generation()
    {
        return $this->belongsTo(Generation::class);
    }

    /**
     * @return BelongsTo
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * @return BelongsTo
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(FamilyTree::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children()
    {
        return $this->hasMany(FamilyTree::class, 'parent_id');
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

    /**
     * @param $q
     * @return mixed
     */
    public function scopeSearch($q): mixed
    {
        if (request()->filled('gender')) {
            $gender = match (request()->gender) {
                'Male' => '1',
                'Female' => '2',
                default => 0
            };
            $q->where('gender', $gender);
        }
        if (request()->has('is_alive') && request()->filled('is_alive'))
            $q->where('is_live', request()->is_alive);
        if (request()->all)
            $q->where('id', '>', 0);
        if (request()->filled('branch_id'))
            $q->where('branch_id', request()->branch_id);
        if (request()->filled('name'))
            $q->where('name', 'like', '%' . request()->name . '%');

        return $q;
    }
}

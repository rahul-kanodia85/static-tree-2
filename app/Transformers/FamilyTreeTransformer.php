<?php

namespace App\Transformers;

use App\Models\FamilyTree;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class FamilyTreeTransformer extends TransformerAbstract
{
    /**
     * Include resources without needing it to be requested.
     */
    protected array $defaultIncludes = ['branch', 'generation', 'parent'];

    /**
     * Resources that can be included if requested.
     */
    protected array $availableIncludes = ['children', 'member'];

    /**
     * A Fractal transformer.
     *
     * @param FamilyTree $familyTree
     * @return array
     */
    public function transform(FamilyTree $familyTree)
    {
        return [
            'id' => $familyTree->id,
            'name' => $familyTree->name,
            'birth_year' => $familyTree->birth_year,
            'phone' => $familyTree->phone,
            'email' => $familyTree->email,
            'family_code' => $familyTree->family_code,
            'profile_id' => null,
            'image' => $familyTree->image,
            'gender' => match ($familyTree->gender) {
                1, '1' => 'Male',
                2, '2' => 'Female',
                default => null
            },
            'is_alive' => $familyTree->is_live,
            'birth_date' => $familyTree->birth_date,
            'death_date' => $familyTree->death_date,
            'notes' => $familyTree->notes,
            'created_at' => $familyTree->created_at,
            'updated_at' => $familyTree->updated_at,
        ];
    }

    /**
     * Include Branch
     *
     * @param FamilyTree $familyTree
     * @return Item|Primitive
     */
    public function includeBranch(FamilyTree $familyTree)
    {
        return $familyTree->branch
            ? $this->item($familyTree->branch, new BranchesTransformer)
            : $this->primitive(null);
    }

    /**
     * Include Generation
     *
     * @param FamilyTree $familyTree
     * @return Item|Primitive
     */
    public function includeGeneration(FamilyTree $familyTree)
    {
        return $familyTree->generation
            ? $this->item($familyTree->generation, new GenerationsTransformer)
            : $this->primitive(null);
    }

    /**
     * Include Parent
     *
     * @param FamilyTree $familyTree
     * @return Item|Primitive
     */
    public function includeParent(FamilyTree $familyTree)
    {
        return $familyTree->parent
            ? $this->item($familyTree->parent, new FamilyTreeTransformer)
            : $this->primitive(null);
    }

    /**
     * Include Children
     *
     * @param FamilyTree $familyTree
     * @return Collection|Primitive
     */
    public function includeChildren(FamilyTree $familyTree)
    {
        return $familyTree->children->isNotEmpty()
            ? $this->collection($familyTree->children, new FamilyTreeTransformer)
            : $this->primitive(null);
    }

    /**
     * Include Member
     *
     * @param FamilyTree $familyTree
     * @return Item|Primitive
     */
    public function includeMember(FamilyTree $familyTree)
    {
        return $familyTree->member
            ? $this->item($familyTree->member, new MembersTransformer)
            : $this->primitive(null);
    }
}

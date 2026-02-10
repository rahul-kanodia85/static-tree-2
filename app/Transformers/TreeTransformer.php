<?php

namespace App\Transformers;

use App\Models\FamilyTree;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class TreeTransformer extends TransformerAbstract
{
    /**
     * @var bool
     */
    private bool $withDetails;

    public function __construct(bool $withDetails = false)
    {
        $this->withDetails = $withDetails;
    }


    /**
     * Resources that can be included if requested.
     */
    protected array $availableIncludes = ["branch", 'family_member_position', 'generation'];

    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(FamilyTree $tree): array
    {
        $data = [
            'id' => $tree->id,
            'name' => $this->prepareName($tree->name),
            'nickname' => $tree->nickname,
            'path' => $tree->path,
            'is_alive' => $tree->is_live,
            'birth_date' => $tree->birth_date,
            'death_date' => $tree->deathCase->death_date ?? null,
            'is_registered' => (bool)$tree->member,
            'gender' => $tree->gender,
        ];

        if ($this->withDetails && $familyMember = $tree->member) {
            $data['avatar'] = $familyMember->avatar ? Storage::disk('public')->url($familyMember->avatar) : null;
            $data['is_registered'] = true;
        }

        return $data;
    }


    /**
     * @param FamilyTree $tree
     * @return Item|Primitive
     */
    public function includeBranch(FamilyTree $tree)
    {
        return $tree->branch
            ? $this->item($tree->branch, new BranchesTransformer)
            : $this->primitive(null);
    }

    /**
     * @param FamilyTree $tree
     * @return Item|Primitive
     */
    public function includeFamilyMemberPosition(FamilyTree $tree)
    {
        $family_member_position = $tree->member?->position;

        return $family_member_position
            ? $this->item($family_member_position, new FamilyPositionsTransformer())
            : $this->primitive(null);
    }

    /**
     * @param FamilyTree $tree
     * @return Item|Primitive
     */
    public function includeGeneration(FamilyTree $tree)
    {
        $generation = $tree->generation;

        return $generation
            ? $this->item($generation, new GenerationsTransformer())
            : $this->primitive(null);
    }

    /**
     * @param mixed $name
     * @return string
     */
    private function prepareName(mixed $name)
    {
        // Remove the word "بن"
        $cleaned = preg_replace('/\bبن\b/u', '', $name);

        // Normalize spaces
        $cleaned = preg_replace('/\s+/u', ' ', trim($cleaned));

        // Split into names
        $names = explode(' ', $cleaned);

        // Take first 4 names
        return implode(' ', array_slice($names, 0, 4));
    }
}

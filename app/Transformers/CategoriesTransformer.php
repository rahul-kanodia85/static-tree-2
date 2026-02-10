<?php

namespace App\Transformers;

use App\Enums\AidAttachmentTitles;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class CategoriesTransformer extends TransformerAbstract
{
    /**
     * @var array|string[]
     */
    protected array $defaultIncludes = ['required_attachments'];

    /**
     * A Fractal transformer.
     *
     * @param Category $category
     * @return array
     */
    public function transform(Category $category)
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'icon' => $category->icon ? Storage::disk('public')->url($category->icon) : null
        ];
    }

    /**
     * @param Category $category
     * @return Primitive
     */
    public function includeRequiredAttachments(Category $category)
    {
        $required_attachments = collect(json_decode($category->required_attachments))->map(function ($required_attachment) {
            $required_attachment = AidAttachmentTitles::tryFrom($required_attachment);
            return [
                "key" => $required_attachment->value,
                "name" => $required_attachment->toLabel(request()->header('X-localization', 'ar'))
            ];
        });

        return $this->primitive($required_attachments);
    }
}

<?php

namespace App\Transformers;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class ProductTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'product_type',
        'media'
    ];

    /**
     * A Fractal transformer.
     *
     * @param Product $product
     * @return array
     */
    public function transform(Product $product)
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'image' => $product->image ? Storage::disk('public')->url($product->image) : null,
            'created_at' => $product->created_at->toDateTimeString(),
        ];
    }

    /**
     * Include product type data
     *
     * @param Product $product
     * @return Item|Primitive
     */
    public function includeProductType(Product $product)
    {
        return $product->productType
            ? $this->item($product->productType, function ($productType) {
                return [
                    'id' => $productType->id,
                    'name' => $productType->name,
                ];
            })
            : $this->primitive(null);
    }

    /**
     * Include media data
     *
     * @param Product $product
     * @return Collection|Primitive
     */
    public function includeMedia(Product $product)
    {
        if (!$product->media || $product->media->isEmpty()) {
            return $this->primitive(null);
        }

        return $this->collection($product->media, function ($media) {
            return [
                'id' => $media->id,
                'attachment' => $media->attachment ? Storage::disk('public')->url($media->attachment) : null,
                'attachment_type' => $media->attachment_type,
            ];
        });
    }
}


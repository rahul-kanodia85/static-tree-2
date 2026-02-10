<?php

namespace App\Transformers;

use App\Models\Album;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\NullResource;
use League\Fractal\TransformerAbstract;

class AlbumsTransformer extends TransformerAbstract
{
    /**
     * @var array|string[]
     */
    protected array $availableIncludes = ['comments'];

    /**
     * @var bool
     */
    private bool $onlyDate;

    /**
     * @param bool $onlyDate
     */
    public function __construct(bool $onlyDate = false)
    {
        $this->onlyDate = $onlyDate;
    }

    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(Album $album)
    {
        if ($this->onlyDate) {
            return ['date' => $album->date];
        }

        return [
            'id' => $album->id,
            'name' => $album->name,
            'description' => $album->description,
            'thumbnail' => $album->thumbnail ? Storage::disk('public')->url($album->thumbnail) : null
        ];
    }

    /**
     * @param Album $album
     * @return Collection|NullResource
     */
    public function includeComments(Album $album)
    {
        return $album->comments()->approved()->exists()
            ? $this->collection($album->comments()->approved()->get(), new CommentsTransformer())
            : $this->null();
    }
}

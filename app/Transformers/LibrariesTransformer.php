<?php

namespace App\Transformers;

use App\Models\Album;
use App\Models\Library;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class LibrariesTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Library $library
     * @return array
     */
    public function transform(Library $library)
    {
        $albums = $library->albums;
        return [
            'id' => $library->id,
            'name' => $library->name,
            'type' => $library->type,
            'thumbnail' => $library->thumbnail ? Storage::disk('public')->url($library->thumbnail) : null,
            'albumsCount' => $albums->count(),
            'filesCount' => $albums->sum(fn(Album $album) => $album->files()->count())
        ];
    }
}

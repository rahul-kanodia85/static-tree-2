<?php

namespace App\Transformers;

use App\Models\AlbumFile;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;

class AlbumFilesTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'album'
    ];

    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(AlbumFile $file)
    {
        return [
            'id' => $file->id,
            'file' => isset(json_decode($file->file)[0])
                ? Storage::disk('public')->url(json_decode($file->file)[0]->download_link)
                : Storage::disk('public')->url($file->file),
            'type' => $file->album->library->type
        ];
    }

    /**
     * @param AlbumFile $file
     * @return Item
     */
    public function includeAlbum(AlbumFile $file)
    {
        return $this->item($file->album, new AlbumsTransformer());
    }
}

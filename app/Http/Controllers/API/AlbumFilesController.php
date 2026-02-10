<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Album;
use App\Providers\APIServiceProvider;
use App\Transformers\AlbumFilesTransformer;
use App\Transformers\AlbumsTransformer;
use App\Transformers\CommentsTransformer;
use App\Transformers\CustomDataSerializer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class AlbumFilesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * AlbumFilesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param Album $album
     * @return JsonResponse
     */
    public function index(Album $album): JsonResponse
    {
        $files = $album->files()->paginate(APIServiceProvider::ItemsPerPage);

        $transformedFiles['data']['album'] = Fractal::create($album, new AlbumsTransformer())->toArray();

        $transformedFiles['data']['files'] = Fractal::create($files->items(), new AlbumFilesTransformer())->toArray();

        $transformedFiles['data']['comments'] = Fractal::create(
            $album->comments()->approved()->get(),
            new CommentsTransformer()
        )->toArray();

        return $this->responder->respondWithPagination($files, $transformedFiles);
    }
}

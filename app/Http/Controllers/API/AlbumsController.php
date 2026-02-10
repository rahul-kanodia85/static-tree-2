<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\StoreCommentRequest;
use App\Http\Responses\ResponsesInterface;
use App\Models\Album;
use App\Models\Library;
use App\Providers\APIServiceProvider;
use App\Transformers\AlbumsTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class AlbumsController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * AlbumsController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @param Library $library
     * @return JsonResponse
     */
    public function index(Library $library): JsonResponse
    {
        $albumQuery = $library->albums()->select(['date'])->groupBy(['date'])
            ->orderByDesc('date');

        $pined_albums = $library->albums()->where("is_pined", true)->get();

        $albums = $albumQuery->paginate(APIServiceProvider::ItemsPerPage);

        $transformedAlbums['data']['albums'] = Fractal::create($albums->items(), new AlbumsTransformer(true))->toArray();
        $transformedAlbums['data']['pined'] = Fractal::create(
            $pined_albums,
            new AlbumsTransformer()
        )->toArray();
        $transformedAlbums['data']['filteredAlbumData'] = Fractal::create(
            $library->albums()->where('date', request('date'))->get(),
            new AlbumsTransformer()
        )->toArray();

        return $this->responder->respondWithPagination($albums, $transformedAlbums);
    }

    /**
     * @param Library $library
     * @param Album $album
     * @return JsonResponse
     */
    public function show(Library $library, Album $album): JsonResponse
    {
        $albums = $library->albums()
            ->where('date', $album->date)
            ->paginate(APIServiceProvider::ItemsPerPage);

        $transformedAlbums = Fractal::create($albums->items(), new AlbumsTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($albums, $transformedAlbums);
    }

    /**
     *
     * @param Album $album
     * @return JsonResponse
     */
    public function addComment(Album $album, StoreCommentRequest $request): JsonResponse
    {
        $album->comments()->create($request->only("text") + ["member_id" => $request->user()->id]);

        return $this->responder->respond(['message' => 'لقد تم اضافه التعليق بنجاح!']);
    }
}

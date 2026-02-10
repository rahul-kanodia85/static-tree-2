<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Responses\ResponsesInterface;
use App\Models\Library;
use App\Providers\APIServiceProvider;
use App\Transformers\LibrariesTransformer;
use Illuminate\Http\JsonResponse;
use Spatie\Fractal\Fractal;

class LibrariesController extends Controller
{
    /**
     * @var ResponsesInterface $responder
     */
    protected ResponsesInterface $responder;

    /**
     * LibrariesController constructor.
     * @param ResponsesInterface $responder
     */
    public function __construct(ResponsesInterface $responder)
    {
        $this->responder = $responder;
    }

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $libraries = Library::paginate(APIServiceProvider::ItemsPerPage);

        $transformedLibraries = Fractal::create($libraries->items(), new LibrariesTransformer())
            ->withResourceName('data')
            ->toArray();

        return $this->responder->respondWithPagination($libraries, $transformedLibraries);
    }
}
